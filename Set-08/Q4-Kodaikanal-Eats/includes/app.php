<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/booking.php';

$app = [
    'title' => 'Kodaikanal Eats',
    'experiment' => 'CSA45 · Set 08 · Question 4',
    'description' => 'Find restaurants by cuisine, location and rating, reserve a table or book a room at seasonal or standard rates.',
    'roles' => ['Admin', 'Customer'],
    'register' => ['Admin', 'Customer'],
    'accounts' => ['Admin'],
    'sections' => [
        'restaurants' => [
            'title' => 'Restaurants and menus',
            'fields' => [
                'name' => ['label' => 'Restaurant', 'type' => 'text', 'required' => true],
                'cuisine' => [
                    'label' => 'Cuisine',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['South Indian', 'Continental', 'Café'],
                ],
                'location' => ['label' => 'Area', 'type' => 'text', 'required' => true],
                'rating' => [
                    'label' => 'Sample rating',
                    'type' => 'number',
                    'required' => true,
                    'min' => 1,
                    'max' => 5,
                    'step' => '0.1',
                ],
                'opens' => ['label' => 'First reservation', 'type' => 'time', 'required' => true],
                'closes' => ['label' => 'Last reservation', 'type' => 'time', 'required' => true],
                'capacity' => ['label' => 'Tables per slot', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 50],
                'guests' => [
                    'label' => 'Maximum guests per table',
                    'type' => 'number',
                    'required' => true,
                    'min' => 1,
                    'max' => 20,
                ],
                'menu' => ['label' => 'Menu', 'type' => 'textarea', 'required' => true],
                'photo' => [
                    'label' => 'Restaurant photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample photo', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Lake View Table',
                    'cuisine' => 'South Indian',
                    'location' => 'Lake Road',
                    'rating' => '4.6',
                    'opens' => '11:00',
                    'closes' => '21:00',
                    'capacity' => 6,
                    'guests' => 6,
                    'menu' => 'Mini meals, dosa and filter coffee.',
                    'sample' => 'assets/images/dining.jpg',
                ],
                [
                    'name' => 'Pine Café',
                    'cuisine' => 'Café',
                    'location' => 'Upper Bazaar',
                    'rating' => '4.4',
                    'opens' => '10:00',
                    'closes' => '19:30',
                    'capacity' => 4,
                    'guests' => 4,
                    'menu' => 'Sandwiches, soups, coffee and pastries.',
                ],
            ],
            'filters' => ['cuisine', 'location', 'rating'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'restaurants', 'tables', ['Customer'], $user, false);
            },
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['opens'] < $record['closes'], 'Closing time must follow opening time.');
                return $record;
            },
        ],
        'tables' => [
            'title' => 'Table reservations',
            'fields' => [
                'resource' => ['label' => 'Restaurant', 'type' => 'select', 'required' => true, 'ref' => 'restaurants'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'time' => ['label' => 'Dining slot', 'type' => 'time', 'required' => true],
                'guests' => ['label' => 'Number of guests', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 20],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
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
                    'roles' => ['Customer'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'tables', 'catalogue' => 'restaurants']);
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
                        $data['records']['tables'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
            'display' => ['resource', 'start', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                return makeBooking($record, $prior, $data, ['key' => 'tables', 'catalogue' => 'restaurants']);
            },
            'intro' => 'Select a dining date and time to reserve a table.',
        ],
        'suites' => [
            'title' => 'Rooms and suites',
            'fields' => [
                'name' => ['label' => 'Room', 'type' => 'text', 'required' => true],
                'type' => [
                    'label' => 'Room type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Single', 'Double', 'Deluxe'],
                ],
                'capacity' => ['label' => 'Rooms available', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 50],
                'price' => [
                    'label' => 'Non-seasonal night (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'season_price' => [
                    'label' => 'Seasonal night (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'description' => ['label' => 'Room details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Single Pine',
                    'type' => 'Single',
                    'capacity' => 3,
                    'price' => 1300,
                    'season_price' => 1900,
                    'description' => 'Single bed and breakfast.',
                ],
                [
                    'name' => 'Double Lake',
                    'type' => 'Double',
                    'capacity' => 3,
                    'price' => 2100,
                    'season_price' => 2700,
                    'description' => 'Two beds and lake view.',
                ],
                [
                    'name' => 'Deluxe Hill',
                    'type' => 'Deluxe',
                    'capacity' => 2,
                    'price' => 2900,
                    'season_price' => 3700,
                    'description' => 'Double bed and private balcony.',
                ],
            ],
            'filters' => ['type'],
            'panel' => static function ($data, $user) {
                showAvailability($data, 'suites', 'stays', ['Customer'], $user, true);
            },
        ],
        'stays' => [
            'title' => 'Suite bookings',
            'fields' => [
                'resource' => ['label' => 'Room or suite', 'type' => 'select', 'required' => true, 'ref' => 'suites'],
                'start' => ['label' => 'Arrival or travel date', 'type' => 'date', 'required' => true],
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'end' => ['label' => 'Check-out date', 'type' => 'date', 'required' => true],
                'season' => [
                    'label' => 'Pricing season',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Seasonal', 'Non-seasonal'],
                ],
                'payment' => [
                    'label' => 'Simulated payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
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
                    'roles' => ['Customer'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        cancelBooking($row, $data, ['key' => 'stays', 'catalogue' => 'suites', 'nights' => true]);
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
                        $data['records']['stays'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
            'display' => ['resource', 'start', 'name', 'status', 'amount', 'paid', 'refund'],
            'filters' => ['start', 'status'],
            'save' => static function ($record, $prior, &$data, $user) {
                $room = reference($data,'suites',$record['resource']);
                $quoted = $data;
                if ($record['season'] === 'Seasonal') $quoted['records']['suites'][$room['id']]['price'] = $room['season_price'];
                return makeBooking($record,$prior,$quoted,['key'=>'stays','catalogue'=>'suites','nights'=>true]);
            },
        ],
        'staff' => [
            'title' => 'Room attendant availability',
            'fields' => [
                'name' => ['label' => 'Room attendant', 'type' => 'text', 'required' => true],
                'start' => ['label' => 'Shift date', 'type' => 'date', 'required' => true],
                'time' => ['label' => 'Shift starts', 'type' => 'time', 'required' => true],
                'availability' => [
                    'label' => 'Availability',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Available', 'Unavailable'],
                ],
            ],
            'view' => ['Admin'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Demo attendant Kumar', 'start' => '@0d', 'time' => '10:00', 'availability' => 'Available'],
            ],
        ],
        'offers' => [
            'title' => 'Special offers',
            'fields' => [
                'name' => ['label' => 'Offer', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Terms', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Weekday lunch menu',
                    'description' => 'Sample lunch menu available on weekdays until 14:30.',
                ],
            ],
            'filters' => [],
        ],
        'reviews' => [
            'title' => 'Restaurant reviews',
            'fields' => [
                'resource' => ['label' => 'Restaurant', 'type' => 'select', 'required' => true, 'ref' => 'restaurants'],
                'stars' => ['label' => 'Stars (1–5)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 5],
                'message' => ['label' => 'Review', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Customer'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [],
            'staffFields' => [
                'response' => ['label' => 'Staff response', 'type' => 'text', 'required' => true],
            ],
            'manageOnlyExisting' => true,
        ],
        'contact' => [
            'title' => 'Contact Kodaikanal Eats',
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
    'info' => [],
    'approval' => ['Admin'],
];
