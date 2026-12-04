<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/shop.php';

$app = [
    'title' => 'Style Hub Fashion Shop',
    'experiment' => 'CSA45 · Set 03 · Question 2',
    'description' => 'Shop clothing, footwear and accessories, choose a size, and track purchases and exchanges.',
    'roles' => ['Admin', 'Customer'],
    'register' => ['Customer'],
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
                'group' => [
                    'label' => 'Department',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Men', 'Women', 'Children'],
                ],
                'category' => [
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Clothing', 'Footwear', 'Accessories'],
                ],
                'collection' => [
                    'label' => 'Collection',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Casual', 'Formal', 'Seasonal'],
                ],
                'sample' => ['label' => 'Sample image', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Oxford Shirt',
                    'price' => 950,
                    'stock' => 8,
                    'description' => 'Cotton button-down.',
                    'group' => 'Men',
                    'category' => 'Clothing',
                    'collection' => 'Formal',
                    'sample' => 'assets/images/shirt.jpg',
                ],
                [
                    'name' => 'Canvas Sneakers',
                    'price' => 1250,
                    'stock' => 8,
                    'description' => 'Low-top shoes with a rubber sole.',
                    'group' => 'Women',
                    'category' => 'Footwear',
                    'collection' => 'Casual',
                    'sample' => 'assets/images/shoes.jpg',
                ],
                [
                    'name' => 'Rain Jacket',
                    'price' => 790,
                    'stock' => 8,
                    'description' => 'Lightweight jacket with hood.',
                    'group' => 'Children',
                    'category' => 'Clothing',
                    'collection' => 'Seasonal',
                    'sample' => 'assets/images/jacket.jpg',
                ],
                [
                    'name' => 'Canvas Tote',
                    'price' => 390,
                    'stock' => 8,
                    'description' => 'Reusable tote with two pockets.',
                    'group' => 'Women',
                    'category' => 'Accessories',
                    'collection' => 'Casual',
                    'sample' => 'assets/images/bag.jpg',
                ],
            ],
            'filters' => ['group', 'category', 'collection'],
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
                        'variant' => [
                            'label' => 'Size',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['S', 'M', 'L', 'UK 4', 'UK 5', 'UK 6', 'One size'],
                        ],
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
            'display' => ['name', 'quantity', 'price', 'variant'],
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
        'returns' => [
            'title' => 'Returns and exchanges',
            'fields' => [
                'order' => ['label' => 'Order', 'type' => 'select', 'required' => true, 'ref' => 'orders', 'labelField' => 'id'],
                'type' => [
                    'label' => 'Request',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Return', 'Exchange'],
                ],
                'reason' => ['label' => 'Reason', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['Customer'],
            'create' => ['Customer'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'manageOnlyExisting' => true,
            'staffFields' => [
                'status' => [
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => false,
                    'options' => ['Requested', 'Approved', 'Rejected'],
                ],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                $record['status'] = ($record['status'] ?? '') ?: 'Requested';
                return $record;
            },
        ],
        'guide' => [
            'title' => 'Size guide',
            'fields' => [],
            'view' => ['*'],
            'create' => [],
            'manage' => [],
            'private' => false,
            'seed' => [],
            'intro' => 'Clothing chest: S 86–91 cm, M 92–98 cm, L 99–105 cm. Footwear: UK 4 ≈ 23 cm, UK 5 ≈ 24 cm, UK 6 ≈ 25 cm.',
        ],
        'reviews' => [
            'title' => 'Product reviews',
            'fields' => [
                'resource' => ['label' => 'Product', 'type' => 'select', 'required' => true, 'ref' => 'products'],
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
    ],
    'info' => [],
];
