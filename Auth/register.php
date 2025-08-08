<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="../style.css">  
</head>
<body>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST["name"];
  $password = $_POST["password"];
  Submit($name, $password);
}

function Submit($name, $password) {
    $file_path = "../users.csv";  
    if (file_exists($file_path)) {
        $file = fopen($file_path, "r");
        while (($data = fgetcsv($file)) !== false) {
            if ($data[0] == $name) {
                echo "Name already exists!";
                fclose($file);
                return; 
            }
        }
        fclose($file);
    }


    $file = fopen($file_path, "a");
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    fputcsv($file, [$name, $hashedPassword]);
    fclose($file);

    echo "You have registered!";
}

?>


  <h1 id="title">REGISTER HERE!</h1>
  <form method="POST" action="register.php">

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
