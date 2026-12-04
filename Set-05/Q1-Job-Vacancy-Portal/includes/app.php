<?php

require __DIR__ . '/reports.php';

$app = [
    'title' => 'Online Job Vacancy Portal',
    'experiment' => 'CSA45 · Set 05 · Question 1',
    'description' => 'Browse vacancies, apply with a résumé and manage applicant access and shortlisting.',
    'roles' => ['Admin', 'Director', 'Applicant'],
    'register' => ['Director', 'Applicant'],
    'accounts' => ['Admin'],
    'sections' => [
        'jobs' => [
            'title' => 'Vacancies',
            'fields' => [
                'name' => ['label' => 'Vacancy title', 'type' => 'text', 'required' => true],
                'company' => ['label' => 'Employer', 'type' => 'text', 'required' => true],
                'location' => ['label' => 'Location', 'type' => 'text', 'required' => true],
                'category' => [
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['Software', 'Design', 'Support'],
                ],
                'description' => ['label' => 'Role and requirements', 'type' => 'textarea', 'required' => true],
                'deadline' => ['label' => 'Apply by', 'type' => 'date', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin', 'Director'],
            'private' => false,
            'seed' => [
                [
                    'name' => 'Junior Web Developer',
                    'company' => 'Campus Software Lab',
                    'location' => 'Chennai',
                    'category' => 'Software',
                    'description' => 'Build accessible HTML forms and PHP pages.',
                    'deadline' => '@+25d',
                ],
                [
                    'name' => 'Lab Support Assistant',
                    'company' => 'City Training Centre',
                    'location' => 'Madurai',
                    'category' => 'Support',
                    'description' => 'Maintain lab schedules and help students.',
                    'deadline' => '@+21d',
                ],
            ],
            'filters' => ['location', 'category'],
            'actions' => [
                'bookmark' => [
                    'label' => 'Save job',
                    'roles' => ['Applicant'],
                    'fields' => [],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        foreach (rows($data,'saved') as $saved) check($saved['owner'] !== $user['id'] || $saved['vacancy'] !== $row['id'], 'Job already saved.');
                        $id = newId('SAVED');
                        $data['records']['saved'][$id] = ['id'=>$id,'owner'=>$user['id'],'created'=>date('Y-m-d H:i:s'),'vacancy'=>$row['id'],'name'=>$row['name'],'company'=>$row['company']];
                    },
                ],
            ],
        ],
        'saved' => [
            'title' => 'Saved jobs',
            'fields' => [],
            'view' => ['Applicant'],
            'create' => [],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'ownDelete' => true,
            'columns' => [
                'name' => ['label' => 'Vacancy', 'type' => 'text', 'required' => true],
                'company' => ['label' => 'Employer', 'type' => 'text', 'required' => true],
            ],
        ],
        'privacy' => [
            'title' => 'Résumé privacy',
            'fields' => [
                'visibility' => [
                    'label' => 'Share résumé with',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['The employer I apply to', 'Approved directors'],
                ],
            ],
            'view' => ['Applicant'],
            'create' => ['Applicant'],
            'manage' => [],
            'private' => true,
            'seed' => [],
            'ownEdit' => true,
            'save' => static function ($record, $prior, &$data, $user) {
                foreach (rows($data,'privacy') as $row) check($row['owner'] !== $user['id'] || $row['id'] === $record['id'], 'Edit your existing privacy preference.');
                return $record;
            },
            'intro' => 'Select who may see your résumé. The local director account represents Campus Software Lab.',
        ],
        'applications' => [
            'title' => 'Applications and résumés',
            'fields' => [
                'job' => ['label' => 'Vacancy', 'type' => 'select', 'required' => true, 'ref' => 'jobs'],
                'name' => ['label' => 'Applicant name', 'type' => 'text', 'required' => true],
                'summary' => ['label' => 'Résumé or skills summary', 'type' => 'textarea', 'required' => true],
                'resume' => ['label' => 'Résumé attachment', 'type' => 'file', 'required' => false],
            ],
            'view' => ['Applicant', 'Director'],
            'create' => ['Applicant'],
            'manage' => ['Admin'],
            'private' => true,
            'seed' => [],
            'seeAll' => ['Admin', 'Director'],
            'manageOnlyExisting' => true,
            'columns' => [
                'status' => ['label' => 'Status', 'type' => 'text', 'required' => true],
            ],
            'visible' => static function ($row, $data, $user) {
                if (!$user || $user['role'] !== 'Director') return true;
                $job = rows($data,'jobs')[$row['job']] ?? [];
                foreach (rows($data,'privacy') as $pref) {
                    if ($pref['owner'] === $row['owner'] && $pref['visibility'] === 'Approved directors') return true;
                }
                return ($job['company'] ?? '') === 'Campus Software Lab' || ($job['owner'] ?? '') === $user['id'];
            },
            'save' => static function ($record, $prior, &$data, $user) {
                $job = reference($data,'jobs',$record['job']);
                check($job['deadline'] >= date('Y-m-d'), 'This vacancy is closed.');
                foreach (rows($data,'applications') as $row) check($row['id'] === $record['id'] || $row['owner'] !== $record['owner'] || $row['job'] !== $record['job'], 'You already applied.');
                $record['status'] = $prior['status'] ?? 'Submitted';
                return $record;
            },
            'actions' => [
                'shortlist' => [
                    'label' => 'Select candidate',
                    'roles' => ['Director', 'Admin'],
                    'fields' => [
                        'value' => [
                            'label' => 'Select candidate',
                            'type' => 'select',
                            'required' => true,
                            'options' => ['Submitted', 'Shortlisted', 'Selected', 'Rejected'],
                        ],
                    ],
                    'record' => true,
                    'owner' => false,
                    'run' => static function ($values, $row, &$data, $user) {
                        $data['records']['applications'][$row['id']]['status'] = $values['value'];
                    },
                ],
            ],
        ],
        'updates' => [
            'title' => 'Vacancy notices',
            'fields' => [
                'name' => ['label' => 'Headline', 'type' => 'text', 'required' => true],
                'details' => ['label' => 'Notice', 'type' => 'textarea', 'required' => true],
            ],
            'view' => ['*'],
            'create' => [],
            'manage' => ['Admin', 'Director'],
            'private' => false,
            'seed' => [
                ['name' => 'Applications open', 'details' => 'Web developer applications are open this month.'],
            ],
            'filters' => [],
        ],
    ],
    'info' => [],
    'approval' => ['Director'],
];
