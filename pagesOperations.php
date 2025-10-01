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
$order = $_POST["order"];
$data = $_POST["data"];
$found = false;
if($order == "addPage"){
    if($data["type"] == "user"){
        foreach($database['users'] as $user ){
            if($user['id']==$data['id']){
                $found=true;
                if(!isset($user['maindata'])){
                    $database['users'][$user['id']]['maindata'] = [];
                }
                foreach($database['users'][$user['id']]['maindata'] as $page ){
                    if($data['page']['id'] == $page['id']){
                        echo json_encode(['status'=> '400','message'=> 'The page is already created']);
                        exit;
                    }
                }
                $database['users'][$user['id']]['maindata'][] = $data['page'];
            }
            echo json_encode(['status'=> '200','message'=> 'success']);
            exit;
        }
    }elseif($data["type"] == "cuser"){
        foreach($database['createdUsers']['data'] as $user ){
            if($user['id']==$data['id']){
                $found=true;
                $database['createdUsers']['data'][$user['id']]['maindata'][] = $data['page'];
            }
            echo json_encode(['status'=> '200','message'=> 'success']);
            exit;
        }
    }
}
if($order == "savePage"){
    if($data["type"] == "user"){
        foreach($database['users'] as $user ){
            if($user['id']==$data['id']){
                $found=true;
                if(!isset($user['maindata'])){
                    $database['users'][$user['id']]['maindata'] = [];
                }
                $database['users'][$user['id']]['maindata']['pageID'] = $data['page'];
                echo json_encode(['status'=> '200','message'=> 'success']);
                exit;
            }
        }
    }elseif($data["type"] == "cuser"){
        foreach($database['createdUsers']['data'] as $user ){
            if($user['id']==$data['id']){
                $found=true;
                $database['createdUsers']['data'][$user['id']]['maindata']['pageID'] = $data['page'];
                echo json_encode(['status'=> '200','message'=> 'success']);
                exit;
            }
        }
    }
}
if(!$found){
    echo json_encode(['status'=> '400','message'=> 'Id not found']);
    exit;
}