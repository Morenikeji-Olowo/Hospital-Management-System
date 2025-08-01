<?php
include "../config/db.php";

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$id = $data['Id'];
$doctor_id = $data['doctors_id'];

// Check if appointment exists
$check_stmt = $conn->prepare("SELECT * FROM appointment WHERE Id = ?");
$check_stmt->bind_param("i", $id);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows == 0) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Appointment with ID $id does not exist"
    ]);
    exit();
}

// Check if doctor exists
$sql = "UPDATE appointment SET doctors_id = ?, Status = 'Booked' WHERE Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $doctor_id, $id);

if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Appointment updated successfully"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Failed to update appointment: " . $stmt->error
    ]);
}
?>
