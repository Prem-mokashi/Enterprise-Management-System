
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
  <title> ASSET | ASSET DETAILS</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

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
        ASSET DETAILS
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">ASSET DETAILS</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">ASSET DETAILS</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="as_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="au_as_desc" data-visible="false">Description</th>
                              <th data-column-id="au_as_model">Model</th>
                              <th data-column-id="au_as_manufacture">Manufacturer</th>
                              <th data-column-id="au_as_department">Department</th>
                              <th data-column-id="au_as_employee_name">Employee Name</th>
                              <th data-column-id="au_as_date_of_aquisition">Date of Aquisition</th>
                              <th data-column-id="au_as_original_cost">Cost</th>
                              <th data-column-id="au_as_category">Category</th>
                              <th data-column-id="au_as_commodity">Commodity</th>
                              <th data-column-id="au_as_fund_source">Fund Source</th>
                              <th data-column-id="au_as_asset_tag">Asset Tag</th>
                              <th data-column-id="au_as_action">Action</th>
                              <th data-column-id="au_as_user_name">User Name</th>
                              <th data-column-id="au_as_user_email">User Email</th>
                              <th data-column-id="created_at">Created Date and Time</th>
                             
                            </tr>

                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->au_as_id}}</td>
                                   <td>{{$details->au_as_desc}}</td>
                                   <td>{{$details->au_as_model}}</td>
                                   <td>{{$details->au_as_manufacture}}</td>
                                   <td>{{$details->au_as_department}}</td>
                                   <td>{{$details->au_as_employee_name}}</td>
                                   <td>{{$details->au_as_date_of_aquisition}}</td>
                                   <td>{{$details->au_as_original_cost}}</td>
                                   <td>{{$details->au_as_category}}</td>
                                   <td>{{$details->au_as_commodity}}</td>
                                   <td>{{$details->au_as_fund_source}}</td>
                                   <td>{{$details->au_as_asset_tag}}</td>
                                   <td>{{$details->au_as_action}}</td>
                                   <td>{{$details->au_as_user_name}}</td>
                                   <td>{{$details->au_as_user_email}}</td>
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
