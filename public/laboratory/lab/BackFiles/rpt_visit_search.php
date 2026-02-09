<?php require_once('Connections/smtlab_conn.php'); 
include_once('functions.php');

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2,4";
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

$Date1 = date('d-m-Y'); // today is default
if (isset($_POST['Date1'])) {
  $Date1 = (get_magic_quotes_gpc()) ? $_POST['Date1'] : addslashes($_POST['Date1']);
}

$Date2 = date('d-m-Y'); // today is default
if (isset($_POST['Date2'])) {
  $Date2 = (get_magic_quotes_gpc()) ? $_POST['Date2'] : addslashes($_POST['Date2']);
}
	
function mysql2table($date) 
{           
	$new = explode("-",$date);
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}

function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}


$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

function showVisit($pId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	
	$query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate FROM tbl_smt_visit where pntId = " . $pId . " ORDER BY vstDate DESC";
	$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
	$row_rsVisit = mysql_fetch_assoc($rsVisit);
	$totalRows_rsVisit = mysql_num_rows($rsVisit);
	
	return $totalRows_rsVisit . "#" . $row_rsVisit['vDate'];
}



if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg") && ($_POST['btnSearch']=="SEARCH")) {

	if (isset($_POST['Date1'])) 
	{
		$Date11 = mysql2table($_POST['Date1']);
	}
	
	if (isset($_POST['Date2'])) 
	{
		$Date22 = mysql2table($_POST['Date2']);
	}
	
	if (isset($_POST['orgId'])) 
	{
		$scrpt = " ";
		$orgId = $_POST['orgId'];
		if($orgId!=0) $scrpt = " AND orgId = " . $orgId;
	}
	 
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "
		SELECT * 
		FROM tbl_smt_patient, tbl_smt_visit
		WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId 
 		AND LEFT(vstDate,10) BETWEEN '" . $Date11 . "' AND '" . $Date22 . "' 
		" . $scrpt . "		
		GROUP BY tbl_smt_patient.pntId 
		ORDER BY tbl_smt_patient.pntId ASC";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
   <title>AIMS | Visit History</title>
</head>
<body>


<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td align="left">
      <?php
if($vstId==0)
{
?>
<table width="98%" border="1" align="center" cellpadding="4" cellspacing="0">
          <tr>
            <th colspan="7" align="center"><strong>Patient Visit History</strong> [From: <?php echo split_date($Date11); ?>&nbsp;&nbsp;&nbsp;To: <?php echo split_date($Date22); ?>] </th>
          </tr>
          <tr>
            <th align="center">#</th>
            <th align="center">DHN</th>
            <th align="center">Name</th>
            <th align="center">Mobile No </th>
            <th align="center">Reg Date</th>
            <th align="center">Last Visit Date</th>
            <th align="center">Total No. of Visit </th>
          </tr>
          <?php 
		  $i=1;
if($totalRows_rsPnt>0)
{		  
		  $opd_sub = 0;
		  $lab_sub = 0;
		  $prc_sub = 0;
		  $tot_sub = 0;
		  $grand_total = 0;		  		  		  
		  do { 
		  
			$rtrn = showVisit($row_rsPnt['pntId']);
			$rtrn_ar = explode("#", $rtrn);
?>
          <tr>
            <td align="center"><?php echo $i; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntId']; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntName']; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntContactNo']; ?></td>
            <td align="center"><?php echo substr($row_rsPnt['pntRegDate'],0,10); ?></td>
            <td align="center"><?php echo $rtrn_ar[1]; ?></td>
            <td align="center"><?php echo $rtrn_ar[0]; ?></td>
            </tr>
          <?php 
		  $i++;
		  set_time_limit(20);
		  } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
}		  
?>
          <tr>
            <th colspan="7" align="center">Total Number of Records = &nbsp;<?php echo $i-1;?></th>
          </tr>
        </table>
      <?php
}
?></td>
  </tr>
</table>


</body>

</html>
