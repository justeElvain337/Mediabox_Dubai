
<head>



<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css" rel="stylesheet">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<style type="text/css">
  @charset "utf-8";

/******* Fonts Import Start **********/
@import url("https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap");
/********* Fonts Face CSS End **********/

/******* Common Element CSS Start ******/
* {
  margin: 0px;
  padding: 0px;
}
body {

}
.clear {
  clear: both;
}
img {
  max-width: 100%;
  border: 0px;
}
ul,
ol {
  list-style: none;
}
a {
  text-decoration: none;
  color: inherit;
  outline: none;
  transition: all 0.4s ease-in-out;
  -webkit-transition: all 0.4s ease-in-out;
}
a:focus,
a:active,
a:visited,
a:hover {
  text-decoration: none;
  outline: none;
}
a:hover {
  color: #e73700;
}
h2 {
  margin-bottom: 10px;
  padding-bottom: 16px;
  font-size: 40px;
  font-weight: 700;
  position: relative;
  text-transform: capitalize;
  color: #fff;
}
h3 {
  margin: 0 0 10px;
  font-size: 28px;
  line-height: 36px;
}

/******* Common Element CSS End *********/

/* -------- title style ------- */

/******* Middle section CSS Start ******/
/* -------- Landing page ------- */
.game-section {
  padding: 60px 50px;
}
.game-section .owl-stage {
  margin: 15px 0;
  display: flex;
  display: -webkit-flex;
}
.game-section .item {
  margin: 0 15px 60px;
  width: 130px;
  height: 400px;
  display: flex;
  display: -webkit-flex;
  align-items: flex-end;
  -webkit-align-items: flex-end;
  background: #343434 no-repeat center center / cover;
  border-radius: 16px;
  overflow: hidden;
  position: relative;
  transition: all 0.4s ease-in-out;
  -webkit-transition: all 0.4s ease-in-out;
  cursor: pointer;
    border: 1px solid rgba(32, 192, 229, 0.44);
}

.game-section .item.active:hover {

background: rgba(32, 192, 229, 0.12);
border-radius: 16px;
box-shadow: -2px -3px 218px 13px rgba(17,27,250,0.67);
-webkit-box-shadow: -2px -3px 218px 13px rgba(17,27,250,0.67);
-moz-box-shadow: -2px -3px 218px 13px rgba(17,27,250,0.67);
backdrop-filter: blur(4.8px);
-webkit-backdrop-filter: blur(4.8px);
}

.game-section .item.active {
  width: 500px;
  box-shadow: 12px 40px 40px rgba(0, 0, 0, 0.25);
  -webkit-box-shadow: 12px 40px 40px rgba(0, 0, 0, 0.25);

}
.game-section .item:after {
  content: "";
  display: block;
  position: absolute;
  height: 100%;
  width: 100%;
  left: 0;
  top: 0;
  background-image: linear-gradient(rgba( 0, 0, 0, 0), rgba(9, 9, 121, 1));
}

#icon{
  width: 15%;
}

.game-section .item #icon:after {

  width: 20%;

}


.game-section .item-desc {
  padding: 0 24px 12px;
  color: #fff;
  position: relative;
  z-index: 1;
  overflow: hidden;
  transform: translateY(calc(100% - 54px));
  -webkit-transform: translateY(calc(100% - 54px));
  transition: all 0.4s ease-in-out;
  -webkit-transition: all 0.4s ease-in-out;
}
.game-section .item.active .item-desc {
  transform: none;
  -webkit-transform: none;
}
.game-section .item-desc p {
  opacity: 0;
  -webkit-transform: translateY(32px);
  transform: translateY(32px);
  transition: all 0.4s ease-in-out 0.2s;
  -webkit-transition: all 0.4s ease-in-out 0.2s;
}
.game-section .item.active .item-desc p {
  opacity: 1;
  -webkit-transform: translateY(0);
  transform: translateY(0);
}
.game-section .owl-theme.custom-carousel .owl-dots {
  margin-top: -20px;
  position: relative;
  z-index: 5;
}
/******** Middle section CSS End *******/

/***** responsive css Start ******/

@media (min-width: 992px) and (max-width: 1199px) {
  h2 {
    margin-bottom: 12px;
  }
  h3 {
    margin: 0 0 8px;
    font-size: 24px;
    line-height: 32px;
  }
 #icon
  {
    width: 20%;
  }

  /* -------- Landing page ------- */
  .game-section {
    padding: 50px 30px;
  }
  .game-section .item {
    margin: 0 12px 60px;
    width: 260px;
    height: 360px;
  }
  .game-section .item.active {
    width: 400px;
  }
  .game-section .item-desc {
    transform: translateY(calc(100% - 46px));
    -webkit-transform: translateY(calc(100% - 46px));
  }
}

@media (min-width: 768px) and (max-width: 991px) {
  h2 {
    margin-bottom: 32px;
  }
  h3 {
    margin: 0 0 8px;
    font-size: 24px;
    line-height: 32px;
  }
   #icon
  {
     width: 20%;
  }

  .line-title {
    width: 330px;
  }

  /* -------- Landing page ------- */
  .game-section {
    padding: 50px 30px 40px;
  }
  .game-section .item {
    margin: 0 12px 60px;
    width: 240px;
    height: 330px;
  }
  .game-section .item.active {
    width: 360px;
  }
  .game-section .item-desc {
    transform: translateY(calc(100% - 42px));
    -webkit-transform: translateY(calc(100% - 42px));
  }
}

