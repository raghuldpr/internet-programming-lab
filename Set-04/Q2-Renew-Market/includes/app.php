<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Renew Market',
    'experiment' => 'CSA45 · Set 04 · Question 2',
    'description' => 'Buyers can find second-hand items and negotiate with sellers. Administrators manage listings and logistics.',
    'roles' => ['Admin', 'Buyer', 'Seller'],
    'register' => ['Buyer', 'Seller'],
    'accounts' => ['Admin'],
    'sections' => [
        'categories' => [
            'title' => 'Marketplace categories',
            'fields' => [
                'name' => ['label' => 'Category', 'type' => 'text', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                ['name' => 'Furniture'],
                ['name' => 'Electronics'],
                ['name' => 'Clothing'],
                ['name' => 'Collectibles'],
            ],
            'filters' => [],
        ],
        'items' => [
            'title' => 'Second-hand listings',
            'fields' => [
                'name' => ['label' => 'Item', 'type' => 'text', 'required' => true],
                'category' => ['label' => 'Category', 'type' => 'select', 'required' => true, 'ref' => 'categories'],
                'condition' => [
                    'label' => 'Condition',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Like new', 'Good', 'Fair'],
                ],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'price' => [
                    'label' => 'Price (₹)',
                    'type' => 'number',
                    'required' => true,
                    'min' => 0,
                    'max' => 100000000,
                    'step' => '0.01',
                ],
                'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'photo' => [
                    'label' => 'Item photo',
                    'type' => 'file',
                    'required' => false,
                    'accept' => ['image/jpeg', 'image/png', 'image/webp'],
                ],
                'sample' => ['label' => 'Sample image', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => ['Seller'],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Teak study chair',
                    'category' => 'categories-1',
                    'condition' => 'Good',
                    'location' => 'Chennai',
                    'price' => 1100,
                    'description' => 'Solid wood chair with minor scuffs.',
                    'owner' => 'seller',
                    'sample' => 'assets/images/chair.jpg',
                ],
                [
                    'name' => 'Used camera bag',
                    'category' => 'categories-2',
                    'condition' => 'Like new',
                    'location' => 'Madurai',
                    'price' => 530,
                    'description' => 'Padded compartments and rain cover.',
                    'owner' => 'seller',
                ],
            ],
            'filters' => ['category', 'condition', 'location'],
            'ownEdit' => true,
            'ownDelete' => true,
            'price' => 'price',
            'actions' => [
                'favorite' => [
                    'label' => 'Save favourite',
                    'roles' => ['Buyer'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        foreach (rows($data,'favourites') as $item) check($item['owner'] !== $user['id'] || $item['item'] !== $row['id'], 'Already saved.');
                        $id = newId('FAV');
                        $data['records']['favourites'][$id] = ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),'item'=>$row['id'],'name'=>$row['name']];
                    },
                ],
                'buy' => [
                    'label' => 'Buy or negotiate',
                    'roles' => ['Buyer'],
                    'fields' => [
                        'amount' => [
                            'label' => 'Offer price (₹)',
                            'type' => 'number',
                            'required' => true,
                            'min' => 0,
                            'max' => 100000000,
                            'step' => '0.01',
                        ],
                        'message' => ['label' => 'Message to seller', 'type' => 'textarea', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $id = newId('ORDER');
                        $data['records']['orders'][$id] = ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),
                            'seller'=>$row['owner'],'item'=>$row['id'],'name'=>$row['name'],'amount'=>$values['amount'],'message'=>$values['message'],'status'=>'Pending'];
                    },
                ],
            ],
        ],
        'favourites' => [
            'title' => 'Favourites',
            'fields' => [],
            'view' => ['Buyer'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'ownDelete' => true,
            'columns' => [
                'name' => ['label' => 'Item', 'type' => 'text', 'required' => true],
            ],
        ],
        'orders' => [
            'title' => 'Transactions',
            'fields' => [],
            'view' => ['Buyer', 'Seller'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'assigned' => 'seller',
            'columns' => [
                'name' => ['label' => 'Item', 'type' => 'text', 'required' => true],
                'amount' => ['label' => 'Offer (₹)', 'type' => 'text', 'required' => true],
                'message' => ['label' => 'Buyer message', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Logistics status', 'type' => 'text', 'required' => true],
            ],
            'receipt' => 'transaction summary',
            'actions' => [
                'status' => [
                    'label' => 'Update logistics',
                    'roles' => ['Admin', 'Seller'],
                    'fields' => [
                        'value' => [
                            'label' => 'Update logistics',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Pending', 'Accepted', 'Shipped', 'Received', 'Rejected'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['orders'][$row['id']]['status'] = $values['value'];
                    },
                ],
                'receive' => [
                    'label' => 'Mark received',
                    'roles' => ['Buyer'],
                    'fields' => [],
                    'record' => true,
                    'owner' => true,
                    'run' => static function ($values, $row, &$data, $user) {
                        check($row['status'] === 'Shipped', 'Only shipped orders can be received.');
                        $data['records']['orders'][$row['id']]['status'] = 'Received';
                    },
                ],
            ],
        ],
    ],
    'info' => [],
];
