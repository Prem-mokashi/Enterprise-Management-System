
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
  <title>REGISTRATION | ADMIN REPORT REGISTRATION </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">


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
  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
  <!-- <script src="{{ URL::asset('/js/app.min.js') }}"></script> -->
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
    var numRows1 = 1;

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

  function encodeImageFileAsURL1(element) {
  var file = element.files[0];
  var reader = new FileReader();
   reader.onloadend = function() {
          var url = reader.result;
          // console.log(url);
            var lclNewNumRows = numRows1 - 1;
            // alert(lclNewNumRows);

            $('#AssimgBioData1'+ lclNewNumRows).attr('src', url);

            $('#txtImageURL1'+lclNewNumRows).val(url);
          
          // console.log(url);

        }
  reader.readAsDataURL(file);
}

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

    $('#txtCPayDate1').datepicker({
      format: "yyyy-mm-dd",
      autoclose: true
    });

    $("#mainDiv").hide();
    $("#divSchoolList").hide();
    $("#divCourseReg").hide();
    $("#divInternshipReg").hide();
    $("#divProjectReg").hide();
    $("#divWorkshopReg").hide();
    $("#divSchoolListOccupation").hide();
    $("#divShowStatus").hide();


    $("#txtRegId").keyup(function() {

      if($("#selRegistration").val() == "") {
        alert("Please Select Registration Type");
        $("#txtRegId").val('');
        return false;
      }
     
      $("#txtFromDate").val('');
      $("#txtToDate").val('');
      $("#selStatus").val('');

    });

