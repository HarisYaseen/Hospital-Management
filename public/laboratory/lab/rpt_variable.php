<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}


/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,3";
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

if (isset($_GET['startTime'])) 
	{
		$startTime = (get_magic_quotes_gpc()) ? $_GET['startTime'] : addslashes($_GET['startTime']);
	}
	
	if (isset($_GET['endTime'])) 
	{
		$endTime = (get_magic_quotes_gpc()) ? $_GET['endTime'] : addslashes($_GET['endTime']);
	}

	
	$startDate = "-1";
	$endDate = "-1";
	
	if (isset($_GET['Date1'])) 
	{
		$Date1 = (get_magic_quotes_gpc()) ? $_GET['Date1'] : addslashes($_GET['Date1']);
		$startDate = mysql2table($Date1) . " " . $startTime;
	}
	
	if (isset($_GET['Date2'])) 
	{
		$Date2 = (get_magic_quotes_gpc()) ? $_GET['Date2'] : addslashes($_GET['Date2']);
		$endDate = mysql2table($Date2) . " " . $endTime;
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

function getPntAge($rng,$startDate,$endDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(pntId) AS cntTotal 
		FROM tbl_smt_patient 
		WHERE pntAge " . $rng . " 
		AND pntRegDate BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}

function getSource($src,$startDate,$endDate)  
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsSource = "SELECT count(pntId) AS cntTotal 
		FROM tbl_smt_patient 
		WHERE survey IN (" . $src . ")  
		AND pntRegDate BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
	$rsSource = mysql_query($query_rsSource, $smtlab_conn) or die(mysql_error());
	$row_rsSource = mysql_fetch_assoc($rsSource);
	$totalRows_rsSource = mysql_num_rows($rsSource);
	if($totalRows_rsSource>0)
		return $row_rsSource['cntTotal'];
	else
		return "0";
}


function getPntTime($m_y,$startDate,$endDate)  
{
	if($m_y == 'm')
		$tme = " BETWEEN '08:00:00' AND '13:59:00' ";
	else
		$tme = " BETWEEN '14:00:00' AND '17:59:00' ";
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsTime = "SELECT count(tbl_smt_visit.pntId) AS cntTotal 
		FROM tbl_smt_patient, tbl_smt_visit
		WHERE tbl_smt_visit.pntId = tbl_smt_patient.pntId 
		AND RIGHT(vstDate,8) " . $tme . " 
		AND LEFT(vstDate,10) BETWEEN '" . substr($startDate,0,10) . "' AND '" . substr($endDate,0,10) . "'";
	$rsTime = mysql_query($query_rsTime, $smtlab_conn) or die(mysql_error());
	$row_rsTime = mysql_fetch_assoc($rsTime);
	$totalRows_rsTime = mysql_num_rows($rsTime);
	if($totalRows_rsTime>0)
		return $row_rsTime['cntTotal'];
	else
		return "0";
}


/*
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT tbl_smt_patient.pntId, pntName, pntAge, pntMon, pntDay, pntGender, pntContactNo, pntAddress, pntRegDate, vstId, count( tbl_smt_visit.pntId ) AS totalVisit
		FROM tbl_smt_patient, tbl_smt_visit
		WHERE tbl_smt_visit.pntId = tbl_smt_patient.pntId
		GROUP BY tbl_smt_patient.pntId
		HAVING totalVisit = 10
		ORDER BY totalVisit DESC";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  */
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | Variable Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="shortcut.js" type="text/javascript"></script>

<script language="javascript">
function cmbChanged()
{
	document.frmMainMenu.action = location.href;
	document.frmMainMenu.submit();
}
function opdDone(fId,pId)
{
	if (confirm("Are you sure you want to add OPD")) 
	{
		document.frm_opd.vstId.value = pId;
		document.frm_opd.ftlId.value = fId;	
		document.frm_opd.submit();
	}
}
function pntRegister()
{
	if (confirm("Are you sure to Resister a Patient")) 
	{
		document.frmReg.btnSave.value = 'REGISTER';
		document.frmReg.submit();
	}
	else
		document.frmReg.MM_insert.value = '';
}
function pntSearch()
{
	if (confirm("Are you sure to Search")) 
	{
		document.frmReg.btnSearch.value = 'SEARCH';
		document.frmReg.submit();
	}
	else
		document.frmReg.MM_insert.value = '';
}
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
    <td align="center"><h1>Variable Summary</h1></td>
  </tr>
  <tr>
    <td align="left"><table width="98%" border="0" align="center" cellpadding="0" cellspacing="0" id="rpt_table">
    <tr>
      <th width="20%" rowspan="2" align="center">Age Groups</th>
      <th align="center">Childen</th>
      <th colspan="2" align="center">Adults</th>
      <th align="center">Old</th>
    </tr>
    <tr>
      <th width="20%" align="center">Upto 14</th>
      <th width="20%" align="center">14- 44 </th>
      <th width="20%" align="center">45- 60</th>
      <th width="20%" align="center">>60</th>
    </tr>
    <tr>
      <td align="center">&nbsp;</td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=pntAge&rng=<14&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getPntAge('<14',$startDate,$endDate);?></a></td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=pntAge&rng=BETWEEN 14 AND 44&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getPntAge(' BETWEEN 14 AND 44 ',$startDate,$endDate);?></a></td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=pntAge&rng=BETWEEN 45 AND 60&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getPntAge(' BETWEEN 45 AND 60 ',$startDate,$endDate);?></a></td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=pntAge&rng=>60&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getPntAge('>60',$startDate,$endDate);?></a></td>
    </tr>
    <tr>
      <th align="center">Total Patients Visits</th>
      <th colspan="2" align="center">Morning</th>
      <th colspan="2" align="center">Evening</th>
      </tr>
    <tr>
      <td align="center">&nbsp;</td>
      <td colspan="2" align="center"><a href="rpt_variable_visit_detail.php?clmn=vstDate&m_y=m&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getPntTime('m',$startDate,$endDate);?></a></td>
      <td colspan="2" align="center"><a href="rpt_variable_visit_detail.php?clmn=vstDate&m_y=e&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getPntTime('e',$startDate,$endDate);?></a></td>
      </tr>
    <tr>
      <th align="center">Refeferral Sources</th>
      <th align="center">Self presentation</th>
      <th align="center">Community Refferals</th>
      <th align="center"> Ref by health professional</th>
      <th align="center">Others</th>
    </tr>
    <tr>
      <td align="center">&nbsp;</td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=survey&rng=IN(2)&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getSource('2',$startDate,$endDate);?></a></td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=survey&rng=IN(6)&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getSource('6',$startDate,$endDate);?></a></td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=survey&rng=IN(4)&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getSource('4',$startDate,$endDate);?></a></td>
      <td align="center"><a href="rpt_variable_detail.php?clmn=survey&rng=IN(1,3,5)&startDate=<?php echo $startDate;?>&endDate=<?php echo $endDate;?>" target="_blank"><?php echo getSource('1,3,5',$startDate,$endDate);?></a></td>
    </tr>
  </table>
    </td>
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
