<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>USER REGISTRATION | ADMIN MASTER</title>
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
        <li class="active">Quotation</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Quotation</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
               
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                   
                                   <th data-type="numeric" data-order="desc" data-column-id="au_qt_id">ID</th>
                                   <th data-column-id="au_qt_cus_name">Customer Name</th>
                                   <th data-column-id="au_qt_area">Area</th>
                                   <th data-column-id="au_qt_city">City</th>
                                   <th data-column-id="au_qt_quotation_no">Quotation No</th>
                                   <th data-column-id="au_qt_date">Date</th>
                                   <th data-column-id="au_qt_elevator_no">Elevator Number</th>
                                   <th data-column-id="au_qt_user_name">User Name</th>
                                   <th data-column-id="au_qt_user_email">User Email</th>
                                   <th data-column-id="created_at">Created Date and Time</th>
                                   <th data-column-id="updated_at">Updated Date and Time</th>
                                   <th data-column-id="au_qt_action">Action</th>
                                   
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->au_qt_id}}</td>
                                   <td>{{$details->au_qt_cus_name}}</td>
                                   <td>{{$details->au_qt_area}}</td>
                                   <td>{{$details->au_qt_city}}</td>
                                   <td>{{$details->au_qt_quotation_no}}</td>
                                   <td>{{$details->au_qt_date}}</td>
                                   <td>{{$details->au_qt_elevator_no}}</td>
                                   <td>{{$details->au_qt_user_name}}</td>
                                   <td>{{$details->au_qt_user_email}}</td>
                                   <td>{{$details->created_at}}</td>
                                   <td>{{$details->updated_at}}</td>
                                   <td>{{$details->au_qt_action}}</td>
                                   
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                            
                        <!-- </div> -->

                    <!-- </div> -->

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