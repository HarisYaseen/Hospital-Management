<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];

$a_tab = 1;
if (isset($_GET['a_tab'])) {
	$a_tab = (get_magic_quotes_gpc()) ? $_GET['a_tab'] : addslashes($_GET['a_tab']);
}
if (isset($_POST['a_tab'])) {
	$a_tab = (get_magic_quotes_gpc()) ? $_POST['a_tab'] : addslashes($_POST['a_tab']);
}

if (isset($_GET['pntId'])) {
	$pntId = (get_magic_quotes_gpc()) ? $_GET['pntId'] : addslashes($_GET['pntId']);
}
if (isset($_POST['pntId'])) {
	$pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
}

$vstId= "-1";
if (isset($_GET['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}
if (isset($_POST['vstId'])) {
	$vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
}
if (isset($_GET['ftlId'])) {
	$ftlId = (get_magic_quotes_gpc()) ? $_GET['ftlId'] : addslashes($_GET['ftlId']);
}
if (isset($_POST['ftlId'])) {
	$ftlId = (get_magic_quotes_gpc()) ? $_POST['ftlId'] : addslashes($_POST['ftlId']);
}

if (isset($_POST['docId'])) {
	$docId = (get_magic_quotes_gpc()) ? $_POST['docId'] : addslashes($_POST['docId']);
}


if (isset($_GET['opdId'])) {
	$opdId = (get_magic_quotes_gpc()) ? $_GET['opdId'] : addslashes($_GET['opdId']);
}
if (isset($_POST['opdId'])) {
	$opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
}


if($opdId=="")
{
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFindOPD = "SELECT opdId  
	FROM tbl_smt_opd, tbl_smt_visit 
	WHERE tbl_smt_opd.vstId = tbl_smt_visit.vstId  
	AND pntId = " . $pntId . " ORDER BY opdId DESC";
	$rsFindOPD = mysql_query($query_rsFindOPD, $smtlab_conn) or die(mysql_error());
	$row_rsFindOPD = mysql_fetch_assoc($rsFindOPD);
	$totalRows_rsFindOPD = mysql_num_rows($rsFindOPD);
	
	$opdId = $row_rsFindOPD['opdId'];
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

function split_Date_Year($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 2, 2); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-<br />' . $month1 . '-<br />' . $year1);
}


function mysql2table($date) 
{           
	$new = explode("-",$date);
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}

function getTestsResult($tsId,$vId) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsLabTest = "
			SELECT labtResult 
				FROM tbl_smt_lab, tbl_smt_labtest, tbl_smt_testlookup 
				WHERE tbl_smt_lab.labId = tbl_smt_labtest.labId  
				AND tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId   
				AND tbl_smt_testlookup.tstId = $tsId  
				AND tbl_smt_lab.vstId = $vId";
	$rsLabTest = mysql_query($query_rsLabTest, $smtlab_conn) or die(mysql_error());
	$row_rsLabTest = mysql_fetch_assoc($rsLabTest);
	$totalRows_rsLabTest = mysql_num_rows($rsLabTest);
	if($totalRows_rsLabTest>0) 
	{
		do
		{
			$ltResult .= $row_rsLabTest['labtResult'] . " | ";
		}while($row_rsLabTest = mysql_fetch_assoc($rsLabTest));
		return substr($ltResult,0,strlen($ltResult)-3);
	}
	else return "&nbsp;";
}

function getWeight($vId) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsOpdW = "
			SELECT opdhVweight 
				FROM tbl_smt_visit, tbl_smt_opd, tbl_smt_opd_history 
				WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId  
				AND tbl_smt_opd.opdId = tbl_smt_opd_history.opdId   
				AND tbl_smt_opd.vstId = $vId";
	$rsOpdW = mysql_query($query_rsOpdW, $smtlab_conn) or die(mysql_error());
	$row_rsOpdW = mysql_fetch_assoc($rsOpdW);
	$totalRows_rsOpdW = mysql_num_rows($rsOpdW);
	if($totalRows_rsOpdW>0) 
	{
		return $row_rsOpdW['opdhVweight'];
	}
	else return "&nbsp;";
}

function getBP($vId) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsOpdBP = "
			SELECT opdhVbp 
				FROM tbl_smt_visit, tbl_smt_opd, tbl_smt_opd_history 
				WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId  
				AND tbl_smt_opd.opdId = tbl_smt_opd_history.opdId   
				AND tbl_smt_opd.vstId = $vId";
	$rsOpdBP = mysql_query($query_rsOpdBP, $smtlab_conn) or die(mysql_error());
	$row_rsOpdBP = mysql_fetch_assoc($rsOpdBP);
	$totalRows_rsOpdBP = mysql_num_rows($rsOpdBP);
	if($totalRows_rsOpdBP>0) 
	{
		return $row_rsOpdBP['opdhVbp'];
	}
	else return "&nbsp;";
}


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmPersonal")) {

	$pntId = 0;
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") {
	  $pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
	}
	
	$vstId = 0;
	if (isset($_POST['vstId']) && $_POST['vstId'] != "") {
	  $vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}

	$pntMartial = 0;
	if (isset($_POST['pntMartial']) && $_POST['pntMartial'] != "") {
	  $pntMartial = (get_magic_quotes_gpc()) ? $_POST['pntMartial'] : addslashes($_POST['pntMartial']);
	}
	
	$pntOccupation = 0;
	if (isset($_POST['pntOccupation']) && $_POST['pntOccupation'] != "") {
	  $pntOccupation = (get_magic_quotes_gpc()) ? $_POST['pntOccupation'] : addslashes($_POST['pntOccupation']);
	}	

	$pntLifeStyle = 0;
	if (isset($_POST['pntLifeStyle']) && $_POST['pntLifeStyle'] != "") {
	  $pntLifeStyle = (get_magic_quotes_gpc()) ? $_POST['pntLifeStyle'] : addslashes($_POST['pntLifeStyle']);
	}
	
	$pntExerciseType = 0;
	if (isset($_POST['pntExerciseType']) && $_POST['pntExerciseType'] != "") {
	  $pntExerciseType = (get_magic_quotes_gpc()) ? $_POST['pntExerciseType'] : addslashes($_POST['pntExerciseType']);
	}
	
	$pntIsSmoking = 0;
	if (isset($_POST['pntIsSmoking']) && $_POST['pntIsSmoking'] != "") {
	  $pntIsSmoking = (get_magic_quotes_gpc()) ? $_POST['pntIsSmoking'] : addslashes($_POST['pntIsSmoking']);
	}
	
	$pntIsAlcholic = 0;
	if (isset($_POST['pntIsAlcholic']) && $_POST['pntIsAlcholic'] != "") {
	  $pntIsAlcholic = (get_magic_quotes_gpc()) ? $_POST['pntIsAlcholic'] : addslashes($_POST['pntIsAlcholic']);
	}
		
	$updatePatient = sprintf("
	UPDATE 	tbl_smt_patient 
	SET 	pntMartial = %s,
			pntOccupation = %s,
			pntOccupationOther = '%s',
			pntLifeStyle = %s,
			pntExerciseType = %s,
			pntIsSmoking = %s,
			pntIsAlcholic = %s
			WHERE pntId = %s",
			$pntMartial, $pntOccupation, $_POST['pntOccupationOther'], $pntLifeStyle, $pntExerciseType, $pntIsSmoking, $pntIsAlcholic, $pntId);
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result11 = mysql_query($updatePatient, $smtlab_conn) or die(mysql_error());
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmDGL")) {

	$dglId_ar = $_POST['sltDiagLoad'];	
	
	for($i=0;$i<count($dglId_ar);$i++)
	{
		$insertOPDDiag = sprintf("
		INSERT INTO tbl_smt_opd_diagnosis (opdId, dglId, odDate, docId) VALUES ( %s, %s, now(), %s)",$opdId, $dglId_ar[$i], $docId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result11 = mysql_query($insertOPDDiag, $smtlab_conn) or die(mysql_error());
	}

}

