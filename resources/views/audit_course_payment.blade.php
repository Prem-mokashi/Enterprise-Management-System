<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>REGISTRATION | COURSE REGISTRATION</title>
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::asset('/utility/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('utility/css/jquery.bootgrid.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('utility/css/font-awesome.min.css') }}">
      
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('utility/css/ionicons.min.css') }}">

    <!-- DataTables -->
    <!-- <link rel="stylesheet" href="utility/plugins/datatables/dataTables.bootstrap.css"> -->

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::asset('utility/css/theme.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('utility/css/common.css') }}">

    <!-- jQuery 2.2.0 -->
    <script src="{{ URL::asset('utility/plugins/jQuery/jQuery-2.2.0.min.js') }}"></script>

    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::asset('utility/js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('utility/js/jquery.bootgrid.min.js') }}"></script>
    <script src="{{ URL::asset('utility/js/app.min.js') }}"></script>
    <script src="{{ URL::asset('utility/js/common.js') }}"></script>

    <script type="text/javascript">
         $(document).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               
               "image1": function(column, row) {
                    if (row.au_cpay_pay_image != "") {
                        return '<img height="60" width="60" src="' + row.au_cpay_pay_image + '"';
                        } else{
                          return '<img height="60" width="60" src="utility/img/no_image.png"';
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
        <li class="active">COURSE PAYMENT</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>COURSE PAYMENT</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
               
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="au_cpay_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="au_cpay_cg_id">Registration Id</th>
                              <th data-column-id="au_cpay_payment_mode">Payment Mode</th>
                              <th data-column-id="au_cpay_transaction_id">Transaction Id</th>  
                              <th data-column-id="au_cpay_pay_date">Payment Date</th>
                              <th data-column-id="au_cpay_amount">Paid Amount</th>
                              <th data-column-id="au_cpay_pay_image" data-formatter="image1">Photo</th>
                              <th data-column-id="created_at">Created Date</th>
                              <th data-column-id="updated_at">Updated Date</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->au_cpay_id}}</td>
                                   <td>{{$details->au_cpay_cg_id}}</td>
                                   <td>{{$details->au_cpay_payment_mode}}</td>
                                   <td>{{$details->au_cpay_transaction_id}}</td>
                                   <td>{{$details->au_cpay_pay_date}}</td>
                                   <td>{{$details->au_cpay_amount}}</td>
                                   <td>{{$details->au_cpay_pay_image}}</td>
                                   <td>{{$details->created_at}}</td>
                                   <td>{{$details->updated_at}}</td>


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