<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Bus Ticket Booking System',
    'experiment' => 'CSA45 · Set 01 · Question 3',
    'description' => 'Find a scheduled bus, reserve a seat and manage tickets. Administrators maintain buses, categories, users and booking reports.',
    'roles' => ['Admin', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'buses' => [
            'title' => 'Bus search',
            'fields' => [
                'name' => ['label' => 'Bus name / number', 'type' => 'text', 'required' => true],
                'origin' => ['label' => 'Origin', 'type' => 'text', 'required' => true],
                'destination' => ['label' => 'Destination', 'type' => 'text', 'required' => true],
                'date' => ['label' => 'Departure date', 'type' => 'date', 'required' => true],
                'time' => ['label' => 'Departure time', 'type' => 'time', 'required' => true],
                'category' => ['label' => 'Bus category', 'type' => 'select', 'required' => true, 'ref' => 'categories'],
                'capacity' => ['label' => 'Seat capacity', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 120],
                'price' => [
                    'label' => 'Fare (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'photo' => [
                    'label' => 'Bus photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample photo', 'type' => 'asset', 'required' => true],
                'location' => ['label' => 'Pickup location', 'type' => 'text', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Greenline 402',
                    'origin' => 'Chennai',
                    'destination' => 'Madurai',
                    'date' => '@+7d',
                    'time' => '09:30',
                    'category' => 'categories-1',
                    'capacity' => 10,
                    'price' => 680,
                    'description' => 'Local demonstration schedule.',
                    'numbered' => true,
                    'sample' => 'assets/images/bus.jpg',
                    'location' => 'Central terminal',
                ],
            ],
            'filters' => ['origin', 'destination', 'date', 'time', 'category'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'buses', 'tickets', ['User'], $user, false);
            },
            'intro' => 'Search scheduled departures and check seat availability before booking.',
            'display' => ['name', 'origin', 'destination', 'date', 'time', 'category', 'capacity', 'price', 'sample', 'photo'],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['numbered'] = true;
                return $record;
            },
        ],
        'categories' => [
            'title' => 'Bus categories',
            'fields' => [
                'name' => ['label' => 'Category', 'type' => 'text', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Volvo'],
                ['name' => 'Sleeper'],
                ['name' => 'Express'],
            ],
            'filters' => [],
        ],
        'tickets' => [
            'title' => 'Bookings',
            'fields' => [
                'resource' => ['label' => 'Bus', 'type' => 'select', 'required' => true, 'ref' => 'buses'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'age' => ['label' => 'Passenger age', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 120],
                'seat' => ['label' => 'Seat number', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 120],
                'email' => ['label' => 'Passenger email', 'type' => 'email', 'required' => true],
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
            'ownEdit' => false,
            'noDelete' => true,
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Amount (₹)', 'type' => 'text', 'required' => true],
                'paid' => ['label' => 'Simulated paid (₹)', 'type' => 'text', 'required' => true],
                'refund' => ['label' => 'Simulated refund (₹)', 'type' => 'text', 'required' => true],
                'transaction' => ['label' => 'Payment reference', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'confirmation',
            'prefix' => 'BUS',
            'actions' => [
                'cancel' => [
                    'label' => 'Cancel booking',
                    'roles' => ['User'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'tickets', 'catalogue' => 'buses', 'queue' => false]);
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
                        $data['records']['tickets'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
            'display' => ['resource', 'start', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                return makeBooking($record, $prior, $data, ['key' => 'tickets', 'catalogue' => 'buses', 'queue' => false]);
            },
            'intro' => 'Use Search to check a ticket reference. Confirmations and payments are simulated. Cancellation returns 80% before the travel date and 50% on the travel date.',
        ],
        'news' => [
            'title' => 'Bus news',
            'fields' => [
                'name' => ['label' => 'Headline', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Update', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Terminal update', 'description' => 'Board at Central terminal, bay 4.'],
            ],
            'filters' => [],
        ],
        'comments' => [
            'title' => 'Comments',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['User'],
            'create' => ['User'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
        ],
        'reports' => [
            'title' => 'Booking reports',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                showReport(rows($data, 'tickets'), 'status', ['paid', 'refund']);
            },
        ],
    ],
    'info' => [],
    'reset' => true,
];
