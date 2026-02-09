<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 

 ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];

if (isset($_POST['Date1'])) {
	$Date1 = (get_magic_quotes_gpc()) ? $_POST['Date1'] : addslashes($_POST['Date1']);
}
if (isset($_POST['Date2'])) {
	$Date2 = (get_magic_quotes_gpc()) ? $_POST['Date2'] : addslashes($_POST['Date2']);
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

function getTestResult($vId,$tId) 
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsLabTest = "
			SELECT labtResult 
				FROM tbl_smt_lab, tbl_smt_labtest 
				WHERE tbl_smt_lab.labId = tbl_smt_labtest.labId  
				AND tstId = $tId  
				AND vstId = $vId";
	$rsLabTest = mysql_query($query_rsLabTest, $smtlab_conn) or die(mysql_error());
	$row_rsLabTest = mysql_fetch_assoc($rsLabTest);
	$totalRows_rsLabTest = mysql_num_rows($rsLabTest);
	if($totalRows_rsLabTest>0)
		return $row_rsLabTest['labtResult'];
	else
		return "0";
}

function getMedicineResult($pId, $vId, $mId) 
{
	$prdId = $mId;
	
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsMedicine = "
			SELECT sdId 
				FROM sale_master, sale_details
				WHERE sale_master.smId = sale_details.smId 
				AND pntId = $pId
				AND vstId = $vId				  
				AND prdId IN (" . $prdId . ")";
	$rsMedicine = mysql_query($query_rsMedicine, $smtlab_conn) or die(mysql_error());
	$row_rsMedicine = mysql_fetch_assoc($rsMedicine);
	$totalRows_rsMedicine = mysql_num_rows($rsMedicine);
	return $totalRows_rsMedicine;
}

/*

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
  
 */ 
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsP = "SELECT * 
FROM tbl_smt_patient, tbl_smt_visit, tbl_smt_opd, tbl_smt_opd_history, tbl_smt_opd_eye, tbl_smt_survey   
WHERE tbl_smt_visit.vstId = tbl_smt_opd.vstId 
AND tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_opd.opdId = tbl_smt_opd_history.opdId 
AND tbl_smt_opd.opdId = tbl_smt_opd_eye.opdId 
AND tbl_smt_survey.srvyId = tbl_smt_patient.srvyId 
AND LEFT(vstDate,10) BETWEEN '" . mysql2table($Date1) . "' AND '" . mysql2table($Date2) . "'";
$rsP = mysql_query($query_rsP, $smtlab_conn) or die(mysql_error());
$row_rsP = mysql_fetch_assoc($rsP);
$totalRows_rsP = mysql_num_rows($rsP);


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient's Stats Report</title>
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
    <td align="center" ><span class="style10" >Diabetes Hospital &amp; Research Center<br />
      </span></td>
  </tr>
  <tr valign="middle">
    <td align="center" >Patient Stats Report</td>
  </tr>
</table>
<br />

<table border="1" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <th colspan="8" align="center" bgcolor="#D7B0B0">PERSONAL INFORMATION</th>
    <th height="20" colspan="9" align="center" bgcolor="#D7B0B0">DIAGNOSIS &amp; VITAL SIGNS</th>
    <th height="20" colspan="6" align="center" bgcolor="#D7B0B0">MEDICINE</th>
    <th colspan="5" align="center" bgcolor="#D7B0B0">TEST DETAIL</th>
    <th colspan="2" align="center" bgcolor="#D7B0B0">FOOT - EYE</th>
    <th align="center" bgcolor="#D7B0B0">NOTES</th>
  </tr>
  <tr style="font-size:11px; font-family:'Times New Roman'; font-weight:bold;">
    <td align="center" bgcolor="#E1C4C4">S.No</td>
    <td align="center" bgcolor="#E1C4C4">DHN</td>
    <td align="center" bgcolor="#E1C4C4">Age</td>
    <td align="center" bgcolor="#E1C4C4">Gender</td>
    <td align="center" bgcolor="#E1C4C4">Address</td>
    <td align="center" bgcolor="#E1C4C4">Mobile No</td>
    <td align="center" bgcolor="#E1C4C4">Survey</td>
    <td align="center" bgcolor="#E1C4C4">Visit Date</td>
    <td align="center" bgcolor="#E1C4C4">Height</td>
    <td align="center" bgcolor="#E1C4C4">Weight</td>
    <td align="center" bgcolor="#E1C4C4">BP</td>
    <td align="center" bgcolor="#E1C4C4">Pulse</td>
    <td height="20" align="center" bgcolor="#E1C4C4">DM</td>
    <td align="center" bgcolor="#E1C4C4">HTN</td>
    <td align="center" bgcolor="#E1C4C4">Hyper<br />
    Cholestrol</td>
    <td align="center" bgcolor="#E1C4C4">IHD</td>
    <td align="center" bgcolor="#E1C4C4">Otder<br />
    Vitals</td>
    <td height="20" align="center" bgcolor="#E1C4C4">    9/10/<br />
    92/93</td>
    <td align="center" bgcolor="#E1C4C4"> 55/56</td>
    <td align="center" bgcolor="#E1C4C4"> 6/7/8</td>
    <td align="center" bgcolor="#E1C4C4"> 105/106</td>
    <td align="center" bgcolor="#E1C4C4"> 100</td>
    <td align="center" bgcolor="#E1C4C4"> 32/33</td>
    <td height="20" align="center" bgcolor="#E1C4C4">Blood    Sugar (F)</td>
    <td align="center" bgcolor="#E1C4C4">Blood Sugar ( R)</td>
    <td align="center" bgcolor="#E1C4C4">LDL</td>
    <td align="center" bgcolor="#E1C4C4">TG (Triglyceride)</td>
    <td align="center" bgcolor="#E1C4C4">HBA1C</td>
    <td height="20" align="center" bgcolor="#E1C4C4">Vision</td>
    <td align="center" bgcolor="#E1C4C4">Foot Exam/Status</td>
    <td align="center" bgcolor="#E1C4C4">Dietitian's notes</td>
  </tr>
