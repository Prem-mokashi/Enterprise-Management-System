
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
  <title>REGISTRATION | REGISTRATION </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('utility/css/bootstrap.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('utility/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('utility/css/font-awesome.min.css') }}">
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('utility/css/ionicons.min.css') }}">

  <!-- DataTables -->
  <link rel="stylesheet" href="{{ URL::asset('utility/plugins/datatables/dataTables.bootstrap.css') }}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{ URL::asset('utility/css/theme.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('utility/css/common.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('utility/css/bootstrap-datetimepicker.min.css') }}" media="screen">


<!-- jQuery 2.2.0 -->
<script src="{{ URL::asset('utility/plugins/jQuery/jQuery-2.2.0.min.js') }}"></script>
<script src="{{ URL::asset('utility/js/bootstrap-datetimepicker.js') }}"></script>
<script src="{{ URL::asset('utility/js/locales/bootstrap-datetimepicker.fr.js') }}"></script>


<!-- Bootstrap 3.3.6 -->
<script src="{{ URL::asset('utility/js/bootstrap.min.js') }}"></script>
<script src="{{ URL::asset('utility/js/jquery.bootgrid.min.js') }}"></script>
<script src="{{ URL::asset('utility/js/app.min.js') }}"></script>
<script src="{{ URL::asset('utility/js/common.js') }}"></script>
<script src="{{ URL::asset('utility/js/JSContent.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/js-base64@2.5.1/base64.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.2/rollups/aes.js"></script>


<script type="text/javascript">
$(function () {
        $("#selOccupation").change(function () {
            if ($(this).val() == "Student") {
                $("#div-student").show();
                $("#div-working").hide();

            } else if($(this).val() == "Working") {
                $("#div-working").show();
                $("#div-student").hide();

            }
        });
    });



var expanded = false;

function showCheckboxes() {
  var checkboxes = document.getElementById("checkboxes");
  if (!expanded) {
    checkboxes.style.display = "block";
    expanded = true;
  } else {
    checkboxes.style.display = "none";
    expanded = false;
  }
}

var expanded1 = false;

function showCheckboxes1() {
  var checkboxes = document.getElementById("checkboxes1");
  if (!expanded1) {
    checkboxes.style.display = "block";
    expanded = true;
  } else {
    checkboxes.style.display = "none";
    expanded = false;
  }
}

