<?php
session_start(); // Must be called before any output
$_SESSION["customer"] = "chandu_shop";
echo "Logged in as: " . $_SESSION["customer"];

