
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
  <title>REGISTRATION | WORKSHOP REGISTRATION </title>
  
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
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap-datetimepicker.min.css') }}" media="screen">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datetimepicker.js') }}"></script>
  <script src="{{ URL::asset('/js/locales/bootstrap-datetimepicker.fr.js') }}"></script>


  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/print.js') }}"></script>
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="{{ URL::asset('/js/JSContent.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>

<style type="text/css">
  #txtNameOfPage {
    border: 1px solid black;
    border-bottom: none;
  }

 #printTable5 {
    border: 1px solid black;
    /*border-bottom: none;*/
    border-top: none;
  }

 #downloadBtn {
    font-size: 25px;
    position: relative;
    margin-left: 20px;
    top: 7px;
    color: darkgray;
  }

.modal {
      overflow-y: auto;
  }

#txtPrintCollageAddress{
  border: 1px solid #D3D3D3;
  display: inline-block;
  width: 100%;
  height: 40px;
}

#printLogo {
  padding-left: 10px;
}
</style>

<script type="text/javascript">
function image(img) {
    var src = img.src;
    // var wid = img.wid="50%";
    window.open(src);
}

function getDateFunction(){
  var date1 = new Date($("#txtWStartDate").val());
  var date2 = new Date($("#txtWEndDate").val());
  var n = date1.getDate();
  var n1 = date2.getDate();
  var cal = 1+n1-n;
 $('#txtWDays').val(cal);
}

function getDateFunction1(){
  var date1 = new Date($("#txtWStartDate1").val());
  var date2 = new Date($("#txtWEndDate1").val());
  var n = date1.getDate();
  var n1 = date2.getDate();
  var cal = 1+n1-n;
 $('#txtWDays1').val(cal);
}


// code for geting values for edit_course_his_payment_model  
function getFirstCloumnValue() {
  // alert("hi");
            $('#edit_ws_his_payment_model').modal('show');
            // $('#edit_id').val($(this).data("cpay_id"));
            $("#tblIhistory tr").click(function() {
                      
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            // alert(col1);
            $("#payment_edit_id").val(col1);
            var strImgTag = currentRow.find("td:eq(6)").html();
            $("#payment_edit_id").val(col1);
            document.getElementById("WPHimgBioData1").src = strImgTag;
            // alert(strImgSrc);
          });
}

//code for updating Image
function updatePaymentHistoryImage(){
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var lclWPHImage1 = document.getElementById("txtWPHImage1");
                var lclWPHImage2 = lclWPHImage1.files[0];

                var formData = new FormData();
                formData.append("wphimage1", lclWPHImage2);

                formData.append("payment_edit_id", $("#payment_edit_id").val());

               $.ajax({
                  url: "{{ url('/update_payment_transaction_image/post/workshop_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {


                     alert("Image Uploaded successfully");
                        // location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#edit_ws_his_payment_model').modal('hide');
                        $('#ws_history_model').modal('hide');
                  }
              });
}

// code for geting values for view_payment_model
function getFirstCloumnValue1() {
  // alert("hi");
    $('#view_ws_history_model').modal('show');
      $("#tblIhistory tr").click(function() {
                      
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            $("#selWPayHisMode1").val(currentRow.find("td:eq(2)").text());
            $("#txtWHisTranId1").val(currentRow.find("td:eq(3)").text());
            $("#txtWPayHisDate1").val(currentRow.find("td:eq(4)").text());
            $("#txtWPayHisAmount1").val(currentRow.find("td:eq(5)").text());
            $("#payment_edit_id").val(col1);
            var strImgTag = currentRow.find("td:eq(6)").text();
            document.getElementById("WPHisimgBioData1").src = strImgTag;
            // alert(strImgSrc);
          });
}

