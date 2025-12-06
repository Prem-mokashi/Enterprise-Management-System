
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
  <script src="{{ URL::asset('/js/jsAdminReportRegistration.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/js-base64@2.5.1/base64.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.2/rollups/aes.js"></script>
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

            $('#AssimgBioData'+ lclNewNumRows).attr('src', url);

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

    $("#txtCPayAmount1").keyup(function () {

    if($("#selRegistration").val() == "1") {

      var lclPayAmount = $("#txtCPayAmount1").val();
      var lclTotalAmount = $("#txtCTotalFees1").val();
      var lclTotalPaid = $("#txtCEPaidFees1").val();
      var lclBalance = $("#txtPreviousBalance1").val();

      // var lclTotalAmount = $("#txtPaidFees1").val();

      var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
      // alert(lclTotalPaidAmount);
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
          var lclTotalPaid = $("#txtIEPaidFees2").val();
          var lclBalance = $("#txtPreviousBalance2").val();

          // var lclTotalAmount = $("#txtPaidFees1").val();

          var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
          // alert(lclTotalPaidAmount);
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

          $("#txtIBalance2").val(lclTotalAmount1);

           if(lclPayAmount == "") {
            $("#txtIPaidFees2").val('0');
            $("#txtIBalance2").val(lclBalance);
            // alert(lclBalance);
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
          var lclTotalPaid = $("#txtPEPaidFees3").val();
          var lclBalance = $("#txtPreviousBalance3").val();

          // var lclTotalAmount = $("#txtPaidFees1").val();

          var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
          // alert(lclTotalPaidAmount);
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

          $("#txtPBalance3").val(lclTotalAmount1);

           if(lclPayAmount == "") {
            $("#txtPPaidFees3").val('0');
            $("#txtPBalance3").val(lclBalance);
            // alert(lclBalance);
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
              var lclTotalPaid = $("#txtWEPaidFees4").val();
              var lclBalance = $("#txtPreviousBalance4").val();

              // var lclTotalAmount = $("#txtPaidFees1").val();

              var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
              // alert(lclTotalPaidAmount);
              var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

              $("#txtWBalance4").val(lclTotalAmount1);

               if(lclPayAmount == "") {
                $("#txtWPaidFees4").val('0');
                $("#txtWBalance4").val(lclBalance);
                // alert(lclBalance);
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
              // alert($('#selExpense'+newNumRows).val());
              // if($("#txtAssoFullname1"+newNumRows1).val() == "" || $("#txtAssoEmail1"+newNumRows1).val() == "" || $("#txtAssoMobile1"+newNumRows1).val() == "" || $("#txtAssImage1"+newNumRows1).val() == "") {
              //   alert("Please Fill All Fields for Associate");
              //   $("#txtAssoFullname1"+newNumRows1).focus();
              //   return false;
              // }
            }

        $('#tableasso1').append('<div class="col-sm-3"><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'"></div><div class="col-sm-3"><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></div><div class="col-sm-3"><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'"></div><div class="col-sm-3"><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData'+numRows1+'")></i><input type="file" name="txtAssImage'+numRows1+'" id="txtAssImage'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData'+numRows1+'");  class="hidden"><img src="utility/img/no_image.png" id="AssimgBioData'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData'+numRows1+'" onclick=openUpload("txtAssImage'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath'+numRows1+'"></div>');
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

        // if($("#txtFromDate").val() == "") {
        //   alert("Please Select From Date");
        //   $("#txtFromDate").focus();
        //   return false;
        // }

        // if($("#txtToDate").val() == "") {
        //   alert("Please Select To Date");
        //   $("#txtToDate").focus();
        //   return false;
        // }

        if($("#selRegistration").val() == "") {
          alert("Please Select Registration Type");
          $("#selRegistration").focus();
          return false;
        }

        ajaxMainSearch();

      });

      $("#btn_edit_course").click(function() {
          ajaxCourseReg();
      });

       $("#btn_edit_internship").click(function() {
          ajaxInternshipReg();
      });

        $("#btn_edit_pro").click(function() {
          ajaxProjectReg();
      });

      $("#btn_edit_workshop").click(function() {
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
              
               $('#edit_course_payment_model').modal('show');
            });

      

      $("#btn_edit_his_course").click(function() {

                ajaxCoursePayHistory();

            });

       $("#btn_edit_pay_int").click(function() {
              
               $('#edit_course_payment_model').modal('show');
            });

      

      $("#btn_edit_his_int").click(function() {

                ajaxInternshipPayHistory();

            });

      $("#btn_pay_pro_edit").click(function() {
              
               $('#edit_course_payment_model').modal('show');
            });

      

      $("#btn_his_pro_edit").click(function() {

                ajaxProjectPayHistory();

            });

       $("#btn_edit_pay_workshop").click(function() {
              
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

      // $("#btn_payment_history_event").click(function() {
      //     $('#payment_history_model').modal('show');
      //     ajaxEventPayHistory();
      // });

  });

   function ajaxMainSearch() {
            
            var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selStatus", $("#selStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());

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
                        var key = "hrAdlecumdPEQz02lnEtApMvbrG64GLOI9gUatH/UHQ=";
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

                        var key = "hrAdlecumdPEQz02lnEtApMvbrG64GLOI9gUatH/UHQ=";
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
                    console.log(strImgSrc);
                    var lclObj = JSON.parse(strImgSrc);
                    var count = 0;

                      for(var i = 0; i < lclObj.length; i++) {
                        count++;
                        // alert(lclObj[i].cpay_pay_image);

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
                    console.log(strImgSrc);
                    var lclObj = JSON.parse(strImgSrc);
                    var count = 0;

                      for(var i = 0; i < lclObj.length; i++) {
                        count++;
                        // alert(lclObj[i].cpay_pay_image);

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
                   // $("#CPimagePath").val('');  
                 formData.append("CPimagePath1", $("#CPimagePath1").val());
              }
                formData.append("CimagePath1", $("#CimagePath1").val());

                // formData.append("action", action);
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
               // formData.append("txtCPaidFees1", $('#txtCPaidFees1').val());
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
                      
                      // location.reload();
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

              if($("#txtIImage2").val() != ""){
                 var lclImage1 = document.getElementById("txtIImage2");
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


              // var numRows1 = 1;
              for (var x = 1; x < numRows1; x++) {

                var lclAssoName = $("#txtAssoFullname1"+x).val();
                var lclAssoEmail = $("#txtAssoEmail1"+x).val();
                var lclAssoMobile = $("#txtAssoMobile1"+x).val();

                // alert(lclAssoName);
                
                if(lclAssoName == undefined || lclAssoName == ""){

                } else {

                  $("#txtNewAssoName1").val($("#txtNewAssoName1").val()+","+lclAssoName);
                  $("#txtNewAssoEmail1").val($("#txtNewAssoEmail1").val()+","+lclAssoEmail);
                  $("#txtNewAssoMobile1").val($("#txtNewAssoMobile1").val()+","+lclAssoMobile);
                  
                }

              }

              // alert($("#txtNewAssoName1").val());
                
              var formData = new FormData();
              if($("#txtLedImage3").val() != ""){
                 var lclImage1 = document.getElementById("txtLedImage3");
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
                   // $("#CPimagePath").val('');  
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
               // formData.append("txtPPaidFees1", $('#txtPPaidFees1').val());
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
                // formData.append("creg_id", $("#edit_id").val());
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
               // formData.append("txtWPaidFees1", $('#txtWPaidFees1').val());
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
                // formData.append("creg_id", $("#edit_id").val());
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
               <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i> User Registration Report</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <form method="post" id="frm_add">
                <input type="hidden" value="add" name="action" id="action">
                  <div class="row">
                    <div class="col-sm-12">

                      <div class="form-group col-sm-3">
                          <label>Start Date:*</label>
                          <input class="form-control" type="text" id="txtFromDate" name="txtFromDate">
                      </div>

                      <div class="form-group col-sm-3">
                          <label>End Date:*</label>
                          <input class="form-control" type="text" id="txtToDate" name="txtToDate">
                      </div>

                     

                      <div class="form-group col-sm-3">
                          <label>Employee Id:*</label>
                          <input class="form-control" type="text" id="txtRegId" name="txtRegId">
                      </div>
<!-- 
                      <div class="form-group col-sm-3">
                          <label for="dtp_input1">Status:*</label>
                          <select id="selStatus" name="selStatus" class="form-control">
                          <option value="">Select Status Type</option>
                          <option value="1">Enquiry</option>
                          <option value="2">Pending</option>
                          <option value="3">Paid</option>
                          <option value="4">All</option>

                        </select>
                      </div> -->

                      <div class="form-group col-sm-3">
                        <input type="button" id="btn_add" class="glyphicon-search btn btn-default" placeholder="Search" value="SEARCH" style="width: 100%; position: relative; top: 25px;">
                      </div>
                    </div>
                  </div>
                </form>

                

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

</body>
</html>