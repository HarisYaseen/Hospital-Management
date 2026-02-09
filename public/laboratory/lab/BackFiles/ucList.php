<?php require_once('Connections/smtlab_conn.php'); 

//$townId = $_GET['townId'];
//$query_rsUC = "SELECT * FROM tbl_smt_uc WHERE townId = $townId ORDER BY ucName";



mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsUC = "SELECT * FROM tbl_smt_uc ORDER BY ucName";
$rsUC = mysql_query($query_rsUC, $smtlab_conn) or die(mysql_error());
$row_rsUC = mysql_fetch_assoc($rsUC);
$totalRows_rsUC = mysql_num_rows($rsUC);


do {

    echo '<option value="'.$row_rsUC['ucId'].'">'.$row_rsUC['ucName'].'</option>';
 }while ($row_rsUC = mysql_fetch_assoc($rsUC));
?>