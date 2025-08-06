<?php 
                

                                       // Database
                                            include'../../assets/connexion.php';
                                           

                                           

                                              if(isset($_GET['id_Projets']) AND !empty($_GET['id_Projets'])) {
                                                $get_id = htmlspecialchars($_GET['id_Projets']); 
                                                $req = $bdd ->prepare ("SELECT * , DATE_FORMAT(date_Projets, '%d %b %Y - %H:%i:%s') AS date_Projets FROM Projets WHERE id_Projets = ?"); 
                                               $req->execute(array($get_id));

                                                  if($req->rowCount() == 1) {
                                                  $donne = $req->fetch();

                                               $imageName = $donne['name'];
                                               $Adresse = '../controler/assets/img/projets/'.$imageName;
                                               $Title = $donne['title_Projets'];
                                               $Text = $donne['text_Projets'];
                                               $date_sql = $donne['date_Projets'];

                                               } else {
                                                  die('Cet article n\'existe pas !');
                                               }

                                            } 

                                            else {
                                               die('Erreur');
                                            }
                                

                                            ?>

   <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo $Title;?> | MediaBox </title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

 <?php include '../../assets/TopInc.php'; ?>

    <style type="text/css">
       
 </style>



</head>

<body class="bg-white">

    <?php include 'Navbar.php'; ?>


    <!-- About us Start -->
    <div class="container-fluid  bg-white">


<!-- Contact Start -->
    <div class="container-fluid donate bg-white pt-5 mt-5" data-parallax="scroll" data-image-src="img/carousel-2.jpg" style="border-radius: 16px;">
        <div class="container-fluid py-2">
            <div class="row g-5 ">
                <div class="col-lg-8 wow fadeIn" data-wow-delay="0.1s">
                
                 <div class="col">
                    <div class="h-100">
                      <img src="<?php echo $Adresse; ?>" class="card-img-top" alt="<?php echo $Title;?>">
                      <div class="card-body">
                        <h5 class="card-title text-uppercase pt-2"><?php echo $Title;?></h5>

                        <p class="card-text"><?php echo $Text; ?></p>
                      </div>
                                      
                    </div>
                </div>
            </div>
                  
                <div class="col-lg-4 fadeIn" data-wow-delay="0.5s">
            
                       <div class="row">

                           <div class="col-md-12 pb-3">

                                 <?php
                       // Database
                                include'../../assets/connexion.php';
                            
                                
                               $req = $bdd -> query ("SELECT *  , DATE_FORMAT(date_Projets, '%d %b %Y - %H:%i:%s') AS date_ok FROM Projets ORDER BY id_Projets DESC LIMIT 363"); 



                               while ($donne = $req->fetch()) {

                                   $imageName = $donne['name'];
                                   $Adresse = '../Controler/assets/img/Projets/'.$imageName;
                                   $Title = $donne['title_Projets'];
                                   $Text = $donne['text_Projets'];
                                   $Date = $donne['date_ok'];
                                   $IdProjets = $donne['id_Projets']
                                ?>

                                <div class="col">
                                    <div class="h-100">
                                      <img src="<?php echo $Adresse; ?>" class="card-img-top" alt="<?php echo $Title;?>">
                                      <div class="card-body">
                                        <a href="#"> <h5 class="card-title"><?php echo $Title;?></h5></a>
                                         
                                        <p class="card-text"><?php 

                          $nbChar = 300; 
                          $TextProjets = $Text;
       
                            if(strlen($TextProjets) >= $nbChar)
                             $TextProjets = substr($TextProjets, 0, $nbChar).' ...';
                             
                            echo $TextProjets; ?></p>

                                       <div class="">
                                           <small class="text-muted" ><span class="bg-primary text-white p-1">Projets</span> - <span><?php echo $Date;?></small>
                                        </div>
                                      </div>
                                       
                                    </div>
                                </div>

                                    <?php
                                         }
                                           $req -> closeCursor();
                                         ?>

                           </div>

                       </div>

                       <div class="col-md-12 pb-3">

                                <div class="col">
                                    <div class="h-100">
                                      <img src="../../assets/img/publication/blog-05.jpeg" class="card-img-top" alt="...">
                                      <div class="card-body">
                                        <a href="#"> <h5 class="card-title">Interviews des candidats</h5></a>
                                        <p class="card-text">Interviews des candidats aux stages professionnels dans le cadre du projet « Launch her » initié par #MissBurundi2022, Kelly NGARUKO,  avec l’appui du FNUAP, 3HI, F@l group et Kichelle Home.</p>

                                           <div class="">
                                           <small class="text-muted" ><span class="bg-primary text-white p-1">Blog</span> - <span>08 Septembre 2023</span></small>
                                        </div>
                                      </div>
                                
                                    </div>
                                </div>

                           </div>

                   
                </div>
            </div>
        </div>

                    
    </div>
    <!-- Contactez End -->




 
 <div class="container-fluid" style="background:url(../../assets/img/img-bg-services.jpg); background-size: cover; border-radius: 16px;">

   
  <?php include 'Footer.php'; ?>


  <?php include '../../assets/BottomInc.php'; ?>