<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="../style.css">  
</head>
<body>

<?php
session_start();

if ($_SERVER ["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"];
    $password = $_POST ["password"];

    $file_path = "../users.csv";

if (file_exists($file_path)){
    $file= fopen($file_path, "r");

while (($data = fgetcsv($file))!== false){
    if ($data[0] === $name && password_verify($password, $data[1])) {
        $_SESSION["name"] = $name;
        header("Location: ../dashboard.php");
         fclose($file);
         return;
    }
}
    
     fclose($file);
    echo "Incorrect name or password.";
  } else {
    echo "User file not found.";
  }
}
    
    
?>

  <h1 id="title">LOGIN HERE!</h1>
  <form method="POST" action="login.php">

    <div class="container">
      <label for="name">Name</label>
      <input type="text" id="name" name="name" required />
    </div>

    <div class="container">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required />
    </div>

    <button type="submit">Submit</button>

  </form>

</body>
</html>
