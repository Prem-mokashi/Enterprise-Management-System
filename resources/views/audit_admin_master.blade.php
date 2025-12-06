<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>REGISTRATION | ADMIN MASTER</title>
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
      
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::asset('/css/theme.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('/css/common.css') }}">

    <!-- jQuery 2.2.0 -->
    <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>


    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
    <script src="{{ URL::asset('/js/app.min.js') }}"></script>
    <script src="{{ URL::asset('/js/common.js') }}"></script>

    <script type="text/javascript">
         $(document).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

               }
             },
             "role": function(column, row) {
                  if(row.au_si_role  == 0 ){
                      return "No Access";
                  }else  if(row.au_si_role == 2 || row.au_si_role == "Editor"){
                      return "Editor";
                  }else  if(row.au_si_role == 3 || row.au_si_role == "Admin"){
                      return "Admin";
                  }
             },
             "status": function(column, row) {
                  if(row.au_si_status == 0 || row.au_si_status == "Inactive"){
                      return "Inactive";
                  }
                  else  if(row.au_si_status == 1 || row.au_si_status == "Active"){
                      return "Active";
                  }
             }
           });

          });

    </script>

</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">


      @include('layouts.nav_url')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Admin Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Admin Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
               
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                  <th>Sl No</th>
                                  <th data-type="numeric" data-order="desc" data-column-id="au_si_id" data-visible="false">ID</th>
                                  <th data-column-id="au_si_name">Name</th>
                                  <th data-column-id="au_si_username">UserName</th>
                                  <th data-column-id="au_si_password">Password</th>
                                  <th data-column-id="au_si_role" data-formatter="role">Role</th>
                                  <th data-column-id="au_si_status" data-formatter="status">Status</th>
                                  <th data-column-id="au_si_action">Action</th>
                                  <th data-column-id="au_si_user">User</th>
                                  <th data-column-id="created_date">Created Date and Time</th>
                                 
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->au_si_id}}</td>
                                   <td>{{$details->au_si_name}}</td>
                                   <td>{{$details->au_si_username}}</td>
                                   <td>{{$details->au_si_password}}</td>
                                   <td>{{$details->au_si_role}}</td>
                                   <td>{{$details->au_si_status}}</td>
                                   <td>{{$details->au_si_action}}</td>
                                   <td>{{$details->au_si_user}}</td>
                                   <td>{{$details->created_at}}</td>
                                   
                                  
                                </tr>
                                @endforeach
                             </tbody>
                            </table>

                </div>
  
            </div>
            <!-- /.box-body 
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
    </div>
      <!-- /.row -->
  </section>
    <!-- /.content -->
</div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>

</body>

</html>