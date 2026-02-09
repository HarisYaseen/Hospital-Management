<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2,3";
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
	case 3: 
		$usrGrp="3";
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

function showDetail($feeId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;
	if($ftlId == 1)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_tests = sprintf("
		SELECT tstName 
		FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup 
		WHERE tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
		AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND tstIsShow = 1
		AND feeId = %s", $feeId);
		$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
		$row_rs_tests = mysql_fetch_assoc($rs_tests);
		$totalRows_rs_tests = mysql_num_rows($rs_tests);
		
		$j=0;
			do 
			{ 
				echo "<span style='background:#666;color:#FFF3B1;'>";
                echo $j+1;
                echo ")</span><b>" . $row_rs_tests['tstName'] . " </b>&nbsp;";
				echo "&nbsp;"; 
				$j++; 
			} while ($row_rs_tests = mysql_fetch_assoc($rs_tests)); 
	}
	if($ftlId == 2)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_procedure = sprintf("
		SELECT plName 
		FROM tbl_smt_procedure, tbl_smt_procedurelookup  
		WHERE tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 
		AND feeId = %s", $feeId);
		$rs_procedure = mysql_query($query_rs_procedure, $smtlab_conn) or die(mysql_error());
		$row_rs_procedure = mysql_fetch_assoc($rs_procedure);
		$totalRows_rs_procedure = mysql_num_rows($rs_procedure);
		
		$j=0;
			do 
			{ 
				echo "<span style='background:#FFF3B1;color:#000;'>";
                echo $j+1;
                echo ")</span><b>" . $row_rs_procedure['plName'] . " </b>&nbsp;";
				echo "&nbsp;"; 
				$j++; 
			} while ($row_rs_procedure = mysql_fetch_assoc($rs_procedure)); 
	}
	if($ftlId == 2 || $ftlId == 3)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOPD = sprintf("
		SELECT docName, deptName 
		FROM tbl_smt_opd, tbl_smt_doctor, tbl_smt_department   
		WHERE tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND tbl_smt_department.deptId = tbl_smt_doctor.deptId 
		AND feeId = %s", $feeId);
		$rsOPD = mysql_query($query_rsOPD, $smtlab_conn) or die(mysql_error());
		$row_rsOPD = mysql_fetch_assoc($rsOPD);
		$totalRows_rsOPD = mysql_num_rows($rsOPD);
		
		echo "<b>" . $row_rsOPD['docName'] . " </b>&nbsp;";
		echo "(" . $row_rsOPD['deptName'] . ")";		

	}
}

	if (isset($_GET['Date1'])) 
	{
		$startDate = (get_magic_quotes_gpc()) ? $_GET['Date1'] : addslashes($_GET['Date1']);
	}
	
	if (isset($_GET['Date2'])) 
	{
		$endDate = (get_magic_quotes_gpc()) ? $_GET['Date2'] : addslashes($_GET['Date2']);
	}


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsFee = "SELECT * FROM tbl_smt_fees, tbl_smt_patient, tbl_smt_visit, tbl_smt_feetitle  
WHERE tbl_smt_fees.ftlId = tbl_smt_feetitle.ftlId 
AND tbl_smt_fees.vstId = tbl_smt_visit.vstId 
AND tbl_smt_visit.pntId = tbl_smt_patient.pntId 
AND feeDate BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
$rsFee = mysql_query($query_rsFee, $smtlab_conn) or die(mysql_error());
$row_rsFee = mysql_fetch_assoc($rsFee);
$totalRows_rsFee = mysql_num_rows($rsFee);





?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | Accounts Detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">

/*
shortcut.add("Ctrl+O",function() {

	window.open("saf_pntPrint.php?pntId=<?php //echo $opd;?>");
});
*/

</script>
<style type="text/css">


<!--
body {
	background-image: url(images/bg.png);
}
.style5 {font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; font-size: 12px; }
.style6 {font-size: 13px; font-family:Arial;}
.style7 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style14 {color: #FFFFFF; font-weight: bold; font-size: 16px; }
.style17 {color: #FFFFFF}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: underline;
}
a:active {
	text-decoration: none;
}
.style4 {	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
}
.style18 {color: #FFFFFF; font-weight: bold; font-family:Arial; }
-->
</style></head>
<body>

<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td align="center"><h1>ACCOUNTS DETAIL </h1>
<h4>&nbsp;From&nbsp;&nbsp;&nbsp; <?php echo $startDate;?> &nbsp;&nbsp;&nbsp;to&nbsp;&nbsp;&nbsp; <?php echo $endDate;?></h4>
</td>
  </tr>
  <tr>
    <td align="left"><table width="100%" border="0" align="center" id="rpt_table">
      <tr>
        <th>&nbsp;</th>
        <th align="center">Fee ID</th>
        <th align="center">Reg No.</th>
        <th align="center">Name</th>
        <th align="center">Fee Title</th>
        <th align="center">Detail</th>
        <th align="center">Fee Date/Time</th>
        <th align="center" id="last_th">Price</th>
      </tr>
      <?php 
	  $subtotalLab = 0;
		$i=1;
	  do { ?>
      <tr>
        <td align="center" class="style18"><?php echo $i;?></td>
        <td align="center"><?php echo $row_rsFee['feeId']; ?></td>
        <td align="center"><?php echo $row_rsFee['pntId']; ?></td>
        <td><?php echo $row_rsFee['pntName']; ?></td>
        <td align="center" nowrap="nowrap"><?php echo $row_rsFee['ftlTitle']; ?></td>
        <td align="center" style="font-size:11px;"><?php showDetail($row_rsFee['feeId'],$row_rsFee['ftlId']); ?>        </td>
        <td align="center" nowrap="nowrap" style="font-size:11px;"><?php echo split_Date(substr($row_rsFee['feeDate'],0,10)) . " " . substr($row_rsFee['feeDate'],11,8); ?></td>
        <td align="right" id="last_th"><?php echo $row_rsFee['feeFee']; ?></td>
      </tr>
      <?php 
	  $subtotalLab += $row_rsFee['feeFee'];
	  $i++;
	  } while ($row_rsFee = mysql_fetch_assoc($rsFee)); 
	  ?>
      <tr>
        <th colspan="7" align="right"><strong> Total</strong></th>
        <th align="right" id="last_th"><strong><?php echo $subtotalLab; ?></strong></th>
      </tr>
    </table></td>
  </tr>
</table>
</div>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
</table>
</body>

</html>
