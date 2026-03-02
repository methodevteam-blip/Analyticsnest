<?php
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => false, 'message' => 'Invalid request.']);
    exit;
}

// Sanitize Inputs
$name    = strip_tags(trim($_POST['name'] ?? ''));
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone   = strip_tags(trim($_POST['phone'] ?? ''));
$subject = strip_tags(trim($_POST['subject'] ?? 'Website Contact'));
$message = strip_tags(trim($_POST['message'] ?? ''));

// Validation
if (!$name || !$email || !$phone || !$message) {
    echo json_encode(['status' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

// Recipient
$to = "info@analyticsnest.co";

// Email Subject
$mailSubject = "Contact Form: $subject";

// Email Body
$body = "You have received a new contact form submission:\n\n";
$body .= "Name: $name\n";
$body .= "Email: $email\n";
$body .= "Phone: $phone\n";
$body .= "Subject: $subject\n\n";
$body .= "Message:\n$message\n\n";
$body .= "----\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? 'N/A');

// Headers
$headers = "From: Website Contact <no-reply@analyticsnest.co>\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send Mail
if (mail($to, $mailSubject, $body, $headers)) {
    echo json_encode(['status' => true, 'message' => '✅ Thank you! Your message has been sent.']);
} else {
    echo json_encode(['status' => false, 'message' => '❌ Sorry, email could not be sent.']);
}
