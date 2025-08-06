<?php
//Database
  include'../../assets/connexion.php';

  if(isset($_POST['submit'])) {
   
    // Count total files
    $countfiles = count($_FILES['Image']['name']);
   
    // Prepared statement

      $statement = $bdd -> prepare("INSERT INTO Projets ( Image, name, size, type, title_Projets, text_Projets, date_Projets ) 
                                    VALUES(?,?,?,?,?,?, NOW())");

       $statement-> execute(array (

        $_FILES['Image']['tmp_name'],
        $_FILES['Image']['name'],
        $_FILES['Image']['size'],
        $_FILES['Image']['type'],
        $_POST['title_Projets'],
        $_POST['text_Projets']));

       if (isset($_FILES['Image']['tmp_name'])) {  
            $taille = getimagesize($_FILES['Image']['tmp_name']);
            $largeur = $taille[0];
            $hauteur = $taille[1];
            $largeur_miniature = 300;
            $hauteur_miniature = $hauteur / $largeur * $largeur_miniature;
            $im = imagecreatefromjpeg($_FILES['Image']['tmp_name']);
            $im_miniature = imagecreatetruecolor($largeur_miniature, $hauteur_miniature);
            imagecopyresampled($im_miniature, $im, 0, 0, 0, 0, $largeur_miniature, $hauteur_miniature, $largeur, $hauteur);
            imagejpeg($im_miniature, '../Controler/assets/img/projets/'.$_FILES['Image']['name'], 200);
            echo '<img src="../Controler/admin/static/img/Projets/'. $_FILES['Image']['name'] . '">';
        }

       if (isset($_FILES['Image']) AND $_FILES['Image']['error']== 0) {
                          
                          $dossier = '../Controler/assets/img/projets/';
                          $ficher = basename($_FILES['Image']['name']);

                           if ($_FILES['Image']['size']<=10000000) {
                            
                              $infoImage = pathinfo($_FILES['Image']['name']);
                              $extension_upload = $infoImage ['extension'];
                              $extension_autoriser = array('jpeg', 'png' , 'jpg' , 'gif');

                                if (in_array($extension_upload, $extension_autoriser)) {
                                  move_uploaded_file($_FILES['Image']['tmp_name'], $dossier .$ficher );
                                   echo '../Controler/assets/img/projets/' . $_FILES['Image']['name'] . '">';

                                }
                           }
                        }   
                
                      }

       
                       header('location:../Controler/Projets.php');
                      // echo "bien enreg";

?>
