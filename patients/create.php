<?php
include "../config/db.php";

// Get json input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Get data from json
$patient_name = $data['name'];
$patient_email = $data['email'];
$patient_phone = $data['phone'];
$patient_address = $data['address'];
$patient_blood_group = $data['blood_group'];
$patient_gender = $data['gender'];
$patient_weight = $data['weight'];
$patient_genotype = $data['genotype'];
$patient_nin = $data['nin'];


// Check Duplicate email
$check_email = "SELECT * FROM patients WHERE Email = ?";
$stmt = $conn->prepare($check_email);
$stmt->bind_param("s", $patient_email);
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


// sql statement

$sql = "INSERT INTO patients(
Name,
Email,
Phone,
Address,
Blood_Group,
Gender,
Weight,
GenoType,
 NIN) 
VALUES (?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $patient_name,$patient_email,$patient_phone,$patient_address
,$patient_blood_group,$patient_gender,
$patient_weight,$patient_genotype,$patient_nin);


//execute the query
if($stmt->execute()){
    http_response_code(201);
    echo json_encode([
        "success"=>true,
        "message"=>"New patient created successfully"
    ]);
}

else{
    http_response_code(500);
    echo json_encode([
        "success"=>false,
        "message"=>"Something went wrong". $conn->error
    ]);
}



?> 