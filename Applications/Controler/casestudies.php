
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
                <form class="card" action="../models/AjoutCasestudy.php" method="post" enctype='multipart/form-data'>

                  <div class="card-header">
                    <h4>Creer une publication <button class="btn btn-primary"><a class="text-white" href="All-Casestudies.php">Toutes les Publications </a></button></h4>
                    <div class="card-header-action">
                      <a data-collapse="#mycard-collapse" class="btn btn-icon btn-info" href="#"><i
                          class="fas fa-minus"></i></a>
                    </div>
                  </div>

                    

                  <div class="card-body collapse show" id="mycard-collapse" >


                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Title</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="text" name="Title_Casestudy" class="form-control" required>
                      </div>
                    </div>

                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Title</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="text" name="Title_Casestudy" class="form-control" required>
                      </div>
                    </div>
            
        

        
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                      <div class="col-sm-12 col-md-7">
                        <input class="btn btn-primary" value="Creer un post" type="submit" name="submit">
                      </div>
                    </div>

                    
                  </div>
                </form>
              </div>
            </div>

          </div>
        </section>

      
            

            <hr><h2 class="section-title pt-3">Recent Case of Study</h2>

            <div class="row">

                <?php 

                                       // Database
                                            include'../../assets/connexion.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Casestudy ORDER BY id_Casestudy DESC LIMIT 0,3"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name']; 
                                               $Adresse = 'assets/img/pdf/'.$imageName;
                                               $Title = $donne['Title_Casestudy'];
                                               $Date = $donne['Date_Casestudy'];
                                               $IdBlog = $donne['id_Casestudy']
                                              

                                            ?>


              <div class="col-md-4 col-lg-4">
                <article class="article article-style-c" style="height: 150px;">
                  <div class="article-header">
                    <div class="article-image" data-background="">
                      <embed src="<?php echo $Adresse; ?>" type="application/pdf" width="320" height="490"/>
                    </div>
                  </div>
                  <div class="article-details">
                    <div class="article-category"><a href="#">Case study</a>
                      <div class="bullet"></div> <h2><a class="text-uppercase" href="Blogs.php?id_Blog=<?= $donne['id_Blog']?>" target="_blank"><?= $Title;?></a></h2>
                    </div>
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