<?php 
$i = 1;
do
{

?>  
  <tr style="font-size:12px;">
    <td align="center" bgcolor="#FFFF99"><?php echo $i; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['pntId']; ?></td>
    <td align="center" bgcolor="#E4E4E4"><?php 
				findAge($row_rsP['pntDOB']);
			?>
    </td>
    <td align="center" bgcolor="#FFFF99"><?php echo $gender = $row_rsP['pntGender']; ?></td>
    
<td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['pntAddress']; ?></td>
<td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['pntContactNo']; ?></td>
<td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['srvyName']; ?></td>
<td align="center" bgcolor="#FFFF99" nowrap style="font-size:10px;"><?php echo split_date(substr($row_rsP['vstDate'],0,10)) . " " . substr($row_rsP['vstDate'],11,5); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['opdhVheight']; ?>    </td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['opdhVweight']; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['opdhVbp']; ?>      </td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['opdhVpulse']; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php if($row_rsP['opdhDdm']==2) echo "0"; else echo $row_rsP['opdhDdm']; ?>    </td>
    <td align="center" bgcolor="#FFFF99"><?php if($row_rsP['opdhDhtn']==2) echo "0"; else echo $row_rsP['opdhDhtn']; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php if($row_rsP['opdhDhyper']==2) echo "0"; else echo $row_rsP['opdhDhyper']; ?>    </td>
    <td align="center" bgcolor="#FFFF99"><?php if($row_rsP['opdhDihd']==2) echo "0"; else echo $row_rsP['opdhDihd']; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['opdhDother']; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getMedicineResult($row_rsP['pntId'], $row_rsP['vstId'], "9,10,92,93"); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getMedicineResult($row_rsP['pntId'], $row_rsP['vstId'], "55,56"); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getMedicineResult($row_rsP['pntId'], $row_rsP['vstId'], "6,7,8"); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getMedicineResult($row_rsP['pntId'], $row_rsP['vstId'], "105,106"); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getMedicineResult($row_rsP['pntId'], $row_rsP['vstId'], "100"); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getMedicineResult($row_rsP['pntId'], $row_rsP['vstId'], "32,33"); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getTestResult($row_rsP['vstId'], 59); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getTestResult($row_rsP['vstId'], 60); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getTestResult($row_rsP['vstId'], 30); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getTestResult($row_rsP['vstId'], 27); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo getTestResult($row_rsP['vstId'], 61); ?></td>
    <td align="center" bgcolor="#FFFF99"><?php if($row_rsP['opdeVision']!="") echo "1"; else echo "0"; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php echo $row_rsP['opdeFoot']; ?></td>
    <td align="center" bgcolor="#FFFF99"><?php if($row_rsP['opdDietNotes']!="") echo "1"; else echo "0"; ?></td>
  </tr>
<?php
$i++;
} while($row_rsP = mysql_fetch_assoc($rsP));
?>
</table>
</body>
</html>
<?php
mysql_free_result($rsP);
?>