if ((isset($_POST["MM_insert_H"])) && ($_POST["MM_insert_H"] == "frmHistory")) {

	$pntId = 0;
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") {
	  $pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
	}
	
	$vstId = 0;
	if (isset($_POST['vstId']) && $_POST['vstId'] != "") {
	  $vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}

	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	$opdhVbp = 0;
	if (isset($_POST['opdhVbp']) && $_POST['opdhVbp'] != "") {
	  $opdhVbp = (get_magic_quotes_gpc()) ? $_POST['opdhVbp'] : addslashes($_POST['opdhVbp']);
	}
	$opdhVpulse = 0;
	if (isset($_POST['opdhVpulse']) && $_POST['opdhVpulse'] != "") {
	  $opdhVpulse = (get_magic_quotes_gpc()) ? $_POST['opdhVpulse'] : addslashes($_POST['opdhVpulse']);
	}
	$opdhVtemp = 0;
	if (isset($_POST['opdhVtemp']) && $_POST['opdhVtemp'] != "") {
	  $opdhVtemp = (get_magic_quotes_gpc()) ? $_POST['opdhVtemp'] : addslashes($_POST['opdhVtemp']);
	}
	$opdhVheight = 0;
	if (isset($_POST['opdhVheight']) && $_POST['opdhVheight'] != "") {
	  $opdhVheight = (get_magic_quotes_gpc()) ? $_POST['opdhVheight'] : addslashes($_POST['opdhVheight']);
	}
	$opdhVweight = 0;
	if (isset($_POST['opdhVweight']) && $_POST['opdhVweight'] != "") {
	  $opdhVweight = (get_magic_quotes_gpc()) ? $_POST['opdhVweight'] : addslashes($_POST['opdhVweight']);
	}
	$opdhVbmi = 0;
	if (isset($_POST['opdhVbmi']) && $_POST['opdhVbmi'] != "") {
	  $opdhVbmi = (get_magic_quotes_gpc()) ? $_POST['opdhVbmi'] : addslashes($_POST['opdhVbmi']);
	}
	$opdhVwaist = 0;
	if (isset($_POST['opdhVwaist']) && $_POST['opdhVwaist'] != "") {
	  $opdhVwaist = (get_magic_quotes_gpc()) ? $_POST['opdhVwaist'] : addslashes($_POST['opdhVwaist']);
	}
	$opdhDdm = 0;
	if (isset($_POST['opdhDdm']) && $_POST['opdhDdm'] != "") {
	  $opdhDdm = (get_magic_quotes_gpc()) ? $_POST['opdhDdm'] : addslashes($_POST['opdhDdm']);
	}
	$opdhDhtn = 0;
	if (isset($_POST['opdhDhtn']) && $_POST['opdhDhtn'] != "") {
	  $opdhDhtn = (get_magic_quotes_gpc()) ? $_POST['opdhDhtn'] : addslashes($_POST['opdhDhtn']);
	}
	$opdhDihd = 0;
	if (isset($_POST['opdhDihd']) && $_POST['opdhDihd'] != "") {
	  $opdhDihd = (get_magic_quotes_gpc()) ? $_POST['opdhDihd'] : addslashes($_POST['opdhDihd']);
	}
	$opdhDhyper = 0;
	if (isset($_POST['opdhDhyper']) && $_POST['opdhDhyper'] != "") {
	  $opdhDhyper = (get_magic_quotes_gpc()) ? $_POST['opdhDhyper'] : addslashes($_POST['opdhDhyper']);
	}		
	$updateOPDHistory = sprintf("
	UPDATE tbl_smt_opd_history 
	SET opdhVbp = '%s', opdhVpulse = '%s', opdhVtemp = '%s', opdhVheight = '%s', opdhVweight = '%s', opdhVbmi = '%s', opdhVwaist = '%s', opdhDdm = %s, opdhDhtn = %s, opdhDihd = %s, opdhDhyper = %s, opdhDother = '%s' WHERE opdId = %s",
			$opdhVbp, $opdhVpulse, $opdhVtemp, $opdhVheight, $opdhVweight, $opdhVbmi, $opdhVwaist, $opdhDdm, $opdhDhtn, $opdhDihd, $opdhDhyper, $_POST['opdhDother'], $opdId);
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result11 = mysql_query($updateOPDHistory, $smtlab_conn) or die(mysql_error());
}

if ((isset($_POST["MM_insert_E"])) && ($_POST["MM_insert_E"] == "frmEye")) {

	$pntId = 0;
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") {
	  $pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
	}
	
	$vstId = 0;
	if (isset($_POST['vstId']) && $_POST['vstId'] != "") {
	  $vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	
	$updateOPDEye = sprintf("
	UPDATE tbl_smt_opd_eye 
	SET opdeVision = '%s', opdeDiagnosis = '%s', opdeComplications = '%s', opdeCV = '%s', opdeRenal = '%s', opdeNeuro = '%s', opdeFoot = '%s' WHERE opdId = %s",
			$_POST['opdeVision'], $_POST['opdeDiagnosis'], $_POST['opdeComplications'], $_POST['opdeCV'], $_POST['opdeRenal'], $_POST['opdeNeuro'], $_POST['opdeFoot'], $opdId);
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result12 = mysql_query($updateOPDEye, $smtlab_conn) or die(mysql_error());
}

if ((isset($_POST["MM_insert_O"])) && ($_POST["MM_insert_O"] == "frmOcular")) {

	$pntId = 0;
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") {
	  $pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
	}
	
	$vstId = 0;
	if (isset($_POST['vstId']) && $_POST['vstId'] != "") {
	  $vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	
	$updateOPDEye = sprintf("
	UPDATE tbl_smt_opd_ocular  
	SET oclrVaR = '%s', oclrVaL = '%s', oclrRfrR = '%s', oclrRfrL = '%s', oclrASeg = '%s', oclrPSeg = '%s', oclrIOPR = '%s', oclrIOPL = '%s', oclrDiag = '%s', oclrMng = '%s' WHERE opdId = %s",
			$_POST['oclrVaR'], $_POST['oclrVaL'], $_POST['oclrRfrR'], $_POST['oclrRfrL'], $_POST['oclrASeg'], $_POST['oclrPSeg'], $_POST['oclrIOPR'], $_POST['oclrIOPL'], $_POST['oclrDiag'], $_POST['oclrMng'], $opdId);
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result12 = mysql_query($updateOPDEye, $smtlab_conn) or die(mysql_error());
}

if ((isset($_POST["MM_insert_OM"])) && ($_POST["MM_insert_OM"] == "frmOldMedicine")) {

	$opdmId_ar = $_POST['opdmId'];
	
	for($i=0;$i<count($opdmId_ar);$i++)
	{
		$insertOldMedicine = "
		INSERT INTO tbl_smt_opd_medicine (prdId, opdmName, opdmDose, opdmFrequency, opdmComments, opdmM, opdmMD, opdmEV, opdmHS) SELECT prdId, opdmName, opdmDose, opdmFrequency, opdmComments, opdmM, opdmMD, opdmEV, opdmHS FROM tbl_smt_opd_medicine WHERE opdmId = " . $opdmId_ar[$i];
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result11 = mysql_query($insertOldMedicine, $smtlab_conn) or die(mysql_error());
		$opdmId = mysql_insert_id();	
		
		$updateOldMedicine = "
		UPDATE tbl_smt_opd_medicine SET opdId = " .  $opdId. " WHERE opdmId = " . $opdmId;
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result11 = mysql_query($updateOldMedicine, $smtlab_conn) or die(mysql_error());
	}
}

if ((isset($_POST["MM_insert_M"])) && ($_POST["MM_insert_M"] == "frmMedicine")) {

	$pntId = 0;
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") {
	  $pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
	}
	
	$prdId = 0;
	if (isset($_POST['prdId']) && $_POST['prdId'] != "") {
	  $prdId = (get_magic_quotes_gpc()) ? $_POST['prdId'] : addslashes($_POST['prdId']);
	}
	
	$opdmName = 0;
	if (isset($_POST['prdName']) && $_POST['prdName'] != "") {
	  $opdmName = (get_magic_quotes_gpc()) ? $_POST['prdName'] : addslashes($_POST['prdName']);
	}
	
	$vstId = 0;
	if (isset($_POST['vstId']) && $_POST['vstId'] != "") {
	  $vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	
	$opdmM = $_POST['opdmM'];
	$opdmMD = $_POST['opdmMD'];
	$opdmEV = $_POST['opdmEV'];
	$opdmHS = $_POST['opdmHS'];
	
	$insertOPDMedicine = sprintf("
	INSERT INTO tbl_smt_opd_medicine (prdId, opdmName, opdmDose, opdmFrequency, opdmComments, opdmM, opdmMD, opdmEV, opdmHS, opdId) VALUES ( %s, '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', %s)",
			$prdId, $opdmName, $_POST['opdmDose'], $_POST['opdmFrequency'], $_POST['opdmComments'], $opdmM, $opdmMD, $opdmEV, $opdmHS, $opdId);
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result11 = mysql_query($insertOPDMedicine, $smtlab_conn) or die(mysql_error());
}

if ((isset($_GET["delId"])) && ($_GET["delId"] <> "")) 
{
	$opdmId		= $_GET["delId"]; 
	
	 $DeleteOpdm = sprintf("
		DELETE FROM tbl_smt_opd_medicine
		WHERE opdmId = %s",
		$opdmId);
  	mysql_select_db($database_smtlab_conn, $smtlab_conn);
  	$Result1 = mysql_query($DeleteOpdm, $smtlab_conn) or die(mysql_error());

}

if ((isset($_GET["delODId"])) && ($_GET["delODId"] <> "")) 
{
	$odId		= $_GET["delODId"]; 
	
	 $DeleteOD = sprintf("
		DELETE FROM tbl_smt_opd_diagnosis
		WHERE odId = %s",
		$odId);
  	mysql_select_db($database_smtlab_conn, $smtlab_conn);
  	$Result1 = mysql_query($DeleteOD, $smtlab_conn) or die(mysql_error());

}

if ((isset($_POST["MM_insert_ON"])) && ($_POST["MM_insert_ON"] == "frmOpdNotes")) {

	$pntId = 0;
	if (isset($_POST['pntId']) && $_POST['pntId'] != "") {
	  $pntId = (get_magic_quotes_gpc()) ? $_POST['pntId'] : addslashes($_POST['pntId']);
	}
	
	$vstId = 0;
	if (isset($_POST['vstId']) && $_POST['vstId'] != "") {
	  $vstId = (get_magic_quotes_gpc()) ? $_POST['vstId'] : addslashes($_POST['vstId']);
	}
	
	$opdId = 0;
	if (isset($_POST['opdId']) && $_POST['opdId'] != "") {
	  $opdId = (get_magic_quotes_gpc()) ? $_POST['opdId'] : addslashes($_POST['opdId']);
	}
	
	$updateOPDNotes = sprintf("
	UPDATE tbl_smt_opd  
	SET opdDcNotes = '%s', opdNsNotes = '%s', opdOpinion = '%s', opdNextVisit = '%s', opdDietNotes = '%s', opdDDC = '%s' WHERE opdId = %s",
			$_POST['opdDcNotes'], $_POST['opdNsNotes'], $_POST['opdOpinion'], mysql2table($_POST['opdNextVisit']), $_POST['opdDietNotes'], $_POST['opdDDC'], $opdId);
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$Result111 = mysql_query($updateOPDNotes, $smtlab_conn) or die(mysql_error());
	
	$docId = $_POST['docId'];
	
	/*if($docId<8)
	{	
		$updateOpdDoctor = sprintf("
				UPDATE tbl_smt_opd 
				SET  docId = %s						   
				WHERE opdId = %s",
				$docId, $opdId);
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$ResultOpdDoctor = mysql_query($updateOpdDoctor, $smtlab_conn) or die(mysql_error());
	}*/
}



mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLabDate = "SELECT DISTINCT LEFT( labDateIn, 10 ) AS labDateIn, tbl_smt_lab.vstId 
			FROM tbl_smt_patient, tbl_smt_lab, tbl_smt_visit 
WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_lab.vstId = tbl_smt_visit.vstId 
AND tbl_smt_visit.pntId  = " . $pntId . " ORDER BY labId";
$rsLabDate = mysql_query($query_rsLabDate, $smtlab_conn) or die(mysql_error());
$row_rsLabDate = mysql_fetch_assoc($rsLabDate);
$totalRows_rsLabDate = mysql_num_rows($rsLabDate);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLab = "SELECT LEFT( labDateIn, 10 ) AS labDateIn, tstId, tbl_smt_lab.labId 
			FROM tbl_smt_patient, tbl_smt_lab, tbl_smt_visit, tbl_smt_labtest 
WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_lab.vstId = tbl_smt_visit.vstId 
AND tbl_smt_lab.labId = tbl_smt_labtest.labId  
AND tbl_smt_visit.pntId  = " . $pntId;
$rsLab = mysql_query($query_rsLab, $smtlab_conn) or die(mysql_error());
$row_rsLab = mysql_fetch_assoc($rsLab);
$totalRows_rsLab = mysql_num_rows($rsLab);

////////////////////
$idz = "";
do
	{
		//echo $row_rslab_Ids['lab_Id'] . " - " . $row_rslab_Ids['labTestIdz'] . "<br />";
		$idz .= "," . $row_rsLab['tstId'] . ",";
	} while ($row_rsLab = mysql_fetch_assoc($rsLab));

do
	{
		$vId[] = $row_rsLabDate['vstId'];
	} while ($row_rsLabDate = mysql_fetch_assoc($rsLabDate));

	$idz = substr($idz,1,strlen($idz)-2);
	$idz = str_replace(',,',',',$idz);
	$array_idz = array();
	$idz .= ",61,30,32,33,36,34,45";
	$array_idz = explode(",",$idz);
	sort($array_idz);
	//print_r($array_idz);

	$distinct_array_idz = array();
	$j=0;
	//$array_idz[0]=0;
	
	/*for($i=0;$i<count($array_idz);$i++)
	{
		if($array_idz[$i]<>$array_idz[$i+1])
		{
			$distinct_array_idz[$j] = $array_idz[$i];
			$finalArray[0][$j]= $array_idz[$i];
			$j++;
		}
	}*/
	
	$distinct_array_idz = array_unique($array_idz);
	sort($distinct_array_idz);
	//print_r($distinct_array_idz);

//////////////////////	

$rows = mysql_num_rows($rsLabDate);
  if($rows > 0) {
      mysql_data_seek($rsLabDate, 0);
	  $row_rsLabDate = mysql_fetch_assoc($rsLabDate);
  }




  
  
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPatient = "SELECT * 
FROM tbl_smt_patient, tbl_smt_visit, tbl_smt_opd 
WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId 
AND tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_visit.vstId = " . $vstId;
$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);
$vstDate = $row_rsPatient['vstDate'];
$docId = $row_rsPatient['docId'];

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsAllOPD = "SELECT opdId, LEFT(opdDateIn,10) AS opdVisits, tbl_smt_visit.vstId FROM tbl_smt_opd, tbl_smt_visit WHERE tbl_smt_opd.vstId  = tbl_smt_visit.vstId AND pntId = $pntId ORDER BY opdId DESC";
$rsAllOPD = mysql_query($query_rsAllOPD, $smtlab_conn) or die(mysql_error());
$row_rsAllOPD = mysql_fetch_assoc($rsAllOPD);
$totalRows_rsAllOPD = mysql_num_rows($rsAllOPD);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDoc = "SELECT * FROM tbl_smt_doctor 
WHERE docId > 1 
ORDER BY docName"; //1 - General OPD
$rsDoc = mysql_query($query_rsDoc, $smtlab_conn) or die(mysql_error());
$row_rsDoc = mysql_fetch_assoc($rsDoc);
$totalRows_rsDoc = mysql_num_rows($rsDoc);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDgHistory = "SELECT odId, LEFT(opdDateIn,10) AS opdDate, dglName 
FROM tbl_smt_opd_diagnosis, tbl_smt_diagnosislookup, tbl_smt_visit, tbl_smt_opd  
WHERE tbl_smt_opd_diagnosis.dglId = tbl_smt_diagnosislookup.dglId 
AND tbl_smt_opd.vstId  = tbl_smt_visit.vstId 
AND tbl_smt_opd.opdId  = tbl_smt_opd_diagnosis.opdId
AND pntId = $pntId 
ORDER BY opdDate DESC";
$rsDgHistory = mysql_query($query_rsDgHistory, $smtlab_conn) or die(mysql_error());
$row_rsDgHistory = mysql_fetch_assoc($rsDgHistory);
$totalRows_rsDgHistory = mysql_num_rows($rsDgHistory);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOPDHistory = "SELECT * FROM tbl_smt_opd_history WHERE opdId = $opdId";
$rsOPDHistory = mysql_query($query_rsOPDHistory, $smtlab_conn) or die(mysql_error());
$row_rsOPDHistory = mysql_fetch_assoc($rsOPDHistory);
$totalRows_rsOPDHistory = mysql_num_rows($rsOPDHistory);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOpdMed = "SELECT * FROM tbl_smt_opd_medicine WHERE opdId = $opdId";
$rsOpdMed = mysql_query($query_rsOpdMed, $smtlab_conn) or die(mysql_error());
$row_rsOpdMed = mysql_fetch_assoc($rsOpdMed);
$totalRows_rsOpdMed = mysql_num_rows($rsOpdMed);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOldMed = "SELECT opdmId, opdmName, prdId, opdmDose, opdmFrequency, opdmComments, opdmM, opdmMD, opdmEV, opdmHS 
FROM tbl_smt_opd_medicine, tbl_smt_patient, tbl_smt_visit, tbl_smt_opd 
WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId 
AND tbl_smt_patient.pntId = tbl_smt_visit.pntId  
AND tbl_smt_opd_medicine.opdId = tbl_smt_opd.opdId  
AND tbl_smt_visit.pntId  = " . $pntId . " 
GROUP BY opdmName";
$rsOldMed = mysql_query($query_rsOldMed, $smtlab_conn) or die(mysql_error());
$row_rsOldMed = mysql_fetch_assoc($rsOldMed);
$totalRows_rsOldMed = mysql_num_rows($rsOldMed);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOPDEye = "SELECT * FROM tbl_smt_opd_eye WHERE opdId = $opdId";
$rsOPDEye = mysql_query($query_rsOPDEye, $smtlab_conn) or die(mysql_error());
$row_rsOPDEye = mysql_fetch_assoc($rsOPDEye);
$totalRows_rsOPDEye = mysql_num_rows($rsOPDEye);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOPDOcular = "SELECT * FROM tbl_smt_opd_ocular WHERE opdId = $opdId";
$rsOPDOcular = mysql_query($query_rsOPDOcular, $smtlab_conn) or die(mysql_error());
$row_rsOPDOcular = mysql_fetch_assoc($rsOPDOcular);
$totalRows_rsOPDOcular = mysql_num_rows($rsOPDOcular);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDiagnosis = "SELECT * FROM tbl_smt_diagnosislookup";
$rsDiagnosis = mysql_query($query_rsDiagnosis, $smtlab_conn) or die(mysql_error());
$row_rsDiagnosis = mysql_fetch_assoc($rsDiagnosis);
$totalRows_rsDiagnosis = mysql_num_rows($rsDiagnosis);
	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient Notes</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>
<title>Patient Notes</title>
<script language="javascript">
///////////////////////////////////////////////////////
var xmlhttp;

function showProduct(ts)
{
	document.getElementById('prdName_hidden').value = document.getElementById('prdName').value;

	document.getElementById('div_Product').style.display="block";
	xmlhttp=GetXmlHttpObject();
	if (xmlhttp==null)
	{
	  alert ("Browser does not support HTTP Request");
	  return;
	}
	
	var url="get_product.php";
	url=url+"?prdName="+ts;
	
	xmlhttp.onreadystatechange=stateChanged;
	xmlhttp.open("GET",url,true);
	xmlhttp.send(null);
	
   /* if (event.keyCode==40) {
		document.form2.sltProduct.options.selectedIndex = 1;
		return false;
    }*/
}

function stateChanged()
{
	if (xmlhttp.readyState==4)
	{
		//alert(document.getElementById("sltProduct").selectedIndex);
		document.getElementById("div_Product").innerHTML=xmlhttp.responseText;
		document.getElementById('prdId').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;		
		document.getElementById("prdId").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;
		document.getElementById("prdQty").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].title;
		document.getElementById("prdMinLevel").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].label
		document.getElementById("prdSalePrice").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].lang;		
	}
}

