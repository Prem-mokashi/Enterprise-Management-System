<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>LIFT MANAGEMENT | MODERNISATION</title>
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
 @include('layouts.admin_nav')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">MODERNISATION</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>MODERNISATION</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>

                                   <th data-column-id="md_id" data-type="numeric" data-order="desc">Id</th>
                                   <th data-column-id="md_date">Modern Date </th>
                                   <th data-column-id="md_modern_no">Modern No</th>
                                   <th data-column-id="md_customer_name">Customer Name</th>
                                   <th data-column-id="md_area">Area</th>
                                   <th data-column-id="md_city">City</th>
                                   <th data-column-id="md_name_of_building">Name Of Building</th>
                                   <th data-column-id="md_no_of_lifts">No Of lifts</th>
                                   <th data-column-id="md_travels">Travels</th>
                                   <th data-column-id="md_type_of_lift">Type Of Lift</th>
                                   <th data-column-id="md_no_of_floors">No Of Floors</th>
                                   <th data-column-id="md_user_name">User Name</th>
                                   <th data-column-id="md_user_email">User Email</th>
                                   <th data-column-id="created_at">Created date time</th>
                                   <th data-column-id="updated_at">Updated date time</th>

                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->md_id}}</td>
                                   <td>{{$details->md_date}}</td>
                                   <td>{{$details->md_modern_no}}</td>
                                   <td>{{$details->md_customer_name}}</td>
                                   <td>{{$details->md_area}}</td>
                                   <td>{{$details->md_city}}</td>
                                   <td>{{$details->md_name_of_building}}</td>
                                   <td>{{$details->md_no_of_lifts}}</td>
                                   <td>{{$details->md_travels}}</td>
                                   <td>{{$details->md_type_of_lift}}</td>
                                   <td>{{$details->md_no_of_floors}}</td>
                                   <td>{{$details->md_user_name}}</td>
                                   <td>{{$details->md_user_email}}</td>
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