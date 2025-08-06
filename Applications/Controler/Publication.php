<?php 

   session_start();
   include 'variable_include.php';

?>

<!DOCTYPE html>
<html lang="en">


<!-- blog.html  21 Nov 2019 03:50:31 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Publication | MEDIABOX </title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <link rel="stylesheet" href="assets/bundles/summernote/summernote-bs4.css">
  <link rel="stylesheet" href="assets/bundles/codemirror/lib/codemirror.css">
  <link rel="stylesheet" href="assets/bundles/codemirror/theme/duotone-dark.css">
  <link rel="stylesheet" href="assets/bundles/jquery-selectric/selectric.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.png' />
</head>

<body>


         <?php include 'Navbar.php' ?>


         <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <form class="card" action="../models/Publication.php" method="post" enctype='multipart/form-data'>

                  <div class="card-header">
                    <h4>Creer une publication <button class="btn btn-primary"><a class="text-white" href="All-Publication.php">Toutes les Publications </a></button></h4>
                    <div class="card-header-action">
                      <a data-collapse="#mycard-collapse" class="btn btn-icon btn-info" href="#"><i
                          class="fas fa-minus"></i></a>
                    </div>
                  </div>

                    

                  <div class="card-body collapse show" id="mycard-collapse" >


                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Lien Publication</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="text" placeholder="Lien du Publication" name="lien_publication" class="form-control" required>
                      </div>
                    </div>

                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Categories</label>
                      <div class="col-sm-12 col-md-7">
                       <select class="custom-select" name="categories_publication" required>
                        <option selected>Categories</option>
                        <option value="Twiter">Twiter</option>
                        <option value="Facebook">Facebook</option>
                        <option value="Instagram">Instagram</option>
                        <option value="Autres">Autres</option>
                       </select>
                      </div>
                    </div>
            
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                      <div class="col-sm-12 col-md-7">
                        <input class="btn btn-primary" value="Creer un post" type="submit" name="submit">
                      </div>
                    </div>

                    
              
                </form>
              </div>
            </div>

          </div>
        </section>
            
            <hr><h2 class="section-title pt-3">Recent Publications</h2>
      
            <div class=" row">

                <?php 

                                       // Database
                                            include'../../assets/connexion.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM publication ORDER BY id_publication DESC LIMIT 0,3"); 



                                           while ($donne = $req->fetch()) {

                                               $lien = $donne['lien_publication']; 
                                               $date = $donne['date_publication'];
                                               $categorie = $donne['categories_publication']
                                              

                                            ?>


              <div class="col-md-4 col-lg-4">
                <article class="article article-style-c" >
                   <?php echo $lien; ?>
                </article>
              </div>
                    <?php
             }
               $req -> closeCursor();
             ?>
              

            </div>

           


      

<!-- 
      <footer class="main-footer">
        <div class="footer-left">
          <a href="templateshub.net">Templateshub</a></a>
        </div>
        <div class="footer-right">
        </div>
      </footer> -->

    </div>
  </div>


    <!-- Page Specific JS File -->
  <script src="assets/js/page/create-post.js"></script>

  <!-- General JS Scripts -->
  <script src="assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <!-- Page Specific JS File -->
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>

  <!-- JS Libraies -->
  <script src="assets/bundles/summernote/summernote-bs4.js"></script>
  <script src="assets/bundles/jquery-selectric/jquery.selectric.min.js"></script>
  <script src="assets/bundles/upload-preview/assets/js/jquery.uploadPreview.min.js"></script>
  <script src="assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>

</body>


<!-- blog.html  21 Nov 2019 03:50:52 GMT -->
</html>