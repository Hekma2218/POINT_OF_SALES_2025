<?php

$_host  = 'localhost';
$_user = "root";
$_pass = "";
$_db = 'point_of_sales_2025';

$connec = mysqli_connect($_host, $_user, $_pass, $_db);

if ($connec->connect_error) {
  die("Cannot Connect to $_db");
}

// echo "Connect to $_db is Success";

// $sql = "SELECT * FROM users";
// $result = $connec->query($sql);

// if ($result->num_rows > 0) {
//   while ($row = $result->fetch_assoc()) {
//     $name = $row['user_name'];

//     echo <<<TEXT
//     id: $name <br>
//     TEXT;
//   }
// } else {
//   echo "0 result";
// }
