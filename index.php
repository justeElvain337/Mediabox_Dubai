<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="assets/img/favicon.png" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">


    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->

 <style type="text/css">

         /********** Template CSS **********/
:root {
    --primary: #63baff;
    --secondary: #FFF0E6;
    --light: #F8F8F9;
    --dark: #20c0e5;
}


html {
  overflow-x: hidden; }

body {
  font-family: "Montserrat", sans-serif;
  line-height: 1.8;
  font-size: 15px;
  color: #7a7a7a;
  background: #000;
  overflow-x: hidden; }
  
  body:before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    z-index: 99;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.2);
    opacity: 0;
    visibility: hidden;
    -webkit-transition: .3s all ease;
    -o-transition: .3s all ease;
    transition: .3s all ease; }

  body.offcanvas-menu:before {
    opacity: 1;
    visibility: visible; }

.back-to-top {
    position: fixed;
    display: none;
    right: 30px;
    bottom: 30px;
    z-index: 99;
}


/*** Spinner ***/
#spinner {
    opacity: 0;
    visibility: hidden;
    transition: opacity .5s ease-out, visibility 0s linear .5s;
    z-index: 99999;
}

#spinner.show {
    transition: opacity .5s ease-out, visibility 0s linear 0s;
    visibility: visible;
    opacity: 1;
}


/*** Button ***/
.btn {
    font-weight: 500;
    transition: .5s;
}

.btn.btn-primary,
.btn.btn-outline-primary:hover {
    color: #fff;
    border: var(--dark);
}

.btn.btn-primary:hover {
    color: none;
    background: var(--dark);
}

.btn-square {
    width: 38px;
    height: 38px;
}

.btn-sm-square {
    width: 32px;
    height: 32px;
}

.btn-lg-square {
    width: 48px;
    height: 48px;
}

.btn-square,
.btn-sm-square,
.btn-lg-square {
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: normal;
}


/*** Navbar ***/
.fixed-top {
    transition: .5s;
}

.top-bar {
    height: 45px;
    border-bottom: 1px solid rgba(255, 255, 255, .09);
}

.navbar .dropdown-toggle::after {
    border: none;
    content: "\f107";
    font-family: "Montserrat", sans-serif;
    font-weight: 900;
    vertical-align: middle;
    margin-left: 8px;
    background: #fff;
}

.navbar .navbar-nav .nav-link {
    margin-right: 30px;
    padding: 25px 0;
    color: #000;
    font-weight: 600;
    outline: none;
}

.navbar .navbar-nav .nav-link:hover,
.navbar .navbar-nav .nav-link.active {
    color:;
}

@media (max-width: 991.98px) {
    .navbar .navbar-nav {
        margin-top: 10px;
        border-top: 1px solid rgba(0, 0, 0, .07);
        background: #fff;
    }

    .navbar .navbar-nav .nav-link {
        padding: 10px 0;
    }

    .navbar .navbar-nav .nav-link:hover {
        color: #63baff;
    }
}

@media (min-width: 992px) {
    .navbar .nav-item .dropdown-menu {
        display: block;
        visibility: hidden;
        top: 100%;
        transform: rotateX(-75deg);
        transform-origin: 0% 0%;
        transition: .5s;
        opacity: 0;
    }

    .navbar .nav-item:hover .dropdown-menu {
        transform: rotateX(0deg);
        visibility: visible;
        transition: .5s;
        opacity: 1;
    }
}


/*** Header ***/
.carousel-caption {
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: rgba(0, 0, 0, 0.2);
    z-index: 1;
}

.carousel-control-prev,
.carousel-control-next {
    width: 10%;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 4rem;
    height: 4rem;
    padding: 7px;
    color: rgba(32, 192, 229, 1);
    border-radius: 16px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.7);

    
   
}

@media (max-width: 768px) {
    #header-carousel .carousel-item {
        position: relative;
        min-height: 450px;
    }
    
    #header-carousel .carousel-item img {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
}

.page-header {
    padding-top: 12rem;
    padding-bottom: 6rem;
    background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url(assets/img/carousel.jpg) center center no-repeat;
    background-size: cover;
}

.page-header .breadcrumb-item+.breadcrumb-item::before {
    color: #999999;
}


/*** Causes ***/
.causes-item .progress {
    height: 5px;
    border-radius: 0;
    overflow: visible;
}

.causes-item .progress .progress-bar {
    position: relative;
    overflow: visible;
    width: 0px;
    border-radius: 0;
    transition: 5s;
}

.causes-item .progress .progress-bar span {
    position: absolute;
    top: -7px;
    right: 0;
    width: 40px;
    height: 19px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    background: var(--primary);
    color: #FFFFFF;
}

.causes-item .causes-overlay {
    position: absolute;
    width: 100%;
    height: 0;
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0, 0, 0, .5);
    overflow: hidden;
    opacity: 0;
    transition: .5s;
}

.causes-item:hover .causes-overlay {
    height: 100%;
    opacity: 1;
}


