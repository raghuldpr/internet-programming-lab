<?php

require __DIR__ . '/reports.php';
require __DIR__ . '/workflow.php';

$app = [
    'title' => 'Local Library Management System',
    'experiment' => 'CSA45 · Set 01 · Question 1',
    'description' => 'Search the library catalogue and semester resources, or manage books and student borrowing as the librarian.',
    'roles' => ['Admin', 'User'],
    'register' => ['User'],
    'accounts' => ['Admin'],
    'sections' => [
        'books' => [
            'title' => 'Book catalogue',
            'fields' => [
                'name' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'author' => ['label' => 'Author', 'type' => 'text', 'required' => true],
                'isbn' => ['label' => 'ISBN', 'type' => 'text', 'required' => true],
                'genre' => [
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Programming', 'Networks', 'Databases'],
                ],
                'copies' => ['label' => 'Copies', 'type' => 'number', 'required' => true, 'min' => 1, 'max' => 100],
                'description' => ['label' => 'Book details', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Learning PHP',
                    'author' => 'Library teaching team',
                    'isbn' => 'LAB-PHP-01',
                    'genre' => 'Programming',
                    'copies' => 3,
                    'description' => 'Forms, sessions and basic file handling.',
                ],
                [
                    'name' => 'Networking Fundamentals',
                    'author' => 'Library teaching team',
                    'isbn' => 'LAB-NET-01',
                    'genre' => 'Networks',
                    'copies' => 2,
                    'description' => 'HTTP, addressing and local networks.',
                ],
            ],
            'filters' => ['genre'],
            'display' => ['name', 'author', 'genre', 'copies'],
            'allowReferencedDelete' => true,
            'deleteCheck' => static function ($row, $data) { foreach (rows($data, 'loans') as $loan) check($loan['book'] !== $row['id'] || $loan['returned'] !== '', 'Return active loans before deleting this book.'); },
        ],
        'loans' => [
            'title' => 'Borrowing and fines',
            'fields' => [
                'book' => ['label' => 'Book', 'type' => 'select', 'required' => true, 'ref' => 'books'],
                'account' => [
                    'label' => 'Student',
                    'type' => 'select',
                    'required' => true,
                    'account' => ['User'],
                ],
                'start' => ['label' => 'Issue date', 'type' => 'date', 'required' => true],
                'due' => ['label' => 'Expiry date', 'type' => 'date', 'required' => true],
                'returned' => ['label' => 'Return date', 'type' => 'date', 'required' => false],
            ],
            'view' => ['User'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [
                [
                    'book' => 'books-1',
                    'account' => 'user',
                    'start' => '@-20d',
                    'due' => '@-2d',
                    'returned' => '',
                    'status' => 'Issued',
                    'fine' => 4,
                ],
            ],
            'filters' => ['status'],
            'columns' => [
                'fine' => ['label' => 'Saved fine (₹)', 'type' => 'text', 'required' => true],
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'save' => static function ($record, $prior, &$data, $user) {
                return saveLoan($record, $prior, $data);
            },
            'intro' => 'Late returns incur ₹2 per day. Use Update return to record a return, or Calculate fine to refresh the running fine.',
            'actions' => [
                'return_book' => [
                    'label' => 'Update return',
                    'roles' => ['Admin'],
                    'fields' => [
                        'returned' => ['label' => 'Return date', 'type' => 'date', 'required' => true],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $loan = $row; $loan['returned'] = $values['returned'];
                        $data['records']['loans'][$row['id']] = saveLoan($loan, $row, $data);
                    },
                    'class' => 'confirm',
                ],
                'calculate' => [
                    'label' => 'Calculate fine',
                    'roles' => ['Admin'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['loans'][$row['id']]['fine'] = fineFor($row);
                    },
                ],
                'check_fine' => [
                    'label' => 'Check current fine',
                    'roles' => ['User'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $_SESSION['notice'] = 'Current fine for ' . $row['id'] . ': ₹' . fineFor($row) . '.';
                    },
                ],
            ],
        ],
        'materials' => [
            'title' => 'Learning materials',
            'fields' => [
                'name' => ['label' => 'Resource title', 'type' => 'text', 'required' => true],
                'year' => [
                    'label' => 'Year',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['1', '2', '3', '4'],
                ],
                'semester' => [
                    'label' => 'Semester',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['1', '2', '3', '4', '5', '6', '7', '8'],
                ],
                'upload' => ['label' => 'New resource file', 'type' => 'file', 'required' => false],
                'sample' => ['label' => 'Sample resource', 'type' => 'asset', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'PHP forms lab notes',
                    'year' => '2',
                    'semester' => '4',
                    'sample' => 'assets/docs/php-forms.txt',
                ],
            ],
            'filters' => ['year', 'semester'],
        ],
        'contact' => [
            'title' => 'Contact the library',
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
];
