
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
  <title>REGISTRATION | ADMIN FEEDBACK REPORT REGISTRATION </title>
  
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
 <script src="{{ URL::asset('/js/jsFeedbackReport.js') }}"></script>
 <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
 <script src="{{ URL::asset('/js/aes.js') }}"></script>
 <script src="{{ URL::asset('/js/base64.js') }}"></script>
 <script src="https://code.highcharts.com/highcharts.js"></script>
 <script src="https://code.highcharts.com/modules/exporting.js"></script>
 <script src="https://code.highcharts.com/modules/export-data.js"></script>
 <script src="https://code.highcharts.com/modules/accessibility.js"></script>

  <style type="text/css">
    #remark {
        position: relative;
        margin-left: 240px;
        bottom: 18px;
        font-size: 14px;
        font-family: Merriweather;
    }

    #txtStudentName, #txtStudentEmail, #txtMobileNo, #txtCollegeName, #mainFeedbackView{

        font-family: Merriweather;
    }

    #divStuName {
      font-size: 14px;
      font-family: Merriweather;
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

    .checked {
      color: orange;
    }

    .fa-star {
      font-size: 30px;
    }

  </style>

  <script type="text/javascript">

   $(document).ready(function() {

    var startDate = new Date()

    $('#txtFromDate').datepicker({
      format: "dd-mm-yyyy",      
      autoclose: true
    });

    $('#txtToDate').datepicker({
      format: "dd-mm-yyyy",
      autoclose: true
    });


    $("#divRatings").hide();
    $("#divStudentDetails").css("display", "none");

    $("#selRegistration").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                // alert("Hi");
               var formData = new FormData();
               formData.append('selRegistration', $("#selRegistration").val());
               // alert($("#selRegistration").val());
               $.ajax({
                  url: "{{ url('/select/post/feedback_report') }}",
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
                    // console.log(lclJSON);
                    $("#selTitle").empty();
                    $('#selTitle').append($('<option />').val("").html("Select Title"));
                    
                      for(var i = 0; i < lclJSON.length; i++) {
                        // alert(lclJSON[i].fd_reg_course);
                        $('#selTitle').append($('<option />').val(lclJSON[i].fd_reg_course).html(lclJSON[i].fd_reg_course));
                      }

                  }
                });
               });



      $("#btn_add").click(function() {

       
        if(($("#txtFromDate").val() == "") && ($("#txtToDate").val() == "")) {

          if(($("#selRegistration").val() == "")) {
            alert("Please Select Registartion Type OR Select Date");
            // $("#selTitle").focus();
            return false;
          }

        }

        if($("#selTitle").val() == "") {
          alert("Please Select Title");
          $("#selTitle").val('');
          return false;
        }
        ajaxMainSearch();

      });

      $("#btn_total_avg").click(function() {
          ajaxRating();

      });

      $("#modalClose").click(function() {
        $(".modal-backdrop").css("display", "none");
        $('#fileShow').hide();

     });

      

  });


   function getStudentDetails() {
      $("#view_model").modal('show');
      
        $("#tableStudentDetails tr").click(function() {

                var currentRow = $(this).closest("tr");
                var lclStudentID = currentRow.find("td:eq(0)").text();
                var lclName = currentRow.find("td:eq(2)").text();
                // alert(lclName);
                var formData = new FormData();
                formData.append('txtStudentEmail', lclStudentID);
                var lclCourseDataURL = $("#getFeedbackData").attr('url');

                      $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });

                        $.ajax({
                            url: lclCourseDataURL,
                            method: 'POST',
                            data: {
                              formData
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {

                              // alert(response);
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
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);
                              console.log(lclObj);
                              // alert($("#txtStudentName").val(lclObj[i].fd_stu_name));
                              $("#mainFeedbackView").empty();
                             for(var i = 0; i < lclObj.length; i++) {

                                $("#txtStudentName").text(lclObj[i].fd_stu_name);
                                $("#txtStudentEmail").text(lclObj[i].fd_stu_email);
                                $("#txtMobileNo").text(lclObj[i].fd_stu_mobile);
                                $("#txtCollegeName").text(lclObj[i].fd_stu_college);

                                $("#mainFeedbackView").append('<div class="form-group" id="divQuestion"><b>'+lclObj[i].fd_question+'</b></div>');

                                if(lclObj[i].fd_option1 == 5) {
                                  $("#mainFeedbackView").append('<span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span>');
                                } else if(lclObj[i].fd_option1 == 4){
                                   $("#mainFeedbackView").append('<span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span>');
                                } else if(lclObj[i].fd_option1 == 3){
                                   $("#mainFeedbackView").append('<span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span>');
                                } else if(lclObj[i].fd_option1 == 2){
                                   $("#mainFeedbackView").append('<span class="fa fa-star info checked"></span><span class="fa fa-star info checked"></span>');
                                } else if(lclObj[i].fd_option1 == 1){
                                   $("#mainFeedbackView").append('<span class="fa fa-star info checked"></span>');
                                }


                               }
                            }
                        });
    });

  }

    function ajaxMainSearch() {
            
            var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("selTitle", $("#selTitle").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            // $("#divShowStatus").hide();

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: "{{ url('/feedback_report/mainSearch') }}",
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();

                 // if($("#selTitle").val() != "") {
                        var key = lclAppKey;
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        // console.log(strImgSrc);
                        var pos = lclDecryptedStr.indexOf('[');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(strImgSrc);
                        

                        $("#divSchoolDetails").show();
                        $("#divAllRatings").hide();
                        $("#divStudentDetails").show();
                        $("#tableStudentDetails tr:gt(0)").remove();
                    
                        // alert(response);
                        $("#divStudentDetails").css("display", "block");

                       for(var i = 0; i < lclJSON.length; i++) {


                        var j = i + 1;
                       $("#tableStudentDetails").append("<tr><td style='display: none;'>"+lclJSON[i].fd_stu_email+"</td><td>"+j+"</td><td>"+lclJSON[i].fd_stu_name+"</td><td>"+lclJSON[i].fd_reg_date+"</td><td>"+lclJSON[i].fd_reg_type+"</td><td>"+lclJSON[i].fd_reg_course+"</td><td>"+lclJSON[i].avgRating+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getStudentDetails()';>View</a></td></tr>");

                  }

                 } 
                 
          });
      }

