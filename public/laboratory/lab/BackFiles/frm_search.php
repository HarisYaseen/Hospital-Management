<?php require_once('Connections/smtlab_conn.php'); 
include_once('functions.php');


if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,2";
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

$vstDate = "-1";
if (isset($_POST['vstDate'])) {
  $vstDate = (get_magic_quotes_gpc()) ? $_POST['vstDate'] : addslashes($_POST['vstDate']);
}

elseif (isset($_GET['vstDate'])) {
  $vstDate = (get_magic_quotes_gpc()) ? $_GET['vstDate'] : addslashes($_GET['vstDate']);
}
else
{
	$vstDate = date('Y-m-d'); // today is default
}


function mysql2table($date) 
{           
	$new = explode("-",$date);
	$a=array ($new[2], $new[1], $new[0]);
	return $n_date=implode("-", $a); 
}

function split_Date($old_date)
{
	//2008-12-07 ---- converted to --> 07-12-2008
	$year1 = substr($old_date, 0, 4); 
	$month1 = substr($old_date, 5, 2); 
	$day1 = substr($old_date, 8, 2); 
	return ($day1 . '-' . $month1 . '-' . $year1);
}

function AddClause(&$isWhere, $varName, $varValue)
{
	$strClause = "";
	if(trim($varValue) != '')
	{
		if($isWhere == FALSE)
		{
			$strClause = " WHERE " . $varName . " LIKE '%". $varValue . "%'";
			$isWhere = TRUE;
		}
		else
		{
			$strClause = " AND " . $varName . " LIKE '%". $varValue . "%'";
		}
	}
	return $strClause;
}

function AddClauseNum(&$isWhere, $varName, $varValue)
{
	$strClause = "";
	if(trim($varValue) != '')
	{
		if($isWhere == FALSE)
		{
			$strClause = " WHERE " . $varName . " = ". $varValue . " ";
			$isWhere = TRUE;
		}
		else
		{
			$strClause = " AND " . $varName . " = ". $varValue . " ";
		}
	}
	return $strClause;
}

function AddClauseOpr(&$isWhere, $varName, $varValue, $opr)
{
	$strClause = "";
	if(trim($varValue) != '')
	{
		if($isWhere == FALSE)
		{
			$strClause = " WHERE " . $varName . $opr. $varValue . " ";
			$isWhere = TRUE;
		}
		else
		{
			$strClause = " AND " . $varName . $opr. $varValue . " ";
		}
	}
	return $strClause;
}


