<?php require_once('Connections/smtlab_conn.php'); 


if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}




$MM_restrictGoTo = "index.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($QUERY_STRING) && strlen($QUERY_STRING) > 0) 
  $MM_referrer .= "?" . $QUERY_STRING;
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}



$menuFormAction = $_SERVER['PHP_SELF'];

switch($_SESSION['MM_UserGroup'])
{
	case 1: 
		$usrGrp="1";	
	break;
	case 2: 
		$usrGrp="2";
	break;
	default:
		die('This user group has no prviliages at this time');
}
?>

<?php





	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT pntId, pntAge, pntMon, pntDay, pntRegDate FROM tbl_smt_patient WHERE LEFT(pntRegDate,10) > '2017-04-17'";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);
	$vstId = $row_rsPnt['vstId'];
	
	do
	{
		$pntId = $row_rsPnt['pntId'];
		$pntAge = $row_rsPnt['pntAge'];
		$pntMon = $row_rsPnt['pntMon'];
		$pntDay = $row_rsPnt['pntDay'];
		$pntRegDate = $row_rsPnt['pntRegDate'];

		$ageYear = date("Y-m-d", mktime(0,0,0, substr($pntRegDate,5,2)-$pntMon, substr($pntRegDate,8,2)-$pntDay, substr($pntRegDate,0,4)-$pntAge));
		
		$updatePntDOB = sprintf("
			UPDATE tbl_smt_patient
			SET pntDOB = '%s'    
			WHERE pntId = %s",
			$ageYear,				
			$pntId);
			mysql_select_db($database_alilm_conn, $smtlab_conn);
			$Result1 = mysql_query($updatePntDOB, $smtlab_conn) or die(mysql_error());
		
	}while($row_rsPnt = mysql_fetch_assoc($rsPnt));
	

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <title></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

</head>
<body>


</body>

</html>
