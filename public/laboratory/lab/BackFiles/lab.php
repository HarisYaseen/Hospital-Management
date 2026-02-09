<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,5";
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
	case 5: 
		$usrGrp="5";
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

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsLabDates = "SELECT DISTINCT LEFT(labDateIn,10) labDateIn FROM tbl_smt_lab ORDER BY labDateIn DESC";
$rsLabDates = mysql_query($query_rsLabDates, $smtlab_conn) or die(mysql_error());
$row_rsLabDates = mysql_fetch_assoc($rsLabDates);
$totalRows_rsLabDates = mysql_num_rows($rsLabDates);

$slt_labDateIn = date('Y-m-d');

if (isset($_GET['slt_labDateIn'])) {

  $slt_labDateIn = (get_magic_quotes_gpc()) ? $_GET['slt_labDateIn'] : addslashes($_GET['slt_labDateIn']);

}
 
function mysql2table($date) 
{           
	if(strpos($date,'-')<>4)
	{
		$new = explode("-",$date);
		$a=array ($new[2], $new[1], $new[0]);
		return $n_date=implode("-", $a);
	} 
	else 
		return $date;
}
function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}
//--------------------------------------------------rs_worksheet
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_worksheet = "SELECT * FROM tbl_smt_patient, tbl_smt_fees, tbl_smt_visit 
WHERE tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND tbl_smt_fees.vstId = tbl_smt_visit.vstId 
AND ftlId = 4 
AND LEFT(feeDate,10) = '" . $slt_labDateIn . "'";
$rs_worksheet = mysql_query($query_rs_worksheet, $smtlab_conn) or die(mysql_error());
$row_rs_worksheet = mysql_fetch_assoc($rs_worksheet);
$totalRows_rs_worksheet = mysql_num_rows($rs_worksheet);

?>

<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   
<script language="javascript">
function disRct()
{
	document.form1.pnt_Name.disabled = 1;
	document.form1.rct_SerialNo.disabled = 0;
}
function disPnt()
{
	document.form1.pnt_Name.disabled = 0;
	document.form1.rct_SerialNo.disabled = 1;
}
function sltChange()
{
	document.frm_labDate.action = location.href;
	document.frm_labDate.submit();
}
</script>
   <title>SMARTHealth | LABORATORY</title>
   <style type="text/css">
<!--
.style12 {font-family: Georgia, "Times New Roman", Times, serif}
-->
   </style>
   
 <link href="css/style.css" rel="stylesheet" type="text/css" />
<script src="shortcut.js" type="text/javascript"></script>

