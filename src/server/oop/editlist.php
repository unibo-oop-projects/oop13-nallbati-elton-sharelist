<?php require_once('../Connections/oop.php'); ?>
<?php require_once('../Connections/oop.php'); ?>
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
	if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['id']) || empty($_POST['editlist'])) {
        
        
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
$colname_idlist = "-1";
if (isset($_POST['id'])) {
  $colname_idlist = $_POST['id'];
}
mysql_select_db($database_oop, $oop);
$query_esiste = sprintf("SELECT * FROM list WHERE username = %s AND id = %s", GetSQLValueString($colname_esiste, "text"), GetSQLValueString($colname_idlist, "text"));
$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
$row_esiste = mysql_fetch_assoc($esiste);
$totalRows_esiste = mysql_num_rows($esiste);


	 if ($totalRows_esiste) {
		
         $list 	= $row_esiste["list"];
		 
		 if($list == $_POST['editlist']){
			 $response["success"] = 0;
        	$response["message"] = "Il nome inseriro è uguale alla lista esistente! modifica il nome, prego.";
        	die(json_encode($response));
		 } else {
			 
			 
			 /*
			 	mysql_select_db($database_oop, $oop);
				$query_esiste = sprintf("SELECT * FROM member_list WHERE username = %s AND list = %s",
								GetSQLValueString($colname_esiste, "text"),
								GetSQLValueString($_POST['editlist'], "text"));
				$esiste = mysql_query($query_esiste, $oop) or die(mysql_error());
				$row_esiste = mysql_fetch_assoc($esiste);
				$totalRows_esiste = mysql_num_rows($esiste);
			 
			 	$list_name;
			 	while ($row = mysql_fetch_assoc($row_esiste)) {
					$list_name = $row["list"];
   				}
			 	if($list_name == $_POST['editlist']){
			 		$response["success"] = 0;
        			$response["message"] = "Il nome inseriro esiste già nell'elenco delle liste! modifica il nome, prego.";
        			die(json_encode($response));
		 		}
			 */
			 
			 
			 
			 	$editFormAction = $_SERVER['PHP_SELF'];
				if (isset($_SERVER['QUERY_STRING'])) {
  				$editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
				}
  				$updateSQL = sprintf("UPDATE list SET list=%s WHERE id=%s AND username=%s",
                       GetSQLValueString($_POST['editlist'], "text"),
					   GetSQLValueString($_POST['id'], "int"),
                       GetSQLValueString($_POST['username'], "text"));

  				mysql_select_db($database_oop, $oop);
  				$Result1 = mysql_query($updateSQL, $oop) or die(mysql_error());
				
				$response["success"] = 1;
    			$response["message"] = "Lista modificata";
    			echo json_encode($response);
		 }
		
    } else {

        $response["success"] = 0;
        $response["message"] = "Spiacente, la lista che vuoi modificare non esiste più!";
        die(json_encode($response));
    }
	
	
	
	/*
  $insertSQL = sprintf("INSERT INTO list (username, list) VALUES (%s, %s)",
                       GetSQLValueString($_POST['username'], "text"),
                       GetSQLValueString($_POST['newlist'], "text"));

  mysql_select_db($database_oop, $oop);
  $Result1 = mysql_query($insertSQL, $oop) or die(mysql_error());
  */
  
  
  
  //If we have made it this far without dying, we have successfully added
    //a new user to our database.  We could do a few things here, such as 
    //redirect to the login page.  Instead we are going to echo out some
    //json data that will be read by the Android application, which will login
    //the user (or redirect to a different activity, I'm not sure yet..)
    
    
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

	<h1>Edit List</h1> 
	<form name="form" action="<?php echo $editFormAction; ?>" method="POST"> 
	    <p>Username:<br /> 
	    <input type="text" name="username" value="" /> 
	    <br /><br /> 
	    Password:<br /> 
	    <input type="password" name="password" value="" /> 
	    </p>
	    <p>Id Lista:<br />
          <input type="text" name="id" value="" id="id" />
        </p>
	    <p>Modifica Lista:<br />
          <input type="text" name="editlist" value="" id="editlist" />
<br />
	      <br /> 
	      <input type="submit" value="Modifica Lista" />
	      <input type="hidden" name="MM_insert" value="form" />
      </p>
	    <input type="hidden" name="MM_update" value="form" /> 
	</form>
    <?php
}


//mysql_free_result($esiste);

//mysql_free_result($access);
?>
