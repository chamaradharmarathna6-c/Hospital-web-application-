<?php
   $host = 'localhost';
   $user = 'root';
   $pass = '';
   $dbname = 'hospital';

   $conn = mysqli_connect($host, $user, $pass, $dbname);

   if(!$conn) {
    die('Error occured connnecting to Database');
   }

?>