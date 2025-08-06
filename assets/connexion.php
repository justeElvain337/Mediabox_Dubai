     <?php 

     error_reporting(E_ALL);
     ini_set("display_errors", 1);
  // Database

    // $hostname = "localhost";
    // $username = "";
    // $password = "";

    try {
        $bdd = new PDO("mysql:host=localhost;dbname=MediaBox;charset=utf8", 'root','root');
        // set the PDO error mode to exception
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
    
 
