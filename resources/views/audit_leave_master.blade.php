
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
  <title>HRMS | LEAVE MASTER</title>
  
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

  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>

  <script>
     $(document).ready(function() {

      var startDate = new Date(),
        endDate = new Date();

        $('#txtDateFrom').datepicker({
          format: "yyyy-mm-dd",
          startDate : 'today',
          autoclose: true
        });

        $('#txtDateTo').datepicker({
          format: "yyyy-mm-dd",
          startDate : 'today',
          endDate : '+30d',
          autoclose: true
        });

          $("#btn_accept").click(function() {

              ajaxAction('add');

            });

          $("#btn_reject").click(function() {

            ajaxAction('edit');

          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

               },
               "status": function(column, row) {
                  if(row.au_al_status  == "2" ) {
                      return "Pending";
                  } else  if(row.au_al_status == "0" ) {
                      return "Approved";
                  } else  if(row.au_al_status  == "3" ) {
                      return "Rejected";
                  } else  if(row.au_al_status  == "4" ) {
                      return "Cancelled";
                  }      
                }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtName1').val($(this).data("al_name"));
                 $('#txtEmailID1').val($(this).data("al_email"));
                 $('#selDepartment1').val($(this).data("al_department"));
                 $('#selDesignation1').val($(this).data("al_designation"));
                 $('#selLeave1').val($(this).data("al_leave"));
                 $('#selManagers1').val($(this).data("al_manager"));
                 $('#txtDateFrom1').val($(this).data("al_date_from"));
                 $('#txtDateTo1').val($(this).data("al_date_to"));
                 $('#txtDays1').val($(this).data("al_days"));
                 $('#txtReason1').val($(this).data("al_reason"));
                 // alert($(this).data("al_status"));

                 if($(this).data("al_status") == "0") {
                    alert("Leave already Approved");
                 } else if($(this).data("al_status") == "3") {
                    alert("Leave already Rejected");
                 } else if($(this).data("al_status") == "4") {
                    alert("Leave already Cancelled");
                 } else {
                    $('#edit_model').modal('show');
                 }
                 

               });

               $(".command-delete").click(function() {
                  var lclConfirm = confirm('Are you sure, you want to delete?');
    
                    if(lclConfirm) {
                        $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('delete/post/leave_master', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
                        location.reload();
                    }
                });

             });

          });

    function ajaxAction(action) {

              if(action == "add") {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append('txtName1', $("#txtName1").val());
               formData.append('txtEmailID1', $("#txtEmailID1").val());
               formData.append('selDepartment1', $("#selDepartment1").val());
               formData.append('selDesignation1', $("#selDesignation1").val());
               formData.append('selLeave1', $("#selLeave1").val());
               formData.append('selManagers1', $("#selManagers1").val());
               formData.append('txtDateFrom1', $("#txtDateFrom1").val());
               formData.append('txtDateTo1', $("#txtDateTo1").val());
               formData.append('txtDays1', $("#txtDays1").val());
               formData.append('txtReason1', $("#txtReason1").val());
               formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/approve/post/leave_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    alert("Leave Approved successfully");
                    location.reload();

                  }
              });

             } else {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append('txtName1', $("#txtName1").val());
              formData.append('txtEmailID1', $("#txtEmailID1").val());
              formData.append('selDepartment1', $("#selDepartment1").val());
              formData.append('selDesignation1', $("#selDesignation1").val());
              formData.append('selLeave1', $("#selLeave1").val());
              formData.append('selManagers1', $("#selManagers1").val());
              formData.append('txtDateFrom1', $("#txtDateFrom1").val());
              formData.append('txtDateTo1', $("#txtDateTo1").val());
              formData.append('txtDays1', $("#txtDays1").val());
              formData.append('txtReason1', $("#txtReason1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/reject/post/leave_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Leave Rejected successfully");
                      location.reload();
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

          function refreshAdd(){
              $("#selLeave").val('');
              $("#selManagers").val('');
              $("#txtDateFrom").val('');
              $("#txtDateTo").val('');
              $("#txtDays").val('');
              $("#txtReason").val('');
              $("#selLeave").focus();
            }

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
        Leave Approve Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Leave Approve Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Leave Approve Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <!-- <div class="pull-left" style="display: inline-block;">
                 <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div> -->
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="au_al_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="au_al_name">Name</th>
                              <th data-column-id="au_al_email">Email</th>
                              <th data-column-id="au_al_department">Department</th>
                              <th data-column-id="au_al_designation">Designation</th>
                              <th data-column-id="au_al_leave">Leave</th>
                              <th data-column-id="au_al_manager">Manager</th>
                              <th data-column-id="au_al_date_from">Date From</th>
                              <th data-column-id="au_al_date_to">Date To</th>
                              <th data-column-id="au_al_days">No of Days</th>
                              <th data-column-id="au_al_reason">Reason</th>
                              <th data-column-id="au_al_remarks">Remarks</th>
                              <th data-column-id="au_al_status" data-formatter="status">status</th>
                              <th data-column-id="au_al_action">Action</th>
                              <th data-column-id="au_al_user_name">User Name</th>
                              <th data-column-id="au_al_user_email">User Email</th>
                              <th data-column-id="created_at">Created Date and Time</th>

                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->au_al_id}}</td>
                                   <td>{{$details->au_al_name}}</td>
                                   <td>{{$details->au_al_email}}</td>
                                   <td>{{$details->au_al_department}}</td>
                                   <td>{{$details->au_al_designation}}</td>
                                   <td>{{$details->au_al_leave}}</td>
                                   <td>{{$details->au_al_manager}}</td>
                                   <td>{{$details->au_al_date_from}}</td>
                                   <td>{{$details->au_al_date_to}}</td>
                                   <td>{{$details->au_al_days}}</td>
                                   <td>{{$details->au_al_reason}}</td>
                                   <td>{{$details->au_al_remarks}}</td>
                                   <td>{{$details->au_al_status}}</td>
                                   <td>{{$details->au_al_action}}</td>
                                   <td>{{$details->au_al_user_name}}</td>
                                   <td>{{$details->au_al_user_email}}</td>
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
