<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('GET');

$pathInfo = explode('/', $_SERVER['PATH_INFO'] ?? '');
$id = end($pathInfo) ?? '';

// added count($pathInfo) > 2 to make sure there's no repeated pathInfo => [productOne.php/1/1]
if(!is_numeric($id) || $id == '' || count($pathInfo) > 2){
    response("The ID you entered is invalid. Plz enter valid ID, eg(....productOne.php/1).", 400);
}else{
    $supplier = select($conn, "SELECT * FROM ", "supplier ", "WHERE id = $id");
    
    if($supplier != NULL){
        response($supplier);
    }else{
        response("The ID you entered is not exists. Plz enter new ID.", 404);
    }
}
