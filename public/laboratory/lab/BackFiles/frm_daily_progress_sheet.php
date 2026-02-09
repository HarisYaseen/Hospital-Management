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
	case 3: 
		$usrGrp="4";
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

$vstDate = "-1";
if (isset($_POST['vstDate'])) {
  $vstDate = (get_magic_quotes_gpc()) ? $_POST['vstDate'] : addslashes($_POST['vstDate']);
}

elseif (isset($_GET['vstDate'])) {
  $vstDate = (get_magic_quotes_gpc()) ? $_GET['vstDate'] : addslashes($_GET['vstDate']);
}
else
{
	$vstDate = date('Y-m-d'); // today is default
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


$fromDate = date('d-m-Y');
$toDate = date('d-m-Y');




if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_hmpnt_mnu")) {
	
$p_male = $_POST['p_male'];
$p_female = $_POST['p_female'];
	
	if($p_male==1  && $p_female==2)
	{
		$gndr = " ";
		$g = 0;
	}
	
	if($p_male==1  && $p_female=="")
	{
		$gndr = " AND pntGender = 'M' ";	
		$g = 1;		
	}

	if($p_male==""  && $p_female==2)
	{
		$gndr = " AND pntGender = 'F' ";
		$g = 2;		
	}


	if (isset($_POST['slt_select_Doctor'])) 
	{
		$slt_select_Doctor = $_POST['slt_select_Doctor'];
	}

	if (isset($_POST['fromDate'])) 
	{
		$fromDate = $_POST['fromDate'];
	}

	if (isset($_POST['toDate'])) 
	{
		$toDate = $_POST['toDate'];
	}

}

function getPntReg($pDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPReg = "SELECT count(pntId) AS cntTotal 
		FROM 	tbl_smt_patient 
		WHERE 	LEFT(pntRegDate,10) = '" . $pDate . "'";
	$rsPReg = mysql_query($query_rsPReg, $smtlab_conn) or die(mysql_error());
	$row_rsPReg = mysql_fetch_assoc($rsPReg);
	$totalRows_rsPReg = mysql_num_rows($rsPReg);
	if($totalRows_rsPReg>0)
		return $row_rsPReg['cntTotal'];
	else
		return "0";
}

function getPntVisit($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPVisit = "SELECT count(tbl_smt_visit.vstId) AS cntTotal 
		FROM 	tbl_smt_visit 
		WHERE 	LEFT(vstDate,10) = '" . $vDate . "'";
	$rsPVisit = mysql_query($query_rsPVisit, $smtlab_conn) or die(mysql_error());
	$row_rsPVisit = mysql_fetch_assoc($rsPVisit);
	$totalRows_rsPVisit = mysql_num_rows($rsPVisit);
	if($totalRows_rsPVisit>0)
		return $row_rsPVisit['cntTotal'];
	else
		return "0";
}

function getPVNoOPD($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPVisit = "SELECT count(tbl_smt_visit.vstId) AS cntTotal 
		FROM 	tbl_smt_visit   
		WHERE 	vstId NOT IN (SELECT vstId FROM tbl_smt_opd WHERE LEFT(opdDateIn,10) = '" . $vDate . "')  
		AND 	LEFT(vstDate,10) = '" . $vDate . "'";
	$rsPVisit = mysql_query($query_rsPVisit, $smtlab_conn) or die(mysql_error());
	$row_rsPVisit = mysql_fetch_assoc($rsPVisit);
	$totalRows_rsPVisit = mysql_num_rows($rsPVisit);
	if($totalRows_rsPVisit>0)
		return $row_rsPVisit['cntTotal'];
	else
		return "0";
}

function getOldPnt($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_visit.pntId) AS cntTotal 
		FROM 	tbl_smt_patient, tbl_smt_visit 
		WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND 	LEFT(pntRegDate,10) < '" . $vDate . "'  		
		AND 	LEFT(vstDate,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}


