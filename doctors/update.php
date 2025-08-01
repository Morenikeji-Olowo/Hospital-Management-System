<?php   
include "../config/db.php"; 

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$doctor_first_name = $data['first_name'];
$doctor_last_name = $data['last_name'];
$doctor_email = $data['email'];
$doctor_password =password_hash($data['password']);

$check_patient = "Select * from doctors where Id=?";
$check_patient->bind_param('i', $id);
$check_patient->execute();
$result = $check_patient->get_result();
$patient = $result->fetch_assoc();

    if($result->num_rows == 0){
        http_response_code(404);
        echo json_encode([
            "success"->false,
            "message"->"Doctor with id ". $id ."does not exist"
        ]);
        
    }

            // update the doctor's data
        $sql = "UPDATE doctors SET first_name=?,last_name=?,
        email=?,password=? WHERE Id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $doctor_first_name, $doctor_last_name, $doctor_email, $doctor_password);

    
        if($stmt->execute()){
            http_response_code(200);
            echo json_encode([
                "success"->true,
                "message"->"Patient updated successfully"
            ]);
        }else{
            http_response_code(500);
            echo json_encode([
                "success"->false,
                "message"->"Failed to update patient"
            ]);
        }
?>