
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
  <title>REGISTRATION | COLLEGE MASTER </title>
  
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-clg_id=\"" + row.clg_id + "\" data-clg_name=\"" + row.clg_name + "\" data-clg_address=\"" + row.clg_address + "\" data-clg_email=\"" + row.clg_email + "\" data-clg_phone=\"" + row.clg_phone + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-clg_id=\"" + row.clg_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $("#spanCollageName1").css("display","none");
                 $("#spanCollageAddress1").css("display","none");
                 $("#spanEmail1").css("display","none");
                 $("#spanPhone1").css("display","none");
                 $('#edit_id').val($(this).data("clg_id"));
                 $('#txtCollageName1').val($(this).data("clg_name"));
                 $('#txtCollageAddress1').val($(this).data("clg_address"));
                 $('#txtEmail1').val($(this).data("clg_email"));
                 $('#txtPhoneNo1').val($(this).data("clg_phone"));
                 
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

                          $.post('delete/post/collage_master', {

                            id: $(this).data("row-clg_id"),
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
                $("#spanCollageName").css("display","none");
                $("#spanCollageAddress").css("display","none");
                $("#spanEmail").css("display","none");
                $("#spanPhone").css("display","none");  
                refreshAdd();
                $('#add_model').modal('show');
            });
            
            $("#btn_add").click(function() {

              if( $('#txtCollageName').val().trim().length <=0 ){
                  alert("Please Enter College Name");
                  $('#txtCollageName').focus();
                  return false;
              }

              if( $('#txtCollageAddress').val().trim().length <=0 ){
                  alert("Please Enter College Address");
                  $('#txtCollageAddress').focus();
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

              
              if( $('#txtPhoneNo').val().trim().length < 11 ){
                  alert("Please Enter 10 digits of Mobile Number OR 11 digits of Landline Number");
                  $('#txtPhoneNo').focus();
                  return false;
              }

              $("#btn_add").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

              if( $('#txtCollageName1').val().trim().length <=0 ){
                  alert("Please Enter College Name");
                  $('#txtCollageName1').focus();
                  return false;
              }

              if( $('#txtCollageAddress1').val().trim().length <=0 ){
                  alert("Please Enter College Address");
                  $('#txtCollageAddress1').focus();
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

              if( $('#txtPhoneNo1').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number OR 11 digits of Landline Number");
                  $('#txtPhoneNo1').focus();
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
               formData.append("txtCollageName", $('#txtCollageName').val());
               formData.append("txtCollageAddress", $('#txtCollageAddress').val());
               formData.append("txtEmail", $('#txtEmail').val());
               formData.append("txtPhoneNo", $('#txtPhoneNo').val());

               $.ajax({
                  url: "{{ url('/insert/post/collage_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("College Details saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else{
                        alert("This Collage Details are Already Exits.");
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
               formData.append("txtCollageName1", $('#txtCollageName1').val());
               formData.append("txtCollageAddress1", $('#txtCollageAddress1').val());
               formData.append("txtEmail1", $('#txtEmail1').val());
               formData.append("txtPhoneNo1", $('#txtPhoneNo1').val());
              formData.append("id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/collage_master') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      if(response == 10) {
                      alert("College Details Updated successfully");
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

          $("#txtCollageName").val(""); 
          $("#txtCollageAddress").val("");     
          $("#txtEmail").val("");     
          $("#txtPhoneNo").val("");     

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
        College Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">College Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">College Master</h3>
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
                              <th data-column-id="clg_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="clg_name">College Name</th>
                              <th data-column-id="clg_address">College Address </th>
                              <th data-column-id="clg_email">Email</th>
                              <th data-column-id="clg_phone">Phone</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->clg_id}}</td>
                                   <td>{{$details->clg_name}}</td>
                                   <td>{{$details->clg_address}}</td>
                                   <td>{{$details->clg_email}}</td>
                                   <td>{{$details->clg_phone}}</td>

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


<!-- ./wrapper -->

<div class="control-sidebar-bg"></div>
            </div>

<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add College Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                      <label class="control-label">College Name:*</label>
                      <input type="text" class="form-control" id="txtCollageName" name="txtCollageName" autofocus onkeypress="return isAlpha(event);">
                      <span id="spanCollageName">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group">
                      <label class="control-label">College Address:*</label>
                      <input type="text" class="form-control" id="txtCollageAddress" name="txtCollageAddress" autofocus>
                      <span id="spanCollageAddress">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Email:*</label>
                      <input type="text" class="form-control" id="txtEmail" name="txtEmail" autofocus>
                      <span id="spanEmail" class="input-group-text">Please Fill the Required Field *</span>
                  </div>
                  
                  <div class="form-group">
                      <label class="control-label">Phone No:*</label>
                      <input type="text" class="form-control" id="txtPhoneNo" name="txtPhoneNo" onkeypress="return isNumber(event);" maxlength="11" autofocus>
                      <span id="spanPhone">Please Fill the Required Field *</span>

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
                <h4 class="modal-title">Update College Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                  <input type="hidden" value="edit" name="action" id="action">
                  <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                      <label class="control-label">College Name:*</label>
                      <input type="text" class="form-control" id="txtCollageName1" name="txtCollageName1" autofocus onkeypress="return isAlpha(event);">
                      <span id="spanCollageName1">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group">
                      <label class="control-label">College Address:*</label>
                      <input type="text" class="form-control" id="txtCollageAddress1" name="txtCollageAddress1" autofocus>
                      <span id="spanCollageAddress1">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Email:*</label>
                      <input type="text" class="form-control" id="txtEmail1" name="txtEmail1" autofocus>
                      <span id="spanEmail1">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group">
                      <label class="control-label">Phone No:*</label>
                      <input type="text" class="form-control" id="txtPhoneNo1" name="txtPhoneNo1" maxlength="11" autofocus>
                      <span id="spanPhone1">Please Fill the Required Field *</span>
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