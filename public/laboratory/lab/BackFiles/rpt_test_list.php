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
$query_rs_GroupTests = "SELECT * FROM tbl_smt_testlookup WHERE tstIsGroup = 1 AND tstGrpId = 0 ";
$rs_GroupTests = mysql_query($query_rs_GroupTests, $smtlab_conn) or die(mysql_error());
$row_rs_GroupTests = mysql_fetch_assoc($rs_GroupTests);
$totalRows_rs_GroupTests = mysql_num_rows($rs_GroupTests);





?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   <link rel="stylesheet" href="styles.css">
   
   <script src="jquery-latest.min.js" type="text/javascript"></script>
   <title>SMARTHealth | All Test List</title>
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
.style5 {font-family: Verdana, Arial, Helvetica, sans-serif; color: #FFFFFF; font-size: 12px; }
.style6 {font-size: 13px; font-family:Arial;}
.style7 {font-family: Verdana, Arial, Helvetica, sans-serif}
.style14 {color: #FFFFFF; font-weight: bold; font-size: 16px; }
.style17 {color: #FFFFFF}
.style2 {font-family: Geneva, Arial, Helvetica, sans-serif}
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
.style4 {	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
}
-->
</style></head>
<body>

<table width="100%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td align="center">
    <?php include_once('hnav.php'); ?>
    </td>
  </tr>
</table>
<div id="container">
<table width="100%" border="0" align="center" cellpadding="3" cellspacing="0">
  <tr>
    <td align="center"><h1>ALL LAB TESTS LIST</h1></td>
  </tr>
  <tr>
    <td align="left"><table border="1" align="center" id="rpt_table" style="font-size:16px;">
      <tr>
        <th align="center" bgcolor="#ABCDEF"><strong>TstId</strong></th>
        <th align="center" bgcolor="#ABCDEF"><strong>T E S T</strong></th>
        <th align="center" bgcolor="#ABCDEF"><strong>Units</strong></th>
        <th align="center" bgcolor="#ABCDEF"><strong>Normal Range</strong></th>
        <th align="center" bgcolor="#ABCDEF"><strong>Price</strong></th>
        <th align="center" bgcolor="#ABCDEF">Cost</th>
      </tr>
      <?php do { ?>
      <tr>
        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_GroupTests['tstId']; ?>"><?php echo $row_rs_GroupTests['tstId']; ?></a></td>
        <td align="center" style="background-color:#FF9933;"><font face="Courier New" size="4"><?php echo "<b>" . $row_rs_GroupTests['tstName'] . "</b>"; ?> </font> </td>
        <td align="center" bgcolor="#FFCC99"><?php if($row_rs_GroupTests['tstPrice']>10) 
        {
        echo $row_rs_GroupTests['tstUnits']; 
        }
        ?>        </td>
        <td align="center" bgcolor="#FFCC99"><?php if($row_rs_GroupTests['tstPrice']>10) 
        {
        echo $row_rs_GroupTests['tstNrmlVal']; 
        }
        ?></td>
        <td align="center" bgcolor="#FFCC99"><?php if($row_rs_GroupTests['tstPrice']>10) 
        {
        echo $row_rs_GroupTests['tstPrice']; 
        }
        ?></td>
        <td align="center" bgcolor="#FFCC99"><?php if($row_rs_GroupTests['tstPrice']>10) 
        {
        echo $row_rs_GroupTests['tstCostPrice']; 
        }
        ?></td>
      </tr>
      <?php
//////////////////////// LEVEL - 1
mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rs_MainTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_GroupTests['tstId']);
$rs_MainTests = mysql_query($query_rs_MainTests, $smtlab_conn) or die(mysql_error());
$row_rs_MainTests = mysql_fetch_assoc($rs_MainTests);
$totalRows_rs_MainTests = mysql_num_rows($rs_MainTests);
?>
      <?php 
if($totalRows_rs_MainTests>0)
{
do { 
?>
      <tr>
        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_MainTests['tstId']; ?>"> <?php echo $row_rs_MainTests['tstId']; ?></a></td>
        <td><span class="style4"><?php echo $row_rs_MainTests['tstName']; ?></span> </td>
        <td align="center"><?php 
        echo $row_rs_MainTests['tstUnits']; 
        ?>        </td>
        <td align="center"><?php 
        echo $row_rs_MainTests['tstNrmlVal']; 
        ?></td>
        <td align="center"><?php 
        echo $row_rs_MainTests['tstPrice']; 
        ?></td>
        <td align="center"><?php 
        echo $row_rs_MainTests['tstCostPrice']; 
        ?></td>
      </tr>
      <?php
        //####################################### LEVEL - 2
        mysql_select_db($database_smtlab_conn, $smtlab_conn);
        $query_rs_SubTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_MainTests['tstId']);
        $rs_SubTests = mysql_query($query_rs_SubTests, $smtlab_conn) or die(mysql_error());
        $row_rs_SubTests = mysql_fetch_assoc($rs_SubTests);
        $totalRows_rs_SubTests = mysql_num_rows($rs_SubTests);
        
        if($totalRows_rs_SubTests>0)
        {
        do { 
        ?>
      <tr>
        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_SubTests['tstId']; ?>"> <?php echo $row_rs_SubTests['tstId']; ?></a></td>
        <td>&nbsp;&nbsp;&nbsp;&nbsp;
            <?php if($row_rs_SubTests['tstIsGroup']==1) 
            {
                echo "<b>" . $row_rs_SubTests['tstName'] . "</b>"; 
            }
            else
                echo $row_rs_SubTests['tstName'];
            ?>        </td>
        <td align="center"><?php 
                echo $row_rs_SubTests['tstUnits']; 
     
            ?>        </td>
        <td align="center"><?php 
                echo $row_rs_SubTests['tstNrmlVal']; 
     
            ?></td>
        <td align="center"><?php 
                if($row_rs_SubTests['tstPrice']>0) echo $row_rs_SubTests['tstPrice']; 
     
            ?></td>
        <td align="center"><?php 
                if($row_rs_SubTests['tstPrice']>0) echo $row_rs_SubTests['tstCostPrice']; 
     
            ?></td>
      </tr>
      <?php
        //####################################### LEVEL - 3
        mysql_select_db($database_smtlab_conn, $smtlab_conn);
        $query_rs_SubSubTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_SubTests['tstId']);
        $rs_SubSubTests = mysql_query($query_rs_SubSubTests, $smtlab_conn) or die(mysql_error());
        $row_rs_SubSubTests = mysql_fetch_assoc($rs_SubSubTests);
        $totalRows_rs_SubSubTests = mysql_num_rows($rs_SubSubTests);
        
        if($totalRows_rs_SubSubTests>0)
        {
			do { 
        ?>
      <tr>
        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_SubSubTests['tstId']; ?>"> <?php echo $row_rs_SubSubTests['tstId']; ?></a></td>
        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <font size="2">
          <?php if($row_rs_SubSubTests['tstIsGroup']==1) 
                    {
                    echo "<b>" . $row_rs_SubSubTests['tstName'] . "</b>"; 
                    }
                    else
                    echo $row_rs_SubSubTests['tstName'];
                    ?>
        </font> </td>
        <td align="center"><?php 
                echo $row_rs_SubSubTests['tstUnits']; 
            ?>        </td>
        <td align="center"><?php 
                echo $row_rs_SubSubTests['tstNrmlVal']; 
            ?></td>
        <td align="center"><?php 
                if($row_rs_SubSubTests['tstPrice']>0) echo $row_rs_SubSubTests['tstPrice']; 
            ?></td>
        <td align="center"><?php 
                if($row_rs_SubSubTests['tstPrice']>0) echo $row_rs_SubSubTests['tstCostPrice']; 
            ?></td>
      </tr>
      <?php
				//####################################### LEVEL - 4
				mysql_select_db($database_smtlab_conn, $smtlab_conn);
				$query_rs_SubSubSubTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_SubSubTests['tstId']);
				$rs_SubSubSubTests = mysql_query($query_rs_SubSubSubTests, $smtlab_conn) or die(mysql_error());
				$row_rs_SubSubSubTests = mysql_fetch_assoc($rs_SubSubSubTests);
				$totalRows_rs_SubSubSubTests = mysql_num_rows($rs_SubSubSubTests);
        
				if($totalRows_rs_SubSubSubTests>0)
				{	
					do { 
					?>
      <tr>
        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_SubSubSubTests['tstId']; ?>"> <?php echo $row_rs_SubSubSubTests['tstId']; ?></a></td>
        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <font size="2">
          <?php if($row_rs_SubSubSubTests['tstIsGroup']==1) 
                            {
                            echo "<b>" . $row_rs_SubSubSubTests['tstName'] . "</b>"; 
                            }
                            else
                            echo $row_rs_SubSubSubTests['tstName'];
                            ?>
        </font> </td>
        <td align="center"><?php echo $row_rs_SubSubSubTests['tstUnits']; 
            ?></td>
        <td align="center"><?php echo $row_rs_SubSubSubTests['tstNrmlVal']; 
            ?></td>
        <td align="center"><?php if($row_rs_SubSubSubTests['tstPrice']>0) echo $row_rs_SubSubSubTests['tstPrice']; 
            ?></td>
        <td align="center"><?php if($row_rs_SubSubSubTests['tstPrice']>0) echo $row_rs_SubSubSubTests['tstCostPrice']; 
            ?></td>
      </tr>
      <?php
					} while ($row_rs_SubSubSubTests = mysql_fetch_assoc($rs_SubSubSubTests));
		
				//####################################### END LEVEL - 4	
				} 
			} while ($row_rs_SubSubTests = mysql_fetch_assoc($rs_SubSubTests)); 
        
		//####################################### END LEVEL - 3	
		}  
		} while ($row_rs_SubTests = mysql_fetch_assoc($rs_SubTests)); 

	//####################################### END LEVEL - 2    
	}	  
	} while ($row_rs_MainTests = mysql_fetch_assoc($rs_MainTests)); 

//####################################### END LEVEL-1
}	
} while ($row_rs_GroupTests = mysql_fetch_assoc($rs_GroupTests)); ?>
    </table></td>
  </tr>
</table>
</div>
<form name="frm_opd" method="post" action="aims_opd.php">
<input type="hidden" name="vstId" id="vstId" />
<input type="hidden" name="ftlId" id="ftlId" />
</form>
</body>

</html>
