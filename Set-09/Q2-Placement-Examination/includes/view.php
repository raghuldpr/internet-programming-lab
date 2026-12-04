<?php
function beginForm(string $section, string $record = '', bool $upload = false): void
{
    echo '<form method="post"' . ($upload ? ' enctype="multipart/form-data"' : '') . '>';
    foreach (['section' => $section, 'record' => $record, 'token' => $_SESSION['token']] as $key => $value) {
        echo '<input type="hidden" name="' . h($key) . '" value="' . h($value) . '">';
    }
}

function button(string $action, string $label, string $classes = ''): void
{
    echo '<button name="action" value="' . h($action) . '" class="' . h($classes) . '">' . h($label) . '</button>';
}

function field(string $key, array $field, mixed $value, array $data, array $app, ?array $user): void
{
    $type = $field['type'] ?? 'text';
    $needed = !empty($field['required']) && ($type !== 'file' || !$value) ? ' required' : '';
    $name = ' name="' . h($key) . '"' . $needed;
    echo '<label>' . h($field['label']);
    if ($type === 'select') {
        echo '<select' . $name . '><option value="">Choose…</option>';
        foreach (options($field, $data, $app, $user) as $id => $label) {
            echo '<option value="' . h($id) . '"' . ((string) $id === $value ? ' selected' : '') . '>' . h($label) . '</option>';
        }
        echo '</select>';
    } elseif ($type === 'textarea') {
        echo '<textarea' . $name . ' maxlength="4000" rows="2">' . h($value) . '</textarea>';
    } elseif ($type === 'file') {
        echo '<input type="file"' . $name . ' accept="' . h(implode(',', $field['accept'] ?? ['image/jpeg','image/png','image/webp','application/pdf','text/plain'])) . '">';
        if ($value) {
            echo '<small>Current file: ' . h($value['name']) . '</small>';
        }
    } else {
        $attributes = $type === 'number' ? ' min="' . h($field['min'] ?? 0) . '" max="' . h($field['max'] ?? 100000000)
            . '" step="' . h($field['step'] ?? '1') . '"' : ' maxlength="' . ($type === 'password' ? '72' : '4000') . '"';
        echo '<input type="' . h($type) . '"' . $name . $attributes . ' value="' . h($value) . '">';
    }
    echo '</label>';
}

function renderFields(array $schema, array $values, array $data, array $app, ?array $user): void
{
    echo '<div class="fields">';
    foreach ($schema as $key => $definition) {
        field($key, $definition, $values[$key] ?? $definition['default'] ?? '', $data, $app, $user);
    }
    echo '</div>';
}

function formLink(string $section, array $extra = []): string
{
    return '?' . http_build_query(['section' => $section] + $extra);
}

function showValue(mixed $value, array $field, string $key, string $column, array $row, array $data, array $app, ?array $user): void
{
    if (is_array($value) && isset($value['body'])) {
        $url = h(formLink($key, ['record' => $row['id'], 'download' => $column]));
        if (str_starts_with($value['mime'], 'image/')) {
            echo '<a href="' . $url . '"><img class="thumb" src="' . $url . '" alt="' . h($value['name']) . '"></a>';
        } else {
            echo '<a href="' . $url . '">' . h($value['name']) . '</a>';
        }
        return;
    }
    if (($field['type'] ?? '') === 'asset' && is_string($value)
        && preg_match('~^assets/[a-zA-Z0-9/_\-.]+$~D', $value) && !str_contains($value, '..')) {
        if (preg_match('/\.(jpg|png|webp)$/D', $value)) {
            echo '<a href="' . h($value) . '"><img class="thumb" src="' . h($value) . '" alt="' . h($row['name'] ?? 'Sample image') . '"></a>';
        } else {
            echo '<a href="' . h($value) . '" download>Download</a>';
        }
        return;
    }
    if (isset($field['ref']) || isset($field['account'])) {
        $value = options($field, $data, $app, $user)[$value] ?? $value;
    }
    if (in_array($column, ['status', 'availability', 'shipping'], true) && $value !== '') {
        $tone = match ($value) {
            'Active', 'Approved', 'Available', 'Confirmed', 'Completed', 'Paid', 'Received', 'Resolved', 'Returned' => 'good',
            'Pending', 'Open', 'RAC', 'Waiting List', 'Unpaid', 'Shipped', 'Submitted' => 'pending',
            'Rejected', 'Unavailable', 'Disabled', 'Expired' => 'bad',
            default => ''
        };
        echo '<span class="status ' . $tone . '">' . h($value) . '</span>';
        return;
    }
    echo nl2br(h($value === '' ? '—' : $value));
}

