<?php 

   session_start();
   include 'variable_include.php';

?>
 <?php 

                                       // Database
                                            include'../../assets/connexion.php';

                                             $req = $bdd -> query ("SELECT *  FROM Blogs WHERE id_Blog= ".$_GET['id_Blog']);
                                             $donne = $req->fetch();

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $Date = $donne['date_Blog'];
                                               $IdBlog = $donne['id_Blog']

                                               ?>

<!DOCTYPE html>
<html lang="en">


<!-- blog.html  21 Nov 2019 03:50:31 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Modifier Blogs Admin | MediaBox  </title>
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

          <?php include 'Navbar.php'; ?>



              <!-- Main Content -->
      <div class="main-content">

          <section class="section">
          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <form class="card" action="../models/modifier.php" method="post" enctype='multipart/form-data'>
              
                  <div class="card-header">
                    <h4>Modifier un blog</h4>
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
                          <label for="image-upload" id="image-label">Choose File</label>
                          <input type="file" name="Image" id="image-upload" value="<?php echo $Adresse;?>" />
                        </div>
                      </div>
                    </div>

                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Title</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="text" name="title_Blog" class="form-control" value="<?php echo $Title; ?>">
                      </div>
                    </div>
          
                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Content</label>
                      <div class="col-sm-12 col-md-7">
                        <textarea class="summernote" name="text_Blog" id="myTextarea"><?php echo $Text; ?></textarea>
                      </div>
                    </div>


                    <div class="form-group row mb-4">
                      <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Date</label>
                      <div class="col-sm-12 col-md-7">
                        <input type="date" class="form-control inputtags" name="date_Blog" value="<?php echo $Date; ?>">
                      </div>
                    </div>

                     <input type=hidden name=id_Blog value="<?php echo $IdBlog; ?>"><br>

                  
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

        <section class="section">
          <div class="section-body">


     <div class="card">
                  <div class="card-header">
                    <h4>All Blogs </h4>
                  </div>
                  <div class="card-body">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th scope="col">N</th>
                          <th scope="col">TITRE</th>
                          <th scope="col">BLOG</th>
                          <th scope="col">DATE</th>
                          <th scope="col">IMAGE</th>
                          <th scope="col">MODIFY</th>
                          <th scope="col">DELETE</th>
                          
                        </tr>
                      </thead>
                      <tbody>



                        <?php 


                                        

                                       // Database
                                            include'../../assets/connexion.php';
                                            include 'CalculTime.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Blogs WHERE id_Blog= ".$_GET['id_Blog']); 

                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $Date = $donne['date_Blog'];
                                               $IdBlog = $donne['id_Blog']

                                            ?>

                        <tr>
                          <th scope="row"><?php echo $IdBlog ?></th>
                          <td><a class="text-uppercase" href="Blogs.php?id_Blog=<?= $donne['id_Blog']?>" target="_blank"><?= $Title;?></a></td>
                          <td><?php 

                          $nbChar = 50; 
                          $TextBlog = $Text;
       
                            if(strlen($TextBlog) >= $nbChar)
                             $TextBlog = substr($TextBlog, 0, $nbChar).' ...';
                             
                            echo $TextBlog; ?></td>
 
                          <td><?php echo TimeToJourJ($Date);?></td>
                           <td><img src="<?php echo $Adresse; ?>" class="img-fluid w-25" style="width: 20px;" ></td>
                           <td><a href="../models/delete.php?id_Blog=<?= $donne['id_Blog'];?>" class="btn btn-primary">Modify</a></td>
                           <td><a href="../models/delete.php?id_Blog=<?= $donne['id_Blog'];?>" class="btn btn-danger">Delete</a></td>
                        </tr>
                                <?php
             }
               $req -> closeCursor();
             ?>
                        
                      </tbody>
                    </table>
                    
                  </div>
                </div>

              </div>
            </section>


          </div>

    
    </div>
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