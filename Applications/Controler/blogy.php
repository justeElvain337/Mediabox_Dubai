

<?php 

   session_start();
   include 'variable_include.php';

?>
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
                                               $Adresse = '../controler/assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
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
              <div class="col-12">
                <form class="card" action="../models/AjoutBlog.php" method="post" enctype='multipart/form-data'>

                  <div class="card-header">
                    <h4>Creer un blog <button class="btn btn-primary"><a class="text-white" href="All-Blogs.php">Toutes les Blogs</a></button></h4>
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
                        <input type="text" name="title_Blog" class="form-control">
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
                        <textarea class="summernote" name="text_Blog"></textarea>
                      </div>
                    </div>

                 
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Categorie</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="text" class="form-control inputtags">
                      </div>
                    </div>

                    <!-- <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status</label>
                      <div class="col-sm-12 col-md-7">
                        <select class="form-control selectric">
                          <option>Publish</option>
                          <option>Draft</option>
                          <option>Pending</option>
                        </select>
                      </div>

                    </div> -->
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                      <div class="col-sm-12 col-md-7">
                        <input class="btn btn-primary" value="Create Blog" type="submit" name="submit">
                      </div>
                    </div>

                    
                  </div>
                </form>
              </div>
            </div>

          </div>
        </section>

      
            

            <hr><h2 class="section-title pt-3">Recent Blog </h2>

            <div class="row">

                <?php 


                                        

                                       // Database
                                            include'../../assets/connexion.php';
                                            include 'CalculTime.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Blogs ORDER BY id_Blog DESC LIMIT 0,3"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $Date = $donne['date_Blog'];
                                               $IdBlog = $donne['id_Blog']

                                            ?>


              <div class="col-md-4 col-lg-4">
                <article class="article article-style-c" style="height: 150px;">
                  <div class="article-header">
                    <div class="article-image" data-background="<?php echo $Adresse; ?>">
                    </div>
                  </div>
                  <div class="article-details">
                    <div class="article-category"><a href="#">Blog</a>
                      <div class="bullet"></div> <a href="#"><?php echo TimeToJourJ($Date);?></a>
                    </div>
                    <div class="article-title">
                      <h2><a class="text-uppercase" href="Blogs.php?id_Blog=<?= $donne['id_Blog']?>" target="_blank"><?= $Title;?></a></h2>
                    </div>
                    <p><?php 

                          $nbChar = 300; 
                          $TextBlog = $Text;
       
                            if(strlen($TextBlog) >= $nbChar)
                             $TextBlog = substr($TextBlog, 0, $nbChar).' ...';
                             
                            echo $TextBlog; ?></p>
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