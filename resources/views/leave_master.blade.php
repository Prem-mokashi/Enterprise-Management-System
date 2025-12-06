
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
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

          $("#btn_add").click(function() {

            if( $('#txtName').val().trim().length <=0 ){
                alert("Please Enter Name.");
                $('#txtName').focus();
                return false;
            }

            if( $('#txtEmailID').val().trim().length <=0 ){
                alert("Please Enter Email ID.");
                $('#txtEmailID').focus();
                return false;
            }

            if( $('#selDepartment').val() == "" ){
                alert("Please Enter Department.");
                $('#selDepartment').focus();
                return false;
            }
            if( $('#selDesignation').val().trim().length <=0 ){
                alert("Please Enter Designation.");
                $('#selDesignation').focus();
                return false;
            }

            if( $('#selLeave').val() == ""){
                alert("Please select Leave.");
                $('#selLeave').focus();
                return false;
            }

             if( $('#selManagers').val() == ""){
                alert("Please select corresponding Managers.");
                $('#selManagers').focus();
                return false;
            }

            if( $('#txtDateFrom').val().trim().length <=0 ){
                alert("Please Select Date From.");
                $('#txtDateFrom').focus();
                return false;
            }

            if( $('#txtDateTo').val().trim().length <=0 ){
                alert("Please Select Date To.");
                $('#txtDateTo').focus();
                return false;
            }

            if( $('#txtDateFrom').val() > $('#txtDateTo').val()){
                alert("The To Date should be Greater than the From Date.");
                $("#txtDateTo").focus();
                return false;
            }

            if( $('#txtDays').val() == ""){
              alert("Please Enter No of Days you want to take leave");
              $("#txtDays").focus();
              return false;
            }

            if( $('#txtReason').val().trim().length <= 0 ){
                alert("Please Enter Reason.");
                $('#txtReason').focus();      
                return false;
            }

              $("#btn_add").prop("disabled", true);
              ajaxAction('add');

            });

          $("#btn_edit").click(function() {
            $("#btn_edit").prop("disabled", true);
            ajaxAction('edit');
          });

          $("#command-add").click(function() {
            // $("#txtDepartment").val('');
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                if(row.al_status != 4) {
                  return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.al_id + "\" data-al_name=\"" + row.al_name + "\" data-al_email=\"" + row.al_email + "\" data-al_department=\"" + row.al_department + "\" data-al_designation=\"" + row.al_designation + "\" data-al_leave=\"" + row.al_leave + "\" data-al_manager=\"" + row.al_manager + "\" data-al_date_from=\"" + row.al_date_from + "\" data-al_date_to=\"" + row.al_date_to + "\" data-al_days=\"" + row.al_days + "\" data-al_reason=\"" + row.al_reason + "\" data-al_remarks=\"" + row.al_remarks + "\" data-al_status=\"" + row.al_status + "\"><span class=\"fa fa-remove\"></span></button> ";
                }

               },
               "status": function(column, row) {
                  if(row.al_status  == "2" ) {
                      return "Pending";
                  } else  if(row.al_status == "0" ) {
                      return "Approved";
                  } else  if(row.al_status  == "3" ) {
                      return "Rejected";
                  } else  if(row.al_status  == "4" ) {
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
                $('.spin-on').css('display','inline-block');
                // $('#btn_add').css('')
                $('#btn_add').prop("disabled", true);
               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               // formData.append('id', $("#edit_id").val());
               formData.append('txtName', $("#txtName").val());
               formData.append('txtEmailID', $("#txtEmailID").val());
               formData.append('selDepartment', $("#selDepartment").val());
               formData.append('selDesignation', $("#selDesignation").val());
               formData.append('selLeave', $("#selLeave").val());
               formData.append('selManagers', $("#selManagers").val());
               formData.append('txtDateFrom', $("#txtDateFrom").val());
               formData.append('txtDateTo', $("#txtDateTo").val());
               formData.append('txtDays', $("#txtDays").val());
               formData.append('txtReason', $("#txtReason").val());

               $.ajax({
                  url: "{{ url('/insert/post/leave_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                  $('.spin-on').css('display','none');
                    $('#btn_add').prop("disabled", false);
                    if(response == "5") {
                      alert("Leave Balance for this Leave exceeding");

                    } else if(response == "4"){
                      alert("Leave Cancelled Successfully and Leaves are added to Your Account:");
                      $('#'+action+'_model').modal('hide');
                      $("#dataRecord").bootgrid('reload');

                    } else if(response == "7") {
                      alert("Leave Already Cancelled:");
                    } else if(response == "8") {
                      alert("You cannot Cancel Leave because Leave Rejected:");
                    } else if(response == "9") {

                      alert("Leave Cancelled Successfully:");
                      $('#'+action+'_model').modal('hide');
                      $("#dataRecord").bootgrid('reload');
                    } else if(response == "6") {
                      alert("Your Last Leave Application Already Pending Please check:");

                    } else if(response == "1") {
                                
                      alert("Leave Applied Successfully. Thank You!!!");

                      $("#btn_add").prop("disabled", false);
                      location.reload();
                      $('#'+action+'_model').modal('hide');
                      $("#dataRecord").bootgrid('reload');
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
              formData.append('id', $("#edit_id").val());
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
                  url: "{{ url('/update/post/leave_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Leave Cancelled successfully");
                      $("#btn_edit").prop("disabled", false);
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
        Leave Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Leave Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Leave Master</h3>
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
                              <th data-column-id="al_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="al_name">Name</th>
                              <th data-column-id="al_email">Email</th>
                              <th data-column-id="al_department">Department</th>
                              <th data-column-id="al_designation">Designation</th>
                              <th data-column-id="al_leave">Leave</th>
                              <th data-column-id="al_manager">Manager</th>
                              <th data-column-id="al_date_from">Date From</th>
                              <th data-column-id="al_date_to">Date To</th>
                              <th data-column-id="al_days">No of Days</th>
                              <th data-column-id="al_reason">Reason</th>
                              <th data-column-id="al_remarks">Remarks</th>
                              <th data-column-id="al_status" data-formatter="status">status</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->al_id}}</td>
                                   <td>{{$details->al_name}}</td>
                                   <td>{{$details->al_email}}</td>
                                   <td>{{$details->al_department}}</td>
                                   <td>{{$details->al_designation}}</td>
                                   <td>{{$details->al_leave}}</td>
                                   <td>{{$details->al_manager}}</td>
                                   <td>{{$details->al_date_from}}</td>
                                   <td>{{$details->al_date_to}}</td>
                                   <td>{{$details->al_days}}</td>
                                   <td>{{$details->al_reason}}</td>
                                   <td>{{$details->al_remarks}}</td>
                                   <td>{{$details->al_status}}</td>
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
    <strong>Designed by <a href="#">Employee Management</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Apply For Leave:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                 <div class="row">
                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Name:</label>
                      <input type="text" value="{{ Auth::user()->name }}" class="form-control" id="txtName" name="txtName" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Email:</label>
                      <input type="text" value="{{ Auth::user()->email }}" class="form-control" id="txtEmailID" name="txtEmailID" readonly>
                  </div>
              </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                      <label for="salary" class="control-label">Department:</label>
                      <input type="text" class="form-control" value="{{$lclDepartment}}" name="selDepartment" id="selDepartment" readonly>
                  </div> 
                  <div class="form-group col-sm-6">
                      <label for="salary" class="control-label">Designation:</label>
                      <input type="text" name="selDesignation" class="form-control" value="{{$lclDesignation}}" id="selDesignation" readonly>
                  </div>
              </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Leave Type:*</label>
                      <!-- <input type="text" class="form-control" list="leave" id="selLeave" name="selLeave" autofocus="autofocus"> -->
                    <select class="form-control" id="selLeave" name="selLeave" autofocus>
                      <option value="">Please select Leave Type:</option>
                        @foreach($lclLeaveType as $balanace)
                          <option value="{{ $balanace->lb_leave_type }}">{{ $balanace->lb_leave_type }}</option>
                        @endforeach
                        <option value="Paid Leave">Paid Leave</option>
                  
                    </select>
                  </div>

                  <div class="form-group col-sm-6">
                      <label for="salary" class="control-label">Manager:*</label>
                      <!-- <input type="text" class="form-control" list="managers" id="selManagers" name="selManagers"> -->
                      <select class="form-control" id="selManagers" name="selManagers">
                        <option value="">Please select Manager</option>
                          @foreach($lclManager as $manager)
                            <option value="{{ $manager->mm_email_id }}">{{ $manager->mm_name }}</option>
                          @endforeach
                  
                      </select>
                  </div>
              </div>
                  
              <div class="row">
                  <div class="form-group col-sm-6">  
                      <label for="name" class="control-label">From Date:*</label>
                      <input type="text" class="form-control" id="txtDateFrom" name="txtDateFrom">
                  </div>
                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">To Date:*</label>
                      <input type="text" class="form-control" id="txtDateTo" name="txtDateTo">
                  </div>
              </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                      <label class="control-label">Days:*</label>
                      <input type="text" class="form-control" id="txtDays" name="txtDays" readonly>
                  </div>
                  <div class="form-group col-sm-6">
                      <label for="txtReason" class="control-label">Reason:*</label>
                      <textarea class="form-control" id="txtReason" name="txtReason" maxlength="1000" style="height: 65px;resize: none;"></textarea>
                  </div>
              </div>


                  <h5 style="color: red;">* is compulsory</h5>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <!-- <button type="button" id="btn_add" class="btn btn-primary">Save</button> -->
                      <button type="button" id="btn_add" class="btn btn-primary"><i class="fa fa-spinner fa-spin spin-on" style="font-size: 18px; display: none;"></i>Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Cancel Leave:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
              <div class="row">
                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Name:</label>
                      <input type="text" class="form-control" id="txtName1" name="txtName1" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Email:</label>
                      <input type="text" class="form-control" id="txtEmailID1" name="txtEmailID1" readonly>
                  </div>
              </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                      <label for="salary" class="control-label">Department:</label>
                      <input type="text" class="form-control" name="selDepartment1" id="selDepartment1" readonly>
                  </div> 
                  <div class="form-group col-sm-6">
                      <label for="salary" class="control-label">Designation:</label>
                      <input type="text" class="form-control" name="selDesignation1" id="selDesignation1" readonly>
                  </div>
              </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Leave Type:*</label>
                    <input type="text" class="form-control" id="selLeave1" name="selLeave1" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                      <label for="salary" class="control-label">Manager:*</label>
                      <input type="text" class="form-control" id="selManagers1" name="selManagers1" readonly>
                  </div>
              </div>
                  
              <div class="row">
                  <div class="form-group col-sm-6">  
                      <label for="name" class="control-label">From Date:*</label>
                      <input type="text" class="form-control" id="txtDateFrom1" name="txtDateFrom1" readonly>
                  </div>
                  <div class="form-group col-sm-6">
                      <label for="name" class="control-label">To Date:*</label>
                      <input type="text" class="form-control" id="txtDateTo1" name="txtDateTo1" readonly>
                  </div>
              </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                      <label class="control-label">Days:*</label>
                      <input type="text" class="form-control" id="txtDays1" name="txtDays1" readonly>
                  </div>
                  <div class="form-group col-sm-6">
                      <label for="txtReason" class="control-label">Reason:*</label>
                      <textarea class="form-control" id="txtReason1" name="txtReason1" maxlength="1000" style="height: 65px;resize: none;" readonly></textarea>
                  </div>
              </div>

              <input type="hidden" name="txtStatus1" id="txtStatus1">
                  
                  <h5 style="color: red;">* is compulsory</h5>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit" class="btn btn-primary">Cancel Leave</button>
                  </div>
              </form>
          </div>
      </div>
   </div>
</div>

</body>
</html>
