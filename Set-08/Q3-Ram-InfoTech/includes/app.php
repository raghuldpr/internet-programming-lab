<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/shop.php';

$app = [
    'title' => 'Ram InfoTech',
    'experiment' => 'CSA45 · Set 08 · Question 3',
    'description' => 'Shop for laptops, schedule a repair, track service status or create a demo laptop rental agreement.',
    'roles' => ['Admin', 'Customer'],
    'register' => ['Admin', 'Customer'],
    'accounts' => ['Admin'],
    'sections' => [
        'products' => [
            'title' => 'Products',
            'fields' => [
                'name' => ['label' => 'Product', 'type' => 'text', 'required' => true],
                'price' => [
                    'label' => 'Price (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'stock' => ['label' => 'Available quantity', 'type' => 'number', 'required' => true, 'min' => 0, 'max' => 10000],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'model' => ['label' => 'Model number', 'type' => 'text', 'required' => true],
                'sample' => ['label' => 'Sample laptop', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'CampusBook 14',
                    'price' => 41500,
                    'stock' => 6,
                    'description' => 'Intel i5, 8 GB memory and 512 GB SSD.',
                    'model' => 'CB14-512',
                    'sample' => 'assets/images/campus.jpg',
                ],
                [
                    'name' => 'StudioBook 16',
                    'price' => 69200,
                    'stock' => 4,
                    'description' => 'Intel i7, 16 GB memory and 1 TB SSD.',
                    'model' => 'SB16-1T',
                    'sample' => 'assets/images/studio.jpg',
                ],
            ],
            'filters' => [],
            'price' => 'price',
            'ownEdit' => false,
            'ownDelete' => false,
            'intro' => 'Browse products by category or price. Sign in to add an available item to your cart.',
            'actions' => [
                'add_cart' => [
                    'label' => 'Add to cart',
                    'roles' => ['Customer'],
                    'fields' => [
                        'quantity' => ['label' => 'Quantity', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        addCart($data, $user, $row, $values);
                    },
                    'show' => static fn($row) => (int) $row['stock'] > 0,
                ],
            ],
        ],
        'cart' => [
            'title' => 'Cart and checkout',
            'fields' => [
                'quantity' => ['label' => 'Quantity', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
            ],
            'view' => ['Customer'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'columns' => [
                'name' => ['label' => 'Product', 'type' => 'text', 'required' => true],
                'price' => ['label' => 'Price when added (₹)', 'type' => 'text', 'required' => true],
                'variant' => ['label' => 'Option', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message', 'type' => 'text', 'required' => true],
            ],
            'ownEdit' => true,
            'ownDelete' => true,
            'display' => ['name', 'quantity', 'price'],
            'save' => static function ($record, $prior, &$data, $user) {
                return cartEdit($record, $prior, $data);
            },
            'panel' => 'cartTotal',
            'actions' => [
                'checkout' => [
                    'label' => 'Place order and simulate payment',
                    'roles' => ['Customer'],
                    'fields' => [
                        'address' => ['label' => 'Shipping address', 'type' => 'textarea', 'required' => true],
                        'method' => [
                            'label' => 'Simulated payment method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                        ],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        checkout($data, $user, $values, false);
                    },
                    'class' => 'confirm',
                ],
            ],
        ],
        'orders' => [
            'title' => 'Order history',
            'fields' => [],
            'view' => ['Customer', 'Admin'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'seeAll' => ['Admin'],
            'assigned' => 'seller',
            'columns' => [
                'items' => ['label' => 'Items', 'type' => 'text', 'required' => true],
                'total' => ['label' => 'Total (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'shipping' => ['label' => 'Shipping', 'type' => 'text', 'required' => true],
                'transaction' => ['label' => 'Payment reference', 'type' => 'text', 'required' => true],
                'address' => ['label' => 'Shipping address', 'type' => 'textarea', 'required' => true],
                'method' => [
                    'label' => 'Simulated payment method',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                ],
            ],
            'display' => ['items', 'total', 'status', 'shipping', 'transaction'],
            'receipt' => 'order receipt',
            'filters' => ['status', 'shipping'],
            'actions' => [
                'shipping' => [
                    'label' => 'Update shipping',
                    'roles' => ['Admin'],
                    'fields' => [
                        'value' => [
                            'label' => 'Update shipping',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Preparing', 'Shipped', 'Delivered', 'Received'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['orders'][$row['id']]['shipping'] = $values['value'];
                    },
                ],
                'status' => [
                    'label' => 'Update order status',
                    'roles' => ['Admin'],
                    'fields' => [
                        'value' => [
                            'label' => 'Update order status',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Confirmed', 'Processing', 'Completed', 'Cancelled'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['orders'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
        ],
        'repairs' => [
            'title' => 'Service requests and history',
            'fields' => [
                'name' => ['label' => 'Laptop model', 'type' => 'text', 'required' => true],
                'serial' => ['label' => 'Serial number', 'type' => 'text', 'required' => true],
                'start' => ['label' => 'Preferred visit', 'type' => 'date', 'required' => true],
                'problem' => ['label' => 'Problem description', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
            'receipt' => 'service ticket',
            'staffFields' => [
                'status' => [
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => false,
                    'options' => ['Submitted', 'Diagnosing', 'Repairing', 'Ready', 'Collected'],
                ],
                'solution' => ['label' => 'Service notes', 'type' => 'textarea', 'required' => false],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = ($record['status'] ?? '') ?: 'Submitted';
                return $record;
            },
        ],
        'rentals' => [
            'title' => 'Laptop rental agreements',
            'fields' => [
                'name' => ['label' => 'Laptop model', 'type' => 'text', 'required' => true],
                'start' => ['label' => 'Rental start', 'type' => 'date', 'required' => true],
                'end' => ['label' => 'Rental end', 'type' => 'date', 'required' => true],
                'reason' => ['label' => 'Rental purpose', 'type' => 'textarea', 'required' => true],
                'accept' => [
                    'label' => 'Agreement',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['I accept the demo rental terms'],
                ],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'receipt' => 'rental agreement',
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Demo rental fee (₹)', 'type' => 'text', 'required' => true],
                'terms' => ['label' => 'Terms', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                check($record['start'] >= date('Y-m-d') && $record['end'] > $record['start'], 'Enter valid rental dates.');
                $days = (new DateTimeImmutable($record['start']))->diff(new DateTimeImmutable($record['end']))->days;
                $record['amount'] = $days * 350;
                $record['terms'] = 'Return the sample laptop and charger by the rental end date.';
                $record['status'] = $prior['status'] ?? 'Pending';
                return $record;
            },
            'actions' => [
                'approve' => [
                    'label' => 'Update agreement status',
                    'roles' => ['Admin'],
                    'fields' => [
                        'value' => [
                            'label' => 'Update agreement status',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Pending', 'Approved', 'Returned', 'Rejected'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['rentals'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
        ],
        'guide' => [
            'title' => 'Troubleshooting guide',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Check the power cable and charger before opening a request. Save your work before restarting. For Wi-Fi problems, confirm airplane mode is off and reconnect to the network.',
        ],
    ],
    'info' => [],
    'approval' => ['Admin'],
];
