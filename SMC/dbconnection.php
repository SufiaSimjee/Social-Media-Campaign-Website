<?php
  
   $serverName = 'localhost';
   $username = 'root';
   $password = '';
   $databaseName = 'SMCdb';
   $conn = '';

   //creating connection
   $conn = new mysqli($serverName, $username, $password, $databaseName);

   // checking to see if there was an error during the connection
   if ($conn->connect_error) {
      die('Could not connect to the database');
   }

?>