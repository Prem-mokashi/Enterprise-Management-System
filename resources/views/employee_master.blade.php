
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | EMPLOYEE MASTER</title>
  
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

            var startDate = new Date('1955-01-01'),
                endDate = new Date('1998-12-31');
              
                $('#txtDOB').datepicker({
                    format: "yyyy-mm-dd",
                    autoclose : true,
                    startDate: startDate, 
                    endDate: '-6205d',
                    setDate: startDate
                });  
                
                $('#txtDOJ').datepicker({
                    format: "yyyy-mm-dd",
                    startDate : '-1000d',
                    endDate: '+0d',
                    autoclose : true
                });

                var startDate = new Date('1955-01-01'),
                    endDate = new Date('2010-12-31');
                
                $('#txtDOB1').datepicker({
                    format: "yyyy-mm-dd",
                    autoclose : true,
                    startDate: startDate, 
                    endDate: endDate,
                    setDate: startDate
                });  

                $('#txtDOJ1').datepicker({
                    format: "yyyy-mm-dd",
                    endDate:'today',
                    autoclose : true
                });

                $(".form-control").keydown(function () {

                  // alert("ENTER");
                  if (this.value.length == this.maxLength) {
                    $(this).next('.form-control').focus();
                  }
                });

          $("#btn_add").click(function() {

              if( $('#selDepartment').val() == "" ){
                alert("Please Select Department.");
                $('#selDepartment').focus();
                return false;
              }

                if( $('#selDesignation').val() == "" ){
                    alert("Please Select Designation.");
                    $('#selDesignation').focus();
                    return false;
                }
               
                if( $('#txtFirstName').val().trim().length <=0 ){
                    alert("Please Enter First Name.");
                    $('#txtFirstName').focus();
                    return false;
                }
                
                if( $('#txtLastName').val().trim().length <=0 ){
                    alert("Please Enter Last Name.");
                    $('#txtLastName').focus();
                    return false;
                }
                if($('#selGender').val() =="" ){
                    alert("Please select Gender.");
                    $('#selGender').focus();
                    return false;
                  }

                if( $('#txtEducation').val().trim().length <=0 ){
                    alert("Please Enter Education Details.");
                    $('#txtEducation').focus();
                    return false;
                  }

                if( $('#txtDOB').val().trim().length <=0 ){
                    alert("Please Select Date of Birth.");
                    $('#txtDOB').focus();
                    return false;
                }
                if( $('#txtDOJ').val().trim().length <=0 ){
                    alert("Please Select Date of Join.");
                    $('#txtDOJ').focus();
                    return false;
                }

                var lclDOB = $('#txtDOB').val().substr(0,4);
                var lclDOJ = $('#txtDOJ').val().substr(0,4);
                
                var lclDiff = lclDOJ - lclDOB;

                if(lclDiff < 17) {
                  alert("Please check the difference between Date of Joining and Date of Birth:");
                  $('#txtDOJ').focus();
                  return false;
                }


                if( $('#txtMobileNo').val().trim().length <=0 ){
                      alert("Please Enter Mobile NO.");
                      $('#txtMobileNo').focus();
                      return false;
                      } else if($('#txtMobileNo').val().trim().length < 10){
                        alert("Please Enter 10 Digits of Mobile NO.");
                        $('#txtMobileNo').focus();
                        return false;
                      }

              if( $('#txtAlternateMobileNo').val() != ""){
                    if($('#txtAlternateMobileNo').val().trim().length < 10){
                      alert("Please Enter 10 Digits of Alternative Mobile Number OR Leave it blank.");
                      $('#txtAlternateMobileNo').focus();
                      return false;
                    }
                  }

              if( $('#txtLandlineNo').val() != ""){
                    if($('#txtLandlineNo').val().trim().length < 10){
                      alert("Please Enter 10 or 11 Digits of Landline Number OR Leave it blank.");
                      $('#txtLandlineNo').focus();
                      return false;
                    }
                  }

              if( $('#txtEmailID').val().trim().length <=0 ){
                 alert("Please Enter Email ID.");
                $('#txtEmailID').focus();
                return false;
              }

              if(!validateEmail($('#txtEmailID').val())){
                alert("Please Enter valid Email ID.");
                $('#txtEmailID').focus();
                return false;
              }

              if( $('#txtPermanentAddress').val().trim().length <=0 ){
                alert("Please Enter Permanent Address.");
                $('#txtPermanentAddress').focus();
                return false;
              }
              
              $("#btn_add").prop("disabled", true);

              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

            if( $('#selDepartment1').val() == "" ){
                alert("Please Select Department.");
                $('#selDepartment1').focus();
                return false;
            }

            if( $('#selDesignation1').val() == "" ){
                alert("Please Select Designation.");
                $('#selDesignation1').focus();
                return false;
            }
                
             if( $('#txtFirstName1').val().trim().length <=0 ){
                alert("Please Enter First Name.");
                $('#txtFirstName1').focus();
                return false;
            }
            
            if( $('#txtLastName1').val().trim().length <=0 ){
                alert("Please Enter Last Name.");
                $('#txtLastName1').focus();
                return false;
            }
            if( $('#selGender1').val() == "" ){
                  alert("Please Select Gender.");
                  $('#selGender1').focus();
                  return false;
                }

            if( $('#txtEducation1').val().trim().length <=0 ){
                alert("Please Enter Education Details.");
                $('#txtEducation1').focus();
                return false;
              }

             if( $('#txtDOB1').val().trim().length <=0 ){
                  alert("Please Enter Date of Birth.");
                  $('#txtDOB1').focus();
                  return false;
              }
             if( $('#txtDOJ1').val().trim().length <=0 ){
                  alert("Please Enter Date of Join.");
                  $('#txtDOJ1').focus();
                  return false;
              }

              if( $('#txtMobileNo1').val().trim().length <=0 ){
                  alert("Please Enter Mobile NO.");
                  $('#txtMobileNo1').focus();
                  return false;
                  } else if($('#txtMobileNo1').val().trim().length < 10){
                    alert("Please Enter 10 Digits of Mobile NO.");
                    $('#txtMobileNo1').focus();
                    return false;
                  }
              
              if( $('#txtPermanentAddress1').val().trim().length <=0 ){
                  alert("Please Enter Permanent Address.");
                  $('#txtPermanentAddress1').focus();
                  return false;
              }

              if( $('#txtEmailID1').val().trim().length <=0 ){
                  alert("Please Enter Email ID.");
                  $('#txtEmailID1').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmailID1').val())){
                  alert("Please Enter valid Email ID.");
                  $('#txtEmailID1').focus();
                  return false;
              }

              ajaxAction('edit');

              $("#btn_edit").prop("disabled", true);

          });

          $("#selDepartment").change(function() {
            getDesignation();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.em_id + "\" data-em_department=\"" + row.em_department + "\" data-em_designation=\"" + row.em_designation + "\" data-em_first_name=\"" + row.em_first_name + "\" data-em_middle_name=\"" + row.em_middle_name + "\" data-em_last_name=\"" + row.em_last_name + "\" data-em_gender=\"" + row.em_gender + "\" data-em_education=\"" + row.em_education + "\" data-em_dob=\"" + row.em_dob + "\" data-em_doj=\"" + row.em_doj + "\" data-em_mobile_no=\"" + row.em_mobile_no + "\" data-em_alternate_mobile_no=\"" + row.em_alternate_mobile_no + "\" data-em_landline_no=\"" + row.em_landline_no + "\" data-em_permanent_address=\"" + row.em_permanent_address + "\" data-em_corresponding_address=\"" + row.em_corresponding_address + "\" data-em_email_id=\"" + row.em_email_id + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.em_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#selDepartment1').val($(this).data("em_department"));
                 $('#selDesignation1').val($(this).data("em_designation"));
                 $('#txtFirstName1').val($(this).data("em_first_name"));
                 $('#txtMiddleName1').val($(this).data("em_middle_name"));
                 $('#txtLastName1').val($(this).data("em_last_name"));
                 $('#selGender1').val($(this).data("em_gender"));
                 $('#txtEducation1').val($(this).data("em_education"));
                 $('#txtDOB1').val($(this).data("em_dob"));
                 $('#txtDOJ1').val($(this).data("em_doj"));
                 // alert($(this).data("em_dob"));
                 $('#txtMobileNo1').val($(this).data("em_mobile_no"));
                 $('#txtPermanentAddress1').val($(this).data("em_permanent_address"));
                 $('#txtAlternateMobileNo1').val($(this).data("em_alternate_mobile_no"));
                 $('#txtEmailID1').val($(this).data("em_email_id"));
                 $('#txtCorrespondingAddress1').val($(this).data("em_corresponding_address"));
                 $('#txtLandlineNo1').val($(this).data("em_landline_no"));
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

                          $.post('delete/post/employee_master', {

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
               formData.append('selDepartment', $("#selDepartment").val());
               formData.append('selDesignation', $("#selDesignation").val());
               formData.append('txtFirstName', $("#txtFirstName").val());
               formData.append('txtMiddleName', $("#txtMiddleName").val());
               formData.append('txtLastName', $("#txtLastName").val());
               formData.append('selGender', $("#selGender").val());
               formData.append('txtEducation', $("#txtEducation").val());
               formData.append('txtDOB', $("#txtDOB").val());
               formData.append('txtDOJ', $("#txtDOJ").val());
               formData.append('txtMobileNo', $("#txtMobileNo").val());
               formData.append('txtPermanentAddress', $("#txtPermanentAddress").val());
               formData.append('txtAlternateMobileNo', $("#txtAlternateMobileNo").val());
               formData.append('txtEmailID', $("#txtEmailID").val());
               formData.append('txtCorrespondingAddress', $("#txtCorrespondingAddress").val());
               formData.append('txtLandlineNo', $("#txtLandlineNo").val());
               

               $.ajax({
                  url: "{{ url('/insert/post/employee_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Employee Details saved successfully");
                        location.reload();
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Employee already Present, Please try different one");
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
               formData.append('selDepartment1', $("#selDepartment1").val());
               formData.append('selDesignation1', $("#selDesignation1").val());
               formData.append('txtFirstName1', $("#txtFirstName1").val());
               formData.append('txtMiddleName1', $("#txtMiddleName1").val());
               formData.append('txtLastName1', $("#txtLastName1").val());
               formData.append('selGender1', $("#selGender1").val());
               formData.append('txtEducation1', $("#txtEducation1").val());
               formData.append('txtDOB1', $("#txtDOB1").val());
               formData.append('txtDOJ1', $("#txtDOJ1").val());
               formData.append('txtPermanentAddress1', $("#txtPermanentAddress1").val());
               formData.append('txtAlternateMobileNo1', $("#txtAlternateMobileNo1").val());
               formData.append('txtEmailID1', $("#txtEmailID1").val());
               formData.append('txtCorrespondingAddress1', $("#txtCorrespondingAddress1").val());
               formData.append('txtLandlineNo1', $("#txtLandlineNo1").val());
               formData.append('txtMobileNo1', $("#txtMobileNo1").val());
               formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/employee_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Employee Details Updated successfully");
                      location.reload();
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

    function getDesignation() {
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

        var formData = new FormData();
        formData.append("selDepartment",  $("#selDepartment").val());

        $.ajax({
            url: "{{ url('/search_designation/post/employee_master') }}",
            type: "POST",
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
                        // console.log(decrypted);
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        // console.log(lclDecryptedStr);
                        var pos = lclDecryptedStr.indexOf("[");
                        // console.log(pos);
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var myJSON = JSON.parse(strImgSrc);
                        $("#selDesignation").empty();
                        $('#selDesignation').append($('<option />').val("").html("Select Designation"));
                          for(var i = 0; i < myJSON.length; i++) {
                            $('#selDesignation').append($('<option />').val(myJSON[i].dm_designation).html(myJSON[i].dm_designation));

                          }

                  }

          });
      }

            function refreshAdd(){
                $('#selDepartment').val('');
                $('#selDesignation').val('');
                $('#txtFirstName').val('');
                $('#txtMiddleName').val('');
                $('#txtLastName').val('');
                $('#selGender').val('');
                $('#txtEducation').val('');
                $('#txtDOB').val('');
                $('#txtDOJ').val('');
                $('#txtPermanentAddress').val('');
                $('input[name="chkSameAsAbove"]').prop('checked',false);
                $('#txtAlternateMobileNo').val('');
                $('#txtEmailID').val('');
                $('#txtCorrespondingAddress').val('');
                $('#txtPermanentAddress').val('');
                $('#txtLandlineNo').val('');
                $('#txtMobileNo').val('');

                $('#txtFirstName').focus();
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
        Employee Registration
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Employee Registration</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Employee Registration</h3>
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
                              <!-- <th>Sl No</th> -->
                              <th data-column-id="em_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="em_code">Employee ID</th>
                              <th data-column-id="em_department">Department</th>
                              <th data-column-id="em_designation">Designation</th>
                              <th data-column-id="em_first_name">First Name</th>
                              <th data-column-id="em_middle_name">Middle Name</th>
                              <th data-column-id="em_last_name">Last Name</th>
                              <th data-column-id="em_gender">Gender</th>
                              <th data-column-id="em_education">Education</th>
                              <th data-column-id="em_dob">DOB</th>
                              <th data-column-id="em_doj">DOJ</th>
                              <th data-column-id="em_mobile_no">Mobile No</th>
                              <th data-column-id="em_alternate_mobile_no">Alternate Mobile No</th>
                              <th data-column-id="em_landline_no">Landline No</th>
                              <th data-column-id="em_permanent_address">Permanent Address</th>
                              <th data-column-id="em_corresponding_address">Corresponding Address</th>
                              <th data-column-id="em_email_id">Email ID</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                            </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->em_id}}</td>
                                   <td>{{$details->em_code}}</td>
                                   <td>{{$details->em_department}}</td>
                                   <td>{{$details->em_designation}}</td>
                                   <td>{{$details->em_first_name}}</td>
                                   <td>{{$details->em_middle_name}}</td>
                                   <td>{{$details->em_last_name}}</td>
                                   <td>{{$details->em_gender}}</td>
                                   <td>{{$details->em_education}}</td>
                                   <td>{{$details->em_dob}}</td>
                                   <td>{{$details->em_doj}}</td>
                                   <td>{{$details->em_mobile_no}}</td>
                                   <td>{{$details->em_alternate_mobile_no}}</td>
                                   <td>{{$details->em_landline_no}}</td>
                                   <td>{{$details->em_permanent_address}}</td>
                                   <td>{{$details->em_corresponding_address}}</td>
                                   <td>{{$details->em_email_id}}</td>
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
    <strong>Designed by <a href="#">Employee Management.</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Employee:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                 <div class="row">
                  <div class="form-group col-sm-6 search-box">
                    <label class="control-label">Department:*</label>
                    <!-- <input type="text" class="form-control" id="selDepartment" name="selDepartment" list="department" autofocus="autofocus"> -->

                        <select class="form-control" id="selDepartment" name="selDepartment">
                          <option value="">Select Department</option>
                          @foreach($lclDepartment as $lvlDept)
                            <option value="{{ $lvlDept->dp_department }}">{{ $lvlDept->dp_department }}</option>
                          @endforeach
                        </select>
                  </div>


                  <div class="form-group col-sm-6">
                    <label class="control-label">Designation:*</label>

                    <select id="selDesignation" name="selDesignation" class="form-control">
                      <option value="">Select Designation</option>
                          
                    </select>
                  </div>
              </div>
                   <hr>
    
                   <h4 style="font-style: oblique; text-decoration-line: underline"> <label>Employee Details:</label></h4>

              <div class="row">
                  <div class="form-group col-sm-4">
                    <label class="control-label">First Name:*</label>
                    <input type="text" class="form-control" id="txtFirstName" name="txtFirstName" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label">Middle Name:</label>
                    <input type="text" class="form-control" id="txtMiddleName" name="txtMiddleName" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label">Last Name:*</label>
                    <input type="text" class="form-control" id="txtLastName" name="txtLastName" onkeypress="return isAlpha(event);">
                  </div>

              </div>

            <div class="row">
              <div class="form-group col-sm-6">
                <label class="control-label">Gender:*</label>
                  <select class="form-control" id="selGender" name="selGender">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                  </select>
              </div>

                <div class="form-group col-sm-6">
                    <label class="control-label">Education:*</label>
                    <input type="text" class="form-control" id="txtEducation" name="txtEducation">
                </div>
            </div>

              <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Date Of Birth:*</label>
                   <input type="text" class="form-control" id="txtDOB" name="txtDOB">
                </div>
                
                  <div class="form-group col-sm-6">
                    <label class="control-label">Date Of Join:*</label>
                    <input  class="form-control" id="txtDOJ" name="txtDOJ">
                </div>
              </div>
                  <hr>
                  
                  <h4 style="font-style: oblique; text-decoration-line: underline"> <label>Contact Details:</label> </h4>

                <div class="row">
                  <div class="form-group col-sm-2">
                    <label class="control-label">Mobile No:*</label>
                    <input type="text" class="form-control" value="India +91" style="width: 67%" readonly>
                  </div>
                    <div class="form-group col-sm-4">
                      <input type="text" class="form-control" id="txtMobileNo" style="position: relative; width: 121%; top: 25px; 
                        right: 70px;" maxlength="10" onkeypress="return isNumber(event);" name="txtMobileNo" placeholder="Please enter 10 digits mobile No.">
                    </div>


                  <div class="form-group col-sm-2">
                    <label class="control-label">Alt Mobile No:</label>
                    <input type="text" class="form-control" value="India +91" style="width: 67%" readonly>
                  </div>
                    <div class="form-group col-sm-4">
                      <input type="text" class="form-control" id="txtAlternateMobileNo" style="position: relative; width: 121%; top: 25px; 
                        right: 70px;" onkeypress="return isNumber(event);" name="txtAlternateMobileNo" maxlength ="10">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-sm-6">
                      <label class="control-label">Landline No.</label>
                      <input type="text" class="form-control" id="txtLandlineNo" onkeypress="return isNumber(event);" pattern="\d{11}" name="txtLandlineNo" maxlength="11">
                    </div>

                    <div class="form-group col-sm-6">
                      <label class="control-label">Email ID:*</label>  
                      <input type="email" class="form-control" id="txtEmailID" name="txtEmailID" title="email (format:example@domain.com)">
                    </div>
                </div>

                <div class="row">
                    <div class="formTextareaWrap col-sm-6">
                      <label for="txtPermanentAdress" class="control-label">Permanent Address:*</label>
                      <textarea class="form-control" id="txtPermanentAddress" name="txtPermanentAddress" maxlength="300"></textarea>
                    </div>

                    <div class="formTextareaWrap col-sm-6">
                      <label class="control-label">Corresponding Address:</label>
                      <textarea class="form-control" id="txtCorrespondingAddress" name="txtCorrespondingAddress" style="resize:none;" maxlength="300"></textarea>
                    </div>

                </div>

                  <div class="row">
                    <div class="col-sm-6">
                      
                    </div>
                   

                    <div class="formFieldWrap col-sm-6">    
                          <input type="checkbox" name="chkSameAsAbove" class="checkbox-label lbl-inline" onclick="javascript:copy();" id="chkSameAsAbove">
                          <label1 for="remember-me">Permanent Address</label1> 
                    </div>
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
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Employee:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                    <div class="row">
                    <div class="form-group col-sm-6">
                    <label class="control-label">Department:*</label>
                    <select class="form-control" id="selDepartment1" name="selDepartment1" autofocus="autofocus">
                          @foreach($lclDepartment as $lvlDept)
                            <option value="{{ $lvlDept->dp_department }}">{{ $lvlDept->dp_department }}</option>
                          @endforeach    
                    </select>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Designation:*</label>
                    <select  class="form-control" id="selDesignation1" name="selDesignation1" autofocus="autofocus">
                        <option value="">Select Designation</option>
                          @foreach($lclDesignation as $lvlDesg)
                            <option value="{{ $lvlDesg->dm_designation }}">{{ $lvlDesg->dm_designation }}</option>
                          @endforeach
                  
                    </select>
                  </div>
              </div>
                 
                <h4 style="font-style: oblique; text-decoration-line: underline"> <label>Employee Details:</label></h4>

              <div class="row">
                  <div class="form-group col-sm-4">
                    <label class="control-label">First Name:*</label>
                    <input type="text" class="form-control" id="txtFirstName1" name="txtFirstName1" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label">Middle Name:</label>
                    <input type="text" class="form-control" id="txtMiddleName1" name="txtMiddleName1" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label">Last Name:*</label>
                    <input type="text" class="form-control" id="txtLastName1" name="txtLastName1" onkeypress="return isAlpha(event);">
                  </div>

              </div>

            <div class="row">
              <div class="form-group col-sm-6">
                <label class="control-label">Gender:*</label>
                  <select class="form-control" id="selGender1" name="selGender1">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                  </select>
              </div>

                <div class="form-group col-sm-6">
                    <label class="control-label">Education:*</label>
                    <input type="text" class="form-control" id="txtEducation1" name="txtEducation1">
                </div>
            </div>

             <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Date Of Birth:*</label>
                   <input type="text" class="form-control" id="txtDOB1" name="txtDOB1">
                </div>
                
                  <div class="form-group col-sm-6">
                    <label class="control-label">Date Of Join:*</label>
                    <input  class="form-control" id="txtDOJ1" name="txtDOJ1">
                </div>
              </div>

                <h4 style="font-style: oblique; text-decoration-line: underline"> <label>Contact Details:</label> </h4>

                   <div class="row">
                  <div class="form-group col-sm-2">
                    <label class="control-label">Mobile No:*</label>
                    <input type="text" class="form-control" value="India +91" style="width: 67%" readonly>
                  </div>
                    <div class="form-group col-sm-4">
                      
                      <input type="text" class="form-control" id="txtMobileNo1" style="position: relative; width: 126%; top: 25px;
                        right: 70px;" maxlength="10" onkeypress="return isNumber(event);" name="txtMobileNo1" placeholder="Please enter 10 digits mobile No.">
                    </div>


                  <div class="form-group col-sm-2">
                    <label class="control-label">Alt Mobile No:</label>
                    <input type="text" class="form-control" value="India +91" style="width: 67%" readonly>
                  </div>
                    <div class="form-group col-sm-4">
                      <input type="text" class="form-control" id="txtAlternateMobileNo1" style="position: relative; width: 126%; top: 25px; right: 70px;" onkeypress="return isNumber(event);" name="txtAlternateMobileNo1" maxlength="10">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Landline No.</label>
                      <input type="text" class="form-control" id="txtLandlineNo1" onkeypress="return isNumber(event);" pattern="\d{11}" name="txtLandlineNo1" maxlength="11">
                    </div>

                    <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Email ID:*</label>  
                      <input type="email" class="form-control" id="txtEmailID1" name="txtEmailID1" title="email (format:example@domain.com)">
                    </div>
                </div>

                    <div class="row">
                    <div class="formTextareaWrap col-sm-6">
                      <label for="txtPermanentAdress" class="control-label">Permanent Address:*</label>
                      <textarea class="form-control" id="txtPermanentAddress1" name="txtPermanentAddress1" maxlength="300"></textarea>
                    </div>

                    <div class="formTextareaWrap col-sm-6">
                      <label class="control-label">Corresponding Address:</label>
                    <textarea class="form-control" id="txtCorrespondingAddress1" name="txtCorrespondingAddress1" style="resize:none;" maxlength="300"></textarea>
                    </div>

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
