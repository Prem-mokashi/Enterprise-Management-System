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
            <a href="#">
              <i class="fa fa-folder"></i> <span>Employee HRMS </span>
              <i class="fa fa-angle-left pull-right"></i>
              </a>
            <ul class="treeview-menu">
              <li class="treeview">
              <a href="{{ url('/leave_master') }}">
                <i class="fa fa-user-plus" aria-hidden="true"></i> <span>Leave Master</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/leave_balance_master') }}">
                <i class="fa fa-money" aria-hidden="true"></i> <span>Leave Balance Master</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/holidays_master') }}">
                <i class="fa fa-line-chart" aria-hidden="true"></i> <span>Holiday Master</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/payroll_master') }}">
                <i class="fa fa-list-ol" aria-hidden="true"></i> <span>Payroll Master</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/approve_leave') }}">
                <i class="fa fa-user-plus" aria-hidden="true"></i> <span>Approve/View Leave</span>
              </a>
            </li>
          </ul>
        </li>
          <li class="treeview">
            <a href="#">
              <i class="fa fa-folder"></i> <span> Inventory</span>
              <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
              <li><a href="{{ url('/purchase_master') }}">
              <i class="fa fa-file-text-o" aria-hidden="true"></i> Purchase Master(Embedded Electronics)</a></li>
              <li><a href="{{ url('/led_display') }}">
              <i class="fa fa-file-text-o" aria-hidden="true"></i> Purchase Master(LED Display)</a></li>
              <li><a href="{{ url('/sale') }}"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Sale Master</a></li>
              <li><a href="{{ url('/final_bill') }}"><i class="fa fa-shopping-cart" aria-hidden="true"></i> Final Bill</a></li>
              <li class="treeview">
               <a href="{{ url('/track') }}">
                   <i class="fa fa-map-marker"></i> <span>Track Master</span>
               </a>
              </li>
              <li><a href="{{ url('/damage') }}"><i class="fa fa-arrows-alt" aria-hidden="true"></i> Damage Master</a></li>

                <li class="treeview">
              <a href="#">
                <i class="fa fa-folder"></i> <span> Components</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li class="treeview">
                  <a href="{{ url('/customer_master') }}">
                    <i class="fa fa-group" aria-hidden="true"></i> <span>Customer Master</span>
                  </a>
                </li>

                <!-- <li class="treeview">
                  <a href="{{ url('/admin_master') }}">
                    <i class="fa fa-user" aria-hidden="true"></i> <span>Admin Master</span>
                  </a>
                </li> -->

                <li class="treeview">
                  <a href="{{ url('/request') }}">
                    <i class="fa fa-sitemap"></i> <span>Request Master</span>
                  </a>
                </li>

                <li class="treeview">
                  <a href="#">
                    <i class="fa fa-folder"></i> <span> Masters</span>
                    <i class="fa fa-angle-left pull-right"></i>
                    </a>
                    <ul class="treeview-menu">
                      <li><a href="{{ url('/category_master') }}"><i class="fa fa-puzzle-piece"></i> Category Master</a></li>
                      
                      <li class="treeview"><a href="{{ url('/component_master') }}">
                        <i class="fa fa-list" aria-hidden="true"></i> <span>Component Master</span>
                      </a>
                      </li>
                      <li><a href="{{ url('/vendor_master') }}"><i class="fa fa-users" aria-hidden="true"></i> Vendor Master</a></li>
                      <!-- <li><a href="{{ url('/account_master') }}"><i class="fa fa-bank" aria-hidden="true"></i> Account Master</a></li> -->
                    </ul>
                </li>
              </ul>
            </li>
             
            </ul>
          </li>
      </ul>
    </section>
  </aside>