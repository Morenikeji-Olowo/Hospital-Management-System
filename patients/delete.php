<?php 
include "../config/db.php";

if(isset($_GET["id"])){
      $id = $_GET["id"];

    //check if patient exists
    $check_patient = "Select * from patients where Id=$id";
    $check_patient->bind_param('i', $id);
    $check_patient->execute();
    $result = $check_patient->get_result();
    $patient = $result->fetch_assoc();

    if($result->num_rows == 0){
        http_response_code(404);
        echo json_encode([
            "success"->false,
            "message"->"Patient with id ". $id ."does not exist";
        ]);
        
    }
    else{
        // Delete patient
        $sql = "Delete from patients where Id=?";
        $stmt= $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            http_response_code(200);
    echo json_encode([
        "success"->true,
        "message"->"Patient with id".$id." is deleted successfully"
            ]);
        }
    }
}

else{
    http_response_code(500);
    echo json_encode([
        "success"=>false,
        "message"=>"Please provide patient id first"
    ]);
}


?>
