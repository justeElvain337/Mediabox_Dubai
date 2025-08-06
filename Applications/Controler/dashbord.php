
<?php 

   session_start();
   include 'variable_include.php';

       // Database
       include'../../assets/connexion.php';

        if (isset($_POST['mot_de_pass']) AND $_POST['mot_de_pass'] == "123456789") // Si le mot de passe est bon
        {
  
?>

<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>MediaBox - Admin Dashboard </title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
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
          <div class="row ">
            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">


                                    <?php 


                                       // Database
                                            include'../../assets/connexion.php';
                                           
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Projets ORDER BY id_Projets DESC LIMIT 0,1"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/Projets/'.$imageName;
                                               $Title = $donne['title_Projets'];
                                               $Text = $donne['text_Projets'];
                                               $Date = $donne['date_Projets'];
                                               $IdProjets = $donne['id_Projets']

                                            ?>

                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Nouveau Projets</h5>
                          <h2 class="mb-3 font-18"><?php echo $IdProjets; ?></h2>
                          <!-- <p class="mb-0"><span class="col-green">10%</span> Increase</p> -->
                        </div>
                      </div>
                                          <?php
                                                 }
                                                   $req -> closeCursor();
                                                 ?>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/1.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">

            <?php 

                                      
                                           $req = $bdd -> query ("SELECT *  FROM Blogs ORDER BY id_Blog DESC LIMIT 0,1"); 
                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $Date = $donne['date_Blog'];
                                               $IdBlog = $donne['id_Blog']

                                            ?>

                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Nouveau Blogs</h5>
                          <h2 class="mb-3 font-18"><?php echo $IdBlog ?></h2>
                          <!-- <p class="mb-0"><span class="col-orange">09%</span> Decrease</p> -->
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/2.png" alt="">
                        </div>
                      </div>
                    </div>
                      <?php
                                                 }
                                                   $req -> closeCursor();
                                                 ?>
                  </div>
                </div>
              </div>
            </div>
            


            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">


                                       <?php  // Database
                                            include'../../assets/connexion.php';

                                         
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Postuler ORDER BY Id_postuler DESC LIMIT 0,1"); 

                                           while ($donne = $req->fetch()) {

                                               $id = $donne['Id_postuler'];                         
                                            ?>     

                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Nouveau Demande</h5>
                          <h2 class="mb-3 font-18"><?php echo $id ?></h2>
                          <!-- <p class="mb-0"><span class="col-green"></span>Increase</p> -->
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/3.png" alt="">
                        </div>
                      </div>

                      <?php
                                                 }
                                                   $req -> closeCursor();
                                                 ?>

                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Revenue</h5>
                          <h2 class="mb-3 font-18">$48,697</h2>
                          <p class="mb-0"><span class="col-green">42%</span> Increase</p>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/4.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
          </div>
         
          <div class="row">
            <div class="col-md-6 col-lg-12 col-xl-6">
              <!-- Support tickets -->
              <div class="card">
                <div class="card-header">
                  <h4>Nouveau Messages</h4>
                  <form class="card-header-form">
                    <input type="text" name="search" class="form-control" placeholder="Search">
                  </form>
                </div>

                <div class="card-body">

                       <?php  // Database
                                            include'../../assets/connexion.php';

                                         
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Messages ORDER BY Id_Messages DESC LIMIT 0,10"); 


                                           while ($donne = $req->fetch()) {

                                               $Name = $donne['Name'];
                                               $Message = $donne['Message'];
                                               $Email = $donne['Email'];
                                               $Date = $donne['DateMessage'];

                                          
                                            ?> 

                  <div class="support-ticket media pb-1 mb-3">
                    <img src="assets/img/users/user.png" class="user-img mr-2" alt="">
                    <div class="media-body ml-3">
                      <!-- <div class="badge badge-pill badge-success mb-1 float-right">Feature</div> -->
                      <span class="font-weight-bold"><?php echo $Name; ?></span>
                      <p class="my-1"><?php
                        $max = 20;
                        $chaine = $Message;
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></p>
                      <small class="text-muted"><?php echo $Date; ?></small>
                    </div>
                  </div><hr>

                   <?php
                                                 }
                                                   $req -> closeCursor();
                                                 ?>
        
                </div>
               <!--  <a href="javascript:void(0)" class="card-footer card-link text-center small ">View
                  All</a> -->
              </div>
              <!-- Support tickets -->
            </div>
            <div class="col-md-6 col-lg-12 col-xl-6">
              <div class="card">
                <div class="card-header">
                  <h4>Nouveaux Blog</h4>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover mb-0">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Titre Blog</th>
                          <th>Date</th>
                        
                        </tr>
                      </thead>
                      <tbody>

                              <?php 


                                        

                                       // Database
                                            include'../../assets/connexion.php';
                                            include 'CalculTime.php';
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Blogs ORDER BY id_Blog DESC LIMIT 0,10"); 



                                           while ($donne = $req->fetch()) {

                                               $imageName = $donne['name'];
                                               $Adresse = 'assets/img/blog/'.$imageName;
                                               $Title = $donne['title_Blog'];
                                               $Text = $donne['text_Blog'];
                                               $Date = $donne['date_Blog'];
                                               $IdBlog = $donne['id_Blog']

                                            ?>

                        <tr>
                          <td><?php echo $IdBlog; ?></td>
                          <td><?php echo $Title; ?></td>
                          <td><?php echo $Date; ?></td>
                         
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
            </div>
          </div>
        </section>
        <div class="settingSidebar">
          <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
          </a>
          <div class="settingSidebar-body ps-container ps-theme-default">
            <div class=" fade show active">
              <div class="setting-panel-header">Setting Panel
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Select Layout</h6>
                <div class="selectgroup layout-color w-50">
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
                    <span class="selectgroup-button">Light</span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                    <span class="selectgroup-button">Dark</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Sidebar Color</h6>
                <div class="selectgroup selectgroup-pills sidebar-color">
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Color Theme</h6>
                <div class="theme-setting-options">
                  <ul class="choose-theme list-unstyled mb-0">
                    <li title="white" class="active">
                      <div class="white"></div>
                    </li>
                    <li title="cyan">
                      <div class="cyan"></div>
                    </li>
                    <li title="black">
                      <div class="black"></div>
                    </li>
                    <li title="purple">
                      <div class="purple"></div>
                    </li>
                    <li title="orange">
                      <div class="orange"></div>
                    </li>
                    <li title="green">
                      <div class="green"></div>
                    </li>
                    <li title="red">
                      <div class="red"></div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="mini_sidebar_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Mini Sidebar</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="sticky_header_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Sticky Header</span>
                  </label>
                </div>
              </div>
              <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                  <i class="fas fa-undo"></i> Restore Default
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php include'footer.php' ?>
    </div>
  </div>
  <!-- General JS Scripts -->
  <script src="assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <script src="assets/bundles/apexcharts/apexcharts.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/index.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>

  <?php
}
else // Sinon, on affiche un message d'erreur
{
echo 'mot de passe incorrect';
  // header('location:fail.php');
}
?>
</body>

</html>