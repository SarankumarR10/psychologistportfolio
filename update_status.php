<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1) Database connection
include("db_connection.php");

// 2) Validate the request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Invalid request method.');
}

$id = intval($_POST['id']);
$action = ($_POST['action'] === 'Approve') ? 'approved' : 'declined';

// 3) Update appointment status in the database
$stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
$stmt->bind_param("si", $action, $id);
$stmt->execute();
$stmt->close();

// 4) Fetch user info for email
$stmt = $conn->prepare("SELECT name, email FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $email);
$stmt->fetch();
$stmt->close();
$conn->close();

// 5) Mailjet Email via cURL (no SDK, no Guzzle)
$apiKey = '94439e0d002fd9c1c629110f87d47592';
$apiSecret = 'bbb84a9770109c1a2da36c8c42a2e935';

$subject = ($action === 'approved') ? "Your appointment is approved" : "Your appointment is declined";
$textMsg = ($action === 'approved') 
    ? "Hello $name,\n\nYour appointment has been approved."
    : "Hello $name,\n\nYour appointment has been declined.";
$htmlMsg = ($action === 'approved') 
    ? "<p>Hello <strong>$name</strong>,</p><p>Your appointment has been <strong>approved</strong>.</p>"
    : "<p>Hello <strong>$name</strong>,</p><p>Your appointment has been <strong>declined</strong>.</p>";

$body = json_encode([
    'Messages' => [[
        'From' => [
            'Email' => '23csec56.sarankumar@gmail.com',
            'Name'  => 'Dr. Mohan Prasanna'
        ],
        'To' => [[
            'Email' => $email,
            'Name'  => $name
        ]],
        'Subject' => $subject,
        'TextPart' => $textMsg,
        'HTMLPart' => $htmlMsg
    ]]
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.mailjet.com/v3.1/send");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, "$apiKey:$apiSecret");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    error_log("Mailjet cURL error: " . curl_error($ch));
}

curl_close($ch);

// 6) Redirect to admin page
header("Location: admin.php");
exit;
?>
