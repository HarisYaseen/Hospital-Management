<?php require_once('Connections/smtlab_conn.php'); 
if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1";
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

$MM_restrictGoTo = "home.php";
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


	default:
		die('This user group has no prviliages at this time');
}

//initialize the session
if (!isset($_SESSION)) {
  session_start();
}

// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
  //to fully log out a visitor we need to clear the session varialbles
  $_SESSION['MM_Username'] = NULL;
  $_SESSION['MM_UserGroup'] = NULL;
  $_SESSION['PrevUrl'] = NULL;
  unset($_SESSION['MM_Username']);
  unset($_SESSION['MM_UserGroup']);
  unset($_SESSION['PrevUrl']);
	
  $logoutGoTo = "index.php";
  if ($logoutGoTo) {
    header("Location: $logoutGoTo");
    exit;
  }
}

$usrId = $_SESSION['usrId'];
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
?>
<?php 

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_lab_test"))
{
	$tstName= "-1";
			if (isset($_POST['tstName'])) {
			$tstName = (get_magic_quotes_gpc()) ? $_POST['tstName'] : addslashes($_POST['tstName']);
		}
	
	$tstDueTime= "-1";
			if (isset($_POST['tstDueTime'])) {
			$tstDueTime = (get_magic_quotes_gpc()) ? $_POST['tstDueTime'] : addslashes($_POST['tstDueTime']);
		}
		
	$tstPrice= "-1";
			if (isset($_POST['tstPrice'])) {
			$tstPrice = (get_magic_quotes_gpc()) ? $_POST['tstPrice'] : addslashes($_POST['tstPrice']);
		}

	$tstUnits= "-1";
			if (isset($_POST['tstUnits'])) {
			$tstUnits = (get_magic_quotes_gpc()) ? $_POST['tstUnits'] : addslashes($_POST['tstUnits']);
		}
				
	$tstNrmlVal= "-1";
			if (isset($_POST['tstNrmlVal'])) {
			$tstNrmlVal = (get_magic_quotes_gpc()) ? $_POST['tstNrmlVal'] : addslashes($_POST['tstNrmlVal']);
		}

	$tstGrpId= "-1";
			if (isset($_POST['tstGrpId'])) {
			$tstGrpId = (get_magic_quotes_gpc()) ? $_POST['tstGrpId'] : addslashes($_POST['tstGrpId']);
		}
	
	$tstIsGroup= "-1";
			if (isset($_POST['tstIsGroup'])) {
			$tstIsGroup = (get_magic_quotes_gpc()) ? $_POST['tstIsGroup'] : addslashes($_POST['tstIsGroup']);
		}
		
	$tstListNo= "-1";
			if (isset($_POST['tstListNo'])) {
			$tstListNo = (get_magic_quotes_gpc()) ? $_POST['tstListNo'] : addslashes($_POST['tstListNo']);
		}
		
	$tstIsHaveVal= "-1";
			if (isset($_POST['tstIsHaveVal'])) {
			$tstIsHaveVal = (get_magic_quotes_gpc()) ? $_POST['tstIsHaveVal'] : addslashes($_POST['tstIsHaveVal']);
		}	
	
	$tstIsHeading= "-1";
		if (isset($_POST['tstIsHeading'])) {
	  $tstIsHeading = (get_magic_quotes_gpc()) ? $_POST['tstIsHeading'] : addslashes($_POST['tstIsHeading']);
	}
		 
	
	$tstIsShow= "-1";
			if (isset($_POST['tstIsShow'])) {
			$tstIsShow = (get_magic_quotes_gpc()) ? $_POST['tstIsShow'] : addslashes($_POST['tstIsShow']);
		}	
	
	$tstCostPrice= "-1";
			if (isset($_POST['tstCostPrice'])) {
			$tstCostPrice = (get_magic_quotes_gpc()) ? $_POST['tstCostPrice'] : addslashes($_POST['tstCostPrice']);
		}			 
	
		
	$insertSQL = sprintf("
		  INSERT INTO tbl_smt_testlookup 
 (tstName, tstDueTime, tstPrice, tstUnits, tstNrmlVal, tstGrpId, tstIsGroup, tstListNo, tstIsHeading, tstIsHaveVal, tstIsShow, tstCostPrice)
		 VALUES('%s', '%s', %s, '%s', '%s', %s, %s, %s, %s, %s, %s, %s)", 
		 $tstName, $tstDueTime, $tstPrice, $tstUnits, $tstNrmlVal, $tstGrpId, $tstIsGroup, $tstListNo, $tstIsHeading, $tstIsHaveVal, $tstIsShow, $tstCostPrice);
	
		 mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($insertSQL, $smtlab_conn) or die(mysql_error());

}?>
<?php
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_GroupTest = "SELECT * FROM tbl_smt_testlookup  WHERE tstIsGroup = 1 ORDER BY tbl_smt_testlookup.tstName";
$rs_GroupTest = mysql_query($query_rs_GroupTest, $smtlab_conn) or die(mysql_error());
$row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest);
$totalRows_rs_GroupTest = mysql_num_rows($rs_GroupTest);
?>
<?php 