function GetXmlHttpObject()
{
	if (window.XMLHttpRequest)
	  {
	  // code for IE7+, Firefox, Chrome, Opera, Safari
	  return new XMLHttpRequest();
	  }
	if (window.ActiveXObject)
	  {
	  // code for IE6, IE5
	  return new ActiveXObject("Microsoft.XMLHTTP");
	  }
	return null;
}
///////////////////////////////////////////////////////
function hideDiv()
{
	document.getElementById('prdId').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;
	document.getElementById('prdName').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].text;
	document.getElementById('div_Product').style.display="none";
	if(document.getElementById('prdId').value == false)
	{
		document.getElementById("prdName").value = document.getElementById("prdName_hidden").value;
	}
	//alert(document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].text);
	//document.form2.bk_SubTitle.focus();
}
function unhideDiv()
{
	document.getElementById('div_Product').style.display="block";
	//document.getElementById('div_book').style.visibility = 'visible';
}
function abc()
{
	document.getElementById('prdId').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].value;
	document.getElementById('prdName').value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].text;
	document.getElementById("prdQty").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].title;
	document.getElementById("prdMinLevel").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].label
	document.getElementById("prdSalePrice").value = document.getElementById("sltProduct").options[document.getElementById("sltProduct").selectedIndex].lang;
	
	document.getElementById("prdName").value = document.getElementById("prdName_hidden").value;
}
////////////////////////////////




///////////////////////////////////////////////////////
var xmlhttp;

function showDiagnosis(ts)
{
	document.getElementById('div_Diagnosis').style.display="block";
	xmlhttp=GetXmlHttpObject_dg();
	if (xmlhttp==null)
	{
	  alert ("Browser does not support HTTP Request");
	  return;
	}
	
	var url="getDiagnosis.php";
	url=url+"?dglName="+ts;
	
	xmlhttp.onreadystatechange=stateChanged_dg;
	xmlhttp.open("GET",url,true);
	xmlhttp.send(null);
}

function stateChanged_dg()
{
	if (xmlhttp.readyState==4)
	{
		//alert(document.getElementById("sltProduct").selectedIndex);
		document.getElementById("div_Diagnosis").innerHTML=xmlhttp.responseText;
		document.getElementById('autId').value = document.getElementById("sltDiagnosis").options[document.getElementById("sltDiagnosis").selectedIndex].value;		
		document.getElementById('autId').value = document.getElementById("sltDiagnosis").options[document.getElementById("sltDiagnosis").selectedIndex].value;		
	}
}

function GetXmlHttpObject_dg()
{
	if (window.XMLHttpRequest)
	  {
	  // code for IE7+, Firefox, Chrome, Opera, Safari
	  return new XMLHttpRequest();
	  }
	if (window.ActiveXObject)
	  {
	  // code for IE6, IE5
	  return new ActiveXObject("Microsoft.XMLHTTP");
	  }
	return null;
}
///////////////////////////////////////////////////////
function hideDivDiagnosis()
{
	document.getElementById('autId').value = document.getElementById("sltDiagnosis").options[document.getElementById("sltDiagnosis").selectedIndex].value;
	document.getElementById('autNameUrdu').value = document.getElementById("sltDiagnosis").options[document.getElementById("sltDiagnosis").selectedIndex].text;
	document.getElementById('div_Diagnosis').style.display="none";
}
function unhideDivDiagnosis()
{
	document.getElementById('div_Diagnosis').style.display="block";
	//document.getElementById('div_book').style.visibility = 'visible';
}
function aut()
{
	document.getElementById('autId').value = document.getElementById("sltDiagnosis").options[document.getElementById("sltDiagnosis").selectedIndex].value;
document.getElementById('autNameUrdu').value = document.getElementById("sltDiagnosis").options[document.getElementById("sltDiagnosis").selectedIndex].text;

}
////////////////////



function delConfirm()
{
	if (!confirm("Are you sure you want to delete")) 
	{
		return false;	
	}
}

///////////////
function calc_BMI_CM()
{
	opdhVheightCM = parseFloat(document.getElementById("opdhVheightCM").value);
	opdhVheight = parseFloat(document.getElementById("opdhVheight").value);
	opdhVweight = parseFloat(document.getElementById("opdhVweight").value);	
	opdhVbmi = parseFloat(document.getElementById("opdhVbmi").value);	

	opdhVheight = parseFloat(opdhVheightCM / 100);
	document.getElementById("opdhVheight").value = opdhVheight.toFixed(2);
	opdhVbmi = 	parseFloat(opdhVweight / (opdhVheight * opdhVheight));
	document.getElementById("opdhVbmi").value = opdhVbmi.toFixed(2);
	
}

function calc_BMI_M()
{
	opdhVheightCM = parseFloat(document.getElementById("opdhVheightCM").value);
	opdhVheight = parseFloat(document.getElementById("opdhVheight").value);
	opdhVweight = parseFloat(document.getElementById("opdhVweight").value);	
	opdhVbmi = parseFloat(document.getElementById("opdhVbmi").value);	

	opdhVheightCM = parseFloat(opdhVheight * 100);
	document.getElementById("opdhVheightCM").value = opdhVheightCM.toFixed(2);
	opdhVbmi = 	parseFloat(opdhVweight / (opdhVheight * opdhVheight));
	document.getElementById("opdhVbmi").value = opdhVbmi.toFixed(2);
}

function calc_BMI_W()
{
	opdhVheightCM = parseFloat(document.getElementById("opdhVheightCM").value);
	opdhVheight = parseFloat(document.getElementById("opdhVheight").value);
	opdhVweight = parseFloat(document.getElementById("opdhVweight").value);	
	opdhVbmi = parseFloat(document.getElementById("opdhVbmi").value);	

	if(opdhVheightCM > 0 && opdhVheight > 0)
	{
		opdhVbmi = 	parseFloat(opdhVweight / (opdhVheight * opdhVheight));
		document.getElementById("opdhVbmi").value = opdhVbmi.toFixed(2);
	}
}

///////////////
function openPanel() {
	if(document.getElementById("opdPanel").style.display == "none")
		document.getElementById("opdPanel").style.display = "block";
	else
		document.getElementById("opdPanel").style.display = "none";
}
function openPanel2() {
	if(document.getElementById("oldmed").style.display == "none")
		document.getElementById("oldmed").style.display = "block";
	else
		document.getElementById("oldmed").style.display = "none";
}

function testTransfer(tlFrom, tlTo)
{
	t = tlTo.options.length;
	for(f = 0; f < tlFrom.options.length; f++)
	{
		if(tlFrom.options[f].selected && !(tlContainsOpt(tlTo, tlFrom.options[f].value)))
		//if(tlFrom.options[f].selected)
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
	makeForSubmit(document.frmDGL.sltDiagLoad);
	return true;
}
</script>
<style type="text/css">
<!--
.style10 {
	font-size: 37px;
	font-family:Arial;
	font-weight: bold;
}
.style11 {font-size: 25px; color:#FFFFFF;}
.style12 {font-family:Arial; font-size: 37px;}
.style1 {color: #FFFFFF}

 /* Style the list */
ul.tab {
    list-style-type: none;
    margin: 0;
    padding: 0;
    overflow: hidden;
    border: 1px solid #000;
    background-color: #f1f1f1;
	border-radius:10px;
}

/* Float the list items side by side */
ul.tab li {
	float: left;
    border-right: 1px solid #ccc;	
}

/* Style the links inside the list items */
ul.tab li a {
    display: inline-block;
    color: black;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
    transition: 0.3s;
    font-size: 15px;
}

/* Change background color of links on hover */
ul.tab li a:hover {background-color: #ddd; font-weight:bold;}

/* Create an active/current tablink class */
ul.tab li a:focus, .active {background-color: #ccc;}

/* Style the tab content */
.tabcontent {
    display: none;
    padding: 6px 12px;
    border: 1px solid #000;
    border-top: none;
	border-radius:10px;	
	
}

-->
</style>
</head>

<body>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center"><?php include_once('hnav.php'); ?>
    </td>
  </tr>
   <tr>
    <td align="center" style="font-family: Verdana;color:#006699;font-size:19px;"><B>OPD DETAIL</B></td>
  </tr>
</table>
<div id="opdPanel" style="position:fixed;right:10px; width:150px; border:3px solid #73AD21; height:450px; overflow:scroll;">
<form action="frm_opd_print.php" method="post" name="frm_Print" id="frm_Print" target="_blank">
    <table border="0" align="center" cellpadding="3" cellspacing="1">
    <tr>
    <td colspan="2" align="center" bgcolor="#333333" class="style1"> OPD HISTORY    </td>
    </tr>
    <tr bgcolor="#99CCFF">
    <td colspan="2" align="center">
    	<img src="images/printer.png" title="print Report" onClick="frm_Print.submit()"/>
    	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <a href="frm_opd_print_new.php?pntId=<?php echo $pntId;?>&vstId=<?php echo $vstId;?>&vstDate=<?php echo substr($vstDate,0,10);?>" target="_blank"><img src="images/reports.png" width="32" height="32" title="Current Report" border="0"/></a></td>
              <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />  
          <input type="hidden" name="vstId" value="<?php echo $vstId;?>" /> 
    </tr>
    <?php 
    do
    {
    ?>
    <tr bgcolor="#99CCFF">
    <td align="center"><input name="vstDate[]" type="checkbox" value="<?php echo $row_rsAllOPD['opdVisits'];?>" checked="checked" /></td>
    <td align="center"><a href="frm_opd.php?vstId=<?php echo $row_rsAllOPD['vstId'];?>&pntId=<?php echo $pntId;?>&opdId=<?php echo $row_rsAllOPD['opdId'];?>">
        <?php if(split_date($vstDate)==split_date($row_rsAllOPD['opdVisits'])) 	echo "<font size=4 face=Arial><b>";
                echo split_date($row_rsAllOPD['opdVisits']);
            if(split_date($vstDate)==split_date($row_rsAllOPD['opdVisits'])) 	echo "</b></font>";
                ?>
    
    </a></td>
    </tr>
    
    <?php
    }
    while($row_rsAllOPD = mysql_fetch_assoc($rsAllOPD));
    ?>
    
    </table>
    </form>
</div>

<table width="85%" border="0" cellpadding="3" cellspacing="1" id="box_table">
  <tr>
    <th>DHN</th>
    <td id="last_td"><strong><?php echo $row_rsPatient['pntId']; ?></strong></td>
    <th>Name</th>
    <td><strong><?php echo strtoupper ($row_rsPatient['pntName']); ?></strong></td>
    <th>Gender</th>
    <td><strong><?php echo $gender= $row_rsPatient['pntGender']; ?></strong></td>
    <th>NIC</th>
    <td><strong><?php echo $row_rsPatient['pntNIC']; ?></strong></td>
  </tr>
  <tr>
    <th>Address</th>
    <td colspan="3"><strong><?php echo $row_rsPatient['pntAddress']; ?></strong></td>
    <th>Age</th>
    <td><?php 
				findAge($row_rsPatient['pntDOB']);
			?>
            </td>
    <th>Contact No</th>
    <td><strong><?php echo $row_rsPatient['pntContactNo']; ?></strong></td>
  </tr>
</table><br />

<table width="85%" align="left">
<tr>
<td width="80%">
	<ul class="tab">
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'biodata')" <?php if($a_tab==1) echo "id='defaultOpen'";?>>Personal Info</a></li>
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'vital')" <?php if($a_tab==2) echo "id='defaultOpen'";?>>Diagnosis&Vital Signs</a></li>
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'feet')" <?php if($a_tab==3) echo "id='defaultOpen'";?>>Feet-Eye-Kidney Detail</a></li>
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'eye')" <?php if($a_tab==4) echo "id='defaultOpen'";?>>Ocular Examination</a></li>
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'lab')">Laboratory</a></li> 
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'splab')">Lab Monitoring</a></li>     
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'med')" <?php if($a_tab==5) echo "id='defaultOpen'";?>>Treatment Record</a></li>    
  <li><a href="javascript:void(0)" class="tablinks" onClick="openCity(event, 'notes')" <?php if($a_tab==6) echo "id='defaultOpen'";?>>Consultation Notes</a></li>
  <li><a href="javascript:void(0)" class="tablinks" onClick="openPanel()" style="color:#0066CC;">Panel</a></li>    
