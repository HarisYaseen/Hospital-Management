<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];
if (isset($_GET['vstDate'])) {
	$vstDate_ar = (get_magic_quotes_gpc()) ? $_GET['vstDate'] : addslashes($_GET['vstDate']);
}
if (isset($_POST['vstDate'])) {
	$vstDate_ar = (get_magic_quotes_gpc()) ? $_POST['vstDate'] : addslashes($_POST['vstDate']);
}

$vstDateIn = "'" . implode("','",$vstDate_ar) . "'";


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
	FROM tbl_smt_opd  
	WHERE vstId = " . $vstId;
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

function getTestsResult($tsId,$lbId) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsLabTest = "
			SELECT labtResult 
				FROM tbl_smt_lab, tbl_smt_labtest, tbl_smt_testlookup 
				WHERE tbl_smt_lab.labId = tbl_smt_labtest.labId  
				AND tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId   
				AND tbl_smt_testlookup.tstId = $tsId  
				AND tbl_smt_lab.labId = $lbId";
	$rsLabTest = mysql_query($query_rsLabTest, $smtlab_conn) or die(mysql_error());
	$row_rsLabTest = mysql_fetch_assoc($rsLabTest);
	$totalRows_rsLabTest = mysql_num_rows($rsLabTest);
	return $row_rsLabTest['labtResult'];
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

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLabDate = "SELECT DISTINCT LEFT( labDateIn, 10 ) AS labDateIn, tbl_smt_lab.labId 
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
		$lbId[] = $row_rsLabDate['labId'];
	} while ($row_rsLabDate = mysql_fetch_assoc($rsLabDate));

	$idz = substr($idz,1,strlen($idz)-2);
	$idz = str_replace(',,',',',$idz);
	$array_idz = array();
	
	$array_idz = explode(",",$idz);
	sort($array_idz);
	//print_r($array_idz);

	$distinct_array_idz = array();
	$j=0;
	//$array_idz[0]=0;
	for($i=0;$i<count($array_idz);$i++)
	{
		if($array_idz[$i]<>$array_idz[$i+1])
		{
			$distinct_array_idz[$j] = $array_idz[$i];
			$finalArray[0][$j]= $array_idz[$i];
			$j++;
		}
	}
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

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsOtherV = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate 
FROM tbl_smt_visit 
WHERE pntId = " . $pntId . " 
AND LEFT(vstDate,10) NOT IN ('" . substr($vstDate,0,10) . "') ORDER BY vstId";
$rsOtherV = mysql_query($query_rsOtherV, $smtlab_conn) or die(mysql_error());
$row_rsOtherV = mysql_fetch_assoc($rsOtherV);
$totalRows_rsOtherV = mysql_num_rows($rsOtherV);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate 
FROM tbl_smt_visit 
WHERE pntId = " . $pntId . " 
AND LEFT(vstDate,10) IN (" . $vstDateIn . ") ORDER BY vstId";
$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
$row_rsVisit = mysql_fetch_assoc($rsVisit);
$totalRows_rsVisit = mysql_num_rows($rsVisit);

do
{
	$vI[] = $row_rsVisit['vstId']; 
	$vD[] = $row_rsVisit['vDate']; 	
}
while($row_rsVisit = mysql_fetch_assoc($rsVisit));

$rows = mysql_num_rows($rsVisit);
  if($rows > 0) {
      mysql_data_seek($rsVisit, 0);
	  $row_rsVisit = mysql_fetch_assoc($rsVisit);
  }



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient Notes Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>
<title>Patient Notes</title>
<script language="javascript">