function getPVOPD($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPVisit = "SELECT count(opdId) AS cntTotal 
		FROM 	tbl_smt_opd  
		WHERE 	LEFT(opdDateIn,10) = '" . $vDate . "'";
	$rsPVisit = mysql_query($query_rsPVisit, $smtlab_conn) or die(mysql_error());
	$row_rsPVisit = mysql_fetch_assoc($rsPVisit);
	$totalRows_rsPVisit = mysql_num_rows($rsPVisit);
	if($totalRows_rsPVisit>0)
		return $row_rsPVisit['cntTotal'];
	else
		return "0";
}

function getVDG($dpId, $vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_visit.vstId) AS cntTotal 
		FROM 	tbl_smt_visit, tbl_smt_doctor, tbl_smt_opd 
		WHERE 	tbl_smt_opd.vstId = tbl_smt_visit.vstId 
		AND  	tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND		deptId = " . $dpId . " 
		AND 	LEFT(vstDate,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}

function getORev($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT sum(opdFee) AS cntTotal 
		FROM 	tbl_smt_opd 
		WHERE 	LEFT(opdDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	if($totalRows_rsAge>0)
		return $row_rsAge['cntTotal'];
	else
		return "0";
}


function getDptRev($dpId, $vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT sum(opdFee) AS cntTotal 
		FROM 	tbl_smt_opd, tbl_smt_doctor   
		WHERE 	tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND		deptId = " . $dpId . " 
		AND 	LEFT(opdDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	return $row_rsAge['cntTotal']+0;
}

function getPntTst($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(DISTINCT tbl_smt_visit.pntId) AS cntTotal
		FROM 	tbl_smt_patient, tbl_smt_lab, tbl_smt_visit, tbl_smt_opd     
		WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND 	tbl_smt_opd.vstId = tbl_smt_visit.vstId		
		AND 	LEFT(labDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	return $row_rsAge['cntTotal']+0;
}

function getTstRev($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_labtest.tstId) AS sumTst, sum(labtPrice) AS lPrice 
		FROM 	tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab, tbl_smt_visit      
		WHERE 	tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND 	tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
		AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND 	tbl_smt_visit.vstId IN (SELECT DISTINCT vstId FROM tbl_smt_opd WHERE LEFT(opdDateIn,10) = '" . $vDate . "')	
		AND		tstIsShow = 1 
		AND		tbl_smt_labtest.feeId <> 0  				
		AND 	LEFT(labDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	$tstRev_ar[0] = $row_rsAge['sumTst'];
	$tstRev_ar[1] = $row_rsAge['lPrice'];		
	return $tstRev_ar;
}

function getxPntTst($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(DISTINCT tbl_smt_visit.pntId) AS cntTotal
		FROM 	tbl_smt_patient, tbl_smt_lab, tbl_smt_visit      
		WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND 	tbl_smt_visit.vstId NOT IN (SELECT vstId FROM tbl_smt_opd WHERE LEFT(opdDateIn,10) = '" . $vDate . "')	
		AND 	LEFT(labDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	return $row_rsAge['cntTotal']+0;
}

function getxTstRev($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(tbl_smt_labtest.tstId) AS sumTst, sum(labtPrice) AS lPrice 
		FROM 	tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab, tbl_smt_visit      
		WHERE 	tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND 	tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
		AND 	tbl_smt_lab.vstId = tbl_smt_visit.vstId 
		AND 	tbl_smt_visit.vstId NOT IN (SELECT DISTINCT vstId FROM tbl_smt_opd WHERE LEFT(opdDateIn,10) = '" . $vDate . "')	
		AND		tstIsShow = 1 
		AND		tbl_smt_labtest.feeId <> 0  				
		AND 	LEFT(labDateIn,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	$xtstRev_ar[0] = $row_rsAge['sumTst'];
	$xtstRev_ar[1] = $row_rsAge['lPrice'];		
	return $xtstRev_ar;
}


function getPrcRev($sId, $vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = sprintf("
		SELECT count(tbl_smt_procedurelookup.plId) AS sumPrc, sum(plPrice) AS pPrice
		FROM tbl_smt_procedure, tbl_smt_visit, tbl_smt_procedurelookup 
		WHERE tbl_smt_procedure.feeId <> 0 
		AND tbl_smt_procedure.vstId = tbl_smt_visit.vstId 
		AND tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 	
		AND srvlId = %s 
		AND LEFT(prcDateIn,10) = '%s'", $sId, $vDate);
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);
	$prcRev_ar[0] = $row_rsAge['sumPrc']+0;
	$prcRev_ar[1] = $row_rsAge['pPrice']+0;		
	return $prcRev_ar;
}

function getPntPharm($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT count(DISTINCT tbl_smt_visit.pntId) AS cntTotal
		FROM 	tbl_smt_patient, sale_master, tbl_smt_visit      
		WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
		AND 	sale_master.vstId = tbl_smt_visit.vstId 
		AND 	LEFT(vstDate,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	return $row_rsAge['cntTotal']+0;
}

function getSM($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT sum(smTotalAmount) as smTotal,sum(smDiscount) AS smDisc    
		FROM 	sale_master 
		WHERE 	smTotalAmount <> 0 
		AND 	LEFT(smDate,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	$sm_ar[0] = $row_rsAge['smTotal']+0;
	$sm_ar[1] = $row_rsAge['smDisc']+0;		
	return $sm_ar;
}

function getSRM($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT sum(srmTotalAmount)-sum(srmDiscount) AS cntTotal
		FROM 	sale_master, sale_return_master      
		WHERE 	srmTotalAmount <> 0 
		AND 	sale_master.smId = sale_return_master.smId  		
		AND 	LEFT(srmDate,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	return $row_rsAge['cntTotal']+0;
}

function getZRev($vDate) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsAge = "SELECT sum(smTotalAmount)-sum(smDiscount) AS pTotal   
		FROM 	sale_master, tbl_smt_visit 
		WHERE 	smTotalAmount <> 0 
		AND 	sale_master.vstId = tbl_smt_visit.vstId 
		AND 	orgId  = 2
		AND 	LEFT(vstDate,10) = '" . $vDate . "'";
	$rsAge = mysql_query($query_rsAge, $smtlab_conn) or die(mysql_error());
	$row_rsAge = mysql_fetch_assoc($rsAge);
	$totalRows_rsAge = mysql_num_rows($rsAge);	
	$pTotal = $row_rsAge['pTotal']+0;
	
	$query_rsFees_z = "
	SELECT SUM( feeFee ) sumFee 
	FROM tbl_smt_fees
	WHERE vstId > 0 
	AND forgId = 2 
	AND LEFT(feeDate,10) = '" . $vDate . "'";
	$rsFees_z = mysql_query($query_rsFees_z, $smtlab_conn) or die(mysql_error());
	$row_rsFees_z = mysql_fetch_assoc($rsFees_z);
	$totalRows_rsFees_z = mysql_num_rows($rsFees_z);
	$fTotal = $row_rsFees_z['sumFee']+0;
	$zTotal = $pTotal + $fTotal;
	return $zTotal+0;
}


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDates = "SELECT LEFT(vstDate,10) AS vDate, DAYNAME(LEFT(vstDate,10)) AS vDay 
FROM tbl_smt_visit 
WHERE LEFT(vstDate,10) BETWEEN '" . mysql2table($fromDate) . "' AND '" . mysql2table($toDate) . "' 
GROUP BY vDate";
$rsDates = mysql_query($query_rsDates, $smtlab_conn) or die(mysql_error());
$row_rsDates = mysql_fetch_assoc($rsDates);
$totalRows_rsDates = mysql_num_rows($rsDates);

do
{
	$vDate_ar[] = $row_rsDates['vDate'];
	$vDay_ar[] = $row_rsDates['vDay'];	
} while($row_rsDates = mysql_fetch_assoc($rsDates));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>Tareen Clinic | Daily Progress Sheet</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">

</script>
<style type="text/css">


<!--
body {
	background-image: url(images/bg.png);
}
body {
	background-image: url(images/bg.png);
}
-->
</style></head>
<body>

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td align="center"><h1>DAILY PROGRESS SHEET </h1></td>
  </tr>
  <tr>
    <td align="center"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td valign="top"><form id="frm_hmpnt_mnu" name="frm_hmpnt_mnu" method="post" action="">
          <table align="center" id="box_table">
            
            <tr>
              <th align="center">From Date</th>
              <td align="center"><input name="fromDate" type="text" class="tcal" id="fromDate" value="<?php echo $fromDate;?>" size="10" /></td>
              <th align="center">To Date                </th>
              <td align="center"><input name="toDate" type="text" class="tcal" id="toDate" value="<?php echo $toDate;?>" size="10" /></td>
            </tr>
            <tr>
              <th colspan="4" align="center"><input type="submit" name="Submit" value=" F I N D " onclick="onSubmit()" />
              <input type="hidden" name="MM_insert" value="frm_hmpnt_mnu" />              </th>
            </tr>
          </table>
        </form></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td align="left">
<?php
if($totalRows_rsDates>0)
{
?>	
	<table border="1" align="center" cellspacing="0">
		<tr align="center" style="font-size:12px;" >
		  <td rowspan="2">Date</td>
		  <td rowspan="2">Day</td>
		  <td colspan="4"><strong>Patients Break Up </strong></td>
		  <td colspan="15"><strong>OPD Revenue Categories</strong></td>
		  <td rowspan="2"><strong>Total OPD Revenue</strong></td>
		  <td colspan="3"><strong>Lab Internal Patients</strong></td>
		  <td colspan="3"><strong>Lab External Patients</strong></td>
		  <td rowspan="2"><strong>Total Lab Revenue</strong></td>
		  <td colspan="10"><strong>Procedures</strong></td>
		  <td rowspan="2"><strong>Total Procedures Revenue</strong></td>
		  <td colspan="5"><strong>Pharmacy</strong></td>
		  <td rowspan="2"><strong>Total Revenue PKR</strong></td>
		  <td rowspan="2"><strong>Zakat (OPD + Lab + Procedure + Pharmacy)</strong></td>
		  </tr>
		<tr align="center" style="font-size:12px;" >
			<td>Total Footfall</td>
			<td>External Patients(Lab Only)</td>
			<td>New Patients</td>
			<td>Old Patients(Revisits)</td>
			<td>Total OPD Patients</td>
			<td>Diabetes General</td>
			<td>Revenue</td>
			<td>Diabetes Specialist</td>
			<td>Revenue</td>
			<td>Cardio General</td>
			<td>Revenue</td>
			<td>Dentisry OPD</td>
			<td>Revenue</td>
			<td>Eye Specialist OPD</td>
			<td>Revenue</td>
			<td>Diabetes Obstericts General</td>
			<td>Revenue</td>
			<td>Diabetes Obstericts Specialist</td>
			<td>Revenue</td>
			<td>Internal Patients(Lab Only)</td>
			<td>Internal Patients(No of tests)</td>
			<td>Internal Patients(Revenue)</td>
			<td>External Patients(Lab Only)</td>
			<td>External Patients(No of tests)</td>
			<td>External Patients(Revenue)</td>
			<td>Cardio</td>
			<td>Revenue</td>
			<td>Diabetes</td>
			<td>Revenue</td>
			<td>Dental</td>
			<td>Revenue</td>
			<td>Eye</td>
			<td>Revenue</td>
			<td>Gynae</td>
			<td>Revenue</td>
			<td>Pharmacy Clients</td>
			<td>Sale</td>
		    <td height="49">Discount</td>
		    <td>Return</td>
		    <td>Net Revenue</td>
		</tr>
<?php
for($j=0;$j<count($vDate_ar);$j++)
{
?>
		<tr style="font-size:12px;">
			<td align="center" nowrap="nowrap"><?php echo split_date($vDate_ar[$j]);?></td>
			<td align="center"><?php echo substr($vDay_ar[$j],0,3);?></td>
			<td align="center"><?php echo getPntVisit($vDate_ar[$j]);?></td>
			<td align="center"><?php echo getPVNoOPD($vDate_ar[$j]);?></td>
			<td align="center"><?php echo getPntReg($vDate_ar[$j]);?></td>
			<td align="center"><?php echo getOldPnt($vDate_ar[$j]);?></td>
			<td align="center"><?php echo getPVOPD($vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(1, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][0] = getDptRev(1, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(2, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][1] = getDptRev(2, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(9, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][2] = getDptRev(9, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(3, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][3] = getDptRev(3, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(6, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][4] = getDptRev(6, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(7, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][5] = getDptRev(7, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo getVDG(8, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][6] = getDptRev(8, $vDate_ar[$j]);?></td>
			<td align="center"><?php echo $sum[$j][7] = getORev($vDate_ar[$j]);?></td>
			<td align="center"><?php echo getPntTst($vDate_ar[$j]);?></td>
			<td align="center"><?php $tstRev_ar = getTstRev($vDate_ar[$j]);
									 echo $tstRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][8] = $tstRev_ar[1];		?></td>
			<td align="center"><?php echo getxPntTst($vDate_ar[$j]);?></td>
			<td align="center"><?php $xtstRev_ar = getxTstRev($vDate_ar[$j]);
									 echo $xtstRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][9] = $xtstRev_ar[1];		?></td>
			<td align="center"><?php echo $sum[$j][10] = $sum[$j][8] + $sum[$j][9];		?></td>
			<td align="center"><?php $prcRev_ar = getPrcRev(1, $vDate_ar[$j]);
									 echo $prcRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][11] = $prcRev_ar[1];		?></td>
			<td align="center"><?php $prcRev_ar = getPrcRev(3, $vDate_ar[$j]);
									 echo $prcRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][12] = $prcRev_ar[1];		?></td>
			<td align="center"><?php $prcRev_ar = getPrcRev(2, $vDate_ar[$j]);
									 echo $prcRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][13] = $prcRev_ar[1];		?></td>
			<td align="center"><?php $prcRev_ar = getPrcRev(4, $vDate_ar[$j]);
									 echo $prcRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][14] = $prcRev_ar[1];		?></td>
			<td align="center"><?php $prcRev_ar = getPrcRev(5, $vDate_ar[$j]);
									 echo $prcRev_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][15] = $prcRev_ar[1];		?></td>
			<td align="center"><?php echo $sum[$j][16] = $sum[$j][11] + $sum[$j][12] + $sum[$j][13] + $sum[$j][14] + $sum[$j][15];		?></td>
			<td align="center"><?php echo getPntPharm($vDate_ar[$j]);?></td>
			<td align="center"><?php $sm_ar = getSM($vDate_ar[$j]);
									 echo $sum[$j][18] = $sm_ar[0];		?></td>
			<td align="center"><?php echo $sum[$j][19] = $sm_ar[1];		?></td>
			<td align="center"><?php echo $sum[$j][20] = getSRM($vDate_ar[$j]);?></td>
			<td align="center"><strong><?php echo $sum[$j][21] = $sum[$j][18] - $sum[$j][19] - $sum[$j][20];		?></strong></td>
			<td align="center"><strong><?php echo $sum[$j][22] = $sum[$j][7] + $sum[$j][10] + $sum[$j][16] + $sum[$j][21];		?></strong></td>
			<td align="center"><?php echo $sum[$j][23] = getZRev($vDate_ar[$j]);?></td>
			<?php
} 
			?>
		</tr>
      </table>
<?php
}
?>
      </td>
  </tr>
</table>
</div>
</body>

</html>