function renderAction(string $key, string $action, array $command, ?array $row, array $data, array $app, ?array $user): void
{
    if (!allowed($command['roles'], $user) || (!empty($command['owner']) && ($row['owner'] ?? '') !== ($user['id'] ?? ''))
        || (!empty($command['record']) && !$row) || (isset($command['show']) && !$command['show']($row, $data, $user))) {
        return;
    }
    if (!empty($command['fields'])) {
        echo '<details><summary>' . h($command['label']) . '</summary>';
    }
    beginForm($key, $row['id'] ?? '', true);
    renderFields($command['fields'] ?? [], [], $data, $app, $user);
    button($action, $command['label'], $command['class'] ?? '');
    echo '</form>';
    if (!empty($command['fields'])) {
        echo '</details>';
    }
}

$available = array_filter($app['sections'], static fn($section) => allowed(
    array_merge($section['view'] ?? [], $section['manage'] ?? [], $section['create'] ?? [], $section['seeAll'] ?? []), $user
));
$key = input('section', $_GET);
$section = $available[$key] ?? null;
$accountFields = [
    'id' => ['label' => $app['loginLabel'] ?? 'Username', 'required' => true],
    'name' => ['label' => 'Name', 'required' => true],
    'role' => ['label' => 'Role', 'type' => 'select', 'options' => $app['roles'], 'required' => true],
    'password' => ['label' => 'Password (8–72 characters)', 'type' => 'password'],
    'status' => ['label' => 'Account status', 'type' => 'select', 'options' => ['Active', 'Pending', 'Disabled'], 'required' => true]
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($app['title']) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<script defer src="assets/js/lab.js"></script>
</head>
<body>
<header><div class="wrap heading">
<div><p><?= h($app['experiment']) ?></p><h1><?= h($app['title']) ?></h1></div>
<?php if ($user): ?>
    <div class="identity"><?= h($user['name']) ?> · <?= h($role) ?>
    <?php beginForm(''); button('logout', 'Sign out', 'light'); ?></form></div>
<?php elseif ($app['roles']): ?>
    <a class="light button" href="?section=login"><?= $app['register'] ? 'Sign in / register' : 'Sign in' ?></a>
<?php endif ?>
</div></header>
<nav aria-label="Main navigation"><div class="wrap links">
<a href="?" <?= $key === '' ? 'aria-current="page"' : '' ?>>Home</a>
<?php foreach ($available as $name => $nav): ?>
<a href="<?= h(formLink($name)) ?>" <?= $key === $name ? 'aria-current="page"' : '' ?>><?= h($nav['title']) ?></a>
<?php endforeach ?>
<?php if ($user): ?><a href="?section=profile">My profile</a><?php endif ?>
<?php if (allowed($app['accounts'] ?? [], $user)): ?><a href="?section=accounts">Accounts</a><?php endif ?>
</div></nav>
<main class="wrap">
<?php foreach (['message' => 'status', 'error' => 'alert'] as $messageKey => $aria): ?>
    <?php if (isset($_SESSION[$messageKey])): ?>
        <p class="<?= h($messageKey) ?>" role="<?= h($aria) ?>"><?= h($_SESSION[$messageKey]) ?></p>
        <?php unset($_SESSION[$messageKey]); ?>
    <?php endif ?>
<?php endforeach ?>
<?php if ($key === 'profile' && $user): ?>
<section><h2>My profile</h2>
<?php beginForm('profile');
renderFields([
    'name' => ['label' => 'Name', 'required' => true],
    'email' => ['label' => 'Email', 'type' => 'email'],
    'phone' => ['label' => 'Phone'],
    'address' => ['label' => 'Address'],
    'current' => ['label' => 'Current password (for password changes)', 'type' => 'password'],
    'password' => ['label' => 'New password', 'type' => 'password']
], array_replace($user, ['password' => '']), $data, $app, $user);
button('profile', 'Save profile'); ?>
</form></section>
<?php elseif ($key === 'accounts' && allowed($app['accounts'] ?? [], $user)): ?>
<section><h2>Manage accounts</h2>
<?php $selected = $data['accounts'][input('edit', $_GET)] ?? null; if ($selected) unset($selected['password']); ?>
<?php beginForm('accounts'); renderFields($accountFields, $selected ?? ['status' => 'Active'], $data, $app, $user); button('account_save', $selected ? 'Update account' : 'Create account'); ?></form>
<div class="table"><table><thead><tr><th>Username</th><th>Name</th><th>Role</th><th>Status</th><th>Manage</th></tr></thead><tbody>
<?php foreach ($data['accounts'] as $person): ?><tr>
<td><?= h($person['id']) ?></td><td><?= h($person['name']) ?></td><td><?= h($person['role']) ?></td><td><?= h($person['status']) ?></td>
<td><a href="<?= h(formLink('accounts', ['edit' => $person['id']])) ?>">Edit</a>
<?php if ($person['id'] !== $user['id'] && $person['status'] !== 'Disabled'): ?>
<?php beginForm('accounts'); ?><input type="hidden" name="id" value="<?= h($person['id']) ?>"><?php button('account_delete', 'Disable', 'danger'); ?></form>
<?php endif ?></td></tr><?php endforeach ?></tbody></table></div></section>
<?php elseif ($key === 'login' && !$user && $app['roles']): ?>
<div class="split"><section><h2>Sign in</h2>
<p>Demo accounts: <?= h(implode(', ', array_map('roleId', $app['roles']))) ?>. Demo password: <code>LabDemo123</code>.</p>
<?php if (!empty($app['otp'])): beginForm('login'); button('login_otp', 'Get demo login OTP'); ?></form><?php endif ?>
<?php beginForm('login');
$loginFields = ['id' => $accountFields['id'], 'password' => ['label' => 'Password', 'type' => 'password', 'required' => true]];
if (!empty($app['otp'])) $loginFields['otp'] = ['label' => 'Demo OTP', 'required' => true];
if (!empty($app['authModes'])) $loginFields['auth_mode'] = ['label'=>'Local authentication method','type'=>'select','options'=>$app['authModes'],'required'=>true];
renderFields($loginFields, [], $data, $app, $user);
button('login', 'Sign in'); ?></form>
<?php if (!empty($app['reset'])): ?>
<details><summary>Forgot password</summary>
<?php beginForm('login'); renderFields(['id' => $accountFields['id']], [], $data, $app, $user); button('reset_request', 'Show demo reset code'); ?></form>
<?php beginForm('login'); renderFields($loginFields + ['otp' => ['label' => 'Reset code', 'required' => true]], [], $data, $app, $user); button('reset', 'Set new password'); ?></form>
</details>
<?php endif ?>
</section>
<?php if ($app['register']): ?>
<section><h2>Create an account</h2>
<?php beginForm('login'); $registration = array_intersect_key($accountFields, array_flip(['id', 'name', 'role', 'password']));
$registration['role']['options'] = $app['register']; $registration['password']['required'] = true;
renderFields($registration, [], $data, $app, $user); button('register', 'Register'); ?></form>
</section>
<?php endif ?></div>
<?php elseif ($section): ?>
<section>
<h2><?= h($section['title']) ?></h2>
<?php if (!empty($section['intro'])): ?><p><?= h($section['intro']) ?></p><?php endif ?>
<?php if (isset($section['panel'])): $section['panel']($data, $user); endif ?>
<?php foreach ($section['actions'] ?? [] as $action => $command): ?>
<?php if (empty($command['record'])) renderAction($key, $action, $command, null, $data, $app, $user); ?>
<?php endforeach ?>
<?php
$manager = allowed($section['manage'] ?? [], $user);
$records = array_filter(rows($data, $key), fn($row) => visible($section, $row, $data, $user));
$edit = $records[input('edit', $_GET)] ?? null;
$show = $records[input('show', $_GET)] ?? null;
$ownsEdit = $edit && $user && $edit['owner'] === $user['id'] && !empty($section['ownEdit']);
$creation = ($manager && empty($section['manageOnlyExisting'])) || allowed($section['create'] ?? [], $user);
$columns = $section['fields'] + ($section['staffFields'] ?? []) + ($section['columns'] ?? []);
$display = ($section['display'] ?? null) === null ? $columns : array_intersect_key($columns, array_flip($section['display']));
if ($section['fields'] && ($edit ? (empty($section['noEdit']) && ($manager || $ownsEdit)) : $creation)):
?>
<div class="entry"><h3><?= h($edit ? 'Edit ' . $edit['id'] : ($section['add'] ?? 'Add record')) ?></h3>
<?php beginForm($key, $edit['id'] ?? '', true);
renderFields($section['fields'] + ($manager ? ($section['staffFields'] ?? []) : []), $edit ?? (is_array($_GET['new'] ?? null) ? array_filter($_GET['new'], 'is_string') : []), $data, $app, $user);
button('save', 'Save'); if ($edit): ?> <a href="<?= h(formLink($key)) ?>">Back to records</a><?php endif ?></form></div>
<?php endif ?>
<?php if ($show): ?><article class="entry"><h3><?= h($show['name'] ?? $show['id']) ?></h3><dl>
<?php foreach ($columns as $column => $definition): ?>
<dt><?= h($definition['label']) ?></dt><dd><?php showValue($show[$column] ?? '', $definition, $key, $column, $show, $data, $app, $user); ?></dd>
<?php endforeach ?></dl><button type="button" data-print>Print</button> <a href="<?= h(formLink($key)) ?>">Back to records</a></article><?php endif ?>
<?php if ($display): ?>
<form method="get" class="filters">
<input type="hidden" name="section" value="<?= h($key) ?>">
<label>Search <input name="q" value="<?= h(input('q', $_GET)) ?>" placeholder="Search records"></label>
<?php foreach ($section['filters'] ?? [] as $filter):
    $filterField = $columns[$filter]; $filterField['required'] = false;
    if (!in_array($filterField['type'] ?? '', ['select','date','time'], true)) {
        $filterField = ['label' => $filterField['label'], 'type' => 'select',
            'options' => array_values(array_unique(array_filter(array_map(fn($row) => $row[$filter] ?? '', $records))))];
    }
    field('filter_' . $filter, $filterField, input('filter_' . $filter, $_GET), $data, $app, $user);
endforeach ?>
<?php if (!empty($section['price'])): ?>
<label>Minimum price <input type="number" min="0" name="min" value="<?= h(input('min', $_GET)) ?>"></label>
<label>Maximum price <input type="number" min="0" name="max" value="<?= h(input('max', $_GET)) ?>"></label>
<?php endif ?>
<button type="submit">Search</button><a href="<?= h(formLink($key)) ?>">Clear</a>
</form>
<?php
$query = input('q', $_GET);
$records = array_filter($records, function ($row) use ($query, $section, $columns, $app, $data, $user) {
    $values = [$row['id']];
    foreach ($columns as $column => $definition) {
        $value = $row[$column] ?? '';
        if (is_scalar($value)) {
            $values[] = (options($definition, $data, $app, $user)[$value] ?? $value);
        }
    }
    if ($query !== '' && stripos(implode(' ', $values), $query) === false) return false;
    foreach ($section['filters'] ?? [] as $filter) {
        $selected = input('filter_' . $filter, $_GET);
        if ($selected !== '' && (string) ($row[$filter] ?? '') !== $selected) return false;
    }
    if (!empty($section['price'])) {
        $price = (float) ($row[$section['price']] ?? 0);
        if (input('min', $_GET) !== '' && $price < (float) input('min', $_GET)) return false;
        if (input('max', $_GET) !== '' && $price > (float) input('max', $_GET)) return false;
    }
    return !isset($section['filterRows']) || $section['filterRows']($row, $data);
});
?>
<p class="count"><?= count($records) ?> record(s)</p>
<div class="table"><table><thead><tr><th>Reference</th>
<?php foreach ($display as $definition): ?><th><?= h($definition['label']) ?></th><?php endforeach ?>
<th scope="col">Actions</th></tr></thead><tbody>
<?php foreach (array_reverse($records, true) as $row): ?>
<tr><th scope="row"><?= h($row['id']) ?></th>
<?php foreach ($display as $column => $definition): ?><td><?php showValue($row[$column] ?? '', $definition, $key, $column, $row, $data, $app, $user); ?></td><?php endforeach ?>
<td class="actions"><a href="<?= h(formLink($key, ['show' => $row['id']])) ?>">Details</a>
<?php if (empty($section['noEdit']) && ($manager || ($user && $row['owner'] === $user['id'] && !empty($section['ownEdit'])))): ?>
<a href="<?= h(formLink($key, ['edit' => $row['id']])) ?>">Edit</a>
<?php endif ?>
<?php if ($manager && empty($section['noDelete']) || ($user && $row['owner'] === $user['id'] && !empty($section['ownDelete']))): ?>
<?php beginForm($key, $row['id']); button('delete', 'Delete', 'danger'); ?></form>
<?php endif ?>
<?php if (!empty($section['receipt'])): ?><a href="<?= h(formLink($key, ['record' => $row['id'], 'download' => 'receipt'])) ?>">Download <?= h($section['receipt']) ?></a><?php endif ?>
<?php foreach ($section['actions'] ?? [] as $action => $command): if (!empty($command['record'])) renderAction($key, $action, $command, $row, $data, $app, $user); endforeach ?>
</td></tr>
<?php endforeach ?>
<?php if (!$records): ?><tr><td colspan="<?= count($display) + 2 ?>">No matching records.</td></tr><?php endif ?>
</tbody></table></div>
<?php endif ?>
</section>
<?php else: ?>
<section><h2><?= h($app['homeTitle'] ?? 'Welcome') ?></h2><p><?= h($app['description']) ?></p>
<?php if (isset($app['home'])): $app['home']($data, $user); endif ?>
<div class="home-links">
<?php foreach ($available as $name => $nav): ?><a class="button" href="<?= h(formLink($name)) ?>"><?= h($nav['title']) ?></a><?php endforeach ?>
<?php if (!$user && $app['roles']): ?><a class="button" href="?section=login"><?= $app['register'] ? 'Sign in or register' : 'Sign in' ?></a><?php endif ?>
</div>
</section>
<?php foreach ($app['info'] ?? [] as $label => $body): ?><section><h2><?= h($label) ?></h2><p><?= nl2br(h($body)) ?></p></section><?php endforeach ?>
<?php endif ?>
</main>
<footer><div class="wrap"><?= h($app['title']) ?> · <?= h($app['experiment']) ?></div></footer>
</body></html>
