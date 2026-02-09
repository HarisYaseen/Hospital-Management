<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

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

$usrId = $_SESSION['usrId'];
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

$pntId = "-1";
if (isset($_GET['pntId'])) {
  $pntId = (get_magic_quotes_gpc()) ? $_GET['pntId'] : addslashes($_GET['pntId']);
}

$vstId = "-1";
if (isset($_GET['vstId'])) {
  $vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}

function mysql2table($date) 
{           
    if (!$date) return "0000-00-00";
	$new = explode("-",$date);
    if (count($new) < 3) return $date; // Return original if not valid format
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}

function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
    if (strlen($old_date) < 10) return $old_date;
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg")) {
 $pntName = $_POST['pntName'] ?? '';
 $pntDOB = $_POST['pntDOB'] ?? '';
 $srvyId = $_POST['srvyId'] ?? 0;
 $pntGender = $_POST['pntGender'] ?? '';
 $pntContactNo = $_POST['pntContactNo'] ?? '';
 $pntContactNo2 = $_POST['pntContactNo2'] ?? '';
 $pntNoK = $_POST['pntNoK'] ?? '';
 $pntNIC = $_POST['pntNIC'] ?? '';
 $pntAddress = $_POST['pntAddress'] ?? '';
 $pntEmail = $_POST['pntEmail'] ?? '';
 $ucId = $_POST['ucId'] ?? 0;
 $pntId = $_POST['pntId'] ?? 0;

 $UPDATESQL = sprintf("UPDATE tbl_smt_patient SET pntName = %s, pntDOB = %s, srvyId = %s, pntGender = %s, pntContactNo = %s, pntContactNo2 = %s, pntNoK = %s, pntNIC = %s, pntAddress = %s, pntEmail = %s, ucId = %s WHERE pntId = %s",
					   GetSQLValueString($pntName, "text"), 
                       GetSQLValueString(mysql2table($pntDOB), "date"),
					   GetSQLValueString($srvyId, "int"),					   
                       GetSQLValueString($pntGender, "text"),
                       GetSQLValueString($pntContactNo, "text"),
                       GetSQLValueString($pntContactNo2, "text"),
                       GetSQLValueString($pntNoK, "text"),
                       GetSQLValueString($pntNIC, "text"),					   
                       GetSQLValueString($pntAddress, "text"),		
                       GetSQLValueString($pntEmail, "text"),						   			   					   
					   GetSQLValueString($ucId, "int"),					   					   
					   GetSQLValueString($pntId, "int"));

  mysql_select_db($database_smtlab_conn, $smtlab_conn);
  $Result1 = mysql_query($UPDATESQL, $smtlab_conn) or die(mysql_error());
	
	
  /*$insertGoTo = "aims_reg.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }*/
  //header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOrgId = "SELECT orgId FROM tbl_smt_visit WHERE vstId = $vstId";
$rsOrgId = mysql_query($query_rsOrgId, $smtlab_conn) or die(mysql_error());
$row_rsOrgId = mysql_fetch_assoc($rsOrgId);
$totalRows_rsOrgId = mysql_num_rows($rsOrgId);
$orgId = ($totalRows_rsOrgId > 0 && $row_rsOrgId) ? $row_rsOrgId['orgId'] : 0;
	