var lclSlNo = 0 ;
  $( document ).ready(function() {
      $('.form_datetime').datetimepicker({
        // format: 'YYYY-M-DD',
        minView: 2,
        pickTime: false,
        weekStart: 1,
        todayBtn:  0,
        autoclose: 1,
        todayHighlight: 2,
        startView: 2,
        forceParse: 0,
        showMeridian: 1
    });

    var numRows = 1;
    $("#btn_asso").click(function () {
      if(numRows<5){
      $('#div-addMore').append('<div class="container"><div class="center"><div class="name"><label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname'+numRows+'" name="txtAssoFullname'+numRows+'" ></div><div class="email"><label class="control-label">Email:*</label><input type="text" class="form-control" id="txtAssoEmail'+numRows+'" name="txtAssoEmail'+numRows+'" ></div><div class="mobile"><label class="control-label">Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile'+numRows+'" name="txtAssoMobile'+numRows+'"></div></div><div class="photo"><div class="col-sm-3"><label class="control-label">Upload Image</label><div class="form-group"><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData("AssimgBioData", 1)"></i><input type="file" name="txtAssImage'+numRows+'" id="txtAssImage'+numRows+'" onchange="readAttachImage(this,"AssimgBioData");" class="hidden"><img src="utility/img/no_image.png" id="AssimgBioData"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData1" id="txtAssImage'+numRows+'" onclick="openUpload("txtAssImage'+numRows+'");" class="btn-upload" value="Upload"><input type="hidden" name="AssimagePath" id="AssimagePath"></div></div></div><a href="#" class="remove_field" style="margin-left:600px;">Remove Associate</a></div></div></div>'); 
        numRows++;
        }    
    });

    $('#div-addMore').on("click",".remove_field", function(e){ //user click on remove text links
        e.preventDefault(); 
        $(this).parent('div').remove(); 
        numRows--;
    });

    $("#txtCPaidFees").keyup(function(){
        // alert("hi");
        var totalB = 0;
        var total = $("#txtCTotalFees").val();
        var paid = $("#txtCPaidFees").val();
         totalB = total - paid;
        $('#txtCBalance').val(totalB);

    });


           $("#CdataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_course\" data-creg_id=\"" + row.creg_id + "\" data-creg_reg_id=\"" + row.creg_reg_id + "\" data-creg_student_fullname=\"" + row.creg_student_fullname + "\" data-creg_stu_email=\"" + row.creg_stu_email + "\" data-creg_stu_photo=\"" + row.creg_stu_photo + "\" data-creg_stu_phone_no=\"" + row.creg_stu_phone_no + "\" data-creg_occupation=\"" + row.creg_occupation + "\" data-creg_collage_name=\"" + row.creg_collage_name + "\" data-creg_department=\"" + row.creg_department + "\"data-creg_semester=\"" + row.creg_semester + "\" data-creg_working_details=\"" + row.creg_working_details + "\" data-creg_course_name=\"" + row.creg_course_name + "\" data-creg_duration=\"" + row.creg_duration + "\" data-creg_reg_date=\"" + row.creg_reg_date + "\" data-creg_total_fees=\"" + row.creg_total_fees + "\" data-creg_fees_paid=\"" + row.creg_fees_paid + "\" data-creg_fees_bal=\"" + row.creg_fees_bal + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-creg_id=\"" + row.creg_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               },
               "image1": function(column, row) {
                    if (row.creg_stu_photo != "") {
                        return '<img height="60" width="60" src="' + row.creg_stu_photo + '"';
                        }
             }
           }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit_course").click(function (e) {
                 $('#edit_id').val($(this).data("creg_id"));

                 $('#txtCFullName1').val($(this).data("creg_student_fullname"));
                 $('#txtCEmail1').val($(this).data("creg_stu_email"));
                 $('#txtCMobile1').val($(this).data("creg_stu_phone_no"));
                 $('#selOccupation1').val($(this).data("creg_occupation"));
                 $('#proId1').val($(this).data("creg_course_name"));
                 $('#txtCDuration1').val($(this).data("creg_duration"));
                 $('#txtCRegDate1').val($(this).data("creg_reg_date"));
                 // $('#txtCTotalFees1').val($(this).data("creg_total_fees"));
                 // alert($('#txtCTotalFees1').val());
                 $('#CimagePath1').val($(this).data("creg_stu_photo"));
                 document.getElementById("CimgBioData1").src = $(this).data("creg_stu_photo");
                 $('#edit_course_model').modal('show');

                     var formData = new FormData();

                        formData.append("inputVal", $(this).data("creg_id"));
                    // alert($(this).data("creg_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_course_data/post/registration') }}",
                            method: 'post',
                            data: {
                              formData
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {

                              // alert(response);
                              var key = "hrAdlecumdPEQz02lnEtApMvbrG64GLOI9gUatH/UHQ=";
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
                              var lclObj = JSON.parse(strImgSrc);
                            $("input[type=checkbox]").prop('checked',false);
                            var count = 0;
                             for(var i = 0; i < lclObj.length; i++) {

                              if($("#selOccupation1").val() == "Student"){
                                $("#div-student1").show();
                                $("#div-working1").hide();
                                $("#selCollage1").val(lclObj[i].creg_collage_name);
                                $("#selDepartment1").val(lclObj[i].creg_department);$("#selSem1").val(lclObj[i].creg_semester);
                              } else{
                                $("#div-student1").hide();
                                $("#div-working1").show();
                                $("#txtWorkDetails1").val(lclObj[i].creg_working_details);
                              }

                               var lclCourse = $('#proId1').val();
                                var array = lclCourse.split(",");

                                $.each(array,function(i) {
                                  // alert(array[i]);
                                $("input[type=checkbox][value='"+array[i]+"']").prop('checked',true);
                                });
                              
                                $("#txtCTotalFees1").val(lclObj[i].creg_total_fees);
                                $("#txtCPaidFees1").val(lclObj[i].creg_fees_paid);
                                $("#txtCBalance1").val(lclObj[i].creg_fees_bal);
                              }
                           }
   
                        });
               });

               $(".command-delete").click(function() {
                  var lclConfirm = confirm('Are you sure, you want to delete?');
    
                    if(lclConfirm) {
                        $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('delete/post/registration', {

                            id: $(this).data("row-creg_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#CdataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful.');
                        location.reload();

                    }
                });

             });


            $("#command-add-course").click(function() {
                refreshAdd(); 
                $('#add_course_model').modal('show');
            });

            $("#command-add-int").click(function() {
                refreshAdd(); 
                $('#add_int_model').modal('show');
            });
            
            $("#command-add-pro").click(function() {
                refreshAdd(); 
                $('#add_pro_model').modal('show');
            });

            $("#command-add-ws").click(function() {
                refreshAdd(); 
                $('#add_ws_model').modal('show');
            });

              $('#div-course').show();
              $('#div-internship').hide();
              $('#div-project').hide();
              $('#div-workshop').hide();


            $("#btn_course").click(function() {
              $('#div-course').show();
              $('#div-internship').hide();
              $('#div-project').hide();
              $('#div-workshop').hide();             
            });

            $("#btn_int").click(function() {
              $('#div-course').hide();
              $('#div-internship').show();
              $('#div-project').hide();
              $('#div-workshop').hide();
              
            });

            $("#btn_pro").click(function() {
              $('#div-course').hide();
              $('#div-internship').hide();
              $('#div-project').show();
              $('#div-workshop').hide();
              
            });

            $("#btn_ws").click(function() {
              $('#div-course').hide();
              $('#div-internship').hide();
              $('#div-project').hide();
              $('#div-workshop').show();
              
            });

              $('#table-course').show();
              $('#table-internship').hide();
              $('#table-project').hide();
              $('#table-workshop').hide();

            $("#btn_course").click(function() {
              $('#table-course').show();
              $('#table-internship').hide();
              $('#table-project').hide();
              $('#table-workshop').hide();
              
            });

            $("#btn_int").click(function() {
              $('#table-course').hide();
              $('#table-internship').show();
              $('#table-project').hide();
              $('#table-workshop').hide();
              
            });

            $("#btn_pro").click(function() {
              $('#table-course').hide();
              $('#table-internship').hide();
              $('#table-project').show();
              $('#table-workshop').hide();
              
            });

            $("#btn_ws").click(function() {
              $('#table-course').hide();
              $('#table-internship').hide();
              $('#table-project').hide();
              $('#table-workshop').show();
              
            });

            $("#btn_pay_course").click(function() {
               $('#course_payment_model').modal('show');
            });

            $("#btn_his_course").click(function() {
              $('#course_history_model').modal('show');
            });

            $("#btn_pay_int").click(function() {
               $('#int_payment_model').modal('show');
            });

            $("#btn_his_int").click(function() {
              $('#int_history_model').modal('show');
            });

            $("#btn_pay_pro").click(function() {
               $('#pro_payment_model').modal('show');
            });

            $("#btn_his_pro").click(function() {
              $('#pro_history_model').modal('show');
            });

            $("#btn_pay_ws").click(function() {
               $('#ws_payment_model').modal('show');
            });

            $("#btn_his_ws").click(function() {
              $('#ws_history_model').modal('show');
            });

            $('#div-student').hide();
            $('#div-working').hide();


            $("#btn_add_course").click(function() {
              $("#proId").val('');
              $("#checkboxes input:checked").each(function() {
                // alert( $(this).attr('value'));
                $("#proId").val($("#proId").val()+ $(this).attr('value')+ ",");
                });

        
              if( $('#txtCFullName').val().trim().length <=0 ){
                  alert("Please Enter FullName.");
                  $('#txtCFullName').focus();
                  return false;
              } 

              if( $('#txtCEmail').val().trim().length <=0 ){
                  alert("Please Enter Email Id.");
                  $('#txtCEmail').focus();
                  return false;
              }

              if( $('#txtCMobile').val().trim().length <=0 ){
                  alert("Please Enter Mobile No.");
                  $('#txtCMobile').focus();
                  return false;
              } 

              if( $('#selOccupation').val() == ""){
                  alert("Please Select Current Occupation.");
                  $('#selOccupation').focus();
                  return false;
              } 

              if( $('#txtCImage').val() == ""){
                  alert("Please Select Image.");
                  $('#txtCImage').focus();
                  return false;
              } 

              // if( $('#selCourse').val() == ""){
              //     alert("Please Enter Course Name.");
              //     $('#selCourse').focus();
              //     return false;
              // } 

              if( $('#txtCDuration').val().trim().length <=0 ){
                  alert("Please Enter Course Duration.");
                  $('#txtCDuration').focus();
                  return false;
              } 

              if( $('#txtCRegDate').val().trim().length <=0 ){
                  alert("Please Enter Course Reg Date.");
                  $('#txtCRegDate').focus();
                  return false;
              } 
                ajaxAction("add");
            });

            $("#btn_edit_course").click(function() {
                $("#proId1").val('');
              $("#checkboxes1 input:checked").each(function() {
                // alert( $(this).attr('value'));
                $("#proId1").val($("#proId1").val()+ $(this).attr('value')+ ",");
                });
        
              if( $('#txtCFullName1').val().trim().length <=0 ){
                  alert("Please Enter FullName.");
                  $('#txtCFullName1').focus();
                  return false;
              } 

              if( $('#txtCEmail1').val().trim().length <=0 ){
                  alert("Please Enter Email Id.");
                  $('#txtCEmail1').focus();
                  return false;
              }

              if( $('#txtCMobile1').val().trim().length <=0 ){
                  alert("Please Enter Mobile No.");
                  $('#txtCMobile1').focus();
                  return false;
              } 

              if( $('#selOccupation').val() == ""){
                  alert("Please Select Current Occupation.");
                  $('#selOccupation').focus();
                  return false;
              } 

              if( $('#selCourse1').val() == ""){
                  alert("Please Select Course Name.");
                  $('#selCourse1').focus();
                  return false;
              } 

              if( $('#txtCDuration1').val().trim().length <=0 ){
                  alert("Please Enter Course Duration.");
                  $('#txtCDuration1').focus();
                  return false;
              } 

              if( $('#txtCRegDate1').val().trim().length <=0 ){
                  alert("Please Enter Course Reg Date.");
                  $('#txtCRegDate1').focus();
                  return false;
              } 

              if( $("#CimgBioData1").attr('src') == "utility/img/no_image.png") {
                    alert("Please Select Image");
                    $("#CimgBioData1").focus();
                    return false;
              }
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

               var lclImage1 = document.getElementById("txtCImage");

                var lclImage2 = lclImage1.files[0];
                var formData = new FormData();
                formData.append("image", lclImage2);
                formData.append("action", action);

               formData.append("txtCFullName", $('#txtCFullName').val());
               formData.append("txtCEmail", $('#txtCEmail').val());
               formData.append("txtCMobile", $('#txtCMobile').val());
               formData.append("selOccupation", $('#selOccupation').val());
               formData.append("selCollage", $('#selCollage').val());
               formData.append("selDepartment", $('#selDepartment').val());
               formData.append("selSem", $('#selSem').val());
               formData.append("txtWorkDetails", $('#txtWorkDetails').val());
               formData.append("proId", $('#proId').val());
               formData.append("txtCDuration", $('#txtCDuration').val());
               formData.append("txtCRegDate", $('#txtCRegDate').val());
               formData.append("txtCTotalFees", $('#txtCTotalFees').val());
               formData.append("txtCPaidFees", $('#txtCPaidFees').val());
               formData.append("txtCBalance", $('#txtCBalance').val());

               $.ajax({
                  url: "{{ url('/insert/post/registration') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        location.reload();
                        $("#CdataRecord").bootgrid('reload');
                        $('#add_course_model').modal('hide');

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
              if($("#txtCImage1").val() != ""){
                 var lclImage1 = document.getElementById("txtCImage1");
                 var lclImage2 = lclImage1.files[0];
                formData.append("image1", lclImage2);
                $("#CimagePath1").val(''); 
              } 
    
                formData.append("CimagePath1", $("#CimagePath1").val());
                formData.append("action", action);
                formData.append("edit_id", $("#edit_id").val());


               formData.append("txtCFullName1", $('#txtCFullName1').val());
               formData.append("txtCEmail1", $('#txtCEmail1').val());
               formData.append("txtCMobile1", $('#txtCMobile1').val());
               formData.append("selOccupation1", $('#selOccupation1').val());
               formData.append("selCollage1", $('#selCollage1').val());
               formData.append("selDepartment1", $('#selDepartment1').val());
               formData.append("selSem1", $('#selSem1').val());
               formData.append("txtWorkDetails1", $('#txtWorkDetails1').val());
               formData.append("proId1", $('#proId1').val());
               formData.append("txtCDuration1", $('#txtCDuration1').val());
               formData.append("txtCRegDate1", $('#txtCRegDate1').val());
               formData.append("txtCTotalFees1", $('#txtCTotalFees1').val());
               formData.append("txtCPaidFees1", $('#txtCPaidFees1').val());
               formData.append("txtCBalance1", $('#txtCBalance1').val());
                // formData.append("creg_id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/registration') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      location.reload();
                      $('#edit_course_model').modal('hide');
                     
                  }
              });
             }
            }

        function refreshAdd() {

          $("#txtCFullName").val(""); 
          $("#txtCEmail").val("");     
          $("#txtCMobile").val("");     
          $("#selOccupation").val("");     
          $("#selCollage").val("");     
          $("#selDepartment").val("");     
          $("#selSem").val("");     
          $("#txtWorkDetails").val("");     
          $("#selCourse").val("");
          $("#txtCDuration").val("");     
          $("#txtCRegDate").val("");     
          $("#txtCTotalFees").val("");     
          $("#txtCPaidFees").val("");     
          $("#txtCBalance").val("");     
          $("#txtCFullName").val("");     

        }
      </script>