var lclSlNo = 0 ;
  $( document ).ready(function() {
      // $(document).on("click", "#btnPrint", function (e) {
      $("#btnPrint").click(function(){
                     
                      $(" #txtNameOfPage, #printTable5").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('/css/workshop_print.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "REGISTRATION FORM",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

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

//payment calculation
  $("#txtWPayAmount").keyup(function () {

      var lclPayAmount = $("#txtWPayAmount").val();
      var lclTotalAmount = $("#txtWTotalFees").val();
      var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

      $("#txtWBalance").val(lclTotalAmount1);

      if(lclPayAmount == "") {
        $("#txtWPaidFees").val('0');
      } else {
        $("#txtWPaidFees").val(lclPayAmount);

      }

      if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
        alert("Please Check Entered Amount is Exceeding the Total Amount");
        $("#txtWPaidFees").val('0');
        $("#txtWPayAmount").val('0');
        $("#txtWBalance").val('0');
      }

    });
    

  $("#txtWPayAmount1").keyup(function () {
    if($("#selRegStatus1").val() == 1 || $("#selRegStatus1").val() ==2){
      var lclPayAmount = $("#txtWPayAmount1").val();
      var lclTotalAmount = $("#txtWTotalFees1").val();
      var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

      $("#txtWBalance1").val(lclTotalAmount1);

      if(lclPayAmount == "") {
        $("#txtWPaidFees1").val('0');
      } else {
        $("#txtWPaidFees1").val(lclPayAmount);

      }

      if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
        alert("Please Check Entered Amount is Exceeding the Total Amount");
        $("#txtWPaidFees1").val('0');
        $("#txtWPayAmount1").val('0');
        $("#txtWBalance1").val('0');
      }
    } else{
      var lclPayAmount = $("#txtWPayAmount1").val();
      var lclTotalAmount = $("#txtWTotalFees1").val();
      var lclTotalPaid = $("#txtWEPaidFees1").val();
      var lclBalance = $("#txtPreviousBalance1").val();

      // var lclTotalAmount = $("#txtPaidFees1").val();

      var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
      // alert(lclTotalPaidAmount);
      var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

      $("#txtWBalance1").val(lclTotalAmount1);

       if(lclPayAmount == "") {
        $("#txtWPaidFees1").val('0');
        $("#txtWBalance1").val(lclBalance);
        // alert(lclBalance);
      } else {
        $("#txtWPaidFees1").val(lclTotalPaidAmount);

      }

      if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
        alert("Please Check Entered Amount is Exceeding the Total Pay Amount");
        $("#txtWPaidFees1").val('0');
        $("#txtWPayAmount1").val('0');
        
      }
    }
      
  });

  // $("#txtWDays").click(function () {
  //   getdate();
  // });

  $("#selWClgName").keydown( function(e) {
        if(e.keyCode == 13) {
          ajaxSearch();
        }
        
      });

  $("#selWClgName1").keydown(function(e) {
        if(e.keyCode == 13) {
          ajaxSearch1();
        }
      });

           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {
                if(row.wreg_status == 0) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_workshop\" data-wreg_id=\"" + row.wreg_id + "\" data-wreg_reg_id=\"" + row.wreg_reg_id + "\" data-wreg_title=\"" + row.wreg_title + "\" data-wreg_name_of_clg=\"" + row.wreg_name_of_clg + "\"  data-wreg_con_per_name=\"" + row.wreg_con_per_name + "\" data-wreg_con_email=\"" + row.wreg_con_email + "\"data-wreg_con_mobile_no=\"" + row.wreg_con_mobile_no + "\" data-wreg_start_date=\"" + row.wreg_start_date + "\" data-wreg_end_date=\"" + row.wreg_end_date + "\" data-wreg_no_of_student=\"" + row.wreg_no_of_student + "\" data-wreg_reg_date=\"" + row.wreg_reg_date + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-wreg_id=\"" + row.wreg_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-wreg_id=\"" + row.wreg_id + "\" data-wreg_reg_id=\"" + row.wreg_reg_id + "\" data-wreg_title=\"" + row.wreg_title + "\" data-wreg_name_of_clg=\"" + row.wreg_name_of_clg + "\" data-wreg_con_per_name=\"" + row.wreg_con_per_name + "\" data-wreg_con_email=\"" + row.wreg_con_email + "\"data-wreg_con_mobile_no=\"" + row.wreg_con_mobile_no + "\" data-wreg_start_date=\"" + row.wreg_start_date + "\" data-wreg_end_date=\"" + row.wreg_end_date + "\" data-wreg_no_of_student=\"" + row.wreg_no_of_student + "\" data-wreg_reg_date=\"" + row.wreg_reg_date + "\"><span class=\"fa fa-print\"></span></button>" +
                   "<button type=\"button\" class=\"btn btn-xs btn-default command-student-details\" data-row-wreg_id=\"" + row.wreg_id + "\"><span class=\"fa fa-file-excel-o\"></span></button>" +
                   "<button type=\"button\" class=\"btn btn-xs btn-default command-send\" data-row-wreg_id=\"" + row.wreg_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                 } else{
                     return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_workshop\" data-wreg_id=\"" + row.wreg_id + "\" data-wreg_reg_id=\"" + row.wreg_reg_id + "\" data-wreg_title=\"" + row.wreg_title + "\" data-wreg_name_of_clg=\"" + row.wreg_name_of_clg + "\"  data-wreg_con_per_name=\"" + row.wreg_con_per_name + "\" data-wreg_con_email=\"" + row.wreg_con_email + "\"data-wreg_con_mobile_no=\"" + row.wreg_con_mobile_no + "\" data-wreg_start_date=\"" + row.wreg_start_date + "\" data-wreg_end_date=\"" + row.wreg_end_date + "\" data-wreg_no_of_student=\"" + row.wreg_no_of_student + "\" data-wreg_reg_date=\"" + row.wreg_reg_date + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                    "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-wreg_id=\"" + row.wreg_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                    "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-wreg_id=\"" + row.wreg_id + "\" data-wreg_reg_id=\"" + row.wreg_reg_id + "\" data-wreg_title=\"" + row.wreg_title + "\" data-wreg_name_of_clg=\"" + row.wreg_name_of_clg + "\" data-wreg_con_per_name=\"" + row.wreg_con_per_name + "\" data-wreg_con_email=\"" + row.wreg_con_email + "\"data-wreg_con_mobile_no=\"" + row.wreg_con_mobile_no + "\" data-wreg_start_date=\"" + row.wreg_start_date + "\" data-wreg_end_date=\"" + row.wreg_end_date + "\" data-wreg_no_of_student=\"" + row.wreg_no_of_student + "\" data-wreg_reg_date=\"" + row.wreg_reg_date + "\"><span class=\"fa fa-print\"></span></button>" +
                    "<button type=\"button\" class=\"btn btn-xs btn-default command-student-details\" data-row-wreg_id=\"" + row.wreg_id + "\"><span class=\"fa fa-file-excel-o\"></span></button>" +
                    "<button type=\"button\" class=\"btn btn-xs btn-default command-msg-sent\" data-row-wreg_id=\"" + row.wreg_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                 }
               }, 
                "excelStatus": function(column, row) {
                  if(row.wreg_excel_status == 2) {
                    return "File Uploaded";
                  } else if(row.wreg_excel_status == 0) {
                    return "File Not Uploaded";
                  } 
               }
           }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit_workshop").click(function (e) {
                 $('#edit_id').val($(this).data("wreg_id"));

                 $('#txtWsTitle1').val($(this).data("wreg_title"));
                 $('#selWClgName1').val($(this).data("wreg_name_of_clg"));
                 $('#txtWClgAddress1').val($(this).data("wreg_clg_address"));
                 $('#txtConPerName1').val($(this).data("wreg_con_per_name"));
                 $('#txtConEmail1').val($(this).data("wreg_con_email"));
                 $('#txtConMobile1').val($(this).data("wreg_con_mobile_no"));
                 $('#txtWStartDate1').val($(this).data("wreg_start_date"));
                 $('#txtWEndDate1').val($(this).data("wreg_end_date"));
                 $('#txtWStudent1').val($(this).data("wreg_no_of_student"));
                 $('#txtWRegDate1').val($(this).data("wreg_reg_date"));
                 $('#selRegStatus1').val($(this).data("wreg_reg_status"));
                 $('#txtWUniqueId1').val($(this).data("wreg_reg_id"));
                 $('#edit_workshop_model').modal('show');
                     var formData = new FormData();
                      formData.append("inputVal", $(this).data("wreg_id"));
                    // alert($(this).data("creg_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_workshop_data/post/workshop_reg') }}",
                            method: 'post',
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
                                $("#selCompanyAddress1").val(lclObj[i].wreg_company_name);
                                $("#selRegStatus1").val(lclObj[i].wreg_reg_status);
                                $("#txtWClgAddress1").val(lclObj[i].wreg_clg_address);
                                $("#txtWDays1").val(lclObj[i].wreg_hrs_or_day);
                                $("#txtWTotalFees1").val(lclObj[i].wreg_total_fees);
                                $("#txtWEPaidFees1").val(lclObj[i].wreg_fees_paid);
                                $("#txtWBalance1").val(lclObj[i].wreg_fees_bal);
                                $("#txtCompanyName1").val(lclObj[i].wreg_company_name);
                                $("#txtGstin1").val(lclObj[i].wreg_gstin);
                                $("#txtContact1").val(lclObj[i].wreg_contact);
                                $("#txtEmail1").val(lclObj[i].wreg_email);
                                $("#txtCompanyAddress1").val(lclObj[i].wreg_company_address);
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

                          $.post('delete/post/workshop_reg', {

                            id: $(this).data("row-wreg_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful.');
                        location.reload();

                    }
                });

               $(".command-msg-sent").click(function() {
                  alert("You Already Sent Message");
                  location.reload();

                });

                $("#selCompanyAddress").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selCompanyAddress', $("#selCompanyAddress").val());

               $.ajax({
                  url: "{{ url('/select/post/address_master') }}",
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
                      for(var i = 0; i < lclJSON.length; i++) {

                          $("#txtCompanyName").val(lclJSON[i].adm_company_name);
                          $("#txtGstin").val(lclJSON[i].adm_gstin);
                          $("#txtEmail").val(lclJSON[i].adm_email);
                          $("#txtContact").val(lclJSON[i].adm_contact_no);
                          $("#txtCompanyAddress").val(lclJSON[i].adm_address);
                      }
                  }
                });
               });

                $("#selCompanyAddress1").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
               var formData = new FormData();
               formData.append('selCompanyAddress', $("#selCompanyAddress1").val());

               $.ajax({
                  url: "{{ url('/select/post/address_master') }}",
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
                      for(var i = 0; i < lclJSON.length; i++) {

                          $("#txtCompanyName1").val(lclJSON[i].adm_company_name);
                          $("#txtGstin1").val(lclJSON[i].adm_gstin);
                          $("#txtEmail1").val(lclJSON[i].adm_email);
                          $("#txtContact1").val(lclJSON[i].adm_contact_no);
                          $("#txtCompanyAddress1").val(lclJSON[i].adm_address);

                      }
                  }
                });
               });

              $(".command-student-details").click(function() {

                  // $("#workshopID").val($(this).data("row-wreg_id"));

                   $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('set_workshop_id/post/workshop_reg', {

                            id: $(this).data("row-wreg_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });

                  $('#upload_student_details_model').modal('show');

              });

              $(".command-send").click(function() {
                refreshAdd();
                 $("#txtSMSID").val($(this).data("row-wreg_id"));
                 $('#sms_email').modal('show');

              });
                    
               $(".command-print").click(function() {

                 $('#txtPrintWorkshopTitle').val($(this).data("wreg_title"));
                 $('#txtPrintCollageName').val($(this).data("wreg_name_of_clg"));
                 $('#txtPrintConPerName').val($(this).data("wreg_con_per_name"));
                 $('#txtPrintEmailId').val($(this).data("wreg_con_email"));
                 $('#txtPrintMobileNo').val($(this).data("wreg_con_mobile_no"));
                 $('#txtPrintStartDate').val($(this).data("wreg_start_date"));
                 $('#txtPrintEndDate').val($(this).data("wreg_end_date"));
                 $('#txtPrintNoOfStudent').val($(this).data("wreg_no_of_student"));
                 $('#txtPrintDate').val($(this).data("wreg_reg_date"));
                 $('#txtPrintRegId').val($(this).data("wreg_reg_id"));
                
                 // $('#edit_int_model').modal('show');
                     var formData = new FormData();
                        formData.append("inputVal", $(this).data("wreg_id"));
                    // alert($(this).data("in_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_workshop_data/post/workshop_reg') }}",
                            method: 'post',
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

                                $("#txtPrintCollageAddress").html(lclObj[i].wreg_clg_address);
                                $("#txtPrintWorkshopDays").val(lclObj[i].wreg_hrs_or_day);
                                $("#txtPrintTotalFees").val(lclObj[i].wreg_total_fees);
                                $("#txtPrintPaidFees").val(lclObj[i].wreg_fees_paid);
                                $("#txtPrintBalence").val(lclObj[i].wreg_fees_bal);
                                $("#printCompanyName").text(lclObj[i].wreg_company_name);
                                $("#printCompanyGSTIN").text(lclObj[i].wreg_gstin);
                                $("#printCompanyAddress").text(lclObj[i].wreg_company_address);
                              }
                              $("#btnPrint").click();
                           }
                        });
                });
             });

            $("#command-add-ws").click(function() {
                refreshAdd(); 
                $('#add_ws_model').modal('show');
            });

           $("#btn_pay_ws").click(function() {
              if($("#txtWTotalFees").val() == 0){
                  alert("Please Enter Total Amount Then Proceed For Payment."); 
                  return false;   
              } 
               $('#ws_payment_model').modal('show');
            });

           $("#btn_edit_pay_workshop").click(function() {
            if($("#txtWTotalFees1").val() == 0){
                  alert("Please Enter Total Amount Then Proceed For Payment."); 
                  return false;   
              } 
               $('#edit_workshop_payment_model').modal('show');
            });

            $("#btn_his_ws").click(function() {
              $('#ws_history_model').modal('show');
            });

             $("#btn_edit_his_ws").click(function() {
            // alert("hi"); 
              $('#ws_history_model').modal('show');

                ajaxWsPayHistory("edit");

            });

            $("#btn_edit_pay_ws_his").click(function() {
              if($("#txtWPHImage1").val() == ""){
                alert("Please Select Transaction Image.");
                return false;
              } else{
                updatePaymentHistoryImage();
              }
            });

            $("#btn_add_pay_ws").click(function() {
              
              if( $('#selWPayMode').val().trim().length <=0 ){
                  alert("Please Select Payment Mode.");
                  $('#selWPayMode').focus();
                  return false;
              } 
              
              if( $('#txtWTranId').val().trim().length <=0 ){
                  alert("Please Enter Transaction ID.");
                  $('#txtWTranId').focus();
                  return false;
              } 

              if( $('#txtWPayDate').val().trim().length <=0 ){
                  alert("Please Enter Payment Date.");
                  $('#txtWPayDate').focus();
                  return false;
              } 

              if( $('#txtWPayAmount').val().trim().length <=0 ){
                  alert("Please Enter Amount.");
                  $('#txtWPayAmount').focus();
                  return false;
              }

              if( $('#txtWPImage').val().trim().length <=0 ){
                  alert("Please Select Image.");
                  $('#txtWPImage').focus();
                  return false;
              } 
                $('#ws_payment_model').modal('hide');

            }); 

             $("#btn_edit_add_pay_workshop").click(function() {
              
              if( $('#selWPayMode1').val() == "" ){
                  alert("Please Select Payment Mode.");
                  $('#selWPayMode1').focus();
                  return false;
              } 
              
              if( $('#txtWTranId1').val() == "" ){
                  alert("Please Enter Transaction ID.");
                  $('#txtWTranId1').focus();
                  return false;
              } 

              if( $('#txtWPayDate1').val() == "" ){
                  alert("Please Enter Payment Date.");
                  $('#txtWPayDate1').focus();
                  return false;
              } 

              if( $('#txtWPayAmount1').val() == ""){
                  alert("Please Enter Amount.");
                  $('#txtWPayAmount1').focus();
                  return false;
              } 

              if( $('#txtWPImage1').val().trim().length <=0 ){
                  alert("Please Select Image.");
                  $('#txtWPImage1').focus();
                  return false;
              } 
                // ajaxCoursePay("add");
                $('#edit_workshop_payment_model').modal('hide');

            });

            $("#btn_add_ws").click(function() {
              if( $('#txtWsTitle').val().trim().length <=0 ){
                  alert("Please Enter Workshop Title.");
                  $('#txtWsTitle').focus();
                  return false;
              } 

              if( $('#selWClgName').val().trim().length <=0 ){
                  alert("Please Enter Select Collage Name.");
                  $('#selWClgName').focus();
                  return false;
              }

              if( $('#txtWClgAddress').val().trim().length <=0 ){
                  alert("Please Enter Collage Address.");
                  $('#txtWClgAddress').focus();
                  return false;
              } 

              if( $('#txtConPerName').val().trim().length <=0){
                  alert("Please Enter Contact Person Name.");
                  $('#txtConPerName').focus();
                  return false;
              } 

              if( $('#txtConEmail').val().trim().length <=0){
                  alert("Please Enter Contact Person Email Id.");
                  $('#txtConEmail').focus();
                  return false;
              } 

              if(!validateEmail($('#txtConEmail').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtConEmail').focus();
                  return false;
              }

              if( $('#txtConMobile').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtConMobile').focus();
                  return false;
              } 

              if( $('#txtWStartDate').val().trim().length <=0 ){
                  alert("Please Enter Workshop Start Date.");
                  $('#txtWStartDate').focus();
                  return false;
              } 

              if( $('#txtWEndDate').val().trim().length <=0 ){
                  alert("Please Enter Workshop End Date.");
                  $('#txtWEndDate').focus();
                  return false;
              }

              if(new Date($('#txtWEndDate').val()) < new Date($('#txtWStartDate').val())) {
                 alert("Please check end date.");
                 $("#txtWEndDate").focus();
                 return false;
              } 

              if( $('#txtWDays').val().trim().length <=0 ){
                  alert("Please Enter Workshop Conducting Days.");
                  $('#txtWDays').focus();
                  return false;
              }

              if( $('#txtWRegDate').val().trim().length <=0 ){
                  alert("Please Enter Workshop Regisatration Date.");
                  $('#txtWRegDate').focus();
                  return false;
              }

              if( $('#selRegStatus').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus').focus();
                  return false;
              }

              if( $('#selCompanyAddress').val().trim().length <=0 ){
                  alert("Please Enter Comapany Address.");
                  $('#selCompanyAddress').focus();
                  return false;
              }

              if( $('#txtWTotalFees').val() == 0 ){
                  alert("Please Enter Total Fees.");
                  $('#txtWTotalFees').focus();
                  return false;
              }
                $("#btn_add_ws").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit_workshop").click(function() {
               if( $('#txtWsTitle1').val().trim().length <=0 ){
                  alert("Please Enter Workshop Title.");
                  $('#txtWsTitle1').focus();
                  return false;
              } 

              if( $('#selWClgName1').val().trim().length <=0 ){
                  alert("Please Enter Select Collage Name.");
                  $('#selWClgName1').focus();
                  return false;
              }

              if( $('#txtWClgAddress1').val().trim().length <=0 ){
                  alert("Please Enter Collage Address.");
                  $('#txtWClgAddress1').focus();
                  return false;
              } 

              if( $('#txtConPerName1').val().trim().length <=0){
                  alert("Please Enter Contact Person Name.");
                  $('#txtConPerName1').focus();
                  return false;
              } 

              if( $('#txtConEmail1').val().trim().length <=0){
                  alert("Please Enter Contact Person Email Id.");
                  $('#txtConEmail1').focus();
                  return false;
              } 

              if(!validateEmail($('#txtConEmail1').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtConEmail1').focus();
                  return false;
              }

              if( $('#txtConMobile1').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtConMobile1').focus();
                  return false;
              } 

              if( $('#txtWStartDate1').val().trim().length <=0 ){
                  alert("Please Enter Workshop Start Date.");
                  $('#txtWStartDate1').focus();
                  return false;
              } 

              if( $('#txtWEndDate1').val().trim().length <=0 ){
                  alert("Please Enter Workshop End Date.");
                  $('#txtWEndDate1').focus();
                  return false;
              }

              if( $('#txtWDays1').val().trim().length <=0 ){
                  alert("Please Enter Workshop Conducting Days.");
                  $('#txtWDays1').focus();
                  return false;
              }

              if( $('#txtWRegDate1').val().trim().length <=0 ){
                  alert("Please Enter Workshop Regisatration Date.");
                  $('#txtWRegDate1').focus();
                  return false;
              }

              if( $('#selRegStatus1').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus1').focus();
                  return false;
              }

              if( $('#selCompanyAddress1').val().trim().length <=0 ){
                  alert("Please Enter Comapany Address.");
                  $('#selCompanyAddress1').focus();
                  return false;
              }
                $("#btn_edit_workshop").prop("disabled", true);

                ajaxAction("edit");
            });

            $("#btn_Excel_upload").click(function() {

              if( $('#file').val().trim().length <=0 ){
                alert("Please Select File.");
                $('#file').focus();
                return false;
              }
              importdata();

            });

             $("#btn_send_mail").click(function() {
              if( $('#txtSendSms').val().trim().length <=0 ){
                  alert("Please Enter SMS.");
                  $('#txtSendSms').focus();
                  return false;
              } 

              if( $('#txtSendEmail').val().trim().length <=0 ){
                  alert("Please Enter Email.");
                  $('#txtSendEmail').focus();
                  return false;
              } 
              $("#btn_send_mail").prop("disabled", true);
              sendSMS();
            });
          });

            function sendSMS() {
                    // alert($("#txtSMSID").val());
                    var formData = new FormData();
                    formData.append("inputVal", $("#txtSMSID").val());
                    formData.append("txtSMS", $("#txtSendSms").val());
                    formData.append("txtMail", $("#txtSendEmail").val());

                         $.ajaxSetup({
                            headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                          });
                        $.ajax({
                            url: "{{ url('/send_sms_details/post/workshop_reg') }}",
                            method: 'post',
                            data: {
                              formData
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {
                              if(response == 11){
                                 alert("SMS SEND  SUCCESSFULL");
                                location.reload();
                                $("#dataRecord").bootgrid('reload');
                                $('#sms_email').modal('hide');
                                  }
                             
                            
                           }
                        });
              }


            function importdata(){
                    // alert($(this).data("wreg_id"));
                    var formData = new FormData();
                    formData.append("workshopID", $(this).data("wreg_id"));
                    var lclImage1 = document.getElementById("fileUpload");
                    var lclImage2 = lclImage1.files[0];

                    formData.append("fileExcel", lclImage2);
                    
                         $.ajaxSetup({
                            headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                          });
                        $.ajax({
                            url: "{{ url('/import/post/workshop_reg') }}",
                            method: 'post',
                            data: {
                              formData
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {

                              alert("UPLOAD SUCCESSFULL");
                            
                           }
   
                        });
              }

    function ajaxAction(action) {

              if(action == "add") {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

                var formData = new FormData();
                // formData.append("image", lclImage2);
                if($("#txtWPImage").val() != ""){
                 var lclWPImage1 = document.getElementById("txtWPImage");
                 var lclWPImage2 = lclWPImage1.files[0];
                formData.append("wpimage", lclWPImage2);
                 $("#WPimagePath").val('');  
                formData.append("WPimagePath", $("#WPimagePath").val());

              } else{
                 // $("#IPimagePath").val('');  
                 formData.append("WPimagePath", $("#WPimagePath").val());
              }

               formData.append("txtWsTitle", $('#txtWsTitle').val());
               formData.append("selWClgName", $('#selWClgName').val());
               formData.append("txtWClgAddress", $('#txtWClgAddress').val());
               formData.append("txtConPerName", $('#txtConPerName').val());
               formData.append("txtConEmail", $('#txtConEmail').val());
               formData.append("txtConMobile", $('#txtConMobile').val());
               formData.append("txtWStartDate", $('#txtWStartDate').val());
               formData.append("txtWEndDate", $('#txtWEndDate').val());
               formData.append("txtWDays", $('#txtWDays').val());
               formData.append("txtWStudent", $('#txtWStudent').val());
               formData.append("txtWRegDate", $('#txtWRegDate').val());
               formData.append("selRegStatus", $('#selRegStatus').val());
               formData.append("selCompanyAddress", $('#selCompanyAddress').val());
               formData.append("txtGstin", $('#txtGstin').val());
               formData.append("txtEmail", $('#txtEmail').val());
               formData.append("txtContact", $('#txtContact').val());
               formData.append("txtCompanyAddress", $('#txtCompanyAddress').val());
               formData.append("txtWTotalFees", $('#txtWTotalFees').val());
               formData.append("txtWPaidFees", $('#txtWPaidFees').val());
               formData.append("txtWBalance", $('#txtWBalance').val());
               formData.append("selWPayMode", $('#selWPayMode').val());
               formData.append("txtWTranId", $('#txtWTranId').val());
               formData.append("txtWPayDate", $('#txtWPayDate').val());
               formData.append("txtWPayAmount", $('#txtWPayAmount').val());

               $.ajax({
                  url: "{{ url('/insert/post/workshop_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#btn_add_ws").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_workshop_model').modal('hide');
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
              if($("#txtWPImage1").val() != ""){
                 var lclWPImage1 = document.getElementById("txtWPImage1");
                 var lclWPImage2 = lclWPImage1.files[0];
                formData.append("wpimage1", lclWPImage2);
                 $("#WPimagePath1").val('');  
                formData.append("WPimagePath1", $("#WPimagePath1").val());1 
              } else {
                   // $("#CPimagePath").val('');  
                 formData.append("WPimagePath1", $("#WPimagePath1").val());
              }
                formData.append("action", action);
                formData.append("edit_id", $("#edit_id").val());

              formData.append("txtWUniqueId1", $("#txtWUniqueId1").val());
              formData.append("txtWsTitle1", $('#txtWsTitle1').val());
               formData.append("selWClgName1", $('#selWClgName1').val());
               formData.append("txtWClgAddress1", $('#txtWClgAddress1').val());
               formData.append("txtConPerName1", $('#txtConPerName1').val());
               formData.append("txtConEmail1", $('#txtConEmail1').val());
               formData.append("txtConMobile1", $('#txtConMobile1').val());
               formData.append("txtWStartDate1", $('#txtWStartDate1').val());
               formData.append("txtWEndDate1", $('#txtWEndDate1').val());
               formData.append("txtWDays1", $('#txtWDays1').val());
               formData.append("txtWStudent1", $('#txtWStudent1').val());
               formData.append("txtWRegDate1", $('#txtWRegDate1').val());
               formData.append("selRegStatus1", $('#selRegStatus1').val());
               formData.append("selCompanyAddress1", $('#selCompanyAddress1').val());
               formData.append("txtGstin1", $('#txtGstin1').val());
               formData.append("txtEmail1", $('#txtEmail1').val());
               formData.append("txtContact1", $('#txtContact1').val());
               formData.append("txtCompanyAddress1", $('#txtCompanyAddress1').val());
               formData.append("txtWTotalFees1", $('#txtWTotalFees1').val());
               formData.append("txtWBalance1", $('#txtWBalance1').val());
               formData.append("selWPayMode1", $('#selWPayMode1').val());
               formData.append("txtWTranId1", $('#txtWTranId1').val());
               formData.append("txtWPayDate1", $('#txtWPayDate1').val());
               formData.append("txtWPayAmount1", $('#txtWPayAmount1').val());

               if($("#txtWPaidFees1").val() == ""){
                formData.append("txtWEPaidFees1", $('#txtWEPaidFees1').val());
              } else{
                formData.append("txtWEPaidFees1", $('#txtWPaidFees1').val());
              }
               
               formData.append("txtWPUniqueId1", $("#txtWPUniqueId1").val());

               $.ajax({
                  url: "{{ url('/update/post/workshop_reg') }}",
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
                     
                  }
              });
             }
            }


    function ajaxWsPayHistory(action) {

      if(action == "edit") {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
   
        formData.append("edit_id", $('#edit_id').val());
        $("#tblIhistory tr:gt(0)").remove();
        formData.append("txtID", $("#txtID").val());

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
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);
                            $("input[type=checkbox]").prop('checked',false);
                            var count = 0;
                             for(var i = 0; i < lclObj.length; i++) {
                              count++;
                                // alert(lclObj[i].ipay_ig_id);
                                $("#tblIhistory").append("<tr><td style='display:none;'>"+lclObj[i].wpay_id+"</td><td>"+count+"</td><td>"+lclObj[i].wpay_payment_mode+"</td><td>"+lclObj[i].wpay_transaction_id+"</td><td>"+lclObj[i].wpay_date+"</td><td>"+lclObj[i].wpay_amount+"</td><td style='display:none;'>"+lclObj[i].wpay_pay_image+"</td><td><a href='"+lclObj[i].wpay_pay_image+"' target='_blank'><img src="+lclObj[i].wpay_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].wpay_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td><td onclick='getFirstCloumnValue();'><button class='pay_history_edit' type='button' id="+lclObj[i].ipay_id+"><span class='fa fa-pencil'></span></button></td><td onclick='getFirstCloumnValue1();'><button type='button' class='view_history' id="+lclObj[i].ipay_id+"><span class='fa fa-eye'></span</button></td></tr>")
                             }
                  }
              });
            }
        }

         function ajaxSearch() {
          $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
          });

        var formData = new FormData();
        formData.append("selWClgName",  $("#selWClgName").val());
        
        formData.append("action", "search");

        $.ajax({
            url: "{{ url('/search_collage_address/post/workshop_reg') }}",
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

                      for(var i = 0; i < myJSON.length; i++) {
                        // alert(myJSON[i].clg_name);
                        $("#selWClgName").val(myJSON[i].clg_name);
                        $("#txtWClgAddress").val(myJSON[i].clg_address);
                      
                      }

                  }

          });
      }

      function ajaxSearch1() {
        $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
          });

        var formData = new FormData();
        formData.append("selWClgName1",  $("#selWClgName1").val());
        formData.append("action", "search");

        $.ajax({
            url: "{{ url('/search_collage_address/post/workshop_reg') }}",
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

                      for(var i = 0; i < myJSON.length; i++) {
                        // alert(myJSON[i].sc_name);
                        $("#selWClgName1").val(myJSON[i].clg_name);
                        $("#txtWClgAddress1").val(myJSON[i].clg_address);
  
                      }
                  }
          });
      }

        function refreshAdd() {

          $("#txtWsTitle").val(""); 
          $("#selWClgName").val("");     
          $("#txtWClgAddress").val("");     
          $("#txtConPerName").val("");     
          $("#txtConEmail").val("");     
          $("#txtConMobile").val("");     
          $("#txtWStartDate").val("");     
          $("#txtWEndDate").val("");     
          $("#txtWDays").val("");
          $("#txtWStudent").val("");     
          $("#txtWRegDate").val("");
          $("#selRegStatus").val("");          
          $("#txtWTotalFees").val("0");     
          $("#txtWPaidFees").val("");     
          $("#txtWBalance").val(""); 
          $("#selWPayMode").val("");
          $("#txtWTranId").val("");
          $("#txtWPayDate").val("");
          $("#txtWPayAmount").val("0"); 
          $("#txtWPImage").val("");
          $("#WPimgBioData").attr('src', 'uploaded-images/img/no_image.png');    
          $("#txtWsTitle").focus("");  
          $("#txtSendSms").val();    
          $("#txtSendEmail").val();    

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
              <a href="{{ url('/course_reg') }}"><button type="button" id="btn_course" class="btn btn-primary">Course Registration</button></a>
              <a href="{{ url('/internship_reg') }}"><button type="button" id="btn_int" class="btn btn-primary">Internship Registration</button></a>
              <a href="{{ url('/project_reg') }}"><button type="button" id="btn_pro" class="btn btn-primary">Project Registration</button></a>
              <a href="{{ url('/workshop_reg') }}"><button type="button" id="btn_ws" class="btn btn-primary">Workshop Registration</button></a>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

<div id="div-workshop" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-ws" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Workshop</button></div>
                 

                  <div id="table-workshop" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="wreg_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="wreg_reg_id">Registration Id</th>
                              <th data-column-id="wreg_title">Workshop Title</th>
                              <th data-column-id="wreg_name_of_clg">College Name</th>
                              <th data-column-id="wreg_con_per_name">Contact Person Name</th>
                              <th data-column-id="wreg_con_email">Email Id</th>

                              <th data-column-id="wreg_con_mobile_no">Mobile No</th>
                              <th data-column-id="wreg_start_date">Workshop Start Date</th>
                              <th data-column-id="wreg_end_date">Workshop End Date</th>
                              <th data-column-id="wreg_no_of_student">No Of Student</th>
                              <th data-column-id="wreg_reg_date">Registration Date</th>
                              <th data-column-id="wreg_excel_status" data-formatter="excelStatus">Excel File Status</th>
                              <th data-column-id="wreg_status" data-visible="false"></th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead> 
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->wreg_id}}</td>
                                   <td>{{$details->wreg_reg_id}}</td>
                                   <td>{{$details->wreg_title}}</td>
                                   <td>{{$details->wreg_name_of_clg}}</td>
                                   <td>{{$details->wreg_con_per_name}}</td>

                                   <td>{{$details->wreg_con_email}}</td>

                                   <td>{{$details->wreg_con_mobile_no}}</td>
                                   <td>{{$details->wreg_start_date}}</td>
                                   <td>{{$details->wreg_end_date}}</td>
                                   <td>{{$details->wreg_no_of_student}}</td>
                                   <td>{{$details->wreg_reg_date}}</td>
                                   <td>{{$details->wreg_excel_status}}</td>
                                   <td>{{$details->wreg_status}}</td>

                                </tr>
                                @endforeach
                        </tbody>        
                        </table>
                 </div>
               </div>
  
            </div>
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
                  <select class="form-control" id="txtWsTitle" name="txtWsTitle" autofocus>
                      <option value="">Select Workshop Title:</option>

                          @foreach($lclWorkshopTitle as $workshopTitle) 
                           <option value="{{ $workshopTitle->ws_title}}">{{ $workshopTitle->ws_title }}
                             @endforeach
                           </option>

                    </select>
              </div>

              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">College Name:*</label>
                    <input type="text" placeholder="Select collageName And Hit Enter." class="form-control" id="selWClgName" name="selWClgName" list="collage" onkeypress="return isAlpha(event);" autofocus>
                    <datalist id="collage">
                        
                        @foreach($lclCollage as $cname)
                          <option value="{{$cname->clg_name}}">{{$cname->clg_name}}</option>
                        @endforeach
                    </datalist>
                  </div>
                  
                  <div class="form-group col-sm-6">
                  <label class="control-label">Collage Address:*</label>
                  <textarea class="form-control" id="txtWClgAddress" name="txtWClgAddress" autofocus></textarea>
                  </div>
                </div>
            </div>

            <div class="row">
              <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Contact Person Name:*</label>
                    <input type="text" class="form-control" id="txtConPerName" name="txtConPerName" autofocus onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Email Id:*</label>
                    <input type="text" class="form-control" id="txtConEmail" name="txtConEmail" autofocus>
                  </div>  
                </div>
            </div>

                <div class="form-group col-sm-6">
                   <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtConMobile" name="txtConMobile" autofocus onkeypress="return isNumber(event);" maxlength="10">
                </div>

                <div class="form-group col-sm-6">
                  <label class="control-label"> Select Company Address:*</label>
                  <select class="form-control" id="selCompanyAddress" name="selCompanyAddress" autofocus>
                      <option value="">Select Company Address:</option>

                          @foreach($lclAddress as $companyName) 
                           <option value="{{ $companyName->adm_company_name}}">{{ $companyName->adm_company_name }}
                             @endforeach
                           </option>

                    </select>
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
                  </div>
                  
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop End Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWEndDate" name="txtWEndDate" onchange="getDateFunction()">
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
                   <input type="text" class="form-control" id="txtWDays" name="txtWDays" autofocus onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                   <label class="control-label">No of Students:*</label>
                   <input type="text" class="form-control" id="txtWStudent" name="txtWStudent" autofocus onkeypress="return isNumber(event);">
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Registration Date:*</label>
                   <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                      <input class="form-control" type="text" id="txtWRegDate" name="txtWRegDate">
                      <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>

                   <div class="form-group col-sm-6">
                  <label>Registration Status:*</label>
                  <select class="form-control" name="selRegStatus" id="selRegStatus">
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
                    <input type="text" class="form-control" id="txtWTotalFees" name="txtWTotalFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtWPaidFees" name="txtWPaidFees" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtWBalance" name="txtWBalance" readonly>
                  </div>
                  </div>
                </div>

                <input type="hidden" class="form-control" id="txtCompanyName" name="txtCompanyName">
                <input type="hidden" class="form-control" id="txtGstin" name="txtGstin">
                <input type="hidden" class="form-control" id="txtEmail" name="txtEmail">
                <input type="hidden" class="form-control" id="txtContact" name="txtContact">
                <input type="hidden" class="form-control" id="txtCompanyAddress" name="txtCompanyAddress">


                 <div class="form-group col-sm-12">
                    <button type="button" id="btn_pay_ws" class="btn btn-primary">Pay</button>
                    <button type="button" id="btn_his_ws" class="btn btn-primary">Payment History</button>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btnPrint" class="btn btn-primary" style="display: none">Print</button>
                    <button type="button" id="btn_add_ws" class="btn btn-primary">Save</button>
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
                <h4 class="modal-title">Update Course Registration Details</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                 
                <div class="form-group col-sm-12">
                  <label class="control-label">Workshop Title:*</label>
                  <select class="form-control" id="txtWsTitle1" name="txtWsTitle1" autofocus>
                      <option value="">Select Workshop Title:</option>

                          @foreach($lclWorkshopTitle as $workshopTitle) 
                           <option value="{{ $workshopTitle->ws_title}}">{{ $workshopTitle->ws_title }}
                             @endforeach
                           </option>

                    </select>
                </div>

                <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">College Name:*</label>
                  <select class="form-control" id="selWClgName1" name="selWClgName1" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach

                    </select>
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Collage Address:*</label>
                  <textarea class="form-control" id="txtWClgAddress1" name="txtWClgAddress1" autofocus></textarea>
                  </div>
                </div>
              </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-6">
                    <label class="control-label">Contact Person Name:*</label>
                    <input type="text" class="form-control" id="txtConPerName1" name="txtConPerName1" autofocus onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Email Id:*</label>
                    <input type="text" class="form-control" id="txtConEmail1" name="txtConEmail1" autofocus>
                  </div>
                </div>
              </div>

               <div class="form-group col-sm-6">
                   <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtConMobile1" name="txtConMobile1" autofocus onkeypress="return isNumber(event);" maxlength="10">
                </div>

               <div class="form-group col-sm-6">
                  <label class="control-label"> Select Company Address:*</label>
                  <select class="form-control" id="selCompanyAddress1" name="selCompanyAddress1" autofocus>
                      <option value="">Select Company Address:</option>

                          @foreach($lclAddress as $companyName) 
                           <option value="{{ $companyName->adm_company_name}}">{{ $companyName->adm_company_name }}
                             @endforeach
                           </option>

                    </select>
                  </div>

                  <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop Start Date:*</label>
                   <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWStartDate1" name="txtWStartDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                      </div>
                  </div>
                  
                  <div class="form-group col-sm-6">
                   <label class="control-label">Workshop End Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWEndDate1" name="txtWEndDate1" onchange="getDateFunction1()">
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
                   <input type="text" class="form-control" id="txtWDays1" name="txtWDays1" autofocus onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                   <label class="control-label">No of Students:*</label>
                   <input type="text" class="form-control" id="txtWStudent1" name="txtWStudent1" autofocus onkeypress="return isNumber(event);">
                  </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                   <label class="control-label">Registration Date:*</label>
                   <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                      <input class="form-control" type="text" id="txtWRegDate1" name="txtWRegDate1">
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
                    <input type="text" class="form-control" id="txtWTotalFees1" name="txtWTotalFees1" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtWPaidFees1" name="txtWPaidFees1" onkeypress="return isNumber(event);" readonly>
                    <input type="hidden" class="form-control" id="txtWEPaidFees1" name="txtWEPaidFees1" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtWBalance1" name="txtWBalance1" readonly>
                  </div>

                  </div>
                   <input type="hidden" name="txtWUniqueId1" id="txtWUniqueId1">
                  </div>
                  
                   <input type="hidden" name="txtID" id="txtID">
                </div>

                 <input type="hidden" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                  <input type="hidden" class="form-control" id="txtGstin1" name="txtGstin1">
                  <input type="hidden" class="form-control" id="txtEmail1" name="txtEmail1">
                  <input type="hidden" class="form-control" id="txtContact1" name="txtContact1">
                  <input type="hidden" class="form-control" id="txtCompanyAddress1" name="txtCompanyAddress1">
                  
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
                      @foreach($lclWPayment as $wpay)
                           <option value="{{ $wpay->pm_payment}}">{{ $wpay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                 <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtWTranId" name="txtWTranId" autofocus>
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
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('WPimgBioData', 1)"></i>
                          <input type='file' name="txtWPImage" id="txtWPImage" onchange="readAttachImage(this,'WPimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="WPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData" id="WPimgBioData" onclick="openUpload('txtWPImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="WPimagePath" id="WPimagePath" value="NoImage">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add_pay_ws" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="edit_workshop_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 
                  <select class="form-control" id="selWPayMode1" name="selWPayMode1" autofocus>
                      <option value="">Select Payment Mode:</option>
                      @foreach($lclWPayment as $wpay)
                           <option value="{{ $wpay->pm_payment}}">{{ $wpay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtWTranId1" name="txtWTranId1" autofocus>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWPayDate1" name="txtWPayDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtWPayAmount1" name="txtWPayAmount1" autofocus>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('WPimgBioData1', 1)"></i>
                          <input type='file' name="txtWPImage1" id="txtWPImage1" onchange="readAttachImage(this,'WPimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="WPimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="WPimgBioData1" onclick="openUpload('txtWPImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="WPimagePath1" id="WPimagePath1" value="NoImage">
                      </div>
                  </div>
                </div>

                 <input type="hidden" name="
                 txtWPUniqueId1" id="txtWPUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_add_pay_workshop" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="ws_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>

             <div id="table-internship" class="well clearfix table-responsive" >

                <table class="table table-condensed table-hover table-striped" id="tblIhistory">  
                  <thead>
                    <tr>
                        <th>Sl No</th>   
                        <th>Mode of Payment </th>   
                        <th>Transaction Id</th> 
                        <th>Payment Date </th>  
                        <th>Amount</th>  
                        <th>Image</th> 
                        <th>Action</th>  
                    </tr>  
                  </thead>

                </table>  
            </div> 
    </div>
</div>
</div>

<div id="edit_ws_his_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Edit Payment</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" name="payment_edit_id" id="payment_edit_id">

                

                <div class="">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('WPHimgBioData1', 1)"></i>
                          <input type='file' name="txtWPHImage1" id="txtWPHImage1" onchange="readAttachImage(this,'WPHimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="WPHimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="WPHimgBioData1" 
                          onclick="openUpload('txtWPHImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="WPHimagePath1" id="WPHimagePath1">
                      </div>
                  </div>
          

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_pay_ws_his" class="btn btn-primary">Update Payment</button>
                </div>
              
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="view_ws_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 <input type="text" class="form-control" id="selWPayHisMode1" name="selWPayHisMode1" readonly>

                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtWHisTranId1" name="txtWHisTranId1" readonly>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtWPayHisDate1" name="txtWPayHisDate1" readonly>
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtWPayHisAmount1" name="txtWPayHisAmount1" readonly>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                      
                          <input type='file' name="txtWPHisImage1" id="txtWPHisImage1" onchange="readAttachImage(this,'WPHisimgBioData1');" class="hidden" readonly>
                          <img src="uploaded-images/img/no_image.png" id="WPHisimgBioData1"  height="150" width="150" class="border-grey upload" onclick="image(this)">

                          <input type="hidden" name="WPHisimagePath1" id="WPHisimagePath1">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtWPHisUniqueId1" id="txtWPHisUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="upload_student_details_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Student Details</h4>
            </div>
            <div class="modal-body">
                <div class="container">
                  <div class="card bg-light mt-3">
                      <div class="card-header">
                      </div>
                      <div class="card-body">
                          <form action="{{ route('import') }}?id=1" method="POST" enctype="multipart/form-data">
                              {{ csrf_field() }}
                              <input type="file" name="file" id="file" class="form-control">
                              <br>
                              <!-- <input type="text" id="workshopID"> -->
                              <button class="btn btn-success" id="btn_Excel_upload">Upload File</button>
                              <!-- <a class="btn btn-warning" href="{{ route('export') }}">Export Bulk Data</a> -->
                          </form>
                      </div>
                  </div>
              </div>
      
        </div>
    </div>
</div>
</div>

<div id="sms_email" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Sms Email</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" name="txtSMSID" id="txtSMSID">

                <div class="form-group">
                  <label class="control-label">SMS:*</label>
                 <textarea class="form-control" id="txtSendSms" name="txtSendSms" autofocus></textarea>
                </div>

                <div class="form-group">
                  <label class="control-label">Email:*</label>
                 <textarea class="form-control" id="txtSendEmail" name="txtSendEmail" autofocus></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_send_mail" class="btn btn-primary">Send Email</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>


<div style="display: none;" >
<table id="txtNameOfPage" >
   <tr>
      <td width="900">
          <center><h4>REGISTRATION FORM</h4></center><br>
           <div class="input-add">
            <p align="right" text="right"><img src="registration/uploaded-images/logo.jpg" id="printLogo" width="150" height="50" align="left"><span id="printCompanyName" style="max-width: 100px;"></span><br><span id="printCompanyGSTIN" style="max-width: 100px;"></span><br><span id="printCompanyAddress" style="max-width: 100px;"></span></p> 
          </div> 

          <div class="container">
            <div class="centerhalf">
              <div class="">
                <label class="control-label">Registartion Id:</label><input type="text" class="form-control" id="txtPrintRegId">
              </div>
            </div>

            <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Registration date:</label><input type="text" class="form-control" id="txtPrintDate" size="100">
            </div>
          </div>
        </div>
        <br>
          <div class="container">
          <div class="onerow">
            <div class="">
              <label class="control-label">Workshop Title:</label><input type="text" class="form-control" id="txtPrintWorkshopTitle">
            </div>
          </div>
        </div>
          <br>
       
          <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">College Name:</label><input type="text" class="form-control" id="txtPrintCollageName" >
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">College Address:</label><br>
              <!-- <input type="text" class="form-control" id="txtPrintCollageAddress" > -->
              <span id="txtPrintCollageAddress"></span>
            </div>
          </div>
        </div>
        <br>
        <div class="container">
            <div class="groupthree">
              <label class="control-label">Contact Person Name:</label>
              <input type="text" class="form-control" id="txtPrintConPerName">
            </div>

            <div class="groupthree col-sm-6">
              <label class="control-label">Email Id:</label>
              <input type="text" class="form-control" id="txtPrintEmailId">
            </div>

            <div class="groupthree">
              <label class="control-label">Mobile No:</label>
              <input type="text" class="form-control" id="txtPrintMobileNo">
            </div>
        </div>    

            <br>
          <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">Workshop Start Date:</label><input type="text" class="form-control" id="txtPrintStartDate" >
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Workshop End Date:</label><input type="text" class="form-control" id="txtPrintEndDate">
            </div>
          </div>
        </div>

        <br>
          <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">Workshop Conducting Days:</label><input type="text" class="form-control" id="txtPrintWorkshopDays" >
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">No Of Student:</label><input type="text" class="form-control" id="txtPrintNoOfStudent" >
            </div>
          </div>
        </div>
    </td>
  </tr>
</table>


<table id="printTable5">
  <tr>
    <td>
        <br>
        <div class="container">
            <div class="groupthree">
              <label class="control-label">Total Fees:</label>
              <input type="text" class="form-control" id="txtPrintTotalFees">
            </div>

            <div class="groupthree col-sm-6">
              <label class="control-label">Paid Fees:</label>
              <input type="text" class="form-control" id="txtPrintPaidFees">
            </div>

            <div class="groupthree">
              <label class="control-label">Balance:</label>
              <input type="text" class="form-control" id="txtPrintBalence">
            </div>
        </div>     

          <br>
           <div class="container"><br>
            <div class="col-sm-12">
               <p>&nbsp; The particulars furnished above by us are true. During the stay at your organization we will abide the rules and regulations stipulated by you. The total peroid available for doing the Workshop is from ___to__ in the Infy SKY</p><br>
               <b>NOTE:</b> Remittance of the Registration amount and the violation of organization protocols will not be entertained at any cost.<br>
             </div>
          </div>
  
          <br><br><br>
          <div class="container">
          <div class="centerhalf">
            <div class="">
              <p align="left">Signature of Candidate</p>
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <p align="right">Signature of Authority</p>
            </div>
          </div>
        </div>
      </td>
    </tr>
</table>
</div>

</body>
</html>