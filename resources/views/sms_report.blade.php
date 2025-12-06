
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
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>REGISTRATION | ADMIN SMS REPORT REGISTRATION </title>
  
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
  <link href="https://fonts.googleapis.com/css?family=Merriweather" rel="stylesheet">
  <link href='https://fonts.googleapis.com/css?family=Mate SC' rel='stylesheet'>

  <!-- jQuery 2.2.0 -->
 <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
 <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
 <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
 <script src="{{ URL::asset('/js/app.min.js') }}"></script>
 <script src="{{ URL::asset('/js/common.js') }}"></script>
 <script src="{{ URL::asset('/js/appKey.js') }}"></script>
 <script src="{{ URL::asset('/js/jsAdminReportRegistration.js') }}"></script>
 <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
 <script src="{{ URL::asset('/js/aes.js') }}"></script>
 <script src="{{ URL::asset('/js/base64.js') }}"></script>

  <style type="text/css">
    #remark {
        position: relative;
        margin-left: 240px;
        bottom: 18px;
        font-size: 14px;
        font-family: Merriweather;
    }

    #followremark {
        position: relative;
        margin-left: 240px;
        bottom: 18px;
        font-size: 14px;
        font-family: Merriweather;
    }

    #remarkText {
        position: relative;
        margin-left: 75px;
    }

    label {
      font-family: 'Mate SC' !important;
    }

    #fileShowLink {
      position: relative;
      bottom: 26px;
    }

    #noFile {
      position: relative;
      bottom: 26px;
    }

    p {
      margin: 0 0 0;
    }

    .spanNumber {
      font-size: 20px;
    }

    #tdSchoolDetails {
      color: black !important;
    }

    #trPayment {
      position: relative;
      padding-left: 10px;
    }

    .modal {
      overflow-y: auto;
    }

    #btn_view {
      background-image: linear-gradient(#6f72d0, cyan);
      color: white;
    }

    #downloadBtn {
      font-size: 25px;
      position: relative;
      margin-left: 20px;
      top: 7px;
      color: darkgray;
    }

  </style>

  <script type="text/javascript">

   $(document).ready(function() {

    for(var lclYear = 0; lclYear<=10; lclYear++){
      var lclYear1 = new Date().getFullYear()-lclYear;
        $('#selYear').append($('<option />').val(lclYear1).html(lclYear1));
        // alert(lclYear1);
    }

    var startDate = new Date()

    $('#txtFromDate').datepicker({
      format: "dd-mm-yyyy",      
      autoclose: true
    });

    $('#txtToDate').datepicker({
      format: "dd-mm-yyyy",
      autoclose: true
    });

    // $("#divStudentDetails").hide();
    $("#divStudentDetails").css("display", "none");


    $("#txtCourseEventNo").keyup(function() {

      if($("#selRegistration").val() == "") {
        alert("Please Select Registration Type");
        $("#txtCourseEventNo").val('');
        return false;
      }
      $("#txtFromDate").val('');
      $("#txtToDate").val('');

    });

      $("#btn_add").click(function() {

        if($("#selSem").val() == "") {
          alert("Please Select Semester");
          $("#selSem").focus();
          return false;
        }

        if($("#selYear").val() == "") {
          alert("Please Select Year");
          $("#selYear").focus();
          return false;
        }

        if($("#selQualification").val() == "") {
          alert("Please Select Qualification");
          $("#selQualification").focus();
          return false;
        }

        if($("#selDepartment").val() == "") {
          alert("Please Select Department");
          $("#selDepartment").focus();
          return false;
        }
        ajaxMainSearch();

      });


      $("#btn_send_mail").click(function() {
       // alert("hi");
        if($("#txtsmsMail").val() == "") {
          alert("Please Enter Message");
          $("#txtsmsMail").focus();
          return false;
        }

        if($('#tableStudentDetails tr:gt(0)').length == 0) {
          alert("Please select students first then send SMS and Email");
          // $("#tableStudentDetails").focus();
          return false;
        }
        $("#btn_send_mail").prop("disabled", true);

        ajaxSendMailSms()
      });


      $("#modalClose").click(function() {
        $(".modal-backdrop").css("display", "none");
        $('#fileShow').hide();

     });

      $("#selSchoolName").keydown( function(e) {
          ajaxSearch();
      });

      $("#selSchoolName1").keydown(function(e) {
          ajaxSearch1();
      });

      $("#btn_payment_history_course").click(function() {
          $('#payment_history_model').modal('show');
          ajaxCoursePayHistory();
      });

      $("#btn_payment_history_event").click(function() {
          $('#payment_history_model').modal('show');
          ajaxEventPayHistory();
      });

  });

   function ajaxMainSearch() {
            
            var formData = new FormData();
            formData.append("selSem", $("#selSem").val());
            formData.append("selYear", $("#selYear").val());
            formData.append("selQualification", $("#selQualification").val());
            formData.append("selDepartment", $("#selDepartment").val());

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: "{{ url('/sms_report/mainSearch') }}",
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableStudentDetails tr:gt(0)").remove();

                        var key = lclAppKey;                  
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                              iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                        });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('[');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(lclJSON);
                        // $("#divstudentDetails").show();
                        $("#divStudentDetails").css("display", "block");

                    if(lclJSON.length > 0) {
                      for(var i = 0; i < lclJSON.length; i++) {

                        var j = i + 1;
                        $("#tableStudentDetails").append("<tr><td style='display: none;'>"+lclJSON[i].sd_id+"</td><td>"+j+"</td><td>"+lclJSON[i].sd_name+"</td><td>"+lclJSON[i].sd_college_name+"</td><td>"+lclJSON[i].sd_email+"</td><td>"+lclJSON[i].sd_mobile_no+"</td><td>"+lclJSON[i].sd_qualification+"</td><td>"+lclJSON[i].sd_department+"</td><td>"+lclJSON[i].sd_sem+"</td><td>"+lclJSON[i].sd_reg_date+"</td></tr>");

                      }
                    } else {
                        $("#tableStudentDetails").append("<tr><td colspan='10' style='color : red; text-align : center;'>No Records Found !!!</td></tr>");
                    }
                
              }
          });
      }


   function ajaxSendMailSms() {
            
            var formData = new FormData();
            formData.append("selSem", $("#selSem").val());
            formData.append("selYear", $("#selYear").val());
            formData.append("selQualification", $("#selQualification").val());
            formData.append("selDepartment", $("#selDepartment").val());
            formData.append("txtsmsMail", $("#txtsmsMail").val());

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: "{{ url('/sms_report/sendMailSms') }}",
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 alert("SMS and Email sent Successfully.");
                 $("#btn_send_mail").prop("disabled", false);
                 location.reload();

                
              }
          });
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
        <li class="active">Sms Report</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
               <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i> Sms Report</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <form method="post" id="frm_add">
                <input type="hidden" value="add" name="action" id="action">
                  <div class="row">
                    <div class="col-sm-12">

                      <div class="form-group col-sm-2">
                       <label class="control-label">Semester:*</label>
                       <select class="form-control" id="selSem" name="selSem" autofocus>
                          <option value="">Select Semester:</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                        </select>
                      </div>

                      <div class="form-group col-sm-2">
                       <label class="control-label">Year:*</label>
                       <select class="form-control" id="selYear" name="selYear" autofocus>
                          <option value="">Select Year:</option>
                          
                        </select>
                      </div>

                      <div class="form-group col-sm-3">
                        <label for="dtp_input1">Qualification:*</label>
                        <select class="form-control" id="selQualification" name="selQualification" autofocus>
                        <option value="">Select Qualification:</option>
                          @foreach($lclQualification as $qualification) 
                            @if($qualification->sd_qualification != null)
                            <option value="{{ $qualification->sd_qualification}}">{{ $qualification->sd_qualification }}
                            @endif
                          @endforeach
                        </option>
                        </select>
                      </div>

                      <div class="form-group col-sm-3">
                        <label for="dtp_input1">Department:*</label>
                        <select class="form-control" id="selDepartment" name="selDepartment" autofocus>
                        <option value="">Select Department:</option>
                          @foreach($lclDepartment as $department)
                            @if($department->sd_department != null)
                              <option value="{{ $department->sd_department}}">{{ $department->sd_department }}
                            @endif
                          @endforeach
                        </option>
                        </select>
                      </div>

                      <div class="form-group col-sm-2">
                        <input type="button" id="btn_add" class="glyphicon-search btn btn-default" placeholder="Search" value="SEARCH" style="width: 100%; position: relative; top: 25px;">
                      </div>

                      <div class="form-group col-sm-4">
                        <textarea name="txtsmsMail" id="txtsmsMail" class="form-control" autofocus></textarea> 
                      </div>

                      <div class="form-group col-sm-4">
                        <button type="button" id="btn_send_mail" class="btn btn-primary">Send</button>
                      </div>

                    </div>
                  </div>
                </form>

                <br>
                

                <!-- <div id="divStudentDetails"> -->
                <div id="divStudentDetails" class="table-responsive formFieldWrap" style="overflow:auto; max-height:485px; height: 550px; top: 22px;">


                    <table class="table" id="tableStudentDetails">
                      <tr>
                        <th>Sl No</th>
                        <th>Student Name</th>
                        <th>College Name</th>
                        <th>Email</th>
                        <th>Mobile No</th>
                        <th>Qualification</th>
                        <th>Department</th>
                        <th>Semester</th>
                        <th>Registration Date</th>
                        <!-- <th>Action</th> -->
                      </tr>
                    </table>
                  
                </div>

                <input type="hidden" id="getPending" url="{{ url('/get_pending_registration/admin_report_registration') }}">
                <input type="hidden" id="getEnquiry" url="{{ url('/get_enquiry_registration/admin_report_registration') }}">
                <input type="hidden" id="getPaid" url="{{ url('/get_paid_registration/admin_report_registration') }}">
                <input type="hidden" id="getAll" url="{{ url('/get_all_registration/admin_report_registration') }}">

                <input type="hidden" id="getSchoolDetails" url="{{ url('/get_school_details/admin_report_registration')}}">

                <input type="hidden" id="getCourseData" url="{{ url('/get_course_data/post/course_reg') }}">
                <input type="hidden" id="getEventData" url="{{ url('/get_event_data/post/event_reg') }}">

              </div>     
            </div>      
          </div>
         <!-- /.col -->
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

