<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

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
	case 3: 
		$usrGrp="3";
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

	$startDate = "-1";
	$endDate = "-1";
	
	if (isset($_GET['Date1'])) 
	{
		$startDate = (get_magic_quotes_gpc()) ? $_GET['Date1'] : addslashes($_GET['Date1']);
	}
	
	if (isset($_GET['Date2'])) 
	{
		$endDate = (get_magic_quotes_gpc()) ? $_GET['Date2'] : addslashes($_GET['Date2']);
	}


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsFee = "SELECT tbl_smt_patient.pntId, pntName, vstId, vstDate, vstTokenNo, vstAmount FROM tbl_smt_patient, tbl_smt_visit 
WHERE tbl_smt_visit.pntId = tbl_smt_patient.pntId 
AND LEFT( vstDate, 10 ) >= '" . mysql2table($startDate) . "' 
AND LEFT( vstDate, 10 ) <= '" . mysql2table($endDate) . "'";
$rsFee = mysql_query($query_rsFee, $smtlab_conn) or die(mysql_error());
$row_rsFee = mysql_fetch_assoc($rsFee);
$totalRows_rsFee = mysql_num_rows($rsFee);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Accounts Detail</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="calendar_js.js" type="text/javascript"></script>

<script language="javascript">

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
body {
	background-image: url(images/bg.png);
}
a:link {
	text-decoration: none;
}
a:visited {
	text-decoration: none;
}
a:hover {
	text-decoration: underline;
}
a:active {
	text-decoration: none;
}
-->
</style></head>
<body>

