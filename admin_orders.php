<?php
// In admin_orders.php
// Add order status management
$sql = "SELECT o.*, p.name as product_name, p.price 
        FROM orders o 
        JOIN products p ON o.product_id = p.id 
        ORDER BY o.created_at DESC";