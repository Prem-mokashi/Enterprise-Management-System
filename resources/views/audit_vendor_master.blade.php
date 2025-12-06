
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <!--
    ====================================
      Designed By : Infy SKY Team
      Author      : Santosh Yadav
    ====================================
  -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> BILL-LARAVEL | VENDOR MASTER</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

  <!-- DataTables -->
  <!-- <link rel="stylesheet" href="{{ URL::asset('/plugins/datatables/dataTables.bootstrap.css') }}"> -->
 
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

<script>
     $(document).ready(function() {

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.dp_id + "\" data-dp_department=\"" + row.dp_department + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.dp_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtDepartment1').val($(this).data("dp_department"));
                 $('#edit_model').modal('show');

               });

             });

          });

</script>
</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
    @include('layouts.nav_url')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Vendor Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Vendor Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Vendor Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
               
                    <div class="well clearfix table-responsive">
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="sl_no">sl no</th>
                              <th data-column-id="au_vm_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">id</th>
                              <th data-column-id="au_vm_name">Name</th>
                              <th data-column-id="au_vm_gstin">GSTIN</th>
                              <th data-column-id="au_vm_pan_no">Pan No</th>
                              <th data-column-id="au_vm_street_address1">Address1</th>
                              <th data-column-id="au_vm_street_address2">Address2</th>
                              <th data-column-id="au_vm_city">City</th>
                              <th data-column-id="au_vm_state">State</th>
                              <th data-column-id="au_vm_zipcode">Pincode</th>
                              <th data-column-id="au_vm_phone">Phone No</th>
                              <th data-column-id="au_vm_mobile_no">Mobile No</th>
                              <th data-column-id="au_vm_email_id">Email ID</th>
                              <th data-column-id="au_vm_web_address">Web Address</th>
                              <th data-column-id="au_vm_action">Action</th>
                              <th data-column-id="au_vm_user_name">User Name</th>
                              <th data-column-id="au_vm_user_email">User Email</th>
                              <th data-column-id="created_at">Created Date and Time</th>
                             
                            </tr>

                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->au_vm_id}}</td>
                                   <td>{{$details->au_vm_name}}</td>
                                   <td>{{$details->au_vm_gstin}}</td>
                                   <td>{{$details->au_vm_pan_no}}</td>
                                   <td>{{$details->au_vm_street_address1}}</td>
                                   <td>{{$details->au_vm_street_address2}}</td>
                                   <td>{{$details->au_vm_city}}</td>
                                   <td>{{$details->au_vm_state}}</td>
                                   <td>{{$details->au_vm_zipcode}}</td>
                                   <td>{{$details->au_vm_phone}}</td>
                                   <td>{{$details->au_vm_mobile_no}}</td>
                                   <td>{{$details->au_vm_email_id}}</td>
                                   <td>{{$details->au_vm_web_address}}</td>
                                   <td>{{$details->au_vm_action}}</td>
                                   <td>{{$details->au_vm_user_name}}</td>
                                   <td>{{$details->au_vm_user_email}}</td>
                                   <td>{{$details->created_at}}</td>
                                </tr>
                                @endforeach
                          </tbody>    
                   </table>

                 </div>

               </div>
 
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>


</body>
</html>
