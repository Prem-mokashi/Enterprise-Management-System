<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title> BILL LARAVEL | VENDOR MASTER</title>
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::asset('css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('css/jquery.bootgrid.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('css/font-awesome.min.css') }}">
    
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('css/ionicons.min.css') }}">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::asset('css/theme.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('css/common.css') }}">

    <!-- jQuery 2.2.0 -->
    <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('js/jquery.bootgrid.min.js') }}"></script>
    <script src="{{ URL::asset('js/app.min.js') }}"></script>
    <script src="{{ URL::asset('js/common.js') }}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>

        <script>
         $( document ).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.vm_id + "\" data-vm_name=\"" + row.vm_name + "\" data-vm_gstin=\"" + row.vm_gstin + "\" data-vm_pan_no=\"" + row.vm_pan_no + "\" data-vm_street_address1=\"" + row.vm_street_address1 + "\" data-vm_street_address2=\"" + row.vm_street_address2 + "\" data-vm_city=\"" + row.vm_city + "\" data-vm_state=\"" + row.vm_state + "\" data-vm_zipcode=\"" + row.vm_zipcode + "\" data-vm_phone=\"" + row.vm_phone + "\" data-vm_mobile_no=\"" + row.vm_mobile_no + "\" data-vm_email_id=\"" + row.vm_email_id + "\" data-vm_web_address=\"" + row.vm_web_address + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.vm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $('#edit_id').val($(this).data("id"));
                 $('#txtName1').val($(this).data("vm_name"));
                 $('#txtGSTIN1').val($(this).data("vm_gstin"));
                 $('#txtPan1').val($(this).data("vm_pan_no"));
                 $('#txtStreetAddress3').val($(this).data("vm_street_address1"));
                 $('#txtStreetAddress4').val($(this).data("vm_street_address2"));
                 $('#txtCity1').val($(this).data("vm_city"));
                 $('#txtState1').val($(this).data("vm_state"));
                 $('#txtZipCode1').val($(this).data("vm_zipcode"));
                 $('#txtPhoneNo1').val($(this).data("vm_phone"));
                 $('#txtMobileNo1').val($(this).data("vm_mobile_no"));
                 $('#email1').val($(this).data("vm_email_id"));
                 $('#txtWebAddress1').val($(this).data("vm_web_address"));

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

                          $.post('delete/post/vendor_master', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback),
                            // $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
                        location.reload();
                    }
                });

             });

            $("#command-add").click(function() {
                // $("#spanCourseName").css("display","none");
                refreshAdd();
                $('#add_model').modal('show');
                $("#txtName").focus();
            });
            
            $("#btn_add").click(function() {

              if( $('#txtName').val().trim().length <=0 ){
                  alert("Please Enter Vendor Name.");
                  $('#txtName').focus();
                  return false;
              }

              if( $('#txtGSTIN').val() == "" || $('#txtGSTIN').val().trim().length < 15 ) {
                 alert("Please Enter GSTIN");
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
                if( $('#txtZipCode').val().trim().length < 6 ) {
                    alert("Please Enter 6 Digits of Pincode.");
                    $('#txtZipCode').focus();          
                    return false;
                }
              }

              if($('#txtPhoneNo').val() != "") {
                if( $('#txtPhoneNo').val().trim().length < 6 ) {
                    alert("Please Enter 10 OR 11 Digits of Phone OR Leave Blank.");
                    $('#txtPhoneNo').focus();          
                    return false;
                }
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
                    alert("Please Enter Valid Email ID.");
                    $('#email').focus();
                    return false;
                }
              }

              if( $('#txtPreviousBalance').val().trim().length <= 0 ){
                  alert("Please Enter Previous Balance or else put 0.");
                  $('#txtPreviousBalance').focus();         
                  return false;
              }
              
              $("#btn_add").prop("disabled", true);
                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

              if( $('#txtName1').val().trim().length <=0 ){
                  alert("Please Enter Vendor Name.");
                  $('#txtName1').focus();
                  return false;
              }

              if( $('#txtGSTIN1').val().trim().length > 0 && $('#txtGSTIN1').val().trim().length <15 ) {
                   alert("Please Enter GSTIN or Leave Blank");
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

              if($('#txtZipCode1').val() != "") {
                if( $('#txtZipCode1').val().trim().length < 6 ) {
                    alert("Please Enter 6 Digits of Pincode.");
                    $('#txtZipCode1').focus();          
                    return false;
                }
              }

              if($('#txtPhoneNo1').val() != "") {
                if( $('#txtPhoneNo1').val().trim().length < 6 ) {
                    alert("Please Enter 10 OR 11 Digits of Phone OR Leave Blank.");
                    $('#txtPhoneNo1').focus();          
                    return false;
                }
              }

              if( $('#txtMobileNo1').val().trim().length <=0 ){
                  alert("Please Enter Mobile No.");
                  $('#txtMobileNo1').focus();         
                  return false;
              } else if( $('#txtMobileNo1').val().length <10 ){
                       alert("Please Enter 10 Digit Mobile No.");
                       $('#txtMobileNo1').focus();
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
               formData.append("txtName", $("#txtName").val());
               formData.append("txtGSTIN", $("#txtGSTIN").val());
               formData.append("txtPan", $("#txtPan").val());
               formData.append("txtStreetAddress1", $("#txtStreetAddress1").val());
               formData.append("txtStreetAddress2", $("#txtStreetAddress2").val());
               formData.append("txtCity", $("#txtCity").val());
               formData.append("txtState", $("#txtState").val());
               formData.append("txtZipCode", $("#txtZipCode").val());
               formData.append("txtPhoneNo", $("#txtPhoneNo").val());
               formData.append("txtMobileNo", $("#txtMobileNo").val());
               formData.append("email", $("#email").val());
               formData.append("txtWebAddress", $("#txtWebAddress").val());
               formData.append("txtPreviousBalance", $("#txtPreviousBalance").val());

               $.ajax({
                  url: "{{ url('/insert/post/vendor_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Vendor Details saved successfully, Thank you!!!");
                        $("#btn_add").prop("disabled", false);
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else {
                        alert("Vendor already Present, Please try Different Vendor");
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
                formData.append("txtName1", $("#txtName1").val());
                formData.append("txtGSTIN1", $("#txtGSTIN1").val());
                formData.append("txtPan1", $("#txtPan1").val());
                formData.append("txtStreetAddress3", $("#txtStreetAddress3").val());
                formData.append("txtStreetAddress4", $("#txtStreetAddress4").val());
                formData.append("txtCity1", $("#txtCity1").val());
                formData.append("txtState1", $("#txtState1").val());
                formData.append("txtZipCode1", $("#txtZipCode1").val());
                formData.append("txtPhoneNo1", $("#txtPhoneNo1").val());
                formData.append("txtMobileNo1", $("#txtMobileNo1").val());
                formData.append("email1", $("#email1").val());
                formData.append("txtWebAddress1", $("#txtWebAddress1").val());
                formData.append("id", $("#edit_id").val());
                
               $.ajax({
                  url: "{{ url('/update/post/vendor_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Vendor Details Updated successfully, Thank You!!!");
                      $("#btn_edit").prop("disabled", false);
                      location.reload();
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

            function refreshAdd(){
                $('#txtName').val('');
                $('#txtStreetAddress1').val('');
                $('#txtStreetAddress2').val('');
                $("#txtGSTIN").val('');
                $("#txtPan").val('');
                $('#txtCity').val('');
                $('#txtState').val('');
                $('#txtZipCode').val('');
                $('#txtPhoneNo').val('');
                $('#txtFaxNo').val('');
                $('#txtMobileNo').val('');
                $('#txtEmailID').val('');
                $('#txtCompanyName').val('');
                $('#txtWebAddress').val('');
                $("#email").val('');
                $("#txtPreviousBalance").val('');
                $('#txtName').focus();
                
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
        <li class="active">Vendor Master</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Vendor Master</h3>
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
                                   <th data-column-id="vm_id" data-type="numeric" data-order="desc" data-visible="false">Id</th>
                                   <th data-column-id="vm_name">Name</th>
                                   <th data-column-id="vm_gstin">GSTIN</th>
                                   <th data-column-id="vm_pan_no">Pan No</th>
                                   <th data-column-id="vm_street_address1">Address1</th>
                                   <th data-column-id="vm_street_address2">Address2</th>
                                   <th data-column-id="vm_city">City</th>
                                   <th data-column-id="vm_state">State</th>
                                   <th data-column-id="vm_zipcode">Pincode</th>
                                   <th data-column-id="vm_phone">Phone No</th>
                                   <th data-column-id="vm_mobile_no">Mobile No</th>
                                   <th data-column-id="vm_email_id">Email ID</th>
                                   <th data-column-id="vm_web_address">Web Address</th>
                                   <th data-column-id="actions" data-formatter="actions" data-sortable="false">Actions</th>
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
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
                                   <td>{{$details->vm_mobile_no}}</td>
                                   <td>{{$details->vm_email_id}}</td>
                                   <td>{{$details->vm_web_address}}</td>
                                  
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                            
                        <!-- </div> -->

                    <!-- </div> -->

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

<div id="add_model" class="modal fade" value="reset" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog modal-lg">
        <div class="modal-content" >
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Vendor Details:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                    <input type="hidden" value="add" name="action" id="action">
                <div class="row">
                  <div class="form-group col-sm-4">
                      <label class="control-label">Vendor Name:*</label>
                      <input type="text" class="form-control" id="txtName" name="txtName" onkeypress="return isAlpha();" autofocus>
                  </div>
                  <div class="form-group col-sm-4">
                      <label class="control-label">GSTIN: *</label>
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
                            <label class="control-label">Pin Code: *</label>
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
                    <!-- <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Company Name:*</label>
                            <input type="text" class="form-control" id="txtCompanyName" name="txtCompanyName">
                        </div>
                    </div> -->
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label class="control-label">Web Address:</label>
                            <input type="text" class="form-control" id="txtWebAddress" name="txtWebAddress">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label">Previous Balance:*</label>
                            <input type="text" class="form-control" id="txtPreviousBalance" name="txtPreviousBalance">
                        </div>
                    </div>
                </div>
                <h5 style="color: red;">*  is compulsory</h5>
                   
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                </div>
              </form>
               
        </div>
    </div>
</div>
</div>


<div id="edit_model" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Vendor Details:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                    <div class="row">
                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Vendor Name:*</label>
                        <input type="text" class="form-control" id="txtName1" name="txtName1" onkeypress="return isAlpha();" autofocus>
                      </div>
                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">GSTIN:*</label>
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
                                <label for="name" class="control-label">Pincode: *</label>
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
                                <input type="text" class="form-control" id="txtFaxNo1" name="txtFaxNo1" maxlength="12">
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
                        <!-- <div class="col-sm-4">
                            <div class="form-group">
                                <label for="name" class="control-label">Company Name:*</label>
                                <input type="text" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                            </div>
                        </div> -->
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