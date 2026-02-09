<?php require_once('Connections/smtlab_conn.php'); ?>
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

$testId = "-1";
if (isset($_POST['testId'])) {
  $testId = (get_magic_quotes_gpc()) ? $_POST['testId'] : addslashes($_POST['testId']);
}
//echo $testId;
//print_r($testId);
$testId_separated = implode(",", $testId);
//echo $testId_separated;


if(isset($_GET['vstId']))
{
	$vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}

if(isset($_GET['feeId']))
{
	$feeId = (get_magic_quotes_gpc()) ? $_GET['feeId'] : addslashes($_GET['feeId']);
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsTstId = "
SELECT * 
FROM tbl_smt_testlookup, tbl_smt_labtest, tbl_smt_lab
WHERE tbl_smt_labtest.tstId = tbl_smt_testlookup.tstId 
AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
AND labtId IN (" . $testId_separated . ") 
ORDER BY tstListNo";
$rsTstId = mysql_query($query_rsTstId, $smtlab_conn) or die(mysql_error());
$row_rsTstId = mysql_fetch_assoc($rsTstId);
$totalRows_rsTstId = mysql_num_rows($rsTstId);

$comments = $row_rsTstId['lab_Comments'];
$specimen = $row_rsTstId['labSpecimen'];


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_data = sprintf("
	SELECT * FROM tbl_smt_patient, tbl_smt_fees, tbl_smt_visit 
WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_fees.vstId = tbl_smt_visit.vstId 
AND feeId = %s", $feeId);
$rs_data = mysql_query($query_rs_data, $smtlab_conn) or die(mysql_error());
$row_rs_data = mysql_fetch_assoc($rs_data);
$totalRows_rs_data = mysql_num_rows($rs_data);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_tests = sprintf("
	SELECT tstName 
FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup 
WHERE tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
AND tstIsShow = 1 
AND labtId IN (" . $testId_separated . ") 
AND tstIsShow =1 
AND tbl_smt_lab.vstId = %s", $vstId);
$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
$row_rs_tests = mysql_fetch_assoc($rs_tests);
$totalRows_rs_tests = mysql_num_rows($rs_tests);

$ar_tests = array();
$j=0;
$ids="";
		do 
	 	{ 
			$ar_tests[$j] = $row_rs_tests['tstName']; 
			$ids .= $ar_tests[$j] . ","; 
			$j++; 
		} while ($row_rs_tests = mysql_fetch_assoc($rs_tests)); 
$ar_tests = split(',',substr($ids,0,strlen($ids)-1));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Lab Report</title>
<style type="text/css">
<!--
body {
	background-color: #999999;
}
.style4 {font-family:Arial;font-size: 14px;}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: none;
	color: #FF0000;
}
a:active {
	text-decoration: none;
}
.style10 {	font-size: 23px;
	font-family:Arial;
	font-weight: bold;
}
.style11 {font-size: 17px;}
.style12 {font-family:Arial; font-size: 37px;}
-->
</style></head>
<body style="font-family:Calibri;">
<br />
<table width="100%" border="0">
<tr>
<td>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;  </p></td>
</tr>
</table>
<table width="98%" border="1" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td width="96%" align="right"><table width="100%" border="0" align="center" cellpadding="1" cellspacing="0">
      <tr>
        <td align="left" valign="middle" bgcolor="#FFFFFF" class="style10"><strong>Token No</strong></td>
        <td align="left" valign="middle" bgcolor="#FFFFFF" class="style4"><strong class="style10"><?php echo $row_rs_data['vstTokenNo'];?></strong></td>
        <td align="left" valign="middle" bgcolor="#FFFFFF">&nbsp;</td>
        <td align="left" valign="middle" bgcolor="#FFFFFF">&nbsp;</td>
      </tr>
      <tr>
        <td align="left" valign="middle" bgcolor="#FFFFFF"><strong>DHN</strong></td>
        <td align="left" valign="middle" bgcolor="#FFFFFF" class="style4"><strong><?php echo $row_rs_data['pntId'];?></strong></td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Date In      </strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo date('d-M-Y',strtotime($row_rsTstId['labDateIn'])) . " &nbsp;&nbsp; " . date('h:i A',strtotime($row_rsTstId['labDateIn'])); ?></td>
      </tr>
      <tr>
        <td align="left" valign="middle" bgcolor="#FFFFFF"><strong>Patient Name</strong></td>
        <td align="left" valign="middle" bgcolor="#FFFFFF" class="style4"><a href="lab.php"><?php echo $row_rs_data['pntName'];?></a></td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Date Out</strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo date('d-M-Y',strtotime($row_rsTstId['labDateOut'])) . " &nbsp;&nbsp; " . date('h:i A',strtotime($row_rsTstId['labDateOut'])); ?></td>
      </tr>
      <tr>
        <td width="20%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Gender</strong></td>
        <td width="35%" align="left" valign="middle" bgcolor="#FFFFFF"><?php if($row_rs_data['pntGender']=='M') echo "Male"; elseif($row_rs_data['pntGender']=='F')  echo "Female";?>        </td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Lab. No</strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo $row_rs_data['labId'];?></td>
      </tr>
      <tr>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Age </strong></td>
        <td width="40%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo $row_rs_data['pntAge'];?></td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Specimen</strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo $specimen;?></td>
      </tr>

    </table></td>
  </tr>
</table>


<br />
<br />

<table width="98%" border="0" align="center" cellpadding="2" cellspacing="1">
  
  
 
  <tr style="text-decoration:underline;">
    <td align="center" bgcolor="#FFCC66" class="style4"><strong><br />
      TEST<br />
      <br />
    </strong></td>
    <td align="center" bgcolor="#FFCC66" class="style4"><strong>RESULT</strong></td>
    <td align="center" bgcolor="#FFCC66" class="style4"><strong>Units</strong></td>
    <td align="center" bgcolor="#FFCC66" class="style4"><strong> Ref. Ranges</strong></td>
  </tr>
 <?php
 if($totalRows_rsTstId<2)
 {
 ?>
  
 <?php
	} 
  ?>
  <?php 
  $i=1;
  do { 
  if($row_rsTstId['tst_Price']>0)
		{ 
			if($i!=1)
			{
				echo "<tr><td colspan=5 style='font-size:13px;'>&nbsp;</td></tr>";
			}
		}
  ?>
    <tr bgcolor="#D2FFD2"  style="font-size:16px;">
<?php  
		if($row_rsTstId['tst_Price']>0 && $row_rsTstId['tst_IsHaveVal']==0)
		{ 
			if($i==1)
			{
				echo "<br />";
			}
?>
      <td colspan="4" align="left" valign="top" bgcolor="#CACAFF">
      	<br style="font-size:1px;">
      <span style="font-family:Calibri;">[{( <font size=5><strong><?php echo $row_rsTstId['tstName'];?></strong></font> )}]</span> </td>
<?php
		}
	  	else
		{
?>
		<td width="30%" valign="top" bgcolor="#FFFFFF">
<?php
		if($row_rsTstId['tst_IsGroup']==1 && $row_rsTstId['tst_Price']==0)
		{ 
	  		echo "&nbsp;&nbsp;<b><i><font size=3>"; echo $row_rsTstId['tstName']; echo "</font></i></b>";
		}		
		elseif($row_rsTstId['tst_IsHeading']==1)
		{
	  		echo "&nbsp;&nbsp;<b><font size=2>"; echo $row_rsTstId['tstName']; echo "</font></b>";
		}
		else
		{
			echo "&nbsp;&nbsp;&nbsp;&nbsp;"; echo $row_rsTstId['tstName'];
		}	
		?></td>
      <td width="20%" align="center" valign="top" bgcolor="#CACAFF"><?php echo $row_rsTstId['labtResult'];?></td>
      <td width="10%" align="center" valign="top" bgcolor="#CACAFF"><?php echo $row_rsTstId['tstUnits']; ?></td>  
      <td width="40%" align="center" valign="top" bgcolor="#FFFFFF" style="width:211px;"><?php echo $row_rsTstId['tstNrmlVal']; ?></td>
<?php
}
?>
    </tr>
    <?php 
	$i++;
	} while ($row_rsTstId = mysql_fetch_assoc($rsTstId)); ?>
</table>
 
<?php 
if($comments<>"")
{
?>
<table width="98%" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td><b>Note:</b> <i><?php echo $comments;?></i></td>
  </tr>
</table>
<?php
}
?>
<br />
<br />
<?php
if($totalRows_rsTstId<5)
{
	echo "<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />";
}
if($totalRows_rsTstId<10 && $totalRows_rsTstId>=5)
{
	echo "<br /><br /><br /><br /><br /><br /><br /><br /><br /><br /><br />";
}
?>
<table width="98%" align="center">
  <tr>
    <td align="right" style="font-family:Arial;">&nbsp;</td>
  </tr>
  <tr>
    <td align="right" style="font-family:Arial;">&nbsp;</td>
  </tr>
  <tr>
    <td align="left" style="font-family:Arial; font-size:11px;">&nbsp;</td>
  </tr>
  <tr>
    <td align="center" style="font-family:Arial; font-size:11px;">&nbsp;</td>
  </tr>
</table>
</body>
</html>
<?php
mysql_free_result($rsTstId);
?>