$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frmReg") && ($_POST['btnSearch']=="SEARCH")) {

	
	if (isset($_POST['pntName'])) 
	{
		$pntName = (get_magic_quotes_gpc()) ? $_POST['pntName'] : addslashes($_POST['pntName']);
		$whereClause .= AddClause($isWhere, 'pntName', $pntName);
	}
	if (isset($_POST['pntGender'])) 
	{
		$pntGender = (get_magic_quotes_gpc()) ? $_POST['pntGender'] : addslashes($_POST['pntGender']);
		$whereClause .= AddClause($isWhere, 'pntGender', $pntGender);
	}
	if (isset($_POST['pntAge'])) 
	{
		$pntAge = (get_magic_quotes_gpc()) ? $_POST['pntAge'] : addslashes($_POST['pntAge']);
		$whereClause .= AddClauseOpr($isWhere, 'pntAge', $pntAge, $_POST['ageOpr']);
	}
	if (isset($_POST['pntMon'])) 
	{
		$pntMon = (get_magic_quotes_gpc()) ? $_POST['pntMon'] : addslashes($_POST['pntMon']);
		$whereClause .= AddClauseOpr($isWhere, 'pntMon', $pntMon, $_POST['ageOpr']);
	}
	if (isset($_POST['pntDay'])) 
	{
		$pntDay = (get_magic_quotes_gpc()) ? $_POST['pntDay'] : addslashes($_POST['pntDay']);
		$whereClause .= AddClauseOpr($isWhere, 'pntDay', $pntDay, $_POST['ageOpr']);
	}
	if (isset($_POST['srvyId'])) 
	{
		$srvyId = (get_magic_quotes_gpc()) ? $_POST['srvyId'] : addslashes($_POST['srvyId']);
		$whereClause .= AddClauseNum($isWhere, 'tbl_smt_patient.srvyId', $srvyId);
	}	
	if (isset($_POST['pntAddress'])) 
	{
		$pntAddress = (get_magic_quotes_gpc()) ? $_POST['pntAddress'] : addslashes($_POST['pntAddress']);
		$whereClause .= AddClause($isWhere, 'pntAddress', $pntAddress);
	}
	if (isset($_POST['pntEmail'])) 
	{
		$pntEmail = (get_magic_quotes_gpc()) ? $_POST['pntEmail'] : addslashes($_POST['pntEmail']);
		$whereClause .= AddClause($isWhere, 'pntEmail', $pntEmail);
	}
	if (isset($_POST['pntContactNo'])) 
	{
		$pntContactNo = (get_magic_quotes_gpc()) ? $_POST['pntContactNo'] : addslashes($_POST['pntContactNo']);
		$whereClause .= AddClause($isWhere, 'pntContactNo', $pntContactNo);
	}
	if (isset($_POST['pntContactNo2'])) 
	{
		$pntContactNo2 = (get_magic_quotes_gpc()) ? $_POST['pntContactNo2'] : addslashes($_POST['pntContactNo2']);
		$whereClause .= AddClause($isWhere, 'pntContactNo2', $pntContactNo2);
	}
	if (isset($_POST['pntNoK'])) 
	{
		$pntNoK = (get_magic_quotes_gpc()) ? $_POST['pntNoK'] : addslashes($_POST['pntNoK']);
		$whereClause .= AddClause($isWhere, 'pntNoK', $pntNoK);
	}
	if (isset($_POST['pntNIC'])) 
	{
		$pntNIC = (get_magic_quotes_gpc()) ? $_POST['pntNIC'] : addslashes($_POST['pntNIC']);
		$whereClause .= AddClause($isWhere, 'pntNIC', $pntNIC);
	}

	if (isset($_POST['pntId']) && $_POST['pntId'] != "") 
	{
		$whereClause = '';
		$whereClause = " WHERE pntId = " . $_POST['pntId'];
	}	 
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * FROM tbl_smt_patient " . $whereClause . " ORDER BY pntId ASC";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  
	$vstId = 0;
}
elseif ((isset($_POST["MM_search"])) && ($_POST["MM_search"] == "frmSearch")) {
	
	$pntId = $_POST['pntId']; 
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * FROM tbl_smt_patient WHERE pntId = $pntId";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);  
	$vstId = 0;
}
else //in by-default case i.e. when searching is not reqiured
{

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsPnt = "SELECT * FROM tbl_smt_patient, tbl_smt_visit WHERE tbl_smt_patient.pntId  = tbl_smt_visit.pntId AND LEFT(vstDate,10) = '$vstDate' ORDER BY vstId";
	$rsPnt = mysql_query($query_rsPnt, $smtlab_conn) or die(mysql_error());
	$row_rsPnt = mysql_fetch_assoc($rsPnt);
	$totalRows_rsPnt = mysql_num_rows($rsPnt);
	$vstId = $row_rsPnt['vstId'];
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsDates = "SELECT DISTINCT LEFT(vstDate,10) AS vstDate FROM tbl_smt_visit ORDER BY vstDate DESC";
$rsDates = mysql_query($query_rsDates, $smtlab_conn) or die(mysql_error());
$row_rsDates = mysql_fetch_assoc($rsDates);
$totalRows_rsDates = mysql_num_rows($rsDates);

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSource = "SELECT * FROM tbl_smt_visitsource";
$rsSource = mysql_query($query_rsSource, $smtlab_conn) or die(mysql_error());
$row_rsSource = mysql_fetch_assoc($rsSource);
$totalRows_rsSource = mysql_num_rows($rsSource);


mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsSurvey = "SELECT * FROM tbl_smt_survey";
$rsSurvey = mysql_query($query_rsSurvey, $smtlab_conn) or die(mysql_error());
$row_rsSurvey = mysql_fetch_assoc($rsSurvey);
$totalRows_rsTown = mysql_num_rows($rsSurvey);

if($opd == "")
{
	$opd = $row_rsPnt['pntId'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   <link rel="icon" type="image/png" href="images/favicon.png" />
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>AIMS | Patient Search</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<script src="shortcut.js" type="text/javascript"></script>

<script language="javascript">
function cmbChanged()
{
	document.frmMainMenu.action = location.href;
	document.frmMainMenu.submit();
}
function opdDone(fId,pId)
{
	if (confirm("Are you sure you want to add OPD")) 
	{
		document.frm_opd.vstId.value = pId;
		document.frm_opd.ftlId.value = fId;	
		document.frm_opd.submit();
	}
}
function pntRegister()
{
	if (confirm("Are you sure to Resister a Patient")) 
	{
		document.frmReg.btnSave.value = 'REGISTER';
		document.frmReg.submit();
	}
	else
		document.frmReg.MM_insert.value = '';
}
function pntSearch()
{
	if (confirm("Are you sure to Search")) 
	{
		document.frmReg.btnSearch.value = 'SEARCH';
		document.frmReg.submit();
	}
	else
		document.frmReg.MM_insert.value = '';
}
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
.style5 {font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; font-size: 12px; }
.style6 {font-size: 13px; font-family:Arial;}
.style7 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style14 {color: #FFFFFF; font-weight: bold; font-size: 16px; }
.style17 {color: #FFFFFF}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
body {
	background-image: url(images/bg.png);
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
    <td align="center"><h1>PATIENT SEARCH</h1></td>
  </tr>
  <tr>
    <td align="center"><table border="0" cellspacing="5" cellpadding="0">
      <tr>
        <td rowspan="2" valign="top"><form action="" method="post" name="frmReg" id="frmReg">
            <table align="center" id="box_table">
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">DHN</th>
                <td><input name="pntId" type="text" id="pntId" value="" size="10" style="background-color:#CCCCCC; font-size:19px;" /></td>
                <th align="center" valign="middle" nowrap="nowrap">Name</th>
                <td><input type="text" name="pntName" value="" size="40" tabindex="1" style="font-size:19px;" /></td>
                </tr>

              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Age</th>
                <td><select name="ageOpr" id="ageOpr" style="background-color:#006666; color:#FFFFFF;">
                  <option value="=" selected="selected">=</option>
                  <option value="&gt;">&gt;</option>
                  <option value="&lt;">&lt;</option>
                  <option value="&gt;=">&gt;=</option>
                  <option value="&lt;=">&lt;=</option>
                </select>
                  Year
                  <input name="pntAge" id="pntAge" type="text" tabindex="3" size="3" />
                  &nbsp;&nbsp;&nbsp;Mon
                  <input name="pntMon" type="text" id="pntMon" tabindex="4" size="2" />
                  &nbsp;&nbsp;&nbsp;Day
                  <input name="pntDay" type="text" id="pntDay" tabindex="5" size="2" />
                  </span></td>
                <th align="center" valign="middle" nowrap="nowrap">Gender</th>
                <td><select name="pntGender" tabindex="6">
                	<option></option>
                    <option value="M" <?php if (!(strcmp("M", ""))) {echo "SELECTED";} ?>>Male</option>
                    <option value="F" <?php if (!(strcmp("F", ""))) {echo "SELECTED";} ?>>Female</option>
                  </select>
                    <span class="style6"><?php echo date('d-m-Y h:i:s A');?></span></td>
                </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">NIC</th>
                <td><input name="pntNIC" type="text" id="pntNIC" tabindex="7" value="" size="40" /></td>
                <th align="center" valign="middle" nowrap="nowrap">Address</th>
                <td valign="middle"><textarea name="pntAddress" id="pntAddress" cols="45" rows="1" tabindex="8"></textarea></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Contact No</th>
                <td><input type="text" name="pntContactNo" value="" size="40" tabindex="7" /></td>
                <th align="center" valign="middle" nowrap="nowrap">Contact No2</th>
                <td><input name="pntContactNo2" type="text" id="pntContactNo2" tabindex="7" value="" size="40" /></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Next of Kin </th>
                <td><input name="pntNoK" type="text" id="pntNoK" tabindex="8" value="" size="40" /></td>
                <th align="center" valign="middle" nowrap="nowrap">Sources</th>
                <td><select name="srvyId" tabindex="9">
                  <option></option>
				  <?php
				do {  
					?>
                  <option value="<?php echo $row_rsSurvey['srvyId'];?>"> <?php echo $row_rsSurvey['srvyName'];?></option>
                  <?php
				} while ($row_rsSurvey = mysql_fetch_assoc($rsSurvey));
					$rows = mysql_num_rows($rsSurvey);
					if($rows > 0) {
					mysql_data_seek($rsSurvey, 0);
					$row_rsSurvey = mysql_fetch_assoc($rsSurvey);
				}
				?>
                </select></td>
              </tr>
              <tr valign="baseline">
                <th align="center" valign="middle" nowrap="nowrap">Email</th>
                <td colspan="3"><input name="pntEmail" type="text" id="pntEmail" tabindex="9" value="" size="40" /></td>
              </tr>
              
              <tr valign="baseline">
                <th colspan="4" align="center" nowrap="nowrap">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  <input name="btnSearch" type="submit"  value="SEARCH" style="font-family:'Courier New'; font-size:24px;" onclick="pntSearch()" id="submit" />
                  <input type="hidden" name="MM_insert" id="MM_insert" value="frmReg" />                  </th>
                </tr>
            </table>

        </form></td>
        <td valign="top"><form action="" method="post" name="frmSearch" id="frmSearch">
            <table align="center" cellpadding="5" cellspacing="5" bgcolor="#F7F7F7">
              <tr valign="baseline">
                <td align="center" nowrap="nowrap" bgcolor="#461867" class="style14"><span class="style2">DHN</span></td>
                <td bgcolor="#D8BDF0" class="style14"><input type="text" name="pntId" value="" size="5" style="font-size:19px;" /></td>
              </tr>
              <tr valign="baseline">
                <td colspan="2" align="center" nowrap="nowrap" bgcolor="#D8BDF0" class="style14"><input type="submit" value="Quick Search" />
                    <input type="hidden" name="MM_search" id="MM_search" value="frmSearch" /></td>
              </tr>
            </table>
        </form></td>
      </tr>
      
    </table></td>
  </tr>
  <tr>
    <td align="left"><h1>&nbsp;&nbsp;Search Results</h1></td>
  </tr>
  <tr>
    <td align="left">
      <?php
if($vstId==0)
{
?>
<table width="98%" border="0" align="center" cellpadding="4" cellspacing="1" bgcolor="#333333" id="rpt_table">
          <tr>
            <th align="center">#</th>
            <th align="center">DHN</th>
            <th align="center">Name</th>
            <th align="center">DOB</th>
            <th align="center">Age</th>
            <th align="center">Gender</th>
            <th align="center">NIC</th>
            <th align="center">Contact No</th>
            <th align="center">Email</th>
            <th align="center">Address</th>
            <th align="center">Registration Date</th>
            <th align="center">Visit History</th>
            <th align="center">Notes</th>
            <th colspan="2" align="center">Action</th>
          </tr>
          <?php 
		  $i=1;
if($totalRows_rsPnt>0)
{		  
		  do { 

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsVisit = "SELECT vstId, pntId, LEFT(vstDate,10) AS vDate FROM tbl_smt_visit where pntId = " . $row_rsPnt['pntId'];
$rsVisit = mysql_query($query_rsVisit, $smtlab_conn) or die(mysql_error());
$row_rsVisit = mysql_fetch_assoc($rsVisit);
$totalRows_rsVisit = mysql_num_rows($rsVisit);

$vDate = $row_rsVisit['vDate'];	
?>
          <tr>
            <td align="center"><?php echo $i; ?></td>
            <td align="center"><?php echo $row_rsPnt['pntId']; ?></td>
            <td align="center" class="style9 style12" <?php if($opdFee>100) echo "bgcolor=abcdef"; else echo "bgcolor=D8BDF0";?>><?php echo strtoupper ($row_rsPnt['pntName']); ?></td>
            <td align="center" nowrap="nowrap"><span style="font-size:11px;"><?php echo split_date($row_rsPnt['pntDOB']); ?></span></td>
            <td align="center" bgcolor="#E4E4E4"><?php 
				findAge($row_rsPnt['pntDOB']);
			?>
            </td>
            <td align="center"><?php echo strtoupper($row_rsPnt['pntGender']); ?></td>
            <td align="center"><span style="font-size:11px;"><?php echo $row_rsPnt['pntNIC']; ?></span></td>
            <td align="center"><?php echo $row_rsPnt['pntContactNo']; ?></td>
            <td align="center"><span style="font-size:11px;"><?php echo $row_rsPnt['pntEmail']; ?></span></td>
            <td align="center"><?php echo $row_rsPnt['pntAddress']; ?></td>
            <td align="center" nowrap="nowrap"><?php echo date('d-M-Y',strtotime($row_rsPnt['pntRegDate'])) . " &nbsp;" . date('h:i A',strtotime($row_rsPnt['pntRegDate'])); ?></td>
            <td align="center"><?php do{
					$vstId = $row_rsVisit['vstId'];
					?>
                <span style="background-color:#abcdef;"><a href="frm_investigation.php?vstId=<?php  echo $vstId;?>"><?php echo date('d-M-y',strtotime(split_date($row_rsVisit['vDate'])));?></a></span>, 
            <?php
            } while($row_rsVisit = mysql_fetch_assoc($rsVisit));?></td>
            <td align="center" valign="middle" style="padding-top:2px;"><a href="frm_opd.php?vstId=<?php  echo $vstId;?>&amp;pntId=<?php  echo $row_rsPnt['pntId'];?>"><img src="images/opd.png" width="29" height="29" title="OPD Notes" /></a></td>
            <td align="center" bgcolor="#948F70"><form method="get" action="aims_re_visit.php" >
			<select name="vsrcId" tabindex="10">
				<?php
				do {  
					?>
					<option value="<?php echo $row_rsSource['vsrcId'];?>"> <?php echo $row_rsSource['vsrcName'];?></option>
					<?php
				} while ($row_rsSource = mysql_fetch_assoc($rsSource));
					$rows = mysql_num_rows($rsSource);
					if($rows > 0) {
					mysql_data_seek($rsSource, 0);
					$row_rsSource = mysql_fetch_assoc($rsSource);
				}
				?>                       
                </select>
				<input type="hidden" name="pntId" id="pntId" value="<?php echo $row_rsPnt['pntId'];?>" />
			<input type="submit" id="submit" value="ReVisit" title="Re-Visit"/>
			</form></td>
            <td align="center" bgcolor="#948F70"><a href="frm_reg_edit.php?pntId=<?php  echo $row_rsPnt['pntId'];?>"><img src="images/edit.png" width="25" height="25" title="Update Patient" /></a></td>
          </tr>
          <?php 
		  $i++;
		  } while ($row_rsPnt = mysql_fetch_assoc($rsPnt)); 
}		  
?>
          <tr>
            <th colspan="15" align="center">Total Number of Records = &nbsp;<?php echo $i-1;?></th>
          </tr>
        </table>
      <?php
}
?></td>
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
