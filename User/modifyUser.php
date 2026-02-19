<!DOCTYPE html>
<html lang="en">
<?php
//var_dump($_SERVER['REQUEST_METHOD']);

//error_reporting(E_ALL);
//ini_set('display_errors', 1);
$user_id = $_GET['id'];

include_once "../connect_ddb.php";

    if (!$conn) {
        echo("Connexion échouée !");
        echo ("Avant");
    die(" STOP ");
    echo ("Après");
    
    }
    
    echo "Connexion OK !";

  
    

 


if(isset($_POST['send'])&&
(isset($_POST['username'])&& isset($_POST['email'])
    && $_POST['username']!="" && $_POST['email']!=""))
//  isset($_POST['username'])
// && isset($_POST['email']) && isset($_POST['username'])!="" 
// && isset($_POST(['email']!=""))
{
   // include_once "../connect_ddb.php";
    extract($_POST);
   // $sql = "UPDATE users SET username= '$username', email= '$email' here `user-id`=$user_id";
    $sql = "UPDATE user 
                SET username='$username', email='$email' 
                WHERE `user-id`=$user_id ";

$result_update = mysqli_query($conn, $sql);

if($result_update){
    header("Location: showUser.php");
    exit();
} else {
    echo "Erreur UPDATE : " . mysqli_error($conn);
}
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modify User</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php 
    //include_once "../connect_dbb.php";

    
    //liste des utlisateur

    $sql = "SELECT * FROM user where `user-id` =$user_id";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

  

        ?>

    <h1>Modify User Information</h1>
    <form method="POST" action="modifyUser.php?id=<?=$user_id?>">
    <!-- <form id="modifyUserForm"> -->
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?=$row['username']?>"  required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?=$row['email']?>" required>


        <input type="submit" value="Modify" name="send">
        <a class="link back" href="showUser.php">Anuuler</a>

       
    </form>

</body>
</html>