<?php 

   session_start();
   include 'variable_include.php';

?>
<!DOCTYPE html>
<html lang="en">


<!-- Projets.html  21 Nov 2019 03:50:31 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Post Projets Admin | MediaBox  </title>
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

         <?php include 'Navbar.php' ?>


         <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <form class="card" action="../models/AjoutProjects.php" method="post" enctype='multipart/form-data'>

                  <div class="card-header">
                    <h4>Creer un Projets <button class="btn btn-primary"><a class="text-white" href="All-Projets.php">Toutes les Projets</a></button></h4>
                    <div class="card-header-action">
                      <a data-collapse="#mycard-collapse" class="btn btn-icon btn-info" href="#"><i
                          class="fas fa-minus"></i></a>
                    </div>
                  </div>

                    
                  <div class="card-body collapse show" id="mycard-collapse" >

                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Image</label>
                      <div class="col-sm-12 col-md-7">
                        <div id="image-preview" class="image-preview">
                          <label for="image-upload" id="image-label">Choisir un image</label>
                          <input type="file" name="Image" id="image-upload" />
                        </div>
                      </div>
                    </div>

                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Titre</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="text" name="title_Projets" class="form-control">
                      </div>
                    </div>
                    <!-- <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Category</label>
                      <div class="col-sm-12 col-md-7">
                        <select class="form-control selectric">
                          <option>Tech</option>
                          <option>News</option>
                          <option>Political</option>
                        </select>
                      </div>
                    </div> -->
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Contenue</label>
                      <div class="col-sm-12 col-md-7">
                        <textarea class="summernote" name="text_Projets"></textarea>
                      </div>
                    </div>

            
          

               
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                      <div class="col-sm-12 col-md-7">
                        <input class="btn btn-primary" value="Create Projets" type="submit" name="submit">
                      </div>
                    </div>

                    
                  </div>
                </form>
              </div>
            </div>

          </div>
        </section>

      
            

            <hr><h2 class="section-title pt-3">Recent Projets </h2>

            <div class="row">

                <?php 


                                        

                                       // Database
                                            include'../../assets/connexion.php';
                                            include 'CalculTime.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Projets ORDER BY id_Projets DESC LIMIT 0,3"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/Projets/'.$imageName;
                                               $Title = $donne['title_Projets'];
                                               $Text = $donne['text_Projets'];
                                               $Date = $donne['date_Projets'];
                                               $IdProjets = $donne['id_Projets']

                                            ?>


              <div class="col-md-4 col-lg-4">
                <article class="article article-style-c" >
                  <div class="article-header">
                    <div class="article-image" data-background="<?php echo $Adresse; ?>">
                    </div>
                  </div>
                  <div class="article-details">
                    <div class="article-category"><a href="#">Projets</a>
                      <div class="bullet"></div> <a href="#"><?php echo TimeToJourJ($Date);?></a>
                    </div>
                    <div class="article-title">
                      <h2><a class="text-uppercase" href="Projet.php?id_Projets=<?= $donne['id_Projets']?>" target="_blank"><?= $Title;?></a></h2>
                    </div>
                    <p><?php 

                          $nbChar = 300; 
                          $TextProjets = $Text;
       
                            if(strlen($TextProjets) >= $nbChar)
                             $TextProjets = substr($TextProjets, 0, $nbChar).' ...';
                             
                            echo $TextProjets; ?></p>
                     <div class="article-user"></div> 
                  </div>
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
<!-- General JS Scripts -->
  <script src="assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <script src="assets/bundles/summernote/summernote-bs4.js"></script>
  <script src="assets/bundles/jquery-selectric/jquery.selectric.min.js"></script>
  <script src="assets/bundles/upload-preview/assets/js/jquery.uploadPreview.min.js"></script>
  <script src="assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/create-post.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- Projets.html  21 Nov 2019 03:50:52 GMT -->
</html>