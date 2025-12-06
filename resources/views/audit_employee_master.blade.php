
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
  <title>HRMS | EMPLOYEE MASTER</title>
  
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
  <link rel="stylesheet"  href="{{ URL::asset('/css/bootstrap-datetimepicker.css') }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>

  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>

  <script>
     $(document).ready(function() {

            

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.em_id + "\" data-em_department=\"" + row.em_department + "\" data-em_designation=\"" + row.em_designation + "\" data-em_first_name=\"" + row.em_first_name + "\" data-em_middle_name=\"" + row.em_middle_name + "\" data-em_last_name=\"" + row.em_last_name + "\" data-em_gender=\"" + row.em_gender + "\" data-em_education=\"" + row.em_education + "\" data-em_DOB=\"" + row.em_DOB + "\" data-em_DOJ=\"" + row.em_DOJ + "\" data-em_mobile_no=\"" + row.em_mobile_no + "\" data-em_alternate_mobile_no=\"" + row.em_alternate_mobile_no + "\" data-em_landline_no=\"" + row.em_landline_no + "\" data-em_permanent_address=\"" + row.em_permanent_address + "\" data-em_corresponding_address=\"" + row.em_corresponding_address + "\" data-em_email_id=\"" + row.em_email_id + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.em_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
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
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Employee
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Employee</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Employee</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <div class="pull-left" style="display: inline-block;">
                 <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <!-- <th>Sl No</th> -->
                              <th data-column-id="au_em_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="au_em_code">Employee ID</th>
                              <th data-column-id="au_em_department">Department</th>
                              <th data-column-id="au_em_designation">Designation</th>
                              <th data-column-id="au_em_first_name">First Name</th>
                              <th data-column-id="au_em_middle_name">Middle Name</th>
                              <th data-column-id="au_em_last_name">Last Name</th>
                              <th data-column-id="au_em_gender">Gender</th>
                              <th data-column-id="au_em_education">Education</th>
                              <th data-column-id="au_em_DOB">DOB</th>
                              <th data-column-id="au_em_DOJ">DOJ</th>
                              <th data-column-id="au_em_mobile_no">Mobile No</th>
                              <th data-column-id="au_em_alternate_mobile_no">Alternate Mobile No</th>
                              <th data-column-id="au_em_landline_no">Landline No</th>
                              <th data-column-id="au_em_permanent_address">Permanent Address</th>
                              <th data-column-id="au_em_corresponding_address">Corresponding Address</th>
                              <th data-column-id="au_em_email_id">Email ID</th>
                              <th data-column-id="au_em_action">Action</th>
                              <th data-column-id="au_em_user_name">User Name</th>
                              <th data-column-id="au_em_user_email">User Email</th>
                              <th data-column-id="created_at">Created and Time</th>
                             
                            </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->au_em_id}}</td>
                                   <td>{{$details->au_em_code}}</td>
                                   <td>{{$details->au_em_department}}</td>
                                   <td>{{$details->au_em_designation}}</td>
                                   <td>{{$details->au_em_first_name}}</td>
                                   <td>{{$details->au_em_middle_name}}</td>
                                   <td>{{$details->au_em_last_name}}</td>
                                   <td>{{$details->au_em_gender}}</td>
                                   <td>{{$details->au_em_education}}</td>
                                   <td>{{$details->au_em_DOB}}</td>
                                   <td>{{$details->au_em_DOJ}}</td>
                                   <td>{{$details->au_em_mobile_no}}</td>
                                   <td>{{$details->au_em_alternate_mobile_no}}</td>
                                   <td>{{$details->au_em_landline_no}}</td>
                                   <td>{{$details->au_em_permanent_address}}</td>
                                   <td>{{$details->au_em_corresponding_address}}</td>
                                   <td>{{$details->au_em_email_id}}</td>
                                   <td>{{$details->au_em_action}}</td>
                                   <td>{{$details->au_em_user_name}}</td>
                                   <td>{{$details->au_em_user_email}}</td>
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
