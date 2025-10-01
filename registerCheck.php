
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
//var_dump($_POST);
$errors = [];
$currentUser = [];
$users = [];
$approved = true;
$firstName = $_POST['firstName'];
$middleName = $_POST['middleName'];
$lastName = $_POST['lastName'];
$phone = $_POST['phone'];
$dateOfBirth = $_POST['dateOfBirth'];
$gender = $_POST['gender'];
$city = $_POST['city'];
$address = $_POST['address'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = $_POST['password'];
$password_confirmation = $_POST['password_confirmation'];
$regexNames= "/^[a-zA-Z ]{3,15}$/";
$regexNumber = '/^(?:010|011|012|015)[0-9]{8}$/';
$regexEmail = '/^[a-zA-Z0-9_.]+@[a-zA-Z]{3,10}+\.[a-zA-Z]{3,5}$/';
$regexUsername = '/^(?=.*\.)[a-zA-Z0-9._]{7,}$/';
$regexPassword='/^[a-zA-Z0-9@#$]{8,20}$/';
function cleanData($data){
    $cleaned = trim($data);
    $cleaned = strip_tags($cleaned);
    $cleaned = htmlspecialchars($cleaned);
    return $cleaned;
}
$username = cleanData($username);
$email = cleanData($email);
$password = cleanData($password);
$firstName = cleanData($firstName);
$middleName = cleanData($middleName);
$lastName = cleanData($lastName);
$phone = cleanData($phone);
$dateOfBirth = cleanData($dateOfBirth);
$gender = cleanData($gender);
$city = cleanData($city);
$address = cleanData($address);
if(preg_match( $regexNames, $firstName)) {
    $firstName = ucfirst(strtolower(trim($firstName)));
}else{
    $errors[] = "The firstname is not accepted";
}
if(preg_match( $regexNames, $middleName)) {
    $middleName = ucfirst(strtolower(trim($middleName)));
}else{
    $errors[] = "The middle name is not accepted";
}
if(preg_match( $regexNames, $lastName)) {
    $lastName = ucfirst(strtolower(trim($lastName)));
}else{
    $errors[] = "The last name is not accepted";
}
if(!preg_match($regexNumber,$phone)){
    $errors[] = "Phone number is not accepted";
}
if(empty($dateOfBirth)){
    $errors[] = "Date of Birth is required";
}

if(empty($gender)){
    $errors[] = "Gender is required";
}

if(empty($city)){
    $errors[] = "City is required";
}

if(empty($address)){
    $errors[] = "Address is required";
}

if(!preg_match($regexEmail,$email)){
    $errors[] = "Email is invalid";
}

if(!preg_match($regexUsername,$username)){
    $errors[] = "Username is invalid";
}

if(!preg_match($regexPassword,$password)){
    $errors[] = "Password is invalid";
}
if(!preg_match($regexPassword,$password_confirmation)){
    $errors[] = "Password confirmation is invalid";
}else if($password !== $password_confirmation){
    $errors[] = "Password confirmation must match the password";
}


foreach ($database['createdUsers']['data'] as $user) {
    if ($user['username'] === $username) {
        $errors[] = "Username already exists";
        $approved = false;
    }
    
    if ($user['email'] === $email) {
        $errors[] = "Email already exists";
        $approved = false;
    }
}
foreach ($database['users'] as $user) {
    if ($user['username'] === $username) {
        $errors[] = "Username already exists";
        $approved = false;
    }

    if ($user['email'] === $email) {
        $errors[] = "Email already exists";
        $approved = false;
    }
}
if ($approved && $errors === []) {
    $currentUser = [
        'id'=>$database['createdUsers']['countID'],
        'username' => $username,
        'email' => $email,
        'firstName' => $firstName,
        'middleName' => $middleName,
        'lastName' => $lastName,
        'password'    => $password,
        'phone' => $phone,
        'dateOfBirth' => $dateOfBirth,
        'gender' => $gender,
        'city' => $city,
        'address' => $address,
        'mainData'    => []
    ];
    $database['createdUsers']['countID']++;
    $database['createdUsers']['data'][] = $currentUser;
    echo json_encode(["status"=>200,"data"=>$currentUser]);
    file_put_contents("database.json", json_encode($database));
    //var_dump($database['createdUsers']);
    exit;
}
if(!empty($errors)){
    echo json_encode(["status"=>400,"data"=>$errors]);
    exit;
}