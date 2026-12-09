<?php
if($_SERVER["RESQUET_METHOD"]=="POST"&&isset($_FILES["product_image"]))
    $file=$_FILES["image"];
$target="uploads/";
if(!is_dir($target)){
    mkdir($target,0777,true);
}
$targetpath= $targetDir . baseman($file["name"]);
if