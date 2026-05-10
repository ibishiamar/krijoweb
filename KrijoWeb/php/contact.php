<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metoda e gabuar']);
    exit;
}

$name = sanitize($_POST['contact_name'] ?? '');
$email = sanitize($_POST['contact_email'] ?? '');
$message = sanitize($_POST['contact_message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Ju lutem plotësoni të gjitha fushat']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email adresa nuk është valide']);
    exit;
}

// Save to database
$sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Mesazhi u dërgua me sukses!']);
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Gabim gjatë ruajtjes së mesazhit']);
    exit;
}

$stmt->close();
$conn->close();
?>