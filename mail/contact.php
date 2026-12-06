<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['message' => 'This form only accepts POST requests.']);
  exit;
}

if (!function_exists('mail')) {
  http_response_code(503);
  echo json_encode(['message' => 'Email sending is not enabled on this server. Please configure SMTP or enable PHP mail() in the hosting control panel.']);
  exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$m_subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $m_subject === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo json_encode(['message' => 'Please complete all fields with a valid email address.']);
  exit;
}

$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$m_subject = htmlspecialchars($m_subject, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

$to = 'esshemen22@gmail.com';
$subject = $m_subject . ': ' . $name;
$body = "You have received a new message from the Es Shemen website contact form.\n\n"
  . "Name: " . $name . "\n"
  . "Email: " . $email . "\n"
  . "Subject: " . $m_subject . "\n\n"
  . "Message:\n" . $message;
$headers = [
  'From: Es Shemen Website <esshemen22@gmail.com>',
  'Reply-To: ' . $email,
  'Content-Type: text/plain; charset=UTF-8',
  'X-Mailer: PHP/' . phpversion()
];

if (!mail($to, $subject, $body, implode("\r\n", $headers))) {
  http_response_code(500);
  echo json_encode(['message' => 'The mail server could not send your message. Please try again later.']);
  exit;
}

echo json_encode(['message' => 'Your message has been sent successfully.']);
?>
