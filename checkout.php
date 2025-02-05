<?php
// In checkout.php

session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['name'];
    $customer_email = $_POST['email'];
    $customer_address = $_POST['address'];
    
    // Start transaction
    $conn->begin_transaction();
    try {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $sql = "INSERT INTO orders (product_id, quantity, customer_name, customer_email, customer_address) 
                   VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('iisss', $product_id, $quantity, $customer_name, $customer_email, $customer_address);
            $stmt->execute();
        }
        
        $conn->commit();
        // Clear cart after successful checkout
        $_SESSION['cart'] = [];
        $success = "Order placed successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error processing order: " . $e->getMessage();
    }
}
?>