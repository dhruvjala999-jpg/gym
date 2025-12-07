<?php
include("connection.php");
header('Content-Type: application/json');

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    echo json_encode(["status"=>"error","message"=>"Invalid ID"]); exit;
}

$id = intval($_GET['id']);
if($conn->query("DELETE FROM supplements WHERE id=$id")){
    echo json_encode(["status"=>"success","message"=>"Product deleted successfully!"]);
}else{
    echo json_encode(["status"=>"error","message"=>$conn->error]);
}
