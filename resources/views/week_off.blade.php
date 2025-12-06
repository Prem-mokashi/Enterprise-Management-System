
<?php
       session_start();

    if (!isset($_SESSION['username'])) {
      
        header('location:index.php');
    }

?>
<!DOCTYPE html>
<html>
<head>
<script type="text/javascript">
</script>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>HRMS | WEEK OFF SELECTION MASTER</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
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
  <script src="{{ URL::asset('/js/appKey.js')}}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script>
     $(document).ready(function() {

          $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
          });

          $( "#btn_edit" ).click(function() {

            // if( $('#txtDepartment1').val().trim().length <=0 ){
            //   alert("Please Enter Department.");
            //   $('#txtDepartment1').focus();
            //   return false;
            // }
              $("#btn_edit").prop("disabled", true);
              ajaxAction('edit');

          });

          $("#command-add").click(function() {
            $("#txtDepartment").val('');
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.hs_id + "\" data-hs_holiday=\"" + row.hs_holiday + "\" data-hs_status=\"" + row.hs_status + "\" data-hs_day=\"" + row.hs_day + "\"><span class=\"fa fa-pencil\"></span></button> ";

               },
              
             "status": function(column, row) {
                  if(row.hs_status  == 0 ){
                      return "Not Selected";
                  }
                  else  if(row.hs_status  == 1 ){
                      return "Selected";
                  }
             },
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtHoliday1').val($(this).data("hs_day"));
                 $('#selStatus1').val($(this).data("hs_status"));
                 $('#edit_model').modal('show');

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
               formData.append('txtDepartment', $("#txtDepartment").val());

               $.ajax({
                  url: "{{ url('/insert/post/department_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Department saved successfully");
                        location.reload();
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Department already Present, Please try different one");
                        $("#btn_add").prop("disabled", false);
                     }

                  }
              });

             } else {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append('selStatus1', $("#selStatus1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/week_off') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Week Days Updated successfully");
                      location.reload();
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }


</script>

</head>
<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
 
    @include('layouts.nav_url')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        WEEK OFF SELECTION
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">WEEK OFF SELECTION</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">WEEK OFF SELECTION</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

                  <p style="color: red;">Note : If you select holiday then leave on which holiday comes that leave will not be counted:</p>
                 

<!-- <div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary"  style=" z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div> -->
                  <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              <!-- <th data-column-id="sl_no" data-visible="false">Sl No</th> -->
                              <th data-column-id="hs_id" data-order="asc" data-type="numeric" data-identifier="true">Sl No</th >
                              <th data-column-id="hs_day">Week off</th>
                              <th data-column-id="hs_status" data-formatter="status">Status</th>
                              
                              
                            <th data-column-id="commands" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>

                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->hs_id}}</td>
                                   <td>{{$details->hs_day}}</td>
                                   <td>{{$details->hs_status}}</td>
                                   
                                </tr>
                                @endforeach
                        </tbody>
                        </table>

                 </div>
               </div>
  
            </div>
            <!-- /.box-body 
          </div>
           /.box -->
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
    <strong>Designed by <a href="#">Employee Management.</a></strong>
  </footer>


<div id="edit_model" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Holiday:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                    <label class="control-label">Holiday:*</label>
                    <input type="text" class="form-control" id="txtHoliday1" name="txtHoliday1" readonly>
                  </div>

                  <div class="form-group">
                    <label class="control-label">Holiday:*</label>
                    <!-- <input type="text" class="form-control" id="txtHoliday1" name="txtHoliday1"> -->
                    <select class="form-control" id="selStatus1" name="selStatus1">
                      <option value="0">Don`t Apply</option>
                      <option value="1">Apply</option>
                    </select>
                  </div>
                 
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_edit" class="btn btn-primary">Update</button>
                 </div>
                  
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>