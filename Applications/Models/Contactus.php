<!DOCTYPE html>
<html>
<head><meta charset="utf-8">

<?php     

//Database
 include'../../assets/connexion.php';

       $req = $bdd -> prepare("INSERT INTO Messages (Name,Email,Message,DateMessage) VALUES(?,?,?, NOW()) ");  

       $req-> execute(array (
            $_POST['Name'],                
            $_POST['Email'],
            $_POST['Message']

         ));         

header('location:../Views/Contact.php');
?>

</head>
<body>

</body>
</html>