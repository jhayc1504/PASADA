
          <!-- Header -->
          <header class="main-header" id="header">
            <nav class="navbar navbar-expand-lg navbar-light" id="navbar">
              <!-- Sidebar toggle button -->
              <button id="sidebar-toggler" class="sidebar-toggle">
                <span class="sr-only">Toggle navigation</span>
              </button>
              <div class="navbar-right ">

                <ul class="nav navbar-nav">
                  <!-- Offcanvas -->
                
              
                  <!-- User Account -->
                  <li class="dropdown user-menu">
                    <button class="dropdown-toggle nav-link" data-toggle="dropdown">
                      <img src="../assets/images/default.jpg" class="user-image rounded-circle" alt="User Image" />
                      <!--<img src="<?php //echo ($ProfileById['photo'] == '') ? '../assets/images/default.jpg' : '../uploads/'.$ProfileById['photo']; ?>" class="user-image rounded-circle" alt="User Image" />-->
                      <span class="d-none d-lg-inline-block"><?php echo $role; ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                      <li>
                        <a class="dropdown-link-item" class="btn btn-primary btn-pill" data-toggle="modal" data-target="#modal-myprofile
                         ">
                          <i class="mdi mdi-account-outline"></i>
                          <span class="nav-text" >My Profile</span>
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-link-item" type="button"  data-toggle="modal" data-target="#modal-editmyprofile">
                          <i class="mdi mdi-settings"></i>
                          <span class="nav-text">Account Setting</span>
                        </a>
                      </li>

                      <li class="dropdown-footer">
                        <a class="dropdown-link-item" href="include/logout.php"> <i class="mdi mdi-logout"></i> Log Out </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>
            </nav>
          </header>