</script>
<style type="text/css">
<!--
.style10 {
	font-size:23px;
	font-family:Arial;
	font-weight: bold;
}
.style11 {font-size: 25px; color:#FFFFFF;}
.style1 {color: #FFFFFF}

-->
</style>
</head>

<body>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    </td>
  </tr>
</table>
<table width="80%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr valign="middle">
    <td rowspan="2" align="center" ><img src="images/aims_logo.jpg" width="100" height="100" /></td>
    <td align="center" ><span class="style10" >DIABETES HOSPITAL &amp;<br />
Research Center<br />
      </span></td>
    <td rowspan="2" align="center" ><img src="images/research_logo.jpg" width="100" height="100" /></td>
  </tr>
  <tr valign="middle">
    <td align="center" >PATIENT REPORT CARD</td>
  </tr>
</table>
<br />

<table border="1" align="center" cellpadding="3" cellspacing="0" style="width:100%;">
  <tr>
    <td align="center">DHN</td>
    <td align="center"><strong><?php echo $row_rsPatient['pntId']; ?></strong></td>
    <td align="center">Name</td>
    <td align="left"><strong><?php echo strtoupper ($row_rsPatient['pntName']); ?></strong></td>
    <td align="center">Gender</td>
    <td align="center"><strong><?php echo $gender = $row_rsPatient['pntGender']; ?></strong></td>
    <td align="center">Reg Date</td>
    <td align="center"><strong><?php echo split_date($row_rsPatient['pntRegDate']); ?></strong></td>
  </tr>
  <tr>
    <td align="center">Address</td>
    <td colspan="3" align="left"><strong><?php echo $row_rsPatient['pntAddress']; ?></strong></td>
    <td align="center">Age</td>
   <td align="center" bgcolor="#E4E4E4"><?php 
				findAge($row_rsPatient['pntDOB']);
			?>
    </td>
    <td align="center">Contact No</td>
    <td align="center"><strong><?php echo $row_rsPatient['pntContactNo']; ?></strong></td>
  </tr>
  <tr>
    <td align="center">Other Visits</td>
    <td colspan="3" align="left">
    <?php do{
					?>
                <span style="background-color:#abcdef;font-size:12px;"><?php echo split_date($row_rsOtherV['vDate']);?></span>, 
        <?php
            } while($row_rsOtherV = mysql_fetch_assoc($rsOtherV));?>
    </td>
    <td align="center">NOK</td>
    <td align="center"><strong><?php echo $row_rsPatient['pntNoK']; ?></strong></td>
    <td align="center">Contact No2</td>
    <td align="center"><strong><?php echo $row_rsPatient['pntContactNo2']; ?></strong></td>
  </tr>
</table>
<br />


<table align="center" style="width:98%;">
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5; width:98%;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Detail Personal Information &amp; Habits</b></legend>
    <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
      <tr>
        <td width="25%"><strong>Marital Status</strong></td>
        <td width="25%"><?php if($row_rsPatient['pntMartial']==1) echo "Single"; else echo "Married";?></td>
        <td width="25%"><strong>Occupation</strong></td>
        <td width="25%"><?php 	if($row_rsPatient['pntOccupation']==1) echo "Business"; 
					elseif($row_rsPatient['pntOccupation']==2) echo "Govt Servant";
					elseif($row_rsPatient['pntOccupation']==3) echo "Retired";
					elseif($row_rsPatient['pntOccupation']==4) echo "Farming";
					elseif($row_rsPatient['pntOccupation']==0) echo $row_rsPatient['pntOccupationOther']; ?></td>
      </tr>
      <tr>
        <td><strong>Life Style</strong></td>
        <td><?php if($row_rsPatient['pntLifeStyle']==1) echo "Sedentary"; else echo "Active";?></td>
        <td><strong>Smoking</strong></td>
        <td><?php if($row_rsPatient['pntIsSmoking']==1) echo "Yes"; else echo "No";?></td>
      </tr>
      <tr>
        <td><strong>Exercise Type</strong></td>
        <td><?php if($row_rsPatient['pntExerciseType']==1) echo "Walking"; 
					elseif($row_rsPatient['pntExerciseType']==2) echo "Jogging";
					elseif($row_rsPatient['pntExerciseType']==3) echo "Gym / Sports";
					elseif($row_rsPatient['pntExerciseType']==4) echo "Non-Exercising";?></td>
        <td><strong>Naswar</strong></td>
        <td><?php if($row_rsPatient['pntIsAlcholic']==1) echo "Yes"; else echo "No";?></td>
      </tr>
      <tr style="font-size:3px;">
        <td colspan="4">&nbsp;</td>
      </tr>
    </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Vital Signs &amp; Diagnosis</b></legend>
      <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
        <tr>
          <td colspan="2" valign="top">
<?php
	for($i=0;$i<count($vI);$i++)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOPDHistory = "SELECT * FROM tbl_smt_opd_history, tbl_smt_opd WHERE tbl_smt_opd_history.opdId = tbl_smt_opd.opdId AND vstId = " . $vI[$i];
		$rsOPDHistory = mysql_query($query_rsOPDHistory, $smtlab_conn) or die(mysql_error());
		$row_rsOPDHistory = mysql_fetch_assoc($rsOPDHistory);
		$totalRows_rsOPDHistory = mysql_num_rows($rsOPDHistory);
	
	?>
          
<table width="100%" border="1" align="center" cellpadding="3" cellspacing="0">
              <tr>
                <td width="12%"><b><u>Date</u></b></td>
                <td colspan="7"><u><em><?php echo split_date($vD[$i]);?></em></u></td>
              </tr>
              <tr>
                <td colspan="8"><span style="font-family:'Courier New'; color:#FFFFFF; background-color:#333333;">Diagnosis</span></td>
              </tr>
              <tr>
                <td align="center"><strong>D.M</strong></td>
                <td width="13%" align="center"><?php if($row_rsOPDHistory['opdhDdm']==1) echo "Yes"; elseif($row_rsOPDHistory['opdhDdm']==2) echo "No";?></td>
                <td width="12%" align="center"><strong>HTN</strong></td>
                <td width="13%" align="center"><?php if($row_rsOPDHistory['opdhDhtn']==1) echo "Yes"; elseif($row_rsOPDHistory['opdhDhtn']==2) echo "No";?></td>
                <td width="12%" align="center"><strong>IHD</strong></td>
                <td width="13%" align="center"><?php if($row_rsOPDHistory['opdhDihd']==1) echo "Yes"; elseif($row_rsOPDHistory['opdhDihd']==2) echo "No";?></td>
                <td width="12%" align="center" style="font-size:14px;"><strong>HCL</strong></td>
                <td width="13%" align="center"><?php if($row_rsOPDHistory['opdhDhyper']==1) echo "Yes"; 
					elseif($row_rsOPDHistory['opdhDhyper']==2) echo "No";
					elseif($row_rsOPDHistory['opdhDhyper']==0) echo $row_rsOPDHistory['opdhDother'];?></td>
              </tr>
              <tr>
                <td colspan="8"><span style="font-family:'Courier New'; color:#FFFFFF; background-color:#333333;">Vital Signs</span></td>
              </tr>
              <tr>
                <td align="center"><strong>B.P</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVbp'];?></td>
                <td align="center"><strong>PULSE</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVpulse'];?></td>
                <td align="center"><strong>Temp</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVtemp'];?></td>
                <td align="center"><strong>Waist</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVwaist'];?></td>
              </tr>
              <tr>
                <td align="center"><strong>Height</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVheight'];?></td>
                <td align="center"><strong>Weight</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVweight'];?></td>
                <td align="center"><strong>BMI</strong></td>
                <td align="center"><?php echo $row_rsOPDHistory['opdhVbmi'];?></td>
                <td align="center">&nbsp;</td>
                <td align="center">&nbsp;</td>
              </tr>
          </table>
<br />
<?php
}
?>          </td>
        </tr>
      </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><strong>Feet-Eye-Kidneys-Heart-Dental History</strong></legend>
    <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
      <tr>
        <td colspan="2" valign="top"><?php
	for($i=0;$i<count($vI);$i++)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOPDEye = "SELECT * FROM tbl_smt_opd_eye, tbl_smt_opd WHERE tbl_smt_opd_eye.opdId = tbl_smt_opd.opdId AND vstId = " . $vI[$i];
		$rsOPDEye = mysql_query($query_rsOPDEye, $smtlab_conn) or die(mysql_error());
		$row_rsOPDEye = mysql_fetch_assoc($rsOPDEye);
		$totalRows_rsOPDEye = mysql_num_rows($rsOPDEye);
	?>
            <table width="100%" border="1" align="center" cellpadding="3" cellspacing="0">
              <tr>
                <td><b><u>Date</u></b></td>
                <td colspan="5"><u><em><?php echo split_date($vD[$i]);?></em></u></td>
              </tr>
              <tr style="font-size:12px;">
                <td width="16%"><strong>Vision</strong></td>
                <td width="17%"><?php echo $row_rsOPDEye['opdeVision'];?></td>
                <td width="16%"><strong>Diagnosis</strong></td>
                <td width="17%"><?php echo $row_rsOPDEye['opdeDiagnosis'];?></td>
                <td width="16%"><strong>Complications</strong></td>
                <td width="18%"><?php echo $row_rsOPDEye['opdeComplications'];?></td>
              </tr>
              <tr style="font-size:12px;">
                <td><strong>CV Complications</strong></td>
                <td><?php echo $row_rsOPDEye['opdeCV'];?></td>
                <td><strong>Renal Complications</strong></td>
                <td><?php echo $row_rsOPDEye['opdeRenal'];?></td>
                <td><strong>Neurological Complications</strong></td>
                <td><?php echo $row_rsOPDEye['opdeNeuro'];?></td>
              </tr>
              <tr style="font-size:12px;">
                <td><strong>Foot Exam/Status</strong></td>
                <td><?php echo $row_rsOPDEye['opdeFoot'];?></td>
                <td>&nbsp;</td>
                <td colspan="3">&nbsp;</td>
              </tr>
            </table><br />
          <?php
	}
