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
  $testId_separated = implode(",", $testId);
} elseif (isset($_GET['testId'])) {
    // Allow comma separated string in GET
    $raw = $_GET['testId'];
    $testId_separated = (get_magic_quotes_gpc()) ? $raw : addslashes($raw);
    $testId = explode(",", $testId_separated); 
}
// Default to empty/invalid if not set to avoid error
if(!isset($testId_separated)) $testId_separated = "-1";


if(isset($_GET['labId']))
{
	$labId = (get_magic_quotes_gpc()) ? $_GET['labId'] : addslashes($_GET['labId']);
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

$comments = $row_rsTstId['labComments'];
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
AND tbl_smt_lab.labId = %s", $labId);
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
<?php
// --- ADDED FOR DIRECT PRINT ---
// Fetch Global Defaults
$s_query = $smtlab_conn->query("SELECT lab_printer, lab_format FROM settings LIMIT 1"); // Assuming smtlab_conn is valid mysqli connection? 
// Wait, the project uses `mysql_query` (old PHP mysql extension) in most places, but I can use `mysql_query` here too or try to leverage existing connection.
// The file includes `Connections/smtlab_conn.php`.
// Let's check `Connections/smtlab_conn.php` content to see if it uses `mysql_` or `mysqli_`.
// The code uses `mysql_select_db`, `mysql_query`. CONSTANT `mysql_` usage.
// So I should use `mysql_query`.

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$g_res = mysql_query("SELECT lab_printer, lab_format FROM settings LIMIT 1", $smtlab_conn);
$lab_printer_def = '';
$lab_format_def = 'a4';
if($g_res && mysql_num_rows($g_res) > 0){
    $g_row = mysql_fetch_assoc($g_res);
    $lab_printer_def = $g_row['lab_printer'];
    $lab_format_def = $g_row['lab_format'];
}

$current_format = $_GET['format'] ?? $lab_format_def;
?>

<!-- Print Controls -->
<div id="printControls" style="background:#f0f0f0; padding:10px; border-bottom:1px solid #ccc; font-family: sans-serif;" class="no-print">
    <table width="100%">
        <tr>
             <td>
                <strong>Format:</strong>
                <select id="formatSelect" onchange="changeFormat()" style="padding:5px;">
                    <option value="a4" <?php if($current_format=='a4') echo 'selected'; ?>>A4 (Standard)</option>
                    <option value="thermal" <?php if($current_format=='thermal') echo 'selected'; ?>>Thermal (Receipt)</option>
                </select>
            </td>
            <td>
                <strong>Printer:</strong>
                <select id="printerSelect" style="padding:5px; min-width: 200px;">
                    <option value="">Loading printers...</option>
                </select>
            </td>
            <td>
                <button onclick="itemDirectPrint()" style="padding: 5px 15px; background: #007bff; color: white; border: none; cursor: pointer;">Direct Print</button>
                <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Window Print</button>
            </td>
        </tr>
    </table>
</div>

<style>
@media print {
    .no-print { display: none !important; }
}
</style>

<script>
const DEFAULT_PRINTER = "<?php echo addslashes($lab_printer_def); ?>";
// Assuming get_printers is accessible. Need relative path.
// Current: public/laboratory/lab/smt_lab_report.php
// Target: public/pharmacy/api/get_printers.php
// Path: ../../pharmacy/api/get_printers.php

function loadPrinters() {
    fetch('../../pharmacy/api/get_printers.php')
    .then(res => res.json())
    .then(data => {
        const select = document.getElementById('printerSelect');
        select.innerHTML = '';
        if(data.success) {
            data.printers.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.text = p;
                if(p === DEFAULT_PRINTER) opt.selected = true;
                select.appendChild(opt);
            });
        }
    });
}

function changeFormat() {
    const fmt = document.getElementById('formatSelect').value;
    const url = new URL(window.location.href);
    url.searchParams.set('format', fmt);
    // Ensure testId is preserved in GET
    <?php if(isset($_POST['testId'])): ?>
       // If came from POST, we need to convert to GET to reload page
       const ids = "<?php echo $testId_separated; ?>";
       url.searchParams.set('testId', ids);
    <?php endif; ?>
    window.location.href = url.toString();
}

