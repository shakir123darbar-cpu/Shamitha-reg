<?php
header('Content-Type: application/json');

// Database configuration
$host = 'sql109.infinityfree.com';
$db_user = 'if0_40350387';
$db_password = 'OjfWpaQWvN';
$db_name = 'if0_40350387_web_db';

// Connect
$conn = new mysqli($host, $db_user, $db_password, $db_name);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents('php://input'), true);

// If JSON fails, fallback to form POST
if (!$data) {
    $data = $_POST;
}

// Normalize fields
$full_name = $data['full_name'] ?? $data['fullName'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';
$date_of_birth = $data['date_of_birth'] ?? $data['dob'] ?? '';
$gender = $data['gender'] ?? '';
$course = $data['course'] ?? '';
$address = $data['address'] ?? '';
$terms_accepted = isset($data['terms_accepted']) && $data['terms_accepted'] ? 1 : 0;

// Insert into DB
$stmt = $conn->prepare("
    INSERT INTO students (full_name, email, phone, date_of_birth, gender, course, address, terms_accepted)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param(
    "sssssssi",
    $full_name,
    $email,
    $phone,
    $date_of_birth,
    $gender,
    $course,
    $address,
    $terms_accepted
);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'student_id' => 'STU' . str_pad($stmt->insert_id, 6, '0', STR_PAD_LEFT),
        'full_name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'date_of_birth' => $date_of_birth,
        'gender' => $gender,
        'course' => $course,
        'address' => $address,
        'registration_date' => date('Y-m-d H:i:s')
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database insert error: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