if ((isset($_POST["MM_Test"])) && ($_POST["MM_Test"] == "frmTest"))
{
	$vstId = $_POST['vstId'];
	$tstId = $_POST['tstId'];
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsOpdDP = "SELECT opdId FROM tbl_smt_opd WHERE vstId = " . $vstId;
	$rsOpdDP = mysql_query($query_rsOpdDP, $smtlab_conn) or die(mysql_error());
	$row_rsOpdDP = mysql_fetch_assoc($rsOpdDP);
	$totalRows_rsOpdDP = mysql_num_rows($rsOpdDP);
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsDPT = "SELECT labtPrice FROM tbl_smt_labtest, tbl_smt_lab  
	WHERE tbl_smt_labtest.labId = tbl_smt_lab.labId  
	AND tstId IN (59,60) 
	AND labtPrice = 0 
	AND vstId = " . $vstId; //Blood Sugar (R / F)
	$rsDPT = mysql_query($query_rsDPT, $smtlab_conn) or die(mysql_error());
	$row_rsDPT = mysql_fetch_assoc($rsDPT);
	$totalRows_rsDPT = mysql_num_rows($rsDPT);


	if($totalRows_rsDPT<1 && $totalRows_rsOpdDP>0)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);		
		$insertLab = sprintf("
		INSERT INTO tbl_smt_lab (labDateIn, labFeeDone, labTestIdz, vstId)
		VALUES(now(), 1, '$tstId', %s)", $vstId);
		$Result6 = mysql_query($insertLab, $smtlab_conn) or die(mysql_error());
		$labId = mysql_insert_id();
		
		$feeTimeNo = getNextFeeTimeNo($vstId);
	
		$insertOPDLabTestFee = sprintf("
		INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, forgId, usrId)
		VALUES(0, 4, %s, now(), 1, %s, %s, %s)", $feeTimeNo, $vstId, $orgId, $usrId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertOPDLabTestFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		$insertLabTestDetail = sprintf("
		INSERT INTO tbl_smt_labtest (tstId, labtPrice, labId, feeId)
		VALUES(%s, 0, %s, %s)", $tstId, $labId, $feeId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result4 = mysql_query($insertLabTestDetail, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_POST["MM_TypeUpdate"])) && ($_POST["MM_TypeUpdate"] == "frm_Type"))
{
	$vstId = $_POST['vstId'];
	$pntId = $_POST['pntId'];
	$vorgId = $_POST['vorgId'];
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFees = "SELECT * FROM tbl_smt_fees where vstId = " . $vstId;
	$rsFees = mysql_query($query_rsFees, $smtlab_conn) or die(mysql_error());
	$row_rsFees = mysql_fetch_assoc($rsFees);
	$totalRows_rsFees = mysql_num_rows($rsFees);

	if($totalRows_rsFees<1) //to stop duplication of OPD (Gen / Sep)
	{
	
		$updateType = sprintf("
				UPDATE tbl_smt_visit 
				SET  orgId = %s						   
				WHERE vstId = %s",
				$vorgId, $vstId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultOpdDoctor = mysql_query($updateType, $smtlab_conn) or die(mysql_error());
	}
	else
	{
		echo "<script>alert('Cannot Change || Fee Has already Taken');</script>";
	}
}


if ((isset($_POST["MM_OPDUpdate"])) && ($_POST["MM_OPDUpdate"] == "frmOPDUpdate"))
{
	$vstId = $_POST['vstId'];
	$pntId = $_POST['pntId'];
	$docId = $_POST['docId2'];
	
	if($docId<8)
	{	
		$updateOpdDoctor = sprintf("
				UPDATE tbl_smt_opd 
				SET  docId = %s						   
				WHERE vstId = %s",
				$docId, $vstId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultOpdDoctor = mysql_query($updateOpdDoctor, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_POST["MM_OPD"])) && ($_POST["MM_OPD"] == "frmOPD"))
{
	$vstId = $_POST['vstId'];
	$docId = $_POST['docId'];
	$ftlId = 2;
	
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPatientFee = "SELECT opdId FROM tbl_smt_opd where vstId = " . $vstId . " AND docId = "  . $docId;
	$rsPatientFee = mysql_query($query_rsPatientFee, $smtlab_conn) or die(mysql_error());
	$row_rsPatientFee = mysql_fetch_assoc($rsPatientFee);
	$totalRows_rsPatientFee = mysql_num_rows($rsPatientFee);

	if($totalRows_rsPatientFee<1) //to stop duplication of OPD (Gen / Sep)
	{
		$tdy = date('Y-m-d');
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOpdToken = "SELECT MAX(opdTokenNo)+1 as TokenNo FROM tbl_smt_opd where LEFT(opdDateIn,10) = '" . $tdy . "' AND docId = " . $docId;
		$rsOpdToken = mysql_query($query_rsOpdToken, $smtlab_conn) or die(mysql_error());
		$row_rsOpdToken = mysql_fetch_assoc($rsOpdToken);
		$totalRows_rsOpdToken = mysql_num_rows($rsOpdToken);	
		if($row_rsOpdToken['TokenNo']==NULL)
		{
			$TokenNo = 1;
		}
		else
		{
			$TokenNo = $row_rsOpdToken['TokenNo'];
		}
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsDocFee = "SELECT docFee FROM tbl_smt_doctor where docId = " . $docId;
		$rsDocFee = mysql_query($query_rsDocFee, $smtlab_conn) or die(mysql_error());
		$row_rsDocFee = mysql_fetch_assoc($rsDocFee);
		$totalRows_rsDocFee = mysql_num_rows($rsDocFee);
		$feeFee = $row_rsDocFee['docFee'];
		
		$feeTimeNo = getNextFeeTimeNo($vstId);
			
		$insertRegFee = sprintf("
		INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, forgId, usrId)
		VALUES(%s, %s, %s, now(), 1, %s, %s, %s)", $feeFee, $ftlId, $feeTimeNo, $vstId, $orgId, $usrId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertRegFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		$insertOPD = sprintf("
		INSERT INTO tbl_smt_opd (opdDateIn, opdTokenNo, opdFee, opdType, docId, vstId, feeId)
		VALUES(now(), %s, %s, 2, %s, %s, %s)", $TokenNo, $feeFee, $docId, $vstId, $feeId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertOPD, $smtlab_conn) or die(mysql_error());	
	
			$opdId = mysql_insert_id();

			$insertOPDHistory = sprintf("
			INSERT INTO tbl_smt_opd_history (opdId) 
			VALUES(%s)", $opdId);
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$Result11 = mysql_query($insertOPDHistory, $smtlab_conn) or die(mysql_error());
			
			$insertOPDEye = sprintf("
			INSERT INTO tbl_smt_opd_eye (opdId) 
			VALUES(%s)", $opdId);
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$Result32 = mysql_query($insertOPDEye, $smtlab_conn) or die(mysql_error());
		
			$insertOPDOcular = sprintf("
			INSERT INTO tbl_smt_opd_ocular (opdId) 
			VALUES(%s)", $opdId);
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$Result36 = mysql_query($insertOPDOcular, $smtlab_conn) or die(mysql_error());
			
		$updateVisitAccount = sprintf("
			UPDATE tbl_smt_visit
			SET  vstAmount = vstAmount + %s						   
			WHERE vstId = %s",
			$feeFee, $vstId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultVA = mysql_query($updateVisitAccount, $smtlab_conn) or die(mysql_error());
	}
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPnt = "SELECT * FROM tbl_smt_patient, tbl_smt_visit 
WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId  
AND tbl_smt_patient.pntId = " . $pntId;
$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
$row_rsPnt = mysql_fetch_assoc($rsPnt);
$totalRows_rsPnt = mysql_num_rows($rsPnt);

//findFullAge($row_rsPnt['pntDOB']);
//$pntId = $row_rsPnt['pntId'];
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate, tbl_smt_visit.orgId   
FROM tbl_smt_visit 
WHERE pntId = " . $row_rsPnt['pntId'] . " 
ORDER BY vstId DESC";
$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
$row_rsVisit = mysql_fetch_assoc($rsVisit);
$totalRows_rsVisit = mysql_num_rows($rsVisit);
	do{
		$pId_ar[] = $row_rsVisit['pntId'];
		$vId_ar[] = $row_rsVisit['vstId'];		
		$vd_ar[] = date('d-M-y',strtotime(split_date($row_rsVisit['vDate'])));
		$org_ar[] = $row_rsVisit['orgId'];

		
	} while($row_rsVisit = mysql_fetch_assoc($rsVisit));
            
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTest = "SELECT * FROM tbl_smt_testlookup 
WHERE tstId IN (59,60)"; //Blood Sugar (R / F)
$rsTest = mysql_query($query_rsTest, $smtlab_conn) or die(mysql_error());
$row_rsTest = mysql_fetch_assoc($rsTest);
$totalRows_rsTest = mysql_num_rows($rsTest);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDoc = "SELECT * FROM tbl_smt_doctor, tbl_smt_department  
WHERE tbl_smt_doctor.deptId = tbl_smt_department.deptId
ORDER BY docId"; //1 - General OPD
$rsDoc = mysql_query($query_rsDoc, $smtlab_conn) or die(mysql_error());
$row_rsDoc = mysql_fetch_assoc($rsDoc);
$totalRows_rsDoc = mysql_num_rows($rsDoc);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOpdDetail = sprintf("
	SELECT *   
	FROM tbl_smt_opd, tbl_smt_doctor, tbl_smt_visit 
	WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId
	AND tbl_smt_doctor.docId = tbl_smt_opd.docId 
	AND tbl_smt_visit.vstId = %s", $vstId);
$rsOpdDetail = mysql_query($query_rsOpdDetail, $smtlab_conn) or die(mysql_error());
$row_rsOpdDetail = mysql_fetch_assoc($rsOpdDetail);
$totalRows_rsOpdDetail = mysql_num_rows($rsOpdDetail);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsUC = "SELECT * FROM tbl_smt_uc ORDER BY ucName";
$rsUC = mysql_query($query_rsUC, $smtlab_conn) or die(mysql_error());
$row_rsUC = mysql_fetch_assoc($rsUC);
$totalRows_rsUC = mysql_num_rows($rsUC);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSurvey = "SELECT * FROM tbl_smt_survey WHERE srvyId NOT IN (2,6,7)";
$rsSurvey = mysql_query($query_rsSurvey, $smtlab_conn) or die(mysql_error());
$row_rsSurvey = mysql_fetch_assoc($rsSurvey);
$totalRows_rsTown = mysql_num_rows($rsSurvey);	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
<script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | Patient Update</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="shortcut.js" type="text/javascript"></script>
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">
function cmbChanged()
{
	document.frmMainMenu.action = location.href;
	document.frmMainMenu.submit();
}
function sltChanged()
{
	//alert(document.frm_Type.vstId.value);
	document.frm_Type.action = location.href;
	document.frm_Type.submit();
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
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
}
.style21 {font-family: Verdana, Arial, Helvetica, sans-serif}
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
    <td align="center"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td align="center"><form action="" method="post" name="frmReg" id="frmReg">
            <table id="box_table">
              <tr valign="baseline">
                <th colspan="4" align="center" valign="middle" nowrap="nowrap">Update Patient Information</th>
                </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Reg No.</th>
                <td><?php echo $row_rsPnt['pntId'];?>
                    <input type="hidden" name="pntId" value="<?php echo $row_rsPnt['pntId'];?>" /></td>
                <th align="center" valign="middle">Name</th>
                <td><input type="text" name="pntName" value="<?php echo $row_rsPnt['pntName'];?>" size="40" tabindex="2" /></td>
                </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Age</th>
                <td><?php
			$date1 = $row_rsPnt['pntDOB'];
			if($date1!="")
			{
				$date2 = date('Y-m-d');
				echo $ageYear = floor((time() - strtotime($date1)) / 31556926); echo " <strong>Yrs</strong> ";
				$lastDOB = date("Y-m-d", mktime(0,0,0, substr($date1,5,2), substr($date1,8,2), substr($date1,0,4)+$ageYear));
				$dayz = round(abs(strtotime($lastDOB) - strtotime($date2))/86400);
				echo $monthz = floor($dayz / 30); echo " <strong>Mon</strong> ";
				echo $remainingDayz = $dayz - ($monthz*30); echo " <strong>Day</strong> ";
	   		}
	   ?>                </td>
                <th align="center" valign="middle">Gender</th>
                <td><select name="pntGender" tabindex="6">
                    <option value="M" <?php if($row_rsPnt['pntGender']=='M') {echo "SELECTED";} ?>>Male</option>
                    <option value="F" <?php if($row_rsPnt['pntGender']=='F') {echo "SELECTED";} ?>>Female</option>
                </select></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle">Contact No</th>
                <td><input type="text" name="pntContactNo" value="<?php echo $row_rsPnt['pntContactNo'];?>" size="40" tabindex="7" /></td>
                <th align="center" valign="middle">Contact No2</th>
                <td><input type="text" name="pntContactNo2" value="<?php echo $row_rsPnt['pntContactNo2'];?>" size="40" tabindex="7" /></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle">Address</th>
                <td colspan="3" valign="middle"><textarea name="pntAddress" cols="65" rows="1" id="pntAddress" tabindex="8"><?php echo $row_rsPnt['pntAddress'];?></textarea></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Sources</th>
                <td valign="middle"><select name="srvyId" tabindex="10">
                    <?php
				do {  
					?>
                    <option value="<?php echo $row_rsSurvey['srvyId'];?>" <?php if($row_rsPnt['srvyId']==$row_rsSurvey['srvyId']) echo "selected=selected";?>> <?php echo $row_rsSurvey['srvyName'];?></option>
                    <?php
				} while ($row_rsSurvey = mysql_fetch_assoc($rsSurvey));
					$rows = mysql_num_rows($rsSurvey);
					if($rows > 0) {
					mysql_data_seek($rsSurvey, 0);
					$row_rsSurvey = mysql_fetch_assoc($rsSurvey);
				}
				?>
                </select></td>
                <th align="center" valign="middle">Next of KIN </th>
                <td><input type="text" name="pntNoK" value="<?php echo $row_rsPnt['pntNoK'];?>" size="40" tabindex="7" /></td>
              </tr>

              <tr valign="baseline">
                <th colspan="4" align="center"><input type="submit" id="submit" value="Update Record" tabindex="10" /></th>
                </tr>
            </table>
          <input type="hidden" name="MM_insert" value="frmReg" />
            <br />
        </form></td>
        </tr>
      
    </table>
      </td>
    </tr>
<?php
if($totalRows_rsOpdDetail > 0)
{
?>  
  
<?php
}
?>
</table>

</div>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <?php
  if($usrId == 1)
  {
  ?>
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <?php
  }
  ?>
</table>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
