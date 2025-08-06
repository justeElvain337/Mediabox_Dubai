
<?php 

   session_start();
   include 'variable_include.php';

?>

<!DOCTYPE html>
<html lang="en">


<!-- chat.html  21 Nov 2019 03:50:11 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Carrieres Admin | MEDIABOX</title>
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
          <div class="section-body">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-5 col-lg-5">
                <div class="card">
                  <div class="body">
                    <div id="plist" class="people-list">
                      <div class="chat-search">
                        <input type="text" class="form-control" placeholder="Search..." />
                      </div>
                      <div class="m-b-20">
                        <div id="chat-scroll">
                          <ul class="chat-list list-unstyled m-b-0">


                                       <?php  // Database
                                            include'../../assets/connexion.php';

                                         
                                            
                                           $req = $bdd -> query ("SELECT *  FROM Postuler ORDER BY Id_postuler DESC LIMIT 0,20"); 

                                           while ($donne = $req->fetch()) {

                                               $Name = $donne['Nom'];
                                               $LastName = $donne['Prenom'];
                                               $Messages = $donne['Messages'];                         
                                            ?>       
                            
                            <li class="clearfix">
                              <a href="Carrieres.php?Id_postuler=<?= $donne['Id_postuler']?>">
                              <img src="assets/img/users/user.png" alt="avatar">
                              <div class="about">
                                <div class="name"><?php echo $Name.' '.$LastName; ?></div>
                                <div class="status"><?php
                        $max = 30;
                        $chaine = $Message;
                             
                            if (strlen($chaine) >= $max)
                            {
                               $chaine = substr($chaine, 0, $max);
                               $espace = strrpos($chaine, " ");
                               $chaine = substr($chaine, 0, $espace)."...";
                            }

                            echo $chaine; ?></div>
                              </div>
                              </a>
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
              </div>

               <?php 

                                       // Database
                                            include'../../assets/connexion.php';
                                           

                                              if(isset($_GET['Id_postuler']) AND !empty($_GET['Id_postuler'])) {
                                                $get_id = htmlspecialchars($_GET['Id_postuler']); 
                                                $req = $bdd ->prepare ("SELECT *  FROM Postuler WHERE Id_postuler = ?"); 
                                               $req->execute(array($get_id));

                                                  if($req->rowCount() == 1) {
                                                  $donne = $req->fetch();

                                               $Nom = $donne['Nom'];
                                               $Prenom = $donne['Prenom'];
                                               $Numero = $donne['Numero'];
                                               $Adresse = $donne['Adresse'];
                                               $Villes = $donne['Villes'];
                                               $Email = $donne['Email'];
                                               $Genres = $donne['Genres'];
                                               $Message = $donne['Messages'];
                                               $Date = $donne['Date_Envoyer'];
                                               $DocName = $donne['name'];
                                               $pdf = '../controler/assets/img/pdf/'.$DocName;

                                               } else {
                                                  die('Cet article n\'existe pas !');
                                               }

                                            } 

                                            else {
                                               die('');
                                            }
                                

                                            ?>

              <div class="col-xs-12 col-sm-12 col-md-7 col-lg-7 ">
                <div class="card">
                  <div class="chat">
                    <!-- <div class="chat-header clearfix">
                      <img src="assets/img/users/user.png" alt="">
                      <div class="chat-about">
                        <div class="chat-with"><?php echo $Nom.' '.$Prenom;?></div>
                        <div class="chat-num-messages"><a href="mailto:<?php echo $Email;?>"><?php echo $Email;?></a></div>
                      </div>
                    </div> -->
                  </div>
                  <div class="chat-box" >
                    <div class="card-body chat-content">

                      <div class="row">

                        <div class="col-md-4">
                          <img src="assets/img/users/user.png" class="img-fluid" alt="">
                        </div>

                        <div class="col-md-8">
                         <h4><b><?php echo $Nom.' '.$Prenom;?></b> </h4> 
                          <small class="text-muted"><?php echo $Date;?> </span></small>
                         <div class="pt-3">
                             <div><b>Adresse: </b> <?php echo $Adresse.' '.$Villes;?></div> 
                             <div><b>Email: </b> <a class="text-dark" href="mailto:<?php echo $Email;?>"><?php echo $Email;?></a></div> 
                             <div><b>Numero: </b> <?php echo $Numero;?></div> 
                             <div><b>Genres: </b> <?php echo $Genres;?></div>
                         </div> 
                        </div>
                        
                      </div>

                      <hr>

                      <div class="">
                          
                          <div class="portfolio-wrap">
                        <!-- <embed src="<?php echo $pdf ?>" width="10" height="10"/> -->
                        <div class="portfolio-info">
                           <a href="<?php echo $pdf ?>" class="btn btn-primary text-white" target="_blank" >Telecharger le document</a>
                          <div>
                          
                </div>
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
  <script src="assets/js/page/chat.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- chat.html  21 Nov 2019 03:50:12 GMT -->
</html>