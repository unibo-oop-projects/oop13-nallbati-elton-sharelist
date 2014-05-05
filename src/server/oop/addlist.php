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
	if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['newlist'])) {
        
        
        // Create some data that will be the JSON response 
        $response["success"] = 0;
        $response["message"] = "Inserire tutti i dati, prego!";
        
        //die will kill the page and not execute any code below, it will also
        //display the parameter... in this case the JSON data our Android
        //app will parse
        die(json_encode($response));
    }
	
	
	
	
$colname_access = "-1";
if (isset($_POST['username'])) {
  $colname_access = $_POST['username'];
}
$colname2_access = "-1";
if (isset($_POST['password'])) {
  $colname2_access = $_POST['password'];
}
mysql_select_db($database_oop, $oop);
$query_access = sprintf("SELECT * FROM users WHERE username = %s AND password = %s", GetSQLValueString($colname_access, "text"),GetSQLValueString($colname2_access, "text"));
$access = mysql_query($query_access, $oop) or die(mysql_error());
$row_access = mysql_fetch_assoc($access);
$totalRows_access = mysql_num_rows($access);

if($totalRows_access){
	
	
	
	
	
	

$colname_esiste = "-1";
if (isset($_POST['username'])) {
  $colname_esiste = $_POST['username'];
}
$colname_newlist = "-1";
if (isset($_POST['newlist'])) {
  $colname_newlist = $_POST['newlist'];
}
mysql_select_db($database_oop, $oop);
$query_esiste = sprintf("SELECT * FROM list WHERE username = %s AND list = %s", GetSQLValueString($colname_esiste, "text"), GetSQLValueString($colname_newlist, "text"));
$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
$row_esiste = mysql_fetch_assoc($esiste);
$totalRows_esiste = mysql_num_rows($esiste);

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
	
	 if ($totalRows_esiste) {

        $response["success"] = 0;
        $response["message"] = "Spiacente, la lista inserita esiste già!";
        die(json_encode($response));
    }
	
	
	
	
	
	
	
  $insertSQL = sprintf("INSERT INTO list (username, list) VALUES (%s, %s)",
                       GetSQLValueString($_POST['username'], "text"),
                       GetSQLValueString($_POST['newlist'], "text"));

  mysql_select_db($database_oop, $oop);
  $Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
  
  
  
  
  
  
  
  //Ricavo id della tabella list
  	$id_list = 0;
  	$row_esiste2 = mysql_query($query_esiste, $oop) or die(mysql_error());
  	while ($row = mysql_fetch_assoc($row_esiste2)) {
	  	$id_list = $row["id"];
  	}
	$insertSQL2 = sprintf("INSERT INTO member (username, id_list, state, owner) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['username'], "text"),
					   GetSQLValueString($id_list, "text"),
					   GetSQLValueString(1, "int"),
                       GetSQLValueString(1, "int"));

  	mysql_select_db($database_oop, $oop);
  	$Result2 = mysql_query($insertSQL2, $oop) or die(mysql_error());
	
  
  
  
  
  


  
  //If we have made it this far without dying, we have successfully added
    //a new user to our database.  We could do a few things here, such as 
    //redirect to the login page.  Instead we are going to echo out some
    //json data that will be read by the Android application, which will login
    //the user (or redirect to a different activity, I'm not sure yet..)
    $response["success"] = 1;
    $response["message"] = "Lista inserita";
    echo json_encode($response);
    
    //for a php oop you could do a simple redirect and die.
    //header("Location: login.php"); 
    //die("Redirecting to login.php");
	
	
	
} else {
	$response["success"] = 0;
    $response["message"] = "Sessione scaduta!";
    die(json_encode($response));
}
	
	
	
	
	
} else {
?>

	<h1>Insert List</h1> 
	<form name="form" action="<?php echo $editFormAction; ?>" method="POST"> 
	    <p>Username:<br /> 
	    <input type="text" name="username" value="" /> 
	    <br /><br /> 
	    Password:<br /> 
	    <input type="password" name="password" value="" /> 
	    </p>
	    <p>Nuova Lista:<br />
          <input type="text" name="newlist" value="" id="newlist" />
<br />
	      <br /> 
	      <input type="submit" value="Inserisci Lista" />
	      <input type="hidden" name="MM_insert" value="form" />
      </p> 
	</form>
    <?php
}


//mysql_free_result($esiste);
?>
