
<?php
     //Database
  include'../../assets/connexion.php';

  if (isset($_POST['submit'])){

         $req = $bdd -> prepare("INSERT INTO Comment (Comment,name_Comment,email_Comment,date_Comment ) 
            VALUES(?,?,?, NOW()) "); 
     }

         $req-> execute(array (
            $_POST['Comment'],
            $_POST['name_Comment'],
             $_POST['email_Comment']
         ));

         echo "Bien enregistrer";


    header('location:../Views/Blogs.php');
?>