</ul>
<div id="biodata" class="tabcontent">
	<br />
    <fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Detail Personal Information</b></legend>
    <form id="frmPersonal" name="frmPersonal" method="post" action="">
    <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
      <tr>
        <th colspan="2" align="center"><strong>Marital Status</strong></th>
      <th colspan="4" align="center"><strong>Occupation</strong></th>      </tr>
      <tr>
        <td width="26%" align="center"><input type="radio" <?php if($row_rsPatient['pntMartial']==1) echo "checked=checked";?> name="pntMartial" id="pntMartial2" value="1" />
          Single</td>
        <td width="26%" align="center"><input type="radio" <?php if($row_rsPatient['pntMartial']==2) echo "checked=checked";?> name="pntMartial" id="pntMartial" value="2" />
          Married</td>
        <td width="12%" align="center"><input type="radio" <?php if($row_rsPatient['pntOccupation']==1) echo "checked=checked";?> name="pntOccupation" id="pntOccupation" value="1" />
          Business</td>
        <td width="12%" align="center"><input type="radio" <?php if($row_rsPatient['pntOccupation']==2) echo "checked=checked";?> name="pntOccupation" id="pntOccupation" value="2" />
          Govt Servant </td>
        <td width="12%" align="center"><input type="radio" <?php if($row_rsPatient['pntOccupation']==3) echo "checked=checked";?> name="pntOccupation" id="pntOccupation" value="3" />
          Retired</td>
        <td width="12%" align="center"><input type="radio" <?php if($row_rsPatient['pntOccupation']==4) echo "checked=checked";?> name="pntOccupation" id="pntOccupation" value="4" />
          Farming </td>
      </tr>
      <tr>
        <th colspan="2" align="center"><strong>Life Style</strong></th>
        <td align="center"><strong>Others</strong></td>
      <td colspan="3"><input name="pntOccupationOther" type="text" id="pntOccupationOther" size="30" value="<?php echo $row_rsPatient['pntOccupationOther'];?>" /></td>      </tr>
      <tr>
        <td align="center"><input type="radio" <?php if($row_rsPatient['pntLifeStyle']==1) echo "checked=checked";?> name="pntLifeStyle" id="pntLifeStyle2" value="1" />
          Sedentary</td>
        <td align="center"><input type="radio" <?php if($row_rsPatient['pntLifeStyle']==2) echo "checked=checked";?> name="pntLifeStyle" id="pntLifeStyle" value="2" />
          Active</td>
      <th colspan="4" align="center"><strong>Smoking</strong></th>      </tr>
      <tr>
        <th colspan="2" align="center"><strong>Exercise Type</strong></th>
        <td colspan="2" align="center"><input type="radio" <?php if($row_rsPatient['pntIsSmoking']==1) echo "checked=checked";?>  name="pntIsSmoking" id="pntIsSmoking" value="1" />
              Yes</td>
        <td colspan="2" align="center"><input type="radio" <?php if($row_rsPatient['pntIsSmoking']==2) echo "checked=checked";?>  name="pntIsSmoking" id="pntIsSmoking2" value="2" />
No</td>      </tr>
      <tr>
        <td align="center"><input type="radio" <?php if($row_rsPatient['pntExerciseType']==1) echo "checked=checked";?>   name="pntExerciseType" id="pntExerciseType" value="1" />
          Walking</td>
        <td align="center"><input type="radio" <?php if($row_rsPatient['pntExerciseType']==2) echo "checked=checked";?>   name="pntExerciseType" id="pntExerciseType" value="2" />
          Jogging</td>
        <th colspan="4" align="center"><strong>Naswar</strong></th>
      </tr>
      <tr>
        <td align="center"><input type="radio" <?php if($row_rsPatient['pntExerciseType']==3) echo "checked=checked";?>   name="pntExerciseType" id="pntExerciseType" value="3" />
          Gym / Sports</td>
        <td align="center"><input type="radio" <?php if($row_rsPatient['pntExerciseType']==4) echo "checked=checked";?>   name="pntExerciseType" id="pntExerciseType" value="4" />
          Non-Exercising</td>
        <td colspan="2" align="center"><input type="radio" <?php if($row_rsPatient['pntIsAlcholic']==1) echo "checked=checked";?>   name="pntIsAlcholic" id="pntIsAlcholic" value="1" />
              Yes </td>
        <td colspan="2" align="center"><input type="radio" <?php if($row_rsPatient['pntIsAlcholic']==2) echo "checked=checked";?>   name="pntIsAlcholic" id="pntIsAlcholic2" value="2" />
No</td>
      </tr>
      <tr>
        <th colspan="6" align="center"><input type="submit" name="button" id="button" value=" U P D A T E " style=" font-size:19px;" />
          <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
          <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
          <input type="hidden" name="MM_insert" value="frmPersonal" /></th>
      </tr>
  </table>
    </form>
    </fieldset>
</div>
	
