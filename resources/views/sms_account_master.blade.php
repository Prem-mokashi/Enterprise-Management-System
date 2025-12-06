
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<script type="text/javascript">
</script>

  <!--
    ====================================
      Designed By : Infy SKY Team
      Author      : Santosh Yadav
    ====================================
  -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>REGISTRATION | SMS ACCOUNT MASTER </title>
  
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
  <link rel="stylesheet" href="{{ URL::asset('/plugins/datatables/dataTables.bootstrap.css') }}">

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
       
        #spanCollageName {
          color: red;
          display: none;
        }

        #spanCollageName1 {
          color: red;
          display: none;
        }

        #spanCollageAddress {
          color: red;
          display: none;
        }

        #spanCollageAddress1 {
          color: red;
          display: none;
        }

        #spanEmail {
          color: red;
          display: none;
        }

        #spanEmail1 {
          color: red;
          display: none;
        }

        #spanPhone {
          color: red;
          display: none;
        }

        #spanPhone1 {
          color: red;
          display: none;
        }

    </style>
<script type="text/javascript">


         $( document ).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-ac_id=\"" + row.ac_id + "\" data-ac_msg_provider_name=\"" + row.ac_msg_provider_name + "\" data-ac_name=\"" + row.ac_name + "\" data-ac_mobile_no=\"" + row.ac_mobile_no + "\" data-ac_email_id=\"" + row.ac_email_id + "\"  data-ac_password=\"" + row.ac_password + "\" data-ac_auth_key=\"" + row.ac_auth_key + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-ac_id=\"" + row.ac_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $("#spanCollageName1").css("display","none");
                 $("#spanCollageAddress1").css("display","none");
                 $("#spanEmail1").css("display","none");
                 $("#spanPhone1").css("display","none");
                 $('#edit_id').val($(this).data("ac_id"));
                 $('#txtProviderName1').val($(this).data("ac_msg_provider_name"));
                 $('#txtName1').val($(this).data("ac_name"));
                 $('#txtMobileNo1').val($(this).data("ac_mobile_no"));
                 $('#txtEmail1').val($(this).data("ac_email_id"));
                 $('#txtPassword1').val($(this).data("ac_password"));
                 $('#txtAuthKey1').val($(this).data("ac_auth_key"));
                 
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

                          $.post('delete/post/sms_account_master', {

                            id: $(this).data("row-ac_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful.');
                        location.reload();

                    }
                });

             });

            $("#command-add").click(function() {  
                refreshAdd();
                $('#add_model').modal('show');
            });
            
            $("#btn_add").click(function() {

              if( $('#txtProviderName').val().trim().length <=0 ){
                  alert("Please Select Message Provider Name");
                  $('#txtProviderName').focus();
                  return false;
              }

              if( $('#txtName').val().trim().length <=0 ){
                  alert("Please Enter Name");
                  $('#txtName').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().trim().length <=0 ){
                  alert("Please Enter Mobile Number");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number OR 11 digits of Landline Number");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtEmail').val().trim().length <=0 ){
                  alert("Please Enter Email ID");
                  $('#txtEmail').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmail').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtEmail').focus();
                  return false;
              }

              if( $('#txtPassword').val().trim().length <=0 ){
                  alert("Please Enter Password");
                  $('#txtPassword').focus();
                  return false;
              }

              if( $('#txtAuthKey').val().trim().length <=0 ){
                  alert("Please Enter Key");
                  $('#txtAuthKey').focus();
                  return false;
              }

              

              $("#btn_add").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

              if( $('#txtProviderName1').val().trim().length <=0 ){
                  alert("Please Enter Message Provider Name");
                  $('#txtProviderName1').focus();
                  return false;
              }

              if( $('#txtName1').val().trim().length <=0 ){
                  alert("Please Enter Name");
                  $('#txtName1').focus();
                  return false;
              }

              if( $('#txtMobileNo1').val().trim().length <=0 ){
                  alert("Please Enter Mobile Number");
                  $('#txtMobileNo1').focus();
                  return false;
              }

              if( $('#txtMobileNo1').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number OR 11 digits of Landline Number");
                  $('#txtMobileNo1').focus();
                  return false;
              }

              if( $('#txtEmail1').val().trim().length <=0 ){
                  alert("Please Enter Email ID");
                  $('#txtEmail1').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmail1').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtEmail1').focus();
                  return false;
              }

              if( $('#txtPassword1').val().trim().length <=0 ){
                  alert("Please Enter Password");
                  $('#txtPassword1').focus();
                  return false;
              }

              if( $('#txtAuthKey1').val().trim().length <=0 ){
                  alert("Please Enter Key");
                  $('#txtAuthKey1').focus();
                  return false;
              }

              $("#btn_edit").prop("disabled", true);

                ajaxAction("edit");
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
               formData.append("txtProviderName", $('#txtProviderName').val());
               formData.append("txtName", $('#txtName').val());
               formData.append("txtMobileNo", $('#txtMobileNo').val());
               formData.append("txtEmail", $('#txtEmail').val());
               formData.append("txtPassword", $('#txtPassword').val());
               formData.append("txtAuthKey", $('#txtAuthKey').val());

               $.ajax({
                  url: "{{ url('/insert/post/sms_account_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Account Details saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     }  else{
                        alert("This Account Details is Already Exits.");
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
               formData.append("txtProviderName1", $('#txtProviderName1').val());
               formData.append("txtName1", $('#txtName1').val());
               formData.append("txtMobileNo1", $('#txtMobileNo1').val());
               formData.append("txtEmail1", $('#txtEmail1').val());
               formData.append("txtPassword1", $('#txtPassword1').val());
               formData.append("txtAuthKey1", $('#txtAuthKey1').val());
               formData.append("id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/sms_account_master') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      if(response == 10) {
                      alert("Account Details Updated successfully");
                      $("#btn_edit").prop("disabled", false);

                      location.reload();
                      $('#edit_model').modal('hide');
                    // } else{
                    //     alert("This Collage Details are  Already Exits.");
                    //       location.reload();
                    //     $('#edit_model').modal('hide');
                     }
                     
                  }
              });
             }
            }

        function refreshAdd() {

          $("#txtProviderName").val(""); 
          $("#txtName").val("");     
          $("#txtEmail").val("");     
          $("#txtMobileNo").val("");     
          $("#txtPassword").val("");     
          $("#txtAuthKey").val("");     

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
       SMS Account Master 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">SMS Account Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">SMS Account Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

<div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                  <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="ac_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="ac_msg_provider_name">Message Provider Name</th>
                              <th data-column-id="ac_name">Name</th>
                              <th data-column-id="ac_mobile_no">Mobile No</th>
                              <th data-column-id="ac_email_id">Email</th>
                              <th data-column-id="ac_password">Password</th>
                              <th data-column-id="ac_auth_key">Auth Key</th>

                            <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->ac_id}}</td>
                                   <td>{{$details->ac_msg_provider_name}}</td>
                                   <td>{{$details->ac_name}}</td>
                                   <td>{{$details->ac_mobile_no}}</td>
                                   <td>{{$details->ac_email_id}}</td>
                                   <td>{{$details->ac_password}}</td>
                                   <td>{{$details->ac_auth_key}}</td>

                                </tr>
                                @endforeach
                        </tbody>    
                        </table>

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
 <!--  Add the sidebar's background. This div must be placed
       immediately after the control sidebar
  <div class="control-sidebar-bg"></div>
