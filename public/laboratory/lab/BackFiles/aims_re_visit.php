<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];

$pntId= "-1";
if (isset($_GET['pntId'])) {
	$pntId = (get_magic_quotes_gpc()) ? $_GET['pntId'] : addslashes($_GET['pntId']);
}
if (isset($_POST['pntId'])) {
	$pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
}

$vsrcId = 1;
if (isset($_GET['vsrcId'])) {
	$vsrcId = (get_magic_quotes_gpc()) ? $_GET['vsrcId'] : addslashes($_GET['vsrcId']);
}


if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;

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
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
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

function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

function mysql2table($date) 
{           
	$new = explode("-",$date);
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_dplct_visit = "SELECT   pntId 
			   FROM tbl_smt_visit   			   
			   WHERE pntId = $pntId 
			   AND LEFT(vstDate,10) = LEFT(now(), 10)";
$dplct_visit = mysql_query($query_dplct_visit, $smtlab_conn) or die(mysql_error());
$row_dplct_visit = mysql_fetch_assoc($dplct_visit);
$totalRows_dplct_visit = mysql_num_rows($dplct_visit);

if($totalRows_dplct_visit<1)
{
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsVT = "SELECT MAX(vstTokenNo) AS newTokenNo FROM tbl_smt_visit where LEFT(vstDate,10) = LEFT(now(), 10)";
	$rsVT = mysql_query($query_rsVT, $smtlab_conn) or die(mysql_error());
	$row_rsVT = mysql_fetch_assoc($rsVT);
	$totalRows_rsVT = mysql_num_rows($rsVT);
		if($totalRows_rsVT<1) {$vstTokenNo = 1;}
			else {$vstTokenNo = $row_rsVT['newTokenNo']+1;}
	
	
	$insertVisit = sprintf("INSERT INTO tbl_smt_visit (vstDate, vstTokenNo, vsrcId, pntId) VALUES (now(), %s, %s, %s)",
		   GetSQLValueString($vstTokenNo, "int"),
		   GetSQLValueString($vsrcId, "int"),
		   GetSQLValueString($pntId, "int"));
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result1 = mysql_query($insertVisit, $smtlab_conn) or die(mysql_error());
	
	$insertGoTo = "frm_reg.php";
	header(sprintf("Location: %s", $insertGoTo));
}	
else
{
	echo "<script>alert('Patient Already Exist');";
	echo "window.location = 'frm_reg.php';</script>";
	/*$insertGoTo = "";
	header(sprintf("Location: %s", $insertGoTo));*/
}
?>