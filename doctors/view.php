<?php 
include "../config/db.php";

// checks if a specific doctor id is requested
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $stmt = "SELECT * FROM doctors WHERE id = $id";
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $doctor = $result->fetch_assoc(); 

    if($result->num_rows > 0){  
        http_response_code(200); 
        echo json_encode([
            "success" => true,
            "data" => $doctor
        ]);
    }
    else{
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "patients not found"
        ]);
    }
    $stmt->close();
}

else{
    // Get all Patients
    $stmt = "SELECT * FROM doctors";
    $result = $conn->query($stmt);

    if($result->num_rows > 0){
        $doctor = $result->fetch_all(MYSQLI_ASSOC);

        echo json_encode([
            "success" => true,
            "data" => $doctor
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
        "data" => $doctor
    ]);
}



?>