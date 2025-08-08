<?php
session_start();

if (isset($_SESSION["name"])) {
    $name = $_SESSION["name"];
    echo "Welcome, {$name}";
} else {
    
    header("Location: login.php");
    exit();
}
?>



