<?php
session_start(); // Must be called before any output
$_SESSION["customer"] = "priya_shop";
echo "Logged in as: " . $_SESSION["customer"];
?>
<?PHP
session_start();
$_SESSION["Customer"]="prince_yadav";
echo"Logged in as:".$_SESSION["Customer"];
?>
<?php
session_start();
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}
$_SESSION["cart"][] = ["name" => "Wireless Mouse", "price" => 499];
echo "Cart items: " . count($_SESSION["cart"]);
?>