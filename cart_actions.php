<?php
// In cart_actions.php

session_start();
require_once 'db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = ['success' => false];

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

switch($action) {
    case 'add':
        $product_id = $data['product_id'] ?? 0;
        if ($product_id > 0) {
            // Add to cart logic
            if (!isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] = 1;
            } else {
                $_SESSION['cart'][$product_id]++;
            }
            $response['success'] = true;
            $response['cart_count'] = array_sum($_SESSION['cart']);
        }
        break;

    case 'update':
        $product_id = $data['product_id'] ?? 0;
        $quantity = $data['quantity'] ?? 0;
        if ($product_id > 0 && $quantity >= 0) {
            if ($quantity == 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $_SESSION['cart'][$product_id] = $quantity;
            }
            $response['success'] = true;
        }
        break;
}

echo json_encode($response);