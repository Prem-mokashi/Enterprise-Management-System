<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>REGISTRATION | QUESTION CONFIGURATION</title>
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

               },
               "regType": function(column, row) {
                  if(row.au_con_reg_type == 1) {
                    return "Course Registration";
                  } else if(row.au_con_reg_type == 2) {
                    return "Internship Registration";
                  } else if(row.au_con_reg_type == 3) {
                    return "Project Registration";
                  } else if(row.au_con_reg_type == 4) {
                    return "Workshop Registration";
                  }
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
        <li class="active">QUESTION CONFIGURATION</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>QUESTION CONFIGURATION</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
               
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                 
                                  <th data-column-id="sl_no">Sl No</th>
                                  <th data-column-id="au_con_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                                  <th data-column-id="au_con_reg_type" data-formatter="regType">Registration Type</th>
                                  <th data-column-id="au_con_title">Title</th>
                                  <th data-column-id="au_con_question">Question</th>
                                  <th data-column-id="au_con_action">Action</th>
                                  <th data-column-id="created_at">Created Date and Time</th>
                                  <th data-column-id="updated_at">Updated Date and Time</th>
                                   
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                  <td>{{$sl_no++}}</td>
                                  <td>{{$details->au_con_id}}</td>
                                  <td>{{$details->au_con_reg_type}}</td>
                                  <td>{{$details->au_con_title}}</td>
                                  <td>{{$details->au_con_question}}</td>   
                                   
                                  <td>{{$details->au_con_action}}</td>
                                  <td>{{$details->created_at}}</td>
                                  <td>{{$details->updated_at}}</td>
                                   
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