<?php
session_start();


$title = $_REQUEST['title'];
$detail = $_REQUEST['detail'];
$date = $_REQUEST['date'];
$MIN_LENGTH = 3;

$errors =[];

// user date time a upor 
$userDate = strtotime($date);
$today = strtotime('today');

if(empty($title)){
    $errors['title_error'] = "title error";
}else if(strlen($title) < $MIN_LENGTH){
     $errors['title_error'] = "title is to short";
}

if(count($errors)){
    $_SESSION['name_errors'] = $errors;
    $_SESSION['old_data'] = $_REQUEST;
    header("location:../index.php");
}

if(!empty($date) && $userDate < $today){
    $errors['date_error'] = "date must be a present or future date";
}