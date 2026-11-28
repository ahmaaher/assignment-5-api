<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('PUT');

$pathInfo = explode('/', $_SERVER['PATH_INFO'] ?? '');
$id = end($pathInfo) ?? '';

$data = json_decode(file_get_contents('php://input'), TRUE);
if(!$data){$data = $_POST;}


$supplier = select($conn, "SELECT * FROM ", "supplier ", "WHERE id = $id");

$rawName    = trim($data['name'] ?? '');
$name       = htmlspecialchars($rawName !== '' ? $rawName : $supplier['name']);

$rawPhone   = trim($data['phone'] ?? '');
$phone      = htmlspecialchars($rawPhone !== "" ? $rawPhone : $supplier['phone'] ?? '');

$rawEmail   = trim($data['email'] ?? '');
$email      = $rawEmail !== '' ? $rawEmail : $supplier['email'] ?? '';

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


if (!empty($errors)) {
    response($errors, 400);
    exit();
} else {
    $sql = "UPDATE supplier 
                    SET name = '$name', phone = '$phone', email = '$email'
                    WHERE id = $id";
    
    if(mysqli_query($conn, $sql)){
        $updated_supplier = select($conn, "SELECT * FROM ", "supplier ", "WHERE id = $id");
        
        response($updated_supplier, 201);
    }
}
