<?php

include_once('conecction.php');

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "update user set Username:username,Password:password where id:id" ;

    
    $sqlQuery = $conn->prepare($sql);
    $sqlQuery->bindParam(':id', $id);
    $sqlQuery->bindParam(':email', $email);
    $sqlQuery->bindParam(':password', $password);
    $sqlQuery->execute();
    echo "Data saved successfully";
  
}
header('location:dashboard.php');
exit()
?>