<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td align="center"><h1>ACCOUNTS DETAIL </h1>
<h4>&nbsp;From&nbsp;&nbsp;&nbsp; <?php echo $startDate;?> &nbsp;&nbsp;&nbsp;to&nbsp;&nbsp;&nbsp; <?php echo $endDate;?></h4>
</td>
  </tr>
  <tr>
    <td align="left"><table width="100%" border="0" align="center" cellpadding="3" cellspacing="1" bgcolor="#333333">
      <tr>
        <td align="center" bgcolor="#FFCC66">#</td>
        <th align="center" bgcolor="#FFCC66">DHN</th>
        <th align="center" bgcolor="#FFCC66">Name</th>
        <th align="center" bgcolor="#FFCC66">Visit Date/Time</th>
        <th align="center" bgcolor="#FFCC66">OPD</th>
        <th align="center" bgcolor="#FFCC66">Lab</th>
        <th align="center" bgcolor="#FFCC66">Procedure</th>
        <th align="center" bgcolor="#FFCC66" id="last_th">Amount</th>
      </tr>
      <?php 
	  $subtotalLab = 0;
		$i=1;
	  do { ?>
      <tr>
        <td align="center" bgcolor="#ABCDEF"><?php echo $i;?></td>
        <td align="center" bgcolor="#ABCDEF"><?php echo $row_rsFee['pntId']; ?></td>
        <td bgcolor="#ABCDEF"><?php echo $row_rsFee['pntName']; ?></td>
        <td align="center" nowrap="nowrap" bgcolor="#ABCDEF" style="font-size:12px;"><?php echo split_Date(substr($row_rsFee['vstDate'],0,10)) . " " . substr($row_rsFee['vstDate'],11,5); ?></td>
        <td align="center" valign="top" bgcolor="#ABCDEF" style="font-size:11px;">
        <?php
        mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_opd = sprintf("
		SELECT opdFee, opdType, docName 	 
		FROM tbl_smt_opd, tbl_smt_doctor  
		WHERE tbl_smt_doctor.docId = tbl_smt_opd.docId 
		AND vstId = %s", $row_rsFee['vstId']);
		$rs_opd = mysql_query($query_rs_opd, $smtlab_conn) or die(mysql_error());
		$row_rs_opd = mysql_fetch_assoc($rs_opd);
		$totalRows_rs_opd = mysql_num_rows($rs_opd); 
		if($totalRows_rs_opd>0)
		{
		?>
			<table width="98%" border="1" cellpadding="3" cellspacing="0">
				<tr>
                  <td align="center" bgcolor="#CEE2F7"><strong>OPD Type</strong></td>
                  <td align="center" bgcolor="#CEE2F7"><strong>Price</strong></td>
                </tr>                
				<?php 
				$opdSum = 0;
                do { ?>
                <tr>
                	<td width="70%" bgcolor="#DBEAF9"><?php if($row_rs_opd['opdType']==2) echo "Specialist"; else echo "General";
					echo " (" . $row_rs_opd['docName'] . ")";
					?></td>
                    <td align="right" bgcolor="#EBEBEB"><?php echo $row_rs_opd['opdFee']; ?></td>
                </tr>
				<?php 
					$opdSum += $row_rs_opd['opdFee'];
                } while ($row_rs_opd = mysql_fetch_assoc($rs_opd)); 
                ?>
				<tr>
                  <td align="right" bgcolor="#CEE2F7"><strong>T O T A L</strong></td>
                  <td align="right" bgcolor="#EBEBEB"><B><?php echo $opdSum;?></B></td>
                </tr>                
            </table>
		<?php
        }
		?>        </td>
        <td align="center" valign="top" bgcolor="#ABCDEF" style="font-size:11px;"><?php 
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_tests = sprintf("
		SELECT tstName, labtPrice 
		FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup 
		WHERE tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
		AND tbl_smt_labtest.labId = tbl_smt_lab.labId 
		AND tstIsShow = 1
		AND vstId = %s", $row_rsFee['vstId']);
		$rs_tests = mysql_query($query_rs_tests, $smtlab_conn) or die(mysql_error());
		$row_rs_tests = mysql_fetch_assoc($rs_tests);
		$totalRows_rs_tests = mysql_num_rows($rs_tests); 
		if($totalRows_rs_tests>0)
		{
		?>        
        	<table width="98%" border="1" cellpadding="3" cellspacing="0">
				<tr>
                  <td align="center" bgcolor="#CEE2F7"><strong>Test</strong></td>
                  <td align="center" bgcolor="#CEE2F7"><strong>Price</strong></td>
                </tr>                
				<?php 
				$tstSum = 0;
                do { ?>
                <tr>
                	<td width="70%" bgcolor="#DBEAF9"><?php echo $row_rs_tests['tstName']; ?></td>
                    <td align="right" bgcolor="#EBEBEB"><?php echo $row_rs_tests['labtPrice']; ?></td>
                </tr>
				<?php 
					$tstSum += $row_rs_tests['labtPrice'];
                } while ($row_rs_tests = mysql_fetch_assoc($rs_tests)); 
                ?>
				<tr>
                  <td align="right" bgcolor="#CEE2F7"><strong>T O T A L</strong></td>
                  <td align="right" bgcolor="#EBEBEB"><B><?php echo $tstSum;?></B></td>
                </tr>                
            </table>
        <?php
        } //end inner do
		?>        </td>
        <td align="center" valign="top" bgcolor="#ABCDEF" style="font-size:11px;"><?php 
		
		mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$query_rs_procedure = sprintf("
		SELECT plName, prcFee  
		FROM tbl_smt_procedure, tbl_smt_procedurelookup  
		WHERE tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 
		AND vstId = %s", $row_rsFee['vstId']);
		$rs_procedure = mysql_query($query_rs_procedure, $smtlab_conn) or die(mysql_error());
		$row_rs_procedure = mysql_fetch_assoc($rs_procedure);
		$totalRows_rs_procedure = mysql_num_rows($rs_procedure);

		if($totalRows_rs_procedure>0)
		{
		?>
            <table width="98%" border="1" cellpadding="3" cellspacing="0">
              <tr>
                <td align="center" bgcolor="#CEE2F7"><strong>Test</strong></td>
                <td align="center" bgcolor="#CEE2F7"><strong>Price</strong></td>
              </tr>
              <?php 
				$prcSum = 0;
                do { ?>
              <tr>
                <td width="70%" bgcolor="#DBEAF9"><?php echo $row_rs_procedure['plName']; ?></td>
                <td align="right" bgcolor="#EBEBEB"><?php echo $row_rs_procedure['prcFee']; ?></td>
              </tr>
              <?php 
					$prcSum += $row_rs_procedure['prcFee'];
                } while ($row_rs_procedure = mysql_fetch_assoc($rs_procedure)); 
                ?>
              <tr>
                <td align="right" bgcolor="#CEE2F7"><strong>T O T A L</strong></td>
                <td align="right" bgcolor="#EBEBEB"><b><?php echo $prcSum;?></b></td>
              </tr>
            </table>
          <?php
        } //end inner do
		?>
        </td>
        <td align="right" bgcolor="#ABCDEF" id="last_th"><?php echo ($prcSum+$opdSum+$tstSum); ?></td>
      </tr>
      <?php 
	  $subtotalLab += ($prcSum+$opdSum+$tstSum);
	  $prcSum=0;
	  $opdSum=0;
	  $tstSum=0;
	  $i++;
	  } while ($row_rsFee = mysql_fetch_assoc($rsFee)); 
	  ?>
      <tr>
        <th colspan="7" align="right" bgcolor="#FFCC66"><strong> Total</strong></th>
        <th align="right" bgcolor="#FFCC66" id="last_th"><strong><?php echo $subtotalLab; ?></strong></th>
      </tr>
    </table></td>
  </tr>
</table>
</div>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">&nbsp;</td>
  </tr>
  <tr>
    <td align="center"><img src="images/footer.png" width="1024" height="30"></td>
  </tr>
</table>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
