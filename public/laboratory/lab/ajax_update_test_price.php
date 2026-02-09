<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

// Check authorization
if (!isset($_SESSION['MM_Username'])) {
    die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
}

if (isset($_POST['tstId']) && isset($_POST['field']) && isset($_POST['value'])) {
    $tstId = intval($_POST['tstId']);
    $field = $_POST['field']; // 'tstPrice' or 'tstCostPrice'
    $value = doubleval($_POST['value']);
    
    // Validate field name to prevent SQL injection
    if ($field !== 'tstPrice' && $field !== 'tstCostPrice') {
        die(json_encode(['status' => 'error', 'message' => 'Invalid field']));
    }
    
    mysql_select_db($database_smtlab_conn, $smtlab_conn);
    $updateSQL = sprintf("UPDATE tbl_smt_testlookup SET %s = %s WHERE tstId = %s", $field, $value, $tstId);
    
    if (mysql_query($updateSQL, $smtlab_conn)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysql_error()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
}
?>
