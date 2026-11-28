<?php

header('Content-type: application/json');

require_once('../../2-connToDatabase.php');
require_once('../helperFunctions.php');

checkIfNotMethod('GET');

$products = select($conn, "SELECT * FROM ", "products");

response($products);