   <?php 
                

                                       // Database
                                            include'../../assets/connexion.php';
                                           


                                              if(isset($_GET['id_Blog']) AND !empty($_GET['id_Blog'])) {
                                                $get_id = htmlspecialchars($_GET['id_Blog']); 
                                                $req = $bdd ->prepare ("SELECT * , DATE_FORMAT(date_Blog, '%W %M %e, %Y') AS date_Blog FROM Blogs WHERE id_Blog = ?"); 
                                               $req->execute(array($get_id));

                                                  if($req->rowCount() == 1) {
                                                  $donne = $req->fetch();

                                               $imageName = $donne['name'];
                                               $Adresse = '../Controler/assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $categorie = $donne['categories_Blog'];
                                               $date_sql = $donne['date_Blog'];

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
    <title>Blogs | MediaBox </title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

 <?php include '../../assets/TopInc.php'; ?>

    <style type="text/css">
       
 </style>



</head>

<body class="bg-white">

    <?php include 'Navbar.php'; ?>



<!-- Contact Start -->
    <div class="container-fluid donate pt-5 mt-5" data-parallax="scroll" data-image-src="img/carousel-2.jpg" style="border-radius: 16px; background:url(../../assets/img/img-bg-services2.jpg); background-size: contain;">
        <div class="container-fluid py-2">
            <div class="row g-5 ">

                
                <div class="col-lg-8 wow fadeIn" data-wow-delay="0.1s"> 
                 <div class="col">
                    <div class="h-100">
                      <img src="<?php echo $Adresse; ?>" alt="<?= $Title;?>" class="card-img-top" >
                      <div class="card-body">
                        <h5 class="card-title"><? echo $Title; ?></h5>
                        <p class="card-text"><?php echo $Text; ?></p>

                          <div class="">
                                            <small class="text-muted" ><span class="bg-primary text-white p-1"><?php echo $categorie;?></span> - <span><?php echo $date_sql;?> </span></small>
                                        </div>

                      </div>
                                      
                    </div>
                  </div>
                    
                </div>
                <div class="col-lg-4 fadeIn" data-wow-delay="0.5s">
            
                       <div class="row">
                          <div class="col-lg-4 fadeIn" data-wow-delay="0.5s">
            
                             <div class="row">

                        <?php 

                       
                                           $req = $bdd -> query ("SELECT *, DATE_FORMAT(date_Blog, '%W %M %e, %Y') AS date_Blog FROM Blogs ORDER BY id_Blog ASC LIMIT 4,6"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = '../Controler/assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $date_sql = $donne['date_Blog'];
                                               $categorie = $donne['categories_Blog'];
                                               $IdBlog = $donne['id_Blog'];
                                               // $date_sql = date('l F d, Y ');

                                            ?>

                 <div class="col-md-12 pt-3">
                        <div class="h-100">
                          <img src="<?php echo $Adresse; ?>" alt="<?= $Title;?>" class="card-img-top">
                          <div class="card-body">
                          
                            <a href="Blog.php?id_Blog=<?= $donne['id_Blog']?>" target="_blank"> <h5 class="card-title"><?= $Title;?></h5></a>

                            <p class="text-black"><?php 

                          $nbChar = 170; 
                          $TextBlog = $Text;
       
                            if(strlen($TextBlog) >= $nbChar)
                             $TextBlog = substr($TextBlog, 0, $nbChar).' ...';
                             
                            echo $TextBlog; ?></p>

                             <div class="">
                                   <small class="text-muted" ><span class="bg-primary text-white p-1"><?php echo $categorie;?></span> - <span><?php echo $date_sql;?> </span></small>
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
        </div>


                  <div class="row">

                        <div class="col-md-12 pb-3 ">

                                <div class="col">
                                    <div class="h-100">
                                      <div class="container w-100" style="border-radius:16px;">
                                          <div class="p-3">
                                            <strong>Categories</strong>
                                          </div>
                                          <ul class="row p-3 bg-primary" style="border-radius:16px;">
                                            <li class="col text-black"><a class="nav-link text-white" href="#">Press Release</a></li>
                                            <li class="col text-black"><a class="nav-link text-white" href="#">Newsletter</a></li>
                                            <li class="col text-black"><a class="nav-link text-white" href="Blogs.php">Blog</a></li>
                                            <li class="col text-black text-decoration-none list-style-none"><a class="nav-link text-white" href="#">Gallerie</a></li>
                                            <li class="col text-black"><a class="nav-link text-white" href="#">Video</a></li>
                                    
                                          </ul>
                                        </div>

                                    </div>                                  
                                </div>

                                    

                           </div>

                           <hr>

                       </div>
                     <hr> 

                    <h2 class="p-4">Blogs Recents</h2>

                    <div class="row row-cols-1 row-cols-md-3 g-4">

                          <?php 

                                          // Database
                                            include'../../assets/connexion.php';
                                            include '../Controler/CalculTime.php';
                       
                                           $req = $bdd -> query ("SELECT *, DATE_FORMAT(date_Blog, '%W %M %e, %Y') AS date_Blog FROM Blogs ORDER BY id_Blog DESC LIMIT 10"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = '../controler/assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $date_sql = $donne['date_Blog'];
                                               $categorie = $donne['categories_Blog'];
                                               $IdBlog = $donne['id_Blog'];
                                               // $date_sql = date('l F d, Y ');

                                            ?>

                  <div class="col-md-4 pt-3">
                        <div class="h-100">
                          <img src="<?php echo $Adresse; ?>" alt="<?= $Title;?>" class="card-img-top">
                          <div class="card-body">
                          
                            <a href="Blog.php?id_Blog=<?= $donne['id_Blog']?>" target="_blank"> <h5 class="card-title"><?= $Title;?></h5></a>

                            <p class="text-black"><?php 

                          $nbChar = 170; 
                          $TextBlog = $Text;
       
                            if(strlen($TextBlog) >= $nbChar)
                             $TextBlog = substr($TextBlog, 0, $nbChar).' ...';
                             
                            echo $TextBlog; ?></p>

                             <div class="">
                                   <small class="text-muted" ><span class="bg-primary text-white p-1"><?php echo $categorie;?></span> - <span><?php echo $date_sql;?> </span></small>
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
    <!-- Contactez End -->




 
 <div class="container-fluid" style="background:url(../../assets/img/img-bg-services.jpg); background-size: cover; border-radius: 16px;">

   
  <?php include 'Footer.php'; ?>


  <?php include '../../assets/BottomInc.php'; ?>