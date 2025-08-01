<?php 
include "../config/db.php";

// checks if a specific patient id is requested
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = "SELECT * FROM patients WHERE id = $id";
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc(); 

    if($result->num_rows > 0){  
        http_response_code(200); 
        echo json_encode([
            "success" => true,
            "data" => $patient
        ]);
    }
    else{
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Patient not found"
        ]);
    }
    $stmt->close();
}

else{
    // Get all Patients
    $stmt = "SELECT * FROM patients";
    $result = $conn->query($stmt);

    if($result->num_rows > 0){
        $patients = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $patients
        ]);
    }
    else{
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "No patients found"
        ]);
        exit();
    }

    echo json_encode([
        "success" => true,
        "data" => $patients
    ]);
}



?>