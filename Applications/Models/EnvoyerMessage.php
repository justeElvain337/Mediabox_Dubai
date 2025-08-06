

 <?php

if(isset($_POST['submit'])) {

//Database
 include'../../assets/connexion.php';  

       $req = $bdd -> prepare("INSERT INTO Messages (Name, Numbers, Email, Business, Suject, Message, DateMessage) VALUES(?,?,?,?,?,?, NOW())");  
       $req-> execute(array (
            $_POST['Name'],            
            $_POST['Numbers'],            
            $_POST['Email'],            
            $_POST['Business'],
            $_POST['Suject'],
            $_POST['Message']

         ));  


                 

      header('location:../Views/Contact.php');

       }  
?>