<script language="javascript">
shortcut.add("Ctrl+R",function() {
	//alert("Hello!");
	//window.open("prm_pnt_reg.php");
	document.frm_reg.action='aims_reg.php';
	document.frm_reg.submit();
});
</script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
<style type="text/css">
<!--
.style4 {font-size: 12px}
.style15 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style16 {color: #FFFFFF}
.style17 {
	color: #FFFFFF;
	font-family: Verdana, Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.style22 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 14px; font-weight: bold; color: #FFFFFF; }
.style23 {font-size: 12px; font-family: Verdana, Arial, Helvetica, sans-serif; }
body {
	background-image: url(images/bg.png);
}
-->
</style>
</head>
</head>
<body>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td width="30%" align="left"><table width="100%" cellpadding="7" cellspacing="1" bgcolor="#000000">
    <td align="center" valign="top" bgcolor="#6296CA"><span class="style15 style4 style16">Select the Date</span></td>
      <td align="center" valign="top" bgcolor="#E1EBF4"><form action="" method="get" name="frm_labDate" class="style15 style4 style16" id="frm_labDate">
          <select name="slt_labDateIn" id="slt_labDateIn"  onchange="sltChange()" style="background-color:#E6E6E6;">
            <option value="<?php echo date('Y-m-d');?>"  selected="selected">Today</option>
            <?php
do {  
?>
            <option value="<?php echo $row_rsLabDates['labDateIn'];?>" <?php if($row_rsLabDates['labDateIn'] == $slt_labDateIn){?>selected="selected" <?php }?>><?php echo split_Date($row_rsLabDates['labDateIn']);?></option>
            <?php
} while ($row_rsLabDates = mysql_fetch_assoc($rsLabDates));
  $rows = mysql_num_rows($rsLabDates);
  if($rows > 0) {
      mysql_data_seek($rsLabDates, 0);
	  $row_rsLabDates = mysql_fetch_assoc($rsLabDates);
  }
?>
          </select>
          <br />
      </form></td>
  </table>      </td>
    <td width="43%" align="center"><form id="form1" name="form1" method="get" action="labMain.php">
      <table border="0" align="right" cellpadding="7" cellspacing="1" bgcolor="#000000">
        <tr>
          <td bgcolor="#6296CA"><span class="style17">Lab No</span></td>
          <td bgcolor="#E1EBF4"><input name="labId" type="text" id="labId" size="10" /></td>
          <td bgcolor="#E1EBF4"><input name="button" type="submit" id="button" value="Search" /></td>
        </tr>
      </table>
    </form>    </td>
    <td width="27%" align="right"><form id="form1" name="form1" method="get" action="rpt_lab_DHN.php">
      <table border="0" cellpadding="7" cellspacing="1" bgcolor="#000000">
        <tr>
          <td bgcolor="#6296CA"><span class="style17">Reg No.</span></td>
          <td bgcolor="#E1EBF4"><input name="pntId" type="text" id="pntId" size="10" /></td>
          <td bgcolor="#E1EBF4"><input name="button" type="submit" id="button" value="Search" /></td>
        </tr>
      </table>
    </form></td>
  </tr>
  <tr>
    <td colspan="3" align="left"><table width="100%" border="0" align="center" cellpadding="7" cellspacing="1" id="rpt_table">
      <tr>
        <th width="4%" align="center" bgcolor="#6296CA" class="style17">#</th>
        <th width="8%" align="center" bgcolor="#6296CA" class="style17"><strong>Lab No.</strong></th>
        <th width="8%" align="center" bgcolor="#6296CA" class="style17">Reg No.</th>
        <th width="10%" align="center" bgcolor="#6296CA" class="style17"><strong>Date</strong></th>
        <th width="20%" align="center" bgcolor="#6296CA" class="style17"><strong>Patient Name </strong></th>
        <th width="35%" align="center" bgcolor="#6296CA" class="style17"><strong>Tests</strong></th>
        <th width="15%" align="center" bgcolor="#6296CA" class="style17"><strong>Ref. By </strong></th>
      </tr>
      <?php $total = 1; $x=0;
if($totalRows_rs_worksheet>0)
{
         do { ?>
      <tr bgcolor="#FFE9D2">
        <th align="center" bgcolor="#E1EBF4"><?php echo $total; ?></th>
        <?php
    //--------------------------------------------------rs_tstIDs
    $feeId = $row_rs_worksheet['feeId'];
    
    mysql_select_db($database_smtlab_conn, $smtlab_conn);
    $query_rs_tests = sprintf("
    SELECT tbl_smt_lab.labId, tstName 
    FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup, tbl_smt_fees 
    WHERE tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
    AND tbl_smt_labtest.feeId = tbl_smt_fees.feeId 
    AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
    AND tstIsShow = 1
    AND tbl_smt_labtest.feeId = %s", $feeId);
    $rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
    $row_rs_tests = mysql_fetch_assoc($rs_tests);
    $totalRows_rs_tests = mysql_num_rows($rs_tests);
    $labId = $row_rs_tests['labId'];
    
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
    //--------------------------------------------------rs_tstIDs END
    ?>
        <td align="center" bgcolor="#E1EBF4"><a href="labMain.php?labId=<?php echo $labId;?>" class="style15 style4"><strong><?php echo $labId; ?></strong></a></td>
        <td align="center" bgcolor="#E1EBF4"><span class="style15 style4"><?php echo $row_rs_worksheet['pntId']; ?></span></td>
        <td align="center" bgcolor="#E1EBF4"><span class="style23 style4"><?php echo split_Date($row_rs_worksheet['feeDate']); ?></span></td>
        <td bgcolor="#E1EBF4"><span class="style15 style4"><?php echo $row_rs_worksheet['pntName']; ?></span></td>
        <td bgcolor="#E1EBF4" class="style23 style4"><?php 
            $f=0;
            do 
            { ?>
            <?php 	
                    //echo "<span style='background:#FFFFFF;'>";
                    echo $f+1;
                    echo ")</span><b>" . $ar_tests[$f] . " </b>&nbsp;";
                    $f++; 
        } while ($f<count($ar_tests)); ?>        </td>
        <td bgcolor="#E1EBF4"><span class="style23 style4"><?php echo $row_rs_worksheet['ref_Name']; ?></span></td>
        <?php 
		$total++;
		} while ($row_rs_worksheet = mysql_fetch_assoc($rs_worksheet)); 
		
}
?>
      <tr>
        <th colspan="6" align="right">TOTAL PATIENTS</th>
        <th align="center" ><?php echo $total-1; ?></th>
      </tr>
    </table></td>
  </tr>
</table>

</body>

</html>
