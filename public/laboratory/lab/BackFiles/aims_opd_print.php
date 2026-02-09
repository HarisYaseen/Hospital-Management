<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];

$vstId= "-1";

if (isset($_POST['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
}

if (isset($_POST['opdId'])) {
	$opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
}

if (isset($_GET['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}

if (isset($_GET['opdId'])) {
	$opdId = (get_magic_quotes_gpc()) ? $_GET['opdId'] : addslashes($_GET['opdId']);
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
$query_rsPatient = "SELECT * 
FROM tbl_smt_patient, tbl_smt_visit, tbl_smt_opd 
WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId 
AND tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND opdId = " . $opdId;
$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Patient Registration Print</title>
</head>

<body>
<p>&nbsp;</p>
<p>&nbsp;</p>
<br />
<br />
<br />

<table width="60%" border="0" align="right" cellpadding="0" cellspacing="0">
  <tr style="font-family:Arial; font-size:16px;">
    <td width="45%" align="left">&nbsp;</td>
    <td colspan="2" align="center"><?php  echo strtoupper ($row_rsPatient['pntName']); ?></td>
  </tr>
  <tr style="font-family:Arial; font-size:16px;">
    <td width="45%" align="left"><B>DHN </B><a href="frm_reg.php"><?php  echo $row_rsPatient['pntId']; ?></a></td>
    <td align="center" style="font-family:Arial; font-size:17px;">&nbsp;</td>
    <td align="center" style="font-family:Arial; font-size:17px;">&nbsp;</td>
  </tr>
  <tr  style="font-family:Arial; font-size:16px;">
    <td width="45%" align="left">&nbsp;</td>
    <td align="left"><?php 
				findAge($row_rsPatient['pntDOB']);
			?>            </td>
    <td align="right"><strong><?php  echo split_Date(substr($row_rsPatient['pntRegDate'],0,10)); ?></strong></td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsPatient);
?>
