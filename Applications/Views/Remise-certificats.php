<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>MEDIABOX OFFRE DES CERTIFICATS AUX STAGIAIRES EN FIN DE PARCOURS | MediaBox </title>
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
    <div class="container-fluid donate " data-parallax="scroll" data-image-src="img/carousel-2.jpg" style="border-radius: 16px; background:url(../../assets/img/img-bg-services2.jpg); background-size: contain;" >
        <div class="container-fluid py-5">
            <div class="row g-5 ">
                
                <div class="col-lg-8 fadeIn" data-wow-delay="0.5s">

                    <div class="h-100">
                       <img src="../../assets/img/publication/blog-01.jpeg" alt="PROPOSITION DE CONVENTION CADRE DE COLLABORATION ENTRE L’Université du Burundi(UB) et MEDIABOX." class="card-img-top">
              

                    <div class="card-body">
                        <h5 class="card-title">MEDIABOX OFFRE DES CERTIFICATS AUX STAGIAIRES EN FIN DE PARCOURS</h5>
                    

                         <h5 class="card-title">LA PREMIERE CUVEE PRIMEE !</h5>
                        <p class="card-text">Toute bonne chose a une fin. ’’ La semaine dernière, Mediabox a présidé une cérémonie de remise des certificats de fin de cycle de formation, dans le cadre des vacances solidaires initiées par l’entreprise depuis trois ans (2021), en présence du Directeur des Opérations de Mediabox, Monsieur Ismail Ngom. </p>

                        <p class="card-text">Etaient conviés à ce prestigieux évènement trois stagiaires issus de différents horizons, Jordy de la catégorie de stagiaire venant de la diaspora tout précisément de l’INSA de Strasbourg France les deux autres, Barry quant à lui est en fin de cycle des humanitaires à Bujumbura et Dave le cadet des stagiaires de la session 2022-2023 est élève l’école française Nelson Mandela de Bujumbura.</p>

                        <p class="card-text">Mediabox dans sa vision de développement d’un pôle de formation nationale et internationale a accueilli seize étudiants locaux et de la diaspora notamment de la France et de l’Inde cet été, dans ses différents laboratoires, avec une huitaine de formateurs Burundais certains issus de la diaspora (France, Belgique) etc. </p>

                        <p class="card-text">La campagne vacances solidaires a démarré cette année en juin, c’est un projet innovant plein de succès et grandement apprécié par les autorités locales institutions internationales, les institutions académiques et les entreprises publiques et privées. Cette dynamique a valu à Mediabox la confiance du gouvernement avec un accord de formation des agents des services stratégiques de la défense (FDNB) nationale et de la Sécurité publique (PNB).</p>



                <h5 class="card-title">SOUTENIR LES ACADEMIES DU DIGITAL AU BURUNDI, UN ENGAGEMENT DE MEDIABOX</h5>
           
                 <p class="card-text">Ils sont cinq stagiaires quatre des Forces de Défense Nationale du Burundi étudiants de l’ISCAM de Bujumbura et une stagiaire membre de la Police Nationale du Burundi, étudiante à l’Université du Burundi, tous sont dans la filière du génie informatique.</p>



                <p>La stratégie de recherche et de développement de Mediabox est axée sur la formation, car l’entreprise pense que son essor et celui du Burundi ne pourra passer que grâce à une bonne formation à partir de la base. Pour réaliser ce projet de formation, Mediabox a décidé à partir de l’année académique 2023-2024 de subventionner les universités locales dans les filières digitales en soutenant financièrement les études de leurs apprenants.</p>

                <p>Dans sa philosophie sociale Mediabox accorde une importance particulière à la formation des jeunes étudiants et le renforcement des capacités des professionnels déjà sur le marché du travail. Reste à créer des politiques visant à pérenniser ces énormes chantiers entreprissent. <br><span class="text-muted ">Par : Arsène De Bangweni.</span></p>


                      </div>
                 </div>
            
                </div>

                <div class="col-md-4">
                    
                             <div class="row">

                            <?php 

                            // Database
                                            include'../../assets/connexion.php';

                       
                                           $req = $bdd -> query ("SELECT *, DATE_FORMAT(date_Blog, '%W %M %e, %Y') AS date_Blog FROM Blogs ORDER BY id_Blog DESC LIMIT 0,10"); 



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

        
                  
     </div>
  </div>
    <!-- Contactez End -->




 
 <div class="container-fluid" style="background:url(../../assets/img/img-bg-services.jpg); background-size: cover; border-radius: 16px;">

   
  <?php include 'Footer.php'; ?>


  <?php include '../../assets/BottomInc.php'; ?>