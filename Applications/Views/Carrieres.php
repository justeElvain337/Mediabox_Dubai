<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Carrieres | MediaBox </title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

 <?php include '../../assets/TopInc.php'; ?>

    <style type="text/css">
       
 </style>



</head>

<body>

    <?php include 'Navbar.php'; ?>

     <!-- Carousel Start -->

    <div class="container-fluid p-0 ">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">


                   <div class="carousel-item active">
                    <img class="w-100 " src="../../assets/img/bg-mediab-10.jpg" alt="Image">
                    <div id="carousel-caption">
                        <div class="container-fluid">
                            <div class="row justify-content-end">
                               <div class="col-lg-7 pt-5 pb-5">
                                    <span class="text-white text-start display-2">MEDIABOX</span>
                                    <h1 class=" display-5  text-white mb-3 animated slideInDown text-uppercase">Carrières</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Nous favorisons les partenariats qui stimulent la croissance et le succès mutuel, en mettant l'accent sur la puissance du travail en commun.</p>

                                    <a class="btn btn-primary mt-3 px-3  animated slideInDown " id="button" href="Projects.php">
                                        Nos Projets
                                        <div class="d-inline-flex btn-sm-square text-white bg-primary rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                                    </a>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                
                
            </div>
        
        </div>
    </div>
    <!-- Carousel End -->

   


    <!-- About us Start -->
    <div class="container-fluid " style="background:url(../../assets/img/img-bg-services.jpg); background-size: contain;">

              <!-- Team Start -->
    <div class="container-fluid  pt-4" id="bg-Blur">
        <div class="container-fluid py-4">
            
            

            <div class="row">

          <div class="col-lg-12 pt-1 text-center" id="php-email-form">
           
            <div class="form row">
              <!-- <h3 class="text-white">Form</h3> -->

              <div class="col-md-6">
                 <img alt="Image Careers" src="../../assets/img/img-about-us.png" class="img-fluid mt-3">
               </div> 

             <div class="col-md-6">

                    <div class="text-center mx-auto mb-3 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                     <div class="d-inline-block  rounded-pill text-white py-1 px-3 mb-3">Carrières</div>
                        <!-- <h1 class="display-6 mb-5 text-secondary">+60 SALARIÉS</h1> -->
                        <p class="text-white mb-1">Alors remplissez le formulaire ci-dessous et un membre de notre équipe vous recontactera dans les plus brefs délais</p>
                     </div>
              <form action="../models/ApplyHere.php" method="post" role="form" enctype='multipart/form-data'>
         
                  <div class="row pt-1" >

                        <div class="form-group col-lg-6 mt-3">
                          <input type="text" name="Nom" class="form-control border-raduis-2" id="name" placeholder="Votre Nom" required>
                        </div>

                         <div class="form-group col-lg-6 mt-3">
                          <input type="text" name="Prenom" class="form-control border-raduis-2" id="name" placeholder="Votre Prenom" required>
                        </div>

                        <div class="form-group col-lg-4 mt-3 ">
                          <input type="Email" class="form-control form-control" name="Email" id="email" placeholder="Votre Email" required>
                        </div>

                         <div class="form-group col-lg-4 mt-3">
                            <input type="Number" name="Numero" class="form-control border-raduis-2" id="name" placeholder="Votre Numero" required>
                          </div>

                          
    

               
                 <div class="form-group col-md-4 mt-3">
                      <select class="form-select form-control border-raduis-2" id="selectbox" name="Genres" required>
                        <option selected disabled value="No define" style="font-size:3px;" >Genre</option>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                      </select>
                 </div>

            

                 <div class="form-group col-md-6 mt-3">
                  <input type="text" class="form-control" name="Pays" id="subject" placeholder="Country" required>
                 </div>

             

                <div class="form-group col-md-6 mt-3">
                  <input type="text" class="form-control" name="Villes" id="subject" placeholder="Ville" required>
                 </div>

                   <div class="form-group col-lg-12 mt-3 ">
                      <input type="text" class="form-control form-control" name="Adresse" id="email" placeholder="Votre Adresse" required>
                    </div>

                    <div class="form-group col-lg-12 mt-3 ">
                      <input type="file" class="form-control form-control" name="Doc" id="email" placeholder="Votre Document" required>
                    </div>

        

                 <div class="col-md-12 form-group mt-3">
                  <textarea class="form-control" name="Messages" rows="6" placeholder="Messages" required></textarea>
                </div>


            
                <div class="d-grid gap-2">
                  <input type="submit" title="Send Votre request" name="submit" class="mt-3 p-3 btn btn-primary " id="button" value="Soumettre Votre Requête" >
              </div>

                    
                
                  </div>
                
              </form>
            </div>
 
               
          </div>
                 
 </div>

</div>



        </div>
    </div>
    
    <!-- Team End -->

     



  <?php include 'ContactInc.php'; ?>


   
  <?php include 'Footer.php'; ?>


  <?php include '../../assets/BottomInc.php'; ?>