<?php 

   session_start();
   include 'variable_include.php';

?>

<!DOCTYPE html>
<html lang="en">


<!-- widget-data.html  21 Nov 2019 03:50:03 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Newsletter Admin | MediaBox  </title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <link rel="stylesheet" href="assets/bundles/bootstrap-social/bootstrap-social.css">
  <link rel="stylesheet" href="assets/bundles/owlcarousel2/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/bundles/owlcarousel2/dist/assets/owl.theme.default.min.css">
  <link rel="stylesheet" href="assets/bundles/summernote/summernote-bs4.css">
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
 
              
              <div class="col-12 col-sm-6 col-lg-4">
                <div class="card">
                  <div class="card-header">
                    <h4>Messages</h4>
                  </div>
                  <div class="card-body">
                    <ul class="list-unstyled list-unstyled-border user-list" id="message-list">


                <?php 

                 // Database
                      include'../../assets/connexion.php';
                      include 'CalculTime.php';
                      
                     $req = $bdd -> query ("SELECT *  FROM Task ORDER BY id_Task DESC LIMIT 0,9"); 



                     while ($donne = $req->fetch()) {

                         $FullName = $donne['Full_Name'];
                         $Message = $donne['Message'];
                         $Date = $donne['Date_Send'];

                      ?>
                      
                      <li class="media">
                        <img alt="image" src="assets/img/users/user-4.png"
                          class="mr-3 user-img-radious-style user-list-img">
                        <div class="media-body">
                          <div class="mt-0 font-weight-bold"><?php echo $FullName; ?></div>
                          <div class="text-small text-truncate" style="max-width: 60px;"><?php echo $Message; ?></div>
                        </div>
                      </li>

                              <?php
             }
               $req -> closeCursor();
             ?>

                      
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        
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
  <script src="assets/bundles/chartjs/chart.min.js"></script>
  <script src="assets/bundles/owlcarousel2/dist/owl.carousel.min.js"></script>
  <script src="assets/bundles/summernote/summernote-bs4.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/widget-data.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- widget-data.html  21 Nov 2019 03:50:11 GMT -->
</html>