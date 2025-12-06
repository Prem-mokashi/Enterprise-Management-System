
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
  <title>COMPONENTS | VENDOR MASTER </title>
  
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
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script type="text/javascript">

  $( document ).ready(function() {

       $( "#btn_add" ).click(function() {

              if( $('#txtName').val().trim().length <=0 ){
                  alert("Please Enter Client Name.");
                  $('#txtName').focus();
                  return false;
              }

             if( $('#txtGSTIN').val().trim().length > 0 && $('#txtGSTIN').val().trim().length < 15 ) {
                 alert("Please Enter GSTIN or Leave Blank.");
                 $('#txtGSTIN').focus();
                 return false;
              }

              if( $('#txtPan').val().trim().length > 0 && $('#txtPan').val().trim().length < 10 ) {
                  alert("Please Enter 10 Digits of PAN No. or Leave Blank.");
                  $('#txtPan').focus();
                  return false;
              }

              if( $('#txtStreetAddress1').val().trim().length <=0 ){
                  alert("Please Enter Street Address1.");
                  $('#txtStreetAddress1').focus();
                  return false;
              }

              if( $('#txtStreetAddress2').val().trim().length <=0 ){
                  alert("Please Enter Street Address2.");
                  $('#txtStreetAddress2').focus();
                  return false;
              }

              if( $('#txtCity').val().trim().length <=0 ){
                  alert("Please Enter City.");
                  $('#txtCity').focus();
                  return false;
              }

              if( $('#txtState').val().trim().length <=0 ){
                  alert("Please Enter State.");
                  $('#txtState').focus();          
                  return false;
              }

              if($('#txtZipCode').val() != "") {
                if( $('#txtZipCode').val().trim().length < 6 ){
                  alert("Please Enter 6 digits of PinCode.");
                  $('#txtZipCode').focus();          
                  return false;
                }
              }

              

              if( $('#txtPhoneNo').val().trim().length <=0 ){
                  alert("Please Enter Phone No.");
                  $('#txtPhoneNo').focus();          
                  return false;
              }

              if( $('#txtMobileNo').val().trim().length <=0 ){
                  alert("Please Enter Mobile No.");
                  $('#txtMobileNo').focus();         
                  return false;
              } else if($('#txtMobileNo').val().length <10){
                    alert("Please Enter 10 Digits Mobile No.");
                    $('#txtMobileNo').focus();
                    return false;
              }

              if($('#email').val() != "") {
                  if(!validateEmail($('#email').val())) {
                    alert("Please Enter Valid Email ID or Leave Blank.");
                    $('#email').focus();
                    return false;
                  }
              }

              if( $('#txtCompanyName').val().trim().length <=0 ){
                  alert("Please Enter Company Name.");
                  $('#txtCompanyName').focus();         
                  return false;
              }

              // if( $('#txtWebAddress').val().trim().length <=0 ){
              //     alert("Please Enter Web Address.");
              //     $('#txtWebAddress').focus();         
              //     return false;
              // }

                $("#btn_add").prop("disabled", true);
                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#txtName1').val().trim().length <=0 ){
                  alert("Please Enter Client Name.");
                  $('#txtName1').focus();
                  return false;
              }

             if( $('#txtGSTIN1').val().trim().length > 0 && $('#txtGSTIN1').val().trim().length <15 ) {
                 alert("Please Enter GSTIN.");
                 $('#txtGSTIN1').focus();
                 return false;
              }

              if( $('#txtPan1').val().trim().length > 0 && $('#txtPan1').val().trim().length < 10 ) {
                  alert("Please Enter 10 Digits of PAN No. or Leave Blank.");
                  $('#txtPan1').focus();
                  return false;
              }

              if( $('#txtStreetAddress3').val().trim().length <=0 ){
                  alert("Please Enter Street Address1.");
                  $('#txtStreetAddress3').focus();
                  return false;
              }

              if( $('#txtStreetAddress4').val().trim().length <=0 ){
                  alert("Please Enter Street Address2.");
                  $('#txtStreetAddress4').focus();
                  return false;
              }

              if( $('#txtCity1').val().trim().length <=0 ){
                  alert("Please Enter City.");
                  $('#txtCity1').focus();
                  return false;
              }

              if( $('#txtState1').val().trim().length <=0 ){
                  alert("Please Enter State.");
                  $('#txtState1').focus();          
                  return false;
              }

              if( $('#txtZipCode1').val().trim().length <=0 ){
                  alert("Please Enter ZipCode.");
                  $('#txtZipCode1').focus();          
                  return false;
              }

              if( $('#txtPhoneNo1').val().trim().length <=0 ){
                  alert("Please Enter Phone No.");
                  $('#txtPhoneNo1').focus();          
                  return false;
              }

              if( $('#txtMobileNo1').val().trim().length <=0 ){
                  alert("Please Enter Mobile No.");
                  $('#txtMobileNo1').focus();         
                  return false;
              } else if($('#txtMobileNo1').val().length <10){
                  alert("Please Enter 10 Digits Mobile No.");
                  $('#txtMobileNo1').focus();
                  return false;
              }

              if($('#email1').val() != "") {
                  if(!validateEmail($('#email1').val())) {
                    alert("Please Enter Valid Email ID or Leave Blank.");
                    $('#email1').focus();
                    return false;
                  }
              }

              if( $('#txtCompanyName1').val().trim().length <=0 ){
                  alert("Please Enter Company Name.");
                  $('#txtCompanyName1').focus();         
                  return false;
              }

              // if( $('#txtWebAddress1').val().trim().length <=0 ){
              //     alert("Please Enter WebAddress.");
              //     $('#txtWebAddress1').focus();         
              //     return false;
              // }
              $("#btn_edit").prop("disabled", true);
              ajaxAction('edit');

          });

          $("#command-add").click(function() {
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.vm_id + "\" data-name=\"" + row.vm_name + "\" data-gstin=\"" + row.vm_gstin + "\" data-pan=\"" + row.vm_pan_no + "\" data-add1=\"" + row.vm_street_address1 + "\" data-add2=\"" + row.vm_street_address2 + "\" data-city=\"" + row.vm_city + "\" data-state=\"" + row.vm_state + "\" data-zipcode=\"" + row.vm_zipcode + "\"data-phone=\"" + row.vm_phone + "\"data-fax=\"" + row.vm_fax_no + "\" data-mobile=\"" + row.vm_mobile_no + "\" data-email=\"" + row.vm_email_id + "\" data-company=\"" + row.vm_company_name + "\" data-webadd=\"" + row.vm_web_address + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.vm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 $('#txtName1').val($(this).data("name"));
                 $('#txtGSTIN1').val($(this).data("gstin"));
                 $('#txtPan1').val($(this).data("pan"));
                 $('#txtStreetAddress3').val($(this).data("add1"));
                 $('#txtStreetAddress4').val($(this).data("add2"));
                 $('#txtCity1').val($(this).data("city"));
                 $('#txtState1').val($(this).data("state"));
                 $('#txtZipCode1').val($(this).data("zipcode"));
                 $('#txtPhoneNo1').val($(this).data("phone"));
                 $('#txtFaxNo1').val($(this).data("fax"));
                 $('#txtMobileNo1').val($(this).data("mobile"));
                 $('#email1').val($(this).data("email"));
                 $('#txtCompanyName1').val($(this).data("company"));
                 $('#txtWebAddresss1').val($(this).data("webadd"));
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

                          $.post('delete/post/vendor_master_components', {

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
                  url: "{{ url('/insert/post/vendor_master_components') }}",
                  method: 'post',
                  data: {
                     name: $('#txtName').val(),
                     gstin: $('#txtGSTIN').val(),
                     pan: $('#txtPan').val(),
                     add1: $('#txtStreetAddress1').val(),
                     add2: $('#txtStreetAddress2').val(),
                     city: $('#txtCity').val(),
                     state: $('#txtState').val(),
                     zipcode: $('#txtZipCode').val(),
                     phone: $('#txtPhoneNo').val(),
                     fax: $('#txtFaxNo').val(),
                     mobile: $('#txtMobileNo').val(),
                     email: $('#email').val(),
                     company: $('#txtCompanyName').val(),
                     webadd: $('#txtWebAddress').val(),

                 
                  },
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');
                        location.reload();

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
                  url: "{{ url('/update/post/vendor_master_components') }}",
                  method: 'post',
                  data: {
                     txtName1: $('#txtName1').val(),
                     txtGSTIN1: $('#txtGSTIN1').val(),
                     txtPan1: $('#txtPan1').val(),
                     txtStreetAddress3: $('#txtStreetAddress3').val(),
                     txtStreetAddress4: $('#txtStreetAddress4').val(),
                     txtCity1: $('#txtCity1').val(),
                     txtState1: $('#txtState1').val(),
                     txtZipCode1: $('#txtZipCode1').val(),
                     txtPhoneNo1: $('#txtPhoneNo1').val(),
                     txtFaxNo1: $('#txtFaxNo1').val(),
                     txtMobileNo1: $('#txtMobileNo1').val(),
                     email1: $('#email1').val(),
                     txtCompanyName1: $('#txtCompanyName1').val(),
                     txtWebAddress1: $('#txtWebAddress1').val(),
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                      location.reload();
                     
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
        VENDOR
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Vendor</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Vendor Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

                  <div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary"  style=" z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus" ></span> Add</button></div>
                      <div class="well clearfix table-responsive">
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>

                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="vm_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th >
                              <th data-column-id="vm_name">Name</th>
                              <th data-column-id="vm_gstin">GSTIN</th>
                              <th data-column-id="vm_pan_no">PAN No</th>
                              <th data-column-id="vm_street_address1">Street Address1</th>
                              <th data-column-id="vm_street_address2">Street Address2</th>
                              <th data-column-id="vm_city">City</th>
                              <th data-column-id="vm_state">State</th>
                              <th data-column-id="vm_zipcode">Zip Code</th>
                              <th data-column-id="vm_phone">Phone</th>
                              <th data-column-id="vm_fax_no">Fax No</th>
                              <th data-column-id="vm_mobile_no">Mobile No</th>
                              <th data-column-id="vm_email_id">Email ID</th>
                              <th data-column-id="vm_company_name">Company Name</th>
                              <th data-column-id="vm_web_address">Web Address</th>
                              
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                              <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->vm_id}}</td>
                                   <td>{{$details->vm_name}}</td>
                                   <td>{{$details->vm_gstin}}</td>
                                   <td>{{$details->vm_pan_no}}</td>
                                   <td>{{$details->vm_street_address1}}</td>
                                   <td>{{$details->vm_street_address2}}</td>
                                   <td>{{$details->vm_city}}</td>
                                   <td>{{$details->vm_state}}</td>
                                   <td>{{$details->vm_zipcode}}</td>
                                   <td>{{$details->vm_phone}}</td>
                                   <td>{{$details->vm_fax_no}}</td>
                                   <td>{{$details->vm_mobile_no}}</td>
                                   <td>{{$details->vm_email_id}}</td>
                                   <td>{{$details->vm_company_name}}</td>
                                   <td>{{$details->vm_web_address}}</td>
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

<div class="control-sidebar-bg"></div>
            </div>

<div id="add_model" class="modal fade" value="reset" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog modal-lg">
        <div class="modal-content" >
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Vendor Details:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">
                <div class="row">
                  <div class="form-group col-sm-4">
                      <label class="control-label">Client Name:*</label>
                      <input type="text" class="form-control" id="txtName" name="txtName" onkeypress="return isAlpha();">
                  </div>
                  <div class="form-group col-sm-4">
                      <label class="control-label">GSTIN:</label>
                      <input type="text" class="form-control" id="txtGSTIN" name="txtGSTIN" onkeypress="return isAlphaNumeric();" onkeyup="toUpperCaseLet();" maxlength="15">
                  </div>
                  <div class="form-group col-sm-4">
                      <label class="control-label">PAN No:</label>
                      <input type="text" class="form-control" id="txtPan" name="txtPan" onkeypress="return isAlphaNumeric();" onkeyup="toUppCaseLet();" maxlength="10">
                  </div>
                </div>

                <h4><strong>Address:</strong></h4>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">Street Address1:*</label>
                            <input type="text" class="form-control" id="txtStreetAddress1" name="txtStreetAddress1">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">Street Address2:</label>
                            <input type="text" class="form-control" id="txtStreetAddress2" name="txtStreetAddress2">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">City:*</label>
                            <input type="text" class="form-control" id="txtCity" name="txtCity" onkeypress="return isAlpha();">
                        </div>
                    </div>
                    <div class="col-sm-4">

                        <div class="form-group">
                            <label class="control-label">State:*</label>
                            <input type="text" class="form-control" id="txtState" name="txtState" onkeypress="return isAlpha();">
                        </div>
                    </div>
                    <div class="col-sm-4">

                        <div class="form-group">
                            <label class="control-label">Pin Code:</label>
                            <input type="text" class="form-control" id="txtZipCode" name="txtZipCode" onkeypress="return isNumber(event);" maxlength="6">
                        </div>
                    </div>
                </div>

                <h4><strong>Contact Details:</strong></h4>

                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Phone No:</label>
                            <input type="text" class="form-control" onkeypress="return isNumber(event);" maxlength="11" id="txtPhoneNo" name="txtPhoneNo">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Fax No:</label>
                            <input type="text" class="form-control" id="txtFaxNo" name="txtFaxNo" maxlength="12">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Mobile No:*</label>
                            <input type="text" class="form-control" onkeypress="return isNumber(event);" maxlength="10" id="txtMobileNo" name="txtMobileNo">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Email ID:</label>
                            <input type="email" class="form-control" id="email" name="email" maxlength="50">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Company Name:*</label>
                            <input type="text" class="form-control" id="txtCompanyName" name="txtCompanyName">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Web Address:</label>
                            <input type="text" class="form-control" id="txtWebAddress" name="txtWebAddress">
                        </div>
                    </div>
                </div>
                <h5 style="color: red;">*  is compulsory</h5>
                   
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                </div>
              </form>
               
        </div>
    </div>
</div>
</div>


<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Vendor Details:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                    <div class="row">
                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Client Name:*</label>
                        <input type="text" class="form-control" id="txtName1" name="txtName1" onkeypress="return isAlpha();">
                      </div>
                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">GSTIN:</label>
                        <input type="text" class="form-control" id="txtGSTIN1" name="txtGSTIN1" onkeypress="return isAlphaNumeric();" onkeyup="toUpperCaseLet();" maxlength="15">
                      </div>

                      <div class="form-group col-sm-4">
                      <label for="name" class="control-label">PAN No:</label>
                      <input type="text" class="form-control" id="txtPan1" name="txtPan1" onkeypress="return isAlphaNumeric();" onkeyup="toUppCaseLet();" maxlength="10">
                  </div>
                    </div>

                    <h4><strong>Address:</strong></h4>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label for="name" class="control-label">Street Address1:*</label>
                                <input type="text" class="form-control" id="txtStreetAddress3" name="txtStreetAddress3">
                            </div>
                        </div>
                        <div class="col-sm-6">

                            <div class="form-group">
                                <label for="name" class="control-label">Street Address2:</label>
                                <input type="text" class="form-control" id="txtStreetAddress4" name="txtStreetAddress4" />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label for="name" class="control-label">City:*</label>
                                <input type="text" class="form-control" id="txtCity1" name="txtCity1" onkeypress="return isAlpha();">
                            </div>
                        </div>
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label for="name" class="control-label">State:*</label>
                                <input type="text" class="form-control" id="txtState1" name="txtState1" onkeypress="return isAlpha();">
                            </div>
                        </div>
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label for="name" class="control-label">Pin Code:</label>
                                <input type="text" class="form-control" id="txtZipCode1" name="txtZipCode1" onkeypress="return isNumber(event);" maxlength="6">
                            </div>
                        </div>
                    </div>

                    <h4><strong>Contact Details:</strong></h4>

                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="name" class="control-label">Phone No:</label>
                                <input type="text" class="form-control" id="txtPhoneNo1" name="txtPhoneNo1"
                                 onkeypress="return isNumber(event);" maxlength="11">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="name" class="control-label">Fax No:</label>
                                <input type="text" class="form-control" id="txtFaxNo1" name="txtFaxNo1" maxlength="10">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="name" class="control-label">Mobile No:*</label>
                                <input type="text" class="form-control" onkeypress="return isNumber(event);" maxlength="10" id="txtMobileNo1" name="txtMobileNo1">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4">

                            <div class="form-group">
                                <label for="name" class="control-label">Email ID:</label>
                                <input type="email" class="form-control" id="email1" name="email1">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="name" class="control-label">Company Name:*</label>
                                <input type="text" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label for="name" class="control-label">Web Address:</label>
                                <input type="text" class="form-control" id="txtWebAddress1" name="txtWebAddress1">
                            </div>
                        </div>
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