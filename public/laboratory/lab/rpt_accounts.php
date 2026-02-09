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

	if (isset($_GET['startTime'])) 
	{
		$startTime = (get_magic_quotes_gpc()) ? $_GET['startTime'] : addslashes($_GET['startTime']);
	}
	
	if (isset($_GET['endTime'])) 
	{
		$endTime = (get_magic_quotes_gpc()) ? $_GET['endTime'] : addslashes($_GET['endTime']);
	}

	
	$startDate = "-1";
	$endDate = "-1";
	
	if (isset($_GET['Date1'])) 
	{
		$Date1 = (get_magic_quotes_gpc()) ? $_GET['Date1'] : addslashes($_GET['Date1']);
		$startDate = mysql2table($Date1) . " " . $startTime;
	}
	
	if (isset($_GET['Date2'])) 
	{
		$Date2 = (get_magic_quotes_gpc()) ? $_GET['Date2'] : addslashes($_GET['Date2']);
		$endDate = mysql2table($Date2) . " " . $endTime;
	}

	
mysql_select_db($database_smtlab_conn, $smtlab_conn);

$query_rsFees = "
SELECT LEFT( feeDate, 10 ) sumDate , ftlTitle, SUM( feeFee ) sumFee, count(tbl_smt_fees.ftlId) AS count_Title 
FROM tbl_smt_fees, tbl_smt_feetitle 
WHERE tbl_smt_fees.ftlId = tbl_smt_feetitle.ftlId 
AND vstId > 0 
AND forgId = 1 
AND feeDate BETWEEN '" . $startDate . "' AND '" . $endDate . "'
GROUP BY ftlTitle 
ORDER BY LEFT( feeDate, 10 ) , tbl_smt_feetitle.ftlId";

$rsFees = mysql_query($query_rsFees, $smtlab_conn) or die(mysql_error());
$row_rsFees = mysql_fetch_assoc($rsFees);
$totalRows_rsFees = mysql_num_rows($rsFees);

		
mysql_select_db($database_smtlab_conn, $smtlab_conn);

$query_rsFees_z = "
SELECT LEFT( feeDate, 10 ) sumDate , ftlTitle, SUM( feeFee ) sumFee, count(tbl_smt_fees.ftlId) AS count_Title 
FROM tbl_smt_fees, tbl_smt_feetitle 
WHERE tbl_smt_fees.ftlId = tbl_smt_feetitle.ftlId 
AND vstId > 0 
AND forgId = 2 
AND feeDate BETWEEN '" . $startDate . "' AND '" . $endDate . "'
GROUP BY ftlTitle 
ORDER BY LEFT( feeDate, 10 ) , tbl_smt_feetitle.ftlId";

$rsFees_z = mysql_query($query_rsFees_z, $smtlab_conn) or die(mysql_error());
$row_rsFees_z = mysql_fetch_assoc($rsFees_z);
$totalRows_rsFees_z = mysql_num_rows($rsFees_z);

$curDate = $row_rsFees['sumDate'];


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>SMARTHealth | Accounts Summary</title>
<style type="text/css">
<!--
.style1 {	font-family: Arial, Helvetica, sans-serif;
	font-size: 15px;
}
.style35 {font-size: 10px; font-family: Verdana, Arial, Helvetica, sans-serif;}
.style50 {	font-size: 14px;
	font-weight: bold;
}
.style51 {font-size: 12px}
-->
</style>
</head>

<body>
<table border="1" align="left" cellpadding="5" cellspacing="0">
  <tr style="font-weight:bold;">
    <td colspan="4" align="center"><p class="style35"><span class="style50">SMARTHealth MIS</span><span class="style51"><br />
        </span></p>
    </td>
  </tr>
  <tr>
    <td colspan="4" align="center">Accounts Summary Report</td>
  </tr>
  <tr>
    <td colspan="4" align="center" bgcolor="#CCCCCC"><a href="home.php"><?php echo $startDate;?></a>&nbsp;&nbsp;&nbsp;to&nbsp;&nbsp;&nbsp;<a href="home.php"><?php echo $endDate;?></a></td>
  </tr>
  <tr>
    <td colspan="4" align="center">D E T A I L </td>
  </tr>
  <tr style="font-weight:bold;">
    <td>&nbsp;&nbsp;</td>
    <td>Title</td>
    <td align="center">No</td>
    <td align="right"><a href="rpt_accounts_detail.php?Date1=<?php echo $startDate;?>&Date2=<?php echo $endDate; ?>" title="Click For Detail">Fee</a></td>
  </tr>
  <?php
		$total = 0; 
		$i=1;
        if ($row_rsFees) {
            do
            {
            ?>
  <tr>
    <td align="center"><?php echo $i; ?></td>
    <td><?php echo $row_rsFees['ftlTitle']; ?></td>
    <td align="center"><?php echo $row_rsFees['count_Title']; ?></td>
    <td style="text-align:right"><?php echo $row_rsFees['sumFee']; ?></td>
  </tr>
  <?php
                $total += $row_rsFees['sumFee']; 
                $i++;
            } while ($row_rsFees = mysql_fetch_assoc($rsFees));
        }
		?>
	<tr>
    <td colspan="3" align="right" class="style1"><strong>Total</strong></td>
    <td align="right" class="style1"><strong><?php echo $total; ?></strong></td>
  </tr>	
	<!--/////////////////////////////////////////////////////////////////////////-->

<?php
		$total_zakat = 0; 
		$i=1;
        if ($row_rsFees_z) {
            do
            {
            ?>
  <?php
                $total_zakat += $row_rsFees_z['sumFee']; 
                $i++;
            } while ($row_rsFees_z = mysql_fetch_assoc($rsFees_z));
        }
		?>
</table>
</body>
</html>
<?php
mysql_free_result($rsFees);
?>