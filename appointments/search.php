<?php
include "../config/db.php";

if (isset($_GET["appointment_id"])) {
    $appointment_id = $_GET['appointment_id'];
    $sql = "SELECT * FROM appointment WHERE Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $appointment_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if ($result->num_rows > 0) {
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => $appointment
        ]);
        exit();
    } else {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Appointment not found"
        ]);
    }
}

else if (isset($_GET["patient_id"])) {
    $patient_id = $_GET["patient_id"];
    $sql = "SELECT * FROM appointment WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if ($result->num_rows > 0) {
        http_response_code(200);
        $appointments = [];
        foreach($result as $appointment) {
            $appointments[] = $appointment;
        }

        echo json_encode([
            "success" => true,
            "data" => $appointments
        ]);
        exit();
    } else {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Appointment not found"
        ]);
    }
}

else if (isset($_GET["doctors_id"])) {
    $doctors_id = $_GET["doctors_id"];
    $sql = "SELECT * FROM appointment WHERE doctors_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $doctors_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if ($result->num_rows > 0) {
        $appointments = [];
        foreach($result as $appointment) {
            $appointments[] = $appointment;
        }

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => $appointments
        ]);
        exit();
    } else {
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Appointment not found"
        ]);
    }
}

else {
    $sql = "SELECT * FROM appointment";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if ($result->num_rows > 0) {
        $appointments = [];
        foreach($result as $appointment) {
            $appointments[] = $appointment;
        }

        http_response_code(200);
        echo json_encode([
            "success" => true,
            "data" => $appointments
        ]);
        exit();
    }
}
?>
