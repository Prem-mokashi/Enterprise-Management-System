<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>EMPLOYEE MODULES | ADMIN MASTER</title>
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
    <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>

    <script type="text/javascript">

         $(document).ready(function() {

           $( "#btn_add" ).click(function() {
             

              if( $('#txtName').val().trim().length <=0 ) {
                  alert("Please Enter Name.");
                  $('#txtName').focus();
                  return false;
              }

              if( $('#txtEmailID').val().trim().length <=0 ) {
                  alert("Please Enter Email ID.");
                  $('#txtEmailID').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmailID').val())) {
                  alert("Please Enter Valid Email ID.");
                  $('#txtEmailID').focus();
                  return false;
              }

              if( $('#txtPassword').val().trim().length <=0 ) {
                  alert("Please Enter Password.");
                  $('#txtPassword').focus();
                  return false;
              }

              if( $('#selRole').val() == "" ) {
                  alert("Please Select Role.");
                  $('#selRole').focus();
                  return false;
              }

              if( $('#selStatus').val() == "" ) {
                  alert("Please Select Status.");
                  $('#selStatus').focus();
                  return false;
              }

              if( $('#txtMobileNo').val() == "" ) {
                  alert("Please Enter Mobile Number.");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().length < 10) {
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtAddress').val() == "" ) {
                  alert("Please Enter Address.");
                  $('#txtAddress').focus();
                  return false;
              }

              $("#btn_add").prop("disabled", true);

                ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {


            if( $('#txtName1').val().trim().length <=0 ){
                alert("Please Enter Name.");
                $('#txtName1').focus();
                return false;
            }

            if( $('#txtEmailID1').val().trim().length <=0 ) {
                  alert("Please Enter Email ID.");
                  $('#txtEmailID1').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmailID1').val())) {
                  alert("Please Enter Valid Email ID.");
                  $('#txtEmailID1').focus();
                  return false;
              }

            if( $('#selRole1').val() == ""){
                alert("Please Select Role.");
                $('#selRole1').focus();
                return false;
            }

            if( $('#selStatus1').val() == "" ){
                alert("Please Select Status.");
                $('#selStatus1').focus();
                return false;
            }

            if( $('#txtMobileNo1').val() == "" ) {
                alert("Please Enter Mobile Number.");
                $('#txtMobileNo1').focus();
                 return false;
            }

            if( $('#txtMobileNo1').val().length < 10) {
                alert("Please Enter 10 digits of Mobile Number.");
                $('#txtMobileNo1').focus();
                return false;
            }

            if( $('#txtAddress1').val() == "" ) {
                alert("Please Enter Address.");
                $('#txtAddress1').focus();
                 return false;
            }

              $("#btn_edit").prop("disabled", true);

              ajaxAction('edit');

          });

          $("#chkHRMS").click(function() {
            if($(this). prop("checked") == true){
                $("#chkHRMS").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkHRMS").val("0");
              }
          });

          $("#chkRegistration").click(function() {
            if($(this). prop("checked") == true){
                $("#chkRegistration").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkRegistration").val("0");
              }
          });

          $("#chkBilling").click(function() {
            if($(this). prop("checked") == true){
                $("#chkBilling").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkBilling").val("0");
              }
          });

          $("#chkMainBilling").click(function() {
            if($(this). prop("checked") == true){
                $("#chkMainBilling").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkMainBilling").val("0");
              }
          });

          $("#chkHRMS1").click(function() {
            // alert("Hi");
            if($(this). prop("checked") == true){
                $("#chkHRMS1").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkHRMS1").val("0");
              }
          });

          $("#chkRegistration1").click(function() {
            if($(this). prop("checked") == true){
                $("#chkRegistration1").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkRegistration1").val("0");
              }
          });

          $("#chkBilling1").click(function() {
            if($(this). prop("checked") == true){
                $("#chkBilling1").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkBilling1").val("0");
              }
          });

          $("#chkMainBilling1").click(function() {
            if($(this). prop("checked") == true){
                $("#chkMainBilling1").val("1");
              } else if($(this). prop("checked") == false){
                $("#chkMainBilling1").val("0");
              }
          });

          $("#command-add").click(function() {
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.id + "\" data-name=\"" + row.name + "\" data-email=\"" + row.email + "\" data-role=\"" + row.role + "\" data-status=\"" + row.status + "\" data-mobile_no=\"" + row.mobile_no + "\" data-module_hrms=\"" + row.module_hrms + "\" data-module_reg=\"" + row.module_reg + "\" data-module_inventory=\"" + row.module_inventory + "\" data-module_billing=\"" + row.module_billing + "\" data-postal_address=\"" + row.postal_address + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               },
             
               "role":function(column, row) {
                    if(row.role == "2") {
                      return "Main Admin";
                    } else if(row.role == "3") {
                      return "Admin";
                    } else if(row.role == "4") {
                      return "Employee";
                    } else if(row.role == "5") {
                      return "Employee";
                    } else if(row.role == "6") {
                      return "Employee";
                    } else if(row.role == "7") {
                      return "Employee";
                    }
               }
             }
             
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                // var selectedText1 = $(this).data("role");
                //   $('#selRole1 option').map(function () {
                //     if ($(this).text() == selectedText1) return this;
                //   }).attr('selected', 'selected');

                $("#selRole1").val($(this).data("role"));

                var selectedText2 = $(this).data("status");
                  $('#selStatus1 option').map(function () {
                    if ($(this).text() == selectedText2) return this;
                  }).attr('selected', 'selected');

                 $('#edit_id').val($(this).data("id"));
                 $('#txtName1').val($(this).data("name"));
                 $('#txtEmailID1').val($(this).data("email"));
                 $('#txtMobileNo1').val($(this).data("mobile_no"));
                 $('#txtAddress1').val($(this).data("postal_address"));
                 $("input[type=checkbox]").prop('checked',false);
                 
                 $("#chkHRMS1").val("0");
                 $("#chkRegistration1").val("0");
                 $("#chkBilling1").val("0");

                  if($(this).data("module_hrms") == 1) {
                    $("#chkHRMS1").prop('checked', true);
                    $("#chkHRMS1").val("1");
                  }

                  if($(this).data("module_reg") == 1) {
                    $("#chkRegistration1").prop('checked', true);
                    $("#chkRegistration1").val("1");
                  }

                  if($(this).data("module_inventory") == 1) {
                    $("#chkBilling1").prop('checked', true);
                    $("#chkBilling1").val("1");
                  }

                  if($(this).data("module_billing") == 1) {
                    $("#chkMainBilling1").prop('checked', true);
                    $("#chkMainBilling1").val("1");
                  }
                
                 $('#edit_model').modal('show');

               });

              $(".command-delete").click(function() {

                var lclConfirm = confirm('Are you sure, you want to delete?');
    
                    if(lclConfirm) {
                        $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('delete/post/admin_master', {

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
               $.ajax({
                  url: "{{ url('/insert/post/admin_master') }}",
                  method: 'post',
                  data: {
                     name: $('#txtName').val(),
                     password: $('#txtPassword').val(),
                     role: $('#selRole').val(),
                     status: $('#selStatus').val(),
                     mobileNo: $('#txtMobileNo').val(),
                     emailID: $('#txtEmailID').val(),
                     address: $('#txtAddress').val(),
                     hrms: $("#chkHRMS").val(),
                     reg: $("#chkRegistration").val(),
                     inventory: $("#chkBilling").val(),
                     mainBilling: $("#chkMainBilling").val()

                  },
                  success: function(response) {

                     if(response == 1) {
                        alert("Admin/Employee Created successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else {
                        alert("This admin/employee already Exist.");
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
               $.ajax({
                  url: "{{ url('/update/post/admin_master') }}",
                  method: 'post',
                  data: {
                     name: $('#txtName1').val(),
                     email: $('#txtEmailID1').val(),
                     role: $('#selRole1').val(),
                     status: $('#selStatus1').val(),
                     mobileNo: $("#txtMobileNo1").val(),
                     address: $("#txtAddress1").val(),
                     id: $('#edit_id').val(),
                     hrms: $("#chkHRMS1").val(),
                     reg: $("#chkRegistration1").val(),
                     inventory: $("#chkBilling1").val(),
                     mainBilling: $("#chkMainBilling1").val()
                     
                  },
                  success: function(response) {
                      if(response == 10) {
                        alert("Admin/Employee Updated successfully");
                        $("#btn_edit").prop("disabled", false);
                        location.reload();
                        $('#edit_model').modal('hide');
  
                      } else {

                        alert("This admin/employee is already Exist.");
                          location.reload();
                          $("#btn_edit").prop("disabled", false);
                          $('#edit_model').modal('hide');
                     }
                  }
              });
             }
            }

        function refreshAdd() {
          $("#txtName").val('');
          $("#txtEmailID").val('');
          $("#txtPassword").val('');
          $("#selRole").val('');
          $("#selStatus").val('');
          $("#txtMobileNo").val('');
          $("#txtAddress").val('');
          $("input[type=checkbox]").prop('checked',false);
          $("#txtName").focus();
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
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Admin</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Admin Master</h3>
            </div>
              <!-- /.box-header -->
              <div class="box-body">
                       
                      <div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style=" z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                        <!-- <div id="tag_container"> -->
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                   <th data-column-id="sl_no">sl no</th>
                                   <th data-column-id="id" data-order="desc" data-type="numeric" data-visible="false" data-identifier="true">id</th>
                                   <th data-column-id="name">Name</th>
                                   <th data-column-id="email">Email</th>
                                   <th data-column-id="role" data-formatter="role">Role</th>
                                   <th data-column-id="mobile_no">Mobile Number</th>
                                   <th data-column-id="module_hrms" data-visible="false"></th>
                                   <th data-column-id="module_reg" data-visible="false"></th>
                                   <th data-column-id="module_inventory" data-visible="false"></th>
                                   <th data-column-id="module_billing" data-visible="false"></th>
                                   <th data-column-id="postal_address">Address</th>
                                   <th data-column-id="status">Status</th>
                                   
                                   <th data-column-id="actions" data-formatter="actions" data-sortable="false">Actions</th>
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->id}}</td>
                                   <td>{{$details->name}}</td>
                                   <td>{{$details->email}}</td>
                                   <td>{{$details->role}}</td>
                                   <td>{{$details->mobile_no}}</td>
                                   <td>{{$details->module_hrms}}</td>
                                   <td>{{$details->module_reg}}</td>
                                   <td>{{$details->module_inventory}}</td>
                                   <td>{{$details->module_billing}}</td>
                                   <td>{{$details->postal_address}}</td>
                                   <td>{{($details->status) == "0" ? "Inactive" : "Active"}}</td>
                                   
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                            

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

<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add User</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">
                    <h3>Personal Information</h3>
                    <div class="row">
                      <div class="form-group col-sm-6">
                        <label for="name" class="control-label">Name: *</label>
                        <input type="text" class="form-control" id="txtName" name="txtName" onkeypress="return isAlpha(event);" autofocus>
                      </div>

                      <div class="form-group col-sm-6">
                        <label>Email ID: *</label>
                        <input type="text" name="txtEmailID" id="txtEmailID" class="form-control">
                      </div>
                    </div>

                      <div class="form-group">
                        <label for="name" class="control-label">Password: *</label>
                        <input type="text" class="form-control" id="txtPassword" name="txtPassword">
                      </div>

                      <div class="row">
                        <div class="form-group col-sm-6">
                          <label for="name" class="control-label">Role: *</label>
                          <select class="form-control" id="selRole" name="selRole">
                            <option value="">Select Role</option>
                              <option value="5">Hrms Employee</option>
                          </select>
                        </div>


                        <div class="form-group col-sm-6">
                          <label for="name" class="control-label">Status: *</label>
                          <select class="form-control" id="selStatus" name="selStatus">
                            <option value="">Select Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                          </select>
                        </div>

                        @if(Auth::user()->role === 2)
                          <div class="form-group col-sm-12">
                            <label>Assign Modules</label><br>
                            <table class="table" id="tableModule">
                              <tr>
                                <th width="200">HRMS</th>
                                <th><input type="checkbox" id="chkHRMS" value="0"></th>
                              </tr>

                              <tr>
                                <th>Registration</th>
                                <th><input type="checkbox" id="chkRegistration" value="0"></th>
                              </tr>

                              <tr>
                                <th>Inventory</th>
                                <th><input type="checkbox" id="chkBilling" value="0"></th>
                              </tr>

                              <tr>
                                <th>Billing</th>
                                <th><input type="checkbox" id="chkMainBilling" value="0"></th>
                              </tr>
                            </table>
                          </div>
                        @endif
                        <input type="hidden" id="checkedModule">

                        <div class="form-group col-sm-12">
                          <label>Mobile Number: *</label>
                          <input type="text" name="txtMobileNo" id="txtMobileNo" class="form-control" maxlength="10" onkeypress="return isNumber(event);">
                        </div>

                    </div>

                    <div class="row">
                      <div class="form-group col-sm-12">
                        <label>Address : *</label>
                        <textarea name="txtAddress" id="txtAddress" class="form-control"></textarea>
                      </div>
                    </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                </div>
               
        </div>
    </div>
  </div>
</div>

<div id="edit_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update User</h4>
            </div>
            <div class="modal-body">
                 <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="row">
                      <div class="form-group col-sm-6">
                        <label for="name" class="control-label">Name: *</label>
                        <input type="text" class="form-control" id="txtName1" name="txtName1" onkeypress="return isAlpha(event);" autofocus>
                      </div>

                      <div class="form-group col-sm-6">
                        <label>Email ID: *</label>
                        <input type="text" name="txtEmailID1" id="txtEmailID1" class="form-control">
                      </div>
                    </div>

                   <div class="row">
                    <div class="form-group col-sm-6">
                        <label for="name" class="control-label">Role: *</label>
                          <select class="form-control" id="selRole1" name="selRole1">
                            <option value="">Select Role</option>
                            
                                <option value="4">HRMS Employee</option>
                              
                          </select>
                        </div>


                    <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Status: *</label>
                      <select class="form-control" id="selStatus1" name="selStatus1">
                        <option value="">Select Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                        
                      </select>
                    </div>

                        @if(Auth::user()->role === 2)
                          <div class="form-group col-sm-12">
                            <label>Assign Modules</label><br>
                            <table class="table" id="tableModule">
                              <tr>
                                <th width="200">HRMS</th>
                                <th><input type="checkbox" id="chkHRMS1" value="0"></th>
                              </tr>

                              <tr>
                                <th>Registration</th>
                                <th><input type="checkbox" id="chkRegistration1" value="0"></th>
                              </tr>

                              <tr>
                                <th>Inventory</th>
                                <th><input type="checkbox" id="chkBilling1" value="0"></th>
                              </tr>

                              <tr>
                                <th>Billing</th>
                                <th><input type="checkbox" id="chkMainBilling1" value="0"></th>
                              </tr>
                            </table>
                          </div>
                        @endif
                        <input type="hidden" id="checkedModule1">

                    <div class="form-group col-sm-12">
                      <label>Mobile Number: *</label>
                      <input type="text" name="txtMobileNo1" id="txtMobileNo1" class="form-control" maxlength="10" onkeypress="return isNumber(event);">
                    </div>

                    <div class="form-group col-sm-12">
                      <label>Address : *</label>
                      <textarea name="txtAddress1" id="txtAddress1" class="form-control"></textarea>
                    </div>
                </div>
                   
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit" class="btn btn-primary">Update</button>
                  </div>
            </form>
          </div>
        </div>
      </div>
    </div>

</body>

</html>