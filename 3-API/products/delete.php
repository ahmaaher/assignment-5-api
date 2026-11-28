<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('DELETE');

$pathInfo = explode('/', $_SERVER['PATH_INFO'] ?? '');
$id = end($pathInfo) ?? '';

// added count($pathInfo) > 2 to make sure there's no repeated pathInfo => [productOne.php/1/1]
if(!is_numeric($id) || $id == '' || count($pathInfo) > 2){
    response("The ID you entered is invalid. Plz enter valid ID, eg(....delete.php/1).", 400);
}else{
    $products = select($conn, "SELECT id FROM ", "products ", "WHERE id = $id");
    
    if(!$products){
        response("The ID you're trying to delete isn't exists!", 404);
    }else{
        delete($conn, "DELETE FROM ", "products ", "WHERE id = $id");
        response("The Product of ID $id is deleted successfully.");
    }

}