</div>

<!-- ./wrapper -->

<div class="control-sidebar-bg"></div>
            </div>

<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Account Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                      <label class="control-label">Message Provider Name:*</label>
                      <select class="form-control" id="txtProviderName" name="txtProviderName" autofocus>
                          <option value="">Select Message Provider Name:</option>

                              @foreach($lclMsgProvider as $provider) 
                              <option value="{{ $provider->mp_provider_name}}">{{ $provider->mp_provider_name }}
                                 @endforeach
                              </option>

                      </select>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Name:*</label>
                      <input type="text" class="form-control" id="txtName" name="txtName" autofocus onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group">
                      <label class="control-label">Mobile No:*</label>
                      <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" onkeypress="return isNumber(event);" maxlength="10" autofocus>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Email:*</label>
                      <input type="text" class="form-control" id="txtEmail" name="txtEmail" autofocus>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Password:*</label>
                      <input type="text" class="form-control" id="txtPassword" name="txtPassword" autofocus>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Auth Key:*</label>
                      <input type="text" class="form-control" id="txtAuthKey" name="txtAuthKey" autofocus>
                  </div>
                  
                  

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>


<div id="edit_model" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Account Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                      <label class="control-label">Message Provider Name:*</label>
                      <select class="form-control" id="txtProviderName1" name="txtProviderName1" autofocus>
                          <option value="">Select Message Provider Name:</option>

                              @foreach($lclMsgProvider as $provider) 
                              <option value="{{ $provider->mp_provider_name}}">{{ $provider->mp_provider_name }}
                                 @endforeach
                              </option>

                      </select>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Name:*</label>
                      <input type="text" class="form-control" id="txtName1" name="txtName1" autofocus onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group">
                      <label class="control-label">Mobile No:*</label>
                      <input type="text" class="form-control" id="txtMobileNo1" name="txtMobileNo1" maxlength="10" autofocus>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Email:*</label>
                      <input type="text" class="form-control" id="txtEmail1" name="txtEmail1" autofocus>
                  </div>

                 

                  <div class="form-group">
                      <label class="control-label">Password:*</label>
                      <input type="text" class="form-control" id="txtPassword1" name="txtPassword1" autofocus>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Auth Key:*</label>
                      <input type="text" class="form-control" id="txtAuthKey1" name="txtAuthKey1" autofocus>
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit" class="btn btn-primary" value="clear">Update</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>