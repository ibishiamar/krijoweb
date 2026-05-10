<?php
header('Content-Type: application/json');
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metoda e gabuar']);
    exit;
}

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$package = sanitize($_POST['package'] ?? '');
$project_type = sanitize($_POST['project_type'] ?? '');
$message = sanitize($_POST['message'] ?? '');
$deadline = !empty($_POST['deadline']) ? sanitize($_POST['deadline']) : NULL;

if (empty($name) || empty($email) || empty($phone) || empty($package) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Ju lutem plotësoni të gjitha fushat']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email adresa nuk është valide']);
    exit;
}

$sql = "INSERT INTO orders (name, email, phone, package, project_type, message, deadline, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $email, $phone, $package, $project_type, $message, $deadline);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Porosia u dërgua me sukses! Do të kontaktohemi brenda 24 orëve.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gabim gjatë ruajtjes së porosisë']);
}
$stmt->close();
$conn->close();
?>