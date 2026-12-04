<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Beauty Parlour Appointment Booking',
    'experiment' => 'CSA45 · Set 02 · Question 3',
    'description' => 'Find beauty services and stylists, reserve appointments and manage the salon calendar.',
    'roles' => ['Staff', 'Customer'],
    'register' => ['Customer'],
    'accounts' => ['Staff'],
    'sections' => [
        'stylists' => [
            'title' => 'Salons and stylists',
            'fields' => [
                'name' => ['label' => 'Stylist', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Parlour and location', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Stylist profile', 'type' => 'textarea', 'required' => true],
                'service' => [
                    'label' => 'Service',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Haircut', 'Facial', 'Bridal makeup'],
                ],
                'opens' => ['label' => 'First appointment', 'type' => 'time', 'required' => true],
                'closes' => ['label' => 'Last appointment', 'type' => 'time', 'required' => true],
                'price' => [
                    'label' => 'Service fee (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Staff'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Meera',
                    'location' => 'Lotus Parlour, Chennai',
                    'description' => 'Stylist specializing in short hair and layered cuts.',
                    'service' => 'Haircut',
                    'opens' => '09:00',
                    'closes' => '18:30',
                    'price' => 450,
                ],
                [
                    'name' => 'Lakshmi',
                    'location' => 'Lotus Parlour, Chennai',
                    'description' => 'Makeup and skin care specialist.',
                    'service' => 'Facial',
                    'opens' => '10:00',
                    'closes' => '18:00',
                    'price' => 700,
                ],
            ],
            'filters' => ['location', 'service'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'stylists', 'appointments', ['Customer', 'Staff'], $user, false);
            },
        ],
        'appointments' => [
            'title' => 'Appointment calendar',
            'fields' => [
                'resource' => ['label' => 'Service and stylist', 'type' => 'select', 'required' => true, 'ref' => 'stylists'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'time' => ['label' => 'Appointment time', 'type' => 'time', 'required' => true],
                'phone' => ['label' => 'Phone', 'type' => 'text', 'required' => true],
                'payment' => [
                    'label' => 'Simulated payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Full payment (demo)', 'Half deposit (demo)', 'Pay later'],
                ],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
            'manage' => ['Staff'],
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
                'contact' => ['label' => 'Simulated contact log', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'confirmation',
            'prefix' => 'BOOK',
            'actions' => [
                'cancel' => [
                    'label' => 'Cancel booking',
                    'roles' => ['Customer'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'appointments', 'catalogue' => 'stylists', 'locks' => 'locks']);
                    },
                    'show' => static fn($row) => !in_array($row['status'], ['Cancelled','Completed','Expired','Rejected'], true),
                    'class' => 'danger',
                ],
                'status' => [
                    'label' => 'Update status',
                    'roles' => ['Staff'],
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
                'contact' => [
                    'label' => 'Log demo SMS or call',
                    'roles' => ['Staff'],
                    'fields' => [
                        'channel' => [
                            'label' => 'Contact method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Simulated SMS', 'Simulated call'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['appointments'][$row['id']]['contact'] = $values['channel'] . ' recorded at ' . date('H:i');
                    },
                ],
                'deposit' => [
                    'label' => 'Pay half deposit (demo)',
                    'roles' => ['Customer'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Unpaid' && $row['expires'] >= time(), 'This reservation has expired or was already paid.');
                        $item = &$data['records']['appointments'][$row['id']];
                        $item['status'] = 'Confirmed';
                        $item['payment'] = 'Half deposit (demo)';
                        $item['paid'] = round($item['amount'] / 2, 2);
                        $item['transaction'] = newId('PAY');
                    },
                    'show' => static fn($row) => $row['status'] === 'Unpaid' && $row['expires'] >= time(),
                    'class' => 'confirm',
                ],
            ],
            'display' => ['resource', 'start', 'time', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                if ($user['role'] === 'Staff' && !empty($record['customer'])) $record['owner'] = $record['customer'];
                $record['customer'] = $record['owner'];
                return makeBooking($record,$prior,$data,['key'=>'appointments','catalogue'=>'stylists','locks'=>'locks']);
            },
            'intro' => 'Book a service or edit your appointment. Pay-later reservations expire after 15 minutes; full and half-deposit payments are simulated.',
            'staffFields' => [
                'customer' => [
                    'label' => 'Customer (for staff bookings)',
                    'type' => 'select',
                    'required' => false,
                    'account' => ['Customer'],
                    'directory' => true,
                ],
            ],
            'tick' => static function (&$data) {
                foreach ($data['records']['appointments'] ?? [] as $id => $row) {
                    if ($row['status'] === 'Unpaid' && $row['expires'] < time()) $data['records']['appointments'][$id]['status'] = 'Expired';
                }
            },
        ],
        'locks' => [
            'title' => 'Locked hours',
            'fields' => [
                'resource' => ['label' => 'Stylist', 'type' => 'select', 'required' => true, 'ref' => 'stylists'],
                'start' => ['label' => 'Date', 'type' => 'date', 'required' => true],
                'time' => ['label' => 'Time', 'type' => 'time', 'required' => true],
            ],
            'view' => ['Staff'],
            'create' => [],
            'manage' => ['Staff'],
            'private' => false,
            'seed' => [],
        ],
        'feedback' => [
            'title' => 'Customer feedback',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
            'manage' => ['Staff'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
        ],
    ],
    'info' => [],
];
