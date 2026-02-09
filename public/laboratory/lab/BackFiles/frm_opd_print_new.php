<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 



 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];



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



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AIMS | Patient Notes Report</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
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
.style11 {font-size: 25px; color:#000;}
.style1 {color: #000;}

-->
</style>
</head>

<body>

<table width="80%" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr valign="middle">
 
    <td align="center" ><span class="style10" >AIMS DIABETES HOSPITAL &amp;<br />
Research Center<br />
      </span></td>
  </tr>
  <tr valign="middle">
    <td align="center" >LAB MONITORING REPORT </td>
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
			?>    </td>
    <td align="center">Contact No</td>
    <td align="center"><strong><?php echo $row_rsPatient['pntContactNo']; ?></strong></td>
  </tr>
</table>
<br />


<table border="1" align="center" cellpadding="2" cellspacing="0">
            <tr>
              <td colspan="5" rowspan="2" align="center"><strong class="style11">TESTS</strong></td>
              <td align="center" colspan="<?php echo $totalRows_rsLabDate;?>"><strong class="style1">DATES</strong></td>
            </tr>
            <tr>
              <?php 
        do 
        { ?>
              <td align="center" bgcolor="#F5F5F5"><span style="font-size:11px; color:#000;"><?php echo split_Date_Year($row_rsLabDate['labDateIn']); ?></span></td>
              <?php 
        } while ($row_rsLabDate = mysql_fetch_assoc($rsLabDate)); ?>
            </tr>

			<tr>
				<td rowspan="2" bgcolor="#F5F5F5"><strong>Group</strong></td>
				<td rowspan="2" bgcolor="#F5F5F5"><strong>Test</strong></td>
				<td rowspan="2" bgcolor="#F5F5F5"><strong>Range / Units </strong></td>
				<td colspan="2" bgcolor="#F5F5F5"><strong>BP</strong></td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getBP($lbId[$i]);?> </td>
						  <?php 
						}?>
	    </tr>
			  <tr>
				<td colspan="2" align="center" bgcolor="#F5F5F5" style="font-size:12px;"><strong>Weight</strong></td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getWeight($lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" bgcolor="#F5F5F5" style="font-size:13px;"><strong>CBC</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Hemoglobin</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">M:14-16 F:12-14 g/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(47,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">MCV</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">M:77-91 F:77-91 Fl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(99,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">WBC</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">4000-11000 /cmm</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(48,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Platelets</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">150000-400000 /cmm</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(97,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="3" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Diabetic Profile</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">FBS</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">70-110 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(59,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">RBS</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">80-160 md/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(60,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">HbA1c</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">6.5-6.8%</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(61,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Lipids</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Cholesterol</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">150-220 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(76,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">LDL</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">Less than 150    mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(30,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">HDL</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">M:35-55    F:45-65 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(29,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Triglycerides</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">80-150 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(27,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="2" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Renal</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Urea</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">10-50 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(32,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Creatinine</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">0.6-1.2 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(33,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="3" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Electrolytes</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Sodium</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">135-145 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(117,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Potassium</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">3.5-5.5 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(118,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Chloride</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">98-108 Mmol/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(119,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Liver</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Bilirubin</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">1-1.1 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">ALT</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">Upto 40 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(36,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">AST</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">10-40 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">&#612;GT</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">9-48 U/L</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="3" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Thyroid</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">FT3</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">2.17-3.34    Pg/mL</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(109,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">FT4</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">0.82-1.63    ng/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(110,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">TSH</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">0.4-4.0 ulU/ml</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(77,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="4" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Nutrition</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Calcium</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">8.6-10.3 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(123,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Vit. D3</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">8.9-44.7 mg/dl</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(78,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Vit. B12</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">200-500 Pg/mL</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Ferritin</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">M:22-340    F:6-115 ng/ml</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(79,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td rowspan="2" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Urine</strong></td>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Urine R/E </td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(0,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
				<td bgcolor="#F5F5F5" style="font-size:13px;">Microalbumin</td>
				<td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">0-26 mg/l</td>
				<?php 
						for($i=0;$i<$totalRows_rsLabDate;$i++) 
						{ ?>
						  <td align="center" style="font-size:12px;"><?php echo getTestsResult(34,$lbId[$i]);?> </td>
						  <?php 
						}?>
			  </tr>
			  <tr>
			    <td rowspan="7" bgcolor="#F5F5F5" style="font-size:13px;"><strong>Others</strong></td>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
			  <tr>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
			  <tr>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
			  <tr>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
			  <tr>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
			  <tr>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
			  <tr>
			    <td bgcolor="#F5F5F5" style="font-size:13px;">&nbsp;</td>
			    <td colspan="3" nowrap="nowrap" bgcolor="#F5F5F5" style="font-size:12px;">&nbsp;</td>
			    <?php for($i=0;$i<$totalRows_rsLabDate;$i++){ ?><td align="center" style="font-size:12px;">&nbsp;</td> <?php }?>
  </tr>
</table>

</body>
</html>
<?php
mysql_free_result($rsPatient);
?>
