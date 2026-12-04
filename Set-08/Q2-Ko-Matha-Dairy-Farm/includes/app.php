<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/shop.php';

$app = [
    'title' => 'Ko-Matha Dairy Farm',
    'experiment' => 'CSA45 · Set 08 · Question 2',
    'description' => 'Browse dairy products and place a demo order. Staff maintain milk vendors, stock entries and periodic reports.',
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
                'category' => [
                    'label' => 'Product type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Milk', 'Curd', 'Cova sweet', 'Butter', 'Ghee'],
                ],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Fresh milk',
                    'price' => 58,
                    'stock' => 25,
                    'description' => 'One litre of chilled milk.',
                    'category' => 'Milk',
                ],
                [
                    'name' => 'Curd',
                    'price' => 48,
                    'stock' => 18,
                    'description' => 'Plain cultured curd.',
                    'category' => 'Curd',
                ],
                [
                    'name' => 'Cova sweet',
                    'price' => 95,
                    'stock' => 12,
                    'description' => 'A small pack of milk sweet.',
                    'category' => 'Cova sweet',
                ],
                [
                    'name' => 'Butter',
                    'price' => 110,
                    'stock' => 16,
                    'description' => 'Unsalted dairy butter.',
                    'category' => 'Butter',
                ],
                [
                    'name' => 'Ghee',
                    'price' => 290,
                    'stock' => 9,
                    'description' => 'A jar of clarified butter.',
                    'category' => 'Ghee',
                ],
            ],
            'filters' => ['category'],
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
        'vendors' => [
            'title' => 'Milk vendors',
            'fields' => [
                'name' => ['label' => 'Vendor name', 'type' => 'text', 'required' => true],
                'phone' => ['label' => 'Contact', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Pickup location', 'type' => 'text', 'required' => true],
            ],
            'view' => ['Admin'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Hill Dairy Cooperative', 'phone' => '555-0110', 'location' => 'Demo collection point'],
            ],
        ],
        'stock' => [
            'title' => 'Stock entries',
            'fields' => [
                'product' => ['label' => 'Product', 'type' => 'select', 'required' => true, 'ref' => 'products'],
                'vendor' => ['label' => 'Milk vendor', 'type' => 'select', 'required' => true, 'ref' => 'vendors'],
                'start' => ['label' => 'Stock date', 'type' => 'date', 'required' => true],
                'kind' => [
                    'label' => 'Stock movement',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Received', 'Removed'],
                ],
                'quantity' => ['label' => 'Quantity', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 10000],
            ],
            'view' => ['Admin'],
            'create' => ['Admin'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'product' => 'products-1',
                    'vendor' => 'vendors-1',
                    'start' => '@0d',
                    'kind' => 'Received',
                    'quantity' => 25,
                ],
            ],
            'noDelete' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                check(!$prior, 'Record a new adjustment instead of editing a stock entry.');
                check($record['start'] <= date('Y-m-d'), 'Stock dates cannot be in the future.');
                $item = reference($data,'products',$record['product']);
                $change = (int) $record['quantity'] * ($record['kind'] === 'Received' ? 1 : -1);
                check($item['stock'] + $change >= 0, 'Stock would fall below zero.');
                $data['records']['products'][$item['id']]['stock'] = $item['stock'] + $change;
                return $record;
            },
            'noEdit' => true,
        ],
        'daily' => [
            'title' => 'Daily stock report',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                $entries = rows($data,'stock');
                foreach ($entries as &$row) {
                    $row['period'] = substr($row['start'],0,10) . ' · ' . $row['kind'];
                }
                unset($row);
                showReport($entries,'period',['quantity']);
            },
        ],
        'monthly' => [
            'title' => 'Monthly stock report',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                $entries = rows($data,'stock');
                foreach ($entries as &$row) {
                    $row['period'] = substr($row['start'],0,7) . ' · ' . $row['kind'];
                }
                unset($row);
                showReport($entries,'period',['quantity']);
            },
        ],
        'yearly' => [
            'title' => 'Yearly stock report',
            'fields' => [],
            'view' => ['Admin'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                $entries = rows($data,'stock');
                foreach ($entries as &$row) {
                    $row['period'] = substr($row['start'],0,4) . ' · ' . $row['kind'];
                }
                unset($row);
                showReport($entries,'period',['quantity']);
            },
        ],
        'contact' => [
            'title' => 'Contact the farm',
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
    'info' => ['About Ko-Matha' => 'A sample local dairy shop for milk, curd, cova sweet, butter and ghee.'],
    'approval' => ['Admin'],
];
