<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/shop.php';

$app = [
    'title' => 'Artistry Hub',
    'experiment' => 'CSA45 · Set 07 · Question 4',
    'description' => 'Explore Emily Harris’s sample portfolio, publications and exhibitions. Browse prints or send a booking enquiry.',
    'roles' => ['Admin', 'Visitor'],
    'register' => ['Visitor'],
    'accounts' => ['Admin'],
    'sections' => [
        'about' => [
            'title' => 'About Emily Harris',
            'fields' => [
                'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'biography' => ['label' => 'Biography and influences', 'type' => 'textarea', 'required' => true],
                'image' => ['label' => 'Portrait', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Emily Harris',
                    'biography' => 'Emily Harris is the featured artist for this portfolio exercise. She works in landscape studies and printmaking, drawing inspiration from coastal sketches, muted colours and field notebooks.',
                    'image' => 'assets/images/portrait.jpg',
                ],
            ],
            'filters' => [],
        ],
        'works' => [
            'title' => 'Artwork portfolio',
            'fields' => [
                'name' => ['label' => 'Artwork', 'type' => 'text', 'required' => true],
                'medium' => ['label' => 'Medium', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'image' => ['label' => 'Artwork', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Ridge Lines',
                    'medium' => 'Digital landscape study',
                    'description' => 'Warm light over overlapping ridges.',
                    'image' => 'assets/images/ridge.jpg',
                ],
                [
                    'name' => 'Low Tide',
                    'medium' => 'Digital landscape study',
                    'description' => 'Blue shapes mark the channels at low tide.',
                    'image' => 'assets/images/shore.jpg',
                ],
            ],
            'filters' => [],
        ],
        'events' => [
            'title' => 'Blog and exhibitions',
            'fields' => [
                'name' => ['label' => 'Headline', 'type' => 'text', 'required' => true],
                'start' => ['label' => 'Date', 'type' => 'date', 'required' => true],
                'description' => ['label' => 'Post or event details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'From field sketch to print',
                    'start' => '@-12d',
                    'description' => 'Thumbnail compositions helped Emily reduce each view to three broad shapes.',
                ],
                [
                    'name' => 'Small Works Exhibition',
                    'start' => '@+22d',
                    'description' => 'Sample exhibit featuring the Ridge Lines and Low Tide studies.',
                ],
            ],
            'filters' => [],
        ],
        'bibliography' => [
            'title' => 'Bibliography',
            'fields' => [
                'name' => ['label' => 'Publication', 'type' => 'text', 'required' => true],
                'start' => ['label' => 'Release date', 'type' => 'date', 'required' => true],
                'identifier' => ['label' => 'Identifier', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Publication details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Notes on Looking',
                    'start' => '2025-07-08',
                    'identifier' => 'EH-LAB-001',
                    'description' => 'A sample catalogue of landscape studies.',
                ],
            ],
            'filters' => [],
        ],
        'media' => [
            'title' => 'Media and interviews',
            'fields' => [
                'name' => ['label' => 'Media title', 'type' => 'text', 'required' => true],
                'kind' => [
                    'label' => 'Media type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Photo', 'Interview', 'Video'],
                ],
                'description' => ['label' => 'Caption or interview', 'type' => 'textarea', 'required' => true],
                'sample' => ['label' => 'Media', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Studio study',
                    'kind' => 'Photo',
                    'description' => 'A colour study for Low Tide.',
                    'sample' => 'assets/images/shore.jpg',
                ],
                [
                    'name' => 'Interview with Emily',
                    'kind' => 'Interview',
                    'description' => 'What starts a painting? “Usually a small note about light or the wind.”',
                ],
                [
                    'name' => 'Studio process video',
                    'kind' => 'Video',
                    'description' => 'Local video placeholder for the sample portfolio.',
                ],
            ],
            'filters' => [],
        ],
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
                    'options' => ['Prints', 'Merchandise'],
                ],
                'sample' => ['label' => 'Sample image', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Ridge Lines print',
                    'price' => 540,
                    'stock' => 12,
                    'description' => 'An A4 print from the study series.',
                    'category' => 'Prints',
                    'sample' => 'assets/images/ridge.jpg',
                ],
                [
                    'name' => 'Low Tide postcard',
                    'price' => 95,
                    'stock' => 20,
                    'description' => 'A postcard featuring Low Tide.',
                    'category' => 'Merchandise',
                    'sample' => 'assets/images/shore.jpg',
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
                    'roles' => ['Visitor'],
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
            'view' => ['Visitor'],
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
                    'roles' => ['Visitor'],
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
            'view' => ['Visitor', 'Admin'],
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
        'contact' => [
            'title' => 'Contact Emily',
            'fields' => [
                'name' => ['label' => 'Subject', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Message', 'type' => 'textarea', 'required' => true],
                'kind' => [
                    'label' => 'Message type',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Booking enquiry', 'Fan message'],
                ],
                'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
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
    'homeTitle' => 'Emily Harris · Portfolio',
    'home' => static function ($data, $user) {
        echo '<p><a href="?section=works&amp;show=works-1"><img class="thumb" src="assets/images/ridge.jpg" alt="Ridge Lines landscape study"></a> ';
        echo '<a href="?section=works&amp;show=works-2"><img class="thumb" src="assets/images/shore.jpg" alt="Low Tide landscape study"></a></p>';
    },
];
