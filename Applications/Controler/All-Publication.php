<?php 

   session_start();
   include 'variable_include.php';

?>

<!DOCTYPE html>
<html lang="en">


<!-- blank.html  21 Nov 2019 03:54:41 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Publication | MEDIABOX  </title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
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


     <div class="card">
                  <div class="card-header">
                    <h4>Recent Publications</h4>
                  </div>
                  <div class="card-body">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th scope="col">N</th>
                          <th scope="col">LIEN</th>
                          <th scope="col">DATE</th>
                          <th scope="col">CATEGORIES</th>
                          <th scope="col">MODIFY</th>
                          <th scope="col">DELETE</th>
                          
                        </tr>
                      </thead>
                      <tbody>

                        <?php 


                                        

                                       // Database
                                            include'../../assets/connexion.php';
                                            include 'CalculTime.php';
                                            
                                            $req = $bdd -> query ("SELECT *  FROM publication ORDER BY id_publication DESC LIMIT 0,3"); 



                                            while ($donne = $req->fetch()) {

                                               $lien = $donne['lien_publication']; 
                                               $date = $donne['date_publication'];
                                               $categorie = $donne['categories_publication']
                                              
                                            ?>

                        <tr>
                          <th scope="row"><?php echo $donne['id_publication'] ?></th>
                          <td><a class="text-uppercase">Lien publications</a></td>
                         
 
                          <td><?php echo TimeToJourJ($date);?></td>
                           <td> <p><?php echo $donne['categories_publication'] ?></p> </td>
                           <td><a href="modifier.php?id_publication=<?= $donne['id_publication'];?>" class="btn btn-primary">Modify</a></td>
                           <td><a href="../models/deleteCasestudy.php?id_publication=<?= $donne['id_publication'];?>" class="btn btn-danger">Delete</a></td>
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
  <!-- Page Specific JS File -->
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- blank.html  21 Nov 2019 03:54:41 GMT -->
</html>