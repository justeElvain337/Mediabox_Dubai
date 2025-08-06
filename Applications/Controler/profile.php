<?php 

   session_start();
   include 'variable_include.php';

?>

<!DOCTYPE html>
<html lang="en">


<!-- profile.html  21 Nov 2019 03:49:30 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Profile - Admin Dashboard </title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <link rel="stylesheet" href="assets/bundles/bootstrap-social/bootstrap-social.css">
  <link rel="stylesheet" href="assets/bundles/summernote/summernote-bs4.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
   <!-- Custom style CSS -->
  <link rel="stylesheet" href="assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.png' />
</head>

 <?php include 'Navbar.php' ?>

                              
                                    <?php 


                                       // Database
                                            include'../../assets/connexion.php';
                                           
                                            
                                            $req = $bdd -> query ("SELECT *  FROM admin ORDER BY id_admin DESC LIMIT 0,1"); 
                                            while ($donne = $req->fetch()) {

                                               $Name = $donne['name_admin'];
                                               $LastName = $donne['last_name_admin'];
                                               $Email = $donne['email_admin'];
                                               $Pays = $donne['pays_admin'];
                                               $Numero = $donne['numero_admin'];
                                               $Date = $donne['date_de_naissance'];

                                            ?>

      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card author-box">
                  <div class="card-body">
                    <div class="author-box-center">
                      <img alt="image" src="assets/img/user.png" class="rounded-circle author-box-picture">
                      <div class="clearfix"></div>
                      <div class="author-box-name">
                        <a href="#"><?php echo $Name.' '.$LastName; ?></a>
                      </div>
                      <div class="author-box-job">Développeur web</div>
                    </div>
                    <div class="text-center">
                      <div class="author-box-description">
                        <p>
                          <!-- Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur voluptatum alias molestias
                          minus quod dignissimos. -->
                        </p>
                      </div>
                      <!-- <div class="mb-2 mt-3">
                        <div class="text-small font-weight-bold">Follow Hasan On</div>
                      </div>
                      <a href="#" class="btn btn-social-icon mr-1 btn-facebook">
                        <i class="fab fa-facebook-f"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-twitter">
                        <i class="fab fa-twitter"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-github">
                        <i class="fab fa-github"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-instagram">
                        <i class="fab fa-instagram"></i>
                      </a> -->
                      <div class="w-100 d-sm-none"></div>
                    </div>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h4>Détails personnels</h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                      <p class="clearfix">
                        <span class="float-left">
                          Anniversaire
                        </span>
                        <span class="float-right text-muted">
                          <?php echo $Date; ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Téléphone
                        </span>
                        <span class="float-right text-muted">
                         <?php echo $Numero; ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Mail
                        </span>
                        <span class="float-right text-muted">
                          <?php echo $Email; ?>
                        </span>
                      </p>
                      
                    </div>
                  </div>
                </div>
                
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card">
                  <div class="padding-20">
                    <ul class="nav nav-tabs" id="myTab2" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active" id="home-tab2" data-toggle="tab" href="#about" role="tab"
                          aria-selected="true">À propos</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" id="profile-tab2" data-toggle="tab" href="#settings" role="tab"
                          aria-selected="false">Paramètre</a>
                      </li>
                    </ul>
                    <div class="tab-content tab-bordered" id="myTab3Content">
                      <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="home-tab2">
                        <div class="row">
                          <div class="col-md-3 col-6 b-r">
                            <strong>Nom et prénom</strong>
                            <br>
                            <p class="text-muted"><?php echo $Name.' '.$LastName; ?></p>
                          </div>
                          <div class="col-md-3 col-6 b-r">
                            <strong>Mobile</strong>
                            <br>
                            <p class="text-muted"><?php echo $Numero; ?></p>
                          </div>
                          <div class="col-md-3 col-6 b-r">
                            <strong>E-mail</strong>
                            <br>
                            <p class="text-muted"><?php echo $Email; ?></p>
                          </div>
                          <div class="col-md-3 col-6">
                            <strong>Emplacement</strong>
                            <br>
                            <p class="text-muted"><?php echo $Pays; ?></p>
                          </div>
                        </div>
                        
                      </div>
              
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

          <?php
                                                 }
                                                   $req -> closeCursor();
                                                 ?>
        
      </div>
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
  <!-- Page Specific JS File -->
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- profile.html  21 Nov 2019 03:49:32 GMT -->
</html>