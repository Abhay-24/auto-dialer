<?php
include 'conn.php';

// Twilio sends POST data
$to         = $_POST['To'] ?? '';
$callStatus = $_POST['CallStatus'] ?? '';

// Map Twilio status to DB status
$dbStatus = ($callStatus === 'completed') ? 'completed' : 'failed';

// Update customer record
$conn->query("
    UPDATE customers 
    SET call_status = '$dbStatus'
    WHERE phone_number = '$to'
");

// Trigger next call
file_get_contents('http://localhost/Auto-dialer/index.php?action=start');

echo "OK";
