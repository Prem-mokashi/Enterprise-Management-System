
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
  <title>REGISTRATION | INTERNSHIP REGISTRATION </title>
  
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
  <script src="{{ URL::asset('/js/print.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/JSContent.js') }}"></script>
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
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

  #IPrintimgBioData {
    position: relative;
    margin-left: 100px;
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

#txtPrintArea{
  border: 1px solid #D3D3D3;
  display: inline-block;
  width: 100%;
  height: 40px;
}

#txtPrintIntPlan{
  border: 1px solid #D3D3D3;
  display: inline-block;
  width: 100%;
  height: 50%;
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

// code for geting values for edit_course_his_payment_model  
function getFirstCloumnValue() {
  // alert("hi");
            $('#edit_int_his_payment_model').modal('show');
            // $('#edit_id').val($(this).data("cpay_id"));
            $("#tblIhistory tr").click(function() {

            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            var strImgTag = currentRow.find("td:eq(6)").html();
            $("#payment_edit_id").val(col1);;
            document.getElementById("IPHimgBioData1").src = strImgTag;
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

               var lclIPHImage1 = document.getElementById("txtIPHImage1");
                var lclIPHImage2 = lclIPHImage1.files[0];

                var formData = new FormData();
                formData.append("iphimage1", lclIPHImage2);

                formData.append("payment_edit_id", $("#payment_edit_id").val());

               $.ajax({
                  url: "{{ url('/update_payment_transaction_image/post/internship_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {


                     alert("Image Uploaded successfully");
                        // location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#edit_int_his_payment_model').modal('hide');
                        $('#int_history_model').modal('hide');


                  }
              });
}

// code for geting values for view_payment_model
function getFirstCloumnValue1() {
  // alert("hi");
    $('#view_int_history_model').modal('show');
      $("#tblIhistory tr").click(function() {
            
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            $("#selIPayHisMode1").val(currentRow.find("td:eq(2)").text());
            $("#txtIHisTranId1").val(currentRow.find("td:eq(3)").text());
            $("#txtIPayHisDate1").val(currentRow.find("td:eq(4)").text());
            $("#txtIPayHisAmount1").val(currentRow.find("td:eq(5)").text());
            
            $("#payment_edit_id").val(col1);

            var strImgTag = currentRow.find("td:eq(6)").text();

            document.getElementById("IPHisimgBioData1").src = strImgTag;
            // alert(strImgSrc);
          });
  
}

var lclSlNo = 0 ;

$( document ).ready(function() {
    // $(document).on("click", "#btnPrint", function (e) {
      $("#btnPrint").click(function(){
               
                    // alert("hi");
                     
                      $(" #txtNameOfPage, #printTable5").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('/css/course_print.css') }}", // path to additional css file - use an array [] for multiple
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

 //calculation for payment

    $("#txtIPayAmount").keyup(function () {

      var lclPayAmount = $("#txtIPayAmount").val();
      var lclTotalAmount = $("#txtITotalFees").val();
      var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

      $("#txtIBalance").val(lclTotalAmount1);

      if(lclPayAmount == "") {
        $("#txtIPaidFees").val('0');
      } else {
        $("#txtIPaidFees").val(lclPayAmount);

      }

      if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
        alert("Please Check Entered Amount is Exceeding the Total Amount");
        $("#txtIPaidFees").val('0');
        $("#txtIPayAmount").val('0');
        $("#txtIBalance").val('0');
      }

    });

    $("#txtIPayAmount1").keyup(function () {
      if($("#selRegStatus1").val() ==1 || $("#selRegStatus1").val() ==2){
          var lclPayAmount = $("#txtIPayAmount1").val();
          var lclTotalAmount = $("#txtIEPaidFees1").val();
          alert(lclTotalAmount)
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

          $("#txtIBalance1").val(lclTotalAmount1);

          if(lclPayAmount == "") {
            $("#txtIPaidFees1").val('0');
          } else {
            $("#txtIPaidFees1").val(lclPayAmount);

          }

          if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
            alert("Please Check Entered Amount is Exceeding the Total Amount");
            $("#txtIPaidFees1").val('0');
            $("#txtIPayAmount1").val('0');
            $("#txtIBalance1").val('0');
          }
      } else{
          var lclPayAmount = $("#txtIPayAmount1").val();
          var lclTotalAmount = $("#txtITotalFees1").val();
          var lclTotalPaid = $("#txtIEPaidFees1").val();
          var lclBalance = $("#txtPreviousBalance1").val();

          // var lclTotalAmount = $("#txtPaidFees1").val();

          var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
          // alert(lclTotalPaidAmount);
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

          $("#txtIBalance1").val(lclTotalAmount1);

           if(lclPayAmount == "") {
            $("#txtIPaidFees1").val('0');
            $("#txtIBalance1").val(lclBalance);
            // alert(lclBalance);
          } else {
            $("#txtIPaidFees1").val(lclTotalPaidAmount);

          }

          if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
            alert("Please Check Entered Amount is Exceeding the Total Pay Amount");
            $("#txtIPaidFees1").val('0');
            $("#txtIPayAmount1").val('0');
            
          }
      }
      
    });
    
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {
                if(row.in_status == 0) {
                
                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_int\" data-in_id=\"" + row.in_id + "\" data-in_reg_id=\"" + row.in_reg_id + "\" data-in_student_fullname=\"" + row.in_student_fullname + "\" data-in_stu_email=\"" + row.in_stu_email + "\" data-in_stu_photo=\"" + row.in_stu_photo + "\" data-in_stu_phone_no=\"" + row.in_stu_phone_no + "\" data-in_duration=\"" + row.in_duration + "\" data-in_reg_date=\"" + row.in_reg_date + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-in_id=\"" + row.in_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-in_id=\"" + row.in_id + "\" data-in_reg_id=\"" + row.in_reg_id + "\" data-in_student_fullname=\"" + row.in_student_fullname + "\" data-in_stu_email=\"" + row.in_stu_email + "\" data-in_stu_photo=\"" + row.in_stu_photo + "\" data-in_stu_phone_no=\"" + row.in_stu_phone_no + "\"  data-in_duration=\"" + row.in_duration + "\" data-in_reg_date=\"" + row.in_reg_date + "\"><span class=\"fa fa-print\"></span></button> " +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-send\" data-row-in_id=\"" + row.in_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                }
                else {
                  return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_int\" data-in_id=\"" + row.in_id + "\" data-in_reg_id=\"" + row.in_reg_id + "\" data-in_student_fullname=\"" + row.in_student_fullname + "\" data-in_stu_email=\"" + row.in_stu_email + "\" data-in_stu_photo=\"" + row.in_stu_photo + "\" data-in_stu_phone_no=\"" + row.in_stu_phone_no + "\" data-in_duration=\"" + row.in_duration + "\" data-in_reg_date=\"" + row.in_reg_date + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-in_id=\"" + row.in_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-in_id=\"" + row.in_id + "\" data-in_reg_id=\"" + row.in_reg_id + "\" data-in_student_fullname=\"" + row.in_student_fullname + "\" data-in_stu_email=\"" + row.in_stu_email + "\" data-in_stu_photo=\"" + row.in_stu_photo + "\" data-in_stu_phone_no=\"" + row.in_stu_phone_no + "\"  data-in_duration=\"" + row.in_duration + "\" data-in_reg_date=\"" + row.in_reg_date + "\"><span class=\"fa fa-print\"></span></button> " +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-msg-sent\" data-row-in_id=\"" + row.in_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                }

               },
               "image1": function(column, row) {
                    if (row.in_stu_photo != "") {
                        return '<img height="60" width="60" src="' + row.in_stu_photo + '"';
                        }
             }
           }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit_int").click(function (e) {
                // alert("hi");
                 $('#edit_id').val($(this).data("in_id"));
                 $('#txtIFullName1').val($(this).data("in_student_fullname"));
                 $('#txtIEmail1').val($(this).data("in_stu_email"));
                 $('#txtIMobile1').val($(this).data("in_stu_phone_no"));
                 $('#txtIDuration1').val($(this).data("in_duration"));
                 $('#txtIRegDate1').val($(this).data("in_reg_date"));
                 $('#txtIUniqueId1').val($(this).data("in_reg_id"));
                 $('#IimagePath1').val($(this).data("in_stu_photo"));
                 document.getElementById("IimgBioData1").src = $(this).data("in_stu_photo");
                 $('#edit_int_model').modal('show');
                  var formData = new FormData();

                        formData.append("inputVal", $(this).data("in_id"));
                    // alert($(this).data("in_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_internship_data/post/internship_reg') }}",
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
                                $("#selCompanyAddress1").val(lclObj[i].in_company_name);
                                $("#selRegStatus1").val(lclObj[i].in_reg_status);
                                $("#selField1").val(lclObj[i].in_field_name);
                                $("#selCollage1").val(lclObj[i].in_clg_name);
                                $("#selDepartment1").val(lclObj[i].in_department);
                                $("#selSem1").val(lclObj[i].in_semester);
                                $("#txtIntPlan1").val(lclObj[i].in_internship_plan);
                                $("#txtITotalFees1").val(lclObj[i].in_total_fees);
                                $("#txtIEPaidFees1").val(lclObj[i].in_fees_paid);
                                $("#txtIBalance1").val(lclObj[i].in_fees_bal);
                                $("#txtArea1").val(lclObj[i].in_area);
                                $("#txtCity1").val(lclObj[i].in_city);
                                $("#txtPinCode1").val(lclObj[i].in_pincode);
                                $("#txtState1").val(lclObj[i].in_state);
                                $("#txtCountry1").val(lclObj[i].in_country);
                                $("#txtPerArea1").val(lclObj[i].in_per_area);
                                $("#txtPerCity1").val(lclObj[i].in_per_city);
                                $("#txtPerPinCode1").val(lclObj[i].in_per_pincode);
                                $("#txtPerState1").val(lclObj[i].in_per_state);
                                $("#txtPerCountry1").val(lclObj[i].in_per_country);
                                $("#txtCompanyName1").val(lclObj[i].in_company_name);
                                $("#txtGstin1").val(lclObj[i].in_gstin);
                                $("#txtContact1").val(lclObj[i].in_contact);
                                $("#txtEmail1").val(lclObj[i].in_email);
                                $("#txtCompanyAddress1").val(lclObj[i].in_company_address);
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

                          $.post('delete/post/internship_reg', {

                            id: $(this).data("row-in_id"),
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
                        // alert(lclJSON[i].adm_gstin);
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
                        // alert(lclJSON[i].adm_gstin);
                        $("#txtCompanyName1").val(lclJSON[i].adm_company_name);
                        $("#txtGstin1").val(lclJSON[i].adm_gstin);
                        $("#txtEmail1").val(lclJSON[i].adm_email);
                        $("#txtContact1").val(lclJSON[i].adm_contact_no);
                        $("#txtCompanyAddress1").val(lclJSON[i].adm_address);
                      }
                  }
                });
               });

               $(".command-send").click(function() {
                refreshAdd();
                 $("#txtSMSID").val($(this).data("row-in_id"));
                 $('#sms_email').modal('show');

               });

               $(".command-print").click(function() {

                 $('#txtPrintFullName').val($(this).data("in_student_fullname"));
                 $('#txtPrintEmail').val($(this).data("in_stu_email"));
                 $('#txtPrintMobile').val($(this).data("in_stu_phone_no"));
                 $('#txtPrintDuration').val($(this).data("in_duration"));
                 // $('#txtPrintCollage').val($(this).data("in_clg_name"));
                 $('#txtPrintDate').val($(this).data("in_reg_date"));
                 $('#txtPrintRegId').val($(this).data("in_reg_id"));
                 $('#IPrintimgBioData').val($(this).data("in_stu_photo"));
                 document.getElementById("IPrintimgBioData").src = $(this).data("in_stu_photo");
                 // $('#edit_int_model').modal('show');

                     var formData = new FormData();

                        formData.append("inputVal", $(this).data("in_id"));
                    // alert($(this).data("in_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_internship_data/post/internship_reg') }}",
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

                                $("#txtPrintIntPlan").html(lclObj[i].in_internship_plan);
                                $("#txtPrintCollage").val(lclObj[i].in_clg_name);
                                $("#txtPrintDepartment").val(lclObj[i].in_department);
                                $("#txtPrintSem").val(lclObj[i].in_semester);

                                $("#txtPrintTotalFees").val(lclObj[i].in_total_fees);
                                $("#txtPrintPaidFees").val(lclObj[i].in_fees_paid);
                                $("#txtPrintBalence").val(lclObj[i].in_fees_bal);
                                $("#txtPrintArea").html(lclObj[i].in_area);
                                $("#txtPrintCity").val(lclObj[i].in_city);
                                $("#txtPrintPinCode").val(lclObj[i].in_pincode);
                                $("#txtPrintState").val(lclObj[i].in_state);
                                $("#txtPrintCountry").val(lclObj[i].in_country);
                                $("#printCompanyName").text(lclObj[i].in_company_name);
                                $("#printCompanyGSTIN").text(lclObj[i].in_gstin);
                                $("#printCompanyAddress").text(lclObj[i].in_company_address);

                              }
                              $("#btnPrint").click();
                           }
   
                        });
                        
                });

             });

            $("#command-add-int").click(function() {
                refreshAdd(); 
                $('#add_int_model').modal('show');
            });
            
            $("#btn_pay_int").click(function() {
              if($("#txtITotalFees").val() == 0){
                alert("Please Enter Total Amount Then Proceed For Payment."); 
                return false;   
              }
               $('#int_payment_model').modal('show');
            });

            $("#btn_his_int").click(function() {
              $('#int_history_model').modal('show');
            });

            $("#btn_edit_his_int").click(function() {
            // alert("hi"); 
              $('#int_history_model').modal('show');

                ajaxIntPayHistory("edit");

            });

             $("#btn_edit_pay_int_his").click(function() {
              if($("#txtIPHImage1").val() == ""){
                alert("Please Select Transaction Image.");
                return false;
              } else{
                updatePaymentHistoryImage();
              }
            });

            $("#btn_edit_pay_int").click(function() {
              refreshAdd();
               if($("#txtITotalFees1").val() == 0){
                alert("Please Enter Total Amount Then Proceed For Payment."); 
                return false;   
              } 
               $('#edit_int_payment_model').modal('show');
            });

              $("#btn_edit_add_pay_int").click(function() {
              
              if( $('#selIPayMode1').val() == "" ){
                  alert("Please Select Payment Mode.");
                  $('#selIPayMode1').focus();
                  return false;
              } 
              
              if( $('#txtITranId1').val() == "" ){
                  alert("Please Enter Transaction ID.");
                  $('#txtITranId1').focus();
                  return false;
              } 

              if( $('#txtIPayDate1').val() == "" ){
                  alert("Please Enter Payment Date.");
                  $('#txtIPayDate1').focus();
                  return false;
              } 

              if( $('#txtIPayAmount1').val() == ""){
                  alert("Please Enter Amount.");
                  $('#txtIPayAmount1').focus();
                  return false;
              } 

              if( $('#txtIPImage1').val() == ""){
                  alert("Please Select Image.");
                  $('#txtIPImage1').focus();
                  return false;
              }
                // ajaxCoursePay("add");
                $('#edit_int_payment_model').modal('hide');

            });

            $("#btn_add_internship").click(function() {
              if( $('#txtIFullName').val().trim().length <=0 ){
                  alert("Please Enter FullName.");
                  $('#txtIFullName').focus();
                  return false;
              } 

              if( $('#txtIEmail').val().trim().length <=0 ){
                  alert("Please Enter Email Id.");
                  $('#txtIEmail').focus();
                  return false;
              }

              if(!validateEmail($('#txtIEmail').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtIEmail').focus();
                  return false;
              }

              if( $('#txtIMobile').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtIMobile').focus();
                  return false;
              } 

              if( $('#txtIImage').val() == ""){
                  alert("Please Select Image.");
                  $('#txtIImage').focus();
                  return false;
              } 

              if( $('#selCollage').val().trim().length <=0 ){
                  alert("Please select Collage Name.");
                  $('#selCollage').focus();
                  return false;
              }

              
              if( $('#txtIntPlan').val().trim().length <=0 ){
                  alert("Please Enetr Internship Plan.");
                  $('#txtIntPlan').focus();
                  return false;
              }

              if( $('#selCompanyAddress').val().trim().length <=0 ){
                  alert("Please Select Comapany Address.");
                  $('#selCompanyAddress').focus();
                  return false;
              }

              if( $('#selRegStatus').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus').focus();
                  return false;
              }

              if( $('#txtIDuration').val().trim().length <=0 ){
                  alert("Please Enter Internship Duration.");
                  $('#txtIDuration').focus();
                  return false;
              } 

              if( $('#txtIRegDate').val().trim().length <=0 ){
                  alert("Please Enter Internship Reg Date.");
                  $('#txtIRegDate').focus();
                  return false;
              } 


              if( $('#selCollage').val().trim().length <=0 ){
                  alert("Please select Collage Name.");
                  $('#selCollage').focus();
                  return false;
              }

              if( $('#selDepartment').val().trim().length <=0 ){
                  alert("Please select Department.");
                  $('#selDepartment').focus();
                  return false;
              }

              if( $('#selSem').val().trim().length <=0 ){
                  alert("Please select Semester.");
                  $('#selSem').focus();
                  return false;
              }

              if( $('#txtArea').val().trim().length <=0 ){
                  alert("Please Enter Area.");
                  $('#txtArea').focus();
                  return false;
              } 

              if( $('#txtCity').val().trim().length <=0 ){
                  alert("Please Enter City.");
                  $('#txtCity').focus();
                  return false;
              }

              if( $('#txtPinCode').val().trim().length <=0 ){
                  alert("Please Enter PinCode.");
                  $('#txtPinCode').focus();
                  return false;
              } 

              if( $('#txtState').val().trim().length <=0 ){
                  alert("Please Enter State.");
                  $('#txtState').focus();
                  return false;
              } 

              if( $('#txtCountry').val().trim().length <=0 ){
                  alert("Please Enter Country.");
                  $('#txtCountry').focus();
                  return false;
              }

              if( $('#txtPerArea').val().trim().length <=0 ){
                  alert("Please Enter Perment Area.");
                  $('#txtPerArea').focus();
                  return false;
              } 

              if( $('#txtPerCity').val().trim().length <=0 ){
                  alert("Please Enter City.");
                  $('#txtPerCity').focus();
                  return false;
              }

              if( $('#txtPerPinCode').val().trim().length <=0 ){
                  alert("Please Enter PinCode.");
                  $('#txtPerPinCode').focus();
                  return false;
              } 

              if( $('#txtPerState').val().trim().length <=0 ){
                  alert("Please Enter State.");
                  $('#txtPerState').focus();
                  return false;
              } 

              if( $('#txtPerCountry').val().trim().length <=0 ){
                  alert("Please Enter Country.");
                  $('#txtPerCountry').focus();
                  return false;
              }

              if( $('#txtIntPlan').val().trim().length <=0 ){
                  alert("Please Enetr Internship Plan.");
                  $('#txtIntPlan').focus();
                  return false;
              }

              if( $('#selCompanyAddress').val().trim().length <=0 ){
                  alert("Please Select Comapany Address.");
                  $('#selCompanyAddress').focus();
                  return false;
              }

              if( $('#selRegStatus').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus').focus();
                  return false;
              }

              if( $('#txtITotalFees').val() == 0 ){
                  alert("Please Enter Total Fees.");
                  $('#txtITotalFees').focus();
                  return false;
              }
                $("#btn_add_internship").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit_internship").click(function() {
               if( $('#txtIFullName1').val().trim().length <=0 ){
                  alert("Please Enter FullName.");
                  $('#txtIFullName1').focus();
                  return false;
              } 

              if( $('#txtIEmail1').val().trim().length <=0 ){
                  alert("Please Enter Email Id.");
                  $('#txtIEmail1').focus();
                  return false;
              }

              if(!validateEmail($('#txtIEmail1').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtIEmail1').focus();
                  return false;
              }

              if( $('#txtIMobile1').val().trim().length <10 ){
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtIMobile1').focus();
                  return false;
              } 

              if( $("#IimgBioData1").attr('src') == "utility/img/no_image.png") {
                    alert("Please Select Image");
                    $("#IimgBioData1").focus();
                    return false;
              }

              if( $('#selCollage1').val().trim().length <=0 ){
                  alert("Please select Collage Name.");
                  $('#selCollage1').focus();
                  return false;
              }


              if( $('#selCompanyAddress1').val().trim().length <=0 ){
                  alert("Please Select Comapany Address.");
                  $('#selCompanyAddress1').focus();
                  return false;
              }


              if( $('#txtIDuration1').val().trim().length <=0 ){
                  alert("Please Enter Internship Duration.");
                  $('#txtIDuration1').focus();
                  return false;
              } 

              if( $('#txtIntPlan1').val().trim().length <=0 ){
                  alert("Please Enetr Internship Plan.");
                  $('#txtIntPlan1').focus();
                  return false;
              }

              if( $('#txtIRegDate1').val().trim().length <=0 ){
                  alert("Please Enter Internship Reg Date.");
                  $('#txtIRegDate1').focus();
                  return false;
              } 

              
              if( $('#selRegStatus1').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus1').focus();
                  return false;
              }
                $("#btn_edit_internship").prop("disabled", true);

                ajaxAction("edit");
            });

            $("#btn_add_pay_int").click(function() {
              
              if( $('#selIPayMode').val().trim().length <=0 ){
                  alert("Please Select Payment Mode.");
                  $('#selIPayMode').focus();
                  return false;
              } 
              
              if( $('#txtITranId').val().trim().length <=0 ){
                  alert("Please Enter Transaction ID.");
                  $('#txtITranId').focus();
                  return false;
              } 

              if( $('#txtIPayDate').val().trim().length <=0 ){
                  alert("Please Enter Payment Date.");
                  $('#txtIPayDate').focus();
                  return false;
              } 

              if( $('#txtIPayAmount').val().trim().length <=0 ){
                  alert("Please Enter Amount.");
                  $('#txtIPayAmount').focus();
                  return false;
              } 

              if( $('#txtIPImage').val() == ""){
                  alert("Please Select Image.");
                  $('#txtIPImage').focus();
                  return false;
              } 
                // ajaxCoursePay("add");
                $('#int_payment_model').modal('hide');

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
                  
                    // alert($(this).data("wreg_id"));
                    var formData = new FormData();
                     formData.append("inputVal", $("#txtSMSID").val());
                    // alert($("#txtSMSID").val());
                    formData.append("txtSMS", $("#txtSendSms").val());
                    formData.append("txtMail", $("#txtSendEmail").val());

                         $.ajaxSetup({
                            headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                          });
                        $.ajax({
                            url: "{{ url('/send_sms_details/post/internship_reg') }}",
                            method: 'post',
                            data: {
                              formData
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {

                              alert("SMS SEND  SUCCESSFULL");
                               location.reload();
                            $("#dataRecord").bootgrid('reload');
                            $('#sms_email').modal('hide');
                            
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

               var lclImage1 = document.getElementById("txtIImage");
        

              
                var formData = new FormData();
                 if($("#txtIPImage").val() != ""){
                 var lclIPImage1 = document.getElementById("txtIPImage");
                 var lclIPImage2 = lclIPImage1.files[0];
                formData.append("ipimage", lclIPImage2);
                 $("#IPimagePath").val('');  
                formData.append("IPimagePath", $("#IPimagePath").val());

              } else{
                 // $("#IPimagePath").val('');  
                 formData.append("IPimagePath", $("#IPimagePath").val());
              }
                var lclImage2 = lclImage1.files[0];

                formData.append("intimage", lclImage2);
                formData.append("ipimage", lclIPImage2);

                // formData.append("action", action);

               formData.append("txtIFullName", $('#txtIFullName').val());
               formData.append("txtIEmail", $('#txtIEmail').val());
               formData.append("txtIMobile", $('#txtIMobile').val());
               formData.append("selField", $('#selField').val());
               formData.append("selCollage", $('#selCollage').val());
               formData.append("selDepartment", $('#selDepartment').val());
               formData.append("selSem", $('#selSem').val());
               formData.append("selCompanyAddress", $('#selCompanyAddress').val());
               formData.append("txtGstin", $('#txtGstin').val());
               formData.append("txtEmail", $('#txtEmail').val());
               formData.append("txtContact", $('#txtContact').val());
               formData.append("txtCompanyAddress", $('#txtCompanyAddress').val());
               formData.append("txtIntPlan", $('#txtIntPlan').val());
               formData.append("txtIDuration", $('#txtIDuration').val());
               formData.append("txtIRegDate", $('#txtIRegDate').val());
               formData.append("selRegStatus", $('#selRegStatus').val());
               formData.append("txtITotalFees", $('#txtITotalFees').val());
               formData.append("txtIPaidFees", $('#txtIPaidFees').val());
               formData.append("txtIBalance", $('#txtIBalance').val());
               formData.append("selIPayMode", $('#selIPayMode').val());
               formData.append("txtITranId", $('#txtITranId').val());
               formData.append("txtIPayDate", $('#txtIPayDate').val());
               formData.append("txtIPayAmount", $('#txtIPayAmount').val());
               formData.append("txtArea", $('#txtArea').val());
               formData.append("txtCity", $('#txtCity').val());
               formData.append("txtPinCode", $('#txtPinCode').val());
               formData.append("txtState", $('#txtState').val());
               formData.append("txtCountry", $('#txtCountry').val());
               formData.append("txtPerArea", $('#txtPerArea').val());
               formData.append("txtPerCity", $('#txtPerCity').val());
               formData.append("txtPerPinCode", $('#txtPerPinCode').val());
               formData.append("txtPerState", $('#txtPerState').val());
               formData.append("txtPerCountry", $('#txtPerCountry').val());

               $.ajax({
                  url: "{{ url('/insert/post/internship_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#btn_add_internship").prop("disabled", true);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_int_model').modal('hide');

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
              if($("#txtIImage1").val() != ""){
                 var lclImage1 = document.getElementById("txtIImage1");
                 var lclImage2 = lclImage1.files[0];
                formData.append("intimage1", lclImage2);
                $("#IimagePath1").val(''); 
              } 
              if($("#txtIPImage1").val() != ""){
                 var lclIPImage1 = document.getElementById("txtIPImage1");
                 var lclIPImage2 = lclIPImage1.files[0];
                formData.append("ipimage1", lclIPImage2);
                 $("#IPimagePath1").val('');  
                formData.append("IPimagePath1", $("#IPimagePath1").val());1 
              } else {
                   // $("#CPimagePath").val('');  
                 formData.append("IPimagePath1", $("#IPimagePath1").val());
              }
                formData.append("IimagePath1", $("#IimagePath1").val());
                formData.append("action", action);
                formData.append("edit_id", $("#edit_id").val());

              formData.append("txtIUniqueId1", $("#txtIUniqueId1").val());
               formData.append("txtIFullName1", $('#txtIFullName1').val());
               formData.append("txtIEmail1", $('#txtIEmail1').val());
               formData.append("txtIMobile1", $('#txtIMobile1').val());
               formData.append("selField1", $('#selField1').val());
               formData.append("selCollage1", $('#selCollage1').val());
               formData.append("selCompanyAddress1", $('#selCompanyAddress1').val());
               formData.append("selDepartment1", $('#selDepartment1').val());
               formData.append("selSem1", $('#selSem1').val());
               formData.append("txtIntPlan1", $('#txtIntPlan1').val());
               formData.append("txtIDuration1", $('#txtIDuration1').val());
               formData.append("txtCompanyName1", $('#txtCompanyName1').val());
               formData.append("txtGstin1", $('#txtGstin1').val());
               formData.append("txtEmail1", $('#txtEmail1').val());
               formData.append("txtContact1", $('#txtContact1').val());
               formData.append("txtCompanyAddress1", $('#txtCompanyAddress1').val());
               formData.append("txtIRegDate1", $('#txtIRegDate1').val());
               formData.append("selRegStatus1", $('#selRegStatus1').val());
               formData.append("txtITotalFees1", $('#txtITotalFees1').val());
               // formData.append("txtIPaidFees1", $('#txtIPaidFees1').val());
               formData.append("txtIBalance1", $('#txtIBalance1').val());
               formData.append("selIPayMode1", $('#selIPayMode1').val());
               formData.append("txtITranId1", $('#txtITranId1').val());
               formData.append("txtIPayDate1", $('#txtIPayDate1').val());
               formData.append("txtIPayAmount1", $('#txtIPayAmount1').val());

               if($("#txtIPaidFees1").val() == ""){
                formData.append("txtIEPaidFees1", $('#txtIEPaidFees1').val());
              } else{
                formData.append("txtIEPaidFees1", $('#txtIPaidFees1').val());
              }
               
               formData.append("txtIPUniqueId1", $("#txtIPUniqueId1").val());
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
                // formData.append("creg_id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/internship_reg') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit_internship").prop("disabled", false);

                      location.reload();
                      $('#edit_int_model').modal('hide');
                     
                  }
              });
             }
            }


    function ajaxIntPayHistory(action) {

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
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);
                            $("input[type=checkbox]").prop('checked',false);
                            var count = 0;
                             for(var i = 0; i < lclObj.length; i++) {
                              count++;
                                // alert(lclObj[i].ipay_ig_id);
                                $("#tblIhistory").append("<tr><td style='display:none;'>"+lclObj[i].ipay_id+"</td><td>"+count+"</td><td>"+lclObj[i].ipay_payment_mode+"</td><td>"+lclObj[i].ipay_transaction_id+"</td><td>"+lclObj[i].ipay_pay_date+"</td><td>"+lclObj[i].ipay_amount+"</td><td style='display:none;'>"+lclObj[i].ipay_pay_image+"</td><td><a href='"+lclObj[i].ipay_pay_image+"' target='_blank'><img src="+lclObj[i].ipay_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].ipay_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td><td onclick='getFirstCloumnValue();'><button class='pay_history_edit' type='button' id="+lclObj[i].ipay_id+"><span class='fa fa-pencil'></span></button></td><td onclick='getFirstCloumnValue1();'><button type='button' class='view_history' id="+lclObj[i].ipay_id+"><span class='fa fa-eye'></span</button></td></tr>")
                             }

                  }
              });
            }
        }
          
        function refreshAdd() {
          $("#IimgBioData").attr('src', 'uploaded-images/img/no_image.png');
          $("#txtIImage").val("");
          $("#txtIFullName").val(""); 
          $("#txtIEmail").val("");     
          $("#txtIMobile").val("");     
          $("#selField").val("");
          $("#selCollage").val("");
          $("#selDepartment").val("");     
          $("#selSem").val("");           
          $("#txtIDuration").val("");     
          $("#txtIRegDate").val("");
          $("#selRegStatus").val("");          
          $("#txtITotalFees").val("0");     
          $("#txtIPaidFees").val("");     
          $("#txtIBalance").val("");     
          $("#txtIFullName").val("");
          $("#selIPayMode").val("");
          $("#txtITranId").val("");
          $("#txtIPayDate").val("");
          $("#txtIPayAmount").val("0"); 
          $("#txtIPImage").val("");
          $("#IPimgBioData").attr('src', 'uploaded-images/img/no_image.png');   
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



<div id="div-internship" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-int" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Internship</button></div>


                  <div id="table-internship" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="in_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="in_reg_id">Registration Id</th>
                              <th data-column-id="in_student_fullname">Student Name</th>
                              <th data-column-id="in_stu_email">Email Id</th>
                              <th data-column-id="in_stu_photo" data-formatter="image1">Photo</th>
                              <th data-column-id="in_stu_phone_no">Mobile No</th>
                              <th data-column-id="in_duration">Duration</th>
                              <th data-column-id="in_reg_date">Registration Date</th>
                              <th data-column-id="in_status" data-visible="false"></th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->in_id}}</td>
                                   <td>{{$details->in_reg_id}}</td>
                                   <td>{{$details->in_student_fullname}}</td>
                                   <td>{{$details->in_stu_email}}</td>
                                   <td>{{$details->in_stu_photo}}</td>
                                   <td>{{$details->in_stu_phone_no}}</td>
                                   <td>{{$details->in_duration}}</td>
                                   <td>{{$details->in_reg_date}}</td>
                                   <td>{{$details->in_status}}</td>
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


              <div class="row">
                <div class="col-sm-12">

                  <div class="col-sm-9">
                    <div class="form-group">
                        <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtIFullName" name="txtIFullName" autofocus onkeypress="return isAlpha(event);">
                    </div>

                    <div class="form-group">
                        <label class="control-label">Email Id:*</label>
                        <input type="text" class="form-control" id="txtIEmail" name="txtIEmail" autofocus>
                    </div>

                  </div>

                  <div class="col-sm-3">
                      <div class="form-group">
                          <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IimgBioData', 1)"></i>
                          <input type='file' name="txtIImage" id="txtIImage" onchange="readAttachImage(this,'IimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="IimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IimgBioData" onclick="openUpload('txtIImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="IimagePath" id="IimagePath">
                      </div>
                    </div>
                  </div>
                </div>

          <div class="row">
              <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                      <label class="control-label">Mobile No:*</label>
                      <input type="text" class="form-control" id="txtIMobile" name="txtIMobile" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-6">
                      <label class="control-label">Field Name:*</label>
                      <select class="form-control" id="selField" name="selField" autofocus>
                          <option value="">Select Field:</option>
                         @foreach($lclCourse as $course)
                           <option value="{{ $course->cr_course_name}}">{{ $course->cr_course_name }}</option>
                        @endforeach

                      </select>
                  </div>
              </div>
          </div>

               <div class="form-group col-sm-6">
                  <label class="control-label">College Name:*</label>
                  <select class="form-control" id="selCollage" name="selCollage" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach
                  </select>
                </div>


                <div class="form-group col-sm-6">
                  <label class="control-label"> Education*</label>
                  <select class="form-control" id="selDepartment" name="selDepartment" autofocus>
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

                  <div class="form-group col-sm-6">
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


              <div class="col-sm-12">
                  <label for="txtPermanentAdress" class="control-label">Corresponding Address:*</label>
              </div>

              <div class="row">
                <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Address:</label>
                        <textarea class="form-control" id="txtArea" name="txtArea"></textarea>
                    </div>

                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">City:</label>
                      <input type="text" class="form-control" id="txtCity" name="txtCity">
                    </div>

                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">PinCode:</label>
                      <input type="text" class="form-control" id="txtPinCode" name="txtPinCode" onkeypress="return isNumber(event);" maxlength="6">
                  </div>
                </div>
              </div>

                <div class="row">
                  <div class="col-sm-12">
                     <div class="form-group col-sm-6">
                        <label for="name" class="control-label">State:</label>
                        <input type="text" class="form-control" id="txtState" name="txtState">
                    </div>

                    <div class="form-group col-sm-6">
                        <label for="name" class="control-label">Country:</label>
                        <input type="text" class="form-control" id="txtCountry" name="txtCountry">
                    </div>
                  </div>
                </div>

                   <div class="row">
                    <div class="col-sm-12">
                    <div class="formFieldWrap col-sm-6">    
                          <input type="checkbox" name="chkSameAsAbove" id="chkSameAsAbove"onclick="copyadd();" >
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
                    <textarea class="form-control" id="txtPerArea" name="txtPerArea">
                    </textarea>
                  </div>
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">City:</label>
                    <input type="text" class="form-control" id="txtPerCity" name="txtPerCity">
                  </div>
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">PinCode:</label>
                    <input type="text" class="form-control" id="txtPerPinCode" name="txtPerPinCode" onkeypress="return isNumber(event);" maxlength="6">
                  </div>
                </div>
              </div>

              <div class="row">
                  <div class="col-sm-12">

                   <div class="form-group col-sm-6">
                    <label for="name" class="control-label">State:</label>
                    <input type="text" class="form-control" id="txtPerState" name="txtPerState">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Country:</label>
                    <input type="text" class="form-control" id="txtPerCountry" name="txtPerCountry">
                  </div>
                  </div>
                </div>

                  <div class="form-group col-sm-6">
                  <label for="name" class="control-label">Internship Plan *</label>
                  <textarea name="txtIntPlan" id="txtIntPlan" class="form-control" autofocus></textarea> 
                 </div>

                 <div class="form-group col-sm-6">
                  <label for="name" class="control-label">Duration *</label>
                  <input type="text" class="form-control" id="txtIDuration" name="txtIDuration" placeholder="Duration In Weeks">
                 </div>

                <div class="row">
                <div class="col-sm-12">
                 <div class="form-group col-sm-6">
                    <label class="control-label">Registration Date:*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIRegDate" name="txtIRegDate">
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
                        <input type="text" class="form-control" id="txtITotalFees" name="txtITotalFees" onkeypress="return isNumber(event);">
                      </div>

                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Paid Fees:*</label>
                        <input type="text" class="form-control" id="txtIPaidFees" name="txtIPaidFees" onkeypress="return isNumber(event);" readonly>
                      </div>

                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Balance:</label>
                        <input type="text" class="form-control" id="txtIBalance" name="txtIBalance" readonly>
                      </div>
                    </div>
                 </div>

                  <input type="hidden" class="form-control" id="txtCompanyName" name="txtCompanyName">
                  <input type="hidden" class="form-control" id="txtGstin" name="txtGstin">
                  <input type="hidden" class="form-control" id="txtEmail" name="txtEmail">
                  <input type="hidden" class="form-control" id="txtContact" name="txtContact">
                  <input type="hidden" class="form-control" id="txtCompanyAddress" name="txtCompanyAddress">

                 <div class="form-group col-sm-12">
                  <button type="button" id="btn_pay_int" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_his_int" class="btn btn-primary">Payment History</button>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                  <button type="button" id="btnPrint" class="btn btn-primary" style="display: none;">Print</button>
                  <button type="button" id="btn_add_internship" class="btn btn-primary">Save</button>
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
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

            <div class="row">
                <div class="col-sm-12">

                  <div class="col-sm-9">
                    <div class="form-group">
                        <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtIFullName1" name="txtIFullName1" autofocus onkeypress="return isAlpha(event);">
                    </div>

                    <div class="form-group">
                        <label class="control-label">Email Id:*</label>
                        <input type="text" class="form-control" id="txtIEmail1" name="txtIEmail1" autofocus>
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
                  <div class="form-group col-sm-6">
                  <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtIMobile1" name="txtIMobile1" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-6">
                  <label class="control-label">Field Name:*</label>
                  <select class="form-control" id="selField1" name="selField1" autofocus>
                      <option value="">Select Field:</option>
                       @foreach($lclCourse as $course)
                           <option value="{{ $course->cr_course_name}}">{{ $course->cr_course_name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>

                <div class="form-group col-sm-6">
                  <label class="control-label">College Name:*</label>
                  <select class="form-control" id="selCollage1" name="selCollage1" autofocus>
                      <option value="">Select Collage:</option>
                      @foreach($lclCollage as $clg)
                           <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                        @endforeach
                    </select>
                  </div>

                 <div class="form-group col-sm-6">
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

                  <div class="form-group col-sm-6">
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

                <div class="col-sm-12">
                      <label for="txtPermanentAdress" class="control-label">Corresponding Address:*</label>
                    </div>

                  <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Address:</label>
                    <textarea class="form-control" id="txtArea1" name="txtArea1"></textarea>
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
                    <textarea class="form-control" id="txtPerArea1" name="txtPerArea1">
                    </textarea>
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

                    <div class="form-group col-sm-6">
                  <label for="name" class="control-label">Internship Plan *</label>
                  <textarea name="txtIntPlan1" id="txtIntPlan1" class="form-control" autofocus></textarea> 
                 </div>

                 <div class="form-group col-sm-6">
                  <label for="name" class="control-label">Duration *</label>
                  <input type="text" class="form-control" id="txtIDuration1" name="txtIDuration1">
                 </div>

                <div class="row">
                <div class="col-sm-12">
                 <div class="form-group col-sm-6">
                    <label class="control-label">Registration Date:*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIRegDate1" name="txtIRegDate1">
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
                        <input type="text" class="form-control" id="txtITotalFees1" name="txtITotalFees1" onkeypress="return isNumber(event);" readonly>
                      </div>

                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Paid Fees:*</label>
                        <input type="text" class="form-control" id="txtIPaidFees1" name="txtIPaidFees1" onkeypress="return isNumber(event);" readonly>
                        <input type="text" class="form-control" id="txtIEPaidFees1" name="txtIEPaidFees1" onkeypress="return isNumber(event);" readonly>
                      </div>

                      <div class="form-group col-sm-4">
                        <label for="name" class="control-label">Balance:</label>
                        <input type="text" class="form-control" id="txtIBalance1" name="txtIBalance1" readonly>
                      </div>
                        <input type="hidden" name="txtIUniqueId1" id="txtIUniqueId1">
                    </div>
                     <input type="hidden" name="txtID" id="txtID">
                 </div>

                 <div style="display: none;">
                    <input type="text" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                    <input type="text" class="form-control" id="txtGstin1" name="txtGstin1">
                    <input type="text" class="form-control" id="txtEmail1" name="txtEmail1">
                    <input type="text" class="form-control" id="txtContact1" name="txtContact1">
                    <input type="text" class="form-control" id="txtCompanyAddress1" name="txtCompanyAddress1">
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
                      @foreach($lclCPayment as $cpay)
                           <option value="{{ $cpay->pm_payment}}">{{ $cpay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtITranId" name="txtITranId" autofocus>
                  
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
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IPimgBioData', 1)"></i>
                          <input type='file' name="txtIPImage" id="txtIPImage" onchange="readAttachImage(this,'IPimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="IPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IPimgBioData" onclick="openUpload('txtIPImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="IPimagePath" id="IPimagePath" value="NoImage">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add_pay_int" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="edit_int_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 
                  <select class="form-control" id="selIPayMode1" name="selIPayMode1" autofocus>
                      <option value="">Select Payment Mode:</option>
                      @foreach($lclCPayment as $cpay)
                           <option value="{{ $cpay->pm_payment}}">{{ $cpay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtITranId1" name="txtITranId1" autofocus>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIPayDate1" name="txtIPayDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtIPayAmount1" name="txtIPayAmount1" autofocus>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IPimgBioData1', 1)"></i>
                          <input type='file' name="txtIPImage1" id="txtIPImage1" onchange="readAttachImage(this,'IPimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="IPimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IPimgBioData1" onclick="openUpload('txtIPImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="IPimagePath1" id="IPimagePath1" value="NoImage">
                      </div>
                  </div>
                </div>

                 <input type="hidden" name="
                 txtIPUniqueId1" id="txtIPUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_add_pay_int" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="int_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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

<div id="edit_int_his_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('IPHimgBioData1', 1)"></i>
                          <input type='file' name="txtIPHImage1" id="txtIPHImage1" onchange="readAttachImage(this,'IPHimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="IPHimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="IPHimgBioData1" 
                          onclick="openUpload('txtIPHImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="IPHimagePath1" id="IPHimagePath1">
                      </div>
                  </div>
          

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_pay_int_his" class="btn btn-primary">Update Payment</button>
                </div>
              
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="view_int_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 <input type="text" class="form-control" id="selIPayHisMode1" name="selIPayHisMode1" readonly>

                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtIHisTranId1" name="txtIHisTranId1" readonly>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtIPayHisDate1" name="txtIPayHisDate1" readonly>
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtIPayHisAmount1" name="txtIPayHisAmount1" readonly>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                      
                          <input type='file' name="txtIPHisImage1" id="txtIPHisImage1" onchange="readAttachImage(this,'IPHisimgBioData1');" class="hidden" readonly>
                          <img src="uploaded-images/img/no_image.png" id="IPHisimgBioData1"  height="150" width="150" class="border-grey upload" onclick="image(this)">

                          <input type="hidden" name="IPHisimagePath1" id="IPHisimagePath1">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtIPHisUniqueId1" id="txtIPHisUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                </div>
              </form>
      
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
                <label class="control-label">Registration Id:</label><input type="text" class="form-control" id="txtPrintRegId">
              </div>
            </div>

            <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Registration date:</label><input type="text" class="form-control" id="txtPrintDate" size="100">
            </div>
          </div>
        </div>

         <div class="container">
              <div class="center">
                <div class="name">
                  <label class="control-label">Full Name:</label><input type="text" class="form-control" id="txtPrintFullName" >
                </div>

                <div class="email">
                  <label class="control-label">Email Id:</label>
                  <input type="text" class="form-control" id="txtPrintEmail">
                </div>

                <div class="mobile">
                  <label>Mobile No:</label>
                  <input type="text" class="form-control" id="txtPrintMobile">
                </div>
              </div>
             
              

              <div class="col-sm-3">
                <br>
                  <img src="" id="IPrintimgBioData"  height="150" width="150" >
                          
              </div>
          </div>
          <br>
        <div class="col-sm-12">
            <label class="control-label">Corresponding Address:</label>
        </div>

          <div class="container">

              <div class="groupthree">
                <div class="">
                    <label class="control-label">Address:</label><br>
                   <!--  <input type="text" class="form-control" id="txtPrintArea"> -->
                    <span id="txtPrintArea"></span>
                </div>
                </div>

                <div class="groupthree col-sm-6">
                    <label class="control-label">City:</label>
                    <input type="text" class="form-control" id="txtPrintCity">
              </div>

              <div class="groupthree">
                    <label for="name" class="control-label">PinCode:</label>
                    <input type="text" class="form-control" id="txtPrintPinCode">
              </div>
          </div>

          <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">State:</label><input type="text" class="form-control" id="txtPrintState" >
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Country:</label><input type="text" class="form-control" id="txtPrintCountry" >
            </div>
          </div>
        </div>

    </td>
  </tr>
</table>


<table id="printTable5">
  <tr>
    <td>

         <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">College Name:</label>
              <input type="text" class="form-control" id="txtPrintCollage">
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Department:</label><input type="text" class="form-control" id="txtPrintDepartment" >
            </div>
          </div>
        </div>

         <div class="container">
            <div class="centerhalf">
            <div class="">
             <label class="control-label">Semester:</label>
              <input type="text" class="form-control" id="txtPrintSem">
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
               <label class="control-label">Duration:</label>
              <input type="text" class="form-control" id="txtPrintDuration">
            </div>
          </div>
        </div>

         <div class="col-sm-12">
            <label class="control-label">Internship Plan:</label>
            <!-- <input type="text" class="form-control" id="txtPrintIntPlan"> -->
            <span id="txtPrintIntPlan"></span>
        </div>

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
               <p>&nbsp; The particulars furnished above by us are true. During the stay at your organization we will abide the rules and regulations stipulated by you. The total peroid available for doing the Internship is from ___to__ in the Infy SKY</p><br>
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