/*** Service ***/
.service-item {
    box-shadow: 0 0 45px rgba(0, 0, 0, .06);
}


/*** Donate ***/
.donate {
    background: rgba(0, 29, 35, .8);
}

.btn-group .btn-light:hover,
.btn-group input[type="radio"]:checked+label {
    color: var(--primary);
    border-color: var(--primary);
}


/*** Team ***/
.team-item img {
    position: relative;
    top: 0;
    transition: .5s;
}

.team-item:hover img {
    top: -30px;
}

.team-item .team-text {
    position: relative;
    height: 100px;
    transition: .5s;
}

.team-item:hover .team-text {
    margin-top: -60px;
    height: 160px;
}

.team-item .team-text .team-social {
    opacity: 0;
    transition: .5s;
}

.team-item:hover .team-text .team-social {
    opacity: 1;
}

.team-item .team-social .btn {
    display: inline-flex;
    color: var(--primary);
    background: #FFFFFF;
    border-radius: 40px;
}

.team-item .team-social .btn:hover {
    color: #FFFFFF;
    background: var(--primary);
}


/*** Testimonial ***/
.testimonial-carousel::before {
    position: absolute;
    content: "";
    top: 0;
    left: 0;
    height: 50%;
    width: 0;
/*    background: linear-gradient(to right, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0) 100%);*/
    z-index: 1;
}

.testimonial-carousel::after {
    position: absolute;
    content: "";
    top: 0;
    right: 0;
    height: 50%;
    width: 0;
/*    background: linear-gradient(to left, rgba(255, 255, 255, 1) 0%, rgba(255, 255, 255, 0) 100%);*/
    z-index: 1;
}

@media (min-width: 768px) {
    .testimonial-carousel::before,
    .testimonial-carousel::after {
        width: 200px;
    }
}

@media (min-width: 992px) {
    .testimonial-carousel::before,
    .testimonial-carousel::after {
        width: 100px;
    }
}

.testimonial-carousel .owl-item .testimonial-text {
    background: var(--light);
    transform: scale(.8);
    transition: .5s;
}

.testimonial-carousel .owl-item.center .testimonial-text {
    background: var(--primary);
    transform: scale(1);
}

.testimonial-carousel .owl-item .testimonial-text *,
.testimonial-carousel .owl-item .testimonial-item img {
    transition: .5s;
}

.testimonial-carousel .owl-item.center .testimonial-text * {
    color: var(--light) !important;
}

.testimonial-carousel .owl-item.center .testimonial-item img {
    background: var(--primary) !important;
} 

.testimonial-carousel .owl-nav {
    position: absolute;
    width: 350px;
    top: 15px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    justify-content: space-between;
    opacity: 0;
    transition: .5s;
    z-index: 1;
}

.testimonial-carousel:hover .owl-nav {
    width: 300px;
    opacity: 1;
}

.testimonial-carousel .owl-nav .owl-prev,
.testimonial-carousel .owl-nav .owl-next {
    position: relative;
    color: var(--primary);
    font-size: 45px;
    transition: .5s;
}

.testimonial-carousel .owl-nav .owl-prev:hover,
.testimonial-carousel .owl-nav .owl-next:hover {
    color: var(--dark);
}


/*** Footer ***/

.footer .btn.btn-link {
    display: block;
    margin-bottom: 5px;
    padding: 0;
    text-align: left;
    color: rgba(255,255,255,1);
    font-weight: normal;
    text-transform: capitalize;
    transition: .3s;
}



.footer .btn.btn-link:hover {
    color: var(--primary);
    letter-spacing: 1px;
    box-shadow: none;
}

.footer .btn.btn-square {
    color: rgba(255,255,255,0.5);
    border: 1px solid rgba(255,255,255,0.5);
}

.footer .btn.btn-square:hover {
   background: rgba(32, 192, 229, 0.12);
border-radius: 16px;
box-shadow: -2px -3px 88px 13px rgba(17,27,250,0.67);
-webkit-box-shadow: -2px -3px 88px 13px rgba(17,27,250,0.67);
-moz-box-shadow: -2px -3px 88px 13px rgba(17,27,250,0.67);
backdrop-filter: blur(4.8px);
-webkit-backdrop-filter: blur(4.8px);
border: 1px solid rgba(243, 132, 52, 0.74);
}

.footer .copyright {
    padding: 25px 0;
    font-size: 15px;
    border-top: 1px solid rgba(256, 256, 256, .1);
}

.footer .copyright a {
    color: var(--secondary);
}

.footer .copyright a:hover {
    color: var(--primary);
}

#bg-Blur
{
    
background: rgba(13, 17, 86, 0.42);
border-radius: 16px;
box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
backdrop-filter: blur(4.8px);
-webkit-backdrop-filter: blur(4.8px);
border: 1px solid rgba(0, 0, 0, 0.02);
   
}

