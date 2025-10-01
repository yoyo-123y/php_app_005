<?php
header('Content-Type: application/json');
$url = "https://dummyjson.com/users?limit=208";
$jsonFile = file_get_contents("database.json");
$database = json_decode($jsonFile, true);
if(empty($database)){
    $dummyJsonDB=file_get_contents($url);
    $database = json_decode($dummyJsonDB, true);
    $database = ["users"=>$database['users'],"createdUsers"=>["countID"=>0,"data"=>[]]];
    file_put_contents("database.json", json_encode($database));
    //var_dump($database);
}
$errors = [];
$username = $_POST['username'];
$password = $_POST['password'];
$regexUsername = '/^(?=.*\.)[a-zA-Z0-9._]{7,}$/';
$regexPassword='/^[a-zA-Z0-9@#$]{8,20}$/';
function cleanData($data){
    $cleaned = trim($data);
    $cleaned = strip_tags($cleaned);
    $cleaned = htmlspecialchars($cleaned);
    return $cleaned;
}
$username = cleanData($username);
$password = cleanData($password);
if(!preg_match($regexUsername,$username)){
    $errors[] = "Username is invalid";
}

if(!preg_match($regexPassword,$password)){
    $errors[] = "Password must be between 8 and 20 characters";
}
if($errors===[]){
    foreach($database["createdUsers"]['data'] as $user){
        if($user["username"] === $username && $user["password"] === $password){
            echo json_encode(["state"=>200,"data"=>$user]);
            exit;
        }
    }
    foreach($database["users"] as $user){
        if($user["username"] === $username && $user["password"] === $password){
            echo json_encode(["state"=>200,"data"=>$user]);
            exit;
        }
    }
    $errors[] = "The username or password are not correct";
    echo json_encode(["status"=>400,"data"=>$errors]);
    exit;
}else{
    echo json_encode(["status"=>400,"data"=>$errors]);
    exit;
}