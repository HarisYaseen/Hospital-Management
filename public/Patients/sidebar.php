    <style>
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #4b0082; /* Pharmacy Color */
            color: #fff;
            position: fixed;
            left: 0; top: 0;
            z-index: 1000;
        }
        .sidebar .brand {
            padding: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            background: rgba(0,0,0,0.1);
        }
        .sidebar .nav-link {
            padding: 12px 20px;
            color: #fff;
            font-size: 14px;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav-link i {
            width: 25px;
        }
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.2); /* Lighter transparent white for Indigo background */
            color: #fff;
            border-left: 4px solid #fff;
        }
    </style>
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    <nav class="sidebar p-0">
      <div class="brand">Patient Manager</div>
      <ul class="nav flex-column p-3">
        
        <li class="nav-item">
          <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">
            <i class="fas fa-home mr-2"></i>Dashboard
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page == 'add_patient.php' ? 'active' : '' ?>" href="add_patient.php">
            <i class="fas fa-user-plus mr-2"></i>Add Patient
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page == 'view_patient.php' ? 'active' : '' ?>" href="view_patient.php">
            <i class="fas fa-users mr-2"></i>View Patients
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#" data-toggle="modal" data-target="#searchModal">
            <i class="fas fa-search mr-2"></i>Search Patient
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= $current_page == 'reports.php' ? 'active' : '' ?>" href="reports.php">
            <i class="fas fa-chart-line mr-2"></i>Reports
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="../admin/dashboard.php">
            <i class="fas fa-sign-out-alt mr-2"></i>Exit
          </a>
        </li>

      </ul>
    </nav>
