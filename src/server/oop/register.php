<?php
/*
Our "config.inc.php" file connects to database every time we include or require
it within a php script.  Since we want this script to add a new user to our db,
we will be talking with our database, and therefore,
let's require the connection to happen:
*/
require_once('../Connections/oop.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

//if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form")) {
if (!empty($_POST)) {
	//
	if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['name']) || empty($_POST['surname'])) {
        
        
        // Create some data that will be the JSON response 
        $response["success"] = 0;
        $response["message"] = "Inserire tutti i dati, prego!";
        
        //die will kill the page and not execute any code below, it will also
        //display the parameter... in this case the JSON data our Android
        //app will parse
        die(json_encode($response));
    }

$colname_esiste = "-1";
if (isset($_POST['username'])){
  $colname_esiste = $_POST['username'];
}

//Verifico formato email corretto
if (!preg_match("/([\w\-]+\@[\w\-]+\.[\w\-]+)/",$colname_esiste)){
	 $response["success"] = 0;
     $response["message"] = "Formato email inserito errato!";
     die(json_encode($response));
}

mysql_select_db($database_oop, $oop);
$query_esiste = sprintf("SELECT * FROM users WHERE username = %s", GetSQLValueString($colname_esiste, "text"));
$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
$row_esiste = mysql_fetch_assoc($esiste);
$totalRows_esiste = mysql_num_rows($esiste);

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
	
	 if ($totalRows_esiste) {
        // For testing, you could use a die and message. 
        //die("This username is already in use");
        
        //You could comment out the above die and use this one:
        $response["success"] = 0;
        $response["message"] = "Spiacente, username non disponibile!";
        die(json_encode($response));
    }
	
	
	
	
	
	
	
	
  $insertSQL = sprintf("INSERT INTO users (username, password, name, surname) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['username'], "text"),
                       GetSQLValueString($_POST['password'], "text"),
					   GetSQLValueString($_POST['name'], "text"),
                       GetSQLValueString($_POST['surname'], "text"));

  mysql_select_db($database_oop, $oop);
  $Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
  
  
  
  
  //If we have made it this far without dying, we have successfully added
    //a new user to our database.  We could do a few things here, such as 
    //redirect to the login page.  Instead we are going to echo out some
    //json data that will be read by the Android application, which will login
    //the user (or redirect to a different activity, I'm not sure yet..)
    $response["success"] = 1;
    $response["message"] = "Registrazione avvenuta con successo. Effettuare il Login.";
    echo json_encode($response);
    
    //for a php oop you could do a simple redirect and die.
    //header("Location: login.php"); 
    //die("Redirecting to login.php");
} else {
?>

	<h1>Register New User</h1> 
	<form name="form" action="<?php echo $editFormAction; ?>" method="POST"> 
	    Username:<br /> 
	    <input type="text" name="username" value="" /> 
	    <br /><br /> 
	    Password:<br /> 
	    <input type="password" name="password" value="" /> 
	    <br /><br /> 
	    <input type="submit" value="Register" />
	    <input type="hidden" name="MM_insert" value="form" /> 
	</form>
    <?php
}


//mysql_free_result($esiste);
?>
