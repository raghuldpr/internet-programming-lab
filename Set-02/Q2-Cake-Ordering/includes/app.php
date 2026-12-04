<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/shop.php';

$app = [
    'title' => 'Online Cake Ordering System',
    'experiment' => 'CSA45 · Set 02 · Question 2',
    'description' => 'Browse cakes by flavor, occasion and price, customize an order and track delivery.',
    'roles' => ['Admin', 'Student'],
    'register' => ['Student'],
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
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Birthday', 'Celebration', 'Custom'],
                ],
                'flavor' => [
                    'label' => 'Flavor',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Chocolate', 'Vanilla', 'Fruit'],
                ],
                'occasion' => [
                    'label' => 'Occasion',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Birthday', 'Anniversary', 'Other'],
                ],
                'photo' => [
                    'label' => 'Upload cake image',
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
                    'name' => 'Chocolate Celebration Cake',
                    'price' => 680,
                    'stock' => 7,
                    'description' => 'Chocolate sponge with ganache.',
                    'category' => 'Birthday',
                    'flavor' => 'Chocolate',
                    'occasion' => 'Birthday',
                    'sample' => 'assets/images/cake.jpg',
                ],
                [
                    'name' => 'Vanilla Berry Cake',
                    'price' => 830,
                    'stock' => 6,
                    'description' => 'Vanilla sponge, berry filling and whipped topping.',
                    'category' => 'Celebration',
                    'flavor' => 'Vanilla',
                    'occasion' => 'Anniversary',
                    'sample' => 'assets/images/vanilla.jpg',
                ],
            ],
            'filters' => ['category', 'flavor', 'occasion'],
            'price' => 'price',
            'ownEdit' => false,
            'ownDelete' => false,
            'intro' => 'Browse products by category or price. Sign in to add an available item to your cart.',
            'actions' => [
                'add_cart' => [
                    'label' => 'Add to cart',
                    'roles' => ['Student'],
                    'fields' => [
                        'quantity' => ['label' => 'Quantity', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
                        'variant' => [
                            'label' => 'Cake size',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['500 g', '1 kg', '2 kg'],
                        ],
                        'message' => ['label' => 'Personalized cake message', 'type' => 'text', 'required' => false],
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
            'view' => ['Student'],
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
            'display' => ['name', 'quantity', 'price', 'variant', 'message'],
            'save' => static function ($record, $prior, &$data, $user) {
                return cartEdit($record, $prior, $data);
            },
            'panel' => 'cartTotal',
            'actions' => [
                'checkout' => [
                    'label' => 'Place order and simulate payment',
                    'roles' => ['Student'],
                    'fields' => [
                        'address' => ['label' => 'Shipping address', 'type' => 'textarea', 'required' => true],
                        'method' => [
                            'label' => 'Simulated payment method',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Card (demo)', 'Net banking (demo)', 'Wallet (demo)'],
                        ],
                        'zone' => ['label' => 'Shipping location', 'type' => 'select', 'required' => true, 'ref' => 'zones'],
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
            'view' => ['Student', 'Admin'],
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
                'zone' => ['label' => 'Shipping location', 'type' => 'select', 'required' => true, 'ref' => 'zones'],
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
        'zones' => [
            'title' => 'Shipping locations',
            'fields' => [
                'name' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'details' => ['label' => 'Delivery details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Chennai', 'details' => 'Delivery available from 10:00 to 18:00.'],
                ['name' => 'Madurai', 'details' => 'Order at least one day ahead.'],
            ],
            'filters' => [],
        ],
    ],
    'info' => [],
];
