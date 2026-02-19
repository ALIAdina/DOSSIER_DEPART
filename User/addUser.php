<?php

/*
if(isset($_POST['send']))
{
    if(!empty($_POST['username']) && !empty($_POST['email']))
    {
        include_once "../connect_ddb.php";

        $username = $_POST['username'];
        $email = $_POST['email'];

        $sql ="INSERT INTO users (username,email) VALUES ('$username','$email')";

        if(mysqli_query($conn,$sql))
        {
            header("location:showUser.php");
            exit;
        }
        else {
            echo "Erreur SQL : " . mysqli_error($conn);
            exit;
        }
        
    }
    else
    {
        header("location:addUser.php?message=EmptyField");
        exit;
    }
}*/
if(isset($_POST['send']))
{
    if(isset($_POST['username'])&& isset($_POST['email'])
    && $_POST['username']!="" && $_POST['email']!="")
    {
        include_once "../connect_ddb.php";
       // extract($_POST);
       $username = $_POST['username'];
       $email = $_POST['email'];
        $sql ="INSERT INTO user (username,email) VALUES ('$username','$email')";
        if(mysqli_query($conn,$sql))
        {
            header("location:showUser.php");
        }
        else {
            header("location:addUser.php?message=AddFaile");
        }
    }
    else
{
    header("location:addUser.php?message=EmptyField");
}
}
/**/

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h1>Add User</h1>
    <form id="" method="post">
        <h1>Ajouter un utlisateur</h1>
        <input type="text" name="username" placeholder="Username">
        <input type="email" name="email" placeholder="Email">
        <input type="submit" value="ajouter" name="send">
        <a class="link back" href="showUser.php">Annuler</a>
    </form>
    
</body>
</html>