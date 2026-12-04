<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Wanderlust Travels',
    'experiment' => 'CSA45 · Set 05 · Question 4',
    'description' => 'Explore destinations, food and routes, then book accommodation with a simulated payment.',
    'roles' => ['Admin', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'destinations' => [
            'title' => 'Destinations and itineraries',
            'fields' => [
                'name' => ['label' => 'Destination', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Tourism and itinerary', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Ooty day trip',
                    'description' => 'Morning at the botanical garden, lunch near Charing Cross and a lake walk in the evening.',
                ],
                [
                    'name' => 'Madurai weekend',
                    'description' => 'Explore the old town and try the morning flower market.',
                ],
            ],
            'filters' => [],
        ],
        'food' => [
            'title' => 'Food guide',
            'fields' => [
                'name' => ['label' => 'Restaurant or dish', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Food details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Hill market tea',
                    'location' => 'Ooty',
                    'description' => 'Try fresh local tea along the market lane.',
                ],
            ],
            'filters' => [],
        ],
        'hotels' => [
            'title' => 'Hostels and hotels',
            'fields' => [
                'name' => ['label' => 'Accommodation', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Destination', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Accommodation details', 'type' => 'textarea', 'required' => true],
                'capacity' => ['label' => 'Available rooms', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 20],
                'price' => [
                    'label' => 'Nightly rate (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Hill View Hostel',
                    'location' => 'Ooty',
                    'description' => 'Shared kitchen and mountain view.',
                    'capacity' => 4,
                    'price' => 850,
                ],
            ],
            'filters' => ['location'],
            'price' => 'price',
            'panel' => static function ($data, $user) {
                showAvailability($data, 'hotels', 'bookings', ['User'], $user, true);
            },
        ],
        'routes' => [
            'title' => 'Route guide',
            'fields' => [
                'name' => ['label' => 'Route', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Origin', 'type' => 'text', 'required' => true],
                'destination' => ['label' => 'Destination', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Route details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Nilgiri route',
                    'location' => 'Coimbatore',
                    'destination' => 'Ooty',
                    'description' => 'Mettupalayam → Coonoor → Ooty.',
                ],
            ],
            'filters' => [],
        ],
        'bookings' => [
            'title' => 'My accommodation bookings',
            'fields' => [
                'resource' => ['label' => 'Accommodation', 'type' => 'select', 'required' => true, 'ref' => 'hotels'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'end' => ['label' => 'Check-out date', 'type' => 'date', 'required' => true],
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
                        cancelBooking($row, $data, ['key' => 'bookings', 'catalogue' => 'hotels', 'nights' => true]);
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
                return makeBooking($record, $prior, $data, ['key' => 'bookings', 'catalogue' => 'hotels', 'nights' => true]);
            },
        ],
    ],
    'info' => [],
];
