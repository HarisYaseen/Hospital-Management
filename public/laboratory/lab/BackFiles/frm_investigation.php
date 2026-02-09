<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 


if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];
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
    // Parse the strings into arrays. getNextFeeTimeNo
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




$MM_restrictGoTo = "home.php";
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
	default:		die('This user group has no prviliages at this time');
}

//initialize the session
if (!isset($_SESSION)) {
  session_start();
}

// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
  //to fully log out a visitor we need to clear the session varialbles
  $_SESSION['MM_Username'] = NULL;
  $_SESSION['MM_UserGroup'] = NULL;
  $_SESSION['PrevUrl'] = NULL;
  unset($_SESSION['MM_Username']);
  unset($_SESSION['MM_UserGroup']);
  unset($_SESSION['PrevUrl']);
	
  $logoutGoTo = "index.php";
  if ($logoutGoTo) {
    header("Location: $logoutGoTo");
    exit;
  }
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


if (isset($_POST['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
}
if (isset($_GET['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsOrgId = "SELECT orgId FROM tbl_smt_visit WHERE vstId = $vstId";
	$rsOrgId = mysql_query($query_rsOrgId, $smtlab_conn) or die(mysql_error());
	$row_rsOrgId = mysql_fetch_assoc($rsOrgId);
	$totalRows_rsOrgId = mysql_num_rows($rsOrgId);
	$orgId = $row_rsOrgId['orgId'];

/*mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOrg = sprintf("
		SELECT orgId   
		FROM tbl_smt_patient, tbl_smt_visit
		WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId  
		AND vstId = %s", $vstId);
$rsOrg = mysql_query($query_rsOrg, $smtlab_conn) or die(mysql_error());
$row_rsOrg = mysql_fetch_assoc($rsOrg);
$totalRows_rsOrg  = mysql_num_rows($rsOrg);
$forgId = $row_rsOrg['orgId'];*/

function getTstFee($tId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsTestFee = sprintf("
			SELECT tstPrice   
			FROM tbl_smt_testlookup  
			WHERE tstId = %s", $tId);
	$rsTestFee = mysql_query($query_rsTestFee, $smtlab_conn) or die(mysql_error());
	$row_rsTestFee = mysql_fetch_assoc($rsTestFee);
	return $row_rsTestFee['tstPrice'];
}

function tst_Group($tId)
{
	global $database_smtlab_conn, $smtlab_conn, $testIdz;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsTestGroup = sprintf("
			SELECT tstId, tstIsGroup, tstListNo   
			FROM tbl_smt_testlookup  
			WHERE tstGrpId = %s", $tId);
	$rsTestGroup = mysql_query($query_rsTestGroup, $smtlab_conn) or die(mysql_error());
	$row_rsTestGroup = mysql_fetch_assoc($rsTestGroup);
	$totalRows_rsTestGroup  = mysql_num_rows($rsTestGroup);

	if($totalRows_rsTestGroup > 0)
	{
		if(count($testIdz)>0) { $i=count($testIdz)+1;} else {$i=0;}
		$j=0;
		do
		{
			if($row_rsTestGroup['tstIsGroup']==1)
			{
				$testGrpIdz[$j] = $row_rsTestGroup['tstId'];				
				$j++;
			}
			$testIdz[$i] = $row_rsTestGroup['tstId'];			
			$i++;
		} 
		while($row_rsTestGroup = mysql_fetch_assoc($rsTestGroup));
	}	

	for($c=0;$c<count($testGrpIdz);$c++)
	{
		tst_Group($testGrpIdz[$c]);
	}
	//return implode($testIdz,',');
	if(count($testIdz)>0)
	{
		$f = 0;
		foreach($testIdz as $val)
		{
			$testIdzz[$f] = $val;
			$f++;
		}
	}
	return $testIdzz;		
}

function getFee($Id, $colIdName, $colName, $tblName)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFee = "
			SELECT " . $colName . " AS Fee     
			FROM " . $tblName . " 
			WHERE " . $colIdName . " = " . $Id;
	$rsFee = mysql_query($query_rsFee, $smtlab_conn) or die(mysql_error());
	$row_rsFee = mysql_fetch_assoc($rsFee);
	return $row_rsFee['Fee'];
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_Test"))
{
	if (isset($_POST['sltVisitTests'])) 
	{
		 $sltVisitTests = (get_magic_quotes_gpc()) ? $_POST['sltVisitTests'] : addslashes($_POST['sltVisitTests']);
	}

	if (isset($_POST['vstId'])) 
	{
		$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}


//////////////// For Test
		$query_rsTestsPrev = 
			"SELECT tbl_smt_testlookup.tstId 
			FROM tbl_smt_lab, tbl_smt_labtest, tbl_smt_visit, tbl_smt_testlookup  
			WHERE tbl_smt_visit.vstId = tbl_smt_lab.vstId  
			AND tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
			AND tbl_smt_lab.labId = tbl_smt_labtest.labId 
			AND tstIsShow = 1
			AND feeId <> 0
			AND  tbl_smt_visit.vstId = $vstId";
			$rsTestsPrev = mysql_query($query_rsTestsPrev, $smtlab_conn) or die(mysql_error());
			$row_rsTestsPrev = mysql_fetch_assoc($rsTestsPrev);
			$totalRows_rsTestsPrev = mysql_num_rows($rsTestsPrev);
			
			
			if($totalRows_rsTestsPrev>0)
			{
				do
				{
					$TestsDone[]=$row_rsTestsPrev['tstId'];
				}while($row_rsTestsPrev = mysql_fetch_assoc($rsTestsPrev));
				
				$tempTests = $sltVisitTests;			
				$temp_limit = count($tempTests);

				unset($sltVisitTests);			

				for($i=0;$i<count($TestsDone);$i++)
				{
					for($j=0;$j<$temp_limit;$j++)
					{
						if($TestsDone[$i]==$tempTests[$j])
						{
							unset($tempTests[$j]);
							break;
						}
					}
				}

				$i=0;
				if(count($tempTests)>0)
				{
					foreach ($tempTests as $val) 
					{
						$sltVisitTests[$i] = $val;
						$i++;
					}
				}			
			}
///////////////

		$query_rsLabZero = 
				"SELECT labId FROM tbl_smt_lab WHERE labFeeDone = 0 AND vstId = $vstId";
			$rsLabZero = mysql_query($query_rsLabZero, $smtlab_conn) or die(mysql_error());
			$row_rsLabZero = mysql_fetch_assoc($rsLabZero);
			$totalRows_rsLabZero = mysql_num_rows($rsLabZero);
			
			if($totalRows_rsLabZero>0) $labId = $row_rsLabZero['labId'];
				else $labId = 0;
			
		$query_rsLabDel = "DELETE FROM tbl_smt_lab WHERE labId = $labId";
		$delLab   = mysql_query($query_rsLabDel, $smtlab_conn) or die(mysql_error());
		
		$query_rsLabTestDel = "DELETE FROM tbl_smt_labtest WHERE labId = $labId";
		$delLabTest   = mysql_query($query_rsLabTestDel, $smtlab_conn) or die(mysql_error());

	//////////////////////////////////////////////////////////////////////////////////////
	if(count($sltVisitTests)>0)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);		
		$insertLab = sprintf("
		INSERT INTO tbl_smt_lab (labDateIn, vstId)
		VALUES(now(), %s)", $vstId);
		$Result6 = mysql_query($insertLab, $smtlab_conn) or die(mysql_error());
		$labId = mysql_insert_id();
	
		for($j = 0; $j < count($sltVisitTests); $j++)
		{
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
			$query_IsLabPresent = "SELECT tstId FROM tbl_smt_labtest WHERE labId = " . $labId . " AND tstId = " . $sltVisitTests[$j] . "";
			$IsLabPresent = mysql_query($query_IsLabPresent, $smtlab_conn) or die(mysql_error());
			$row_IsLabPresent = mysql_fetch_assoc($IsLabPresent);
			$totalRows_IsLabPresent = mysql_num_rows($IsLabPresent);
			
			if($totalRows_IsLabPresent<1)
			{
				$labtPrice = getTstFee($sltVisitTests[$j]);	
				$insertLabTest = sprintf("
						INSERT INTO tbl_smt_labtest (tstId, labtPrice, labId)
						VALUES(%s, %s, %s)", $sltVisitTests[$j], $labtPrice, $labId);
						mysql_select_db($database_smtlab_conn, $smtlab_conn);
				$Result4 = mysql_query($insertLabTest, $smtlab_conn) or die(mysql_error());		
					unset($testIdz);
				$t_Idz = tst_Group($sltVisitTests[$j]);
		
				for($f = 0; $f < count($t_Idz); $f++)
				{
					$insertLabTestDetail = sprintf("
					INSERT INTO tbl_smt_labtest (tstId, labtPrice, labId)
					VALUES(%s, 0, %s)", $t_Idz[$f], $labId);
					mysql_select_db($database_smtlab_conn, $smtlab_conn);
					$Result4 = mysql_query($insertLabTestDetail, $smtlab_conn) or die(mysql_error());
				}
			}
		}
	
	}	

}

/*if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_Ultrasound"))
{
	if (isset($_POST['sltVisitUltrasound'])) 
	{
		$sltVisitUltrasound = (get_magic_quotes_gpc()) ? $_POST['sltVisitUltrasound'] : addslashes($_POST['sltVisitUltrasound']);
	}

	if (isset($_POST['vstId'])) 
	{
		$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
//////////////// For Ultrasound
			$query_rsUltrasoundPrev = 
			"SELECT ulId FROM tbl_smt_ultrasound WHERE vstId = $vstId";
			$rsUltrasoundPrev = mysql_query($query_rsUltrasoundPrev, $smtlab_conn) or die(mysql_error());
			$row_rsUltrasoundPrev = mysql_fetch_assoc($rsUltrasoundPrev);
			$totalRows_rsUltrasoundPrev = mysql_num_rows($rsUltrasoundPrev);
			if($totalRows_rsUltrasoundPrev>0)
			{
				do
				{
					$UltrasoundDone[]=$row_rsUltrasoundPrev['ulId'];
				}while($row_rsUltrasoundPrev = mysql_fetch_assoc($rsUltrasoundPrev));
				
				$tempUltrasound = $sltVisitUltrasound;			
				$temp_limit = count($tempUltrasound);

				unset($sltVisitUltrasound);			

				for($i=0;$i<count($UltrasoundDone);$i++)
				{
					for($j=0;$j<$temp_limit;$j++)
					{
						if($UltrasoundDone[$i]==$tempUltrasound[$j])
						{
							unset($tempUltrasound[$j]);
							break;
						}
					}
				}

				$i=0;
				if(count($tempUltrasound)>0)
				{
					foreach ($tempUltrasound as $val) 
					{
						$sltVisitUltrasound[$i] = $val;
						$i++;
					}			
				}
			}
///////////////	

	mysql_select_db($database_smtlab_conn, $smtlab_conn);		
	$deleteLabTest = "DELETE FROM tbl_smt_ultrasound WHERE feeId = 0";
	$Result5 = mysql_query($deleteLabTest, $smtlab_conn) or die(mysql_error());
	//print_r($sltVisitUltrasound);

	for($j = 0; $j < count($sltVisitUltrasound); $j++)
	{
		$Ultrasound_Price = getFee($sltVisitUltrasound[$j], "ulId", "ulPrice", "tbl_smt_ultrasoundlookup");	
		$insertUltrasound = sprintf("
				INSERT INTO tbl_smt_ultrasound (ulId, usDateIn, usFee, vstId)
				VALUES(%s, now(), %s, %s)", $sltVisitUltrasound[$j], $Ultrasound_Price, $vstId);
				mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result4 = mysql_query($insertUltrasound, $smtlab_conn) or die(mysql_error());		
	}
}	*/

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_Procedure"))
{
	if (isset($_POST['sltVisitProcedure'])) 
	{
		$sltVisitProcedure = (get_magic_quotes_gpc()) ? $_POST['sltVisitProcedure'] : addslashes($_POST['sltVisitProcedure']);
	}

	if (isset($_POST['vstId'])) 
	{
		$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
//////////////// For Procedure
			$query_rsProcedurePrev = 
			"SELECT plId FROM tbl_smt_procedure WHERE vstId = $vstId";
			$rsProcedurePrev = mysql_query($query_rsProcedurePrev, $smtlab_conn) or die(mysql_error());
			$row_rsProcedurePrev = mysql_fetch_assoc($rsProcedurePrev);
			$totalRows_rsProcedurePrev = mysql_num_rows($rsProcedurePrev);
			if($totalRows_rsProcedurePrev>0)
			{
				do
				{
					$ProcedureDone[]=$row_rsProcedurePrev['plId'];
				}while($row_rsProcedurePrev = mysql_fetch_assoc($rsProcedurePrev));
				
				$tempProcedure = $sltVisitProcedure;			
				$temp_limit = count($tempProcedure);

				unset($sltVisitProcedure);			

				for($i=0;$i<count($ProcedureDone);$i++)
				{
					for($j=0;$j<$temp_limit;$j++)
					{
						if($ProcedureDone[$i]==$tempProcedure[$j])
						{
							unset($tempProcedure[$j]);
							break;
						}
					}
				}

				$i=0;
				if(count($tempProcedure)>0)
				{
					foreach ($tempProcedure as $val) 
					{
						$sltVisitProcedure[$i] = $val;
						$i++;
					}			
				}
			}
///////////////		

	mysql_select_db($database_smtlab_conn, $smtlab_conn);		
	$deleteLabTest = "DELETE FROM tbl_smt_procedure WHERE feeId = 0";
	$Result5 = mysql_query($deleteLabTest, $smtlab_conn) or die(mysql_error());
	//print_r($sltVisitProcedure);

	for($j = 0; $j < count($sltVisitProcedure); $j++)
	{
		$Procedure_Price = getFee($sltVisitProcedure[$j], "plId", "plPrice", "tbl_smt_procedurelookup");	
		$insertProcedure = sprintf("
				INSERT INTO tbl_smt_procedure (plId, prcDateIn, prcFee, vstId)
				VALUES(%s, now(), %s, %s)", $sltVisitProcedure[$j], $Procedure_Price, $vstId);
				mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result4 = mysql_query($insertProcedure, $smtlab_conn) or die(mysql_error());		
	}
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmLabFee")) 
{
	if (isset($_POST['vstId'])) {
		$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	if (isset($_POST['labTotalFee'])) {
		$labTotalFee = (get_magic_quotes_gpc()) ? $_POST['labTotalFee'] : addslashes($_POST['labTotalFee']);
	}
	
	$feeTimeNo = getNextFeeTimeNo($vstId);

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFeeCheck = "SELECT sum(labtPrice) AS labTotalFee, tbl_smt_labtest.labId FROM tbl_smt_labtest, tbl_smt_lab WHERE tbl_smt_labtest.labId = tbl_smt_lab.labId AND feeId = 0 AND vstId = $vstId GROUP BY tbl_smt_labtest.labId";
	$rsFeeCheck = mysql_query($query_rsFeeCheck, $smtlab_conn) or die(mysql_error());
	$row_rsFeeCheck = mysql_fetch_assoc($rsFeeCheck);
 	$totalRows_rsFeeCheck = mysql_num_rows($rsFeeCheck);
	
	if($totalRows_rsFeeCheck>0)
	{
				$insertLabFee = sprintf("
				INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, usrId, forgId)
				VALUES(%s, 4, %s, now(), 1, %s, %s, %s)", $row_rsFeeCheck['labTotalFee'], $feeTimeNo, $vstId, $usrId, $orgId);
				mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertLabFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
			
		updateVisitAccount($vstId, $row_rsFeeCheck['labTotalFee']); //Updating VisitAmount

				$updateLab = sprintf("
			UPDATE tbl_smt_lab
			SET labFeeDone = 1   		    
			WHERE labId = %s",
				GetSQLValueString($row_rsFeeCheck['labId'], "int"));
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result11 = mysql_query($updateLab, $smtlab_conn) or die(mysql_error());	
		
		$updateLabTest = sprintf("
			UPDATE tbl_smt_labtest
			SET feeId = %s   		    
			WHERE labId = %s",
				GetSQLValueString($feeId, "int"),
				GetSQLValueString($row_rsFeeCheck['labId'], "int"));
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updateLabTest, $smtlab_conn) or die(mysql_error());		
	}	
}

/*if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmUltrasoundFee")) 
{
	if (isset($_POST['vstId'])) {
		$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	if (isset($_POST['UltrasoundTotalFee'])) {
		$UltrasoundTotalFee = (get_magic_quotes_gpc()) ? $_POST['UltrasoundTotalFee'] : addslashes($_POST['UltrasoundTotalFee']);
	}
	
	$feeTimeNo = getNextFeeTimeNo($vstId);

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFeeCheck = "SELECT sum(usFee) AS UltrasoundTotalFee FROM tbl_smt_ultrasound WHERE feeId = 0 AND vstId = $vstId";
	$rsFeeCheck = mysql_query($query_rsFeeCheck, $smtlab_conn) or die(mysql_error());
	$row_rsFeeCheck = mysql_fetch_assoc($rsFeeCheck);
 	$totalRows_rsFeeCheck = mysql_num_rows($rsFeeCheck);
	
	if($totalRows_rsFeeCheck>0)
	{	
		$insertPrcdrFee = sprintf("INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, usrId)
				VALUES(%s, 5, %s, now(), 1, %s, %s)", $row_rsFeeCheck['UltrasoundTotalFee'], $feeTimeNo, $vstId, $usrId);				
				mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertPrcdrFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		updateVisitAccount($vstId, $row_rsFeeCheck['UltrasoundTotalFee']); //Updating VisitAmount
		
		$updatePrcdr = sprintf("
			UPDATE tbl_smt_ultrasound 
			SET feeId = %s   		    
			WHERE vstId = %s 
			AND feeId = 0",
				GetSQLValueString($feeId, "int"),
				GetSQLValueString($vstId, "int"));
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updatePrcdr, $smtlab_conn) or die(mysql_error());			
	}	
}*/

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmPrcdrFee")) 
{
	if (isset($_POST['vstId'])) {
		$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	if (isset($_POST['PrcdrTotalFee'])) {
		$PrcdrTotalFee = (get_magic_quotes_gpc()) ? $_POST['PrcdrTotalFee'] : addslashes($_POST['PrcdrTotalFee']);
	}
	
	$feeTimeNo = getNextFeeTimeNo($vstId);

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFeeCheck = "SELECT sum(prcFee) AS PrcdrTotalFee FROM tbl_smt_procedure WHERE feeId = 0 AND vstId = $vstId";
	$rsFeeCheck = mysql_query($query_rsFeeCheck, $smtlab_conn) or die(mysql_error());
	$row_rsFeeCheck = mysql_fetch_assoc($rsFeeCheck);
 	$totalRows_rsFeeCheck = mysql_num_rows($rsFeeCheck);
	
	if($totalRows_rsFeeCheck>0)
	{	
		$insertPrcdrFee = sprintf("INSERT INTO tbl_smt_fees (feeFee, ftlId, feeTimeNo, feeDate, feeIsDebit, vstId, usrId, forgId)
				VALUES(%s, 6, %s, now(), 1, %s, %s, %s)", $row_rsFeeCheck['PrcdrTotalFee'], $feeTimeNo, $vstId, $usrId, $orgId);				
				mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result = mysql_query($insertPrcdrFee, $smtlab_conn) or die(mysql_error());	
		$feeId = mysql_insert_id();
		
		updateVisitAccount($vstId, $row_rsFeeCheck['PrcdrTotalFee']); //Updating VisitAmount
		
		$updatePrcdr = sprintf("
			UPDATE tbl_smt_procedure 
			SET feeId = %s   		    
			WHERE vstId = %s 
			AND feeId = 0",
				GetSQLValueString($feeId, "int"),
				GetSQLValueString($vstId, "int"));
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updatePrcdr, $smtlab_conn) or die(mysql_error());			
	}	
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsProcedure = "SELECT * FROM tbl_smt_procedurelookup order by plName";
$rsProcedure = mysql_query($query_rsProcedure, $smtlab_conn) or die(mysql_error());
$row_rsProcedure = mysql_fetch_assoc($rsProcedure);
$totalRows_rsProcedure = mysql_num_rows($rsProcedure);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSelectedProcedure = "SELECT * FROM tbl_smt_procedure, tbl_smt_visit, tbl_smt_procedurelookup  WHERE tbl_smt_procedure.vstId = tbl_smt_visit.vstId  AND tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId AND  tbl_smt_visit.vstId = $vstId";
$rsSelectedProcedure = mysql_query($query_rsSelectedProcedure, $smtlab_conn) or die(mysql_error());
$row_rsSelectedProcedure = mysql_fetch_assoc($rsSelectedProcedure);
$totalRows_rsSelectedProcedure = mysql_num_rows($rsSelectedProcedure);

/*mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsUS = "SELECT * FROM tbl_smt_ultrasoundlookup order by ulName";
$rsUS = mysql_query($query_rsUS, $smtlab_conn) or die(mysql_error());
$row_rsUS = mysql_fetch_assoc($rsUS);
$totalRows_rsUS = mysql_num_rows($rsUS);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSelectedUS = "SELECT * FROM tbl_smt_ultrasound, tbl_smt_visit, tbl_smt_ultrasoundlookup  WHERE tbl_smt_visit.vstId = tbl_smt_ultrasound.vstId  AND tbl_smt_ultrasoundlookup.ulId = tbl_smt_ultrasound.ulId AND  tbl_smt_visit.vstId = $vstId";
$rsSelectedUS = mysql_query($query_rsSelectedUS, $smtlab_conn) or die(mysql_error());
$row_rsSelectedUS = mysql_fetch_assoc($rsSelectedUS);
$totalRows_rsSelectedUS = mysql_num_rows($rsSelectedUS);*/

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTests = "SELECT * FROM tbl_smt_testlookup WHERE tstIsShow = 1 order by tstName";
$rsTests = mysql_query($query_rsTests, $smtlab_conn) or die(mysql_error());
$row_rsTests = mysql_fetch_assoc($rsTests);
$totalRows_rsTests = mysql_num_rows($rsTests);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSelectedTests = "SELECT * FROM tbl_smt_lab, tbl_smt_labtest, tbl_smt_visit, tbl_smt_testlookup  
WHERE tbl_smt_visit.vstId = tbl_smt_lab.vstId  
AND tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
AND tbl_smt_lab.labId = tbl_smt_labtest.labId 
AND tstIsShow = 1 
AND  tbl_smt_visit.vstId = $vstId
ORDER BY tstName";
$rsSelectedTests = mysql_query($query_rsSelectedTests, $smtlab_conn) or die(mysql_error());
$row_rsSelectedTests = mysql_fetch_assoc($rsSelectedTests);
$totalRows_rsSelectedTests = mysql_num_rows($rsSelectedTests);


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPatient = "SELECT * FROM tbl_smt_patient, tbl_smt_visit WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId AND vstId = $vstId";
$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsFee = "SELECT sum(feeFee) AS totalFee FROM tbl_smt_fees where vstId = $vstId";
$rsFee = mysql_query($query_rsFee, $smtlab_conn) or die(mysql_error());
$row_rsFee = mysql_fetch_assoc($rsFee);
$totalRows_rsFee = mysql_num_rows($rsFee);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOPDFee = "SELECT feeFee,ftlId FROM tbl_smt_fees where vstId = $vstId AND ftlId IN (1,2)";
$rsOPDFee = mysql_query($query_rsOPDFee, $smtlab_conn) or die(mysql_error());
$row_rsOPDFee = mysql_fetch_assoc($rsOPDFee);
$totalRows_rsOPDFee = mysql_num_rows($rsOPDFee);
?>
<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
<title>SMARTHealth | Investigation</title>
<script language="javascript" type="text/javascript">



function testTransfer(tlFrom, tlTo)
{
	t = tlTo.options.length;
	for(f = 0; f < tlFrom.options.length; f++)
	{
	//	if(tlFrom.options[f].selected && !(tlContainsOpt(tlTo, tlFrom.options[f].value)))
		if(tlFrom.options[f].selected)
		{
			tlTo[t] = new Option(tlFrom.options[f].text, tlFrom.options[f].value);
			t++;
//			cmbFrom.options[f].selected = false;
		}
	}
}

function tlContainsOpt(tl, optValue)
{
	for(i = 0; i < tl.options.length; i++)
	{
		if(tl.options[i].value == optValue)
		{
			return true;
		}
	}
	return false;
}

function tlDel(tlFrom)
{
	for(f = 0; f < tlFrom.options.length; f++)
	{
		if(tlFrom.options[f].selected)
		{
			tlFrom.options[f] = null;
			f--;
		}
	}
}

function makeForSubmit(tl)
{
	for(i = 0; i < tl.length; i++)
	{
		tl.options[i].selected = true;	
//		alert(cmb.options[i]);		
	} 
	tl.name = tl.name + "[]";
}

function onSubmit()
{
	makeForSubmit(document.frm_Test.sltVisitTests);
	//makeForSubmit(document.frm_Ultrasound.sltVisitUltrasound);
	makeForSubmit(document.frm_Procedure.sltVisitProcedure);
	return true;
}

//-->
</script>

<style type="text/css">
<!--
body {
	background-image: url(images/bg.png);
}
.style17 {color: #FFFFFF; font-weight: bold; }
.style18 {color: #FFFFFF}
.style32 {color: #000000; font-size: 16px; font-family:Arial; }
.style45 {color: #F0F0F0; font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; }
.style48 {
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size: 12px;
}
.style50 {color: #000000; font-size: 12px; font-family: Verdana, Arial, Helvetica, sans-serif; }
.style53 {
	color: #FFFFFF;
	font-size: 12px;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-weight: bold;
}
.style55 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; }
.style56 {
	color: #000000;
	font-weight: bold;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.style58 {
	color: #FFFFFF;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.style60 {font-size: 12px}
.style66 {color: #FFFFFF; font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; }
-->
</style>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>

<body>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="80%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
      <tr>
        <th width="15%" align="center" >MRNo</th>
        <th width="23%" align="center" >Name</th>
        <th width="14%" align="center" >Age</th>
        <th width="16%" align="center" >Gender</th>
        <th width="18%" align="center" >Registration Date</th>
        <th width="14%" align="center" >Total Expenses</th>
      </tr>
      <tr>
        <td align="center" ><?php  echo $row_rsPatient['pntId'];?></span></td>
        <td align="center" ><?php  echo strtoupper($row_rsPatient['pntName']);?></span></td>
        <td align="center" >
          <?php 
				$totalAge = "";
				$ag = $row_rsPatient['pntAge'];
				$mnth = $row_rsPatient['pntMon'];
				$dys = $row_rsPatient['pntDay']; 
				if($ag!=0)
				{
					$totalAge .= $ag . "<font size=1>Yr</font> ";
				}
				if($mnth!=0)
				{
					$totalAge .= $mnth . "<font size=1>Mth</font> ";
				}
				if($dys!=0)
				{
					$totalAge .= $dys . "<font size=1>Day</font>";
				}
				echo $totalAge;
			?>
        </span></td>
        <td align="center" ><?php  echo strtoupper($row_rsPatient['pntGender']);?></span></td>
        <td align="center" nowrap="nowrap"><?php  echo $row_rsPatient['pntRegDate'];?></span></td>
        <td align="center"><?php  echo $row_rsFee['totalFee'];?></td>
      </tr>
    </table>    </td>
  </tr>
  <tr>
    <td valign="top"><table width="100%" border="0" align="center">
      <tr>
        <td width="15%" valign="top"><form id="frm_Test" name="frm_Test" method="post" action="">
            <table border="1" align="left" cellpadding="3" cellspacing="1" bgcolor="#6296CA" id="box_table">
              <tr>
                <th colspan="3" align="center" valign="middle">LAB - TESTS</th>
              </tr>
              <tr>
                <td rowspan="2" align="center" bgcolor="#E1EBF4"><select name="sltTests" size="20" multiple="multiple" id="sltTests" style=" background-color:#D9F2D9; ">
                    <?php do {  ?>
                    <option value="<?php echo $row_rsTests['tstId']?>" title="<?php echo $row_rsTests['tlPrice']?>"> <?php echo $row_rsTests['tstName'];?> </option>
                    <?php
} while ($row_rsTests = mysql_fetch_assoc($rsTests));
  $rows = mysql_num_rows($rsTests);
  
  if($rows > 0) {
      mysql_data_seek($rsTests, 0);
	  $row_rsTests = mysql_fetch_assoc($rsTests);
  }
?>
                </select></td>
                <td align="center" bgcolor="#E1EBF4"><input name="btnAddTest" type="button" id="btnAddTest" value="&gt;" 
							onclick="testTransfer(document.frm_Test.sltTests, document.frm_Test.sltVisitTests);" style="font-size:20px;"/></td>
                <td rowspan="2" align="center" bgcolor="#E1EBF4"><select name="sltVisitTests" size="20" multiple="multiple" id="sltVisitTests" style="background-color:#D9F2D9;">
                    <?php
if($totalRows_rsSelectedTests>0)
{
do {  
?>
                    <option value="<?php echo $row_rsSelectedTests['tstId']?>"><?php echo $row_rsSelectedTests['tstName']?></option>
                    <?php
} while ($row_rsSelectedTests = mysql_fetch_assoc($rsSelectedTests));
  $rows = mysql_num_rows($rsSelectedTests);
  if($rows > 0) {
      mysql_data_seek($rsSelectedTests, 0);
	  $row_rsSelectedTests = mysql_fetch_assoc($rsSelectedTests);
  }
}
?>
                </select></td>
              </tr>
              <tr>
                <td align="center" bgcolor="#E1EBF4"><input name="btnRmvTest" type="button" id="btnRmvTest" value="&lt;" 
							onclick="tlDel(document.frm_Test.sltVisitTests);" style="font-size:20px;"/></td>
              </tr>
              <tr>
                <th colspan="3" align="center"><input name="btn_Tests" type="submit" id="btn_Tests" value="SAVE TESTS"  onclick="onSubmit();" />
                    <input type="hidden" name="MM_insert" value="frm_Test" />
                    <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />                </th>
              </tr>
            </table>
        </form></td>
        <td width="3%" align="center" valign="top">&nbsp;</td>
        <td width="3%" align="center" valign="top">&nbsp;</td>
        <td width="17%" valign="top"><form id="frm_Procedure" name="frm_Procedure" method="post" action="">
            <table border="1" align="left" cellpadding="3" cellspacing="1" bgcolor="#6296CA" id="box_table">
              <tr>
                <th colspan="3" align="center" valign="middle" bgcolor="#6296CA">PROCEDURE</th>
              </tr>
              <tr>
                <td rowspan="2" align="center" bgcolor="#E1EBF4"><select name="sltProcedure" size="20" multiple="multiple" id="sltProcedure" style=" background-color:#D9F2D9; ">
                    <?php do {  ?>
                    <option value="<?php echo $row_rsProcedure['plId']?>" tiule="<?php echo $row_rsProcedure['plPrice']?>"> <?php echo $row_rsProcedure['plName'];?> </option>
                    <?php
} while ($row_rsProcedure = mysql_fetch_assoc($rsProcedure));
  $rows = mysql_num_rows($rsProcedure);
  
  if($rows > 0) {
      mysql_data_seek($rsProcedure, 0);
	  $row_rsProcedure = mysql_fetch_assoc($rsProcedure);
  }
?>
                  </select>                </td>
                <td align="center" bgcolor="#E1EBF4"><input name="btnAddProcedure" type="button" id="btnAddProcedure" value="&gt;" 
							onclick="testTransfer(document.frm_Procedure.sltProcedure, document.frm_Procedure.sltVisitProcedure);" style="font-size:20px;"/></td>
                <td rowspan="2" align="center" bgcolor="#E1EBF4"><select name="sltVisitProcedure" size="20" multiple="multiple" id="sltVisitProcedure" style="background-color:#D9F2D9;">
                    <?php
if($totalRows_rsSelectedProcedure>0)
{
do {  
?>
                    <option value="<?php echo $row_rsSelectedProcedure['plId']?>"><?php echo $row_rsSelectedProcedure['plName']?></option>
                    <?php
} while ($row_rsSelectedProcedure = mysql_fetch_assoc($rsSelectedProcedure));
  $rows = mysql_num_rows($rsSelectedProcedure);
  if($rows > 0) {
      mysql_data_seek($rsSelectedProcedure, 0);
	  $row_rsSelectedProcedure = mysql_fetch_assoc($rsSelectedProcedure);
  }
}
?>
                </select></td>
              </tr>
              <tr>
                <td align="center" bgcolor="#E1EBF4"><input name="btnRmvProcedure" type="button" id="btnRmvProcedure" value="&lt;" 
							onclick="tlDel(document.frm_Procedure.sltVisitProcedure);" style="font-size:20px;"/></td>
              </tr>
              <tr>
                <th colspan="3" align="center" bgcolor="#6296CA"><input name="btn_Procedure" type="submit" id="btn_Procedure" value="Save Procedure"  onclick="onSubmit();" />
                    <input type="hidden" name="MM_insert" value="frm_Procedure" />
                    <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />                </th>
              </tr>
            </table>
        </form></td>
        <td width="4%" align="center" valign="top">&nbsp;</td>
        <td width="58%" align="center" valign="top"><table width="250" border="0" align="right">
            <tr>
              <td rowspan="3" valign="top" bgcolor="#333333"><br />
                  <table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#000000" id="box_table">
                    <tr>
                      <th>&nbsp;</th>
                      <th>Test</span></th>
                      <th width="20%" align="center">Price</th>
                    </tr>
                    <?php 
	  $subtotalLab = 0;

	  do { ?>
                    <tr>
                      <td align="center" bgcolor="#FFFFFF"><span class="style55">
                        <?php if($row_rsSelectedTests['feeId']==0){echo "<img src=images/notdone.jpg>";} else {echo "<img src=images/done.jpg>";}?>
                      </span></td>
                      <td bgcolor="#FFFFFF"><span class="style55"><?php echo $row_rsSelectedTests['tstName']; ?></span></td>
                      <td width="20%" align="right" bgcolor="#FFFFFF"><span class="style55"><?php echo $row_rsSelectedTests['labtPrice']; ?></span></td>
                    </tr>
                    <?php 
	  $subtotalLab += $row_rsSelectedTests['labtPrice'];
	  } while ($row_rsSelectedTests = mysql_fetch_assoc($rsSelectedTests)); 
	  $grandtotal += $subtotalLab;
	  ?>
                    <tr>
                      <th colspan="2" align="right"><strong>Sub Total</strong></th>
                      <th width="20%" align="right"><strong><?php echo $subtotalLab; ?></strong></th>
                    </tr>
                  </table>
                  
                <br />
                  <table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#000000" id="box_table">
                    <tr>
                      <th>&nbsp;</th>
                      <th>Procedure</th>
                      <th width="20%" align="center">Price</th>
                    </tr>
                    <?php 
	  	  $subtotalPrcdr = 0;
	  do { ?>
                    <tr>
                      <td align="center" bgcolor="#FFFFFF"><span class="style55">
                        <?php if($row_rsSelectedProcedure['feeId']==0){echo "<img src=images/notdone.jpg>";} else {echo "<img src=images/done.jpg>";}?>
                      </span></td>
                      <td bgcolor="#FFFFFF"><span class="style55"><?php echo $row_rsSelectedProcedure['plName']; ?></span></td>
                      <td align="right" bgcolor="#FFFFFF"><span class="style55"><?php echo $row_rsSelectedProcedure['plPrice']; ?></span></td>
                    </tr>
                    <?php 
	  	  $subtotalPrcdr += $row_rsSelectedProcedure['plPrice'];
	  } while ($row_rsSelectedProcedure = mysql_fetch_assoc($rsSelectedProcedure)); 
	  	  $grandtotal += $subtotalPrcdr;
	  ?>
                    <tr>
                      <th colspan="2" align="right"><strong>Sub Total</strong></th>
                      <th width="20%" align="right"><strong><?php echo $subtotalPrcdr; ?></strong></th>
                    </tr>
                  </table>
                <br />
                  <table width="100%" border="0" cellpadding="2" cellspacing="1" bgcolor="#FFFFFF" id="box_table">
                    <tr>
                      <th align="right" nowrap="nowrap"><strong>GRAND TOTAL</strong></th>
                      <th width="20%" align="right"><strong><?php echo $grandtotal; ?></strong></th>
                    </tr>
                </table></td>
            </tr>
            <tr> </tr>
            <tr>            </tr>
        </table></td>
        </tr>
    </table></td>
  </tr>
  <tr>
    <td valign="top"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">

        <tr>
          <td align="center"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" bgcolor="#000000" id="box_table">
              <tr>
                <th align="center" valign="middle">Confirm Payment</span></th>
                <th align="center" valign="middle"><form action="" method="post" name="frmLabFee" class="style55" id="frmLabFee">
                  <input type="submit" name="Submit" value="Confirm LAB" />
                  <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
                  <input type="hidden" name="labTotalFee" value="<?php echo $subtotalLab;?>" />
                  <input type="hidden" name="MM_insert" value="frmLabFee" />
                  <a href="receipt_Print.php?vstId=<?php echo $vstId;?>&ftlId=4"><br />
                    </a>
                </form></th>
                <th align="center"><form action="" method="post" name="frmPrcdrFee" class="style55" id="frmPrcdrFee">
                    <input type="submit" name="Submit" value="Confirm Procedure" />
                    <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
                    <input type="hidden" name="PrcdrTotalFee" value="<?php echo $subtotalPrcdr;?>" />
                    <input type="hidden" name="MM_insert" value="frmPrcdrFee" />
                    <a href="receipt_Print.php?vstId=<?php echo $vstId;?>&ftlId=6"><br />
                    </a>
                </form></th>
              </tr>
              <tr>
                <td align="center" valign="middle">Print Single Reciept</td>
                <td align="center" valign="middle">
                  <?php
                  $rs = feeTimeNos($vstId, 4);
				
				  while($row_rs = mysql_fetch_assoc($rs))
				  {
				  ?>
                  <a href="smt_receipt.php?vstId=<?php echo $vstId;?>&amp;ftlId=4&feeTimeNo=<?php echo $row_rs['feeTimeNo'];?>">
                  <?php	
					echo "<font size=1>" . $row_rs['feeTimeNo'] . ")</font> [" . $row_rs['feeFee'] . "]";
				  	?>
                  </a>
                  <?php
				  echo " &nbsp;&nbsp;";
                  }
				  ?>
                  </span></td>
                <td align="center" bgcolor="#E1EBF4"><span class="style55">
                  <?php
                  $rs = feeTimeNos($vstId, 6);
				
				  while($row_rs = mysql_fetch_assoc($rs))
				  {
				  ?>
                  <a href="smt_receipt.php?vstId=<?php echo $vstId;?>&amp;ftlId=6&feeTimeNo=<?php echo $row_rs['feeTimeNo'];?>">
                  <?php	
					echo "<font size=1>" . $row_rs['feeTimeNo'] . ")</font> [" . $row_rs['feeFee'] . "]";
				  	?>
                  </a>
                  <?php
				  echo " &nbsp;&nbsp;";
                  }
				  ?>                
                </span></td>
              </tr>
              <tr>
                <th align="center" valign="middle">Print Overall Reciept</th>
                <td colspan="2" align="center" valign="middle" bgcolor="#6296CA"><a href="smt_receipt.php?vstId=<?php echo $vstId;?>&amp;ftlId=0" class="style55"><img src="images/reports.png" width="35" height="35" border="0" /></a></td>
              </tr>
          </table></td>
        </tr>
    </table></td>
  </tr>
</table>
</div>
</body>
</html>
<?php
mysql_free_result($rsSelectedTests);

mysql_free_result($rsPatient);

?>