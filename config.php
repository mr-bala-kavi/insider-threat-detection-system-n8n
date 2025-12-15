<?php

// -------------------
// DATABASE CONFIG
// -------------------
$host = "DB_HOST";
$user = "DB_USERNAME";
$pass = "DB_PASSWORD";   // ❌ real password removed
$db   = "DB_NAME";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection Failed");
}

// -------------------
// SEND DATA TO N8N
// -------------------
function send_to_n8n($data) {

    // Production webhook URL (masked)
    $url = "https://N8N_DOMAIN/webhook/WEBHOOK_ID";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);
}

// -------------------
// ACTIVITY LOGGING
// -------------------
function log_activity($conn, $user_id, $action, $details = "") {

    $ip    = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN_IP';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN_AGENT';

    // Store activity in database
    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("issss", $user_id, $action, $details, $ip, $agent);
    $stmt->execute();

    // Fetch default IP for the user
    $stmt = $conn->prepare(
        "SELECT default_ip FROM users WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $default_ip = $row['default_ip'] ?? null;

    // Send event to n8n
    send_to_n8n([
        "user_id"     => $user_id,
        "action"      => $action,
        "details"     => $details,
        "current_ip"  => $ip,
        "default_ip"  => $default_ip,
        "agent"       => $agent,
        "time"        => date("Y-m-d H:i:s")
    ]);
}

?>
