<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];
if (isset($_GET['vstDate'])) {
	$vstDate = (get_magic_quotes_gpc()) ? $_GET['vstDate'] : addslashes($_GET['vstDate']);
}
if (isset($_POST['vstDate'])) {
	$vstDate = (get_magic_quotes_gpc()) ? $_POST['vstDate'] : addslashes($_POST['vstDate']);
}
$vstDateIn = "'" . $vstDate . "'";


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


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDoctor = "SELECT * FROM tbl_smt_doctor WHERE usrId = " . $usrId;
$rsDoctor = mysql_query($query_rsDoctor, $smtlab_conn) or die(mysql_error());
$row_rsDoctor = mysql_fetch_assoc($rsDoctor);
$totalRows_rsDoctor = mysql_num_rows($rsDoctor);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient Report</title>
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

<table width="98%" border="1" align="center" cellpadding="3" cellspacing="0" id="rpt_table">
  <tr>
    <th align="center" nowrap="nowrap">DHN</th>
    <td align="center"><strong><?php echo $row_rsPatient['pntId']; ?></strong></td>
    <th align="center">Name</th>
    <td align="left" nowrap="nowrap"><strong><?php echo strtoupper ($row_rsPatient['pntName']); ?></strong></td>
    <th align="center">Gender</th>
    <td align="center"><strong><?php echo $gender = $row_rsPatient['pntGender']; ?></strong></td>
    <th align="center">RegDate</th>
    <td align="center"><strong><?php echo split_date($row_rsPatient['pntRegDate']); ?></strong></td>
  </tr>
  <tr>
    <th align="center" nowrap="nowrap">Address</th>
    <td colspan="3" align="left"><strong><?php echo $row_rsPatient['pntAddress']; ?></strong></td>
    <th align="center">Age</th>
    <td align="center"><?php 
				findAge($row_rsPatient['pntDOB']);
			?>
            </td>
    <th align="center">Contact</th>
    <td align="center"><strong><?php echo $row_rsPatient['pntContactNo']; ?></strong></td>
  </tr>
  <tr>
    <th align="center" nowrap="nowrap">Clinic Date</th>
    <td align="left"><?php echo split_date(substr($vstDate,0,10)); ?></td>
    <th align="center" nowrap="nowrap">Other Visits</th>
    <td colspan="5" align="left"><?php do{
					?>
        <span style="background-color:#abcdef; font-size:12px;"><?php echo date('d-M-y',strtotime(split_date($row_rsOtherV['vDate'])));?></span>,
      <?php
            } while($row_rsOtherV = mysql_fetch_assoc($rsOtherV));?>    </td>
  </tr>
</table>
<br />
	
  <table width="98%" border="1" align="center" cellpadding="3" cellspacing="0">
    <tr>
      <td valign="top"><?php

		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOPDHistory = "SELECT * FROM tbl_smt_opd_history, tbl_smt_opd WHERE tbl_smt_opd_history.opdId = tbl_smt_opd.opdId AND vstId = " . $vI[0];
		$rsOPDHistory = mysql_query($query_rsOPDHistory, $smtlab_conn) or die(mysql_error());
		$row_rsOPDHistory = mysql_fetch_assoc($rsOPDHistory);
		$totalRows_rsOPDHistory = mysql_num_rows($rsOPDHistory);
		
		$opdhDdm = $row_rsOPDHistory['opdhDdm'];
		$opdhDhtn = $row_rsOPDHistory['opdhDhtn'];
		$opdhDihd = $row_rsOPDHistory['opdhDihd'];
		$opdhDhyper = $row_rsOPDHistory['opdhDhyper'];
		$opdhDother = $row_rsOPDHistory['opdhDother'];
		$opdDiagnosis = "";
		
		if($opdhDdm==1) 
			$opdDiagnosis .= "Diabetes Mellitus,";		
		if($opdhDhtn==1) 
			$opdDiagnosis .= "Hypertension,";		
		if($opdhDihd==1) 
			$opdDiagnosis .= "Ischemic Heart Disease,";		
		if($opdhDhyper==1) 
			$opdDiagnosis .= "Hypercholesterolemia,";		
		if($opdhDother!="") 
			$opdDiagnosis .= $opdhDother;		
		$opdDiagnosis_Print = str_replace(",","<br>",$opdDiagnosis);
	?>
              <table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">

                <tr>
                  <td bgcolor="#333333" style="font-family:'Courier New'; color:#FFFFFF;"><u><strong>Diagnosis</strong></u></td>
                </tr>
                <tr>
                  <td>
                  <?php echo $opdDiagnosis_Print; ?>                  </td>
                </tr>
            </table>
     </td>
    </tr>
</table>
<br />


<table width="98%" border="1" align="center" cellpadding="3" cellspacing="0">
<tr>
  <td valign="top">
