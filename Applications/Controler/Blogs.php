<?php 

   session_start();
   include 'variable_include.php';

?>
      <?php 


                                        

                                       // Database
                                            include'../../assets/connexion.php';
                                            include 'CalculTime.php';

                                           

                                              if(isset($_GET['id_Blog']) AND !empty($_GET['id_Blog'])) {
                                                $get_id = htmlspecialchars($_GET['id_Blog']); 
                                                $req = $bdd ->prepare ("SELECT *  FROM Blogs WHERE id_Blog = ?"); 
                                               $req->execute(array($get_id));

                                                  if($req->rowCount() == 1) {
                                                  $donne = $req->fetch();

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $Date = $donne['date_Blog'];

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


<!-- blog.html  21 Nov 2019 03:50:31 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Post Blogs Admin | MediaBox  </title>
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

          

              <div class="col-12 col-md-12 col-lg-12">
                <article class="article article-style-c">
                  <div class="article-header">
                    <div class="article-image" data-background="<?php echo $Adresse; ?>">
                    </div>
                  </div>
                  <div class="article-details">
                    <div class="article-category"><a href="#">Blog</a>
                      <div class="bullet"></div> <a href="#"><?php echo TimeToJourJ($Date);?></a>
                    </div>
                    <div class="article-title">
                      <h2><a href="Blogs.php?id='.$donne['id_Blog']'"><?php echo $Title;?></a></h2>
                    </div>
                    <p><?php echo $Text; ?></p>
                    <!-- <div class="article-user">
                      <img alt="image" src="">
                      <div class="article-user-details">
                        <div class="user-detail-name">
                          <a href="#">Sarah Smith</a>
                        </div>
                        <div class="text-job">Java Developer</div>
                      </div>
                    </div> -->
                  </div>
                </article>
              </div>

          


              </div>

            </div>
          </div>
        </section>


      <footer class="main-footer">
        <div class="footer-left">
          <a href="templateshub.net">Templateshub</a></a>
        </div>
        <div class="footer-right">
        </div>
      </footer>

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


<!-- blog.html  21 Nov 2019 03:50:52 GMT -->
</html>