.bg-Blur
{
    
background: rgba(13, 17, 86, 0.42);
border-radius: 16px;
box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
backdrop-filter: blur(4.8px);
-webkit-backdrop-filter: blur(4.8px);
border: 1px solid rgba(0, 0, 0, 0.02);
   
}

#bg-service
{
    
background: rgba(13, 17, 86, 0.42);
border-radius: 16px;
box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
backdrop-filter: blur(4.8px);
-webkit-backdrop-filter: blur(4.8px);
border: 1px solid rgba(32, 192, 229, 0.44);
   
}

#bg-service:hover
{
    
background: rgba(32, 192, 229, 0.12);
border-radius: 16px;
box-shadow: -2px -3px 218px 13px rgba(17,27,250,0.67);
-webkit-box-shadow: -2px -3px 218px 13px rgba(17,27,250,0.67);
-moz-box-shadow: -2px -3px 218px 13px rgba(17,27,250,0.67);
backdrop-filter: blur(4.8px);
-webkit-backdrop-filter: blur(4.8px);
border: 1px solid  rgba(209, 213, 219, 0.3);
   
}


#bg-Blur-orange{
background: rgba(245, 132, 36, 0.10);
border-radius: 16px;
box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
backdrop-filter: blur(5.3px);
-webkit-backdrop-filter: blur(3.3px);
border: 1px solid rgba(245, 132, 36, 0.42);
}

.rounded-pill
{
    font-size: 26px;

}
#Clients img
{ 
   padding-bottom: 10px;
}

.button
{
 
   color: #63baff;
  font-weight: bold;
  background: #fff;
  border: 1px solid #63baff;

}
.button:hover
{

  /* From https://css.glass */
background: #63baff;
border-radius: 6px;
box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
backdrop-filter: blur(7.2px);
-webkit-backdrop-filter: blur(7.2px);
color: #fff;
}

#button
{
 
   color: #63baff;
  font-weight: bold;
  background: none;
  border: 1px solid #63baff;

}
#button:hover
{

  /* From https://css.glass */
background: #63baff;
border-radius: 6px;
box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
backdrop-filter: blur(7.2px);
-webkit-backdrop-filter: blur(7.2px);
color: #fff;
}
ul {
  list-style: none; /* Remove list bullets */
  padding: 0;
  margin: 0;
}



 </style>

</head>