@media (max-width: 767px) {
  body {
    font-size: 14px;
  }
  h2 {
    margin-bottom: 20px;
  }
  h3 {
    margin: 0 0 8px;
    font-size: 19px;
    line-height: 24px;
  }
  
 #icon
  {
     width: 20%;
  }
  .line-title {
    width: 250px;
  }

  /* -------- Landing page ------- */
  .game-section {
    padding: 30px 15px 20px;
  }
  .game-section .item {
    margin: 0 10px 40px;
    width: 200px;
    height: 280px;
  }
  .game-section .item.active {
    width: 270px;
    box-shadow: 6px 10px 10px rgba(0, 0, 0, 0.25);
    -webkit-box-shadow: 6px 10px 10px rgba(0, 0, 0, 0.25);
  }
  .game-section .item-desc {
    padding: 0 14px 5px;
    transform: translateY(calc(100% - 42px));
    -webkit-transform: translateY(calc(100% - 42px));
  }
}

</style>
</head>
<body>
         
        <section class="container game-section">
  
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 750px;">
                <div class="d-inline-block rounded-pill text-white py-1 px-3 mb-3 pt-5">NOS SERVICES</div>
                <h1 class="display-4 mb-4 text-white ">Leader dans les Données et Systèmes d'Information</h1>
                 <p class="text-white mb-3">MEDIABOX AE est l'unique "concepteur" de solutions innovantes qui visent à améliorer en profondeur l'efficacité des entreprises et des organisations sur le marché burundais.</p>
            </div>
 
  <div class="owl-carousel custom-carousel owl-theme">

    <div class="item active" style="background-image: url(../../assets/img/bg-mediab.jpg);">
      
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon2.png" id="icon" alt="">
         </div>
        <h3 class="text-white">DÉVELOPPEMENT DE LOGICIELS</h3>
        <p>L'intégration des technologies digitales à l'ensemble des stratégies et activités des entreprises.</p>
      </div>
    </div>


     <div class="item active" style="background-image: url(../../assets/img/bg-mediab-10.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon5.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">Outils de veille stratégique (BI-tools)</h3>
        <p>Notre équipe est spécialisée dans l'élaboration de solutions de veille stratégique avancées qui
favorisent la prise de décisions fondées sur des données, vous permettant ainsi de conserver une
longueur d'avance dans le paysage concurrentiel des entreprises</p>
      </div>
    </div>


    <div class="item active" style="background-image: url(../../assets/img/bg-mediab-03.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon3.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">Outils de suivi et d'évaluation</h3>
        <p>Nous développons des outils de suivi et d'évaluation robustes pour vous aider à suivre les
progrès, à mesurer l'impact et à optimiser les performances de manière efficace.</p>
      </div>
    </div>


    <div class="item" style="background-image: url(../../assets/img/bg-mediab-03.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon-01.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">Géo-Bi</h3>
        <p>Exploitez la puissance de la géolocalisation grâce à nos solutions Geo-BI, qui vous permettent de
prendre des décisions stratégiques basées sur des données spatiales.</p>
      </div>
    </div>

    <div class="item" style="background-image: url(../../assets/img/bg-mediab-04.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon7.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">SOLUTIONS D'INCLUSION FINANCIÈRE</h3>
        <p>Nos solutions d'inclusion financière sont conçues pour favoriser la croissance économique et la
prospérité en démocratisant l'accès aux services financiers, en particulier dans les communautés
mal desservies.</p>
      </div>
    </div>

    <div class="item" style="background-image: url(../../assets/img/bg-mediab-09.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">DÉVELOPPEMENT DE PLATES-FORMES</h3>
        <p>Nous excellons dans le développement de plateformes, en créant des écosystèmes numériques
qui connectent de manière transparente les entreprises, les institutions et les individus, facilitant
ainsi la collaboration et l'innovation.</p>
      </div>
    </div>

    <div class="item" style="background-image: url(../../assets/img/bg-mediab-08.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon8.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">CONSEIL AUX GOUVERNEMENTS</h3>
        <p>Nous fournissons des conseils d'experts et des solutions dans le domaine de l'e-gouvernance, en
aidant les gouvernements à tirer parti des technologies numériques pour améliorer l'efficacité, la
transparence et l'engagement des citoyens.</p>
      </div>
    </div>

    <div class="item" style="background-image: url(../../assets/img/bg-mediab-07.jpg);">
      <div class="item-desc">
         <div class="d-flex justify-content-end">
            <img class="img-fluid mb-1 w-25 d-flex justify-content-end"  src="../../assets/img/icon/icon5.png" id="icon" alt="">
         </div>
        <h3 class="text-white text-uppercase">CONSEIL AUX ENTREPRISES</h3>
        <p>Nos services d'experts-conseils fournissent des conseils précieux pour naviguer dans les
complexités du monde numérique. Que vous soyez une startup ou une entreprise bien établie,
nous vous proposons des idées et des stratégies sur mesure pour assurer votre réussite.</p>
      </div>
    </div>



  </div>

</section>


<script type="text/javascript">
  $(".custom-carousel").owlCarousel({
  autoWidth: true,
  loop: true
});
$(document).ready(function () {
  $(".custom-carousel .item").click(function () {
    $(".custom-carousel .item").not($(this)).removeClass("active");
    $(this).toggleClass("active");
  });
});

</script>