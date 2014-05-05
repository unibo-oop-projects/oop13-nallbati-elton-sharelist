<?php require_once('../Connections/oop.php'); ?>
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

if (!empty($_POST)) {
	//
	if (empty($_POST['username']) || empty($_POST['password'])) {
		// Create some data that will be the JSON response 
        $response["success"] = 0;
        $response["message"] = "Sessione scaduta!";
		$response["response"]   = array();
        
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

$colname_idList = "-1";
if (isset($_POST['username'])) {
  $colname_idList = $_POST['username'];
}
mysql_select_db($database_oop, $oop);
$query_List = sprintf("SELECT * FROM notification WHERE username = %s", GetSQLValueString($colname_idList, "text"));
$List = mysql_query($query_List, $oop) or die(mysql_error());
$row_List = mysql_fetch_assoc($List);
$totalRows_List = mysql_num_rows($List);

// Finally, we can retrieve all of the found rows into an array using fetchAll 
//$rows = mysql_fetch_assoc($commenti);


if ($totalRows_List) {
	
	
    $response["success"] = 1;
    $response["message"] = "Notification Available!";
    $response["response"]   = array();
	
	/*
	foreach ($row_List as $row) {
        $post           = array();
		$post["id"]  	= $row["id"];
        $post["list"] 	= $row["list"];
        
        //update our repsonse JSON data
        array_push($response["response"], $post);
    }
    
    // echoing JSON response
    echo json_encode($response);
	*/
	mysql_select_db($database_oop, $oop);
	$query_List = sprintf("SELECT * FROM notification WHERE username = %s ORDER BY id DESC", GetSQLValueString($colname_idList, "text"));
	$List = mysql_query($query_List, $oop) or die(mysql_error());
	$row_List2 = mysql_query($query_List, $oop) or die(mysql_error());

	while ($row = mysql_fetch_assoc($row_List2)) {
		$post           		= array();
		$post["id"]  			= $row["id"];
		$post["username_owner"] = $row["username_owner"];
		$post["readed"]  		= $row["readed"];
		$post["action"]  		= $row["action"];
		$post["id_action"]  	= $row["id_action"];
        $post["id_list"] 		= $row["id_list"];
		$post["description"] 	= $row["description"];
        
        //update our repsonse JSON data
        array_push($response["response"], $post);
   }
   
   // echoing JSON response
    echo json_encode($response);
    
} else {
	
    $response["success"] = 2;
    $response["message"] = "No Notification Available!";
	$response["response"]   = array();
    die(json_encode($response)); 
	
}

} else {
	$response["success"] = 0;
        $response["message"] = "Sessione scaduta!";
		$response["response"]   = array();
        
        //die will kill the page and not execute any code below, it will also
        //display the parameter... in this case the JSON data our Android
        //app will parse
        die(json_encode($response));
}
/*
Our "../webservice/config.inc.php" file connects to database every time we include or require
it within a php script.  Since we want this script to add a new user to our db,
we will be talking with our database, and therefore,
let's require the connection to happen:
*/
/*require("../webservice/config.inc.php");

//initial query
$query = "Select * FROM comments";

//execute query
try {
    $stmt   = $db->prepare($query);
    $result = $stmt->execute($query_params);
}
catch (PDOException $ex) {
    $response["success"] = 0;
    $response["message"] = "Database Error!";
    die(json_encode($response));
}*/

// Finally, we can retrieve all of the found rows into an array using fetchAll 
/*$rows = $stmt->fetchAll();


if ($rows) {
    $response["success"] = 1;
    $response["message"] = "Post Available!";
    $response["posts"]   = array();
    
    foreach ($rows as $row) {
        $post             = array();
		$post["post_id"]  = $row["post_id"];
        $post["username"] = $row["username"];
        $post["title"]    = $row["title"];
        $post["message"]  = $row["message"];
        
        
        //update our repsonse JSON data
        array_push($response["posts"], $post);
    }
    
    // echoing JSON response
    echo json_encode($response);
    
    
} else {
    $response["success"] = 0;
    $response["message"] = "No Post Available!";
    die(json_encode($response));
}*/

//mysql_free_result($List);

//mysql_free_result($access);

} else {
	
	/*$response["success"] = 0;
        $response["message"] = "Efettuare il login, prego!";
		$response["response"]   = array();
        
        //die will kill the page and not execute any code below, it will also
        //display the parameter... in this case the JSON data our Android
        //app will parse
        die(json_encode($response));*/
		
		?>
        
        	<h1>Notification</h1> 
	<form name="form" action="<?php echo $editFormAction; ?>" method="POST"> 
	    <p>Username:<br /> 
	    <input type="text" name="username" value="" /> 
	    <br /><br /> 
	    Password:<br /> 
	    <input type="password" name="password" value="" />
	    <br />
	      <br />
	      <br /> 
	      <input type="submit" value="Notification" />
	      <input type="hidden" name="MM_insert" value="form" />
      </p> 
	</form>
    
        <?php
}
?>
