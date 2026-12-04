<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Rent Ride',
    'experiment' => 'CSA45 · Set 06 · Question 4',
    'description' => 'Find vehicles by type, duration and location, request a rental, and track approval and check-in.',
    'roles' => ['Admin', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'vehicles' => [
            'title' => 'Vehicles and availability',
            'fields' => [
                'name' => ['label' => 'Vehicle', 'type' => 'text', 'required' => true],
                'type' => [
                    'label' => 'Vehicle type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Car', 'Truck', 'SUV'],
                ],
                'location' => ['label' => 'Pickup location', 'type' => 'text', 'required' => true],
                'duration' => [
                    'label' => 'Rental duration',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Daily', 'Weekly', 'Daily and weekly'],
                ],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'price' => [
                    'label' => 'Daily rate (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'photo' => [
                    'label' => 'Vehicle photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample image', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'City Hatchback',
                    'type' => 'Car',
                    'location' => 'Chennai',
                    'duration' => 'Daily',
                    'description' => 'Five seats and manual transmission.',
                    'price' => 1350,
                    'sample' => 'assets/images/car.jpg',
                ],
                [
                    'name' => 'Cargo Truck',
                    'type' => 'Truck',
                    'location' => 'Chennai',
                    'duration' => 'Daily and weekly',
                    'description' => 'Light cargo carrier.',
                    'price' => 2250,
                    'sample' => 'assets/images/truck.jpg',
                ],
                [
                    'name' => 'Hill SUV',
                    'type' => 'SUV',
                    'location' => 'Madurai',
                    'duration' => 'Weekly',
                    'description' => 'Seven seats and automatic transmission.',
                    'price' => 1950,
                    'sample' => 'assets/images/suv.jpg',
                ],
            ],
            'filters' => ['type', 'location', 'duration'],
            'price' => 'price',
            'panel' => static function ($data, $user) {
                showAvailability($data, 'vehicles', 'rentals', ['User'], $user, true);
            },
        ],
        'rentals' => [
            'title' => 'Reservations and history',
            'fields' => [
                'resource' => ['label' => 'Vehicle', 'type' => 'select', 'required' => true, 'ref' => 'vehicles'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'end' => ['label' => 'Check-out date', 'type' => 'date', 'required' => true],
                'phone' => ['label' => 'Customer number', 'type' => 'text', 'required' => true],
                'address' => ['label' => 'Customer address', 'type' => 'textarea', 'required' => true],
                'time' => ['label' => 'Pickup time', 'type' => 'time', 'required' => true],
                'kind' => [
                    'label' => 'Rental type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Daily', 'Weekly'],
                ],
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
                'checkin' => ['label' => 'Check-in details', 'type' => 'text', 'required' => true],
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
                        cancelBooking($row, $data, ['key' => 'rentals', 'catalogue' => 'vehicles', 'nights' => true, 'status' => 'Pending']);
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
                        $data['records']['rentals'][$row['id']]['status'] = $values['value'];
                    },
                ],
                'checkin' => [
                    'label' => 'Submit pickup check-in',
                    'roles' => ['User'],
                    'fields' => [
                        'details' => ['label' => 'Check-in details', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        check(in_array($row['status'],['Approved','Confirmed'],true),'Wait for booking approval.');
                        $data['records']['rentals'][$row['id']]['checkin'] = $values['details'];
                        $data['records']['rentals'][$row['id']]['status'] = 'Checked in';
                    },
                ],
            ],
            'display' => ['resource', 'start', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                $vehicle = reference($data,'vehicles',$record['resource']);
                check($vehicle['duration'] === 'Daily and weekly' || $vehicle['duration'] === $record['kind'], 'This rental type is unavailable for that vehicle.');
                if ($record['kind'] === 'Weekly') {
                    $length = (new DateTimeImmutable($record['start']))->diff(new DateTimeImmutable($record['end']))->days;
                    check($length >= 7 && $length % 7 === 0, 'Choose full weeks for weekly rentals.');
                }
                return makeBooking($record,$prior,$data,['key'=>'rentals','catalogue'=>'vehicles','nights'=>true,'status'=>'Pending']);
            },
            'intro' => 'Reserve a vehicle and wait for admin approval. Enter check-in details after the booking is approved.',
        ],
        'reviews' => [
            'title' => 'Vehicle reviews',
            'fields' => [
                'resource' => ['label' => 'Vehicle', 'type' => 'select', 'required' => true, 'ref' => 'vehicles'],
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
    ],
    'info' => [],
];
