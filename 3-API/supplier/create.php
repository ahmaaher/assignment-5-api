<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('POST');

$name   = trim($_POST['name'] ?? "");
$phone   = trim(htmlspecialchars($_POST['phone'] ?? ""));
$email   = trim(htmlspecialchars($_POST['email'] ?? ""));
$birth_date  = trim(htmlspecialchars($_POST['birth_date'] ?? ""));

$errors = [];

// =========== Name validation ===========
$namePattern = "/^[a-zA-Z ']{3,30}$/";

if (empty($name)) {
    $errors['name'] = "Plz enter your name";
} elseif (!preg_match($namePattern, $name)) {
    $errors['name'] = "Plz enter valid name";
}

// =========== Phone validation ===========
if (empty($phone)) {
    $errors['phone'] = "Plz enter phone";
}

// =========== Email validation ===========
if (empty($email)) {
    $errors['email'] = "Plz enter your email";
}

// =========== birth_date validation ===========
if (empty($birth_date)) {
    $errors['birth_date'] = "Plz enter the your date of birth";
}


if (!empty($errors)) {
    response($errors, 400);
    exit();
} else {
    $sql = "INSERT INTO supplier (name, phone, email, birth_date)
                    VALUES ('$name', '$phone', '$email', '$birth_date')";
    
    if(mysqli_query($conn, $sql)){
        
        $id = mysqli_insert_id($conn);
        $inserted_supplier = select($conn, "SELECT * FROM ", "supplier ", "WHERE id = $id");
        
        response($inserted_supplier, 201);
    }
}
