<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}
// *** Validate request to login to this site.
 // Set timeout minutes


/*$timeout = 10;

$timeout = $timeout * 60; // Converts minutes to seconds
if (isset($_SESSION['start_time'])) {
    
	$elapsed_time = time() - $_SESSION['start_time'];

	if ($elapsed_time >= $timeout) {
        session_destroy();
       echo "<script>alert('Session Expired!!   Kindly Login Please'); window.location= 'index.php';</script>";
    }
}
$_SESSION['start_time'] = time();
*/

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
	case 4: 
		$usrGrp="4";	
	break;
	case 5: 
		$usrGrp="5";
	break;	
	case 6: 
		$usrGrp="6";
	break;
	default:
		die('This user group has no prviliages at this time');
}
?>

<table width="90%" border="0" align="center" cellpadding="5" cellspacing="0">
  <tr>
    <td>
    <div id='cssmenu'>
<ul>
   <li class='active has-sub'><a href='home.php'><span>Home</span></a></li>
<?php
if($usrGrp=="1" || $usrGrp=="2")
{
?>
   <li class='has-sub'><a href='frm_reg.php'><span>Patient Registration</span></a></li>
<?php
}
?>
<?php
if($usrGrp=="1" || $usrGrp=="5")
{
?>
   <li class='has-sub'><a href='lab.php'><span>Laboratory</span></a>
      <ul>
         <li><a href='lab.php'><span>Patient List</span></a></li>
         <li><a href='frm_test.php'><span>New Test</span></a></li>
         </ul>
   </li>
<?php
}
?>
<?php
if($usrGrp=="1" || $usrGrp=="2" || $usrGrp=="3")
{
?>
   <li class='has-sub'><a href='#'><span>Accounts</span></a>
      <ul>
         <li><a href='frm_accounts.php'><span>HMIS Daily Sheet</span></a></li>
         <li class='has-sub'><a href='#'><span>Statistical Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;&gt;&gt;&gt;</span></a>
             <ul>
               <li><a href="frm_search_reg_datewise.php">Patient List Reg Wise</a></li>
               <li><a href='frm_visit_history1.php'><span>1 Visit Only</span></a></li>
               <li><a href='frm_visit_history.php'><span>More than 1 Visit</span></a></li>
               <li class='has-sub'><a href="frm_variable.php">Variable Summary</a></li>
             </ul>
         </li>
         <li class='has-sub'><a href='rpt_test_list.php'><span>Lab Specific Reports</span> <span style="font-size:9px;">&nbsp;&nbsp;&gt;&gt;&gt;</span></a>
             <ul>
               <li><a href='rpt_test_list.php'><span>All Test List</span></a></li>
               <li><a href="frm_lab_test_search.php">Patient Test Search</a></li>
               <li><a href='frm_lab_flow.php'><span>Test Flow</span></a></li>
               <li class='last'><a href='frm_lab_rev_flow.php'><span>Test Revenue Flow</span></a></li>
             </ul>
         </li>
         </ul>
   </li>
<?php
}
?>
<?php
if($usrGrp=="1")
{
?>
   <li class='has-sub'><a href='#'><span>Admin</span></a>
      <ul>
         <li><a href='frm_backup.php'><span>Backup</span></a></li>
         <li><a href='frm_repair.php'><span>Repair</span></a></li>
         <li><a href="frm_survey.php">New Survey</a></li>
         <li><a href='frm_test.php'><span>New Test</span></a></li>
		 <li class='last'><a href='frm_chpass.php'><span>Reset Password</span></a></li>
         </ul>
   </li>
   <li class='has-sub'><a href='#'>Help</a>
         <ul>
         <li><a href="#">User Guid</a></li>
         <li><a href="#">About</a></li>
         <li><a href="#">Version</a></li>
         </ul>
         <?php
}
?>
   </li>   
   <li class='has-sub'>     <a href='index.php?doLogout=true'><b>Log-Out</b></a> </li>
</ul>

</div>
    </td>
  </tr>
</table>

