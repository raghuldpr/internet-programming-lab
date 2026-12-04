<?php

function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function input(string $key, ?array $source = null): string
{
    $value = ($source ?? $_POST)[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new InvalidArgumentException($message);
    }
}

function roleId(string $role): string
{
    return strtolower(str_replace(' ', '-', $role));
}

function account(string $id, string $name, string $password, string $role, string $status): array
{
    return ['id' => $id, 'name' => $name, 'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role, 'status' => $status, 'email' => '', 'phone' => '', 'address' => ''];
}

function allowed(array $roles, ?array $user): bool
{
    return in_array('*', $roles, true) || in_array($user['role'] ?? 'Guest', $roles, true);
}

function rows(array $data, string $section): array
{
    return $data['records'][$section] ?? [];
}

function reference(array $data, string $section, string $id): array
{
    $row = rows($data, $section)[$id] ?? null;
    check($row !== null, 'Choose an existing record.');
    return $row;
}

function visible(array $section, array $row, array $data, ?array $user): bool
{
    if (isset($section['visible']) && !$section['visible']($row, $data, $user)) {
        return false;
    }
    if (allowed($section['seeAll'] ?? $section['manage'] ?? [], $user)) {
        return true;
    }
    if (!allowed($section['view'] ?? [], $user)) {
        return false;
    }
    return empty($section['private']) || ($user && in_array(
        $user['id'], [$row['owner'], $row[$section['assigned'] ?? 'account'] ?? ''], true
    ));
}

function options(array $field, array $data, array $app, ?array $user): array
{
    if (isset($field['ref'])) {
        $key = $field['ref'];
        $options = [];
        foreach (rows($data, $key) as $id => $row) {
            if (visible($app['sections'][$key], $row, $data, $user)) {
                $options[$id] = $row[$field['labelField'] ?? 'name'] ?? $id;
            }
        }
        return $options;
    }
    if (isset($field['account'])) {
        $options = [];
        foreach ($data['accounts'] as $id => $person) {
            if (in_array($person['role'], $field['account'], true) && $person['status'] === 'Active'
                && (!isset($app['accounts']) || allowed($app['accounts'], $user) || ($user && $id === $user['id'])
                    || !empty($field['directory']))) {
                $options[$id] = $person['name'] . ' (' . $id . ')';
            }
        }
        return $options;
    }
    return array_combine($field['options'] ?? [], $field['options'] ?? []);
}

function readFields(array $schema, array $prior, array $data, array $app, ?array $user): array
{
    $record = $prior;
    foreach ($schema as $key => $field) {
        $value = input($key);
        $type = $field['type'] ?? 'text';
        if ($type === 'file') {
            $upload = $_FILES[$key] ?? null;
            if (!$upload || $upload['error'] === UPLOAD_ERR_NO_FILE) {
                check(empty($field['required']) || !empty($prior[$key]), "Attach {$field['label']}.");
                continue;
            }
            check($upload['error'] === UPLOAD_ERR_OK && $upload['size'] <= 2000000
                && is_uploaded_file($upload['tmp_name']), 'Upload a file no larger than 2 MB.');
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
            check(in_array($mime, $field['accept'] ?? ['image/png', 'image/jpeg', 'image/webp', 'application/pdf', 'text/plain'], true),
                'Choose a supported file type.');
            $record[$key] = ['name' => basename($upload['name']), 'mime' => $mime,
                'body' => base64_encode(file_get_contents($upload['tmp_name']))];
            continue;
        }
        check(strlen($value) <= 4000, "{$field['label']} is too long.");
        check($value !== '' || empty($field['required']), "Enter {$field['label']}.");
        if ($value !== '') {
            if ($type === 'select') {
                check(array_key_exists($value, options($field, $data, $app, $user)), "Choose a valid {$field['label']}.");
            } elseif ($type === 'date') {
                $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
                check($date && $date->format('Y-m-d') === $value, 'Enter a valid date.');
            } elseif ($type === 'time') {
                check(preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $value) === 1, 'Enter a valid time.');
            } elseif ($type === 'email') {
                check(filter_var($value, FILTER_VALIDATE_EMAIL) !== false, 'Enter a valid email address.');
            } elseif ($type === 'number') {
                check(is_numeric($value) && is_finite((float) $value)
                    && (float) $value >= ($field['min'] ?? 0) && (float) $value <= ($field['max'] ?? 100000000),
                    "Enter a valid {$field['label']}.");
                check(($field['step'] ?? '1') !== '1' || (float) $value === (float) (int) $value, 'Enter a whole number.');
            }
        }
        $record[$key] = $value;
    }
    return $record;
}

