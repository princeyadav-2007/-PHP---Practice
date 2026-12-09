<?php
<<<<<<< HEAD
if($_SERVER["RESQUET_METHOD"]=="POST"&&isset($_FILES["product_image"]))
    $file=$_FILES["image"];
$target="uploads/";
if(!is_dir($target)){
    mkdir($target,0777,true);
}
$targetpath= $targetDir . baseman($file["name"]);
if
=======

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request.');
}

// Check file upload
if (!isset($_FILES['cover'])) {
    die('No file selected.');
}

$file = $_FILES['cover'];

// Check upload error
if ($file['error'] !== UPLOAD_ERR_OK) {
    die('File upload failed.');
}

// Maximum size = 2 MB
$maxSize = 2 * 1024 * 1024;

if ($file['size'] > $maxSize) {
    die('File is too large. Maximum size is 2 MB.');
}

// Check that it is actually an image
$imageInfo = getimagesize($file['tmp_name']);

if ($imageInfo === false) {
    die('Please upload a valid image.');
}

// Allowed image types
$allowedTypes = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp'
];

if (!in_array($imageInfo['mime'], $allowedTypes, true)) {
    die('Only JPG, PNG, GIF and WEBP images are allowed.');
}

// Create uploads folder if it doesn't exist
$uploadDir = __DIR__ . '/uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Get extension
$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

// Generate unique filename
$fileName = uniqid('image_', true) . '.' . $extension;

$destination = $uploadDir . $fileName;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $destination)) {

    echo "Image uploaded successfully.<br>";
    echo "File name: " . htmlspecialchars($fileName) . "<br>";
    echo "Size: " . round($file['size'] / 1024, 2) . " KB<br>";

    echo '<img src="uploads/' . htmlspecialchars($fileName) . '" width="300">';
    
} else {
    echo "Failed to save the uploaded file.";
}
?>
>>>>>>> a4ef04741792b38ad202d5938b2fd76a8c972594
