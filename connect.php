<?php
$HOSTNAME = 'localhost';
$USERNAME = 'root';
$PASSWORD = '';  //Za81as@#1212 ekhane password diye kibhabe kore??
$DATABASE = 'signupfroms';

$con = mysqli_connect($HOSTNAME, $USERNAME, $PASSWORD, $DATABASE);
if ($con) {
  echo "Connection is sucessfully";
} else {
  die(mysqli_connect($con));
}


?>