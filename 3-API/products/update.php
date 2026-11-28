<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('PUT');

$pathInfo = explode('/', $_SERVER['PATH_INFO'] ?? '');
$id = end($pathInfo) ?? '';

$data = json_decode(file_get_contents('php://input'), TRUE);
if (!$data) {
    $data = $_POST;
}


$product = select($conn, "SELECT * FROM ", "products ", "WHERE id = $id");

$rawName    = trim($data['name'] ?? '');
$name       = htmlspecialchars($rawName !== '' ? $rawName : $product['name']);

$rawCode   = trim($data['code'] ?? '');
$code      = htmlspecialchars($rawCode !== "" ? $rawCode : $product['code'] ?? '');

$rawDesc   = trim($data['description'] ?? '');
$desc      = htmlspecialchars($rawDesc !== "" ? $rawDesc : $product['description'] ?? '');

$rawPrice   = trim($data['price'] ?? '');
$price      = $rawPrice !== '' ? $rawPrice : $product['price'] ?? '';

$rawSupplier_id  = trim($data['supplier_id'] ?? '');
$supplier_id    = $rawSupplier_id !== '' ? $rawSupplier_id : $product['supplier_id'] ?? '';

$image = $_FILES['image'] ?? NULL;
$imageName = $image['name'] ?? NULL;

$errors = [];

// =========== Name validation ===========
$namePattern = "/^[a-zA-Z ']{3,30}$/";

if (!preg_match($namePattern, $name)) {
    $errors['name'] = "Plz enter valid name";
}



if (!isset($imageName)) {
    $imageName = $product['image'];

    $sql = "UPDATE products 
                     SET name = '$name',
                            code = '$code',
                            description = '$desc',
                            price = '$price',
                            supplier_id = '$supplier_id',
                            image = '$imageName'
                     WHERE id = $id";

    if (mysqli_query($conn, $sql)) {

        $updated_product = select($conn, "SELECT * FROM ", "products ", "WHERE id = $id");

        response($updated_product, 201);
    }

}else{
    // =========== Image validation ===========
    $validExtensions = ["png", "jpg", "jpeg", "gif"];
    $imageExtension = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

    if (!in_array($imageExtension, $validExtensions)) {
        $errors['image'] = "Plz upload valid photo with extension from (png, jpg, jpeg, gif)";
    }

    if (!empty($errors)) {
        response($errors, 400);
        exit();
    } else {
        $new_uploded_photo = pathinfo($image['name'], PATHINFO_FILENAME) . "_" . uniqid() . "_" . time() . "." . $imageExtension;
        move_uploaded_file($image['tmp_name'], "../uploads/$new_uploded_photo");

        $oldImage = $product['image'];
        
        $sql = "UPDATE products 
                    SET name = '$name',
                        code = '$code',
                        description = '$desc',
                        price = '$price',
                        supplier_id = '$supplier_id',
                        image = '$new_uploded_photo'
                    WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            if(file_exists("../uploads/$oldImage")){
                unlink("../uploads/$oldImage");
            }

            $updated_product = select($conn, "SELECT * FROM ", "products ", "WHERE id = $id");
            response($updated_product, 201);
        }
    }

}



