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

$tstId= "-1";
if (isset($_GET['tstId'])) {
  $tstId = (get_magic_quotes_gpc()) ? $_GET['tstId'] : addslashes($_GET['tstId']);
}

mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rs_edit_tests = sprintf(
		"SELECT *
		 FROM tbl_smt_testlookup
		 WHERE tstId = %s",$tstId);
$rs_edit_tests = mysql_query($query_rs_edit_tests, $smtlab_conn) or die(mysql_error());
$row_rs_edit_tests = mysql_fetch_assoc($rs_edit_tests);
$totalRows_rs_edit_tests = mysql_num_rows($rs_edit_tests);

function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  $theValue = (!get_magic_quotes_gpc()) ? addslashes($theValue) : $theValue;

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

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_GroupTest = "SELECT * FROM tbl_smt_testlookup  WHERE tstIsGroup = 1 ORDER BY tbl_smt_testlookup.tstName";
$rs_GroupTest = mysql_query($query_rs_GroupTest, $smtlab_conn) or die(mysql_error());
$row_rs_GroupTest = mysql_fetch_assoc($rs_GroupTest);
$totalRows_rs_GroupTest = mysql_num_rows($rs_GroupTest);

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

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
$tstUnits = "-1";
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

$tstCostPrice= "-1";
if (isset($_POST['tstCostPrice'])) {
  $tstCostPrice = (get_magic_quotes_gpc()) ? $_POST['tstCostPrice'] : addslashes($_POST['tstCostPrice']);
}




$tstIsShow= "-1";
if (isset($_POST['tstIsShow'])) {
  $tstIsShow = (get_magic_quotes_gpc()) ? $_POST['tstIsShow'] : addslashes($_POST['tstIsShow']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "frm_lab_edittests"))
{
	$updateSQL = sprintf("
		UPDATE tbl_smt_testlookup
		SET tstName = '%s',
				tstDueTime = '%s',
				tstPrice = %s,
				tstCostPrice = %s, 
				tstUnits = '%s', 			
				tstNrmlVal = '%s',
				tstGrpId = %s,
				tstIsGroup = %s,
				tstListNo = %s,
				tstIsHaveVal = %s,
				tstIsHeading = %s, 
				tstIsShow = %s 
		WHERE tstId = %s", 
		$tstName, $tstDueTime, $tstPrice, $tstCostPrice, $tstUnits, $tstNrmlVal, $tstGrpId, $tstIsGroup, $tstListNo, $tstIsHaveVal, $tstIsHeading, $tstIsShow, $_GET['tstId']);
mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updateSQL, $smtlab_conn) or die(mysql_error());

   $insertGoTo = "rpt_test_List.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
?>
<html>
<head>
<title>Edit Test</title>
<style type="text/css">
<!--
.style2 {color: #FF0000;
	font-size: 14px;
}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
/*body {
	background-image: url(images/bg.gif);
}
*/
-->
</style>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"></head>
<body>
<div class="content-wrapper">
    <div class="reg-form-container" style="max-width:800px; margin:0 auto;">
        
        <div class="form-section-title">Edit Lab Test</div>
        
        <form id="frm_lab_edittests" name="frm_lab_edittests" method="post" action="<?php echo $editFormAction; ?>">
            
            <div class="form-group full-width">
                <label class="form-label">Test Name</label>
                <input name="tstName" type="text" id="tstName" style="width:100%;" required value="<?php echo $row_rs_edit_tests['tstName']; ?>" />
            </div>

            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div class="form-group">
                    <label class="form-label">Due Time</label>
                    <input name="tstDueTime" type="text" id="tstDueTime" value="<?php echo $row_rs_edit_tests['tstDueTime']; ?>" required />
                </div>
                 <div class="form-group">
                    <label class="form-label">Units (e.g. mg/dL)</label>
                    <input name="tstUnits" type="text" id="tstUnits" value="<?php echo $row_rs_edit_tests['tstUnits']; ?>" />
                </div>
            </div>

             <div class="form-group full-width">
                <label class="form-label">Normal Values / Range</label>
                <input name="tstNrmlVal" type="text" id="tstNrmlVal" style="width:100%;" value="<?php echo $row_rs_edit_tests['tstNrmlVal']; ?>" />
            </div>

             <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                 <div class="form-group">
                    <label class="form-label">Price (Rs.)</label>
                    <input name="tstPrice" type="number" id="tstPrice" value="<?php echo $row_rs_edit_tests['tstPrice']; ?>" />
                </div>
                <div class="form-group">
                    <label class="form-label">Cost Price (Rs.)</label>
                    <input name="tstCostPrice" type="number" id="tstCostPrice" value="<?php echo $row_rs_edit_tests['tstCostPrice']; ?>" />
                </div>
            </div>

            <div class="form-section-title" style="margin-top:20px;">Configuration</div>
            
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                <div class="form-group">
                    <label class="form-label">Is Group Test?</label>
                    <select name="tstIsGroup" id="tstIsGroup">
                      <option value="1" <?php if($row_rs_edit_tests['tstIsGroup']==1) echo "selected=selected";?>>Yes</option>
                      <option value="0" <?php if($row_rs_edit_tests['tstIsGroup']==0) echo "selected=selected";?>>No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Parent Group</label>
                     <select name="tstGrpId" id="tstGrpId">
                      <option value=0>None (Top Level)</option>
                      <?php
                        do {  
                        ?>
                          <option value="<?php echo $row_rs_GroupTest['tstId']?>" <?php if($row_rs_edit_tests['tstGrpId']==$row_rs_GroupTest['tstId']) echo "selected=selected";?>><?php echo $row_rs_GroupTest['tstName']?></option>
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
                     <label class="form-label">List Order</label>
                     <input name="tstListNo" type="number" id="tstListNo" value="<?php echo $row_rs_edit_tests['tstListNo']; ?>" />
                </div>
                <div class="form-group">
                     <label class="form-label">Heading Bold?</label>
                     <select name="tstIsHeading" id="tstIsHeading">
                      <option value="1" <?php if($row_rs_edit_tests['tstIsHeading']==1) echo "selected=selected";?>>Yes</option>
                      <option value="0" <?php if($row_rs_edit_tests['tstIsHeading']==0) echo "selected=selected";?>>No</option>
                    </select>
                </div>
                 <div class="form-group">
                     <label class="form-label">Has Value Input?</label>
                     <select name="tstIsHaveVal" id="tstIsHaveVal">
                      <option value="1" <?php if($row_rs_edit_tests['tstIsHaveVal']==1) echo "selected=selected";?>>Yes</option>
                      <option value="0" <?php if($row_rs_edit_tests['tstIsHaveVal']==0) echo "selected=selected";?>>No</option>
                    </select>
                </div>
                 <div class="form-group">
                     <label class="form-label">Show In List?</label>
                     <select name="tstIsShow" id="tstIsShow">
                      <option value="1" <?php if($row_rs_edit_tests['tstIsShow']==1) echo "selected=selected";?>>Yes</option>
                      <option value="0" <?php if($row_rs_edit_tests['tstIsShow']==0) echo "selected=selected";?>>No</option>
                    </select>
                </div>
             </div>

            <div class="form-group full-width" style="margin-top:20px; text-align:right;">
                 <a href="rpt_test_list.php" class="btn-primary" style="background:#555; margin-right:10px; text-decoration:none; padding:12px 20px;">Cancel</a>
                 <input type="submit" name="Submit" value="Update Test" class="btn-primary" style="width:200px; padding:12px;" />
                 <input type="hidden" name="MM_insert" value="frm_lab_edittests">
            </div>

        </form>
    </div>
</div>
</body>
</html>
<?php
mysql_free_result($rs_GroupTest);

mysql_free_result($rs_edit_tests);

?>
