<?php
require 'config.php';

$campaign_id = intval($_GET['campaign_id']);

// Get next pending customer
$result = $conn->query("
    SELECT * FROM customers 
    WHERE campaign_id=$campaign_id 
    AND call_status='pending' 
    ORDER BY id ASC 
    LIMIT 1
");

if ($result->num_rows == 0) {
    // Campaign finished
    $conn->query("UPDATE campaigns SET status='completed' WHERE id=$campaign_id");
    echo "Campaign Completed";
    exit;
}

$customer = $result->fetch_assoc();

// Mark customer as calling
$conn->query("UPDATE customers SET call_status='calling' WHERE id=".$customer['id']);

// Make Twilio Call
$call = $twilio->calls->create(
    $customer['phone'],
    TWILIO_NUMBER,
    [
        "url" => "",
        "statusCallback" => "",
        "statusCallbackEvent" => ["completed"],
        "method" => "POST"
    ]
);

echo "Calling: " . $customer['phone'];
