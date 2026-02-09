<?php require_once('Connections/smtlab_conn.php'); 
require_once('functions.php'); 


if (!isset($_SESSION)) {
  session_start();
}

$usrId = $_SESSION['usrId'];
$grpId = $_SESSION['MM_UserGroup'];	      

$vstId = "-1";
if (isset($_GET['vstId'])) {
  $vstId = (get_magic_quotes_gpc()) ? $_GET['vstId'] : addslashes($_GET['vstId']);
}

$ftlId = "-1";
if (isset($_GET['ftlId'])) {
  $ftlId = (get_magic_quotes_gpc()) ? $_GET['ftlId'] : addslashes($_GET['ftlId']);
}

if (isset($_GET['feeTimeNo'])) {
  $feeTimeNo = (get_magic_quotes_gpc()) ? $_GET['feeTimeNo'] : addslashes($_GET['feeTimeNo']);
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

mysql_select_db($database_smtlab_conn, $smtlab_conn);
$query_rsPatient = sprintf("
SELECT 	*  
FROM 		tbl_smt_patient, tbl_smt_visit   
WHERE 	tbl_smt_patient.pntId = tbl_smt_visit.pntId 
AND vstId = %s ", $vstId);

$rsPatient = mysql_query($query_rsPatient, $smtlab_conn) or die(mysql_error());
$row_rsPatient = mysql_fetch_assoc($rsPatient);
$totalRows_rsPatient = mysql_num_rows($rsPatient);

if($ftlId == 0)
{
	$query_rsFees = "
	SELECT 	feeId, sum(feeFee) AS feeFee, ftlTitle, tbl_smt_feetitle.ftlId, feeDate, forgId     
	FROM 		tbl_smt_fees, tbl_smt_feetitle 
	WHERE 	tbl_smt_fees.ftlId = tbl_smt_feetitle.ftlId  
	AND 		vstId = $vstId  
	GROUP BY tbl_smt_feetitle.ftlTitle ORDER BY tbl_smt_feetitle.ftlId ASC";
	//		AND 		tbl_smt_feetitle.ftlId NOT IN (3,4)
}

else
{
	$query_rsFees = "
	SELECT 	feeId, feeFee, ftlTitle, tbl_smt_feetitle.ftlId, feeDate, forgId     
	FROM 		tbl_smt_fees, tbl_smt_feetitle 
	WHERE 	tbl_smt_fees.ftlId = tbl_smt_feetitle.ftlId  
	AND 		vstId = $vstId  
	AND 		feeTimeNo = $feeTimeNo 
	AND 		tbl_smt_fees.ftlId = $ftlId   	
	GROUP BY tbl_smt_feetitle.ftlTitle ORDER BY tbl_smt_feetitle.ftlId ASC";
	//		AND 		tbl_smt_feetitle.ftlId NOT IN (3,4)
}
//AND 		tbl_smt_feetitle.ftlId NOT IN (3,4) EXCLUDES OPD FEE
$rsFees = mysql_query($query_rsFees, $smtlab_conn) or die(mysql_error());
$row_rsFees = mysql_fetch_assoc($rsFees);
$totalRows_rsFees = mysql_num_rows($rsFees);


function getRsVisitTests($feeId, $vstId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);

	if($ftlId==0)
	{
		$query_rsVisitTests = "SELECT * 
		FROM tbl_smt_labtest, tbl_smt_lab, tbl_smt_testlookup  
		WHERE  tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
		AND tbl_smt_lab.labId = tbl_smt_labtest.labId 
		AND tstIsShow = 1 
		AND  vstId = $vstId";
		$rsVisitTests = mysql_query($query_rsVisitTests, $smtlab_conn) or die(mysql_error());		
	}
	else
	{
		$query_rsVisitTests = "SELECT * 
		FROM tbl_smt_labtest, tbl_smt_testlookup  
		WHERE  tbl_smt_testlookup.tstId = tbl_smt_labtest.tstId 
		AND tstIsShow = 1 
		AND  feeId = $feeId";
		$rsVisitTests = mysql_query($query_rsVisitTests, $smtlab_conn) or die(mysql_error());
	}
	return $rsVisitTests;
}

function getRsVisitOT($feeId, $vstId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	if($ftlId==0)
	{
		$query_rsOTFee = "SELECT * 
		FROM tbl_smt_procedure, tbl_smt_procedurelookup  
		WHERE tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 
		AND vstId = $vstId";
		$rsOTFee = mysql_query($query_rsOTFee, $smtlab_conn) or die(mysql_error());
	}
	else
	{
		$query_rsOTFee = "SELECT * 
		FROM tbl_smt_procedure, tbl_smt_procedurelookup  
		WHERE tbl_smt_procedurelookup.plId = tbl_smt_procedure.plId 
		AND vstId = $vstId 
		AND  feeId = $feeId";
		$rsOTFee = mysql_query($query_rsOTFee, $smtlab_conn) or die(mysql_error());
	}
	return $rsOTFee;
}

function getRsOPD($feeId, $vstId, $ftlId)
{
	global $database_smtlab_conn, $smtlab_conn;
	mysql_select_db($database_smtlab_conn, $smtlab_conn);
	if($ftlId==0)
	{
		$query_rsOPD = "SELECT opdFee, docName, deptName 
		FROM tbl_smt_opd, tbl_smt_doctor, tbl_smt_department   
		WHERE tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND tbl_smt_department.deptId = tbl_smt_doctor.deptId 
		AND vstId = $vstId";
		$rsOPD = mysql_query($query_rsOPD, $smtlab_conn) or die(mysql_error());
	}
	else
	{
		$query_rsOPD = "SELECT opdFee, docName, deptName 
		FROM tbl_smt_opd, tbl_smt_doctor, tbl_smt_department   
		WHERE tbl_smt_opd.docId = tbl_smt_doctor.docId 
		AND tbl_smt_department.deptId = tbl_smt_doctor.deptId 
		AND vstId = $vstId 
		AND  feeId = $feeId";
		$rsOPD = mysql_query($query_rsOPD, $smtlab_conn) or die(mysql_error());
	}
	return $rsOPD;
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Accounts</title>
<style type="text/css">
<!--

.style22 {
	font-family: Arial, Helvetica, sans-serif;
	font-weight: bold;
	font-size:12px;
}
.styleright { border-right:dotted thin}
.style23 {font-family: Arial, Helvetica, sans-serif; font-size:12px}
.style32 {font-family: Verdana, Arial, Helvetica, sans-serif; font-weight: bold; font-size: 11px; }
.style33 {Verdana, Arial, Helvetica, sans-serif; font-size: 11px; }
.style34 { border-right:dotted thin;font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 10px; }
.style35 {font-size: 12px; font-family: Verdana, Arial, Helvetica, sans-serif;}
.style37 {
	font-size: 16px;
	font-weight: bold;
}
-->
</style>
</head>
<body>
<center>
<table border="0" cellpadding="0" cellspacing="3">
  <tr>
    <!--style="border-bottom:dotted;border-bottom-width:thin;">-->
    <td>
<table border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
		  <td align="center" class="style35"><strong>Tareen Impotency and Infertility Clinic</strong><br />

Liberty Mall, University Road Peshawar</span></td>
</tr>
<tr>
  <td align="center" class="style35"><span class="style37">OPD NO: <?php echo $row_rsPatient['vstTokenNo']; ?></span></td>
</tr>
</table>    </td>
  </tr>
<tr>
<td>

<table border="0" align="center" cellpadding="2" cellspacing="0" style="border:dotted thin;">

  <?php do { ?>
  <tr>
			<td align="left" class="style34"><strong>DHN:</strong></td>
      <td class="style33"><?php echo $row_rsPatient['pntId']; ?></td>
		</tr>
    <tr>
      <td align="left" class="style34"><strong>Patient Name:</strong></td>
      <td class="style33"><a href="frm_investigation.php?vstId=<?php echo $vstId;?>"><?php echo strtoupper($row_rsPatient['pntName']); ?></a></td>
	    </tr>
    <tr>
      <td align="left" class="style34"><strong>Age:</strong></td>
      <td class="style33"><?php  echo $yr = $row_rsPatient['pntAge']; ?> Y / <?php  echo $mon = $row_rsPatient['pntMon']; ?> M / <?php  echo $day = $row_rsPatient['pntDay']; ?> D</span></td>
    </tr>
        <?php
if($ftlId!=0)
{
?>
    <?php 
	if($ftlId==4)
	{
	?>
    
    <tr>
      <td align="left" class="style34"><strong>Lab No:</strong></td>
      <td class="style33"><?php echo getLabNo($row_rsFees['feeId']); ?></td>
      </tr>
	<?php
    }
	?>
    <tr>
      <td align="left" class="style34"><strong>Fee Id:</strong></td>
      <td class="style33"><?php echo $row_rsFees['feeId']; ?></td>
      </tr>
    <tr>
      <td align="left" class="style34"><strong>Fee Date:</strong></td>
      <td class="style33"><?php echo split_Date(substr($row_rsFees['feeDate'],0,10)) . substr($row_rsFees['feeDate'],10,10); ?></td>
    </tr>
<?php
}
?>
	<tr>
      <td align="left" class="style34"><strong>Print Date</strong></td>
      <td class="style33"><?php echo date('d-M-y h:i A'); ?></td>
      </tr>
<?php if($row_rsFees['forgId']==2)
{
?>
	<tr>
	  <td align="left" bgcolor="#C5E0C5" class="style34" style="border-top:dotted thin;"><strong>Patient Type</strong></td>
	  <td align="center" bgcolor="#C5E0C5" class="style37" style="border-top:dotted thin;"><?php if($row_rsFees['forgId']==1) { echo 'Normal'; } elseif($row_rsFees['forgId']==2) { echo 'Zakat'; }  ?></td>
	  </tr>
<?php
}
?>   

		<?php } while ($row_rsPatient = mysql_fetch_assoc($rsPatient)); 
					mysql_data_seek($rsPatient, 0);
					$row_rsPatient = mysql_fetch_assoc($rsPatient);
		?>
</table></td>
</tr>
<tr>
  <td valign="middle"><hr/></td>
</tr>
<tr>
<td>
<table border="0" align="center" cellpadding="2" cellspacing="0" style="border:dotted thin">
		

      <tr>
        <td colspan="2" align="center"><span class="style22"><?php 
		echo 'PAYMENTS DETAILS' 
			
		?></span></td>
      </tr>
	    <tr bgcolor="#C5E0C5">
        <td align="center" style="border-bottom:dotted thin;border-right:dotted thin; border-top:dotted thin"><span class="style23"><?php 
		
		echo 'Account Title' ?></span></td>
		  <td align="center" style="border-bottom:dotted thin; 	border-top:dotted thin"><span class="style23"><?php 
		  
		  echo 'Fee' ?></span></td>
		</tr>
	

				<?php 
				$totalFee = 0.0;
				do{
				
				?>
					<tr>
					<td style="border-right:dotted thin"><span class="style32">
						<?php 
						if($row_rsFees['ftlId'] == 2) 
						{
							echo "OPD Type";
						}
						else
							echo $row_rsFees['ftlTitle']; ?>
                    </span></td>
					<td align="right" class="style33"><?php 
					if($row_rsFees['ftlId']<=3)
					{
						echo "&nbsp;"; 
					}
					?></td>
		</tr>
				<?php
					/////////////////////////
					if($row_rsFees['ftlId'] == 4)
					{
						$rsVisitTests = getRsVisitTests($row_rsFees['feeId'],$vstId, $ftlId);
		
						while($row_rsVisitTests = mysql_fetch_assoc($rsVisitTests))
						{
				?>
							<tr>
								<td class="style34">&nbsp;&nbsp;&nbsp;<?php echo $row_rsVisitTests['tstName']; ?></td>
							  <td align="right" class="style33">
							  <?php
									echo $row_rsVisitTests['labtPrice']; 
							  ?></td>
		</tr>
				<?php		
						}
						mysql_data_seek($rsVisitTests, 0);

					}
					/////////////////////////
					elseif($row_rsFees['ftlId'] == 2 || $row_rsFees['ftlId'] == 3) 
					{
						$rsOPD = getRsOPD($row_rsFees['feeId'],$vstId, $ftlId);
						
						while($row_rsOPD = mysql_fetch_assoc($rsOPD))
						{
				?>
							<tr>
								<td class="style34">&nbsp;&nbsp;<?php echo $row_rsOPD['deptName'] . "(" . $row_rsOPD['docName'] . ")"; ?></td>
							  <td align="right" class="style33"><?php 
							 
							  echo $row_rsOPD['opdFee']; 

							  ?></td>
		</tr>
				<?php		
						}
						mysql_data_seek($rsOPD, 0);
					}
					/////////////////////////
					elseif($row_rsFees['ftlId'] == 5) 
					{
						$rsVisitUs = getRsVisitUs($vstId);
						
						while($row_rsVisitUs = mysql_fetch_assoc($rsVisitUs))
						{
				?>
							<tr>
								<td class="style34">&nbsp;&nbsp;&nbsp;<?php echo $row_rsVisitUs['ulName']; ?></td>
							  <td align="right" class="style33"><?php 
							 
							  echo $row_rsVisitUs['usFee']; 

							  ?></td>
		</tr>
				<?php		
						}
						mysql_data_seek($rsVisitUs, 0);
					}
					///////////////////////////
					elseif($row_rsFees['ftlId'] == 6) 
					{
						$rsOTFee = getRsVisitOT($row_rsFees['feeId'],$vstId, $ftlId);
						
						while($row_rsOTFee = mysql_fetch_assoc($rsOTFee))
						{
				?>
							<tr>
								<td class="style34">&nbsp;&nbsp;&nbsp;<?php echo $row_rsOTFee['plName']; ?></td>
							  <td align="right" class="style33"><?php 
							 
							  echo $row_rsOTFee['prcFee']; 

							  ?></td>
		</tr>
				<?php		
						}
						mysql_data_seek($rsOTFee, 0);
					}
					?>
			<!--
      <tr>
        <td><strong>Sub Total:<?php //echo $row_rsFees['ftlTitle']; ?></strong></td>
				<td align="right"><strong><?php //echo $row_rsFees['feeFee']; ?></strong></td>
		  </tr>
			-->
			<?php 
				$totalFee += $row_rsFees['feeFee'];
			}while($row_rsFees = mysql_fetch_assoc($rsFees));
			mysql_data_seek($rsFees, 0);
			$row_rsFees = mysql_fetch_assoc($rsFees);

			?>
	    <tr>
        <td align="right" style="border-right:dotted thin; border-top:dotted thin"><span class="style32"><strong>Total</strong></span></td>
				
				<td align="right" style="border-top:dotted thin"><span class="style32"><strong><?php echo $totalFee; ?></strong></span></td>
	</tr>
</table></td>
  </tr>
</table>
<center>
</body>
</html>
<?php
mysql_free_result($rsPatient);
mysql_free_result($rsFees);
?>