<div id="vital" class="tabcontent">
	<br />
    <fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Diagnosis &amp; Vital Signs</b> &nbsp;<?php echo split_date($vstDate); ?></legend>
    <form id="frmHistory" name="frmHistory" method="post" action="">
      <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
        <tr>
          <td colspan="8"><strong>Diagnosis</strong></td>
        </tr>
        <tr>
          <th colspan="2" align="center">D.M</th>
          <th colspan="2" align="center">HTN</th>
          <th colspan="2" align="center">IHD</th>
          <th colspan="2" align="center">Hypercholesterolemia</th>
        </tr>
        <tr>
          <td align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDdm']==1) echo "checked=checked";?> name="opdhDdm" id="opdhDdm" value="1" />
            Yes </td>
          <td align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDdm']==2) echo "checked=checked";?> name="opdhDdm" id="opdhDdm" value="2" />
            No</td>
          <td align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDhtn']==1) echo "checked=checked";?> name="opdhDhtn" id="opdhDhtn" value="1" />
            Yes </td>
          <td align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDhtn']==2) echo "checked=checked";?> name="opdhDhtn" id="opdhDhtn" value="2" />
            No</td>
          <td width="12%" align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDihd']==1) echo "checked=checked";?> name="opdhDihd" id="opdhDihd" value="1" />
            Yes </td>
          <td width="13%" align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDihd']==2) echo "checked=checked";?> name="opdhDihd" id="opdhDihd" value="2" />
            No</td>
          <td width="12%" align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDhyper']==1) echo "checked=checked";?> name="opdhDhyper" id="opdhDhyper" value="1" />
            Yes </td>
          <td width="13%" align="center"><input type="radio" <?php if($row_rsOPDHistory['opdhDhyper']==2) echo "checked=checked";?> name="opdhDhyper" id="opdhDhyper" value="2" />
            No</td>
        </tr>
        <tr>
          <th colspan="2" align="center">Other</th>
          <td colspan="6" align="left"><input name="opdhDother" type="text" id="opdhDother" size="70" value="<?php echo $row_rsOPDHistory['opdhDother'];?>" /></td>
        </tr>
        <tr>
          <td colspan="8" style="background-color:#FFFFFF; padding:0px;"><hr style="height:1px;" />
        </tr>
        <tr>
          <td colspan="8" align="left"><strong>Vital Signs</strong></td>
        </tr>
        <tr>
          <th width="12%" align="center">B.P</th>
          <td width="15%" align="center"><input name="opdhVbp" type="text" id="opdhVbp" size="10" value="<?php echo $row_rsOPDHistory['opdhVbp'];?>" /></td>
          <th width="12%" align="center">PULSE</th>
          <td width="15%" align="center"><input name="opdhVpulse" type="text" id="opdhVpulse" size="10" value="<?php echo $row_rsOPDHistory['opdhVpulse'];?>" /></td>
          <th align="center">Temp</th>
          <td align="center"><input name="opdhVtemp" type="text" id="opdhVtemp" size="10" value="<?php echo $row_rsOPDHistory['opdhVtemp'];?>" /></td>
          <th align="center">Waist</th>
          <td align="center"><input name="opdhVwaist" type="text" id="opdhVwaist" size="10" value="<?php echo $row_rsOPDHistory['opdhVwaist'];?>" /></td>
        </tr>
        <tr>
          <th align="center">Height</th>
          <td colspan="3" align="center"><input name="opdhVheightCM" type="text" id="opdhVheightCM" size="10" value="" onkeyup="calc_BMI_CM()" />
          cm &nbsp;&nbsp;
          <input name="opdhVheight" type="text" id="opdhVheight" size="10" value="<?php echo $row_rsOPDHistory['opdhVheight'];?>" onkeyup="calc_BMI_M()" />
          m</td>
          <th align="center">Weight</th>
          <td align="center"><input name="opdhVweight" type="text" id="opdhVweight" size="10" value="<?php echo $row_rsOPDHistory['opdhVweight'];?>" onkeyup="calc_BMI_W()" /></td>
          <th align="center">BMI</th>
          <td align="center"><input name="opdhVbmi" type="text" id="opdhVbmi" size="10" value="<?php echo $row_rsOPDHistory['opdhVbmi'];?>" /></td>
        </tr>
        <tr>
          <th colspan="8" align="center"><span class="style11">
            <input type="submit" name="button5" id="button5" value="  S  A  V  E  " style=" font-size:19px;" />
            <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
            <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
            <input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
            <input type="hidden" name="a_tab" value="2" />
            <input type="hidden" name="MM_insert_H" value="frmHistory" />
          </span></th>
        </tr>
  </table>
    </form>
	
	<br />
	<table align="center">
	<tr>
	<td width="50%" align="center" valign="top">
		<form id="frmDGL" name="frmDGL" method="post" action="">
            	<table border="1" align="left" cellpadding="3" cellspacing="1" bgcolor="#6296CA" id="box_table">
				  <tr>
					<th colspan="3" align="center" valign="middle">DIAGNOSIS</th>
				  </tr>
				  <tr>
					<td rowspan="2" align="center" bgcolor="#E1EBF4">
					<input name="dglName" type="text" id="dglName" onKeyUp="showDiagnosis(this.value)"/>
					<div id="div_Diagnosis">
					<select name="sltDiagnosis" size="7" multiple="multiple" id="sltDiagnosis" style=" background-color:#D9F2D9; ">
						<?php do {  ?>
						<option value="<?php echo $row_rsDiagnosis['dglId'];?>"> <?php echo $row_rsDiagnosis['dglName'];?> </option>
						<?php
	} while ($row_rsDiagnosis = mysql_fetch_assoc($rsDiagnosis));
	  $rows = mysql_num_rows($rsDiagnosis);
	  
	  if($rows > 0) {
		  mysql_data_seek($rsDiagnosis, 0);
		  $row_rsDiagnosis = mysql_fetch_assoc($rsDiagnosis);
	  }
	?>
					</select>
					</div>
					</td>
					<td align="center" bgcolor="#E1EBF4"><input name="btnAddTest" type="button" id="btnAddTest" value="&gt;" 
								onclick="testTransfer(document.frmDGL.sltDiagnosis, document.frmDGL.sltDiagLoad);" style="font-size:20px;"/></td>
					<td rowspan="2" align="center" bgcolor="#E1EBF4">
					<select name="sltDiagLoad" size="7" multiple="multiple" id="sltDiagLoad" style="background-color:#D9F2D9;">
						
					</select></td>
				  </tr>
				  <tr>
					<td align="center" bgcolor="#E1EBF4"><input name="btnRmvTest" type="button" id="btnRmvTest" value="&lt;" 
								onclick="tlDel(document.frmDGL.sltDiagLoad);" style="font-size:20px;"/></td>
				  </tr>
				  <tr>
					<th colspan="3" align="center"><input name="btn_Tests" type="submit" id="btn_Tests" value="SAVE"  onclick="onSubmit();"/>
						<input type="hidden" name="MM_insert" value="frmDGL" />
						<input type="hidden" name="vstId" value="<?php echo $vstId;?>" /> 
						<input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
						<input type="hidden" name="docId" value="<?php echo $docId;?>" />                
							<input type="hidden" name="a_tab" value="2" />                  

					</th>
				  </tr>
            </table>
        </form>
	</td>
	<td width="50%" align="center" valign="top">
		<table id="rpt_table">
			<tr>
				<th>S.No</th>
				<th align="center">Diagnosis List</th>
				<th align="center">Date</th>
				<th align="center" id="last_th">Action</th>
			  </tr>
			<?php
			$d = 1;
			do
			{
			?>
			  <tr>
				<th align="center"><?php echo $d;?></th>
				<td align="center"><?php echo $row_rsDgHistory['dglName'];?></td>
				<td align="center"><?php echo split_date($row_rsDgHistory['opdDate']);?></td>
				<td align="center" valign="middle" bgcolor="#CCCCCC"><a href="frm_opd.php?delODId=<?php echo $row_rsDgHistory['odId'];?>&vstId=<?php echo $vstId;?>&pntId=<?php echo $pntId;?>&opdId=<?php echo $opdId;?>&a_tab=2"><img src="images/delete.jpg" width="19" height="19" hspace="0" vspace="0" onclick="return delConfirm();" /></a></td>
			  </tr>
			  <?php
			$d++;
			}
			while($row_rsDgHistory = mysql_fetch_assoc($rsDgHistory));
		   ?>
		</table>
	</td>
	</tr>
	</table>
    </fieldset>
</div>

<div id="feet" class="tabcontent">
   <br />
    <fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Feet-Eye-Kidneys-Heart-Dental History</b> &nbsp;<?php echo split_date($vstDate); ?></legend>
        <form id="frmEye" name="frmEye" method="post" action="">
          <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
            <tr>
              <td colspan="2" class="style11">Detail</td>
            </tr>
            <tr>
              <td colspan="2" valign="top"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
                  <tr>
                    <th>Vision</th>
                    <td><input name="opdeVision" type="text" id="opdeVision" size="20" value="<?php echo $row_rsOPDEye['opdeVision'];?>" /></td>
                    <th>Diagnosis</th>
                    <td><input name="opdeDiagnosis" type="text" id="opdeDiagnosis" size="30" value="<?php echo $row_rsOPDEye['opdeDiagnosis'];?>" /></td>
                    <th>Complications</th>
                    <td><input name="opdeComplications" type="text" id="opdeComplications" size="40" value="<?php echo $row_rsOPDEye['opdeComplications'];?>" /></td>
                  </tr>
                  <tr>
                    <th>CV Complications</th>
                    <td colspan="3"><input name="opdeCV" type="text" id="opdeCV" size="40" value="<?php echo $row_rsOPDEye['opdeCV'];?>" /></td>
                    <th>Renal Complications</th>
                    <td><input name="opdeRenal" type="text" id="opdeRenal" size="40" value="<?php echo $row_rsOPDEye['opdeRenal'];?>" /></td>
                  </tr>
                  <tr>
                    <th>Neurological Complications</th>
                    <td colspan="3"><input name="opdeNeuro" type="text" id="opdeNeuro" size="40" value="<?php echo $row_rsOPDEye['opdeNeuro'];?>" /></td>
                    <th>Foot Exam/Status</th>
                    <td><input name="opdeFoot" type="text" id="opdeFoot" size="40" value="<?php echo $row_rsOPDEye['opdeFoot'];?>" /></td>
                  </tr>
              </table></td>
            </tr>
            <tr>
              <th align="center" class="style11"><input type="submit" name="button2" id="button2" value="  S  A  V  E  " style=" font-size:19px;" />
                  <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
                  <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
                  <input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
					<input type="hidden" name="a_tab" value="3" />                  
                  <input type="hidden" name="MM_insert_E" value="frmEye" />          </th>
            </tr>
          </table>
        </form>
        </fieldset>
</div>

