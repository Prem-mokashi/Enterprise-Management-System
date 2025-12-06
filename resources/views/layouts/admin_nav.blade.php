 <header class="main-header">
    <!-- Logo -->
    <a href="../dashboard.html" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><img src="../images/logo-3.jpg" class="img-circle" style="width:36px;height:36px;display:inline;"></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>INFYSKY</b>
      
      </span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </a>

           <div class="navbar-custom-menu">
                            <ul class="nav navbar-nav">
                                <!-- Messages: style can be found in dropdown.less-->

                                <!-- User Account: style can be found in dropdown.less -->
                                <li class="dropdown user user-menu">
                                    
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                        <img src="{{ Auth::user()->photo == '' ? URL::asset('/public/user1.jpg') : Auth::user()->photo }}" class="user-image" alt="User Image">
                                        <span class="hidden-xs"> {{ Auth::user()->name }}
                                        </span>
                                    </a>
                                    <ul class="dropdown-menu" style=" border: 1px solid #ccc;">

                                        <!-- Menu Footer-->
                                        <li class="user-header">
                                            <img src="{{ Auth::user()->photo == '' ? URL::asset('/public/user1.jpg') : Auth::user()->photo }}" class="img-circle" alt="User Image">
                                            <p>
                                                
                                                <small> {{ Auth::user()->name }} </small>
                                                {{ Auth::user()->email }}

                                            </p>
                                            <li class="user-footer">

                                                <div class="pull-left">
                                                    <a href="profile_master" class="btn btn-primary btn-flat">
                                                          Profile
                                                        </a>
                                                </div>
                                                <div class="pull-right">
                                                  <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                                    @csrf
                                                    <a href="{{ route('logout') }}" class="btn btn-primary btn-flat">
                                                        <i class="fa fa-sign-out" aria-hidden="true"></i> <span>Log Out</span>
                                                    </a>
                                                  
                                                    </form>
                                                </div>
                                            </li>
                                          </li>
                                    </ul>
                                  </li>

                            </ul>
                        </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
     
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>


           <li class="treeview">
                 <a href="{{ url('department_master_hrms') }}">
                  <i class="fa fa-building-o"></i><span> Department Master</span>
                </a>
              </li>

              <li class="treeview">
                 <a href="{{ url('designation_master') }}">
                  <i class="fa fa-sitemap"></i><span> Designation Master</span>
                </a>
              </li>
            
              <li class="treeview">
                 <a href="{{ url('employee_master') }}">
                  <i class="fa fa-users"></i><span> Employee Master</span>
                </a>
              </li>

           <li class="treeview">
                <a href="#">
                  <i class="fa fa-folder"></i> <span>PayRoll </span>
                  <i class="fa fa-angle-left pull-right"></i>
                  </a>
                  <ul class="treeview-menu">
                  <li><a href="{{ url('payroll_add') }}"><i class="fa fa-list-ol"></i> Payroll Add</a></li>
                  <li><a href="{{ url('payroll_default') }}"><i class="fa fa-list-ol"></i> Payroll Default</a></li>

                </ul>
              </li>

              <li class="treeview">
                <a href="#">
                  <i class="fa fa-folder"></i> <span>Masters </span>
                  <i class="fa fa-angle-left pull-right"></i>
                  </a>
                  <ul class="treeview-menu">
                  <li><a href="{{ url('designation_levels') }}"><i class="fa fa-level-up"></i> Designation Level</a></li>
                  <li><a href="{{ url('leave_types') }}"><i class="fa fa-suitcase"></i> Leave Types Master</a></li>
                  <li><a href="{{ url('managers_master') }}"><i class="fa fa-tasks"></i> Manager Master</a></li>
                  <li><a href="{{ url('holidays_master') }}"><i class="fa fa-calendar"></i> Holidays Master</a></li>
                  <li><a href="{{ url('week_off') }}"><i class="fa fa-clock-o"></i> Week Off</a></li>
                </ul>
              </li>

              <li class="treeview">
                <a href="#">
                  <i class="fa fa-folder"></i> <span>Admin </span>
                  <i class="fa fa-angle-left pull-right"></i>
                  </a>
                  <ul class="treeview-menu">
                  <!-- <li><a href="{{ url('admin_master') }}"><i class="fa fa-user"></i> Admin Master</a></li> -->
                  <li><a href="{{ url('approve_leave') }}"><i class="fa fa-user"></i> Leave Approve Master</a></li>
                  <li><a href="{{ url('report_leaves') }}"><i class="fa fa-calendar"></i> Leave History</a></li>

                </ul>
              </li>


     </ul>
    </section>
  </aside>