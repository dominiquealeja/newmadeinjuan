<?php
header('Content-Type: application/json');

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
    exit;
}

$ordersFile = __DIR__ . '/data/orders.json';
if (!file_exists(dirname($ordersFile))) {
    mkdir(dirname($ordersFile), 0755, true);
}

$orders = [];
if (file_exists($ordersFile)) {
    $content = file_get_contents($ordersFile);
    $orders = json_decode($content, true) ?: [];
}

// Build order object with id and timestamp
$order = [
    'id' => 'ORD-' . time() . '-' . rand(1000,9999),
    'date' => $data['date'] ?? date('c'),
    'items' => $data['items'] ?? [],
    'product' => $data['product'] ?? '',
    'price' => $data['price'] ?? 0,
    'quantity' => $data['quantity'] ?? 0,
    'total' => $data['total'] ?? $data['price'] ?? 0,
    'shipping_method' => $data['shipping_method'] ?? '',
    'payment_method' => $data['payment_method'] ?? '',
    'payment_reference' => $data['payment_reference'] ?? null,
    'status' => 'pending'
];

$orders[] = $order;
if (file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT))) {
    echo json_encode(['success' => true, 'order' => $order]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save order']);
}

?>