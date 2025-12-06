<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>LIFT MANAGEMENT | ODERCOPY</title>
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
              
             }
           }).on("loaded.rs.jquery.bootgrid", function () {

          });

        });

      </script>

</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
    @if(Auth::user()->role === 1)

      @include('layouts.super_admin_nav')

    @elseif(Auth::user()->role === 2)

      @include('layouts.main_admin_nav')

    @elseif(Auth::user()->role === 3)

      @include('layouts.admin_nav')

    @elseif(Auth::user()->role === 4)

      @include('layouts.employee_hrms')

    @elseif(Auth::user()->role === 5)

      @include('layouts.employee_reg')

    @elseif(Auth::user()->role === 6)

      @include('layouts.employee_inventory')

    @endif
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">ODERCOPY</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>ODERCOPY</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
               
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>

                                   <th data-column-id="oc_id" data-type="numeric" data-order="desc">id</th>
                                   <th data-column-id="oc_quotation_no">QNo </th>
                                   <th data-column-id="oc_order_no">Order No</th>
                                   <th data-column-id="oc_dated">Dated</th>
                                   <th data-column-id="oc_date">Date</th>
                                   <th data-column-id="oc_customer_name">Customer Name</th>
                                   <th data-column-id="oc_area">Area</th>
                                   <th data-column-id="oc_city">City</th>
                                   <th data-column-id="oc_user_name">User Name</th>
                                   <th data-column-id="oc_user_email">User Email</th>
                                   <th data-column-id="created_at">Created date time</th>
                                   <th data-column-id="updated_at">Updated date time</th>

                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->oc_id}}</td>
                                   <td>{{$details->oc_quotation_no}}</td>
                                   <td>{{$details->oc_order_no}}</td>
                                   <td>{{$details->oc_dated}}</td>
                                   <td>{{$details->oc_date}}</td>
                                   <td>{{$details->oc_customer_name}}</td>
                                   <td>{{$details->oc_area}}</td>
                                   <td>{{$details->oc_city}}</td>
                                   <td>{{$details->oc_user_name}}</td>
                                   <td>{{$details->oc_user_email}}</td>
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