// payment calculation
    $("#txtCPayAmount1").keyup(function () {

    if($("#selRegistration").val() == "1") {

      var lclPayAmount = $("#txtCPayAmount1").val();
      var lclTotalAmount = $("#txtCTotalFees1").val();
      var lclTotalPaid = $("#txtCEPaidFees1").val() == "" ? "0" : $("#txtCEPaidFees1").val();
      var lclBalance = $("#txtCBalance1").val();


      var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
      var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

      $("#txtCBalance1").val(lclTotalAmount1);

       if(lclPayAmount == "") {
        $("#txtCPaidFees1").val('0');
        $("#txtCBalance1").val(lclBalance);
        // alert(lclBalance);
      } else {
        $("#txtCPaidFees1").val(lclTotalPaidAmount);

      }

      if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
        alert("Please Check Entered Amount is Exceeding the Total Paid Amount");
        $("#txtCPaidFees1").val('0');
        $("#txtCPayAmount1").val('0');
        
      }

       } else if($("#selRegistration").val() == "2") {
          var lclPayAmount = $("#txtCPayAmount1").val();
          var lclTotalAmount = $("#txtITotalFees2").val();
          var lclTotalPaid = $("#txtIPaidFees2").val() == "" ? "0" : $("#txtIPaidFees2").val();
          var lclBalance = $("#txtIBalance2").val();

          var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

          $("#txtIBalance2").val(lclTotalAmount1);

           if(lclPayAmount == "") {
            $("#txtIPaidFees2").val('0');
            $("#txtIBalance2").val(lclBalance);
          } else {
            $("#txtIPaidFees2").val(lclTotalPaidAmount);

          }

          if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
            alert("Please Check Entered Amount is Exceeding the Total Pay Amount");
            $("#txtIPaidFees2").val('0');
            $("#txtCPayAmount1").val('0');
            
          }

       } else if($("#selRegistration").val() == "3") {

          var lclPayAmount = $("#txtCPayAmount1").val();
          var lclTotalAmount = $("#txtPTotalFees3").val();
          var lclTotalPaid = $("#txtPPaidFees3").val() == "" ? "0" : $("#txtPPaidFees3").val();
          var lclBalance = $("#txtPBalance3").val();

          var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);

          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

          $("#txtPBalance3").val(lclTotalAmount1);

           if(lclPayAmount == "") {
            $("#txtPPaidFees3").val('0');
            $("#txtPBalance3").val(lclBalance);

          } else {
            $("#txtPPaidFees3").val(lclTotalPaidAmount);

          }

          if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
            alert("Please Check Entered Amount is Exceeding the Total Amount");
            $("#txtPPaidFees3").val('0');
            $("#txtPayAmount3").val('0');
            
          }

           } else if($("#selRegistration").val() == "4") {

              var lclPayAmount = $("#txtCPayAmount1").val();
              var lclTotalAmount = $("#txtWTotalFees4").val();
              var lclTotalPaid = $("#txtWPaidFees4").val() == "" ? "0" : $("#txtWPaidFees4").val();
              var lclBalance = $("#txtWBalance4").val();

              var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
              var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

              $("#txtWBalance4").val(lclTotalAmount1);

               if(lclPayAmount == "") {
                $("#txtWPaidFees4").val('0');
                $("#txtWBalance4").val(lclBalance);
              } else {
                $("#txtWPaidFees4").val(lclTotalPaidAmount);

              }

              if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
                alert("Please Check Entered Amount is Exceeding the Total Pay Amount");
                $("#txtWPaidFees4").val('0');
                $("#txtCPayAmount1").val('0');
                
              }
           }

      });

     $("#btn_asso1").click(function () {
      if(numRows1 > 1) {
              // alert(numRows);
              var newNumRows1 = numRows1-1;
              if($("#txtAssoFullname1"+newNumRows1).val() == "" || $("#txtAssoEmail1"+newNumRows1).val() == "" || $("#txtAssoMobile1"+newNumRows1).val() == "") {
                alert("Please Fill All Fields for Associate");
                $("#txtAssoFullname1"+newNumRows1).focus();
                return false;
              }
              if( $('#txtAssoMobile1'+newNumRows1).val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number");
                  $('#txtAssoMobile1'+numRows1).focus();
                  return false;
              } 

              if( !validateEmail($('#txtAssoEmail1'+newNumRows1).val())){
                  alert("Please Enter Valid Email ID");
                  $('#txtAssoEmail1'+numRows1).focus();
                  return false;
              } 
            }
            

        $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td></tr></tbody>');
          numRows1++;
           
    });

      $('#div_new_expense1').on("click", ".remove_field", function(e) {
              //user click on remove text links
              e.preventDefault();
              
              var txtURL = $("#txtImageURL1").val();

              var tableRow = $(this).closest('tr');
              var firstCell = tableRow.find("td:eq(0)").text();
              $(this).closest("tr").remove();

              var res = txtURL.split("<>");
              var firstCell1 = firstCell - 1;
            
              res.splice(firstCell1, 1);
              $("#txtImageURL1").val(res);
          });

      $("#btn_add").click(function() {

        if($("#selRegistration").val() == "") {
          alert("Please Select Registration Type");
          $("#selRegistration").focus();
          return false;
        }

        ajaxMainSearch();

      });

      $("#btn_edit_course").click(function() {

        if( $('#txtCFullName1').val().trim().length <=0 ){
          alert("Please Enter FullName.");
          $('#txtCFullName1').focus();
          return false;
        } 

        if($('#txtCEmail1').val().trim().length <=0 ){
          alert("Please Enter Email Id.");
          $('#txtCEmail1').focus();
          return false;
        }

        if(!validateEmail($('#txtCEmail1').val()) ){
          alert("Please Enter Valid Email ID.");
          $('#txtCEmail1').focus();
          return false;
        }

        if($("#txtCMobile1").val() == "") {
          alert("Please enter Mobile Number");
          $("#txtCMobile1").focus();
          return false;
        }

        if($("#txtCMobile1").val().trim().length < 10) {
          alert("Please enter 10 Digits of Mobile Number");
          $("#txtCMobile1").focus();
          return false;
        }

        if( $('#selOccupation1').val() == ""){
          alert("Please Select Current Occupation.");
          $('#selOccupation1').focus();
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

        if( $('#selRegStatus1').val().trim().length <=0 ){
          alert("Please Select Registration Status.");
          $('#selRegStatus1').focus();
          return false;
        }
          ajaxCourseReg();
        
      });

       $("#btn_edit_internship").click(function() {

        if( $('#txtIFullName2').val().trim().length <=0 ){
          alert("Please Enter FullName.");
          $('#txtIFullName2').focus();
          return false;
        } 

        if( $('#txtIEmail2').val().trim().length <=0 ){
          alert("Please Enter Email Id.");
          $('#txtIEmail2').focus();
          return false;
        }

        if(!validateEmail($('#txtIEmail2').val()) ){
          alert("Please Enter Valid Email ID.");
          $('#txtIEmail2').focus();
          return false;
        }

        if( $('#txtIMobile2').val().trim().length <10 ){
          alert("Please Enter 10 digits of Mobile Number.");
          $('#txtIMobile2').focus();
          return false;
        } 
          ajaxInternshipReg();
      });

      $("#btn_edit_pro").click(function() {
        if( $('#txtLedFullname3').val().trim().length <=0 ){
          alert("Please Enter Project Leader FullName.");
          $('#txtLedFullname3').focus();
          return false;
        } 

        if( $('#txtLedEmail3').val().trim().length <=0 ){
          alert("Please Enter  Project Leader Email Id.");
          $('#txtLedEmail3').focus();
          return false;
        }

        if(!validateEmail($('#txtLedEmail3').val()) ){
          alert("Please Enter Valid Email ID.");
          $('#txtLedEmail3').focus();
          return false;
        }

        if( $('#txtLedMobile3').val().trim().length <10 ){
          alert("Please Enter 10 digits of Mobile Number");
          $('#txtLedMobile3').focus();
          return false;
        } 

        if( $('#selCollage3').val().trim().length <=0 ){
          alert("Please Enter Collage Name.");
          $('#selCollage3').focus();
          return false;
        } 

        if( $('#selDepartment3').val().trim().length <=0 ){
          alert("Please Enter Department Name.");
          $('#txtPADeartment3').focus();
          return false;
        } 

        if( $('#selSem3').val().trim().length <=0 ){
          alert("Please Enter Semester.");
          $('#selSem3').focus();
          return false;
        } 

        if( $('#txtProTitle3').val().trim().length <=0 ){
          alert("Please Enter Project Title.");
          $('#txtProTitle3').focus();
          return false;
        } 

        if( $('#txtProRegDate3').val().trim().length <=0 ){
          alert("Please Enter Project Registration Date.");
          $('#txtProRegDate3').focus();
          return false;
        } 

        if( $('#selRegStatus3').val().trim().length <=0 ){
          alert("Please Select Registration Status.");
          $('#selRegStatus3').focus();
          return false;
        }

        var newRow = numRows1 - 1;
        if($('#txtAssoEmail1'+newRow).val() != undefined) {
          if( !validateEmail($('#txtAssoEmail1'+newRow).val())){
            alert("Please Enter Valid Email ID");
            $('#txtAssoEmail1'+newRow).focus();
            return false;
          }
                
        }

        if($('#txtAssoMobile1'+newRow).val() != undefined) {
          if( $('#txtAssoMobile1'+newRow).val().trim().length < 10 ){
            alert("Please Enter 10 digits of Mobile Number");
            $('#txtAssoMobile1'+newRow).focus();
            return false;
          }
        }
          ajaxProjectReg();
      });

      $("#btn_edit_workshop").click(function() {
         if( $('#txtWsTitle4').val().trim().length <=0 ){
         alert("Please Enter Workshop Title.");
         $('#txtWsTitle4').focus();
                  return false;
      } 

      if( $('#selWClgName4').val().trim().length <=0 ){
          alert("Please Enter Select Collage Name.");
          $('#selWClgName4').focus();
          return false;
      }

      if( $('#txtWClgAddress4').val().trim().length <=0 ){
          alert("Please Enter Collage Address.");
          $('#txtWClgAddress4').focus();
          return false;
      } 

      if( $('#txtConPerName4').val().trim().length <=0){
          alert("Please Enter Contact Person Name.");
          $('#txtConPerName4').focus();
          return false;
      } 

      if( $('#txtConEmail4').val().trim().length <=0){
          alert("Please Enter Contact Person Email Id.");
          $('#txtConEmail4').focus();
          return false;
      } 

      if(!validateEmail($('#txtConEmail4').val()) ){
          alert("Please Enter Valid Email ID.");
          $('#txtConEmail4').focus();
          return false;
      }

      if( $('#txtConMobile4').val().trim().length < 10 ){
          alert("Please Enter 10 digits of Mobile Number.");
          $('#txtConMobile4').focus();
          return false;
      } 

      if( $('#txtWStartDate4').val().trim().length <=0 ){
          alert("Please Enter Workshop Start Date.");
          $('#txtWStartDate4').focus();
          return false;
      } 

      if( $('#txtWEndDate4').val().trim().length <=0 ){
          alert("Please Enter Workshop End Date.");
          $('#txtWEndDate4').focus();
          return false;
      }

      if(new Date($('#txtWEndDate4').val()) < new Date($('#txtWStartDate4').val())) {
          alert("Please check end date.");
          $("#txtWEndDate4").focus();
          return false;
      } 

      if( $('#txtWDays4').val().trim().length <=0 ){
          alert("Please Enter Workshop Conducting Days.");
          $('#txtWDays4').focus();
          return false;
      }

      if( $('#txtWRegDate4').val().trim().length <=0 ){
          alert("Please Enter Workshop Regisatration Date.");
          $('#txtWRegDate4').focus();
          return false;
      }

      if( $('#selRegStatus4').val().trim().length <=0 ){
          alert("Please Select Registration Status.");
          $('#selRegStatus4').focus();
          return false;
      }
          ajaxWorkshopReg();
      });

      $("#btn_close").click(function() {
          ajaxClose();
      });

      $("#btn_open").click(function() {
        ajaxReopen();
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

      $("#btn_edit_pay_course").click(function() {
        refreshAdd();
              
          $('#edit_course_payment_model').modal('show');
      });

      

      $("#btn_edit_his_course").click(function() {

          ajaxCoursePayHistory();

      });

       $("#btn_edit_pay_int").click(function() {
        refreshAdd()
            $('#edit_course_payment_model').modal('show');
        });

      

      $("#btn_edit_his_int").click(function() {

          ajaxInternshipPayHistory();

      });

      $("#btn_pay_pro_edit").click(function() {
        refreshAdd();              
          $('#edit_course_payment_model').modal('show');
      });

      $("#btn_his_pro_edit").click(function() {

          ajaxProjectPayHistory();

      });

      $("#btn_edit_pay_workshop").click(function() {
        refreshAdd();
        $('#edit_course_payment_model').modal('show');
      });

      

      $("#btn_edit_his_ws").click(function() {

          ajaxWorkshopPayHistory();

      });

      $("#btn_edit_add_pay_course").click(function() {
              
              if( $('#selCPayMode1').val() == "" ){
                  alert("Please Select Payment Mode.");
                  $('#selCPayMode1').focus();
                  return false;
              } 
              
              if( $('#txtCTranId1').val() == "" ){
                  alert("Please Enter Transaction ID.");
                  $('#txtCTranId1').focus();
                  return false;
              } 

              if( $('#txtCPayDate1').val() == "" ){
                  alert("Please Enter Payment Date.");
                  $('#txtCPayDate1').focus();
                  return false;
              } 

              if( $('#txtCPayAmount1').val() == ""){
                  alert("Please Enter Amount.");
                  $('#txtCPayAmount1').focus();
                  return false;
              } 

              if( $('#txtCPImage1').val() == ""){
                  alert("Please Select Image.");
                  $('#txtCPImage1').focus();
                  return false;
              } 
                // ajaxCoursePay("add");
                $('#edit_course_payment_model').modal('hide');

            });

  });

   function ajaxMainSearch() {
            
            var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selStatus", $("#selStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            $("#divShowStatus").hide();

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: "{{ url('/admin_report_registration/mainSearch') }}",
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();

                 if($("#txtRegId").val() != "") {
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

                        $("#mainDiv").hide();
                        $("#divSchoolList").hide();
                        $("#divShowStatus").hide();

                        $("#divSchoolListOccupation").hide();
                        $("#divSchoolDetails").show();
                        $("#tableCourseReg tr:gt(0)").remove();
                        $("#tableInternshipReg tr:gt(0)").remove();
                        $("#tableProjectReg tr:gt(0)").remove();
                        $("#tableWorkshopReg tr:gt(0)").remove();

                        $("#divCourseReg").hide();
                        $("#divInternshipReg").hide();
                        $("#divProjectReg").hide();
                        $("#divWorkshopReg").hide();
                        // alert(response);
                       for(var i = 0; i < lclJSON.length; i++) {

                        if($("#selRegistration").val() == "1") {
                        $("#divCourseReg").show();
                        
                          var j = i + 1;

                         if(lclJSON[i].creg_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].creg_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].creg_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableCourseReg").append("<tr><td style='display: none;'>"+lclJSON[i].creg_id+"</td><td>"+j+"</td><td>"+lclJSON[i].creg_reg_id+"</td><td>"+lclJSON[i].creg_student_fullname+"</td><td>"+lclJSON[i].creg_stu_email+"</td><td>"+lclJSON[i].creg_stu_phone_no+"</td><td>"+lclJSON[i].creg_course_name+"</td><td>"+lclJSON[i].creg_occupation+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getCourseStudentDetails()';>View</a></td></tr>");

                        } else if($("#selRegistration").val() == "2") {
                        $("#divInternshipReg").show();
                          var j = i + 1;

                         if(lclJSON[i].in_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].in_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].in_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableInternshipReg").append("<tr><td style='display: none;'>"+lclJSON[i].in_id+"</td><td>"+j+"</td><td>"+lclJSON[i].in_reg_id+"</td><td>"+lclJSON[i].in_student_fullname+"</td><td>"+lclJSON[i].in_stu_email+"</td><td>"+lclJSON[i].in_stu_phone_no+"</td><td>"+lclJSON[i].in_clg_name+"</td><td>"+lclJSON[i].in_reg_date+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getInterenshipStudentDetails()';>View</a></td></tr>");

                         
                       } else if($("#selRegistration").val() == "3") {
                        $("#divProjectReg").show();

                          var j = i + 1;

                         if(lclJSON[i].pro_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].pro_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].pro_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableProjectReg").append("<tr><td style='display: none;'>"+lclJSON[i].pro_id+"</td><td>"+j+"</td><td>"+lclJSON[i].pro_reg_id+"</td><td>"+lclJSON[i].pro_led_fullname+"</td><td>"+lclJSON[i].pro_led_email+"</td><td>"+lclJSON[i].pro_led_mobile_no+"</td><td>"+lclJSON[i].pro_stu_clg_name+"</td><td>"+lclJSON[i].pro_reg_date+"</td><td>"+lclJSON[i].pro_title+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getProjectStudentDetails()';>View</a></td></tr>");

                         
                       } else if($("#selRegistration").val() == "4") {
                        $("#divWorkshopReg").show();
                          var j = i + 1;

                         if(lclJSON[i].wreg_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].wreg_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].wreg_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableWorkshopReg").append("<tr><td style='display: none;'>"+lclJSON[i].wreg_id+"</td><td>"+j+"</td><td>"+lclJSON[i].wreg_reg_id+"</td><td>"+lclJSON[i].wreg_title+"</td><td>"+lclJSON[i].wreg_name_of_clg+"</td><td>"+lclJSON[i].wreg_clg_address+"</td><td>"+lclJSON[i].wreg_con_per_name+"</td><td>"+lclJSON[i].wreg_reg_date+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getWorkshopStudentDetails()';>View</a></td></tr>");

                         
                       }

                  }

                 } else {

                        var key = lclAppKey;
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(lclJSON);
                        
                      for(var i = 0; i < lclJSON.totalEnquiry.length; i++) {

                        $("#mainDiv").show();
                        $("#divSchoolList").hide();
                        $("#divSchoolListOccupation").hide();
                        $("#divSchoolDetails").hide();
                        $("#divSchoolDetails").hide();
                        $("#divCourseReg").hide();
                        $("#divInternshipReg").hide();
                        $("#divProjectReg").hide();
                        $("#divWorkshopReg").hide();

                        $("#tdTotalEnquiry").text(lclJSON.totalEnquiry[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalPaid").text(lclJSON.totalComplete[0].total);
                        $("#tdTotalAll").text(lclJSON.totalAll[0].total);

                      }
                    }
                
              }
          });
      }

      function ajaxCoursePayHistory() {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
        $("#tblChistory tr:gt(0)").remove();
        formData.append("edit_id", $('#course_id').val());
        $("#payment_history_model").modal('show');

        $.ajax({
                  url: "{{ url('/get_course_payment_data/post/course_reg') }}",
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
                    // console.log(decrypted);
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    // console.log(lclDecryptedStr);
                    var pos = lclDecryptedStr.indexOf("[");
                    // console.log(pos);
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    console.log(strImgSrc);
                    var lclObj = JSON.parse(strImgSrc);
                    var count = 0;

                      for(var i = 0; i < lclObj.length; i++) {
                        count++;
                        // alert(lclObj[i].cpay_pay_image);

                        $("#tblChistory").append("<tr><td style='display:none;'>"+lclObj[i].cpay_id+"</td><td>"+count+"</td><td>"+lclObj[i].cpay_payment_mode+"</td><td>"+lclObj[i].cpay_transaction_id+"</td><td>"+lclObj[i].cpay_pay_date+"</td><td>"+lclObj[i].cpay_amount+"</td><td><a href='"+lclObj[i].cpay_pay_image+"' target='_blank'><img src="+lclObj[i].cpay_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].cpay_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td></tr>")
                      }

                  }
                });
             }

    function ajaxInternshipPayHistory() {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
        $("#tblChistory tr:gt(0)").remove();
        formData.append("edit_id", $('#internship_id').val());
        $("#payment_history_model").modal('show');

        $.ajax({
                  url: "{{ url('/get_int_payment_data/post/internship_reg') }}",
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
                    // console.log(decrypted);
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    // console.log(lclDecryptedStr);
                    var pos = lclDecryptedStr.indexOf("[");
                    // console.log(pos);
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    console.log(strImgSrc);
                    var lclObj = JSON.parse(strImgSrc);
                    var count = 0;

                      for(var i = 0; i < lclObj.length; i++) {
                        count++;

                        $("#tblChistory").append("<tr><td style='display:none;'>"+lclObj[i].ipay_id+"</td><td>"+count+"</td><td>"+lclObj[i].ipay_payment_mode+"</td><td>"+lclObj[i].ipay_transaction_id+"</td><td>"+lclObj[i].ipay_pay_date+"</td><td>"+lclObj[i].ipay_amount+"</td><td><a href='"+lclObj[i].ipay_pay_image+"' target='_blank'><img src="+lclObj[i].ipay_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].ipay_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td></tr>")
                      }

                  }
                });
             }

       function ajaxProjectPayHistory() {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
        $("#tblChistory tr:gt(0)").remove();
        formData.append("edit_id", $('#project_id').val());
        $("#payment_history_model").modal('show');

        $.ajax({
                  url: "{{ url('/get_pro_payment_data/post/project_reg') }}",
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
                    // console.log(decrypted);
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    // console.log(lclDecryptedStr);
                    var pos = lclDecryptedStr.indexOf("[");
                    // console.log(pos);
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    console.log(strImgSrc);
                    var lclObj = JSON.parse(strImgSrc);
                    var count = 0;

                      for(var i = 0; i < lclObj.length; i++) {
                        count++;

                        $("#tblChistory").append("<tr><td style='display:none;'>"+lclObj[i].pro_pay_id+"</td><td>"+count+"</td><td>"+lclObj[i].pro_pay_payment_mode+"</td><td>"+lclObj[i].pro_pay_transaction_id+"</td><td>"+lclObj[i].pro_pay_date+"</td><td>"+lclObj[i].pro_pay_amount+"</td><td><a href='"+lclObj[i].pro_pay_image+"' target='_blank'><img src="+lclObj[i].pro_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].pro_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td></tr>")
                      }

                  }
                });
             }

     function ajaxWorkshopPayHistory() {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
        $("#tblChistory tr:gt(0)").remove();
        formData.append("edit_id", $('#Workshop_id').val());
        $("#payment_history_model").modal('show');

        $.ajax({
                  url: "{{ url('/get_ws_payment_data/post/workshop_reg') }}",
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
                    // console.log(decrypted);
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    // console.log(lclDecryptedStr);
                    var pos = lclDecryptedStr.indexOf("[");
                    // console.log(pos);
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    console.log(strImgSrc);
                    var lclObj = JSON.parse(strImgSrc);
                    var count = 0;

                      for(var i = 0; i < lclObj.length; i++) {
                        count++;
                        // alert(lclObj[i].cpay_pay_image);

                        $("#tblChistory").append("<tr><td style='display:none;'>"+lclObj[i].wpay_id+"</td><td>"+count+"</td><td>"+lclObj[i].wpay_payment_mode+"</td><td>"+lclObj[i].wpay_transaction_id+"</td><td>"+lclObj[i].wpay_date+"</td><td>"+lclObj[i].wpay_amount+"</td><td><a href='"+lclObj[i].wpay_pay_image+"' target='_blank'><img src="+lclObj[i].wpay_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].wpay_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td></tr>")
                      }
                  }
                });
             }

  function ajaxCourseReg() {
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
              if($("#txtCPImage1").val() != ""){
                 var lclCPImage1 = document.getElementById("txtCPImage1");
                 var lclCPImage2 = lclCPImage1.files[0];
                formData.append("cpimage1", lclCPImage2);
                 $("#CPimagePath1").val('');  
                formData.append("CPimagePath1", $("#CPimagePath1").val());

              } else {
                 formData.append("CPimagePath1", $("#CPimagePath1").val());
              }
                formData.append("CimagePath1", $("#CimagePath1").val());
                formData.append("edit_id", $("#course_id").val());

              formData.append("txtCUniqueId1", $("#txtCUniqueId1").val());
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
               formData.append("selRegStatus1", $('#selRegStatus1').val());
               formData.append("txtCTotalFees1", $('#txtCTotalFees1').val());
               formData.append("txtCBalance1", $('#txtCBalance1').val());
               formData.append("selCPayMode1", $('#selCPayMode1').val());
               formData.append("txtCTranId1", $('#txtCTranId1').val());
               formData.append("txtCPayDate1", $('#txtCPayDate1').val());
               formData.append("txtCPayAmount1", $('#txtCPayAmount1').val());
               if($("#txtCPaidFees1").val() == ""){
                formData.append("txtCEPaidFees1", $('#txtCEPaidFees1').val());
              } else{
                formData.append("txtCEPaidFees1", $('#txtCPaidFees1').val());
              }
               formData.append("txtCPUniqueId1", $("#txtCPUniqueId1").val());
               formData.append("txtArea1", $('#txtArea1').val());
               formData.append("txtCity1", $('#txtCity1').val());
               formData.append("txtPinCode1", $('#txtPinCode1').val());
               formData.append("txtState1", $('#txtState1').val());
               formData.append("txtCountry1", $('#txtCountry1').val());
               formData.append("txtPerArea1", $('#txtPerArea1').val());
               formData.append("txtPerCity1", $('#txtPerCity1').val());
               formData.append("txtPerPinCode1", $('#txtPerPinCode1').val());
               formData.append("txtPerState1", $('#txtPerState1').val());
               formData.append("txtPerCountry1", $('#txtPerCountry1').val());
        $.ajax({
            url: "{{ url('/admin_report_registration/post/course_reg') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                      alert("Course Details Updated successfully");
                      $("#btn_edit_course").prop("disabled", false);
                      
                      location.reload();
                      
                      $('#edit_course_model').modal('hide');
                      $("#btn_add").click();
                        
                  }
          });
      }

  function ajaxInternshipReg() {
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

              var formData = new FormData();

              if($("#txtIImage1").val() != ""){
                 var lclImage1 = document.getElementById("txtIImage1");
                 var lclImage2 = lclImage1.files[0];
                formData.append("intimage1", lclImage2);
                $("#IimagePath1").val(''); 
              } 
              
              if($("#txtCPImage1").val() != ""){
                 var lclCPImage1 = document.getElementById("txtCPImage1");
                 var lclCPImage2 = lclCPImage1.files[0];
                formData.append("cpimage1", lclCPImage2);
                 $("#CPimagePath1").val('');  
                formData.append("CPimagePath1", $("#CPimagePath1").val());

              } else {
                   // $("#CPimagePath").val('');  
                 formData.append("CPimagePath1", $("#CPimagePath1").val());
              }

              formData.append("IimagePath1", $("#IimagePath1").val());
              formData.append("edit_id", $("#internship_id").val());

              formData.append("txtIUniqueId1", $("#txtIUniqueId1").val());
               formData.append("txtIFullName2", $('#txtIFullName2').val());
               formData.append("txtIEmail2", $('#txtIEmail2').val());
               formData.append("txtIMobile2", $('#txtIMobile2').val());
               formData.append("selField2", $('#selField2').val());
               formData.append("selCollage2", $('#selCollage2').val());
               formData.append("txtIntPlan2", $('#txtIntPlan2').val());
               formData.append("txtIDuration2", $('#txtIDuration2').val());
               formData.append("txtIRegDate2", $('#txtIRegDate2').val());
               formData.append("selRegStatus2", $('#selRegStatus2').val());
               formData.append("txtITotalFees2", $('#txtITotalFees2').val());
               // formData.append("txtIPaidFees1", $('#txtIPaidFees1').val());
               formData.append("txtIBalance2", $('#txtIBalance2').val());
               formData.append("selCPayMode1", $('#selCPayMode1').val());
               formData.append("txtCTranId1", $('#txtCTranId1').val());
               formData.append("txtCPayDate1", $('#txtCPayDate1').val());
               formData.append("txtCPayAmount1", $('#txtCPayAmount1').val());

               if($("#txtIPaidFees2").val() == ""){
                formData.append("txtIEPaidFees2", $('#txtIEPaidFees2').val());
              } else{
                formData.append("txtIEPaidFees2", $('#txtIPaidFees2').val());
              }
               
               formData.append("txtIPUniqueId2", $("#txtIPUniqueId2").val());
               formData.append("txtArea2", $('#txtArea2').val());
               formData.append("txtCity2", $('#txtCity2').val());
               formData.append("txtPinCode2", $('#txtPinCode2').val());
               formData.append("txtState2", $('#txtState2').val());
               formData.append("txtCountry2", $('#txtCountry2').val());
               formData.append("txtPerArea2", $('#txtPerArea2').val());
               formData.append("txtPerCity2", $('#txtPerCity2').val());
               formData.append("txtPerPinCode2", $('#txtPerPinCode2').val());
               formData.append("txtPerState2", $('#txtPerState2').val());
               formData.append("txtPerCountry2", $('#txtPerCountry2').val());
        $.ajax({
            url: "{{ url('/admin_report_registration/post/internship_reg') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                      alert("Internship Details Updated successfully");
                      $("#btn_edit_internship").prop("disabled", false);

                      location.reload();
                      $('#edit_int_model').modal('hide');
                      $("#btn_add").click();
                     
                  }
          });
      }

  function ajaxProjectReg() {
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

              $("#txtNewAssoName1").val('');
              $("#txtNewAssoEmail1").val('');
              $("#txtNewAssoMobile1").val('');
              $("#txtNewAssoImage1").val('');

              for (var x = 1; x < numRows1; x++) {

                var lclAssoName = $("#txtAssoFullname1"+x).val();
                var lclAssoEmail = $("#txtAssoEmail1"+x).val();
                var lclAssoMobile = $("#txtAssoMobile1"+x).val();

                if(lclAssoName == undefined || lclAssoName == ""){

                } else {

                  $("#txtNewAssoName1").val($("#txtNewAssoName1").val()+","+lclAssoName);
                  $("#txtNewAssoEmail1").val($("#txtNewAssoEmail1").val()+","+lclAssoEmail);
                  $("#txtNewAssoMobile1").val($("#txtNewAssoMobile1").val()+","+lclAssoMobile);
                  
                }

              }
                
              var formData = new FormData();
              if($("#txtLedImage1").val() != ""){
                 var lclImage1 = document.getElementById("txtLedImage1");
                 var lclImage2 = lclImage1.files[0];
                formData.append("limage1", lclImage2);
                $("#LedimagePath1").val(''); 
              } 

              
              if($("#txtCPImage1").val() != ""){
                 var lclCPImage1 = document.getElementById("txtCPImage1");
                 var lclCPImage2 = lclCPImage1.files[0];
                formData.append("cpimage1", lclCPImage2);
                 $("#CPimagePath1").val('');  
                formData.append("CPimagePath1", $("#CPimagePath1").val());

              } else {  
                 formData.append("CPimagePath1", $("#CPimagePath1").val());
              }
    
              formData.append("LedimagePath1", $("#LedimagePath1").val());
              
              formData.append("edit_id", $("#project_id").val());

              formData.append("txtPUniqueId3", $("#txtPUniqueId3").val());
               formData.append("txtLedFullname3", $('#txtLedFullname3').val());
               formData.append("txtLedEmail3", $('#txtLedEmail3').val());
               formData.append("txtLedMobile3", $('#txtLedMobile3').val());
               formData.append("selCollage3", $('#selCollage3').val());
               formData.append("selDepartment3", $('#selDepartment3').val());
               formData.append("selSem3", $('#selSem3').val());
               formData.append("txtProTitle3", $('#txtProTitle3').val());
               formData.append("txtProRegDate3", $('#txtProRegDate3').val());
               formData.append("selRegStatus3", $('#selRegStatus3').val());

               formData.append("txtPTotalFees3", $('#txtPTotalFees3').val());
               formData.append("txtPBalance3", $('#txtPBalance3').val());
               formData.append("selCPayMode1", $('#selCPayMode1').val());
               formData.append("txtCTranId1", $('#txtCTranId1').val());
               formData.append("txtCPayDate1", $('#txtCPayDate1').val());
               formData.append("txtCPayAmount1", $('#txtCPayAmount1').val());
               if($("#txtPPaidFees3").val() == ""){
                formData.append("txtPEPaidFees3", $('#txtPEPaidFees3').val());
              } else{
                formData.append("txtPEPaidFees3", $('#txtPPaidFees3').val());
              }
               formData.append("txtPUniqueId3", $("#txtPUniqueId3").val());
               formData.append('txtNewAssoName1', $("#txtNewAssoName1").val());
               formData.append('txtNewAssoEmail1', $("#txtNewAssoEmail1").val());
               formData.append('txtNewAssoMobile1', $("#txtNewAssoMobile1").val());
               formData.append('txtImageURL11', $("#txtImageURL11").val());
               formData.append('txtImageURL12', $("#txtImageURL12").val());
               formData.append('txtImageURL13', $("#txtImageURL13").val());
               formData.append('txtImageURL14', $("#txtImageURL14").val());

               $.ajax({
                  url: "{{ url('/admin_report_registration/post/project_reg') }}",
                  method: 'POST',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit_pro").prop("disabled", false);

                      location.reload();
                      $('#edit_pro_model').modal('hide');
                      $("#btn_add").click();  
                  }
              });
             }
             

  function ajaxWorkshopReg() {
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

              var formData = new FormData();

              
              if($("#txtCPImage1").val() != ""){
                 var lclCPImage1 = document.getElementById("txtCPImage1");
                 var lclCPImage2 = lclCPImage1.files[0];
                formData.append("cpimage1", lclCPImage2);
                 $("#CPimagePath1").val('');  
                formData.append("CPimagePath1", $("#CPimagePath1").val());

              } else {
                   // $("#CPimagePath").val('');  
                 formData.append("CPimagePath1", $("#CPimagePath1").val());
              }


              formData.append("edit_id", $("#Workshop_id").val());

              formData.append("txtWUniqueId4", $("#txtWUniqueId4").val());
               formData.append("txtWsTitle4", $('#txtWsTitle4').val());
               formData.append("selWClgName4", $('#selWClgName4').val());
               formData.append("txtWClgAddress4", $('#txtWClgAddress4').val());
               formData.append("txtConPerName4", $('#txtConPerName4').val());
               formData.append("txtConEmail4", $('#txtConEmail4').val());
               formData.append("txtConMobile4", $('#txtConMobile4').val());
               formData.append("txtWStartDate4", $('#txtWStartDate4').val());
               formData.append("txtWEndDate4", $('#txtWEndDate4').val());
               formData.append("txtWDays4", $('#txtWDays4').val());
               formData.append("txtWStudent4", $('#txtWStudent4').val());
               formData.append("txtWRegDate4", $('#txtWRegDate4').val());
               formData.append("selRegStatus4", $('#selRegStatus4').val());
               formData.append("txtWTotalFees4", $('#txtWTotalFees4').val());
               formData.append("txtWBalance4", $('#txtWBalance4').val());
               formData.append("selCPayMode1", $('#selCPayMode1').val());
               formData.append("txtCTranId1", $('#txtCTranId1').val());
               formData.append("txtCPayDate1", $('#txtCPayDate1').val());
               formData.append("txtCPayAmount1", $('#txtCPayAmount1').val());

               if($("#txtWPaidFees4").val() == ""){
                formData.append("txtWEPaidFees4", $('#txtWEPaidFees4').val());
              } else{
                formData.append("txtWEPaidFees4", $('#txtWPaidFees4').val());
              }
               
               formData.append("txtWPUniqueId4", $("#txtWPUniqueId4").val());

               $.ajax({
                  url: "{{ url('/admin_report_registration/post/workshop_reg') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit_workshop").prop("disabled", false);

                      location.reload();
                      $('#edit_workshop_model').modal('hide');
                      $("#btn_add").click();
  
                  }
              });
             }
      
      function refreshAdd(){
        $("#selCPayMode1").val("");
        $("#txtCTranId1").val(""); 
        $("#txtCPayDate1").val("");
        $("#txtCPayAmount1").val("0");
        $("#txtCPImage1").val("");
        $("#CPimgBioData1").attr('src', 'uploaded-images/img/no_image.png');   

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
        <li class="active">Report</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
               <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i> Registration Report</h3>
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
                        <label>Registration Type</label>
                        <select id="selRegistration" name="selRegistration" class="form-control">
                          <option value="">Select Registration Type</option>
                          <option value="1">Course Registration</option>
                          <option value="2">Internship Registration</option>
                          <option value="3">Project Registration</option>
                          <option value="4">Workshop Registration</option>

                        </select>
                      </div>

                      <div class="form-group col-sm-3">
                          <label for="dtp_input1">Registration Id:*</label>
                          <input class="form-control" type="text" id="txtRegId" name="txtRegId">
                      </div>

                      <div class="form-group col-sm-2">
                        <input type="button" id="btn_add" class="glyphicon-search btn btn-default" placeholder="Search" value="SEARCH" style="width: 100%; position: relative; top: 25px;">
                      </div>
                    </div>
                  </div>
                </form>

                <div id="mainDiv">

                    <table>
                      <tr>
                        <th>Pending</th>
                        <td width="100"><a href="#"><span class="label label-success" id="tdTotalPending" style="font-size: 20px;" onClick="getPending"></span></a></td>
                        <th>Enquiry</th>
                        <td width="100"><a href="#"><span class="label label-success" id="tdTotalEnquiry" style="font-size: 20px;" onClick="getEnquiry"></span></a></td>
                        <th>Paid</th>
                        <td width="100"><a href="#"><span class="label label-success" id="tdTotalPaid" style="font-size: 20px;" onClick="getPaid"></span></a></td>
                        <th>All</th>
                        <td width="100"><a href="#"><span class="label label-success" id="tdTotalAll" style="font-size: 20px;" onClick="getAll"></span></a></td>
                      </tr>
                    </table>

                </div>
                <br>

                  <div id="divShowStatus">
                    <p><h3 style="color: blue;"><span id="regStatus"> </span> Details</h3></p>
                  </div>
                    
                  <div id="divSchoolListOccupation">
                    

                    <table class="table" id="tableSchoolListOccupation">
                      

                      <tr>
                        <th>Sl No</th>
                        <th>Working Details</th>
                        <th>No. of Employees</th>
                      </tr>
                    </table>
                  
                </div>

                <div id="divSchoolList">
                    

                    <table class="table" id="tableSchoolList">

                      <tr>
                        <th>Sl No</th>
                        <th>College Name</th>
                        <th>No. of Students</th>
                      </tr>
                    </table>
                  
                </div>

              

                <div id="divCourseReg">

                    <table class="table" id="tableCourseReg">
                      <tr>
                        <th>Sl No</th>
                        <th>Reg Number</th>
                        <th>Student Name</th>
                        <th>Student Email</th>
                        <th>Student Mobile No</th>
                        <th>Course Name</th>
                        <th>Occupation</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </table>
                  
                </div>

                <div id="divInternshipReg">

                    <table class="table" id="tableInternshipReg">
                      <tr>
                        <th>Sl No</th>
                        <th>Reg Number</th>
                        <th>Student Name</th>
                        <th>Student Email</th>
                        <th>Student Mobile No</th>
                        <th>College Name</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </table>
                  
                </div>

                <div id="divProjectReg" class="well clearfix table-responsive">

                    <table class="table" id="tableProjectReg">
                      <tr>
                        <th>Sl No</th>
                        <th>Reg Number</th>
                        <th>Student Name</th>
                        <th>Student Email</th>
                        <th>Student Mobile No</th>
                        <th>College Name</th>
                        <th>Registratin Date</th>
                        <th>Project Title</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </table>
                  
                </div>

                 <div id="divWorkshopReg">

                    <table class="table" id="tableWorkshopReg">
                      <tr>
                        <th>Sl No</th>
                        <th>Reg Number</th>
                        <th>Workshop Title</th>
                        <th>College Name</th>
                        <th>College Address</th>
                        <th>Contact Person Name</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </table>
                  
                </div>

                <input type="hidden" id="getPending" url="{{ url('/get_pending_registration/admin_report_registration') }}">
                <input type="hidden" id="getEnquiry" url="{{ url('/get_enquiry_registration/admin_report_registration') }}">
                <input type="hidden" id="getPaid" url="{{ url('/get_paid_registration/admin_report_registration') }}">
                <input type="hidden" id="getAll" url="{{ url('/get_all_registration/admin_report_registration') }}">

                <input type="hidden" id="getSchoolDetails" url="{{ url('/get_school_details/admin_report_registration')}}">

                <input type="hidden" id="getSchoolDetailsOccupation" url="{{ url('/get_school_details_occupation/admin_report_registration')}}">

                <input type="hidden" id="getCourseData" url="{{ url('/get_course_data/post/course_reg') }}">
                <input type="hidden" id="getInternshipData" url="{{ url('/get_internship_data/post/internship_reg') }}">
                <input type="hidden" id="getProjectData" url="{{ url('/get_project_data/post/project_reg') }}">
                <input type="hidden" id="getWorkshopData" url="{{ url('/get_workshop_data/post/workshop_reg') }}">
                <input type="hidden" id="txtRegStatus">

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
                    <input type="hidden" value="0" id="course_id">


          <div class="row">
                  <div class="col-sm-12">

                    <div class="col-sm-9">
                      <div class="form-group">
                        <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtCFullName1" name="txtCFullName1" autofocus onkeypress="return isAlpha(event);">
                      </div>

                      <div class="form-group">
                        <label class="control-label">Email Id:*</label>
                        <input type="text" class="form-control" id="txtCEmail1" name="txtCEmail1" autofocus>
                      </div>

                    </div>

                  <div class="col-sm-3">
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CimgBioData1', 1)"></i>
                        <input type='file' name="txtCImage1" id="txtCImage1" onchange="readAttachImage(this,'CimgBioData1');" class="hidden">
                        <img src="uploaded-images/img/no_image.png" id="CimgBioData1"  height="150" width="150" class="border-grey upload">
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
                  <label class="control-label">College Name:*</label>
                  <select class="form-control" id="selCollage1" name="selCollage1" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label"> Education*</label>
                  <select class="form-control" id="selDepartment1" name="selDepartment1" autofocus>
                      <option value="">Select Department:</option>
                        @foreach($lclEducation as $edu)
                           <optgroup label="{{ $edu->dp_higher_education}}">{{ $edu->dp_higher_education }}

                         <!--  @foreach($lclDepartment as $dept)  -->
                           <option value="{{ $dept->dp_department_name}}">{{ $dept->dp_department_name }}
                             <!-- @endforeach -->
                           </option>
                         </optgroup>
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

                 <div class="col-sm-12">
                        <!-- <div class="form-group col-sm-6"> -->
                      <label for="txtPermanentAdress1" class="control-label">Corresponding Address:*</label>
                    </div>
                    <!-- </div> -->

                  <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Address:</label>
                    <input type="text" class="form-control" id="txtArea1" name="txtArea1"></textarea>
                  </div>
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">City:</label>
                    <input type="text" class="form-control" id="txtCity1" name="txtCity1">
                  </div>
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">PinCode:</label>
                    <input type="text" class="form-control" id="txtPinCode1" name="txtPinCode1" onkeypress="return isNumber(event);" maxlength="6">
                  </div>
                </div>
              </div>

                <div class="row">
                  <div class="col-sm-12">

                   <div class="form-group col-sm-6">
                    <label for="name" class="control-label">State:</label>
                    <input type="text" class="form-control" id="txtState1" name="txtState1">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Country:</label>
                    <input type="text" class="form-control" id="txtCountry1" name="txtCountry1">
                  </div>
                  </div>
                </div>

                   <div class="row">
                    <div class="col-sm-12">
                    <div class="formFieldWrap col-sm-6">    
                          <input type="checkbox" name="chkSameAsAbove1" id="chkSameAsAbove1"onclick="copyadd1();" >
                          Corresponding Address Same As Permanent Address</label> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-6">
                      <label class="control-label">Permanent Address:</label> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Address:</label>
                    <input type="text" class="form-control" id="txtPerArea1" name="txtPerArea1">
                  </div>
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">City:</label>
                    <input type="text" class="form-control" id="txtPerCity1" name="txtPerCity1">
                  </div>
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">PinCode:</label>
                    <input type="text" class="form-control" id="txtPerPinCode1" name="txtPerPinCode1" onkeypress="return isNumber(event);" maxlength="6">
                  </div>
                </div>
              </div>

              <div class="row">
                  <div class="col-sm-12">

                   <div class="form-group col-sm-6">
                    <label for="name" class="control-label">State:</label>
                    <input type="text" class="form-control" id="txtPerState1" name="txtPerState1">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Country:</label>
                    <input type="text" class="form-control" id="txtPerCountry1" name="txtPerCountry1">
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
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

                  <div class="form-group col-sm-6">
                  <label class="control-label">Duration:*</label>
                  <input type="text" class="form-control" id="txtCDuration1" name="txtCDuration1">
                  </div>

                  
                </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Registartion Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCRegDate1" name="txtCRegDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>

                  <div class="form-group col-sm-6">
                  <label>Registration Status:*</label>
                  <select class="form-control" name="selRegStatus1" id="selRegStatus1">
                    <option value="">Select Registration Status</option>
                    <option value="1">Enquiry</option>
                    <option value="2">Pending</option>
                    <option value="3">Complete</option>
                  </select>
                </div>
                  </div>
                 </div>


                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Total Fees:*</label>
                  <input type="text" class="form-control" id="txtCTotalFees1" name="txtCTotalFees1" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Paid Fees:*</label>
                  <input type="text" class="form-control" id="txtCPaidFees1" name="txtCPaidFees1" onkeypress="return isNumber(event);" readonly>
                  <input type="hidden" class="form-control" id="txtCEPaidFees1" name="txtCEPaidFees1" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Balance:</label>
                  <input type="text" class="form-control" id="txtCBalance1" name="txtCBalance1" readonly>
                  </div>
                  <input type="hidden" name="txtCUniqueId1" id="txtCUniqueId1">
                  </div>
                   <input type="hidden" name="txtID" id="txtID">
                 </div>

                <div class="form-group col-sm-12">
                  <button type="button" id="btn_edit_pay_course" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_edit_his_course" class="btn btn-primary">Payment History</button>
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

<div id="edit_int_model" class="modal fade">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Internship Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="internship_id">
              <div class="row">
                <div class="col-sm-12">

                  <div class="col-sm-9">
                    <div class="form-group">
                        <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtIFullName2" name="txtIFullName2" autofocus onkeypress="return isAlpha(event);">
                    </div>

                    <div class="form-group">
                        <label class="control-label">Email Id:*</label>
                        <input type="text" class="form-control" id="txtIEmail2" name="txtIEmail2" autofocus>
                    </div>

                  </div>

                  <div class="col-sm-3">
                      <div class="form-group">
                          <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IimgBioData1', 1)"></i>
                          <input type='file' name="txtIImage1" id="txtIImage1" onchange="readAttachImage(this,'IimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="IimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IimgBioData1" onclick="openUpload('txtIImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="IimagePath1" id="IimagePath1">
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtIMobile2" name="txtIMobile2" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Field Name:*</label>
                  <select class="form-control" id="selField2" name="selField2" autofocus>
                      <option value="">Select Field:</option>
                      @foreach($lclCourse as $course)
                           <option value="{{ $course->cr_course_name}}">{{ $course->cr_course_name }}</option>
                      @endforeach

                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">College Name:*</label>
                  <select class="form-control" id="selCollage2" name="selCollage2" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach
                    </select>
                  </div>
                </div>
              </div>

                <div class="col-sm-12">
                        <!-- <div class="form-group col-sm-6"> -->
                      <label for="txtPermanentAdress" class="control-label">Corresponding Address:*</label>
                    </div>
                    <!-- </div> -->

                  <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Address:</label>
                    <input type="text" class="form-control" id="txtArea2" name="txtArea2"></textarea>
                  </div>
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">City:</label>
                    <input type="text" class="form-control" id="txtCity2" name="txtCity2">
                  </div>
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">PinCode:</label>
                    <input type="text" class="form-control" id="txtPinCode2" name="txtPinCode2" onkeypress="return isNumber(event);" maxlength="6">
                  </div>
                </div>
              </div>

                <div class="row">
                  <div class="col-sm-12">

                   <div class="form-group col-sm-6">
                    <label for="name" class="control-label">State:</label>
                    <input type="text" class="form-control" id="txtState2" name="txtState2">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Country:</label>
                    <input type="text" class="form-control" id="txtCountry2" name="txtCountry2">
                  </div>
                  </div>
                </div>

                   <div class="row">
                    <div class="col-sm-12">
                    <div class="formFieldWrap col-sm-6">    
                          <input type="checkbox" name="chkSameAsAbove1" id="chkSameAsAbove1"onclick="copyadd1();" >
                          Corresponding Address Same As Permanent Address</label> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-6">
                      <label class="control-label">Permanent Address:</label> 
                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Address:</label>
                    <input type="text" class="form-control" id="txtPerArea2" name="txtPerArea2">
                  </div>
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">City:</label>
                    <input type="text" class="form-control" id="txtPerCity2" name="txtPerCity2">
                  </div>
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">PinCode:</label>
                    <input type="text" class="form-control" id="txtPerPinCode2" name="txtPerPinCode2" onkeypress="return isNumber(event);" maxlength="6">
                  </div>
                </div>
              </div>

              <div class="row">
                  <div class="col-sm-12">

                   <div class="form-group col-sm-6">
                    <label for="name" class="control-label">State:</label>
                    <input type="text" class="form-control" id="txtPerState2" name="txtPerState2">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Country:</label>
                    <input type="text" class="form-control" id="txtPerCountry2" name="txtPerCountry2">
                  </div>
                  </div>
                </div>

                    <div class="form-group col-sm-6">
                  <label for="name" class="control-label">Internship Plan *</label>
                  <textarea name="txtIntPlan2" id="txtIntPlan2" class="form-control" autofocus></textarea> 
                 </div>

                 <div class="form-group col-sm-6">
                  <label for="name" class="control-label">Duration *</label>
                  <input type="text" class="form-control" id="txtIDuration2" name="txtIDuration2">
                 </div>

                <div class="row">
                <div class="col-sm-12">
                 <div class="form-group col-sm-6">
                    <label class="control-label">Reg Date:*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIRegDate2" name="txtIRegDate2">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>

                  <div class="form-group col-sm-6">
                  <label>Registration Status:*</label>
                  <select class="form-control" name="selRegStatus2" id="selRegStatus2">
                    <option value="">Select Registration Status</option>
                    <option value="1">Enquiry</option>
                    <option value="2">Pending</option>
                    <option value="3">Complete</option>
                  </select>
                </div>
                </div>
                 </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Total Fees:*</label>
                  <input type="text" class="form-control" id="txtITotalFees2" name="txtITotalFees2" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Paid Fees:*</label>
                  <input type="text" class="form-control" id="txtIPaidFees2" name="txtIPaidFees2" onkeypress="return isNumber(event);" readonly>
                  <input type="hidden" class="form-control" id="txtIEPaidFees2" name="txtIEPaidFees2" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Balance:</label>
                  <input type="text" class="form-control" id="txtIBalance2" name="txtIBalance2" readonly>
                  </div>
                  <input type="hidden" name="txtIUniqueId1" id="txtIUniqueId1">
                  </div>
                   <input type="hidden" name="txtID" id="txtID">
                 </div>

                 <div class="form-group col-sm-12">
                  <button type="button" id="btn_edit_pay_int" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_edit_his_int" class="btn btn-primary">Payment History</button>
                </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit_internship" class="btn btn-primary" value="clear">Update</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div id="edit_pro_model" class="modal fade">
    <div class="modal-dialog" style="width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Project Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="project_id">

            <div class="form-group">
                  <h4><b>Project Leader</b></h4>
                </div>

         <div class="row">
                <div class="col-sm-12">

                  <div class="col-sm-9">
                    <div class="form-group">
                        <label class="control-label">Full Name:*</label>
                        <input type="text" class="form-control" id="txtLedFullname3" name="txtLedFullname3" autofocus onkeypress="return isAlpha(event);">
                    </div>

                    <div class="form-group">
                        <label class="control-label">Email:*</label>
                        <input type="text" class="form-control" id="txtLedEmail3" name="txtLedEmail3" autofocus >
                    </div>

                    <div class="form-group">
                        <label class="control-label">Mobile No:*</label>
                        <input type="text" class="form-control" id="txtLedMobile3" name="txtLedMobile3" autofocus onkeypress="return isNumber(event);" maxlength="10">
                    </div>

                  </div>

                  <div class="col-sm-3">
                      <div class="form-group">
                          <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('LimgBioData1', 1)"></i>
                          <input type='file' name="txtLedImage1" id="txtLedImage1" onchange="readAttachImage(this,'LimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="LimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="LimgBioData1" onclick="openUpload('txtLedImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="LedimagePath1" id="LedimagePath1">
                      </div>
                    </div>
                  </div>
                </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">College Name:</label>
                    <select class="form-control" id="selCollage3" name="selCollage3" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                   <label class="control-label">Department/Branch:*</label>
                    <select class="form-control" id="selDepartment3" name="selDepartment3" autofocus>
                      <option value="">Select Department:</option>
                          @foreach($lclDepartment as $dept) 
                           <option value="{{ $dept->dp_department_name}}">{{ $dept->dp_department_name }}
                             @endforeach
                           </option>
 
                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                   <label class="control-label">Semester:*</label>
                  <select class="form-control" id="selSem3" name="selSem3" autofocus>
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

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                   <label class="control-label">Project Title:*</label>
                  <input type="text" class="form-control" id="txtProTitle3" name="txtProTitle3" autofocus>
                  </div>

                   <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Registration Date*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtProRegDate3" name="txtProRegDate3">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>

                  <div class="form-group col-sm-4">
                   <label>Registration Status:*</label>
                    <select class="form-control" name="selRegStatus3" id="selRegStatus3">
                    <option value="">Select Registration Status</option>
                    <option value="1">Enquiry</option>
                    <option value="2">Pending</option>
                    <option value="3">Complete</option>
                    </select>
                  </div>
                  </div>
                </div>

                 <div class="form-group col-sm-12">
                    <button type="button" class="btn btn-xs btn-default" style="z-index: 999;" id="btn_asso1" ><span class="glyphicon glyphicon-plus"></span> Add Associate</button>
                    
                  </div>

                  <div class="row" id="div_new_expense1">
                    <div class="container">
                      <div id="tableasso1">
                      
                      </div>
                    </div>
                  </div>

                <input type="hidden" id="txtImageURL11">
                <input type="hidden" id="txtImageURL12">
                <input type="hidden" id="txtImageURL13">
                <input type="hidden" id="txtImageURL14">

                <div class="row" id="urlInputs" style="display: none;">
                  <input type="text" id="txtNewAssoName1">
                  <input type="text" id="txtNewAssoEmail1">
                  <input type="text" id="txtNewAssoMobile1">
                  <input type="text" id="txtID">
                </div>

         

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Total Fees:*</label>
                    <input type="text" class="form-control" id="txtPTotalFees3" name="txtPTotalFees3" onkeypress="return isNumber(event);" readonly>
                  </div>



                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtPPaidFees3" name="txtPPaidFees3" onkeypress="return isNumber(event);" readonly>
                    <input type="hidden" class="form-control" id="txtPEPaidFees3" name="txtPEPaidFees3" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtPBalance3" name="txtPBalance3" onkeypress="return isNumber(event);" readonly>
                  </div>
                  </div>
                  
                  </div>
                </div>

                 <div class="form-group col-sm-12">
                    <button type="button" id="btn_pay_pro_edit" class="btn btn-primary">Pay</button>
                    <button type="button" id="btn_his_pro_edit" class="btn btn-primary">Payment History</button>
                </div> 
                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit_pro" class="btn btn-primary" value="clear">Update</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div id="edit_workshop_model" class="modal fade">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update WorkShop Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="Workshop_id">

                 
                <div class="form-group col-sm-12">
                  <label class="control-label">Workshop Title:*</label>
                  <input type="text" class="form-control" id="txtWsTitle4" name="txtWsTitle4" autofocus>
                </div>

                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">College Name:*</label>
                  <select class="form-control" id="selWClgName4" name="selWClgName4" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach

                    </select>
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">College Address:*</label>
                  <textarea class="form-control" id="txtWClgAddress4" name="txtWClgAddress4" autofocus></textarea>
                  </div>
                </div>
              </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label class="control-label">Contact Person Name:*</label>
                    <input type="text" class="form-control" id="txtConPerName4" name="txtConPerName4" autofocus onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label">Email Id:*</label>
                    <input type="text" class="form-control" id="txtConEmail4" name="txtConEmail4" autofocus>
                  </div>

                  <div class="form-group col-sm-4">
                   <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtConMobile4" name="txtConMobile4" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>
                </div>
              </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop Start Date:*</label>
                   <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWStartDate4" name="txtWStartDate4">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>
                  
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop End Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWEndDate4" name="txtWEndDate4">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop Conducting Days:*</label>
                   <input type="text" class="form-control" id="txtWDays4" name="txtWDays4" autofocus onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                   <label class="control-label">No of Students:*</label>
                   <input type="text" class="form-control" id="txtWStudent4" name="txtWStudent4" autofocus onkeypress="return isNumber(event);">
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Reg Date:*</label>
                   <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                      <input class="form-control" type="text" id="txtWRegDate4" name="txtWRegDate4">
                      <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>

                   <div class="form-group col-sm-6">
                  <label>Registration Status:*</label>
                  <select class="form-control" name="selRegStatus4" id="selRegStatus4">
                    <option value="">Select Registration Status</option>
                    <option value="1">Enquiry</option>
                    <option value="2">Pending</option>
                    <option value="3">Complete</option>
                  </select>
                </div>
                  </div>
                </div>
                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Total Fees:*</label>
                    <input type="text" class="form-control" id="txtWTotalFees4" name="txtWTotalFees4" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtWPaidFees4" name="txtWPaidFees4" onkeypress="return isNumber(event);" readonly>
                    <input type="hidden" class="form-control" id="txtWEPaidFees4" name="txtWEPaidFees4" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtWBalance4" name="txtWBalance4" readonly>
                  </div>
                  </div>
                   <input type="hidden" name="txtWUniqueId4" id="txtWUniqueId4">
                  </div>
                   <input type="hidden" name="txtID" id="txtID">
                </div>


                 <div class="form-group col-sm-12">
                    <button type="button" id="btn_edit_pay_workshop" class="btn btn-primary">Pay</button>
                    <button type="button" id="btn_edit_his_ws" class="btn btn-primary">Payment History</button>
                </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                       
                      <button type="button" id="btn_edit_workshop" class="btn btn-primary" value="clear">Update</button>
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
                    </tr>  
                  </thead>

                </table>  
            </div> 
    </div>
  </div>
</div>

<div id="edit_course_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Edit Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                <div class="form-group">
                  <label class="control-label">Payment Mode:*</label>
                 
                  <select class="form-control" id="selCPayMode1" name="selCPayMode1" autofocus>
                      <option value="">Select Payment Mode:</option>
                      @foreach($lclCPayment as $cpay)
                           <option value="{{ $cpay->pm_payment}}">{{ $cpay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtCTranId1" name="txtCTranId1" autofocus>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCPayDate1" name="txtCPayDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtCPayAmount1" name="txtCPayAmount1" autofocus>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  
                        onclick="delUploadBioData('CPimgBioData1', 1)"></i>
                          <input type='file' name="txtCPImage1" id="txtCPImage1" onchange="readAttachImage(this,'CPimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="CPimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CPimgBioData1" 
                          onclick="openUpload('txtCPImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="CPimagePath1" id="CPimagePath1" value="NoImage">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtCPUniqueId1" id="txtCPUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_add_pay_course" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="view_course_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">View Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" name="payment_view_edit_id" id="payment_view_edit_id">

                <div class="form-group">
                  <label class="control-label">Payment Mode:*</label>
                 <input type="text" class="form-control" id="selCPayHisMode1" name="selCPayHisMode1" readonly>

                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtCHisTranId1" name="txtCHisTranId1" readonly>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCPayHisDate1" name="txtCPayHisDate1" readonly>
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtCPayHisAmount1" name="txtCPayHisAmount1" readonly>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                      
                          <input type='file' name="txtCPHisImage1" id="txtCPHisImage1" onchange="readAttachImage(this,'CPHisimgBioData1');" class="hidden" readonly>
                          <img src="uploaded-images/img/no_image.png" id="CPHisimgBioData1"  height="150" width="150" class="border-grey upload" onclick="image(this)">

                          <input type="hidden" name="CPHisimagePath1" id="CPHisimagePath1">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtCPHisUniqueId1" id="txtCPHisUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>
</body>
</html>