<body>
    <!-- Spinner Start -->
   <!--  <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div> -->
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <!-- <div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="top-bar text-white-50 row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <small><i class="fa fa-map-marker-alt me-2"></i> <p>Sharjah Media City, Sharjah, UAE
                <small class="ms-4"><a href="mailto:info@mediabox.ae" class="text-muted"><i class="fa fa-envelope me-2"></i>info@mediabox.ae</a> </small>
            </div>
            <div class="col-lg-6 px-5 text-end">
                <small>Suivez-Nous:</small>
                <a class="text-white-50 ms-3" href=""><i class="fab fa-facebook-f"></i></a>
                <a class="text-white-50 ms-3" href=""><i class="fab fa-twitter"></i></a>
                <a class="text-white-50 ms-3" href=""><i class="fab fa-linkedin-in"></i></a>
                <a class="text-white-50 ms-3" href=""><i class="fab fa-instagram"></i></a>
            </div>
        </div> -->

        <nav class="navbar navbar-expand-lg navbar-dark py-lg-0 px-lg-5 bg-white wow navbar-fixed fadeIn" data-wow-delay="0.1s">
            <a href="index.php" class="navbar-brand ms-4 ms-lg-0 ">
                <!-- <h1 class="fw-bold text-primary m-0">Media<span class="text-white">Box</span></h1> -->
                <img src="assets/img/Mediabox_Logo_Orange_Black.png" width="160px" class="img-fluid">
            </a>
            <button type="button" class="navbar-toggler text-dark me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon text-dark"><i class="bi bi-list"></i></span>
            </button>
            <div class="collapse navbar-collapse fw-bold" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0 fw-bold">
                    <a href="index.php" class="nav-item nav-link">Accueil</a>
                   
                      <div class="nav-item dropdown">
                        <a href="Applications/Views/About-us.php" class="nav-link" data-bs-toggle="dropdown">A propos</a>
                        <div class="dropdown-menu m-0 ">
                            <a href="Applications/Views/About-us.php" class="dropdown-item">A propos de nous</a>
                            <a href="Applications/Views/Responsabilite-sociale.php" class="dropdown-item">Responsabilité social d'entreprise</a>
                        </div>
                      </div>

                    <a href="Applications/Views/Equipe.php" class="nav-item nav-link">Notre Équipe</a>
                

                    <div class="nav-item dropdown">
                        <a href="Applications/Views/Services.php" class="nav-link" data-bs-toggle="dropdown">Services</a>
                        <div class="dropdown-menu m-0 ">
                            <a href="Applications/Views/Services.php" class="dropdown-item">Nos Services</a>
                            <a href="Applications/Views/Iot.php" class="dropdown-item">IOT</a>
                        </div>
                    </div>

                    <a href="Applications/Views/Portofolio.php" class="nav-item nav-link">Portofolio</a>
                    <a href="Applications/Views/Publications.php" class="nav-item nav-link">Publications</a>
                    <!-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Projects</a>
                        <div class="dropdown-menu m-0">
                            <a href="service.html" class="dropdown-item">Service</a>
                            <a href="donate.html" class="dropdown-item">Donate</a>
                            <a href="team.html" class="dropdown-item">Our Team</a>
                            <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            <a href="404.html" class="dropdown-item">404 Page</a>
                        </div>
                    </div> -->
                    <a href="Applications/Views/Contact.php" class="nav-item nav-link">Contacts</a>
                </div>
                 <div class="d-none d-lg-flex ms-2">
                    <a class="btn btn-primary  py-2 px-3 active" id="button" href="Applications/Views/Carrieres.php">
                      Carrières
                        <div class="d-inline-flex btn-sm-square text-white bg-primary rounded-circle ms-2">
                            <i class="fa fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->

    <!-- Carousel Start -->
    <div class="container-fluid p-0 ">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">


                   <div class="carousel-item active">
                    <img class="w-100" src="assets/img/bg-mediab.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                               <div class="col-lg-7 pt-5">
                                    <span class="text-white text-start display-3">MEDIABOX</span>
                                    <h1 class="word display-5  text-white mb-3 animated slideInDown"></h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Libérez votre potentiel numérique avec <b>MEDIABOX</b>, là où l'innovation rencontre la réalité.</p>

                                    <a class="btn btn-primary mt-3 px-3 animated slideInDown " id="button" href="Applications/Views/Projects.php">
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


                <div class="carousel-item">
                    <img class="w-100" src="assets/img/bg-mediab-2.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                               <div class="col-lg-7 pt-5">
                                    <span class="text-white text-start display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5  text-white mb-3 animated slideInDown">Augmentez l'efficacité, réduisez les coûts:</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Standardisez vos opérations grâce aux solutions de <b>MEDIABOX.</b></p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item ">
                    <img class="w-100" src="assets/img/bg-mediab-03.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">

                            <div class="row justify-content-end">
                                <div class="col-lg-7 ">
                                    <span class="text-white display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5 text-white mb-3 animated slideInDown">Fortifiez votre armure numérique: </h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Faites équipe avec <b>MEDIABOX</b> pour des solutions avancées.</p>
                                    
                                </div>
                               
                            </div>
                        </div>
                    </div>
                </div>


                <div class="carousel-item">
                    <img class="w-100" src="assets/img/bg-mediab-10.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-7 pt-5">
                                    <span class="text-white display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5 text-white mb-3 animated slideInDown">Entretenez votre parcours de création d'entreprise:</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown"> Les solutions personnalisées de <b>MEDIABOX</b> pour un succès évolutif.</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="carousel-item">
                    <img class="w-100" src="assets/img/bg-mediab-07.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-7 pt-5">
                                    <span class="text-white display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5 text-white mb-3 animated slideInDown">Les passionnés de technologie unissont nous:</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown"> Plongez dans le futur avec les informations de <b>MEDIABOX</b>.</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                   <div class="carousel-item">
                    <img class="w-100" src="assets/img/bg-mediab-08.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-7 pt-5">
                                    <span class="text-white display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5 text-white mb-3 animated slideInDown">Transformez la gouvernance:</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Les solutions numériques de <b>MEDIABOX</b> Permettent d'offrir des services efficaces.</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="carousel-item">
                    <img class="w-100" src="assets/img/bg-mediab-04.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-7 pt-5">
                                    <span class="text-white display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5 text-white mb-3 animated slideInDown">Amplifier l'impact:</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Les solutions technologiques de <b>MEDIABOX</b> amplifient les initiatives de développement.</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="carousel-item">
                    <img class="w-100" src="assets/img/bg-mediab-09.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-end">
                                <div class="col-lg-7 pt-5">
                                    <span class="text-white display-3">Avec MEDIABOX</span>
                                    <h1 class=" display-5 text-white mb-3 animated slideInDown">Libérez votre potentiel:</h1>
                                    <p class="fs-5 text-white mb-2 animated slideInDown">Les outils de <b>MEDIABOX</b> permettent aux entreprises africaines de prospérer à l'ère numérique.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
            </div>
            <button class="carousel-control-prev " type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next " type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->






    <!-- About us Start -->
    <div class="container-fluid " style="background:url(assets/img/img-bg-services.jpg); background-size: contain;">

           <!-- About Start -->
     <div class="container-fluid " id="bg-Blur">
        <div class="container-fluid pb-3 my-5">
            <div class="row g-5">
                <div class="col-lg-6 wow  fadeInUp" data-wow-delay="0.1s">
                    <div class="position-relative pt-5 overflow-hidden h-100" style="min-height: 100%;">
                        <img class="img-fluid" src="assets/img/img-about-us-01.png" alt="" style="object-fit: cover; border-radius: 16px;">
                    </div>
                </div>
                <div class=" col-lg-6 wow pt-4  fadeInUp" data-wow-delay="0.5s" id="">
                    <div class="h-100 pt-5">
                        <div class="d-inline-block rounded-pill  text-white py-1 mb-3">QUI SOMMES-NOUS?</div>
                        <!-- <h1 class="display-6 mb-2 text-white"><span class="text-primary">Mediabox </span>est une société </h1> -->
                        <div class="text-text rounded mb-2">
                            <p class="text-white mb-2">Mediabox est une société de services en ingénierie informatique  au Dubaï . <br>
                            une société de services en ingénierie Informatique et Télécom spécialisée entre autres dans les systèmes d’information critiques, les systèmes automatisés et d’aide à la prise de décision, les systèmes d’information géographiques, les outils de reporting spécifiques et de business intelligence, les applications mobiles (Android et IOS), le développement mobile 2G (flux USSD) et les systèmes de paiement mobile, les systèmes de suivi-évaluation, etc.<br><br>

                        Elle conçoit et développe des logiciels dans des domaines variés tel que la banque, les assurances, les télécoms, la santé, l'éducation, l'agriculture, la sécurité, l'hôtellerie.</p>
                          
                        </div>
        

                        <a class="btn btn-primary mt-3 pt-2 py-2 px-3 me-3 " id="button" href="Applications/Views/About-us.php"> 
                            Voir Plus
                             <div class="d-inline-flex btn-sm-square text-white bg-primary rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                        </a>
                        <a class="btn btn-primary text-white bg-primary mt-3 py-2 px-3 button" href="Applications/Views/Contact.php">
                            Contactez-Nous
                            <div class="d-inline-flex btn-sm-square text-white bg-primary rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->



        <div class="container-fluid my-5 py-5 " >
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 750px;">
                <div class="d-inline-block rounded-pill text-white py-1 px-3 mb-3">SERVICES</div>
                <h1 class="display-4 mb-4 text-white ">Leader dans les Données et Systèmes d'Information</h1>
                 <p class="text-white mb-3">MEDIABOX AE est l'unique "concepteur" de solutions innovantes qui visent à améliorer en profondeur l'efficacité des entreprises et des organisations sur le marché burundais.</p>
            </div>



            <div class="row g-4 justify-content-center" >
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s" >
                    <div class="service-item text-center h-100 p-4 p-xl-5" id="bg-service">
                        <img class="img-fluid w-50 mb-3 text-secondary" src="assets/img/icon/icon-01.png" alt="">
                        <h4 class="mb-3 text-white">Système d'Information Géographique (SIG)</h4>
                        <p class="mb-4 text-white"><?php
                        $max = 71;
                        $chaine = 'Ils servent à recueillir, stocker et analyser des données spatiales et permettent de les représenter sur des cartes personnalisées.';
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                       
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center h-100 p-4 p-xl-5" id="bg-service">
                        <img class="img-fluid mb-4 w-50" src="assets/img/icon/icon2.png" alt="">
                        <h4 class="mb-3 text-white">Transformation Digitale</h4>
                        <p class="mb-4 text-white"><?php
                        $max = 71;
                        $chaine = "L'intégration des technologies digitales à l'ensemble des stratégies et activités des entreprises.";
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                      

                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center h-100 p-4 p-xl-5 " id="bg-service">
                        <img class="img-fluid mb-4 w-50" src="assets/img/icon/icon3.png" alt="">
                        <h4 class="mb-3 text-white">Solutions Mobile Money</h4>
                        <p class="mb-4 text-white"><?php
                        $max = 71;
                        $chaine = "Il s'agit de plateformes de paiement numérique sur téléphone mobile.";
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                        <!-- <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a> -->
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center h-100 p-4 p-xl-5 " id="bg-service">
                        <img class="img-fluid mb-4 w-50" src="assets/img/icon/icon4.png" alt="">
                        <h4 class="mb-3 text-white">Conseils aux Entreprises</h4>
                        <p class="mb-4 text-white"><?php
                        $max = 71;
                        $chaine = "Il s'agit de conseils aux entreprises sur la transformation numérique en digitalisant l'expérience client et en diagnostiquant la maturité numérique des entreprises.";
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                        <!-- <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center h-100 p-4 p-xl-5 " id="bg-service">
                        <img class="img-fluid mb-4 w-50" src="assets/img/icon/icon5.png" alt="">
                        <h4 class="mb-3 text-white">Outils d'Intelligence des Affaires (BI-tools)</h4>
                        <p class="mb-4 text-white"><?php
                        $max = 71;
                        $chaine = "Un ensemble de méthodes et de technologies ayant pour objectif d'intégrer, de structurer et de synthétiser des données afin de supporter les décisions d'affaires.";
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                        <!-- <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center h-100 p-4 p-xl-5 " id="bg-service">
                        <img class="img-fluid mb-4 w-50" src="assets/img/icon/icon6.png" alt="">
                        <h4 class="mb-3 text-white">Centre de Situation Automatisé</h4>
                        <p class="mb-4 text-white"><?php
                        $max = 71;
                        $chaine = "Les centres de situation automatisés permettent le suivi et l'évaluation en temps réel des indicateurs clés de performance.";
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                        <!-- <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a> -->
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Service End -->




    <!-- Causes Start -->
    <div class="container-fluid my-5 py-5" >
        <div class="container py-3">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <div class="d-inline-block rounded-pill text-white py-1 px-3 mb-3">Portfolio</div>
               <h1 class="display-6 mb-5 text-secondary">Notre meilleure carte de visite reste nos clients </h1>
                <p class="text-white mb-3">Nos idées sont leurs projets et nous dénichons les meilleures idées pour sublimer leur attentes. Retrouvez une large palette de nos prestations dans ces réalisations. Bonne visite !</p>
            </div>

            <div class="row g-4 justify-content-center">

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="causes-item d-flex flex-column overflow-hidden h-100" id="bg-Blur">
                         <div class="position-relative mt-auto">
                            <img class="img-fluid" src="assets/img/Clients.jpg" alt="">
                            <div class="causes-overlay">
                                <a class="btn btn-outline-primary" href="Applications/Views/Portofolio.php">
                                    Voir Plus
                                    <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                        <i class="fa fa-arrow-right"></i>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="text-center p-4 pt-0">
                           <!--  <div class="d-inline-block bg-primary text-white rounded-bottom fs-5 pb-1 px-3 mb-4">
                                <small>Clients</small>
                            </div> -->
                            <h3 class="mt-4  pb-2 text-white">Clients</h3>
                            <!-- <p>Tempor erat elitr rebum at clita dolor diam ipsum sit diam amet diam et eos</p> -->
                            <div class="causes-progress p-3 pt-2">
                                <div class="d-flex justify-content-between">
                                      <p class="text-white">Mediabox vous offre un large éventail de prestations, allant du conseil à la réalisation, en passant par la maintenance et le support.</p>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="causes-item d-flex flex-column overflow-hidden h-100" id="bg-Blur"> 
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="assets/img/project.jpg" alt="">
                            <div class="causes-overlay">
                                <a class="btn btn-outline-primary" href="Applications/Views/Projets.php">
                                    Voir Plus
                                    <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                        <i class="fa fa-arrow-right"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="text-center p-4 pt-0">
                            <!-- <div class="d-inline-block bg-primary text-white rounded-bottom fs-5 pb-1 px-3 mb-4">
                                <small>Projects</small>
                            </div> -->
                         <!--    <h5 class="mb-3">Ensure Pure Drinking Water</h5>
                            <p>Tempor erat elitr rebum at clita dolor diam ipsum sit diam amet diam et eos</p> -->
                            <h3 class="mt-4 pb-2 text-white">Projets</h3>
                            <div class="causes-progress p-3 pt-2">
                                <div class="d-flex justify-content-between">
                                      <p class="text-white">Mediabox offre aux étudiants en digital l'opportunité de se former et de s'améliorer dans le digital grâce à l'expertise et à l'accompagnement...</p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="causes-item d-flex flex-column overflow-hidden h-100" id="bg-Blur">
                        <div class="position-relative mt-auto">
                            <img class="img-fluid" src="assets/img/resultats.jpg" alt="">
                            <div class="causes-overlay">
                                <a class="btn btn-outline-primary" href="Applications/Views/Services.php">
                                    Voir Plus
                                    <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                        <i class="fa fa-arrow-right"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="text-center p-4 pt-0">
                      
                                <h3 class="mt-4 pb-2 text-white">Resultats</h3>
                            <div class="causes-progress p-3 pt-2">
                                <div class="d-flex justify-content-between">
                                      <p class="text-white">Chez Mediabox, nous sommes fiers de la satisfaction de nos clients, qui témoignent de la qualité de nos services et de nos solutions. </p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Causes End -->


    <!-- Clients Start -->
    <div class="container-fluid my-5 py-5 bg-white" style="border-radius: 16px;">
        <div class="container-fluid">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <div class="d-inline-block rounded-pill  text-dark py-1 px-3 mb-3">Nos Partenaires</div>
                <h1 class="display-6 mb-1 ">Ils nous ont fait confiance</h1>
                <p class="text-black mb-2">MEDIABOX conçoit et développe des applications métiers au profit d’acteurs majeurs des secteurs publics et privés au Dubaï dans différents domaines : industrie, agroalimentaire, santé, collectivités territoriales, services publics, etc.</p>
            </div>

            <div class="row" id="Clients">

                <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-banque.jpg" class="img-fluid" alt="logo-regideso">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-gov.jpg" class="img-fluid" alt="logo-gov">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-onuf.jpg" class="img-fluid" alt="logo-pam">
                 </div> 

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-undp.jpg" class="img-fluid" alt="logo-prd">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-unicef.jpg" class="img-fluid" alt="logo-unicef">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-pam.jpg" class="img-fluid" alt="logo-pam">
                 </div> 

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-bancobu.jpg" class="img-fluid" alt="logo-bancobu">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-unfpa.png" class="img-fluid" alt="logo-unfpa">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-bbh.jpg" class="img-fluid" alt="logo-bbh">
                 </div>

                 
                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-xtrader.jpg" class="img-fluid" alt="logo-regideso">
                 </div>  

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-armp.png" class="img-fluid" alt="logo-armp">
                 </div>  

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-opdd.png" class="img-fluid" alt="logo-opdd">
                 </div> 

                  <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-cgm.png" class="img-fluid" alt="logo-cgm">
                 </div> 


                

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-tgf.jpg" class="img-fluid" alt="logo-tgf">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-care.jpg" class="img-fluid" alt="logo-care">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-ecobank.jpg" class="img-fluid" alt="logo-ecobank">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-fida.jpg" class="img-fluid" alt="logo-fida">
                 </div>

                  <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-infinity-group.jpg" class="img-fluid" alt="logo-infinity-group">
                 </div>
                 

                  <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-steel.jpg" class="img-fluid" alt="logo-steel">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-natura.jpg" class="img-fluid" alt="logo-natura">
                 </div> 

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-paeej.jpg" class="img-fluid" alt="logo-paeej">
                 </div>
                 
                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-prd.jpg" class="img-fluid" alt="logo-prd">
                 </div>

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-regideso.jpg" class="img-fluid" alt="logo-regideso">
                 </div>

                  <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-togo.jpg" class="img-fluid" alt="logo-togo">
                 </div> 

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-tourism.jpg" class="img-fluid" alt="logo-tourism">
                 </div>
                 

                 <div class="col-md-2 col-sm-4 col-6">
                     <img src="assets/img/Clients/logo-wasili.jpg" class="img-fluid" alt="logo-Wasili">
                 </div>
                 
             </div>
           
        </div>
    </div>
    <!-- Clients End -->



     <!-- Team Start -->
    <div class="container-fluid  pt-4" >
        <div class="container-fluid py-4">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <div class="d-inline-block  rounded-pill text-white py-1 px-3 mb-3">Notre Equipe</div>
                <!-- <h1 class="display-6 mb-5 text-secondary">+60 SALARIÉS</h1> -->
                <p class="text-white-50 mb-2">Une agence où il fait bon vivre est une agence où il fait bon de collaborer ! Notre équipe de 70 personnes est composée de créatifs, de community managers ou de chefs de projet, dédiés à votre communication.</p>
            </div>
            <div class="row g-4">
                <a class="col-lg-4 col-md-6 wow fadeInUp" href="applications/Views/Equipe.php" data-wow-delay="0.1s">
                    <div class="team-item position-relative rounded overflow-hidden">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="assets/img/team1.jpg" alt="">
                        </div>
                        <div class="team-text bg-light text-center p-4">
                            <h5>NDAYISHIMIYE Donatien </h5>
                            <p class="text-primary">Directeur Général</p>
                           <!--  <div class="team-social text-center">
                                <a class="btn btn-square button" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square button" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div> -->
                        </div>
                    </div>
                </a>
                <a class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item position-relative rounded overflow-hidden">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="assets/img/team3.jpg" alt="">
                        </div>
                        <div class="team-text bg-light text-center p-4">
                            <h5>NGOM Ismael</h5>
                            <p class="text-primary">Directeur des Opérations</p>
                            <!-- <div class="team-social text-center">
                                <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div> -->
                        </div>
                    </div>
                </a>

                <a href="applications/Views/Equipe.php" class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item position-relative rounded overflow-hidden">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="assets/img/team/team-01.png" alt="">
                        </div>
                        <div class="team-text bg-light text-center p-4">
                            <h5>NDIHO Odely</h5>
                            <p class="text-primary">Directrice Technique</p>
                            <!-- <div class="team-social text-center">
                                <a class="btn btn-square" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square" href=""><i class="fab fa-instagram"></i></a>
                            </div> -->
                        </div>
                    </div>
                </a>
               
            </div>
        </div>
    </div>
    <!-- Team End -->


