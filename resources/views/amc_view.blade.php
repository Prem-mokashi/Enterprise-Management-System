<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>LIFT MANAGEMENT | AMC</title>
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
    <style type="text/css">
        .table-responsive {
            width: 90%;
            overflow: auto;
            overflow-y: hidden;
            white-space: nowrap;
        }

        .actionBar {
          position: relative;
          right: 110px;
        }

        .infoBar {
          position: relative;
          right: 115px;
        }

    </style>
    <script type="text/javascript">

         $(document).ready(function() {

         
          

          $("#command-add").click(function() {
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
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
  @include('layouts.admin_nav')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">AMC</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>AMC</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                    <div class="container">

                        <!-- <h1>Laravel Pagination</h1> -->
                        <!-- <div class="alert alert-default" id="success-alert">
                            <button type="button" class="close" data-dismiss="alert">x</button>
                            <strong style="color: green;">Success! </strong> Data Saved Successfully
                        </div>

                        <div class="alert alert-default" id="success-alert-update">
                            <button type="button" class="close" data-dismiss="alert">x</button>
                            <strong style="color: green;">Success! </strong> Data Updated Successfully
                        </div> -->

                        <!-- <div class="form-group">
                            <button type="button" class="btn btn-primary" id="command-add">+ Add</button>
                        </div> -->
                      
                        <!-- <div id="tag_container"> -->
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                  <!-- <th data-column-id="qt_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th > -->
                                   <th data-column-id="amc_id" data-type="numeric" data-order="desc">Id</th>
                                   <!-- <th>Sl No</th> -->
                                   <th data-column-id="amc_date">AMC date </th>
                                   <th data-column-id="amc_no">AMC No</th>
                                   <th data-column-id="amc_customer_name">customer Name</th>
                                   <th data-column-id="amc_email_id">Email-Id</th>
                                   <th data-column-id="amc_mobile_no">Mobile No</th>
                                   <th data-column-id="amc_area">Area</th>
                                   <th data-column-id="amc_city">City</th>
                                   <th data-column-id="amc_name_of_building">Name Of Building</th>
                                   <th data-column-id="amc_no_of_units">No Of Units</th>
                                   <th data-column-id="amc_travels">Travels</th>
                                   <th data-column-id="amc_type_of_lift">Type Of Lift</th>
                                   <th data-column-id="amc_no_of_floors">No Of Floors</th>
                                   <th data-column-id="amc_contract_period_from">Contract From</th>
                                   <th data-column-id="amc_contract_period_to">Contact To</th>
                                   <th data-column-id="amc_charges">Charges</th>
                                   <th data-column-id="amc_total_no_of_lifts">No Of Lifts</th>
                                   <th data-column-id="amc_total_year_maintenance">Maintenance</th>
                                   <th data-column-id="amc_user_name">User Name</th>
                                   <th data-column-id="amc_user_email">User Email</th>

                                   <th data-column-id="created_at">Created date time</th>
                                   <th data-column-id="updated_at">Updated date time</th>


                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->amc_id}}</td>
                                   <td>{{$details->amc_date}}</td>
                                   <td>{{$details->amc_no}}</td>
                                   <td>{{$details->amc_customer_name}}</td>
                                   <td>{{$details->amc_email_id}}</td>
                                   <td>{{$details->amc_mobile_no}}</td>
                                   <td>{{$details->amc_area}}</td>
                                   <td>{{$details->amc_city}}</td>
                                   <td>{{$details->amc_name_of_building}}</td>
                                   <td>{{$details->amc_no_of_units}}</td>
                                   <td>{{$details->amc_travels}}</td>
                                   <td>{{$details->amc_type_of_lift}}</td>
                                   <td>{{$details->amc_no_of_floors}}</td>
                                   <td>{{$details->amc_contract_period_from}}</td>
                                   <td>{{$details->amc_contract_period_to}}</td>
                                   <td>{{$details->amc_charges}}</td>
                                   <td>{{$details->amc_total_no_of_lifts}}</td>
                                   <td>{{$details->amc_total_year_maintenance}}</td>
                                   <td>{{$details->amc_user_name}}</td>
                                   <td>{{$details->amc_user_email}}</td>
                                   <td>{{$details->created_at}}</td>
                                   <td>{{$details->updated_at}}</td>
                                   
                                  
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                            
                        </div>

                    </div>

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