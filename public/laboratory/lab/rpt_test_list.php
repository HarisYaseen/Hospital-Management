<?php require_once('Connections/smtlab_conn.php'); 

if (!isset($_SESSION)) {
  session_start();
}

/*
1 - Administration
2 - Data Entry Operator
3 - Viewer
*/

$MM_authorizedUsers = "1,3,5";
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
	case 3: 
		$usrGrp="3";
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
$query_rs_GroupTests = "SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = 0 ";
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
<div class="content-wrapper" style="max-width: 1000px; margin: 20px auto;">
    <div class="search-card" style="display:flex; justify-content:space-between; align-items:center;">
        <div class="search-header" style="margin-bottom:0; border-bottom:0;">All Lab Tests List</div>
        <button id="btn-modify-mode" class="btn-primary" style="background-color:#1e293b; display:flex; align-items:center; gap:8px;">
            <span id="lock-icon">🔒</span> <span id="btn-text">MODIFY PRICES</span>
        </button>
    </div>
    
    <!-- Password Modal -->
    <div id="password-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">Security Authorization</div>
            <div class="modal-body">
                <p style="margin-bottom:15px; font-size:13px; color:#64748b;">Please enter manager password to enable price editing.</p>
                <input type="password" id="manager-password" class="modal-input" placeholder="Enter Password" />
                <div id="password-error" style="color:#ef4444; font-size:12px; margin-top:8px; display:none;">Invalid Password. Access Denied.</div>
            </div>
            <div class="modal-footer">
                <button id="btn-cancel" class="btn-secondary">CANCEL</button>
                <button id="btn-auth" class="btn-primary">AUTHORIZE</button>
            </div>
        </div>
    </div>
    
    <table class="data-table" id="rpt_table">
      <thead>
      <tr>
        <th class="test-list-header" style="width:80px;">TstId</th>
        <th class="test-list-header">Test Name</th>
        <th class="test-list-header" style="width:150px;">Cost Price</th>
        <th class="test-list-header" style="width:150px;">Sale Price</th>
      </tr>
      </thead>
      <tbody>
      <?php do { ?>
      <tr class="test-row-group">
        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_GroupTests['tstId']; ?>" class="test-id-link"><?php echo $row_rs_GroupTests['tstId']; ?></a></td>
        <td class="test-indent-0"><?php echo strtoupper($row_rs_GroupTests['tstName']); ?></td>
                <td align="center">
                    <input type="number" class="price-input cost-price" data-id="<?php echo $row_rs_GroupTests['tstId']; ?>" data-field="tstCostPrice" value="<?php echo $row_rs_GroupTests['tstCostPrice']; ?>" disabled />
                </td>
                <td align="center">
                    <input type="number" class="price-input sale-price" data-id="<?php echo $row_rs_GroupTests['tstId']; ?>" data-field="tstPrice" value="<?php echo $row_rs_GroupTests['tstPrice']; ?>" disabled />
                </td>
      </tr>
      <?php
        // LEVEL - 1
        mysql_select_db($database_smtlab_conn, $smtlab_conn);
        $query_rs_MainTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_GroupTests['tstId']);
        $rs_MainTests = mysql_query($query_rs_MainTests, $smtlab_conn) or die(mysql_error());
        $row_rs_MainTests = mysql_fetch_assoc($rs_MainTests);
        $totalRows_rs_MainTests = mysql_num_rows($rs_MainTests);

        if($totalRows_rs_MainTests>0) {
        do { 
        ?>
              <tr>
                <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_MainTests['tstId']; ?>" class="test-id-link"> <?php echo $row_rs_MainTests['tstId']; ?></a></td>
                <td class="test-indent-1"><?php echo $row_rs_MainTests['tstName']; ?></td>
                <td align="center">
                    <input type="number" class="price-input cost-price" data-id="<?php echo $row_rs_MainTests['tstId']; ?>" data-field="tstCostPrice" value="<?php echo $row_rs_MainTests['tstCostPrice']; ?>" disabled />
                </td>
                <td align="center">
                    <input type="number" class="price-input sale-price" data-id="<?php echo $row_rs_MainTests['tstId']; ?>" data-field="tstPrice" value="<?php echo $row_rs_MainTests['tstPrice']; ?>" disabled />
                </td>
              </tr>
              <?php
                // LEVEL - 2
                mysql_select_db($database_smtlab_conn, $smtlab_conn);
                $query_rs_SubTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_MainTests['tstId']);
                $rs_SubTests = mysql_query($query_rs_SubTests, $smtlab_conn) or die(mysql_error());
                $row_rs_SubTests = mysql_fetch_assoc($rs_SubTests);
                $totalRows_rs_SubTests = mysql_num_rows($rs_SubTests);
                
                if($totalRows_rs_SubTests>0) {
                do { 
                ?>
                      <tr>
                        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_SubTests['tstId']; ?>" class="test-id-link"> <?php echo $row_rs_SubTests['tstId']; ?></a></td>
                        <td class="test-indent-2">
                            <?php 
                                if($row_rs_SubTests['tstIsGroup']==1) echo "<b>" . $row_rs_SubTests['tstName'] . "</b>"; 
                                else echo $row_rs_SubTests['tstName'];
                            ?>
                        </td>
                        <td align="center">
                            <input type="number" class="price-input cost-price" data-id="<?php echo $row_rs_SubTests['tstId']; ?>" data-field="tstCostPrice" value="<?php echo $row_rs_SubTests['tstCostPrice']; ?>" disabled />
                        </td>
                        <td align="center">
                            <input type="number" class="price-input sale-price" data-id="<?php echo $row_rs_SubTests['tstId']; ?>" data-field="tstPrice" value="<?php echo $row_rs_SubTests['tstPrice']; ?>" disabled />
                        </td>
                      </tr>
                      <?php
                        // LEVEL - 3
                        mysql_select_db($database_smtlab_conn, $smtlab_conn);
                        $query_rs_SubSubTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_SubTests['tstId']);
                        $rs_SubSubTests = mysql_query($query_rs_SubSubTests, $smtlab_conn) or die(mysql_error());
                        $row_rs_SubSubTests = mysql_fetch_assoc($rs_SubSubTests);
                        $totalRows_rs_SubSubTests = mysql_num_rows($rs_SubSubTests);
                        
                        if($totalRows_rs_SubSubTests>0) {
                            do { 
                        ?>
                              <tr>
                                <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_SubSubTests['tstId']; ?>" class="test-id-link"> <?php echo $row_rs_SubSubTests['tstId']; ?></a></td>
                                <td class="test-indent-3">
                                  <?php 
                                      if($row_rs_SubSubTests['tstIsGroup']==1) echo "<b>" . $row_rs_SubSubTests['tstName'] . "</b>"; 
                                      else echo $row_rs_SubSubTests['tstName'];
                                  ?>
                                </td>
                                <td align="center">
                                    <input type="number" class="price-input cost-price" data-id="<?php echo $row_rs_SubSubTests['tstId']; ?>" data-field="tstCostPrice" value="<?php echo $row_rs_SubSubTests['tstCostPrice']; ?>" disabled />
                                </td>
                                <td align="center">
                                    <input type="number" class="price-input sale-price" data-id="<?php echo $row_rs_SubSubTests['tstId']; ?>" data-field="tstPrice" value="<?php echo $row_rs_SubSubTests['tstPrice']; ?>" disabled />
                                </td>
                              </tr>
                              <?php
                                // LEVEL - 4
                                mysql_select_db($database_smtlab_conn, $smtlab_conn);
                                $query_rs_SubSubSubTests = sprintf("SELECT * FROM tbl_smt_testlookup WHERE tstGrpId = %s ORDER BY tstListNo ", $row_rs_SubSubTests['tstId']);
                                $rs_SubSubSubTests = mysql_query($query_rs_SubSubSubTests, $smtlab_conn) or die(mysql_error());
                                $row_rs_SubSubSubTests = mysql_fetch_assoc($rs_SubSubSubTests);
                                $totalRows_rs_SubSubSubTests = mysql_num_rows($rs_SubSubSubTests);
                        
                                if($totalRows_rs_SubSubSubTests>0) {   
                                    do { 
                                    ?>
                                      <tr>
                                        <td align="center"><a href="edit_test.php?tstId=<?php echo $row_rs_SubSubSubTests['tstId']; ?>" class="test-id-link"> <?php echo $row_rs_SubSubSubTests['tstId']; ?></a></td>
                                        <td class="test-indent-4">
                                          <?php 
                                              if($row_rs_SubSubSubTests['tstIsGroup']==1) echo "<b>" . $row_rs_SubSubSubTests['tstName'] . "</b>"; 
                                              else echo $row_rs_SubSubSubTests['tstName'];
                                          ?>
                                        </td>
                                        <td align="center">
                                            <input type="number" class="price-input cost-price" data-id="<?php echo $row_rs_SubSubSubTests['tstId']; ?>" data-field="tstCostPrice" value="<?php echo $row_rs_SubSubSubTests['tstCostPrice']; ?>" disabled />
                                        </td>
                                        <td align="center">
                                            <input type="number" class="price-input sale-price" data-id="<?php echo $row_rs_SubSubSubTests['tstId']; ?>" data-field="tstPrice" value="<?php echo $row_rs_SubSubSubTests['tstPrice']; ?>" disabled />
                                        </td>
                                      </tr>
                                      <?php
                                    } while ($row_rs_SubSubSubTests = mysql_fetch_assoc($rs_SubSubSubTests));
                                } 
                            } while ($row_rs_SubSubTests = mysql_fetch_assoc($rs_SubSubTests)); 
                        }  
                } while ($row_rs_SubTests = mysql_fetch_assoc($rs_SubTests)); 
            }     
        } while ($row_rs_MainTests = mysql_fetch_assoc($rs_MainTests)); 
    }   
    } while ($row_rs_GroupTests = mysql_fetch_assoc($rs_GroupTests)); ?>
    </tbody>
    </table>
