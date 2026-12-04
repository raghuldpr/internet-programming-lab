<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/shop.php';

$app = [
    'title' => 'Agri Mart',
    'experiment' => 'CSA45 · Set 06 · Question 2',
    'description' => 'Buy farm supplies using a demo wallet or other simulated payment. Farmers manage products and their own orders.',
    'roles' => ['Farmer', 'Customer'],
    'register' => ['Farmer', 'Customer'],
    'accounts' => [],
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
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Seeds', 'Fertilizers', 'Pesticides', 'Equipment'],
                ],
                'photo' => [
                    'label' => 'Product photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample image', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Farmer'],
            'manage' => [],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Millet seeds',
                    'price' => 130,
                    'stock' => 15,
                    'description' => 'Sample inventory item for the lab.',
                    'category' => 'Seeds',
                    'owner' => 'farmer',
                    'sample' => 'assets/images/seeds.jpg',
                ],
                [
                    'name' => 'Compost mix',
                    'price' => 210,
                    'stock' => 15,
                    'description' => 'Sample inventory item for the lab.',
                    'category' => 'Fertilizers',
                    'owner' => 'farmer',
                    'sample' => 'assets/images/compost.jpg',
                ],
                [
                    'name' => 'Neem garden spray',
                    'price' => 185,
                    'stock' => 15,
                    'description' => 'Sample inventory item for the lab.',
                    'category' => 'Pesticides',
                    'owner' => 'farmer',
                    'sample' => 'assets/images/garden.jpg',
                ],
                [
                    'name' => 'Hand trowel',
                    'price' => 260,
                    'stock' => 15,
                    'description' => 'Sample inventory item for the lab.',
                    'category' => 'Equipment',
                    'owner' => 'farmer',
                    'sample' => 'assets/images/trowel.jpg',
                ],
            ],
            'filters' => ['category'],
            'price' => 'price',
            'ownEdit' => true,
            'ownDelete' => true,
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
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Lab wallet (demo)'],
                        ],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        checkout($data, $user, $values, true);
                    },
                    'class' => 'confirm',
                ],
            ],
        ],
        'orders' => [
            'title' => 'Order history',
            'fields' => [],
            'view' => ['Customer', 'Farmer'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'seeAll' => [],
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
                    'options' => ['Card (demo)', 'Net banking (demo)', 'Lab wallet (demo)'],
                ],
            ],
            'display' => ['items', 'total', 'status', 'shipping', 'transaction'],
            'receipt' => 'order receipt',
            'filters' => ['status', 'shipping'],
            'actions' => [
                'shipping' => [
                    'label' => 'Update shipping',
                    'roles' => ['Farmer'],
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
                    'roles' => ['Farmer'],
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
        'wallet' => [
            'title' => 'Demo wallet',
            'fields' => [],
            'view' => ['Customer'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => 'walletBalance',
            'actions' => [
                'topup' => [
                    'label' => 'Add demo funds',
                    'roles' => ['Customer'],
                    'fields' => [
                        'amount' => ['label' => 'Amount (₹)', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 10000],
                    ],
                    'record' => false,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['accounts'][$user['id']]['balance'] = round((float) ($user['balance'] ?? 0) + (float) $values['amount'],2);
                    },
                ],
            ],
        ],
        'sales' => [
            'title' => 'My sales',
            'fields' => [],
            'view' => ['Farmer'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'panel' => static function ($data, $user) {
                $orders = array_filter(rows($data,'orders'), fn($order) => $order['seller'] === $user['id']);
                showReport($orders,'status',['total']);
            },
        ],
    ],
    'info' => [],
    'otp' => true,
];