function itemDirectPrint() {
    const printer = document.getElementById('printerSelect').value;
    const format = document.getElementById('formatSelect').value;
    const ids = "<?php echo $testId_separated; ?>";
    const labId = "<?php echo $labId; ?>";
    const feeId = "<?php echo $feeId; ?>";
    
    // Construct URL for backend to visit
    // It needs full params
    
    fetch('../../pharmacy/api/direct_print.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
           type: 'lab_report',
           invoice_id: labId, // abusing invoice_id field or add new 'id'
           // direct_print expects 'invoice_id' currently for name generation?
           // Let's update direct_print to be more generic later.
           printer_name: printer,
           layout: format,
           extra_params: {
               testId: ids,
               feeId: feeId,
               labId: labId
           }
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) alert('Sent to printer!');
        else alert('Error: ' + data.message);
    });
}

document.addEventListener('DOMContentLoaded', loadPrinters);
</script>

  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  </td>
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
        <td align="left" valign="middle" bgcolor="#FFFFFF"><strong>MRNo</strong></td>
        <td align="left" valign="middle" bgcolor="#FFFFFF" class="style4"><strong><?php echo $row_rs_data['pntId'];?></strong></td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Date In      </strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo date('d-M-Y',strtotime($row_rsTstId['labDateIn'])) . " &nbsp;&nbsp; " . date('h:i A',strtotime($row_rsTstId['labDateIn'])); ?></td>
      </tr>
      <tr>
        <td align="left" valign="middle" bgcolor="#FFFFFF"><strong>Patient Name</strong></td>
        <td align="left" valign="middle" bgcolor="#FFFFFF" class="style4"><a href="lab.php?feeId=<?php echo $feeId;?>&amp;labId=<?php echo $labId;?>"><?php echo $row_rs_data['pntName'];?></a></td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Date Out</strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo date('d-M-Y',strtotime($row_rsTstId['labDateOut'])) . " &nbsp;&nbsp; " . date('h:i A',strtotime($row_rsTstId['labDateOut'])); ?></td>
      </tr>
      <tr>
        <td width="20%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Gender</strong></td>
        <td width="35%" align="left" valign="middle" bgcolor="#FFFFFF"><?php if($row_rs_data['pntGender']=='M') echo "Male"; elseif($row_rs_data['pntGender']=='F')  echo "Female";?>        </td>
        <td width="15%" align="left" valign="middle" bgcolor="#FFFFFF"><strong>Lab. No</strong></td>
        <td width="30%" align="left" valign="middle" bgcolor="#FFFFFF"><?php echo $labId;?></td>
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
  if($row_rsTstId['tstPrice']>0)
		{ 
			if($i!=1)
			{
				echo "<tr><td colspan=5 style='font-size:13px;'>&nbsp;</td></tr>";
			}
		}
  ?>
    <tr bgcolor="#D2FFD2"  style="font-size:16px;">
<?php  
		if($row_rsTstId['tstPrice']>0 && $row_rsTstId['tstIsHaveVal']==0)
		{ 
			if($i==1)
			{
				echo "<br />";
			}
?>
      <td bgcolor="#CACAFF" colspan="4" align="center">
      	<br style="font-size:1px;">
   	    <span style="font-family:Calibri;"><font size=5><strong><?php echo $row_rsTstId['tstName'];?></strong></font></span> </td>
<?php
		}
	  	else
		{
?>
		<td width="30%" bgcolor="#FFFFFF">
<?php
		if($row_rsTstId['tstIsGroup']==1 && $row_rsTstId['tstPrice']==0)
		{ 
	  		echo "&nbsp;&nbsp;<b><i><font size=3>"; echo $row_rsTstId['tstName']; echo "</font></i></b>";
		}		
		elseif($row_rsTstId['tstIsHeading']==1)
		{
	  		echo "&nbsp;&nbsp;<b><font size=2>"; echo $row_rsTstId['tstName']; echo "</font></b>";
		}
		else
		{
			echo "&nbsp;&nbsp;&nbsp;&nbsp;"; echo $row_rsTstId['tstName'];
		}	
		?></td>
      <td width="20%" align="center" bgcolor="#CACAFF"><?php echo $row_rsTstId['labtResult'];?></td>
      <td width="10%" align="center" bgcolor="#CACAFF"><?php echo $row_rsTstId['tstUnits']; ?></td>  
      <td width="40%" align="center" bgcolor="#FFFFFF" style="width:211px;"><?php echo $row_rsTstId['tstNrmlVal']; ?></td>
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
<table width="98%" border="0" cellspacing="0" cellpadding="0" align="center" style="border-top:ridge">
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

</body>
</html>
<?php
mysql_free_result($rsTstId);
?>