?>        </td>
      </tr>
    </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
      <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><strong>Ocular Examination</strong></legend>
      <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
        <tr>
          <td colspan="2" valign="top"><?php
	for($i=0;$i<count($vI);$i++)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOPDOcular = "SELECT * FROM tbl_smt_opd_ocular, tbl_smt_opd WHERE tbl_smt_opd_ocular.opdId = tbl_smt_opd.opdId AND vstId = " . $vI[$i];
		$rsOPDOcular = mysql_query($query_rsOPDOcular, $smtlab_conn) or die(mysql_error());
		$row_rsOPDOcular = mysql_fetch_assoc($rsOPDOcular);
		$totalRows_rsOPDOcular = mysql_num_rows($rsOPDOcular);
	?>
              <table width="100%" border="1" align="center" cellpadding="3" cellspacing="0">
                <tr>
                  <td><b><u>Date</u></b></td>
                  <td colspan="3"><u><em><?php echo split_date($vD[$i]);?></em></u></td>
                </tr>

                <tr style="font-size:12px;">
                  <td width="15%"><strong>Visual Acuity (Right)</strong></td>
                  <td width="35%"><?php echo $row_rsOPDOcular['oclrVaR'];?></td>
                  <td width="15%"><strong>Visual Acuity (Left)</strong></td>
                  <td width="35%"><?php echo $row_rsOPDOcular['oclrVaL'];?></td>
                </tr>
                <tr style="font-size:12px;">
                  <td><strong>Refraction (Right)</strong></td>
                  <td><?php echo $row_rsOPDOcular['oclrRfrR'];?></td>
                  <td><strong>Refraction (Left)</strong></td>
                  <td><?php echo $row_rsOPDOcular['oclrRfrL'];?></td>
                </tr>
                <tr style="font-size:12px;">
                  <td><strong>Anterior Segment</strong></td>
                  <td><?php echo $row_rsOPDOcular['oclrASeg'];?></td>
                  <td><strong>Posterior Segment</strong></td>
                  <td><?php echo $row_rsOPDOcular['oclrPSeg'];?></td>
                </tr>
                <tr style="font-size:12px;">
                  <td><strong>IOP (Right)</strong></td>
                  <td><?php echo $row_rsOPDOcular['oclrIOPR'];?></td>
                  <td><strong>IOP (Left)</strong></td>
                  <td><?php echo $row_rsOPDOcular['oclrIOPL'];?></td>
                </tr>
                <tr style="font-size:12px;">
                  <td><strong>Diagnosis</strong></td>
                  <td colspan="3"><?php echo $row_rsOPDOcular['oclrDiag'];?></td>
                </tr>
                <tr style="font-size:12px;">
                  <td><strong>Management</strong></td>
                  <td colspan="3"><?php echo $row_rsOPDOcular['oclrMng'];?></td>
                </tr>
              </table>
