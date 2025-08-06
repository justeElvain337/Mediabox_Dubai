<?php
//Database
  //Database
 include'../../assets/connexion.php';  

       $req = $bdd -> prepare("INSERT INTO Publication (date_publication,lien_publication,categories_publication) 
        VALUES( NOW(),?,?)");  
       $req-> execute(array (
            $_POST['lien_publication'],            
            $_POST['categories_publication']

         ));         

header('location:../Controler/Publication.php');
       // echo " Bien enregistrer";
?>
