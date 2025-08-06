<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Publications | MediaBox </title>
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
    <div class="container-fluid donate  pt-5 mt-5" data-parallax="scroll" data-image-src="img/carousel-2.jpg" style="border-radius: 16px; background:url(../../assets/img/img-bg-services2.jpg); background-size: contain;" >
        <div class="container-fluid py-2">
            <div class="row g-5 ">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                
                 <div class="col">
                    <div class="h-100">
                      <img src="../../assets/img/publication/blog-03.jpeg" class="card-img-top h-25" alt="...">
            
                    </div>
                  </div>
                    
                </div>
                <div class="col-lg-6 fadeIn" data-wow-delay="0.5s">

                              <div class="card-body">
                        <h5 class="card-title">Réunion relative à la digitalisation fiscale</h5>
                        <p class="card-text">Réunion à Kiririgarden relative à la digitalisation fiscale procédures de l'obtention du permis de bâtir ainsi que la visualisation spatiale des parcelles. MielsBurundi
 est  résolument décidé à numériser ses archives et faciliter ainsi la tâche aux usagers du services public <br>Excepteur sint occaecat cupidatat non
                        proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                        tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                        quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
                        consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
                        cillum dolore eu fugiat nulla pariatur. </p>

                      </div>
                      <div class="ps-3">
                           <div class="">
                                   <small class="text-muted" ><span class="bg-primary text-white p-1">Blog</span> - <span>04 Septembre 2023</span></small>
                            </div>
                      </div>
            
                </div>
            </div>
        </div>
                     <div class="row">

                        <div class="col-md-12 pb-3 ">

                                <div class="col">
                                    <div class="h-100">
                                      <div class="container w-100">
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

                     <h2 class="p-4">Blogs Recents</h2>


                    <div class="row row-cols-1 row-cols-md-3 g-4">

                    <div class="col-md-8">
                        <div class="row">


                             <?php 

                                          // Database
                                            include'../../assets/connexion.php';
                                            // include '../controler/CalculTime.php';
                       
                                           $req = $bdd -> query ("SELECT *, DATE_FORMAT(date_Blog, '%W %M %e, %Y') AS date_Blog FROM Blogs ORDER BY id_Blog DESC LIMIT 10"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $format = $donne['name'];
                                               $Adresse = '../Controler/assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $date_sql = $donne['date_Blog'];
                                               $categorie = $donne['categories_Blog'];
                                               $IdBlog = $donne['id_Blog'];
                                               // $date_sql = date('l F d, Y ');

                                            ?>


                     <div class="col-md-6 pt-3">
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


                     <div class="col-md-4">
                       <div class="row overflow-scroll h-50">

                         <?php 

                                       // Database
                                            include'../../assets/connexion.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM publication ORDER BY id_publication DESC LIMIT 0,3"); 



                                           while ($donne = $req->fetch()) {

                                               $lien = $donne['lien_publication']; 
                                               $date = $donne['date_publication'];
                                               $categorie = $donne['categories_publication']
                                              

                                            ?>

                            <div class="col-md-12 pt-3">
                             <div class="col-md-12">
                             
                                   <article class="article article-style-c ">
                                     <?php echo $lien; ?>
                                   </article>
                             
                           </div>
                       </div>
                            

               <?php
             }
               $req -> closeCursor();
             ?>
                       </div>
                        
                     </div>


                </div>

    </div>
    
    <!-- Contactez End -->




 
 <div class="container-fluid" style="background:url(../../assets/img/img-bg-services.jpg); background-size: cover; border-radius: 16px;">

   
  <?php include 'Footer.php'; ?>


  <?php include '../../assets/BottomInc.php'; ?>