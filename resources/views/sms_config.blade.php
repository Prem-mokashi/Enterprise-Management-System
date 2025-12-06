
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
  <title>REGISTRATION |SMS CONFIGURATION </title>
  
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
<script src="{{ URL::asset('/js/common.js') }}"></script>
<script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
<script src="{{ URL::asset('/js/appKey.js') }}"></script>
<script src="{{ URL::asset('/js/app.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/js-base64@2.5.1/base64.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.2/rollups/aes.js"></script>
<style type="text/css">
       
        #spanCourseName {
          color: red;
          display: none;
        }

        #spanCourseName1 {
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-msg_id=\"" + row.msg_id + "\" data-msg_provider_name=\"" + row.msg_provider_name + "\" data-msg_account_name=\"" + row.msg_account_name + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-msg_id=\"" + row.msg_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               },
                "status": function(column, row) {
                 
                 if(row.msg_status == 2 ) {
                      return "Inactive";
                  }
                  else if(row.msg_status == 0) {
                      return "Active";
                  }
             }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $("#spanCourseName1").css("display","none");
                 $('#edit_id').val($(this).data("msg_id"));
                 $('#txtProviderName1').val($(this).data("msg_provider_name"));
                 $('#txtAccount1').val($(this).data("msg_account_name"));
                  $('#txtAccount1').append($('<option />').val($(this).data("msg_account_name")).html($(this).data("msg_account_name")));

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

                          $.post('delete/post/sms_config', {

                            id: $(this).data("row-msg_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful.');
                        location.reload();

                    }
                });

               $("#txtProviderName").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                // alert("Hi");

               var formData = new FormData();
               formData.append('txtProviderName', $("#txtProviderName").val());

               $.ajax({
                  url: "{{ url('/select/post/sms_config') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    var key = lclAppKey;
                    var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                    var encrypted_json = JSON.parse(Base64.decode(response));

                    var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                 iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                          });
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    var pos = lclDecryptedStr.indexOf("[");
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    var lclJSON = JSON.parse(strImgSrc);
                    $("#txtAccount").empty();
                    $("#txtAccount").empty();
                    $('#txtAccount').append($('<option />').val("").html("Select Account"));
                      for(var i = 0; i < lclJSON.length; i++) {
                        // alert(lclJSON[i].msg_account_name);

                        $('#txtAccount').append($('<option />').val(lclJSON[i].ac_email_id).html(lclJSON[i].ac_email_id));
                       

                      }

                  }
                });
               });

              $("#txtProviderName1").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                // alert("Hi");

               var formData = new FormData();
               formData.append('txtProviderName', $("#txtProviderName1").val());

               $.ajax({
                  url: "{{ url('/select/post/sms_config') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    var key = lclAppKey;
                    var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                    var encrypted_json = JSON.parse(Base64.decode(response));

                    var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                 iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                          });
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    var pos = lclDecryptedStr.indexOf("[");
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    var lclJSON = JSON.parse(strImgSrc);
                    $("#txtAccount1").empty();
                    $("#txtAccount1").empty();
                    $('#txtAccount1').append($('<option />').val("").html("Select Account"));
                      for(var i = 0; i < lclJSON.length; i++) {
                        // alert(lclJSON[i].msg_account_name);

                        $('#txtAccount1').append($('<option />').val(lclJSON[i].ac_email_id).html(lclJSON[i].ac_email_id));
                       

                      }

                  }
                });
               });

             });

            $("#command-add").click(function() {

                refreshAdd();
                $('#add_model').modal('show');
            });
            
            $("#btn_add").click(function() {

              if( $('#txtProviderName').val().trim().length <=0 ){
                  alert("Please Select Message Provider");
                  $('#txtProviderName').focus();
                  return false;
              } 

              if( $('#txtAccount').val().trim().length <=0 ){
                  alert("Please Select Account");
                  $('#txtAccount').focus();
                  return false;
              } 
              $("#btn_add").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

              if( $('#txtProviderName1').val().trim().length <=0 ) {
                  alert("Please Enter Message Provider");
                  $('#txtProviderName1').focus();
                  return false;
              } 

              if( $('#txtAccount1').val().trim().length <=0 ){
                  alert("Please Select Account");
                  $('#txtAccount1').focus();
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
               formData.append("txtAccount", $('#txtAccount').val());

               $.ajax({
                  url: "{{ url('/insert/post/sms_config') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Sms Configuration Details saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } 
                     else{
                        alert("This Sms Configuration Details are already Exist.");
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');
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
              formData.append("txtAccount1", $('#txtAccount1').val());
              formData.append("id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/sms_config') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      if(response == 10) {
                      alert(" Sms Configuration Details Updated successfully");
                      $("#btn_edit").prop("disabled", false);

                      location.reload();
                      $('#edit_model').modal('hide');
                     
                      } 
                    
                   }
              });
             }
            }

        function refreshAdd() {

          $("#txtProviderName").val("");     
          $("#txtAccount").val("");     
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
        Sms Config 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sms Config</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Sms Config</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

<div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                  <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="msg_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="msg_provider_name">Sms Provider</th>
                              <th data-column-id="msg_account_name">Account</th>
                              <th data-column-id="msg_status" data-formatter="status">Status</th>


                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                               @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->msg_id}}</td>
                                   <td>{{$details->msg_provider_name}}</td>
                                   <td>{{$details->msg_account_name}}</td>
                                   <td>{{$details->msg_status}}</td>
                                   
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
                <h4 class="modal-title">Add Sms Config Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                  <label class="control-label">Select Message Provider:*</label>
                   <select class="form-control" id="txtProviderName" name="txtProviderName" autofocus>
                      <option value="">Select Message Provider:</option>

                          @foreach($lclMsgProvider as $provider) 
                          <option value="{{ $provider->ac_msg_provider_name}}">{{ $provider->ac_msg_provider_name }}
                             @endforeach
                          </option>

                  </select>
                  </div>

                   <div class="form-group">
                  <label class="control-label">Select Account:*</label>
                   <select class="form-control" id="txtAccount" name="txtAccount" autofocus>
                      <option value="">Select Account:</option>
 
                  </select>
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
                <h4 class="modal-title">Update Sms Config Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                   <div class="form-group">
                  <label class="control-label">Select Message Provider:*</label>
                   <select class="form-control" id="txtProviderName1" name="txtProviderName1" autofocus>
                      <option value="">Select Message Provider:</option>

                          @foreach($lclMsgProvider as $provider) 
                          <option value="{{ $provider->ac_msg_provider_name}}">{{ $provider->ac_msg_provider_name }}
                             @endforeach
                          </option>

                  </select>
                  </div>

                   <div class="form-group">
                  <label class="control-label">Select Account:*</label>
                   <select class="form-control" id="txtAccount1" name="txtAccount1" autofocus>
                      <!-- <option value="">Select Account:</option> -->

                  </select>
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