<?php
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsOpdMed = "SELECT * FROM tbl_smt_opd_medicine, tbl_smt_opd WHERE tbl_smt_opd_medicine.opdId = tbl_smt_opd.opdId AND vstId = " . $vI[0];
		$rsOpdMed = mysql_query($query_rsOpdMed, $smtlab_conn) or die(mysql_error());
		$row_rsOpdMed = mysql_fetch_assoc($rsOpdMed);
		$totalRows_rsOpdMed = mysql_num_rows($rsOpdMed);
		
		if($totalRows_rsOpdMed>0)
		{
		?>
		<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
		  <tr>
		    <td colspan="8" bgcolor="#333333" style="font-family:'Courier New'; color:#FFFFFF;"><u><strong>Medications</strong></u></td>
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
		<?php
		}//end if
	?>
</td>
</tr>
</table>
<br />

<?php
		
		$opdhVbp = $row_rsOPDHistory['opdhVbp'];
		$opdhVweight = $row_rsOPDHistory['opdhVweight'];
		$opdhVheight = $row_rsOPDHistory['opdhVheight'];
		$opdhVbmi = $row_rsOPDHistory['opdhVbmi'];

	?>
        <table width="98%" border="0" align="center" cellpadding="3" cellspacing="0" id="rpt_table">

          <tr>
            <th align="center"><strong>Blood Pressure</strong></th>
            <td colspan="2" align="center"><?php echo $opdhVbp; ?> mmHg</td>
            <th align="center"><strong>Smoking Status</strong></th>
            <td colspan="2" align="center"><?php if($row_rsPatient['pntIsSmoking']==1) echo "Yes"; else echo "No";?></td>
          </tr>
          <tr>
            <th align="center"><strong>Weight</strong></th>
            <td align="center"><?php echo $opdhVweight; ?></td>
            <th align="center"><strong>Height</strong></th>
            <td align="center"><?php echo $opdhVheight; ?></td>
            <th align="center"><strong>BMI</strong></th>
            <td align="center"><?php echo $opdhVbmi; ?></td>
          </tr>
</table>
        <br />
        <table width="98%" border="1" align="center" cellpadding="3" cellspacing="0">
          <tr>
            <td valign="top"><?php

		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rsAllOPD = "SELECT * FROM tbl_smt_opd WHERE vstId = " . $vI[0];
		$rsAllOPD = mysql_query($query_rsAllOPD, $smtlab_conn) or die(mysql_error());
		$row_rsAllOPD = mysql_fetch_assoc($rsAllOPD);
		$totalRows_rsAllOPD = mysql_num_rows($rsAllOPD);
	?>
              <table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
                  <tr>
                    <td valign="bottom" bgcolor="#333333" style="font-family:'Courier New'; color:#FFFFFF;"><u><strong>Doctor's Notes</strong></u></td>
                  </tr>
                  <tr>
                    <td align="justify"><?php echo $row_rsAllOPD['opdDcNotes']; ?></td>
                  </tr>
                  <tr>
                    <td height="30" valign="bottom" bgcolor="#333333" style="font-family:'Courier New'; color:#FFFFFF;"><u><strong>Dietician's Notes</strong></u></td>
                  </tr>
                  <tr>
                    <td align="justify"><?php echo $row_rsAllOPD['opdDietNotes']; ?></td>
                  </tr>
                  <tr>
                    <td height="30" valign="bottom" bgcolor="#333333" style="font-family:'Courier New'; color:#FFFFFF;"><u><strong>Diabetes Nurse's Notes</strong></u></td>
                  </tr>
                  <tr>
                    <td align="justify"><?php echo $row_rsAllOPD['opdNsNotes']; ?></td>
                  </tr>
                  
                  <tr>
                    <td height="30" valign="bottom" bgcolor="#333333" style="font-family:'Courier New'; color:#FFFFFF;"><u><strong>Plan</strong></u></td>
                  </tr>
                  <tr>
                    <td align="justify"><?php echo $row_rsAllOPD['opdOpinion']; ?></td>
                  </tr>
                  
                 
              </table>
              
            </td>
          </tr>
        </table>
<br />


      <table width="95%" align="center">
  <tr>
    <td valign="top">Yours sincerely,</td>
  </tr>
  <tr>
    <td valign="top">&nbsp;</td>
  </tr>
  <tr>
    <td valign="top"><strong><?php echo $row_rsDoctor['docName'];?></strong><br />
    </td>
  </tr>
  <tr>
    <td valign="top" style="font-size:12px;">
    <pre><?php echo $row_rsDoctor['docDetail'];?></pre>
    </td>
  </tr>
</table>

</body>
</html>
<?php
mysql_free_result($rsPatient);
?>
