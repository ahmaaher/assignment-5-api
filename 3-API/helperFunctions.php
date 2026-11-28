<?php

function select($conn, $query, $col, $where = ''){
    $sql = $query . $col . $where;
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 1){
        $col = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }else{
        $col = mysqli_fetch_assoc($result);
    }
    
    return $col;
}

function delete($conn, $query, $col, $where = ''){
    $sql = $query . $col . $where;
    mysqli_query($conn, $sql);
}

function response($data, $status = 200){
    http_response_code($status);
    echo json_encode($data);
    exit();
}

function checkIfNotMethod($method){
    
    $validMethod = $_POST['_method'] ?? $_SERVER['REQUEST_METHOD'];

    if($validMethod !== strtoupper($method)){
        response("Method not allowed.", 405);
    }
}