<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
// Include main HMS auth functions
require_once(__DIR__ . '/../../../functions/auth.php');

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


<nav id='cssmenu'>
    <div class="sidebar-brand">LABORATORY</div>
    <ul>
       <li class='active'><a href='home.php'><span>Dashboard</span></a></li>
    <?php
    if($usrGrp=="1" || $usrGrp=="2")
    {
    ?>
       <li><a href='frm_reg.php'><span>Patient Registration</span></a></li>
    <?php
    }
    ?>
    <?php
    if($usrGrp=="1" || $usrGrp=="5")
    {
    ?>
       <li><a href='lab.php'><span>Laboratory</span></a>
          <ul>
             <li><a href='lab.php'><span>Patient List</span></a></li>
             <li><a href='frm_test.php'><span>New Test</span></a></li>
             <li><a href='rpt_test_list.php'><span>All Test List</span></a></li>
             </ul>
       </li>
    <?php
    }
    ?>
    <?php
    if($usrGrp=="1" ||  $usrGrp=="3")
    {
    ?>
       <li><a href='#'><span>Accounts</span></a>
          <ul>
             <li><a href='frm_accounts.php'><span>HMIS Daily Sheet</span></a></li>
             <li><a href='#'><span>Statistical Reports</span></a>
                 <ul>
                   <li><a href="frm_search_reg_datewise.php">Patient List (Reg)</a></li>
                   <li><a href='frm_visit_history1.php'><span>1 Visit Only</span></a></li>
                   <li><a href='frm_visit_history.php'><span>>1 Visit</span></a></li>
                   <li><a href="frm_variable.php">Variable Summary</a></li>
                 </ul>
             </li>
             <li><a href='rpt_test_list.php'><span>Lab Reports</span></a>
                 <ul>
                   <li><a href='rpt_test_list.php'><span>All Test List</span></a></li>
                   <li><a href="frm_lab_test_search.php">Patient Test Search</a></li>
                   <li><a href='frm_lab_flow.php'><span>Test Flow</span></a></li>
                   <li><a href='frm_lab_rev_flow.php'><span>Revenue Flow</span></a></li>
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
       <li><a href='#'><span>Admin</span></a>
          <ul>
             <li><a href='frm_backup.php'><span>Backup</span></a></li>
             <li><a href='frm_repair.php'><span>Repair</span></a></li>
             <li><a href="frm_survey.php">New Survey</a></li>
             </ul>
       </li>
       <li><a href='#'>Help</a>
             <ul>
             <li><a href="#">User Guide</a></li>
             <li><a href="#">About</a></li>
             <li><a href="#">Version</a></li>
             </ul>
       </li>
             <?php
    }
    ?>

       <!-- Role-based Back / Logout at bottom of navigation -->
       <li style="margin-left:auto;">
        <?php if (function_exists('is_admin') && is_admin()): ?>
            <a href='../../admin/dashboard.php' style="color:#3498db; border-left:1px solid rgba(255,255,255,0.1);">
                <i class="fas fa-arrow-left"></i> <b>Back</b>
            </a>
        <?php else: ?>
            <a href='logout.php' style="color:#e74c3c; border-left:1px solid rgba(255,255,255,0.1);">
                <i class="fas fa-sign-out-alt"></i> <b>Log Out</b>
            </a>
        <?php endif; ?>
       </li>
    </ul>
</nav>

