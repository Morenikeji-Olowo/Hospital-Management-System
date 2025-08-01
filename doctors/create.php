<?php
include '../config/db.php';

$js = file_get_contents('php://input');
$data = json_decode($js, true); // FIXED: was "js_decode", should be "json_decode"

$doctor_first_name = $data['first_name'];
$doctor_last_name = $data['last_name'];
$doctor_email = $data['email'];
$doctor_password = password_hash($data['password'], PASSWORD_DEFAULT); // FIXED: missing algorithm

// Check Duplicate email
$check_email = "SELECT * FROM doctors WHERE Email = ?";
$stmt = $conn->prepare($check_email);
$stmt->bind_param("s", $doctor_email);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows > 0){
    http_response_code(409);
    echo json_encode([
        "success" => false,
        "message" => "Email already exists"
    ]);
    exit();
}

$sql = "INSERT INTO doctors(first_name, last_name, email, password) VALUES (?, ?, ?, ?)"; // FIXED: removed extra comma

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $doctor_first_name, $doctor_last_name, $doctor_email, $doctor_password);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "New doctor created successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Something went wrong: " . $stmt->error
    ]);
}
?>

