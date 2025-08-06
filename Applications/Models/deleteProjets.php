<?php


// Database
include'../../assets/connexion.php';

     $id  = $_GET["id_Projets"] ;
 
  //requête SQL:
 $req = "DELETE FROM Projets WHERE id_Projets= ".$id;

      
  //exécution de la requête:
  $new = $bdd->prepare($req) ;
  $new->execute();
  $donne = $new->rowCount();
  print('Effacement de ' .$donne. ' entrées.');
 
  //affichage des résultats, pour savoir si la suppression a marchée:
  if($req)
  {
    echo("La suppression à été correctement effectuée") ;
  }
  else
  {
    echo("La suppression à échouée") ;
  }

  header('location:../Controler/All-Projets.php');

?>