function newId(string $prefix): string
{
    return strtoupper($prefix) . '-' . strtoupper(bin2hex(random_bytes(5)));
}

function submit(array $app, array &$data, ?array $user): void
{
    $action = input('action');
    $id = strtolower(input('id'));
    $password = input('password');
    $active = $user && $user['status'] === 'Active';
    if ($action === 'login') {
        $person = $data['accounts'][$id] ?? null;
        if (!empty($app['authModes'])) check(in_array(input('auth_mode'), $app['authModes'], true), 'Select a demo sign-in method.');
        check($person && password_verify($password, $person['password']), 'The username or password is incorrect.');
        check($person['status'] === 'Active', 'This account is awaiting approval or has been disabled.');
        if (!empty($app['otp'])) {
            check((string) ($_SESSION['login_otp'] ?? '') === input('otp') && !empty($_SESSION['login_otp']), 'Request and enter the demo OTP.');
            unset($_SESSION['login_otp']);
        }
        session_regenerate_id(true);
        $_SESSION['user'] = $id;
        $_SESSION['notice'] = 'Signed in.';
        return;
    }
    if ($action === 'login_otp') {
        check(!empty($app['otp']), 'OTP login is unavailable.');
        $_SESSION['login_otp'] = random_int(100000, 999999);
        $_SESSION['notice'] = 'Demo login OTP: ' . $_SESSION['login_otp'];
        return;
    }
    if ($action === 'logout') {
        unset($_SESSION['user'], $_SESSION['vote_otp']);
        session_regenerate_id(true);
        $_SESSION['notice'] = 'Signed out.';
        return;
    }
    if ($action === 'reset_request' || $action === 'reset') {
        check(!empty($app['reset']), 'Password reset is unavailable.');
        check(isset($data['accounts'][$id]), 'Choose a valid demo username.');
        if ($action === 'reset_request') {
            $_SESSION['reset'] = [$id, (string) random_int(100000, 999999), time() + 300];
            $_SESSION['notice'] = 'Demo password reset code: ' . $_SESSION['reset'][1];
            return;
        }
        [$resetId, $code, $expiry] = $_SESSION['reset'] ?? ['', '', 0];
        check($id === $resetId && hash_equals($code, input('otp')) && $expiry >= time(), 'Request a fresh demo reset code.');
        check(strlen($password) >= 8 && strlen($password) <= 72, 'Use 8–72 password characters.');
        $data['accounts'][$id]['password'] = password_hash($password, PASSWORD_DEFAULT);
        unset($_SESSION['reset']);
        return;
    }
    if ($action === 'register' || $action === 'account_save') {
        $role = input('role');
        $admin = $action === 'account_save' && $active && allowed($app['accounts'] ?? [], $user);
        check($admin || ($action === 'register' && in_array($role, $app['register'], true)), 'This account type is unavailable.');
        check(preg_match('/^[a-z0-9][a-z0-9_.-]{2,31}$/D', $id) === 1, 'Use 3–32 letters, numbers, dots, dashes or underscores for the username.');
        $name = input('name');
        check($name !== '' && strlen($name) <= 120, 'Enter a display name.');
        $old = $data['accounts'][$id] ?? null;
        check(!$old || $admin, 'This username is already in use.');
        check(in_array($role, $app['roles'], true), 'Choose a valid role.');
        if ($old && $user && $id === $user['id']) {
            check($role === $old['role'] && input('status') === 'Active', 'Keep your current role and status.');
        }
        if (!$old || $password !== '') {
            check(strlen($password) >= 8 && strlen($password) <= 72, 'Use 8–72 password characters.');
        }
        $status = $admin ? input('status') : (in_array($role, $app['approval'] ?? [], true) ? 'Pending' : 'Active');
        check(in_array($status, ['Active', 'Pending', 'Disabled'], true), 'Choose a valid account status.');
        $person = $old ?? account($id, $name, $password, $role, $status);
        $person['name'] = $name;
        $person['role'] = $role;
        $person['status'] = $status;
        if ($old && $password !== '') {
            $person['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $data['accounts'][$id] = $person;
        $_SESSION['notice'] = $status === 'Pending' ? 'Registered. An administrator must approve the account.' : 'Account saved.';
        return;
    }
    check((bool) $active || $action === 'save', 'Sign in first.');
    if ($action === 'account_delete') {
        check(allowed($app['accounts'] ?? [], $user) && $id !== $user['id'], 'This account cannot be removed.');
        // Keep existing references valid without allowing the removed account to sign in again.
        if (isset($data['accounts'][$id])) {
            $data['accounts'][$id]['status'] = 'Disabled';
        }
        return;
    }
    if ($action === 'profile') {
        $profile = [
            'name' => ['label' => 'Name', 'required' => true],
            'email' => ['label' => 'Email', 'type' => 'email'],
            'phone' => ['label' => 'Phone'],
            'address' => ['label' => 'Address']
        ];
        $person = readFields($profile, $user, $data, $app, $user);
        if ($password !== '') {
            check(password_verify(input('current'), $user['password']), 'Enter your current password.');
            check(strlen($password) >= 8 && strlen($password) <= 72, 'Use 8–72 password characters.');
            $person['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $data['accounts'][$user['id']] = $person;
        return;
    }
    $key = input('section');
    $section = $app['sections'][$key] ?? null;
    check($section !== null, 'Choose a valid section.');
    $recordId = input('record');
    $prior = rows($data, $key)[$recordId] ?? null;
    check($recordId === '' || ($prior && visible($section, $prior, $data, $user)), 'This record is unavailable.');
    $manager = allowed($section['manage'] ?? [], $user);
    $owner = $prior && $active && $prior['owner'] === $user['id'];
    if ($action === 'delete') {
        check($prior && ($manager && empty($section['noDelete']) || ($owner && !empty($section['ownDelete']))), 'You cannot remove this record.');
        if (isset($section['deleteCheck'])) {
            $section['deleteCheck']($prior, $data, $user);
        }
        // Keep references usable while a record is still in use.
        foreach ($app['sections'] as $otherKey => $otherSection) {
            if ($otherKey === $key) continue;
            $otherFields = $otherSection['fields'] + ($otherSection['staffFields'] ?? []);
            foreach ($otherFields as $fieldKey => $field) {
                if (($field['ref'] ?? '') !== $key) continue;
                foreach (rows($data, $otherKey) as $related) {
                    check(($related[$fieldKey] ?? '') !== $recordId || !empty($section['allowReferencedDelete']),
                        'This record is still used in ' . $otherSection['title'] . '.');
                }
            }
        }
        unset($data['records'][$key][$recordId]);
        return;
    }
    if (isset($section['actions'][$action])) {
        $command = $section['actions'][$action];
        check(allowed($command['roles'], $user), 'This action is unavailable.');
        check(empty($command['owner']) || $owner, 'This record belongs to another account.');
        check(empty($command['record']) || $prior !== null, 'Choose a record first.');
        $values = readFields($command['fields'] ?? [], [], $data, $app, $user);
        $command['run']($values, $prior, $data, $user);
        return;
    }
    check($action === 'save', 'Choose a valid action.');
    check($prior ? (empty($section['noEdit']) && ($manager || ($owner && !empty($section['ownEdit']))))
        : (($manager && empty($section['manageOnlyExisting'])) || allowed($section['create'] ?? [], $user)), 'You cannot save this record.');
    $record = $prior ?? ['id' => newId($section['prefix'] ?? $key),
        'owner' => $user['id'] ?? '', 'created' => date('Y-m-d H:i:s')];
    $fields = $section['fields'];
    if ($manager) {
        $fields += $section['staffFields'] ?? [];
    }
    $record = readFields($fields, $record, $data, $app, $user);
    if (isset($section['save'])) {
        $record = $section['save']($record, $prior, $data, $user);
    }
    $data['records'][$key][$record['id']] = $record;
    $_SESSION['notice'] = 'Saved ' . $record['id'] . '.';
}

function download(array $app, array $data, ?array $user): void
{
    $key = input('section', $_GET);
    $section = $app['sections'][$key] ?? [];
    $row = rows($data, $key)[input('record', $_GET)] ?? null;
    if (!$row || !$section || !visible($section, $row, $data, $user)) {
        http_response_code(404);
        return;
    }
    $column = input('download', $_GET);
    if ($column === 'receipt' && !empty($section['receipt'])) {
        $filename = $row['id'] . '.txt';
        $contents = $app['title'] . "\nLab demonstration receipt\nReference: " . $row['id'] . "\n";
        foreach ($section['fields'] + ($section['columns'] ?? []) as $field => $definition) {
            if (isset($row[$field]) && is_scalar($row[$field])) {
                $contents .= $definition['label'] . ': ' . $row[$field] . "\n";
            }
        }
    } elseif (isset($row[$column]['body'], $row[$column]['name'])) {
        $filename = $row[$column]['name'];
        $contents = base64_decode($row[$column]['body'], true);
        if (str_starts_with($row[$column]['mime'], 'image/')) {
            header('Content-Type: ' . $row[$column]['mime']);
            echo $contents;
            return;
        }
    } else {
        http_response_code(404);
        return;
    }
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $filename) . '"');
    echo $contents;
}
