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
                <!-- <div class="col-sm-12"> -->
                    <!-- <div class="container"> -->
                      
                        <!-- <div id="tag_container"> -->
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                   <th data-column-id="au_amc_id" data-type="numeric" data-order="desc">id</th>
                                   <!-- <th>Sl No</th> -->
                                   
                                   <th data-column-id="au_amc_customer_name">Customer Name</th>
                                   <th data-column-id="au_amc_area">Area</th>
                                   <th data-column-id="au_amc_city">City</th>
                                   <!-- <th data-column-id="au_amc_subject">Subject</th> -->
                                   <th data-column-id="au_amc_name_of_building">Name of Building</th>
                                   <th data-column-id="au_amc_no_of_units">Number of Units</th>
                                   <th data-column-id="au_amc_travels">Travels</th>
                                   <th data-column-id="au_amc_type_of_lift">Type of Lift</th>
                                   <th data-column-id="au_amc_no_of_floors">Number of Floors</th>
                                   <th data-column-id="au_amc_contract_period_from">Contract Periof From</th>
                                   <th data-column-id="au_amc_contract_period_to">Contract Periof To</th>
                                   <th data-column-id="au_amc_charges">Amc Charges</th>
                                   <th data-column-id="au_amc_total_no_of_lifts">Total No of lifts</th>
                                   <th data-column-id="au_amc_total_year_maintenance">Total years of maintenance</th>
                                   <th data-column-id="au_amc_total_amount">Total Amount</th>
                                   <th data-column-id="au_amc_sgst">SGST</th>
                                   <th data-column-id="au_amc_cgst">CGST</th>
                                   <th data-column-id="au_amc_gross_amount">Gross Amount</th>
                                   <th data-column-id="au_amc_user_name">User Name</th>
                                   <th data-column-id="au_amc_user_email">Email</th>
                                   <th data-column-id="created_at">Created at</th>
                                   <th data-column-id="updated_at">Updated at</th>
                                   <th data-column-id="au_amc_action">Action</th>
                                   
                                   
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->au_amc_id}}</td>
                                   <td>{{$details->au_amc_customer_name}}</td>
                                   <td>{{$details->au_amc_area}}</td>
                                   <td>{{$details->au_amc_city}}</td>
                                   <!-- <td>{{$details->au_amc_subject}}</td> -->
                                   <td>{{$details->au_amc_name_of_building}}</td>
                                   <td>{{$details->au_amc_no_of_units}}</td>
                                   <td>{{$details->au_amc_travels}}</td>
                                   <td>{{$details->au_amc_type_of_lift}}</td>
                                   <td>{{$details->au_amc_no_of_floors}}</td>
                                   <td>{{$details->au_amc_contract_period_from}}</td>
                                   <td>{{$details->au_amc_contract_period_to}}</td>
                                   <td>{{$details->au_amc_charges}}</td>
                                   <td>{{$details->au_amc_total_no_of_lifts}}</td>
                                   <td>{{$details->au_amc_total_year_maintenance}}</td>
                                   <td>{{$details->au_amc_total_amount}}</td>
                                   <td>{{$details->au_amc_sgst}}</td>
                                   <td>{{$details->au_amc_cgst}}</td>
                                   <td>{{$details->au_amc_gross_amount}}</td>
                                   
                                   <td>{{$details->au_amc_user_name}}</td>
                                   <td>{{$details->au_amc_user_email}}</td>
                                   <td>{{$details->created_at}}</td>
                                   <td>{{$details->updated_at}}</td>
                                   <td>{{$details->au_amc_action}}</td>
                                   
                                  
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