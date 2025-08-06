

 <?php

if(isset($_POST['submit'])) {

//Database
 include'../../assets/connexion.php';  

       $req = $bdd -> prepare("INSERT INTO Task (Full_Name, Email, Numbers, Message, Date_Send) 
                               VALUES(?,?,?,?, NOW())");  
       $req-> execute(array (
            $_POST['Full_Name'], 
            $_POST['Email'],             
            $_POST['Numbers'],            
            $_POST['Message']

         ));  

                 

      header('location:../views/Contact.php');

       }  
?>

