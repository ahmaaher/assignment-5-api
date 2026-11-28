<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('POST');

$name   = trim($_POST['name'] ?? "");
$code   = trim(htmlspecialchars($_POST['code'] ?? ""));
$desc   = trim(htmlspecialchars($_POST['desc'] ?? ""));
$price  = trim(htmlspecialchars($_POST['price'] ?? ""));
$supplier_id  = trim($_POST['supplier_id'] ?? "");

$image = $_FILES['image'] ?? NULL;
$imageName = $image['name'] ?? NULL;

$errors = [];

// =========== Name validation ===========
$namePattern = "/^[a-zA-Z ']{3,30}$/";

if (empty($name)) {
    $errors['name'] = "Plz enter your name";
} elseif (!preg_match($namePattern, $name)) {
    $errors['name'] = "Plz enter valid name";
}

// =========== Code validation ===========
if (empty($code)) {
    $errors['code'] = "Plz enter the product Code";
}

// =========== Desc validation ===========
if (empty($desc)) {
    $errors['desc'] = "Plz enter the product Description";
}

// =========== Price validation ===========
if (empty($price)) {
    $errors['price'] = "Plz enter the product Price";
}

// =========== supplier_id validation ===========
if (empty($supplier_id)) {
    $errors['supplier_id'] = "Plz enter the product Supplier";
}

// =========== Image validation ===========
$validExtensions = ["png", "jpg", "jpeg", "gif"];
$imageExtension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

if (!isset($image['error']) || $image['error'] == UPLOAD_ERR_NO_FILE) {
    $errors['image'] = "Plz choose a photo!";
} elseif (!in_array($imageExtension, $validExtensions)) {
    $errors['image'] = "Plz upload valid photo with extension from (png, jpg, jpeg, gif)";
}

if (!empty($errors)) {
    response($errors, 400);
    exit();
} else {
    $sql = "INSERT INTO products (name, code, description, price, supplier_id, image)
                    VALUES ('$name', '$code', '$desc', '$price', $supplier_id, '$imageName')";
    
    if(mysqli_query($conn, $sql)){
        $new_uploded_photo = pathinfo($image['name'], PATHINFO_FILENAME) . "_" . uniqid() . "_" . time() . "." . $imageExtension;
        move_uploaded_file($image['tmp_name'], "../uploads/$new_uploded_photo");
        
        $id = mysqli_insert_id($conn);
        $inserted_product = select($conn, "SELECT * FROM ", "products ", "WHERE id = $id");
        
        response($inserted_product, 201);
    }
}
