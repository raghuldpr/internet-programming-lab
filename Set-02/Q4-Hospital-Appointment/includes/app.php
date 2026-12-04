<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Medicare Hospital Appointment Booking',
    'experiment' => 'CSA45 · Set 02 · Question 4',
    'description' => 'Find doctors by hospital and specialty, book available timings and record an appointment check-in.',
    'roles' => ['Admin', 'Patient'],
    'register' => ['Patient'],
    'accounts' => ['Admin'],
    'sections' => [
        'doctors' => [
            'title' => 'Doctors and availability',
            'fields' => [
                'name' => ['label' => 'Doctor', 'type' => 'text', 'required' => true],
                'specialty' => [
                    'label' => 'Specialty',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['General Medicine', 'Dentistry', 'Orthopaedics'],
                ],
                'location' => ['label' => 'Hospital', 'type' => 'text', 'required' => true],
                'opens' => ['label' => 'First consultation', 'type' => 'time', 'required' => true],
                'closes' => ['label' => 'Last consultation', 'type' => 'time', 'required' => true],
                'description' => ['label' => 'Consulting hours and details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Dr. Kavitha',
                    'specialty' => 'General Medicine',
                    'location' => 'Medicare Chennai',
                    'opens' => '09:00',
                    'closes' => '16:00',
                    'description' => 'Appointments from 09:00 to 16:00.',
                ],
                [
                    'name' => 'Dr. Arun',
                    'specialty' => 'Dentistry',
                    'location' => 'Medicare Chennai',
                    'opens' => '10:00',
                    'closes' => '15:00',
                    'description' => 'Appointments from 10:00 to 15:00.',
                ],
            ],
            'filters' => ['specialty', 'location'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'doctors', 'appointments', ['Patient'], $user, false);
            },
        ],
        'appointments' => [
            'title' => 'Appointment history',
            'fields' => [
                'resource' => ['label' => 'Doctor', 'type' => 'select', 'required' => true, 'ref' => 'doctors'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'time' => ['label' => 'Consultation time', 'type' => 'time', 'required' => true],
                'reason' => ['label' => 'Reason for visit', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Patient'],
            'create' => ['Patient'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'ownEdit' => true,
            'noDelete' => true,
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount (₹)', 'type' => 'text', 'required' => true],
                'paid' => ['label' => 'Simulated paid (₹)', 'type' => 'text', 'required' => true],
                'refund' => ['label' => 'Simulated refund (₹)', 'type' => 'text', 'required' => true],
                'transaction' => ['label' => 'Payment reference', 'type' => 'text', 'required' => true],
                'checkin' => ['label' => 'Check-in details', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'confirmation',
            'prefix' => 'BOOK',
            'actions' => [
                'cancel' => [
                    'label' => 'Cancel booking',
                    'roles' => ['Patient'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'appointments', 'catalogue' => 'doctors']);
                    },
                    'show' => static fn($row) => !in_array($row['status'], ['Cancelled','Completed','Expired','Rejected'], true),
                    'class' => 'danger',
                ],
                'status' => [
                    'label' => 'Update status',
                    'roles' => ['Admin'],
                    'fields' => [
                        'value' => [
                            'label' => 'Update status',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Pending', 'Confirmed', 'Approved', 'Completed', 'Rejected', 'Cancelled'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['appointments'][$row['id']]['status'] = $values['value'];
                    },
                ],
                'checkin' => [
                    'label' => 'Submit check-in',
                    'roles' => ['Patient'],
                    'fields' => [
                        'details' => ['label' => 'Check-in details', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Confirmed', 'Only a confirmed appointment can be checked in.');
                        check($row['start'] === date('Y-m-d'), 'Check in on your appointment date.');
                        $data['records']['appointments'][$row['id']]['checkin'] = $values['details'];
                        $data['records']['appointments'][$row['id']]['status'] = 'Checked in';
                    },
                ],
            ],
            'display' => ['resource', 'start', 'time', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                return makeBooking($record, $prior, $data, ['key' => 'appointments', 'catalogue' => 'doctors']);
            },
        ],
        'feedback' => [
            'title' => 'Ratings and feedback',
            'fields' => [
                'resource' => ['label' => 'Doctor', 'type' => 'select', 'required' => true, 'ref' => 'doctors'],
                'stars' => ['label' => 'Stars (1–5)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 5],
                'message' => ['label' => 'Review', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Patient'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [],
            'staffFields' => [
                'response' => ['label' => 'Staff response', 'type' => 'text', 'required' => true],
            ],
            'manageOnlyExisting' => true,
        ],
        'reports' => [
            'title' => 'Appointment statistics',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                showReport(rows($data, 'appointments'), 'status', []);
            },
        ],
    ],
    'info' => [],
];
