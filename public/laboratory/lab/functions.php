<?php
function getNextFeeTimeNo($vstId)
{
	global $database_smtlab_conn, $smtlab_conn;
	
	$nxtFeeTimeNo = 1;
	
	 $sql_rsMaxFeeTimeNo = "
		SELECT max(feeTimeNo) AS maxFeeTimeNo FROM tbl_smt_fees WHERE vstId = " . $vstId;
		
	$rsMaxFeeTimeNo = mysql_query($sql_rsMaxFeeTimeNo);
	
	if(!$rsMaxFeeTimeNo || mysql_num_rows($rsMaxFeeTimeNo) == 0)
	{
		$nxtFeeTimeNo = 1;
	}
	else
	{
		$maxTimeNo = mysql_result($rsMaxFeeTimeNo, 0, 'maxFeeTimeNo');
		if(empty($maxTimeNo)) { $nxtFeeTimeNo = 1; }
		else { $nxtFeeTimeNo = $maxTimeNo + 1; }
	}
	return $nxtFeeTimeNo;
}

function feeTimeNos($vstId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsFeeTimeNo = "SELECT feeFee, feeTimeNo FROM tbl_smt_fees 
	WHERE  vstId = " . $vstId . " 
	AND	ftlId = " . $ftlId . " 
	ORDER BY feeTimeNo";
	$rsFeeTimeNo = mysql_query($query_rsFeeTimeNo, $smtlab_conn) or die(mysql_error());

	return $rsFeeTimeNo;
}

function getLabNo($feeId)
{
	global $database_smtlab_conn, $smtlab_conn;

	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	$query_rsLabNo = "SELECT tbl_smt_labtest.labId FROM tbl_smt_labtest, tbl_smt_lab WHERE tbl_smt_labtest.labId = tbl_smt_lab.labId AND feeId = " . $feeId;
	$rsLabNo = mysql_query($query_rsLabNo, $smtlab_conn) or die(mysql_error());
	$row_rsLabNo = mysql_fetch_assoc($rsLabNo);
	
	return $row_rsLabNo['labId'];
}

function updateVisitAccount($vstId, $feeFee)
{
		global $database_smtlab_conn, $smtlab_conn;

	$updateVisitFee = sprintf("
			UPDATE tbl_smt_visit 
			SET vstAmount = vstAmount + %s   		    
			WHERE vstId = %s",
				GetSQLValueString($feeFee, "int"),
				GetSQLValueString($vstId, "int"));
			mysql_select_db($database_smtlab_conn, $smtlab_conn);
		$Result1 = mysql_query($updateVisitFee, $smtlab_conn) or die(mysql_error());			
}

function getTestsName($tId) 
{
global $database_smtlab_conn, $smtlab_conn;
mysql_select_db($database_smtlab_conn, $smtlab_conn);

	$query_rsTestName = 
		"SELECT tstName, tstNrmlVal 
		FROM tbl_smt_testlookup  
		WHERE tstId = $tId";
	$rsTestName = mysql_query($query_rsTestName, $smtlab_conn) or die(mysql_error());
	$row_rsTestName = mysql_fetch_assoc($rsTestName);
	$totalRows_rsTestName = mysql_num_rows($rsTestName);
	
	return $row_rsTestName;
}


function findUser($usrId)
{
global $database_smtlab_conn, $smtlab_conn;
mysql_select_db($database_smtlab_conn, $smtlab_conn);
//$usrId = $_SESSION['usrId'];

	$query_rsUser = "SELECT usrName FROM tbl_smt_users WHERE usrId = $usrId";
	$rsUser = mysql_query($query_rsUser, $smtlab_conn) or die(mysql_error());
	$row_rsUser = mysql_fetch_assoc($rsUser);
	$totalRows_rsUser = mysql_num_rows($rsUser);
	if($totalRows_rsUser > 0)
	{
		return $row_rsUser['usrName'];
	}
	else
		return 0;
}

function findAge($dob)
{
	$date1 = $dob;
	$totalAge = "";
	$date2 = date('Y-m-d');
	$pntAge = floor((time() - strtotime($date1)) / 31556926);
	$lastDOB = date("Y-m-d", mktime(0,0,0, substr($date1,5,2), substr($date1,8,2), substr($date1,0,4)+$pntAge));
	$dayz = round(abs(strtotime($lastDOB) - strtotime($date2))/86400);
	
	$pntMon = floor($dayz / 30);
	$pntDay = $dayz - ($pntMon*30);
	
	if($pntAge!=0)
	{
		$totalAge .= "<b>" . $pntAge . "</b><font size=1>Yrs</font> ";
	}
	if($pntMon!=0 && $pntAge==0)
	{
		$totalAge .= "<b>" . $pntMon . "</b><font size=1>Mth</font> ";
	}
	if($pntDay!=0 && $pntMon==0 && $pntAge==0)
	{
		$totalAge .= "<b>" . $pntDay . "</b><font size=1>Day</font>";
	}
	echo $totalAge;
}
function findFullAge($dob)
{
	$date1 = $dob;
	$totalAge = "";
	$date2 = date('Y-m-d');
	$pntAge = floor((time() - strtotime($date1)) / 31556926);
	$lastDOB = date("Y-m-d", mktime(0,0,0, substr($date1,5,2), substr($date1,8,2), substr($date1,0,4)+$pntAge));
	$dayz = round(abs(strtotime($lastDOB) - strtotime($date2))/86400);
	
	$pntMon = floor($dayz / 30);
	$pntDay = $dayz - ($pntMon*30);
	
	if($pntAge!=0)
	{
		$totalAge .= "<b>" . $pntAge . "</b><font size=1>Yrs</font> ";
	}
	if($pntMon!=0)
	{
		$totalAge .= "<b>" . $pntMon . "</b><font size=1>Mth</font> ";
	}
	if($pntDay!=0)
	{
		$totalAge .= "<b>" . $pntDay . "</b><font size=1>Day</font>";
	}
	echo $totalAge;
}
?>