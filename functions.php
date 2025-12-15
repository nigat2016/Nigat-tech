<?php
require_once 'config.php';

// Get recent blog posts
function getRecentPosts($limit = 5) {
    $conn = getDB();
    $sql = "SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT $limit";
    $result = $conn->query($sql);
    
    $posts = [];
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
    
    $conn->close();
    return $posts;
}

// Get active promotions
function getActivePromotions() {
    $conn = getDB();
    $currentDate = date('Y-m-d');
    $sql = "SELECT * FROM promotions WHERE is_active = TRUE ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $promotions = [];
    while($row = $result->fetch_assoc()) {
        $promotions[] = $row;
    }
    
    $conn->close();
    return $promotions;
}

// Create service order
function createServiceOrder($data) {
    $conn = getDB();
    
    $sql = "INSERT INTO service_orders (service_type, passport_type, customer_name, email, phone, address, additional_notes, order_date) 
            VALUES (
                '{$data['service_type']}',
                '{$data['passport_type']}',
                '{$data['customer_name']}',
                '{$data['email']}',
                '{$data['phone']}',
                '{$data['address']}',
                '{$data['additional_notes']}',
                '{$data['order_date']}'
            )";
    
    if($conn->query($sql) === TRUE) {
        $orderId = $conn->insert_id;
        $conn->close();
        return $orderId;
    } else {
        $conn->close();
        return false;
    }
}

// Send contact message
function sendContactMessage($data) {
    $conn = getDB();
    
    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES (
                '{$data['name']}',
                '{$data['email']}',
                '{$data['subject']}',
                '{$data['message']}'
            )";
    
    $success = $conn->query($sql);
    $conn->close();
    
    return $success;
}
?>