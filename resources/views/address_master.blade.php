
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
  <title>REGISTRATION | ADDRESS MASTER</title>
  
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
  

<script type="text/javascript">
     $(document).ready(function() {

          $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
          });


          $("#command-add").click(function() {
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#btn_add").click(function() {

             if( $('#txtCompanyName').val().trim().length <=0 ) {
                  alert("Please Enter Company Name.");
                  $('#txtCompanyName').focus();
                  return false;
              }

              if( $('#txtGSTIN').val().trim().length <=0 ) {
                  alert("Please Enter GST Number.");
                  $('#txtGSTIN').focus();
                  return false;
              }

              if( $('#txtGSTIN').val().trim().length < 15 ) {
                  alert("Please Enter 15 Digits of GST Number.");
                  $('#txtGSTIN').focus();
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

              if( $('#txtContactNo').val() == "" ) {
                  alert("Please Enter Contact No.");
                  $('#txtContactNo').focus();
                  return false;
              }

              if( $('#txtContactNo').val().trim().length < 10 ) {
                  alert("Please Enter Correct Contact No.");
                  $('#txtContactNo').focus();
                  return false;
              }

              if( $('#txtAddress').val().trim().length <=0 ) {
                  alert("Please Enter Address.");
                  $('#txtAddress').focus();
                  return false;
              }

                $("#btn_add").prop("disabled", true);
                ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

              if( $('#txtCompanyName1').val().trim().length <=0 ) {
                  alert("Please Enter Company Name.");
                  $('#txtCompanyName1').focus();
                  return false;
              }

              if( $('#txtGSTIN1').val().trim().length <=0 ) {
                  alert("Please Enter GST Number.");
                  $('#txtGSTIN1').focus();
                  return false;
              }

              if( $('#txtGSTIN1').val().trim().length < 15 ) {
                  alert("Please Enter 15 Digits of GST Number.");
                  $('#txtGSTIN1').focus();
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

              if( $('#txtContactNo1').val() == "" ) {
                  alert("Please Enter Contact No.");
                  $('#txtContactNo1').focus();
                  return false;
              }

              if( $('#txtContactNo1').val().trim().length < 10 ) {
                  alert("Please Enter Correct Contact No.");
                  $('#txtContactNo1').focus();
                  return false;
              }

              if( $('#txtAddress1').val().trim().length <=0 ) {
                  alert("Please Enter Address.");
                  $('#txtAddress1').focus();
                  return false;
              }

              $("#btn_edit").prop("disabled", true);
              ajaxAction('edit');

          });

          $("#command-add").click(function() {
            $("#txtDepartment").val('');
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.adm_id + "\" data-adm_company_name=\"" + row.adm_company_name + "\" data-adm_gstin=\"" + row.adm_gstin + "\" data-adm_email=\"" + row.adm_email + "\" data-adm_contact_no=\"" + row.adm_contact_no + "\" data-adm_address=\"" + row.adm_address + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.adm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtCompanyName1').val($(this).data("adm_company_name"));
                 $('#txtGSTIN1').val($(this).data("adm_gstin"));
                 $('#txtEmailID1').val($(this).data("adm_email"));
                 $('#txtContactNo1').val($(this).data("adm_contact_no"));
                 $('#txtAddress1').val($(this).data("adm_address"));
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

                          $.post('delete/post/address_master', {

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
               formData.append('txtCompanyName', $("#txtCompanyName").val());
               formData.append('txtGSTIN', $("#txtGSTIN").val());
               formData.append('txtEmailID', $("#txtEmailID").val());
               formData.append('txtContactNo', $("#txtContactNo").val());
               formData.append('txtAddress', $("#txtAddress").val());

               $.ajax({
                  url: "{{ url('/insert/post/address_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Company Details saved successfully");
                        location.reload();
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Company Details already Present, Please try different one");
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
              formData.append('txtCompanyName1', $("#txtCompanyName1").val());
              formData.append('txtGSTIN1', $("#txtGSTIN1").val());
              formData.append('txtEmailID1', $("#txtEmailID1").val());
              formData.append('txtContactNo1', $("#txtContactNo1").val());
              formData.append('txtAddress1', $("#txtAddress1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/address_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Company Details Updated successfully");
                      location.reload();
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

     function refreshAdd() {
        $("#txtCompanyName").val('');
        $('#txtGSTIN').val('');
        $('#txtEmailID').val('');
        $('#txtContactNo').val('');
        $('#txtAddress').val('');
        $('#txtCompanyName').focus();
     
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
        Address Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Address Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Address Master</h3>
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
                              <th data-column-id="sl_no">sl no</th>
                              <th data-column-id="adm_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">id</th>
                              <th data-column-id="adm_company_name">Company Name</th>
                              <th data-column-id="adm_gstin">GSTIN</th>
                              <th data-column-id="adm_email">EMAIL</th>
                              <th data-column-id="adm_contact_no">Contact</th>
                              <th data-column-id="adm_address">Address</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->adm_id}}</td>
                                   <td>{{$details->adm_company_name}}</td>
                                   <td>{{$details->adm_gstin}}</td>
                                   <td>{{$details->adm_email}}</td>
                                   <td>{{$details->adm_contact_no}}</td>
                                   <td>{{$details->adm_address}}</td>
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

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Address:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label class="control-label">Company Name: *</label>
                    <input type="text" class="form-control" id="txtCompanyName" name="txtCompanyName" >
                  </div>

                  <div class="form-group">
                    <label class="control-label">GSTIN: *</label>
                    <input type="text" class="form-control" id="txtGSTIN" name="txtGSTIN" onkeyup="toUpperCaseLet();"  maxlength="15">
                  </div>

                  <div class="form-group">
                    <label class="control-label">E-MAIL: *</label>
                    <input type="text" class="form-control" id="txtEmailID" name="txtEmailID">
                  </div>

                  <div class="form-group">
                    <label class="control-label">Contact: *</label>
                    <input type="text" class="form-control" id="txtContactNo" name="txtContactNo" onkeypress="return isNumber(event);" >
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Address: *</label>
                    <textarea class="form-control" id="txtAddress" name="txtAddress"></textarea>
                  </div>

                  <h5 style="color: red;">* is compulsory</h5>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Address:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                  <div class="form-group">
                    <label class="control-label">Company Name: *</label>
                    <input type="text" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                  </div>

                  <div class="form-group">
                    <label class="control-label">GSTIN: *</label>
                    <input type="text" class="form-control" id="txtGSTIN1" name="txtGSTIN1" maxlength="15">
                  </div>

                  <div class="form-group">
                    <label class="control-label">E-MAIL: *</label>
                    <input type="text" class="form-control" id="txtEmailID1" name="txtEmailID1">
                  </div>

                  <div class="form-group">
                    <label class="control-label">Contact: *</label>
                    <input type="text" class="form-control" id="txtContactNo1" name="txtContactNo1" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Address: *</label>
                    <textarea type="text" class="form-control" id="txtAddress1" name="txtAddress1"></textarea>
                  </div>
                  
                  <h5 style="color: red;">* is compulsory</h5>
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