</div>

<div id="view_course_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Course Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id1" id="edit_id1">

            
                <div class="row">
                    <div class="col-sm-12">
                      <div class="col-sm-9">
                        <div class="form-group col-sm-4">
                          <label class="control-label">Full Name:*</label>
                          <input type="text" class="form-control" id="txtStudentName1" name="txtStudentName1" readonly>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Mobile No:</label>
                          <input type="text" class="form-control" id="txtStudentMobileNo1" name="txtStudentMobileNo1" maxlength="10" onkeypress="return isNumber(event);" readonly>
                        </div>
              
                        <div class="form-group col-sm-4">
                          <label>Email Id:</label>
                          <input type="text" class="form-control" id="txtStudentEmail1" name="txtStudentEmail1" readonly>
                        </div>


                        <div class="form-group col-sm-4">
                          <label>Date of Birth:*</label>
                          <input type="text" name="txtDOB1" id="txtDOB1" class="form-control" readonly>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Age:*</label>
                          <input type="text" name="txtAge1" id="txtAge1" class="form-control" readonly>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Class/Standard:*</label>
                          <input type="text" name="txtClass1" id="txtClass1" class="form-control" readonly>
                        </div>

                    </div>
                    <div class="col-sm-3">
                      <div class="col-sm-3">
                          <div class="form-group">

                            <input type='file' name="txtImage1" id="txtImage1" onchange="readAttachImage(this,'imgBioData1');" class="hidden">
                            <img src="uploaded-images/img/no_image.png" id="imgBioData1"  height="150" width="150" class="border-grey upload">

                            <input type="hidden" name="imagePath1" id="imagePath1">
                          </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                      <label>Course Registration Date</label>
                      <input type="text" id="txtRegDate1" class="form-control" readonly>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">

                    <div class="form-group col-sm-4">
                      <label>Father/Guardian Name</label>
                      <input type="text" name="txtFatherName1" id="txtFatherName1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mobile Number</label>
                      <input type="text" name="txtFatherMobileNo1" id="txtFatherMobileNo1" class="form-control" maxlength="10" onkeypress="return isNumber(event);" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Email ID</label>
                      <input type="text" name="txtFatherEmail1" id="txtFatherEmail1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mother/Guardian Name</label>
                      <input type="text" name="txtMotherName1" id="txtMotherName1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mobile Number</label>
                      <input type="text" name="txtMotherMobileNo1" id="txtMotherMobileNo1" class="form-control" maxlength="10" onkeypress="return isNumber(event);" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Email ID</label>
                      <input type="text" name="txtMotherEmail1" id="txtMotherEmail1" class="form-control" readonly>
                    </div>

                    <h4>Student Address</h4>

                    <div class="form-group col-sm-6">
                      <label>Address</label>
                      <input type="text" name="txtStudentAddress1" id="txtStudentAddress1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Country</label>
                      <input type="text" name="txtStudentCountry1" id="txtStudentCountry1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>State</label>
                      <input type="text" name="txtStudentState1" id="txtStudentState1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>District</label>
                      <input type="text" name="txtStudentDistrict1" id="txtStudentDistrict1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Taluka</label>
                      <input type="text" name="txtStudentTaluka1" id="txtStudentTaluka1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Pincode</label>
                      <input type="text" name="txtStudentPincode1" id="txtStudentPincode1" class="form-control" readonly>
                    </div>

                    <h4>School Address</h4>

                    <div class="form-group col-sm-6">
                      <label>School Name</label>
                      <input type="text" name="selSclName1" id="selSclName1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-6">
                      <label>Address</label>
                      <input type="text" name="txtSclAddress1" id="txtSclAddress1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-6">
                      <label>Country</label>
                      <input type="text" name="txtSclCountry1" id="txtSclCountry1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-6">
                      <label>State</label>
                      <input type="text" name="txtSclState1" id="txtSclState1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>District</label>
                      <input type="text" name="txtSclDistrict1" id="txtSclDistrict1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Taluka</label>
                      <input type="text" name="txtSclTaluka1" id="txtSclTaluka1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Pincode</label>
                      <input type="text" name="txtSclPincode1" id="txtSclPincode1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Course Name</label>
                      <input type="text" class="form-control" name="selCourseName1" id="selCourseName1" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Duration</label>
                      <input type="text" class="form-control" name="selDuration1" id="selDuration1" readonly>
                    </div>


                    <div class="form-group col-sm-4">
                      <label>Registration Status</label>
                      <input type="text" class="form-control" name="selRegStatus1" id="selRegStatus1" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Total Fees</label>
                      <input type="text" name="txtTotalFees1" id="txtTotalFees1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Discount(%)</label>
                      <input type="text" name="txtDiscount1" id="txtDiscount1" class="form-control" value="0" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Payable Total</label>
                      <input type="text" name="txtPayableTotal1" id="txtPayableTotal1" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Paid Fees</label>
                      <input type="text" name="txtPaidFees1" id="txtPaidFees1" class="form-control" readonly>
                      <input type="hidden" id="txtPreviousPaid1">
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Balance</label>
                      <input type="text" name="txtBalanceFees1" id="txtBalanceFees1" class="form-control" readonly>
                    </div>

                  </div>
                  
                </div>

                <div class="form-group col-sm-12">
                  <input type="hidden" name="txtID1" id="txtID1">
                  <button type="button" id="btn_payment_history_course" class="btn btn-primary">Payment History</button>
                </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="view_event_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Event Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id2" id="edit_id2">

            
                <div class="row">
                    <div class="col-sm-12">
                      <div class="col-sm-9">
                        <div class="form-group col-sm-4">
                          <label class="control-label">Full Name:*</label>
                          <input type="text" class="form-control" id="txtStudentName2" name="txtStudentName2" readonly>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Mobile No:</label>
                          <input type="text" class="form-control" id="txtStudentMobileNo2" name="txtStudentMobileNo2" maxlength="10" onkeypress="return isNumber(event);" readonly>
                        </div>
              
                        <div class="form-group col-sm-4">
                          <label>Email Id:</label>
                          <input type="text" class="form-control" id="txtStudentEmail2" name="txtStudentEmail2" readonly>
                        </div>


                        <div class="form-group col-sm-4">
                          <label>Date of Birth:*</label>
                          <input type="text" class="form-control" name="txtDOB2" id="txtDOB2" readonly>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Age:*</label>
                          <input type="text" class="form-control" name="txtAge2" id="txtAge2" readonly>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Class/Standard:*</label>
                          <input type="text" class="form-control" name="txtClass2" id="txtClass2" readonly>
                        </div>

                    </div>
                    <div class="col-sm-3">
                      <div class="col-sm-3">
                          <div class="form-group">
                            <!-- <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('imgBioData1', 1)"></i> -->
                            <input type='file' name="txtImage1" id="txtImage1" onchange="readAttachImage(this,'imgBioData1');" class="hidden">
                            <img src="uploaded-images/img/no_image.png" id="imgBioData2"  height="150" width="150" class="border-grey upload">
                            <!-- <input type='button' name="btnBioData" id="imgBioData1" onclick="openUpload('txtImage1');" class="btn-upload" value="Upload"> -->
                            <input type="hidden" name="imagePath1" id="imagePath1">
                          </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                      <label>Event Registration Date</label>
                      <input type="text" id="txtRegDate2" class="form-control" readonly>
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">

                    <div class="form-group col-sm-4">
                      <label>Father/Guardian Name</label>
                      <input type="text" name="txtFatherName2" id="txtFatherName2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mobile Number</label>
                      <input type="text" name="txtFatherMobileNo2" id="txtFatherMobileNo2" class="form-control" maxlength="10" onkeypress="return isNumber(event);" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Email ID</label>
                      <input type="text" name="txtFatherEmail2" id="txtFatherEmail2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mother/Guardian Name</label>
                      <input type="text" name="txtMotherName2" id="txtMotherName2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mobile Number</label>
                      <input type="text" name="txtMotherMobileNo2" id="txtMotherMobileNo2" class="form-control" maxlength="10" onkeypress="return isNumber(event);" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Email ID</label>
                      <input type="text" name="txtMotherEmail2" id="txtMotherEmail2" class="form-control" readonly>
                    </div>

                    <h4>Student Address</h4>

                    <div class="form-group col-sm-6">
                      <label>Address</label>
                      <input type="text" name="txtStudentAddress2" id="txtStudentAddress2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Country</label>
                      <input type="text" name="txtStudentCountry2" id="txtStudentCountry2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>State</label>
                      <input type="text" name="txtStudentState2" id="txtStudentState2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>District</label>
                      <input type="text" name="txtStudentDistrict2" id="txtStudentDistrict2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Taluka</label>
                      <input type="text" name="txtStudentTaluka2" id="txtStudentTaluka2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Pincode</label>
                      <input type="text" name="txtStudentPincode2" id="txtStudentPincode2" class="form-control" readonly>
                    </div>

                    <h4>School Address</h4>

                    <div class="form-group col-sm-6">
                      <label>School Name</label>
                      <input type="text" name="selSclName2" id="selSclName2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-6">
                      <label>Address</label>
                      <input type="text" name="txtSclAddress2" id="txtSclAddress2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-6">
                      <label>Country</label>
                      <input type="text" name="txtSclCountry2" id="txtSclCountry2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-6">
                      <label>State</label>
                      <input type="text" name="txtSclState2" id="txtSclState2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>District</label>
                      <input type="text" name="txtSclDistrict2" id="txtSclDistrict2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Taluka</label>
                      <input type="text" name="txtSclTaluka2" id="txtSclTaluka2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Pincode</label>
                      <input type="text" name="txtSclPincode2" id="txtSclPincode2" class="form-control" readonly>
                    </div>

                    <h4>Event Venue Details</h4>

                    <div class="form-group col-sm-4">
                      <label>Event Name</label>
                      <input type="text" class="form-control" name="selEventName2" id="selEventName2" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Address</label>
                      <input type="text" name="txtEventAddress2" id="txtEventAddress2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Country</label>
                      <input type="text" name="txtEventCountry2" id="txtEventCountry2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>State</label>
                      <input type="text" name="txtEventState2" id="txtEventState2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>District</label>
                      <input type="text" name="txtEventDistrict2" id="txtEventDistrict2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Taluka</label>
                      <input type="text" name="txtEventTaluka2" id="txtEventTaluka2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Landmark</label>
                      <input type="text" name="txtEventLandmark2" id="txtEventLandmark2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Pincode</label>
                      <input type="text" name="txtEventPincode2" id="txtEventPincode2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Contact Number</label>
                      <input type="text" name="txtEventContactNo2" id="txtEventContactNo2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Email ID</label>
                      <input type="text" name="txtEventEmailID2" id="txtEventEmailID2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Duration</label>
                      <input type="text" class="form-control" name="selDuration2" id="selDuration2" readonly>
                    </div>


                    <div class="form-group col-sm-4">
                      <label>Registration Status</label>
                      <input type="text" class="form-control" name="selRegStatus2" id="selRegStatus2" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Total Fees</label>
                      <input type="text" name="txtTotalFees2" id="txtTotalFees2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Discount(%)</label>
                      <input type="text" name="txtDiscount2" id="txtDiscount2" class="form-control" value="0" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Payable Total</label>
                      <input type="text" name="txtPayableTotal2" id="txtPayableTotal2" class="form-control" readonly>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Paid Fees</label>
                      <input type="text" name="txtPaidFees2" id="txtPaidFees2" class="form-control" readonly>
                      <input type="hidden" id="txtPreviousPaid1">
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Balance</label>
                      <input type="text" name="txtBalanceFees2" id="txtBalanceFees2" class="form-control" readonly>
                    </div>

                  </div>
                </div>

                <div class="form-group col-sm-12">
                  <input type="hidden" name="txtID2" id="txtID2">
                  <button type="button" id="btn_payment_history_event" class="btn btn-primary">Payment History</button>
                </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="payment_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 90%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>

             <div class="table-responsive formFieldWrap" style="position: relative; margin-left: 10px;">

                <table class="table" id="tblChistory">
                  <thead>
                    <tr>
                        <th style="position: relative; right: 10px;">Sl No</th>   
                        <th style="position: relative; right: 10px;">Mode of Payment </th>   
                        <th style="position: relative; right: 10px;">Transaction Id</th> 
                        <th style="position: relative; right: 10px;">Payment Date </th>  
                        <th style="position: relative; right: 10px;">Amount</th>  
                        <th style="position: relative; right: 10px;">Image</th> 
                        <th style="position: relative; right: 10px;">Employee</th>  
                    </tr>  
                  </thead>

                </table>  
            </div> 
    </div>
  </div>
</div>

</body>
</html>