<div id="eye" class="tabcontent">
   <br />
    <fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Ocular Examination</b> &nbsp;<?php echo split_date($vstDate); ?></legend>
        <form id="frmOcular" name="frmOcular" method="post" action="">
          <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
            <tr>
              <td colspan="2" class="style11">Detail</td>
            </tr>
            <tr>
              <td colspan="2" valign="top"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
                  <tr>
                    <th width="20%">Visual Acuity (Right)</th>
                    <td width="30%"><input name="oclrVaR" type="text" id="oclrVaR" value="<?php echo $row_rsOPDOcular['oclrVaR'];?>" size="50" /></td>
                    <th width="20%">Visual Acuity (Left)</th>
                    <td width="30%"><input name="oclrVaL" type="text" id="oclrVaL" value="<?php echo $row_rsOPDOcular['oclrVaL'];?>" size="50" /></td>
                  </tr>
                  <tr>
                    <th>Refraction (Right)</th>
                    <td><input name="oclrRfrR" type="text" id="oclrRfrR" value="<?php echo $row_rsOPDOcular['oclrRfrR'];?>" size="50" /></td>
                    <th>Refraction (Left)</th>
                    <td><input name="oclrRfrL" type="text" id="oclrRfrL" value="<?php echo $row_rsOPDOcular['oclrRfrL'];?>" size="50" /></td>
                  </tr>
                  <tr>
                    <th>Anterior Segment</th>
                    <td colspan="3"><textarea name="oclrASeg" id="oclrASeg" cols="70" rows="2"><?php echo $row_rsOPDOcular['oclrASeg'];?></textarea></td>
                  </tr>
                  <tr>
                    <th>Posterior Segment</th>
                    <td colspan="3"><textarea name="oclrPSeg" id="oclrPSeg" cols="70" rows="2"><?php echo $row_rsOPDOcular['oclrPSeg'];?></textarea></td>
                  </tr>
                  <tr>
                    <th>IOP (Right)</th>
                    <td><input name="oclrIOPR" type="text" id="oclrIOPR" value="<?php echo $row_rsOPDOcular['oclrIOPR'];?>" size="50" /></td>
                    <th>IOP (Left)</th>
                    <td><input name="oclrIOPL" type="text" id="oclrIOPL" value="<?php echo $row_rsOPDOcular['oclrIOPL'];?>" size="50" /></td>
                  </tr>
                  <tr>
                    <th>Diagnosis</th>
                    <td colspan="3"><textarea name="oclrDiag" id="oclrDiag" cols="70" rows="2"><?php echo $row_rsOPDOcular['oclrDiag'];?></textarea></td>
                  </tr>
                  <tr>
                    <th>Management</th>
                    <td colspan="3"><textarea name="oclrMng" id="oclrMng" cols="70" rows="2"><?php echo $row_rsOPDOcular['oclrMng'];?></textarea></td>
                  </tr>
                  
              </table></td>
            </tr>
            <tr>
              <th align="center" class="style11"><input type="submit" name="button2" id="button2" value="  S  A  V  E  " style=" font-size:19px;" />
                  <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
                  <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
                  <input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
					<input type="hidden" name="a_tab" value="4" />                  
                  <input type="hidden" name="MM_insert_O" value="frmOcular" />          </th>
            </tr>
          </table>
        </form>
        </fieldset>
</div>

<div id="lab" class="tabcontent">
	<?php
    if($totalRows_rsLabDate>0)
	{
	?>	
        <br />
        <fieldset style="background-color:#E5E5E5;">
          <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Laboratory History</b></legend>
          <table border="1" align="center" cellpadding="3" cellspacing="0" bordercolor="#ABCDEF">
            <tr>
              <td colspan="2" rowspan="2" align="center" bgcolor="#C16100"><strong class="style11">TESTS</strong></td>
              <td align="center" bgcolor="#C16100" colspan="<?php echo $totalRows_rsLabDate;?>"><strong class="style1">DATES</strong></td>
            </tr>
            <tr>
              <?php 
        do 
        { ?>
              <td align="center" bgcolor="#FF9F40"><span style="font-size:11px; color:#FFF;"><?php echo split_Date_Year($row_rsLabDate['labDateIn']); ?></span></td>
              <?php 
        } while ($row_rsLabDate = mysql_fetch_assoc($rsLabDate)); 
		
		$rows = mysql_num_rows($rsLabDate);
		if($rows > 0) {
		mysql_data_seek($rsLabDate, 0);
		$row_rsLabDate = mysql_fetch_assoc($rsLabDate);
		}
		?>
            </tr>
            <?php 
    for($j=0;$j<count($distinct_array_idz);$j++) 
    { 
        $tstDetail = getTestsName($distinct_array_idz[$j]);
    ?>
            <tr>
              <td align="center" bgcolor="#FFCC99" style="font-size:13px;"><?php echo $tstDetail['tstName']; ?></td>
              <td align="center" bgcolor="#FFCC99" style="font-size:11px;"><i><?php echo $tstDetail['tstNrmlVal']; ?></i></td>
              <?php 
            for($i=0;$i<$totalRows_rsLabDate;$i++) 
            { ?>
              <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult($distinct_array_idz[$j],$vId[$i]);?> </td>
              <?php 
            }?>
            </tr>
            <?php 
    }?>
          </table>
        </fieldset>
	<?php
    }
	else
		echo "<br /><br /><center><font color=red>************** <b>No Lab Tests Yet Assigned</b> **************</font></center>";
	?>
</div>

