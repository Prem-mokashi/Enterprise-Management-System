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
                                        <img src="{{ Auth::user()->photo == '' ? URL::asset('utility/img/user1.jpg') : Auth::user()->photo }}" class="user-image" alt="User Image">
                                        <span class="hidden-xs"> {{ Auth::user()->name }}
                                        </span>
                                    </a>
                                    <ul class="dropdown-menu" style=" border: 1px solid #ccc ;">

                                        <!-- Menu Footer-->
                                        <li class="user-header">
                                            <img src="{{ Auth::user()->photo == '' ? URL::asset('utility/img/user1.jpg') : Auth::user()->photo }}" class="img-circle" alt="User Image">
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
            <i class="fa fa-history"></i> <span>Audit History Registration</span>
            <i class="fa fa-angle-left pull-right"></i>
          </a>
            <ul class="treeview-menu">

              <li class="treeview">
                <a href="{{ url('/audit_address_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Address Master</span>
                </a>
              </li>

              <li class="treeview">
                <a href="{{ url('/audit_collage_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Collage Master</span>
                </a>
              </li>

              <li class="treeview">
                <a href="{{ url('/audit_course_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Course Master</span>
                </a>
              </li>
              
              <li class="treeview">
                <a href="{{ url('/audit_department_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Department Master</span>
                </a>
              </li>

              <li class="treeview">
                <a href="{{ url('/audit_occupation_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Occupation Master</span>
                </a>
              </li>

              <li class="treeview">
                <a href="{{ url('/audit_payment_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Payment Master</span>
                </a>
              </li>

               <li class="treeview">
                <a href="{{ url('/audit_workshop_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Workshop Master</span>
                </a>
              </li>

              <li class="treeview">
                <a href="{{ url('/audit_question_master') }}">
                  <i class="fa fa-history" aria-hidden="true"></i> <span>Question Master</span>
                </a>
              </li>

              <li class="treeview">
          <a href="#">
            <i class="fa fa-history"></i> <span>Lift History </span>
            <i class="fa fa-angle-left pull-right"></i>
            </a>
            <ul class="treeview-menu">
            <li class="treeview">
              <a href="{{ url('/audit_quotation') }}">
                <i class="fa fa-history" aria-hidden="true"></i> <span>Quotation</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/audit_ordercopy') }}">
                <i class="fa fa-history" aria-hidden="true"></i> <span>Order Copy</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/audit_advance_amount') }}">
                <i class="fa fa-history" aria-hidden="true"></i> <span>Advance Amount</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/audit_amc') }}">
                <i class="fa fa-history" aria-hidden="true"></i> <span>AMC</span>
              </a>
            </li>

            <li class="treeview">
              <a href="{{ url('/audit_modernisation') }}">
                <i class="fa fa-history" aria-hidden="true"></i> <span>Modernisation</span>
              </a>
            </li>

          </ul>
        </li>

          </ul>
        </li>
      </ul>
  </section>
</aside>