<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Train Reservation System',
    'experiment' => 'CSA45 · Set 01 · Question 4',
    'description' => 'Search routes and classes, reserve a train seat and check the ticket PNR and refund status.',
    'roles' => ['Admin', 'Passenger'],
    'register' => ['Passenger'],
    'accounts' => ['Admin'],
    'sections' => [
        'trains' => [
            'title' => 'Train search',
            'fields' => [
                'name' => ['label' => 'Train name / number', 'type' => 'text', 'required' => true],
                'origin' => ['label' => 'Origin', 'type' => 'text', 'required' => true],
                'destination' => ['label' => 'Destination', 'type' => 'text', 'required' => true],
                'date' => ['label' => 'Departure date', 'type' => 'date', 'required' => true],
                'time' => ['label' => 'Departure time', 'type' => 'time', 'required' => true],
                'category' => [
                    'label' => 'Class',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Sleeper', 'AC 3 Tier', 'AC Chair'],
                ],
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
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Kovai Express 12675',
                    'origin' => 'Chennai',
                    'destination' => 'Coimbatore',
                    'date' => '@+7d',
                    'time' => '09:30',
                    'category' => 'Sleeper',
                    'capacity' => 3,
                    'price' => 520,
                    'description' => 'Local demonstration schedule.',
                    'numbered' => true,
                ],
                [
                    'name' => 'Nilgiri Express 12671',
                    'origin' => 'Chennai',
                    'destination' => 'Coimbatore',
                    'date' => '@+9d',
                    'time' => '18:00',
                    'category' => 'AC 3 Tier',
                    'capacity' => 5,
                    'price' => 910,
                    'description' => 'Local demonstration schedule.',
                    'numbered' => true,
                ],
                [
                    'name' => 'Intercity 22610',
                    'origin' => 'Chennai',
                    'destination' => 'Coimbatore',
                    'date' => '@+8d',
                    'time' => '14:00',
                    'category' => 'AC Chair',
                    'capacity' => 4,
                    'price' => 760,
                    'description' => 'Local demonstration schedule.',
                    'numbered' => true,
                ],
            ],
            'filters' => ['origin', 'destination', 'date', 'time', 'category'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'trains', 'tickets', ['Passenger'], $user, false);
            },
            'intro' => 'Search scheduled departures and check seat availability before booking.',
            'display' => ['name', 'origin', 'destination', 'date', 'time', 'category', 'capacity', 'price'],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['numbered'] = true;
                return $record;
            },
        ],
        'tickets' => [
            'title' => 'My tickets and PNR',
            'fields' => [
                'resource' => ['label' => 'Train', 'type' => 'select', 'required' => true, 'ref' => 'trains'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'age' => ['label' => 'Passenger age', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 120],
                'seat' => ['label' => 'Seat number', 'type' => 'number', 'required' => false, 'min' => 1, 'max' => 120],
                'email' => ['label' => 'Passenger email', 'type' => 'email', 'required' => true],
                'payment' => [
                    'label' => 'Simulated payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'view' => ['Passenger'],
            'create' => ['Passenger'],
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
            'prefix' => 'PNR',
            'actions' => [
                'cancel' => [
                    'label' => 'Cancel booking',
                    'roles' => ['Passenger'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'tickets', 'catalogue' => 'trains', 'queue' => true]);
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
                $source = reference($data, 'trains', $record['resource']);
                $active = bookingsInSlot($data, 'tickets', $record['resource'], $record['start'], $record['start'], '', $record['id']);
                $used = array_column(array_filter($active, fn($row) => $row['status'] === 'Confirmed'), 'seat');
                if ($record['seat'] === '') {
                    foreach (range(1, (int) $source['capacity']) as $seat) {
                        if (!in_array((string) $seat, $used, true)) { $record['seat'] = (string) $seat; break; }
                    }
                }
                return makeBooking($record, $prior, $data, ['key' => 'tickets', 'catalogue' => 'trains', 'queue' => true]);
            },
            'intro' => 'Use Search to check a ticket reference. Confirmations and payments are simulated. Choose a seat while available or leave it blank to join RAC or Waiting List. Cancellation returns 80% before the travel date and 50% on the travel date.',
        ],
    ],
    'info' => [],
];
