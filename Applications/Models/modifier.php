<?php
//Database
  include'../../assets/connexion.php';



  if(isset($_POST['submit'])) {


        $imgTmp = $_FILES['Image']['tmp_name'];
        $imgName = $_FILES['Image']['name'];
        $imgSize = $_FILES['Image']['size'];
        $imgType = $_FILES['Image']['type'];
        $Title = $_POST['title_Blog'];
        $Text = $_POST['text_Blog'];
        $DateBlog = $_POST['date_Blog'];
        $idBlog = $_POST['id_Blog'];


    // Prepared statement

  $statement = $bdd -> query("UPDATE Blogs SET Image='$imgTmp', name='$imgName', size='$imgSize', type='$imgType', title_Blog='$Title', text_Blog='$Text',date_Blog='$DateBlog' WHERE id_Blog='$idBlog'");

      $statement-> execute(array (

        $_FILES['Image']['tmp_name'],
        $_FILES['Image']['name'],
        $_FILES['Image']['size'],
        $_FILES['Image']['type'],
        $_POST['title_Blog'],
        $_POST['text_Blog'],
        $_POST['id_Blog'] ));

       if (isset($imgTmp)) {  
            $taille = getimagesize($imgTmp);
            $largeur = $taille[0];
            $hauteur = $taille[1];
            $largeur_miniature = 300;
            $hauteur_miniature = $hauteur / $largeur * $largeur_miniature;
            $im = imagecreatefromjpeg($_FILES['Image']['tmp_name']);
            $im_miniature = imagecreatetruecolor($largeur_miniature, $hauteur_miniature);
            imagecopyresampled($im_miniature, $im, 0, 0, 0, 0, $largeur_miniature, $hauteur_miniature, $largeur, $hauteur);
            imagejpeg($im_miniature, '../Controler/assets/img/blog/'.$_FILES['Image']['name'], 200);
            echo '<img src="../Controler/admin/static/img/blogs/'. $_FILES['Image']['name'] . '">';
        }

       if (isset($_FILES['Image']) AND $_FILES['Image']['error']== 0) {
                          
                          $dossier = '../Controler/assets/img/blog/';
                          $ficher = basename($_FILES['Image']['name']);

                           if ($_FILES['Image']['size']<=10000000) {
                            
                              $infoImage = pathinfo($_FILES['Image']['name']);
                              $extension_upload = $infoImage ['extension'];
                              $extension_autoriser = array('jpeg', 'png' , 'jpg' , 'gif');

                                if (in_array($extension_upload, $extension_autoriser)) {
                                  move_uploaded_file($_FILES['Image']['tmp_name'], $dossier .$ficher );
                                   echo '../Controler/assets/img/blog/' . $_FILES['Image']['name'] . '">';

                                }
                           }
                        }   
                
                      }

       
                       header('location:../Controler/Blog.php');
                      // echo "bien enreg";

?>
