<?php   
include "../config/db.php";


// Get json input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$name = $data['name'];
$email = $data['email'];
$phone = $data['phone'];
$address = $data['address'];
$blood_group = $data['blood_group'];
$gender = $data['gender'];
$weight = $data['weight'];
$genotype = $data['genotype'];
$nin = $data['nin'];
$id = $data['id'];

    //check if patient exists
    $check_patient = "Select * from patients where Id=?";
    $check_patient->bind_param('i', $id);
    $check_patient->execute();
    $result = $check_patient->get_result();
    $patient = $result->fetch_assoc();

    if($result->num_rows == 0){
        http_response_code(404);
        echo json_encode([
            "success"->false,
            "message"->"Patient with id ". $id ."does not exist"
        ]);
        
    }

  
        // update the patient data
        $sql = "UPDATE patients SET Name=?,Email=?,
        Phone=?,Address=?,Blood_Group=?,Gender=?,Weight=?
        ,GenoType=?, NIN=? WHERE Id=?";

        $stmt=$conn->prepare($sql);
        $stmt->bind_param("sssssssssi",
        $name,$email,$phone,$address,$blood_group,
        $gender,$weight,$genotype,$nin,$id);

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