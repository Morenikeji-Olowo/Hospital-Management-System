<?php
include "../config/db.php";

// Get json input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Get data from json
$patient_id = $data['patient_id'];
$doctor_id = $data['doctors_id'];
$status = $data['Status'];
$description = $data['Description'];
$category = $data['Category'];
$schedule = $data['Sche'];

// Check if patient exists
$check_patient = "SELECT * FROM patients WHERE Id = ?";
$check_patient_stmt = $conn->prepare($check_patient);
$check_patient_stmt->bind_param("i", $patient_id);
$check_patient_stmt->execute();
$check_patient_result = $check_patient_stmt->get_result();

if ($check_patient_result->num_rows == 0) {
    http_response_code(409);
    echo json_encode([
        "success" => false,
        "message" => "Patient does not exist"
    ]);
    exit();
}

// Create appointment
$sql = "INSERT INTO appointment (
    patient_id,
    doctors_id,
    Status,
    Description,
    Category,
    Sche
) VALUES (?,?,?,?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iissss", $patient_id, $doctor_id, $status, $description, $category, $schedule);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "New appointment created successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Something went wrong: " . $stmt->error
    ]);
}
?>