function ajaxRating() {
            
            var formData = new FormData();
            // $("#divShowStatus").hide();

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: "{{ url('/feedback_report/ajaxRating') }}",
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();

                 // if($("#selTitle").val() != "") {
                        var key = lclAppKey;
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        // console.log(strImgSrc);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        
                        var lclJSON = JSON.parse(strImgSrc);

                        $("#divRatings").show();
                        $("#divAllRatings").show();
                        $("#divStudentDetails").hide();
                        $("#divAllRatings").css("display", "block");

                      for(var i = 0; i < lclJSON.course.length; i++) {
                          var lclCourse = lclJSON.course[0].courseRating;


                      $("#divAllRatings").append("<script type='text/javascript'>Highcharts.chart('container', {chart: {plotBackgroundColor: null,plotBorderWidth: null,plotShadow: false,type: 'pie'},title: {text: 'OverAll Registration Rating'},tooltip: {pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'},accessibility: {point: {valueSuffix: '%'}},plotOptions: {pie: {allowPointSelect: true,cursor: 'pointer',dataLabels: {enabled: false},showInLegend: true}},series: [{name: 'Registration',colorByPoint: true,data: [{name: 'Course Registration', y: "+lclJSON.course[0].courseRating+" ,sliced: true,selected: true}, {name: 'Internship Registration', y:  "+lclJSON.internship[0].internshipRating+"}, { name: 'Project Registration',y:  "+lclJSON.project[0].projectRating+"}, {name: 'Workshop Registration', y:  "+lclJSON.workshop[0].workshopRating+"}]}] });");
                }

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
        <li class="active">Feedback Report</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
               <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i> Feedback Report</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <form method="post" id="frm_add">
                <input type="hidden" value="add" name="action" id="action">
                  <div class="row">
                    <div class="col-sm-12">

                       <div class="form-group col-sm-2">
                          <label for="dtp_input1">From Date:*</label>
                          <input class="form-control" type="text" id="txtFromDate" name="txtFromDate">
                      </div>

                      <div class="form-group col-sm-2">
                          <label for="dtp_input1">To Date:*</label>
                          <input class="form-control" type="text" id="txtToDate" name="txtToDate">
                      </div>

                      <div class="form-group col-sm-3">
                        <label>Registration Type:*</label>
                        <select id="selRegistration" name="selRegistration" class="form-control">
                          <option value="">Select Registration Type</option>
                          <option value="Course Registration">Course Registration</option>
                          <option value="Internship Registration">Internship Registration</option>
                          <option value="Project Registration">Project Registration</option>
                          <option value="Workshop Registration">Workshop Registration</option>

                        </select>
                      </div>

                      <div class="form-group col-sm-2">
                          <label for="dtp_input1">Select Title:*</label>
                          <select id="selTitle" name="selTitle" class="form-control">
                          </select>
                      </div>


                      <div class="form-group col-sm-2">
                        <input type="button" id="btn_add" class="glyphicon-search btn btn-default" placeholder="Search" value="SEARCH" style="width: 100%; position: relative; top: 25px;">
                      </div>

                      <div class="row">
                        <button type="button" id="btn_total_avg" class="btn btn-primary">Average</button>
                      </div>

                    </div>
                  </div>
                </form>

                <br>
                

                <!-- <div id="divStudentDetails"> -->
                <div id="divStudentDetails" class="table-responsive formFieldWrap" style="overflow:auto; top: 22px;">


                    <table class="table" id="tableStudentDetails">
                      <tr>
                        <th>Sl No</th>
                        <th>Student Name</th>
                        <th>Registration Date</th>
                        <th>Registration Type</th>
                        <th>Titlle</th>
                        <th>Ratings</th>
                        <th>Action</th>
                      </tr>
                    </table>
                  
                </div>

                <div id="divRatings" class="table-responsive formFieldWrap"> 

                  <figure class="highcharts-figure">
                    <div id="container"></div>
                    <p class="highcharts-description">
                        
                    </p>
                </figure>

                <div id="divAllRatings">
                  
                </div>
 
                </div>

                <input class="form-control" type="hidden" id="txtOption" name="txtOption[]">

                <input type="hidden" id="getPending" url="{{ url('/get_pending_registration/admin_report_registration') }}">
                <input type="hidden" id="getEnquiry" url="{{ url('/get_enquiry_registration/admin_report_registration') }}">
                <input type="hidden" id="getPaid" url="{{ url('/get_paid_registration/admin_report_registration') }}">
                <input type="hidden" id="getAll" url="{{ url('/get_all_registration/admin_report_registration') }}">

                <input type="hidden" id="getSchoolDetails" url="{{ url('/get_school_details/admin_report_registration')}}">

                <input type="hidden" id="getFeedbackData" url="{{ url('/get_feedback_data/post/feedback_report') }}">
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



<div id="view_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 70%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><b>Feedback Form</b>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" name="txtId" id="txtId">

               <div class="row">
                <div class="col-sm-6" id="divStuName"><b>
                  Name : </b><span id="txtStudentName"></span>
                </div>
                <div class="form-group col-sm-6">
                  <b>Mobile No:</b><span id="txtMobileNo"></span>
                </div>
                </div>

               <div class="row">
                 <div class="form-group col-sm-6" id="divStuName">
                  <b>Email: </b><span id="txtStudentEmail"></span>
                 </div>

                  <div class="form-group col-sm-6" id="divStuName">
                    <b>College Name: </b><span id="txtCollegeName"></span>
                  </div>
                </div>
                <div id="mainFeedbackView">
                 
                  <div class="divRating">
                  </div> 
                  <div class="form-group" id="divComment">
                   
                  </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                </div>
              </form>
              <input type="hidden" id="getFeedbackData" url="{{ url('/get_feedback_data/post/feedback_report') }}">
      
        </div>
    </div>
</div>
</div>
</body>
</html>