<div id="splab" class="tabcontent">
	<?php
    if($totalRows_rsLabDate>0)
	{
	?>	
        <br />
        <fieldset style="background-color:#E5E5E5;">
          <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Lab Monitoring</b></legend>
          <table border="1" align="center" cellpadding="3" cellspacing="0" bordercolor="#ABCDEF">
            <tr>
              <td colspan="5" rowspan="2" align="center" bgcolor="#C16100"><strong class="style11">TESTS</strong></td>
              <td align="center" bgcolor="#C16100" colspan="<?php echo $totalRows_rsLabDate;?>"><strong class="style1">DATES</strong></td>
            </tr>
            <tr>
              <?php 
        do 
        { ?>
              <td align="center" bgcolor="#FF9F40"><span style="font-size:11px; color:#FFF;"><?php echo split_Date_Year($row_rsLabDate['labDateIn']); ?></span></td>
              <?php 
        } while ($row_rsLabDate = mysql_fetch_assoc($rsLabDate)); ?>
            </tr>

			<tr>
				<td rowspan="2"><strong>Group</strong></td>
				<td rowspan="2"><strong>Test</strong></td>
				<td rowspan="2"><strong>Range / Units </strong></td>
				<td colspan="2"><strong>BP</strong></td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getBP($vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td colspan="2" align="center" style="font-size:12px;"><strong>Weight</strong></td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getWeight($vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" style="font-size:13px;"><strong>CBC</strong></td>
				<td style="font-size:13px;">Hemoglobin</td>
				<td colspan="3" style="font-size:12px;">M:14-16 F:12-14 g/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(47,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">MCV</td>
				<td colspan="3" style="font-size:12px;">M:77-91 F:77-91 Fl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(99,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">WBC</td>
				<td colspan="3" style="font-size:12px;">4000-11000 /cmm</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(48,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Platelets</td>
				<td colspan="3" style="font-size:12px;">150000-400000 /cmm</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(97,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="3" style="font-size:13px;"><strong>Diabetic Profile</strong></td>
				<td style="font-size:13px;">FBS</td>
				<td colspan="3" style="font-size:12px;">70-110 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(59,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">RBS</td>
				<td colspan="3" style="font-size:12px;">80-160 md/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(60,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">HbA1c</td>
				<td colspan="3" style="font-size:12px;">6.5-6.8%</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(61,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" style="font-size:13px;"><strong>Lipids</strong></td>
				<td style="font-size:13px;">Cholesterol</td>
				<td colspan="3" style="font-size:12px;">150-220 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(76,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">LDL</td>
				<td colspan="3" style="font-size:12px;">Less than 150    mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(30,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">HDL</td>
				<td colspan="3" style="font-size:12px;">M:35-55    F:45-65 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(29,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Triglycerides</td>
				<td colspan="3" style="font-size:12px;">80-150 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(27,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="2" style="font-size:13px;"><strong>Renal</strong></td>
				<td style="font-size:13px;">Urea</td>
				<td colspan="3" style="font-size:12px;">10-50 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(32,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Creatinine</td>
				<td colspan="3" style="font-size:12px;">0.6-1.2 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(33,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="3" style="font-size:13px;"><strong>Electrolytes</strong></td>
				<td style="font-size:13px;">Sodium</td>
				<td colspan="3" style="font-size:12px;">135-145 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(117,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Potassium</td>
				<td colspan="3" style="font-size:12px;">3.5-5.5 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(118,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Chloride</td>
				<td colspan="3" style="font-size:12px;">98-108 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(119,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" style="font-size:13px;"><strong>Liver</strong></td>
				<td style="font-size:13px;">Bilirubin</td>
				<td colspan="3" style="font-size:12px;">1-1.1 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">ALT</td>
				<td colspan="3" style="font-size:12px;">Upto 40 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(36,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">AST</td>
				<td colspan="3" style="font-size:12px;">10-40 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">&#612;GT</td>
				<td colspan="3" style="font-size:12px;">9-48 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="3" style="font-size:13px;"><strong>Thyroid</strong></td>
				<td style="font-size:13px;">FT3</td>
				<td colspan="3" style="font-size:12px;">2.17-3.34    Pg/mL</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(109,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">FT4</td>
				<td colspan="3" style="font-size:12px;">0.82-1.63    ng/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(110,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">TSH</td>
				<td colspan="3" style="font-size:12px;">0.4-4.0 ulU/ml</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(77,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" style="font-size:13px;"><strong>Nutrition</strong></td>
				<td style="font-size:13px;">Calcium</td>
				<td colspan="3" style="font-size:12px;">8.6-10.3 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(123,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Vit. D3</td>
				<td colspan="3" style="font-size:12px;">8.9-44.7 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(78,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Vit. B12</td>
				<td colspan="3" style="font-size:12px;">200-500 Pg/mL</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Ferritin</td>
				<td colspan="3" style="font-size:12px;">M:22-340    F:6-115 ng/ml</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(79,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="2" style="font-size:13px;"><strong>Urine</strong></td>
				<td style="font-size:13px;">Urine R/E </td>
				<td colspan="3" style="font-size:12px;">&nbsp;</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Microalbumin</td>
				<td colspan="3" style="font-size:12px;">0-26 mg/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(34,$vId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
		
		            
          </table>
        </fieldset>
	<?php
    }
	else
		echo "<br /><br /><center><font color=red>************** <b>No Lab Tests Yet Assigned</b> **************</font></center>";
	?>
</div>

<div id="med" class="tabcontent">
	<br />
    <fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Treatment Record</b> &nbsp;<?php echo split_date($vstDate); ?></legend>
	 <form id="frmMedicine" name="frmMedicine" method="post" action="">
	<table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
          <tr>
            <th align="center">Prescribed Medicine</th>
            <th align="center">Dose</th>
            <th align="center">Frequency</th>
            <th align="center">Comments</th>
            <th align="center">M</th>
            <th align="center">MD</th>
            <th align="center">EV</th>
            <th align="center">HS</th>
          </tr>
          <tr>
            <td align="center">
            <input name="prdName" type="text" id="prdName" tabindex="1" onkeyup="showProduct(this.value)" size="30"/>
              <!-- <input name="prd" type="text" id="prd" onchange="unhideDiv()" onkeyup="showProduct(this.value)"/>-->
              <br />
              <input type="hidden" name="prdId" id="prdId" />
              <input type="hidden" name="prdName_hidden" id="prdName_hidden" />
              
          <div id="div_Product"></div>                </td>
            <td align="center"><input name="opdmDose" type="text" id="opdmDose" value="" tabindex="2" onfocus="hideDiv()" /></td>
            <td align="center"><input name="opdmFrequency" type="text" id="opdmFrequency" tabindex="3" onfocus="hideDiv()" value="" /></td>
            <td align="center"><input name="opdmComments" type="text" id="opdmComments" tabindex="4" value="" /></td>
            <td align="center"><input name="opdmM" type="checkbox" id="opdmM" tabindex="5" value="1" /></td>
            <td align="center"><input name="opdmMD" type="checkbox" id="opdmMD" tabindex="5" value="1" /></td>
            <td align="center"><input name="opdmEV" type="checkbox" id="opdmEV" tabindex="5" value="1" /></td>
            <td align="center"><input name="opdmHS" type="checkbox" id="opdmHS" tabindex="5" value="1" /></td>
          </tr>
          <tr>
            <th colspan="8" align="center">
              <input type="submit" name="button3" id="button3"  value="  S  A  V  E  " style=" font-size:19px;" />
              <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
              <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
              <input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
              <input type="hidden" name="a_tab" value="5" />
              <input type="hidden" name="MM_insert_M" value="frmMedicine" />
            </th>
          </tr>
      </table>
    </form>
	
<ul class="tab">  
  <li><a href="javascript:void(0)" class="tablinks" onClick="openPanel2()" style="color:#0066CC;">Previous Treatment</a></li>   
</ul>
<div id="oldmed" class="tabcontent">
	
	 <?php
    if($totalRows_rsOldMed > 0)
	{
	?><br />
     <form name="frmOldMedicine" action="" method="post">
	<table border="0" align="center" cellpadding="2" cellspacing="1" bgcolor="#333333" id="box_table">
      <tr>
        <th>&nbsp;</th>
		<th align="center"><strong>Prescribed Medicine</strong></th>
        <th align="center"><strong>Dose</strong></th>
        <th align="center"><strong>Frequency</strong></th>
        <th align="center"><strong>Comments</strong></th>
        <th align="center"><strong>M</strong></th>
        <th align="center"><strong>MD</strong></th>
        <th align="center"><strong>EV</strong></th>
        <th align="center"><strong>HS</strong></th>
      </tr>
	 
      <?php
	do
	{
?>
      <tr>
	  	<th><input type="checkbox" checked="checked" name="opdmId[]" value="<?php echo $row_rsOldMed['opdmId'];?>" /></th>
        <td align="center"><?php echo $row_rsOldMed['opdmName'];?></td>
        <td align="center"><?php echo $row_rsOldMed['opdmDose'];?></td>
        <td align="center"><?php echo $row_rsOldMed['opdmFrequency'];?></td>
        <td align="center"><?php echo $row_rsOldMed['opdmComments'];?></td>
        <td align="center"><?php if($row_rsOldMed['opdmM']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOldMed['opdmMD']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOldMed['opdmEV']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOldMed['opdmHS']=='1') echo "&#10003;";?></td> 
      </tr>
      <?php
	}
	while($row_rsOldMed = mysql_fetch_assoc($rsOldMed));
   ?>
	  <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
	  <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
	  <input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
	  <input type="hidden" name="a_tab" value="5" />   
	  <input type="hidden" name="MM_insert_OM" value="frmOldMedicine" />
		<TR>
			<th colspan="9" align="center"><input type="submit" value=" Transfer " /></th>
		</TR>

    </table>
	   </form>
<?php
	}
	?>
	<span onClick="this.parentElement.style.display='none'">
 		<input type="button"  value="X" /> 
 	</span>
</div>

    <?php
    if($totalRows_rsOpdMed > 0)
	{
	?><br />
    <table border="0" align="center" cellpadding="2" cellspacing="1" bgcolor="#333333" id="rpt_table">
      <tr>
        <th align="center"><strong>Prescribed Medicine</strong></th>
        <th align="center"><strong>Dose</strong></th>
        <th align="center"><strong>Frequency</strong></th>
        <th align="center"><strong>Comments</strong></th>
        <th align="center"><strong>M</strong></th>
        <th align="center"><strong>MD</strong></th>
        <th align="center"><strong>EV</strong></th>
        <th align="center"><strong>HS</strong></th>
        <th align="center">Delete</th>
      </tr>
      <?php
	do
	{
?>
      <tr>
        <td align="center"><?php echo $row_rsOpdMed['opdmName'];?></td>
        <td align="center"><?php echo $row_rsOpdMed['opdmDose'];?></td>
        <td align="center"><?php echo $row_rsOpdMed['opdmFrequency'];?></td>
        <td align="center"><?php echo $row_rsOpdMed['opdmComments'];?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmM']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmMD']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmEV']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmHS']=='1') echo "&#10003;";?></td> 
        <td align="center" valign="middle" bgcolor="#CCCCCC"><a href="frm_opd.php?delId=<?php echo $row_rsOpdMed['opdmId'];?>&vstId=<?php echo $vstId;?>&pntId=<?php echo $pntId;?>&a_tab=5"><img src="images/delete.jpg" width="19" height="19" hspace="0" vspace="0" onclick="return delConfirm();" /></a></td>
      </tr>
      <?php
	}
	while($row_rsOpdMed = mysql_fetch_assoc($rsOpdMed));
   ?>
    </table>
    <?php
    }
	?>
    </fieldset>
</div>

<div id="notes" class="tabcontent">
	<br />
    <fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Consultation Notes</b> &nbsp;<?php echo split_date($vstDate); ?></legend>
    <form id="frmOpdNotes" name="frmOpdNotes" method="post" action="">
      <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" id="box_table">
              <tr>
                <th>Doctor's Notes</th>
                <td><textarea name="opdDcNotes" id="opdDcNotes" cols="100" rows="3"><?php echo $row_rsPatient['opdDcNotes'];?></textarea></td>
              </tr>
              <tr>
                <td><strong>Nurse's Notes</strong></td>
                <td><textarea name="opdNsNotes" id="opdNsNotes" cols="100" rows="3"><?php echo $row_rsPatient['opdNsNotes'];?></textarea></td>
              </tr>
              <tr>
                <th>Dietitian's Notes</th>
                <td><textarea name="opdDietNotes" id="opdDietNotes" cols="100" rows="3"><?php echo $row_rsPatient['opdDietNotes'];?></textarea></td>
              </tr>
              <tr>
                <td><strong>Diet & Drug Compliance</strong></td>
                <td><textarea name="opdDDC" id="opdDDC" cols="100" rows="3"><?php echo $row_rsPatient['opdDDC'];?></textarea></td>
              </tr>
              <tr>
                <th>Plan</th>
                <td><textarea name="opdOpinion" id="opdOpinion" cols="100" rows="3"><?php echo $row_rsPatient['opdOpinion'];?></textarea></td>
              </tr>
              <tr>
                <td><strong>Next Visit Date</strong></td>
                <td><input name="opdNextVisit" type="text" class="tcal" id="opdNextVisit" style="font-size:17px;" value="<?php echo split_date($row_rsPatient['opdNextVisit']);?>" size="10" /></td>
              </tr>
              <tr>
                <th>OPD Doctor</th>
                <td><select name="docId" id="docId" style="font-size:18px;">
                  <option value="0">None</option>
                  <?php
do {  
?>
                  <option value="<?php echo $row_rsDoc['docId'];?>" <?php if($row_rsDoc['docId']==$docId) echo "selected=selected";?>><?php echo $row_rsDoc['docName'];?></option>
                  <?php
} while ($row_rsDoc = mysql_fetch_assoc($rsDoc));
  $rows = mysql_num_rows($rsDoc);
  if($rows > 0) {
      mysql_data_seek($rsDoc, 0);
	  $row_rsDoc = mysql_fetch_assoc($rsDoc);
  }
?>
                </select></td>
              </tr>
         
          <tr>
          <th colspan="2" align="center"><input type="submit" name="button4" id="button4" value="  S  A  V  E  " style=" font-size:19px;" />
              <input type="hidden" name="pntId" value="<?php echo $pntId;?>" />
              <input type="hidden" name="vstId" value="<?php echo $vstId;?>" />
              <input type="hidden" name="opdId" value="<?php echo $opdId;?>" />
              <input type="hidden" name="a_tab" value="6" />
            <input type="hidden" name="MM_insert_ON" value="frmOpdNotes" /></th>
        </tr>
         </table>

    </form>
    </fieldset>
</div>
</td>
</tr>
</table>
<script>


function openCity(evt, cityName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(cityName).style.display = "block";
    evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();
</script>

</body>
</html>
<?php
mysql_free_result($rsPatient);
?>
