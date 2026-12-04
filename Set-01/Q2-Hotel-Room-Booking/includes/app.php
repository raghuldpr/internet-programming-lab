<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Hotel Room Booking System',
    'experiment' => 'CSA45 · Set 01 · Question 2',
    'description' => 'Check availability by destination and dates, reserve accommodation and manage your stay.',
    'roles' => ['Admin', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'rooms' => [
            'title' => 'Rooms and availability',
            'fields' => [
                'name' => ['label' => 'Room name', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Destination', 'type' => 'text', 'required' => true],
                'type' => [
                    'label' => 'Room type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Standard', 'Deluxe', 'Family'],
                ],
                'capacity' => ['label' => 'Number of rooms', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 30],
                'guests' => ['label' => 'Guests per room', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 12],
                'price' => [
                    'label' => 'Nightly rate (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'description' => ['label' => 'Description and amenities', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Garden Standard',
                    'location' => 'Kodaikanal',
                    'type' => 'Standard',
                    'capacity' => 3,
                    'guests' => 2,
                    'price' => 1800,
                    'description' => 'Double bed, Wi-Fi and garden view.',
                ],
                [
                    'name' => 'Lake Family Room',
                    'location' => 'Kodaikanal',
                    'type' => 'Family',
                    'capacity' => 2,
                    'guests' => 5,
                    'price' => 3100,
                    'description' => 'Two beds and a lake-facing balcony.',
                ],
            ],
            'filters' => ['location', 'type'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'rooms', 'bookings', ['User'], $user, true);
            },
            'price' => 'price',
        ],
        'bookings' => [
            'title' => 'Bookings',
            'fields' => [
                'resource' => ['label' => 'Room', 'type' => 'select', 'required' => true, 'ref' => 'rooms'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'end' => ['label' => 'Check-out date', 'type' => 'date', 'required' => true],
                'guests' => ['label' => 'Guests', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 12],
                'phone' => ['label' => 'Contact number', 'type' => 'text', 'required' => true],
                'payment' => [
                    'label' => 'Simulated payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'view' => ['User'],
            'create' => ['User'],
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
            ],
            'receipt' => 'confirmation',
            'prefix' => 'BOOK',
            'actions' => [
                'cancel' => [
                    'label' => 'Cancel booking',
                    'roles' => ['User'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'bookings', 'catalogue' => 'rooms', 'notice' => 3, 'nights' => true, 'refund' => 100]);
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
                        $data['records']['bookings'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
            'display' => ['resource', 'start', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                return makeBooking($record, $prior, $data, ['key' => 'bookings', 'catalogue' => 'rooms', 'notice' => 3, 'nights' => true, 'refund' => 100]);
            },
            'intro' => 'Check-out is exclusive. Changes and cancellations are accepted at least three calendar days before arrival.',
        ],
        'reviews' => [
            'title' => 'Room reviews',
            'fields' => [
                'resource' => ['label' => 'Room', 'type' => 'select', 'required' => true, 'ref' => 'rooms'],
                'stars' => ['label' => 'Stars (1–5)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 5],
                'message' => ['label' => 'Review', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [],
            'staffFields' => [
                'response' => ['label' => 'Staff response', 'type' => 'text', 'required' => true],
            ],
            'manageOnlyExisting' => true,
        ],
        'contact' => [
            'title' => 'Customer service',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true],
                'email' => ['label' => 'Reply email', 'type' => 'email', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['*'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
        ],
    ],
    'info' => [
        'Hotel contact' => 'Garden Hotel demo reception · Lake Road, Kodaikanal · 555-0108 · hotel@example.test.',
        'Customer service Q&A' => 'Check-in begins at 2:00 pm. Check-out is by 11:00 am. Changes and cancellations require three days’ notice. Contact the desk through Customer service.',
        'Local travel and shipping guide' => 'From Kodaikanal bus stand, use the lake road to reach the sample hotel. Include your booking reference on parcels sent to reception.',
        'Privacy policy' => 'Demo profile details are used for the current lab. Contact the desk for a profile correction. Use sample contact information and simulated payments.',
    ],
];
