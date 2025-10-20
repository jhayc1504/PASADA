
        <aside class="left-sidebar sidebar-light" id="left-sidebar" >
          <div id="sidebar" class="sidebar sidebar-with-footer">
            <!-- Aplication Brand -->
            <div class="app-brand">
              <a href="index.php">
              <span class="brand-name" >
               <img src="../assets/images/logo.png" alt="Mono"></span>
              </a>
            </div>
            <!-- begin sidebar scrollbar -->
            <div class="sidebar-left" data-simplebar style="height: 100%;">
              <!-- sidebar menu -->
              <ul class="nav sidebar-inner" id="sidebar-menu">
            <li <?php echo ($currentFileName == 'index.php') ? 'class="active"' : ''; ?>>
                <a class="sidenav-item-link" href="index.php">
                    <i class="mdi mdi-view-dashboard"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li class="section-title">
                Manage Tables
            </li>
            <li <?php echo ($currentFileName == 'members.php') ? 'class="active"' : ''; ?>>
                <!-- Payments and Billing -->
                <a class="sidenav-item-link" href="members.php">
                <i class="mdi mdi-account-supervisor"></i>
                    <span class="nav-text">Members</span>
                </a>
            </li>
            <li <?php echo ($currentFileName == 'trainers.php') ? 'class="active"' : ''; ?>>
                <!-- Payments and Billing -->
                <a class="sidenav-item-link" href="trainers.php">
                <i class="mdi mdi-account-supervisor"></i>
                    <span class="nav-text">Trainers</span>
                </a>
            </li>

            <li>
        </ul>
      </div>
          </div>
            </aside>