<br />
              <?php
	}
?>          </td>
        </tr>
      </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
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
          <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult($distinct_array_idz[$j],$lbId[$i]);?> </td>
          <?php 
		}?>
        </tr>
        <?php 
}?>
      </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getBP($lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td colspan="2" align="center" style="font-size:12px;"><strong>Weight</strong></td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getWeight($lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(47,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">MCV</td>
				<td colspan="3" style="font-size:12px;">M:77-91 F:77-91 Fl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(99,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">WBC</td>
				<td colspan="3" style="font-size:12px;">4000-11000 /cmm</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(48,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Platelets</td>
				<td colspan="3" style="font-size:12px;">150000-400000 /cmm</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(97,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(59,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">RBS</td>
				<td colspan="3" style="font-size:12px;">80-160 md/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(60,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">HbA1c</td>
				<td colspan="3" style="font-size:12px;">6.5-6.8%</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(61,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(76,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">LDL</td>
				<td colspan="3" style="font-size:12px;">Less than 150    mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(30,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">HDL</td>
				<td colspan="3" style="font-size:12px;">M:35-55    F:45-65 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(29,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Triglycerides</td>
				<td colspan="3" style="font-size:12px;">80-150 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(27,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(32,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Creatinine</td>
				<td colspan="3" style="font-size:12px;">0.6-1.2 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(33,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(117,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Potassium</td>
				<td colspan="3" style="font-size:12px;">3.5-5.5 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(118,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Chloride</td>
				<td colspan="3" style="font-size:12px;">98-108 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(119,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">ALT</td>
				<td colspan="3" style="font-size:12px;">Upto 40 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(36,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">AST</td>
				<td colspan="3" style="font-size:12px;">10-40 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">&#612;GT</td>
				<td colspan="3" style="font-size:12px;">9-48 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(109,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">FT4</td>
				<td colspan="3" style="font-size:12px;">0.82-1.63    ng/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(110,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">TSH</td>
				<td colspan="3" style="font-size:12px;">0.4-4.0 ulU/ml</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(77,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(123,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Vit. D3</td>
				<td colspan="3" style="font-size:12px;">8.9-44.7 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(78,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Vit. B12</td>
				<td colspan="3" style="font-size:12px;">200-500 Pg/mL</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Ferritin</td>
				<td colspan="3" style="font-size:12px;">M:22-340    F:6-115 ng/ml</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(79,$lbId[$i]);?> </td>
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
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td style="font-size:13px;">Microalbumin</td>
				<td colspan="3" style="font-size:12px;">0-26 mg/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" bgcolor="#FFEBD7" style="font-size:12px;"><?php echo getTestsResult(34,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
		
		            
          </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Treatment Record</b> &nbsp;</legend>
    <?php
    for($i=0;$i<count($vI);$i++)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOpdMed = "SELECT * FROM tbl_smt_opd_medicine, tbl_smt_opd WHERE tbl_smt_opd_medicine.opdId = tbl_smt_opd.opdId AND vstId = " . $vI[$i];
		$rsOpdMed = mysql_query($query_rsOpdMed, $smtlab_conn) or die(mysql_error());
		$row_rsOpdMed = mysql_fetch_assoc($rsOpdMed);
		$totalRows_rsOpdMed = mysql_num_rows($rsOpdMed);
		
if($totalRows_rsOpdMed>0)
{
?>
    <table width="100%" border="1" align="center" cellpadding="3" cellspacing="0">
      <tr>
        <td><b><u>Date</u></b></td>
        <td colspan="7"><u><em><?php echo split_date($vD[$i]);?></em></u></td>
        </tr>
      <tr>
        <td width="20%" align="left"><strong>Prescribed Medicine</strong></td>
        <td width="20%" align="center"><strong>Dose</strong></td>
        <td width="20%" align="center"><strong>Frequency</strong></td>
        <td width="20%" align="center"><strong>Comments</strong></td>
        <td width="5%" align="center"><strong>M</strong></td>
        <td width="5%" align="center"><strong>MD</strong></td>
        <td width="5%" align="center"><strong>EV</strong></td>
        <td width="5%" align="center"><strong>HS</strong></td>
        </tr>
      <?php
	do
	{
?>
      <tr>
        <td align="left"><?php echo $row_rsOpdMed['opdmName'];?></td>
        <td align="center"><?php echo $row_rsOpdMed['opdmDose'];?></td>
        <td align="center"><?php echo $row_rsOpdMed['opdmFrequency'];?></td>
        <td align="center"><?php echo $row_rsOpdMed['opdmComments'];?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmM']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmMD']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmEV']=='1') echo "&#10003;";?></td>
        <td align="center"><?php if($row_rsOpdMed['opdmHS']=='1') echo "&#10003;";?></td> 
        </tr>
      <?php
	}
	while($row_rsOpdMed = mysql_fetch_assoc($rsOpdMed));
   ?>
    </table>
    <br />
    <?php
}//end if
    }
	?>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><fieldset style="background-color:#E5E5E5;">
    <legend style="font-family:'Courier New'; font-size:19px; color:#FFFFFF; background-color:#333333;"><b>Consultation Notes</b></legend>
    <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
      <tr>
        <td colspan="2" valign="top"><?php
	for($i=0;$i<count($vI);$i++)
	{
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsAllOPD = "SELECT * FROM tbl_smt_opd WHERE vstId = " . $vI[$i];
		$rsAllOPD = mysql_query($query_rsAllOPD, $smtlab_conn) or die(mysql_error());
		$row_rsAllOPD = mysql_fetch_assoc($rsAllOPD);
		$totalRows_rsAllOPD = mysql_num_rows($rsAllOPD);
	?>
            <table width="100%" border="0" align="center" cellpadding="3" cellspacing="1">
              <tr>
                <td width="15%"><b><u>Date</u></b></td>
                <td><u><em><?php echo split_date($vD[$i]);?></em></u></td>
              </tr>
              <tr style="font-size:12px;">
                <td align="left"><strong>Doctor's Notes</strong></td>
                <td><?php echo $row_rsAllOPD['opdDcNotes'];?></td>
              </tr>
              <tr style="font-size:12px;">
                <td align="left"><strong>Nurse's Notes</strong></td>
                <td><?php echo $row_rsAllOPD['opdNsNotes'];?></td>
              </tr>
              <tr style="font-size:12px;">
                <td align="left"><strong>Dietitian’s Notes</strong></td>
                <td><?php echo $row_rsAllOPD['opdDietNotes'];?></td>
              </tr>
              <tr style="font-size:12px;">
                <td align="left"><strong>Diet & Drug Compliance</strong></td>
                <td><?php echo $row_rsAllOPD['opdDDC'];?></td>
              </tr>
              
              <tr style="font-size:12px;">
                <td><strong>Other</strong></td>
                <td><?php echo $row_rsAllOPD['opdOpinion'];?></td>
              </tr>
              <tr style="font-size:12px;">
                <td><strong>Next Visit Date</strong></td>
                <td><?php echo split_date($row_rsAllOPD['opdNextVisit']);?></td>
              </tr>
              <tr style="font-size:3px;">
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
            </table>
          <?php
	}
?>        </td>
      </tr>
    </table>
    </fieldset></td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
</table>

</body>
</html>
<?php
mysql_free_result($rsPatient);
?>