</div>

<script type="text/javascript">
$(document).ready(function() {
    // Modify Mode Toggle
    $('#btn-modify-mode').on('click', function() {
        if ($(this).hasClass('unlocked')) {
            // Lock it back
            lockInputs();
        } else {
            // Show password modal
            $('#manager-password').val('');
            $('#password-error').hide();
            $('#password-modal').css('display', 'flex').hide().fadeIn(200);
            $('#manager-password').focus();
        }
    });

    $('#btn-cancel').on('click', function() {
        $('#password-modal').fadeOut(200);
    });

    $('#btn-auth').on('click', function() {
        authenticate();
    });

    $('#manager-password').on('keypress', function(e) {
        if(e.which == 13) authenticate();
    });

    function authenticate() {
        var password = $('#manager-password').val();
        $('#btn-auth').prop('disabled', true).text('CHECKING...');
        
        $.ajax({
            url: 'ajax_verify_admin_password.php',
            type: 'POST',
            data: { password: password },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    $('#password-modal').fadeOut(200);
                    unlockInputs();
                } else {
                    $('#password-error').show();
                }
                $('#btn-auth').prop('disabled', false).text('AUTHORIZE');
            },
            error: function() {
                alert('Connection error');
                $('#btn-auth').prop('disabled', false).text('AUTHORIZE');
            }
        });
    }

    function unlockInputs() {
        $('.price-input').prop('disabled', false);
        $('#btn-modify-mode').addClass('unlocked').css('background-color', '#10b981');
        $('#lock-icon').text('🔓');
        $('#btn-text').text('MODE: EDITING');
        $('.search-card').css('border-bottom', '3px solid #10b981');
    }

    function lockInputs() {
        $('.price-input').prop('disabled', true);
        $('#btn-modify-mode').removeClass('unlocked').css('background-color', '#1e293b');
        $('#lock-icon').text('🔒');
        $('#btn-text').text('MODIFY PRICES');
        $('.search-card').css('border-bottom', '1px solid #ddd');
    }

    // Existing save logic
    $('.price-input').on('change', function() {
        var input = $(this);
        var tstId = input.data('id');
        var field = input.data('field');
        var value = input.val();
        
        input.css('background-color', '#fff9c4'); 
        
        $.ajax({
            url: 'ajax_update_test_price.php',
            type: 'POST',
            data: {
                tstId: tstId,
                field: field,
                value: value
            },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    input.css('background-color', '#c8e6c9'); 
                    setTimeout(function() {
                        input.css('background-color', '#fff'); 
                    }, 1000);
                } else {
                    alert('Error: ' + response.message);
                    input.css('background-color', '#ffcdd2');
                }
            },
            error: function() {
                alert('Connection error. Please try again.');
                input.css('background-color', '#ffcdd2');
            }
        });
    });
});
</script>

<style>
.modal-overlay {
    position: fixed;
    top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(15, 23, 42, 0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(8px);
}
.modal-content {
    background: white;
    width: 400px;
    border-radius: 8px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    animation: slideUp 0.3s ease-out;
}
@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.modal-header {
    background: #0f172a;
    color: white;
    padding: 15px 20px;
    font-weight: 700;
    font-size: 16px;
}
.modal-body { padding: 20px; }
.modal-input {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
}
.modal-input:focus {
    border-color: #3b82f6;
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}
.modal-footer {
    padding: 15px 20px;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.btn-secondary {
    background: #e2e8f0;
    color: #475569;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
}
.price-input {
    width: 100px;
    padding: 5px 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-align: right;
    font-weight: 700;
    transition: all 0.3s;
}
.price-input:disabled {
    background-color: #f8fafc;
    color: #cbd5e1;
    border-color: #f1f5f9;
    cursor: not-allowed;
}
.cost-price { color: #64748b; }
.sale-price { color: #10b981; }
.price-input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 5px rgba(15, 23, 42, 0.2);
    outline: none;
}
</style>

</body>
</html>
