<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>LIFT MANAGEMENT | QUOTATION</title>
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

          $("#command-add").click(function() {
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
              
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

               });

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
                                   <th data-column-id="qt_id" data-type="numeric" data-order="desc">id</th>
                                   <!-- <th>Sl No</th> -->
                                   <th data-column-id="qt_cus_name">Customer Name </th>
                                   <th data-column-id="qt_area">Area</th>
                                   <th data-column-id="qt_city">City</th>
                                   <th data-column-id="qt_quotation_no">Quotation No</th>
                                   <th data-column-id="qt_date">Date</th>
                                   <th data-column-id="qt_elevator_no">Elevator No</th>
                                   <th data-column-id="qt_mobile_no">Mobile No</th>
                                   <th data-column-id="qt_user_name">UserName</th>
                                   <th data-column-id="created_at">Created date time</th>
                                   <th data-column-id="updated_at">Updated date time</th>


                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->qt_id}}</td>
                                   <td>{{$details->qt_cus_name}}</td>
                                   <td>{{$details->qt_area}}</td>
                                   <td>{{$details->qt_city}}</td>
                                   <td>{{$details->qt_quotation_no}}</td>
                                   <td>{{$details->qt_date}}</td>
                                   <td>{{$details->qt_elevator_no}}</td>
                                   <td>{{$details->qt_mobile_no}}</td>
                                   <td>{{$details->qt_user_name}}</td>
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