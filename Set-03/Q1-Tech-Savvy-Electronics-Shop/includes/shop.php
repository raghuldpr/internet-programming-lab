<?php

function addCart(array &$data, array $user, array $product, array $values): void
{
    $quantity = (int) $values['quantity'];
    $variant = $values['variant'] ?? '';
    $message = $values['message'] ?? '';
    $owned = array_filter(rows($data, 'cart'), fn($item) => $item['owner'] === $user['id'] && $item['product'] === $product['id']);
    $old = null;
    foreach ($owned as $item) {
        if ($item['variant'] === $variant && $item['message'] === $message) $old = $item;
    }
    check($quantity + array_sum(array_column($owned, 'quantity')) <= (int) $product['stock'], 'The quantity exceeds current stock.');
    $id = $old['id'] ?? newId('CART');
    $data['records']['cart'][$id] = [
        'id' => $id, 'owner' => $user['id'], 'created' => date('Y-m-d H:i:s'),
        'product' => $product['id'], 'name' => $product['name'], 'quantity' => $quantity + ($old['quantity'] ?? 0),
        'variant' => $variant, 'message' => $message, 'price' => $product['price']
    ];
}

function cartEdit(array $row, array $prior, array $data): array
{
    $product = reference($data, 'products', $row['product']);
    $others = array_filter(rows($data, 'cart'), fn($item) => $item['id'] !== $row['id'] &&
        $item['owner'] === $row['owner'] && $item['product'] === $row['product']);
    check((int) $row['quantity'] + array_sum(array_column($others, 'quantity')) <= (int) $product['stock'], 'The quantity exceeds current stock.');
    return $row;
}

function checkout(array &$data, array $user, array $values, bool $vendors = false): void
{
    $cart = array_filter(rows($data, 'cart'), fn($item) => $item['owner'] === $user['id']);
    check((bool) $cart, 'Add an item to your cart first.');
    if (isset($values['delivery_date'])) check($values['delivery_date'] >= date('Y-m-d'), 'Choose a future delivery date.');
    $orders = [];
    $total = 0;
    foreach ($cart as $item) {
        $product = reference($data, 'products', $item['product']);
        $quantity = (int) $item['quantity'];
        check($quantity <= (int) $product['stock'], $product['name'] . ' no longer has enough stock.');
        $data['records']['products'][$product['id']]['stock'] = (int) $product['stock'] - $quantity;
        $seller = $vendors ? $product['owner'] : 'admin';
        $orders[$seller]['items'][] = $product['name'] . ' × ' . $quantity .
            ($item['variant'] ? ' · ' . $item['variant'] : '') . ($item['message'] ? ' · ' . $item['message'] : '');
        $line = $quantity * (float) $product['price'];
        $orders[$seller]['total'] = ($orders[$seller]['total'] ?? 0) + $line;
        $total += $line;
    }
    if ($values['method'] === 'Lab wallet (demo)') {
        $balance = (float) ($data['accounts'][$user['id']]['balance'] ?? 0);
        check($balance >= $total, 'Top up the demo wallet before checkout.');
        $data['accounts'][$user['id']]['balance'] = round($balance - $total, 2);
    }
    $orderIds = [];
    foreach ($orders as $seller => $order) {
        $id = newId('ORDER');
        $orderIds[] = $id;
        $data['records']['orders'][$id] = [
            'id' => $id, 'owner' => $user['id'], 'seller' => $seller,
            'created' => date('Y-m-d H:i:s'), 'items' => implode("\n", $order['items']),
            'total' => round($order['total'], 2), 'status' => 'Confirmed', 'shipping' => 'Preparing',
            'transaction' => newId('PAY')
        ] + $values;
    }
    $data['accounts'][$user['id']]['address'] = $values['address'];
    foreach ($cart as $id => $item) unset($data['records']['cart'][$id]);
    $_SESSION['notice'] = 'Simulated payment saved. Orders: ' . implode(', ', $orderIds) . '.';
}

function walletBalance(array $data, array $user): void
{
    echo '<p>Demo wallet balance: ₹' . h(number_format((float) ($data['accounts'][$user['id']]['balance'] ?? 0), 2)) . '</p>';
}

function cartTotal(array $data, array $user): void
{
    $total = 0;
    foreach (rows($data, 'cart') as $item) {
        if ($item['owner'] !== $user['id']) continue;
        $product = rows($data, 'products')[$item['product']] ?? [];
        $total += (float) ($product['price'] ?? 0) * (int) $item['quantity'];
    }
    echo '<p>Cart total at current prices: ₹' . h(number_format($total, 2)) . '</p>';
}