/*mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rs_test = "
	SELECT tstId, tstName, tstDueTime, tstPrice, tstNrmlVal
	FROM tbl_smt_testlookup 
	WHERE tstIsGroup = 1
	ORDER BY tstName";
$rs_test = mysql_query($query_rs_test, $smtlab_conn) or die(mysql_error());
$row_rs_test = mysql_fetch_assoc($rs_test);
$totalRows_rs_test = mysql_num_rows($rs_test);*/

?>
<!doctype html>
<html lang=''>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>

<title>New Tests</title>
<style type="text/css">
<!--
a:link {
	color: #000099;
}
a:visited {
	color: #000099;
}
a:hover {
	color: #000099;
}
a:active {
	color: #000099;
}
body {
	background-image: url(images/bg.png);
}
.style6 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; color: #FFFFFF;}
.style9 {font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 12px; }
-->
</style><meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>

<body>
<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div class="content-wrapper">
    <div class="reg-form-container" style="max-width:800px; margin:0 auto;">
        <div class="form-section-title">Add New Lab Test</div>
        <form action="" method="post" name="frm_lab_test">
            <div class="form-group full-width">
                <label class="form-label">Test Name</label>
                <input name="tstName" type="text" id="tstName" style="width:100%;" required placeholder="Enter Test Name" />
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div class="form-group">
                    <label class="form-label">Due Time</label>
                    <input name="tstDueTime" type="text" id="tstDueTime" value="90 min" required />
                </div>
                 <div class="form-group">
                    <label class="form-label">Units (e.g. mg/dL)</label>
                    <input name="tstUnits" type="text" id="tstUnits" placeholder="-" />
                </div>
            </div>

             <div class="form-group full-width">
                <label class="form-label">Normal Values / Range</label>
                <input name="tstNrmlVal" type="text" id="tstNrmlVal4" style="width:100%;" />
            </div>

             <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                 <div class="form-group">
                    <label class="form-label">Price (Rs.)</label>
                    <input name="tstPrice" type="number" id="tstPrice" value="0" />
                </div>
                <div class="form-group">
                    <label class="form-label">Cost Price (Rs.)</label>
                    <input name="tstCostPrice" type="number" id="tstCostPrice" value="0" />
                </div>
            </div>

            <div class="form-section-title" style="margin-top:20px;">Configuration</div>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div class="form-group">
                    <label class="form-label">Is Group Test?</label>
                    <select name="tstIsGroup" id="tstIsGroup">
                      <option value="1">Yes</option>
                      <option value="0" selected>No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Parent Group</label>
                     <select name="tstGrpId" id="tstGrpId">
                      <option value=0>None (Top Level)</option>
                      <?php
                        do {  
                        ?>
                          <option value="<?php echo $row_rs_GroupTest['tstId']?>"><?php echo $row_rs_GroupTest['tstName']?></option>
                          <?php
                        } while ($row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest));
                          $rows = mysql_num_rows($rs_GroupTest);
                          if($rows > 0) {
                              mysql_data_seek($rs_GroupTest, 0);
                              $row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest);
                          }
                        ?>
                      </select>
                </div>
            </div>

             <div style="display:grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap:10px;">
                <div class="form-group">
                     <label class="form-label">Order</label>
                     <input name="tstListNo" type="number" id="tstListNo" value="1" />
                </div>
                <div class="form-group">
                     <label class="form-label">Bold?</label>
                     <select name="tstIsHeading" id="tstIsHeading">
                      <option value="1">Yes</option>
                      <option value="0" selected>No</option>
                    </select>
                </div>
                 <div class="form-group">
                     <label class="form-label">Input?</label>
                     <select name="tstIsHaveVal" id="tstIsHaveVal">
                      <option value="1" selected>Yes</option>
                      <option value="0">No</option>
                    </select>
                </div>
                 <div class="form-group">
                     <label class="form-label">Show?</label>
                     <select name="tstIsShow" id="tstIsShow">
                      <option value="1" selected>Yes</option>
                      <option value="0">No</option>
                    </select>
                </div>
             </div>

            <div class="form-group full-width" style="margin-top:20px;">
                 <input type="submit" name="Submit" value="REGISTER TEST" class="btn-primary" style="width:100%; padding:14px; font-weight:800; letter-spacing:1px;" />
                 <input type="hidden" name="MM_insert" value="frm_lab_test">
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php
mysql_free_result($rs_GroupTest);
?>

