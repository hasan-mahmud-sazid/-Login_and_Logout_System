<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include("connect.php");

  $USERNAME = $_POST["username"];
  $PASSWORD = $_POST["password"];





  $sql = "SELECT * FROM registration where username = '$USERNAME'";

  $result = mysqli_query($con, $sql);

  if($result){
    $rows = mysqli_num_rows($result);

    if($rows>0){
          echo "user is already exits";
    }else{
      $sql = "insert into `registration`(username, password) values ('$USERNAME','$PASSWORD')";
      $result = mysqli_query($con, $sql);

      if ($result) {
        echo "SIGNUP SUCCESSFULL";
      } else {
        die(mysqli_error($con));
      }
    }
  }


}

?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign Up Froms</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>

  <h1 class="text-center">Sign Up froms</h1>
  <div class="container mt-5">
    <form action="sign.php" method="POST">
      <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Name</label>
        <input type="text" class="form-control" placeholder="Enter Your Username" name="username">
      </div>
      <div class="mb-3">
        <label for="exampleInputPassword1" class="form-label">Password</label>
        <input type="password" class="form-control" placeholder="Enter Your Password" name="password">
      </div>
      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
  </div>

</body>

</html>