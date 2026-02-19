
<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);


$user_id = $_GET['id'];
include_once "../connect_ddb.php";
//include_once "../connect_ddb.php"; // Remonte d’un niveau pour inclure le fichier



echo "<pre>";
print_r($_GET);
echo "</pre>";  

/*
$sql = "DELETE FROM user where `user-id` =$user_id";
//echo("bonjour");

if(mysqli_query($conn,$sql)){
    //echo("supp");
    header("location:showUser.php?message=deleteSucces");
    //exit;
}
else { //echo "SUPPRESSION OK";
    header("location:showUser.php?message=Dlelet fail");
    //exit;
    
}

/*
if (!$conn) {
    echo("Connexion échouée !");
    echo ("Avant");
die(" STOP ");
echo ("Après");

}

echo "Connexion OK !";
echo "Avant";
die(" STOP ");
echo "Après";
*/

?>