</head>
<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">

 @include('layouts.admin_nav')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Registration 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Registration</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header" id="">
              <button type="button" id="btn_course" class="btn btn-primary">Course Registration</button>
              <button type="button" id="btn_int" class="btn btn-primary">Internship Registration</button>
              <button type="button" id="btn_pro" class="btn btn-primary">Project Registration</button>
              <button type="button" id="btn_ws" class="btn btn-primary">Workshop Registration</button>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

<div id="div-course" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-course" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Course</button></div>

<div id="div-internship" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-int" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Internship</button></div>

<div id="div-project" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-pro" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Project</button></div>

<div id="div-workshop" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-ws" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Workshop</button></div>
                  <div id="table-course" class="well clearfix table-responsive" >
                  
                        <table id="CdataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="creg_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="creg_reg_id">Registration Id</th>
                              <th data-column-id="creg_student_fullname">Student Name</th>
                              <th data-column-id="creg_stu_email">Email Id</th>
                              <th data-column-id="creg_stu_photo" data-formatter="image1">Photo</th>
                              <th data-column-id="creg_stu_phone_no">Mobile No</th>
                              <th data-column-id="creg_occupation">Occupation</th>
                              <th data-column-id="creg_course_name">Course Name</th>
                              <th data-column-id="creg_duration">Duration</th>
                              <th data-column-id="creg_reg_date">Registration Date</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->creg_id}}</td>
                                   <td>{{$details->creg_reg_id}}</td>
                                   <td>{{$details->creg_student_fullname}}</td>
                                   <td>{{$details->creg_stu_email}}</td>
                                   <td>{{$details->creg_stu_photo}}</td>
                                   <td>{{$details->creg_stu_phone_no}}</td>
                                   <td>{{$details->creg_occupation}}</td>
                                   <td>{{$details->creg_course_name}}</td>
                                   <td>{{$details->creg_duration}}</td>
                                   <td>{{$details->creg_reg_date}}</td>

                                </tr>
                                @endforeach
                        </tbody>    
                        </table>
                 </div>

                <div id="table-internship" class="well clearfix table-responsive">
                  
                        <table id="IdataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="cr_id">Internship </th>
                            </tr>
                          </thead>  
                        </table>
                 </div>

                  <div id="table-project" class="well clearfix table-responsive" >
                  
                        <table id="PdataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="">Project </th>
                            </tr>
                          </thead>      
                        </table>
                 </div>

                  <div id="table-workshop" class="well clearfix table-responsive" >
                  
                        <table id="WdataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="">Workshop </th>
                            </tr>
                          </thead>      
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