<!-- Contact Start -->
    <div class="container-fluid donate my-5 py-5 bg-white" data-parallax="scroll" data-image-src="img/carousel-2.jpg" style="border-radius: 16px;">
        <div class="container-fluid py-2">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="d-inline-block rounded-pill mb-3 text-dark">Contactez Nous</div>
                    <h1 class="display-6 text-black mb-2">Besoin de nous pour un projet?</h1>
                    <p class="text-black mb-2">Pour toute demande de renseignements ou de collaboration, ou pour découvrir comment MEDIABOX peut vous aider dans votre parcours numérique, veuillez nous contacter.</p>
                    <form action="Applications/Models/Contactus.php" method="post">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="Name" class="form-control bg-light border-0" id="name" placeholder="Your Name">
                                        <label for="name">Votre Nom </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="email" name="Email" class="form-control bg-light border-0" id="email" placeholder="Your Email">
                                        <label for="email">Votre Email</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea type="text" name="Message" rows="8" cols="8" class="form-control bg-light border-0" id="email" placeholder="Your Message"></textarea>
                                        <label for="email">Votre Message</label>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <button class="btn button px-5 active" type="submit" style="height: 60px;">
                                        Contactez Nous 
                                        <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </form>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <div class="h-100 w-90">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6126.197134201796!2d55.674709546206564!3d25.27869996305959!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ef5929a229f1c75%3A0xb28ae30eb6bb813a!2sSharjah%20Media%20City%20(Shams%20Free%20Zone)!5e0!3m2!1sfr!2sbi!4v1754483442800!5m2!1sfr!2sbi" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contactez End -->


    


        <!-- Footer Start -->
    <div class="container-fluid text-white footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s" id="bg-Blur">
        <div class="container-fluid py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                  <a href="index.html" class="navbar-brand ms-4 pb-4 ms-lg-0">
                    <img src="assets/img/Mediabox_Logo_Orange_White.png" width="270px" class="img-fluid">
                  </a>
                    <!-- <p class="pt-2">est une société de services en ingénierie informatique et télécom créée au Dubaï en 2015. </p> -->
                 
                </div>
               
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-4">Menus</h5>
                    <a class="btn btn-link" href="index.php">Acceuil</a>
                    <a class="btn btn-link" href="Applications/Views/About-us.php">A propos</a>
                    <a class="btn btn-link" href="Applications/Views/Equipe.php">Notre Équipe</a>
                    <a class="btn btn-link" href="Applications/Views/Services.php">Services</a>
                    <a class="btn btn-link" href="Applications/Views/Projects.php">Projets</a>
                    <a class="btn btn-link" href="Applications/Views/Portofolio.php">Portofolio</a>
                    <a class="btn btn-link" href="Applications/Views/Publications.php">Publications</a>
                    <a class="btn btn-link" href="Applications/Views/Contact.php">Contacts</a><!-- 
                    <a class="btn btn-link" href="">Terms & Condition</a>
                    <a class="btn btn-link" href="">Support</a> -->

                </div>

                 <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Address</h5>
                    <p><i class="fa fa-map-marker-alt me-3"></i> Sharjah Media City, Sharjah, UAE
            Émirats arabes unis</p>
                    <p><i class="fa fa-phone-alt me-3"></i>+257 71 500 003</p>
                    <p><i class="fa fa-envelope me-3"></i>info@mediabox.ae</p>

                                   <div class="d-flex pt-2">
                                        <a class="btn btn-square me-1" href="https://twitter.com/mediabox16twitter.com/mediabox16"><i class="fab fa-twitter"></i></a>
                                        <a class="btn btn-square me-1" href="https://facebook.com/mediaboxdigital"><i class="fab fa-facebook-f"></i></a>
                                        <a class="btn btn-square me-1" href="https://instagram.com/mediaboxdigital"><i class="fab fa-instagram"></i></a>
                                        <a class="btn btn-square me-1" href="https://linkedin.com/company/mediabox-Dubaï"><i class="fab fa-linkedin-in"></i></a>
                                        <a class="btn btn-square me-1" href="https://linkedin.com/company/mediabox-Dubaï"><i class="fab fa-whatsapp"></i></a>
                                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-light mb-4">Newsletter</h5>
                    <p>Pour toute demande de renseignements ou de collaboration, ou pour découvrir comment MEDIABOX peut vous aider dans votre parcours numérique, veuillez nous contacter </p>

                        <div class="form-floating pb-2">
                        <textarea type="email" rows="8" cols="8" class="form-control bg-light border-0" id="email" placeholder="Your Message" placeholder="Votre Message"></textarea>
                        <!-- <label for="email" class="text-black"></label> -->
                    </div>
                    
                     <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Votre email">
                        <button type="button" class="btn bg-primary text-white py-2 position-absolute top-0 end-0 mt-2 me-2">Envoyer</button>
                    </div>

                    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6126.197134201796!2d55.674709546206564!3d25.27869996305959!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ef5929a229f1c75%3A0xb28ae30eb6bb813a!2sSharjah%20Media%20City%20(Shams%20Free%20Zone)!5e0!3m2!1sfr!2sbi!4v1754483442800!5m2!1sfr!2sbi" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> -->
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="Mediabox.bi">MediaBox</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a href="https://MediaBox.bi">MediaBox</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->



  <!-- Back to Top -->
    <a href="#" class="btn btn-lg  btn-lg-square back-to-top bg-primary text-white" ><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/lib/wow/wow.min.js"></script>
    <script src="assets/lib/easing/easing.min.js"></script>
    <script src="assets/lib/waypoints/waypoints.min.js"></script>
    <script src="assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="assets/lib/parallax/parallax.min.js"></script>

    <!-- Template Javascript -->
    <script src="assets/js/main.js"></script>

    
</body>

</html>