<div id="add_course_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Course Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

          <div class="container">
          <div class="center">
            <div class="name">
              <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtCFullName" name="txtCFullName" autofocus></div><br><br>
            <div class="email">
              <label class="control-label">Email Id:*</label>
              <input type="text" class="form-control" id="txtCEmail" name="txtCEmail" autofocus>
            </div>
          </div>
            <div class="photo"><div class="col-sm-3">
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CimgBioData', 1)"></i>
                          <input type='file' name="txtCImage" id="txtCImage" onchange="readAttachImage(this,'CimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="CimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CimgBioData" onclick="openUpload('txtCImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="CimagePath" id="CimagePath">
                      </div>
                  </div>
                </div>
          </div>


                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtCMobile" name="txtCMobile" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Occupation:*</label>
                  <select class="form-control" id="selOccupation" name="selOccupation"  autofocus>
                      <option value="" disabled="disabled" selected="selected">Select Occupation:</option>
                      <option value="Student">Student</option>
                      <option value="Working">Working</option>
                    </select>
                  </div>
                </div>
              </div>

                <div class="row" id="div-student">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label class="control-label">Collage Name:*</label>
                  <select class="form-control" id="selCollage" name="selCollage" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Department/Branch:*</label>
                  <select class="form-control" id="selDepartment" name="selDepartment" autofocus>
                      <option value="">Select Department:</option>
                      @foreach($lclDepartment as $dept)
                           <option value="{{ $dept->de_department_name}}">{{ $dept->de_department_name }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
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
                </div>
              </div>

               <div class="form-group col-sm-12" id="div-working">
                  <label for="name" class="control-label">Working Details *</label>
                  <textarea name="txtWorkDetails" id="txtWorkDetails" class="form-control" autofocus></textarea> 
                 </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label class="control-label">Course Name:*</label>
                  <div class="selectBox form-group" onclick="showCheckboxes()">
                  <select class="form-control">
                    <option value="">Select Course</option>
                    </select>
                      </div>
                      <div id="checkboxes">
                        <br>
                        @foreach($lclCourse as $course)

                         <label id="{{$course->cr_course_name}}"><input type="checkbox" value='{{$course->cr_course_name}}'>
                         {{$course->cr_course_name}}</label>
                           <br>  
                        @endforeach
                      </div>
                      <input type="hidden" name="proId" id="proId">
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Duration:*</label>
                  <input type="text" class="form-control" id="txtCDuration" name="txtCDuration" placeholder="Duration In Weeks">
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Registartion Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCRegDate" name="txtCRegDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>
                </div>
                </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Total Fees:*</label>
                  <input type="text" class="form-control" id="txtCTotalFees" name="txtCTotalFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Paid Fees:*</label>
                  <input type="text" class="form-control" id="txtCPaidFees" name="txtCPaidFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Balance:</label>
                  <input type="text" class="form-control" id="txtCBalance" name="txtCBalance">
                  </div>
                  </div>
                 </div>

                <div class="form-group col-sm-12">
                  <button type="button" id="btn_pay_course" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_his_course" class="btn btn-primary">Payment History</button>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                  <button type="button" id="btn_print_course" class="btn btn-primary">Print</button>
                  <button type="button" id="btn_add_course" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="add_int_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Internship Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

          <div class="container">
          <div class="center">
            <div class="name">
              <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtIFullName" name="txtIFullName" autofocus></div><br><br>
            <div class="email">
              <label class="control-label">Email Id:*</label>
              <input type="text" class="form-control" id="txtIEmail" name="txtIEmail" autofocus>
            </div>
          </div>
            <div class="photo"><div class="col-sm-3">
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IimgBioData', 1)"></i>
                          <input type='file' name="txtIImage" id="txtIImage" onchange="readAttachImage(this,'IimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="IimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IimgBioData" onclick="openUpload('txtIImage');" class="btn-upload" value="Upload">
                         <!--  <input type="hidden" name="imagePath1" id="imagePath1"> -->
                      </div>
                  </div>
                </div>
          </div>

                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtIMobile" name="txtIMobile" autofocus onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Field Name:*</label>
                  <select class="form-control" id="selField" name="selField" autofocus>
                      <option value="">Select Field:</option>
                      <option value="Python">Python</option>

                    </select>
                  </div>
                </div>
              </div>


                  <div class="form-group col-sm-12">
                  <label for="name" class="control-label">Internship Plan *</label>
                  <textarea name="txtIntPlan" id="txtIntPlan" class="form-control" autofocus></textarea> 
                 </div>

                <div class="row">
                <div class="col-sm-12">
                 <div class="form-group col-sm-6">
                  <label class="control-label">Duration:*</label>
                  <input type="text" class="form-control" id="txtIDuration" name="txtIDuration">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Reg Date:*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIRegDate" name="txtIRegDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>
                </div>
                 </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Total Fees:*</label>
                  <input type="text" class="form-control" id="txtITotalFees" name="txtITotalFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Paid Fees:*</label>
                  <input type="text" class="form-control" id="txtIPaidFees" name="txtIPaidFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Balance:</label>
                  <input type="text" class="form-control" id="txtIBalance" name="txtIBalance">
                  </div>
                  </div>
                 </div>

                 <div class="form-group col-sm-12">
                  <button type="button" id="btn_pay_int" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_his_int" class="btn btn-primary">Payment History</button>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                  <button type="button" id="btn_print_int" class="btn btn-primary">Print</button>
                  <button type="button" id="btn_add_intenship" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="add_pro_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Project Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group">
                  <h4><b>Project Leader</b></h4>
                </div>

                  <!-- <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-6">
                    <label class="control-label">First Name:*</label>
                    <input type="text" class="form-control" id="txtLedFname" name="txtLedFname" autofocus>
                    <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Last Name:*</label>
                  <input type="text" class="form-control" id="txtLedLname" name="txtLedLname" autofocus>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                </div>
              </div> -->

          <div class="container">
          <div class="center">
            <div class="name">
              <label class="control-label">Full Name:*</label>
              <input type="text" class="form-control" id="txtLedFullname" name="txtLedFullname" autofocus>
            </div>
            <div class="email">
              <label class="control-label">Email:*</label>
              <input type="text" class="form-control" id="txtLedEmail" name="txtLedEmail" autofocus>
            </div>
            <div class="mobile">
              <label class="control-label">Mobile No:*</label>
              <input type="text" class="form-control" id="txtLedMobile" name="txtLedMobile" autofocus>
            </div>
          </div>
            <div class="photo">
              <div class="col-sm-3">
                <label class="control-label">Upload Image</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('LimgBioData', 1)"></i>
                          <input type='file' name="txtLedImage" id="txtLedImage" onchange="readAttachImage(this,'LimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="LimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="LimgBioData" onclick="openUpload('txtLedImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="imagePath1" id="imagePath1">
                      </div>
                  </div>
                </div>
          </div>
 
                <div class="row">
                <div class="form-group col-xs-12">
                  <h4><b>Project Associate</b></h4>
                </div>
              </div>

                <button type="button" id="btn_asso" class="glyphicon glyphicon-plus-sign" >Add</button>

                <div id="div-addMore">

                </div>

                  <br>
                  <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-6">
                    <label class="control-label">Department/Branch:*</label>
                    <input type="text" class="form-control" id="txtPDept" name="txtPDept" autofocus>
                    <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Semester:*</label>
                  <input type="text" class="form-control" id="txtPSem" name="txtPSem" autofocus>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                </div>
              </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Project Title:*</label>
                  <input type="text" class="form-control" id="txtProTitle" name="txtProTitle" autofocus>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>

                   <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Registration Date*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtProRegDate" name="txtProRegDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>
                  </div>
                </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Total Fees:*</label>
                    <input type="text" class="form-control" id="txtPTotalFees" name="txtPTotalFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtPPaidFees" name="txtPPaidFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtPBalance" name="txtPBalance" onkeypress="return isNumber(event);">
                  </div>
                  </div>
                </div>

                 <div class="form-group col-sm-12">
                    <button type="button" id="btn_pay_pro" class="btn btn-primary">Pay</button>
                    <button type="button" id="btn_his_pro" class="btn btn-primary">Payment History</button>
                </div> 

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_print_pro" class="btn btn-primary">Print</button>
                    <button type="button" id="btn_add_pro" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="add_ws_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Workshop Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group col-sm-12">
                  <label class="control-label">Workshop Title:*</label>
                  <input type="text" class="form-control" id="txtWsTitle" name="txtWsTitle" autofocus>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                </div>

                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Collage Name:*</label>
                  <select class="form-control" id="selWClgName" name="selWClgName" autofocus>
                      <option value="">Select Collage:</option>
                      <!-- <option value="Python">Python</option> -->

                    </select>
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Collage Address:*</label>
                  <textarea class="form-control" id="txtClgAddress" name="txtClgAddress" autofocus></textarea>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                </div>
              </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label class="control-label">Contact Person Name:*</label>
                    <input type="text" class="form-control" id="txtConPerName" name="txtConPerName" autofocus>
                    <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label">Email Id:*</label>
                    <input type="text" class="form-control" id="txtConEmail" name="txtConEmail" autofocus>
                    <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group col-sm-4">
                   <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtConMobile" name="txtConMobile" autofocus onkeypress="return isNumber(event);">
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                </div>
              </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop Start Date:*</label>
                   <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWStartDate" name="txtWStartDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                   <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                  
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop End Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWStartDate" name="txtWStartDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                  </div>
                </div>

                 <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop Conducting Days:*</label>
                   <input type="text" class="form-control" id="txtWDays" name="txtWDays" autofocus>
                   <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>

                  <div class="form-group col-sm-6">
                   <label class="control-label">No of Students:*</label>
                   <input type="text" class="form-control" id="txtWStudent" name="txtWStudent" autofocus>
                   <span id="spanCourseName">Please Fill the Required Field *</span>
                  </div>
                  </div>
                </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Total Fees:*</label>
                    <input type="text" class="form-control" id="txtWTotalFees" name="txtWTotalFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtWPaidFees" name="txtWPaidFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtWBalance" name="txtWBalance">
                  </div>
                  </div>
                </div>

                 <div class="form-group col-sm-12">
                    <button type="button" id="btn_pay_ws" class="btn btn-primary">Pay</button>
                    <button type="button" id="btn_his_ws" class="btn btn-primary">Payment History</button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_print_ws" class="btn btn-primary">Print</button>
                    <button type="button" id="btn_add_ws" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="edit_course_model" class="modal fade">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Course Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="container">
          <div class="center">
            <div class="name">
              <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtCFullName1" name="txtCFullName1" autofocus></div><br><br>
            <div class="email">
              <label class="control-label">Email Id:*</label>
              <input type="text" class="form-control" id="txtCEmail1" name="txtCEmail1" autofocus>
            </div>
          </div>
            <div class="photo"><div class="col-sm-3">
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CimgBioData1', 1)"></i>
                          <input type='file' name="txtCImage1" id="txtCImage1" onchange="readAttachImage(this,'CimgBioData1');" class="hidden">
                          <img src="utility/img/no_image.png" id="CimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CimgBioData1" onclick="openUpload('txtCImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="CimagePath1" id="CimagePath1">
                      </div>
                  </div>
                </div>
          </div>


                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtCMobile1" name="txtCMobile1" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Occupation:*</label>
                  <select class="form-control" id="selOccupation1" name="selOccupation1"  autofocus>
                      <option value="" disabled="disabled" selected="selected">Select Occupation:</option>
                      <option value="Student">Student</option>
                      <option value="Working">Working</option>
                    </select>
                  </div>
                </div>
              </div>

                <div class="row" id="div-student1">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label class="control-label">Collage Name:*</label>
                  <select class="form-control" id="selCollage1" name="selCollage1" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Department/Branch:*</label>
                  <select class="form-control" id="selDepartment1" name="selDepartment1" autofocus>
                      <option value="">Select Department:</option>
                      @foreach($lclDepartment as $dept)
                           <option value="{{ $dept->de_department_name}}">{{ $dept->de_department_name }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Semester:*</label>
                  <select class="form-control" id="selSem1" name="selSem1" autofocus>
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
                </div>
              </div>

               <div class="form-group col-sm-12" id="div-working1">
                  <label for="name" class="control-label">Working Details *</label>
                  <textarea name="txtWorkDetails1" id="txtWorkDetails1" class="form-control" autofocus></textarea> 
                 </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label class="control-label">Course Name:*</label>
                  <div class="selectBox form-group" onclick="showCheckboxes1()">
                  <select class="form-control">
                    <!-- <option value="">Select Course</option> -->
                    </select>
                      </div>
                      <div id="checkboxes1" tabindex="1">
                       @foreach($lclCourse as $course)
                       <input type="checkbox" id="selCourse1" value="{{$course->cr_course_name}}">
                       <span>{{$course->cr_course_name}}</span>
                         <br>  
                        @endforeach
                      </div>
                      <input type="hidden" name="proId1" id="proId1">
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Duration:*</label>
                  <input type="text" class="form-control" id="txtCDuration1" name="txtCDuration1">
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Registartion Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCRegDate1" name="txtCRegDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>
                </div>
                </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Total Fees:*</label>
                  <input type="text" class="form-control" id="txtCTotalFees1" name="txtCTotalFees1" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Paid Fees:*</label>
                  <input type="text" class="form-control" id="txtCPaidFees1" name="txtCPaidFees1" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Balance:</label>
                  <input type="text" class="form-control" id="txtCBalance1" name="txtCBalance1">
                  </div>
                  </div>
                 </div>

                <div class="form-group col-sm-12">
                  <button type="button" id="btn_pay_course" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_his_course" class="btn btn-primary">Payment History</button>
                </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit_course" class="btn btn-primary" value="clear">Update</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="course_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group">
                  <label class="control-label">Payment Mode:*</label>
                 
                  <select class="form-control" id="selCPayMode" name="selCPayMode" autofocus>
                      <option value="">Select Payment Mode:</option>
                      <option value="Gpay">Gpay</option>
                      <option value="Bank Trasfer">Bank Trasfer</option>
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtCTranId" name="txtCTranId" autofocus>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCPayDate" name="txtCPayDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtCPayAmount" name="txtCPayAmount" autofocus>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CPimgBioData', 1)"></i>
                          <input type='file' name="txtCPayImage" id="txtCPayImage" onchange="readAttachImage(this,'CPimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="CPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CPimgBioData" onclick="openUpload('txtCPayImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="imagePath1" id="imagePath1">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_pay_course" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="course_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>

            <div id="table-course_his" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="40%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="">Payment Mode </th>
                              <th data-column-id="">Payment Date </th>
                              <th data-column-id="">Image</th>
                              <th data-column-id="">Transaction Id</th>
                              <th data-column-id="">Amount</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                            
                          </thead>
                        </table>
                 </div>
          <!--  <div >  
                <table class="table table-condensed table-hover table-striped" width="50%" cellspacing="0" data-toggle="bootgrid" id="tblChistory">  
                    <tr>  
                        <th>Sl No</th> 
                        <th>Mode of Payment </th>  
                        <th>Payment Date </th>  
                        <th>Transaction Id</th>  
                        <th>Amount</th>  
                        <th>Image</th>   
                    </tr>  
                    <tr>
                      <td>1</td>
                      <td>abc</td>
                    </tr>
              
                </table>  
            </div>  -->
    </div>
</div>
</div>

<div id="int_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group">
                  <label class="control-label">Payment Mode:*</label>
                  <select class="form-control" id="selIPayMode" name="selIPayMode" autofocus>
                      <option value="">Select Payment Mode:</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                    </select>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtITranId" name="txtITranId" autofocus>
                  <span id="spanCourseName1">Please Fill the Required Field *</span>
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIPayDate" name="txtIPayDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtIPayAmount" name="txtIPayAmount" autofocus>
                  <span id="spanCourseName1">Please Fill the Required Field *</span>
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IPimgBioData', 1)"></i>
                          <input type='file' name="txtIPayImage" id="txtIPayImage" onchange="readAttachImage(this,'IPimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="IPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IPimgBioData" onclick="openUpload('txtIPayImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="imagePath1" id="imagePath1">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_pay_int" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="int_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                 <div id="table-course_his" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="40%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="">Payment Mode </th>
                              <th data-column-id="">Payment Date </th>
                              <th data-column-id="">Image</th>
                              <th data-column-id="">Transaction Id</th>
                              <th data-column-id="">Amount</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                            <tr>
                              <td>1</td>
                              <td>abc</td>
                            </tr>
                            <tr>
                              <td>1</td>
                              <td>abc</td>
                            </tr>
                          </thead>
                        </table>
                 </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_his_int" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="pro_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group">
                  <label class="control-label">Payment Mode:*</label>
                  <select class="form-control" id="selPPayMode" name="selPPayMode" autofocus>
                      <option value="">Select Payment Mode:</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                    </select>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtPTranId" name="txtPTranId" autofocus>
                  <span id="spanCourseName1">Please Fill the Required Field *</span>
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtPPayDate" name="txtPPayDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtPPayAmount" name="txtPPayAmount" autofocus>
                  <span id="spanCourseName1">Please Fill the Required Field *</span>
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('PPimgBioData', 1)"></i>
                          <input type='file' name="txtPPayImage" id="txtPPayImage" onchange="readAttachImage(this,'PPimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="PPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="PPimgBioData" onclick="openUpload('txtPPayImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="imagePath1" id="imagePath1">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_pay_pro" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="pro_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                 <div id="table-course_his" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="40%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="">Payment Mode </th>
                              <th data-column-id="">Payment Date </th>
                              <th data-column-id="">Image</th>
                              <th data-column-id="">Transaction Id</th>
                              <th data-column-id="">Amount</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                            <tr>
                              <td>1</td>
                              <td>abc</td>
                            </tr>
                            <tr>
                              <td>1</td>
                              <td>abc</td>
                            </tr>
                          </thead>
                        </table>
                 </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_his_pro" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="ws_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group">
                  <label class="control-label">Payment Mode:*</label>
                  <select class="form-control" id="selWPayMode" name="selWPayMode" autofocus>
                      <option value="">Select Payment Mode:</option>
                      <option value="1">1</option>
                      <option value="2">2</option>
                    </select>
                  <span id="spanCourseName">Please Fill the Required Field *</span>
                </div>

                 <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtWTranId" name="txtWTranId" autofocus>
                  <span id="spanCourseName1">Please Fill the Required Field *</span>
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWPayDate" name="txtWPayDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtWPayAmount" name="txtWPayAmount" autofocus>
                  <span id="spanCourseName1">Please Fill the Required Field *</span>
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('WPimgBioData', 1)"></i>
                          <input type='file' name="txtWPayImage" id="txtWPayImage" onchange="readAttachImage(this,'WPimgBioData');" class="hidden">
                          <img src="utility/img/no_image.png" id="WPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="WPimgBioData" onclick="openUpload('txtWPayImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="imagePath1" id="imagePath1">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_pay_ws" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="ws_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                 <div id="table-course_his" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="40%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="cr_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="">Payment Mode </th>
                              <th data-column-id="">Payment Date </th>
                              <th data-column-id="">Image</th>
                              <th data-column-id="">Transaction Id</th>
                              <th data-column-id="">Amount</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                            <tr>
                              <td>1</td>
                              <td>abc</td>
                            </tr>
                            <tr>
                              <td>1</td>
                              <td>abc</td>
                            </tr>
                          </thead>
                        </table>
                 </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_his_ws" class="btn btn-primary">Save</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>
</body>
</html>