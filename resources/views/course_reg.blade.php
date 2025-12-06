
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
  <title>REGISTRATION | COURSE REGISTRATION </title>
  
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
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>

  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/JSContent.js') }}"></script>

  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>


<style type="text/css">
.modal{
  overflow-y: auto;
}

#downloadBtn {
      font-size: 25px;
      position: relative;
      margin-left: 20px;
      top: 7px;
      color: darkgray;
    }
    
  #txtNameOfPage {
  border: 1px solid black;
  border-bottom: none;
}

  #printTable3 {
  border: 1px solid black;
  border-bottom: none;
  border-top: none;
}

  #printTable4 {
  border: 1px solid black;
  border-bottom: none;
  border-top: none;
}

 #printTable5 {
  border: 1px solid black;
  /*border-bottom: none;*/
  border-top: none;
}

#CPrintimgBioData {
  position: relative;
  margin-left: 100px;
}

#txtPrintArea, #txtPrintClgName{
  border: 1px solid #D3D3D3;
  display: inline-block;

}

#txtPrintArea{
  height: 40px;
  width: 100%;
}

#printLogo {
  padding-left: 10px;
}
</style>

<script type="text/javascript">
  //Selecting Occupation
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



function image(img) {
    var src = img.src;
    // var wid = img.wid="50%";
    window.open(src);
}

// code for geting values for edit_course_his_payment_model  
function getFirstCloumnValue() {
  // alert("hi");
            $('#edit_course_his_payment_model').modal('show');
            // $('#edit_id').val($(this).data("cpay_id"));
            $("#tblChistory tr").click(function() {
                      
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            // alert(col1);
            var strImgTag = currentRow.find("td:eq(6)").html();
            $("#payment_edit_id").val(col1);
            document.getElementById("CPHimgBioData1").src = strImgTag;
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

               var lclCPHImage1 = document.getElementById("txtCPHImage1");
                var lclCPHImage2 = lclCPHImage1.files[0];

                var formData = new FormData();
                formData.append("cphimage1", lclCPHImage2);

                formData.append("payment_edit_id", $("#payment_edit_id").val());

               $.ajax({
                  url: "{{ url('/update_payment_transaction_image/post/course_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {


                     alert("Image Uploaded successfully");
                        // location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#edit_course_his_payment_model').modal('hide');
                        $('#course_history_model').modal('hide');


                  }
              });
}

// code for geting values for view_payment_model
function getFirstCloumnValue1() {
  // alert("hi");
    $('#view_course_history_model').modal('show');
      $("#tblChistory tr").click(function() {
                      
          
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            $("#selCPayHisMode1").val(currentRow.find("td:eq(2)").text());
            $("#selCPayHisMode1").val(currentRow.find("td:eq(2)").text());
            $("#txtCHisTranId1").val(currentRow.find("td:eq(3)").text());
            $("#txtCPayHisDate1").val(currentRow.find("td:eq(4)").text());
            $("#txtCPayHisAmount1").val(currentRow.find("td:eq(5)").text());
            // alert(col1);
            $("#payment_edit_id").val(col1);
            var strImgTag = currentRow.find("td:eq(6)").text();
            document.getElementById("CPHisimgBioData1").src = strImgTag;
            // alert(strImgSrc);
          });
  
}

//code for checkboxes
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
    // $(document).on("click", "#btnPrint", function (e) {
      $("#btnPrint").click(function(){
                   
                   if($("#txtPrintprofession").val() == "Student"){
                    // alert("hi");
                    // $("#printTable3").empty();
                     
                      $("#txtNameOfPage,  #printTable4, #printTable5").printThis({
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
                      
                    } else{
                    // alert("else");
                    // $("#printTable4").empty();
                      
                      $(" #txtNameOfPage,  #printTable3, #printTable5").printThis({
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
                    }

                      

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
    $("#txtCPayAmount").keyup(function () {

        var lclPayAmount = $("#txtCPayAmount").val();
        var lclTotalAmount = $("#txtCTotalFees").val();
        var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

        $("#txtCBalance").val(lclTotalAmount1);

        if(lclPayAmount == "") {
          $("#txtCPaidFees").val('0');
        } else {
          $("#txtCPaidFees").val(lclPayAmount);

        }

        if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
          alert("Please Check Entered Amount is Exceeding the Total Amount");
          $("#txtCPaidFees").val('0');
          $("#txtCPayAmount").val('0');
          $("#txtCBalance").val('0');
        }

    });

    $("#txtCPayAmount1").keyup(function () {
      if($("#selRegStatus1").val() ==1 || $("#selRegStatus1").val() ==2){
        // alert($("#selRegStatus1").val());
              
        var lclPayAmount = $("#txtCPayAmount1").val();
        var lclTotalAmount = $("#txtCTotalFees1").val();
        // alert(lclTotalAmount);
        var lclLastPaid = $("#txtCEPaidFees1").val();

        var lclTotalAmount1 = parseFloat(lclLastPaid) - parseFloat(lclPayAmount);

        $("#txtCBalance1").val(lclTotalAmount1);

        if(lclPayAmount == "") {
          $("#txtCPaidFees1").val('0');
        } else {
          $("#txtCPaidFees1").val(lclPayAmount);

        }

        if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
          alert("Please Check Entered Amount is Exceeding the Total Amount");
          $("#txtCPaidFees1").val('0');
          $("#txtCPayAmount1").val('0');
          $("#txtCBalance1").val('0');
        }
      } else{
        var lclPayAmount = $("#txtCPayAmount1").val();
        var lclTotalAmount = $("#txtCTotalFees1").val();
        var lclTotalPaid = $("#txtCEPaidFees1").val();
        // alert(lclTotalPaid);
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
      }

        
    });

           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                if(row.creg_status == 0) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_course\" data-creg_id=\"" + row.creg_id + "\" data-creg_reg_id=\"" + row.creg_reg_id + "\" data-creg_student_fullname=\"" + row.creg_student_fullname + "\" data-creg_stu_email=\"" + row.creg_stu_email + "\" data-creg_stu_photo=\"" + row.creg_stu_photo + "\" data-creg_stu_phone_no=\"" + row.creg_stu_phone_no + "\" data-creg_occupation=\"" + row.creg_occupation + "\" data-creg_course_name=\"" + row.creg_course_name + "\" data-creg_duration=\"" + row.creg_duration + "\" data-creg_reg_date=\"" + row.creg_reg_date + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-creg_id=\"" + row.creg_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-creg_id=\"" + row.creg_id + "\" data-creg_reg_id=\"" + row.creg_reg_id + "\" data-creg_student_fullname=\"" + row.creg_student_fullname + "\" data-creg_stu_email=\"" + row.creg_stu_email + "\" data-creg_stu_photo=\"" + row.creg_stu_photo + "\" data-creg_stu_phone_no=\"" + row.creg_stu_phone_no + "\" data-creg_occupation=\"" + row.creg_occupation + "\" data-creg_course_name=\"" + row.creg_course_name + "\" data-creg_duration=\"" + row.creg_duration + "\" data-creg_reg_date=\"" + row.creg_reg_date + "\" ><span class=\"fa fa-print\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-send\" data-row-creg_id=\"" + row.creg_id + "\"><span class=\"fa fa-envelope\"></span></button>";

                } else {

                   return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_course\" data-creg_id=\"" + row.creg_id + "\" data-creg_reg_id=\"" + row.creg_reg_id + "\" data-creg_student_fullname=\"" + row.creg_student_fullname + "\" data-creg_stu_email=\"" + row.creg_stu_email + "\" data-creg_stu_photo=\"" + row.creg_stu_photo + "\" data-creg_stu_phone_no=\"" + row.creg_stu_phone_no + "\" data-creg_occupation=\"" + row.creg_occupation + "\" data-creg_course_name=\"" + row.creg_course_name + "\" data-creg_duration=\"" + row.creg_duration + "\" data-creg_reg_date=\"" + row.creg_reg_date + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-creg_id=\"" + row.creg_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-creg_id=\"" + row.creg_id + "\" data-creg_reg_id=\"" + row.creg_reg_id + "\" data-creg_student_fullname=\"" + row.creg_student_fullname + "\" data-creg_stu_email=\"" + row.creg_stu_email + "\" data-creg_stu_photo=\"" + row.creg_stu_photo + "\" data-creg_stu_phone_no=\"" + row.creg_stu_phone_no + "\" data-creg_occupation=\"" + row.creg_occupation + "\" data-creg_course_name=\"" + row.creg_course_name + "\" data-creg_duration=\"" + row.creg_duration + "\" data-creg_reg_date=\"" + row.creg_reg_date + "\" ><span class=\"fa fa-print\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-msg-sent\" data-row-creg_id=\"" + row.creg_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                }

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
                 $('#selRegStatus1').val($(this).data("creg_reg_status"));
                 $('#txtCUniqueId1').val($(this).data("creg_reg_id"));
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
                            url: "{{ url('/get_course_data/post/course_reg') }}",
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
                                $("#selCompanyAddress1").val(lclObj[i].creg_company_name);
                                $("#selRegStatus1").val(lclObj[i].creg_reg_status);
                                $("#txtCTotalFees1").val(lclObj[i].creg_total_fees);
                                $("#txtCEPaidFees1").val(lclObj[i].creg_fees_paid);
                                $("#txtCBalance1").val(lclObj[i].creg_fees_bal);
                                $("#txtArea1").val(lclObj[i].creg_area);
                                $("#txtCity1").val(lclObj[i].creg_city);
                                $("#txtPinCode1").val(lclObj[i].creg_pincode);
                                $("#txtState1").val(lclObj[i].creg_state);
                                $("#txtCountry1").val(lclObj[i].creg_country);
                                $("#txtPerArea1").val(lclObj[i].creg_per_area);
                                $("#txtPerCity1").val(lclObj[i].creg_per_city);
                                $("#txtPerPinCode1").val(lclObj[i].creg_per_pincode);
                                $("#txtPerState1").val(lclObj[i].creg_per_state);
                                $("#txtPerCountry1").val(lclObj[i].creg_per_country);
                                $("#txtCompanyName1").val(lclObj[i].creg_company_name);
                                $("#txtGstin1").val(lclObj[i].creg_gstin);
                                $("#txtContact1").val(lclObj[i].creg_contact);
                                $("#txtEmail1").val(lclObj[i].creg_email);
                                $("#txtCompanyAddress1").val(lclObj[i].creg_company_address);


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

                          $.post('delete/post/course_reg', {

                            id: $(this).data("row-creg_id"),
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

                // alert("Hi");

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
             
                $(".command-send").click(function() {
                    // alert($(this).data("row-creg_id"));
                // alert("send")
                 $("#txtSMSID").val($(this).data("row-creg_id"));
                 refreshAdd();
                 $('#sms_email').modal('show');

               });

                $(".command-print").click(function() {
                  

                 $('#txtPrintFullName').val($(this).data("creg_student_fullname"));
                 $('#txtPrintEmail').val($(this).data("creg_stu_email"));
                 $('#txtPrintMobile').val($(this).data("creg_stu_phone_no"));
                 $('#txtPrintprofession').val($(this).data("creg_occupation"));
                 $('#txtPrintCourseName').val($(this).data("creg_course_name"));
                 $('#txtPrintDuration').val($(this).data("creg_duration"));
                 $('#txtPrintDate').val($(this).data("creg_reg_date"));
                 $('#txtPrintRegId').val($(this).data("creg_reg_id"));
                 $('#CPrintimgBioData').val($(this).data("creg_stu_photo"));
                 document.getElementById("CPrintimgBioData").src = $(this).data("creg_stu_photo");
                 // $('#edit_course_model').modal('show');

                     var formData = new FormData();

                        formData.append("inputVal", $(this).data("creg_id"));
                    // alert($(this).data("creg_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_course_data/post/course_reg') }}",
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
                               
                              if($("#txtPrintprofession").val() == "Student"){
                                $("#div-Pstudent").show();
                                $("#div-Pworking").hide();
                                $("#txtPrintClgName").html(lclObj[i].creg_collage_name);
                                $("#txtPrintEducation").val(lclObj[i].creg_department);$("#txtPrintSem").val(lclObj[i].creg_semester);
                              } else{
                                $("#div-Pstudent").hide();
                                $("#div-Pworking").show();
                                $("#txtPrintJobDescription").val(lclObj[i].creg_working_details);
                              }

                               var lclCourse = $('#proId1').val();
                                var array = lclCourse.split(",");

                                $.each(array,function(i) {
                                  // alert(array[i]);
                                $("input[type=checkbox][value='"+array[i]+"']").prop('checked',true);
                                });

                                $("#txtPrintTotalFees").val(lclObj[i].creg_total_fees);
                                $("#txtPrintPaidFees").val(lclObj[i].creg_fees_paid);
                                $("#txtPrintBalence").val(lclObj[i].creg_fees_bal);
                                $("#txtPrintArea").html(lclObj[i].creg_area);
                                $("#txtPrintCity").val(lclObj[i].creg_city);
                                $("#txtPrintPinCode").val(lclObj[i].creg_pincode);
                                $("#txtPrintState").val(lclObj[i].creg_state);
                                $("#txtPrintCountry").val(lclObj[i].creg_country);

                                $("#printCompanyName").text(lclObj[i].creg_company_name);
                                $("#printCompanyGSTIN").text(lclObj[i].creg_gstin);
                                $("#printCompanyAddress").text(lclObj[i].creg_company_address);



                              }
                              $("#btnPrint").click();
                           }
   
                        });
                        
                });

             });


          $("#command-add-course").click(function() {
              refreshAdd(); 
              $('#add_course_model').modal('show');
          });

          $("#btn_pay_course").click(function() {
              if($("#txtCTotalFees").val() == 0){
                  alert("Please Enter Total Amount Then Proceed For Payment."); 
                   return false;   
              } 
            $('#course_payment_model').modal('show');
          });

          $("#btn_edit_pay_course").click(function() {
            refreshAdd();
            if($("#txtCTotalFees1").val() == 0){
                alert("Please Enter Total Amount Then Proceed For Payment."); 
                return false;   
            } 
           $('#edit_course_payment_model').modal('show');
          });

          $("#btn_his_course").click(function() {
              $('#course_history_model').modal('show');
          });

          $("#btn_edit_his_course").click(function() {
              $('#course_history_model').modal('show');
               ajaxCoursePayHistory("edit");
          });

          $("#btn_edit_pay_course_his").click(function() {
              if($("#txtCPHImage1").val() == ""){
                 alert("Please Select Transaction Image.");
                 return false;
              } else{
                  updatePaymentHistoryImage();
              }
          });

          $('#div-student').hide();
          $('#div-working').hide();
                    
          $("#btn_add_course").click(function() {
              $("#proId").val('');
              $("#checkboxes input:checked").each(function() {
                  // alert( $(this).attr('value'));
                  $("#proId").val($("#proId").val()+ $(this).attr('value')+ ",");
              });

              if($('#txtCFullName').val().trim().length <=0 ){
                  alert("Please Enter FullName.");
                  $('#txtCFullName').focus();
                  return false;
              }             

              if( $('#txtCEmail').val().trim().length <=0 ){
                  alert("Please Enter Email Id.");
                  $('#txtCEmail').focus();
                  return false;
              }

              if( $('#selCompanyAddress').val().trim().length <=0 ){
                  alert("Please Enter Comapany Address.");
                  $('#selCompanyAddress').focus();
                  return false;
              }

              if(!validateEmail($('#txtCEmail').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtCEmail').focus();
                  return false;
              }

              if( $('#txtCMobile').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number.");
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

              if( $('#selRegStatus').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus').focus();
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

              if( $('#txtCTotalFees').val() == 0 ){
                  alert("Please Enter Total Fees.");
                  $('#txtCTotalFees').focus();
                  return false;
              } 

                $("#btn_add_course").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_add_pay_course").click(function() {
              
              if( $('#selCPayMode').val().trim().length <=0 ){
                  alert("Please Select Payment Mode.");
                  $('#selCPayMode').focus();
                  return false;
              } 
              
              if( $('#txtCTranId').val().trim().length <=0 ){
                  alert("Please Enter Transaction ID.");
                  $('#txtCTranId').focus();
                  return false;
              } 

              if( $('#txtCPayDate').val().trim().length <=0 ){
                  alert("Please Enter Payment Date.");
                  $('#txtCPayDate').focus();
                  return false;
              } 

              if( $('#txtCPayAmount').val().trim().length <=0 ){
                  alert("Please Enter Amount.");
                  $('#txtCPayAmount').focus();
                  return false;
              } 

              if( $('#txtCPImage').val() == ""){
                  alert("Please Select Image.");
                  $('#txtCPImage').focus();
                  return false;
              } 
                // ajaxCoursePay("add");
                $('#course_payment_model').modal('hide');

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


              if( $('#selCompanyAddress1').val().trim().length <=0 ){
                  alert("Please Enter Comapany Address.");
                  $('#selCompanyAddress1').focus();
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

              if( $('#txtCMobile1').val().trim().length < 10 ){
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtCMobile1').focus();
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

              if( $("#CimgBioData1").attr('src') == "uploaded-images/img/no_image.png") {
                    alert("Please Select Image");
                    $("#CimgBioData1").focus();
                    return false;
              }

              if( $('#txtArea1').val().trim().length <=0 ){
                  alert("Please Enter Area.");
                  $('#txtArea1').focus();
                  return false;
              } 

              if( $('#txtCity1').val().trim().length <=0 ){
                  alert("Please Enter City.");
                  $('#txtCity1').focus();
                  return false;
              }

              if( $('#txtPinCode1').val().trim().length <=0 ){
                  alert("Please Enter PinCode.");
                  $('#txtPinCode1').focus();
                  return false;
              } 

              if( $('#txtState1').val().trim().length <=0 ){
                  alert("Please Enter State.");
                  $('#txtState1').focus();
                  return false;
              } 

              if( $('#txtCountry1').val().trim().length <=0 ){
                  alert("Please Enter Country.");
                  $('#txtCountry1').focus();
                  return false;
              } 
                $("#btn_edit_course").prop("disabled", true);

                ajaxAction("edit");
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
                            url: "{{ url('/send_sms_details/post/course_reg') }}",
                            method: 'post',
                            data: {
                              formData
                            },
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(response) {

                              if(response == 1) {
                                alert("SMS SEND  SUCCESSFULL");
                                location.reload();
                            // $("#dataRecord").bootgrid('reload');
                                $('#sms_email').modal('hide');
                                
                              } else{
                               alert("You already send Feedback URL.");
                              }
                              
                            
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

               var lclImage1 = document.getElementById("txtCImage");
               var formData = new FormData();

               if($("#txtCPImage").val() != ""){
                 var lclCPImage1 = document.getElementById("txtCPImage");
                 var lclCPImage2 = lclCPImage1.files[0];
                formData.append("cpimage", lclCPImage2);
                 $("#CPimagePath").val('');  
                formData.append("CPimagePath", $("#CPimagePath").val());

              } else{
                 // $("#CPimagePath").val('');  
                 formData.append("CPimagePath", $("#CPimagePath").val());
              }

               var lclImage2 = lclImage1.files[0];

               formData.append("image", lclImage2);
                
               formData.append("txtCFullName", $('#txtCFullName').val());
               formData.append("txtCEmail", $('#txtCEmail').val());
               formData.append("txtCMobile", $('#txtCMobile').val());
               formData.append("selOccupation", $('#selOccupation').val());
               formData.append("selCollage", $('#selCollage').val());
               formData.append("selDepartment", $('#selDepartment').val());
               formData.append("selSem", $('#selSem').val());
               formData.append("txtWorkDetails", $('#txtWorkDetails').val());
               formData.append("selCompanyAddress", $('#selCompanyAddress').val());
               formData.append("txtGstin", $('#txtGstin').val());
               formData.append("txtEmail", $('#txtEmail').val());
               formData.append("txtContact", $('#txtContact').val());
               formData.append("txtCompanyAddress", $('#txtCompanyAddress').val());
               formData.append("proId", $('#proId').val());
               formData.append("txtCDuration", $('#txtCDuration').val());
               formData.append("txtCRegDate", $('#txtCRegDate').val());
               formData.append("selRegStatus", $('#selRegStatus').val());

               formData.append("txtCTotalFees", $('#txtCTotalFees').val());
               formData.append("txtCPaidFees", $('#txtCPaidFees').val());
               formData.append("txtCBalance", $('#txtCBalance').val());
               formData.append("selCPayMode", $('#selCPayMode').val());
               formData.append("txtCTranId", $('#txtCTranId').val());
               formData.append("txtCPayDate", $('#txtCPayDate').val());
               formData.append("txtCPayAmount", $('#txtCPayAmount').val());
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
                  url: "{{ url('/insert/post/course_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                      $("#btn_add_course").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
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
              if($("#txtCPImage1").val() != ""){
                 var lclCPImage1 = document.getElementById("txtCPImage1");
                 var lclCPImage2 = lclCPImage1.files[0];
                formData.append("cpimage1", lclCPImage2);
                 $("#CPimagePath1").val('');  
                formData.append("CPimagePath1", $("#CPimagePath1").val());1 
              } else {
                   // $("#CPimagePath").val('');  
                 formData.append("CPimagePath1", $("#CPimagePath1").val());
              }
                formData.append("CimagePath1", $("#CimagePath1").val());

                formData.append("action", action);
                formData.append("edit_id", $("#edit_id").val());

              formData.append("txtCUniqueId1", $("#txtCUniqueId1").val());
               formData.append("txtCFullName1", $('#txtCFullName1').val());
               formData.append("txtCEmail1", $('#txtCEmail1').val());
               formData.append("txtCMobile1", $('#txtCMobile1').val());
               formData.append("selOccupation1", $('#selOccupation1').val());
               formData.append("selCollage1", $('#selCollage1').val());
               formData.append("selDepartment1", $('#selDepartment1').val());
               formData.append("selSem1", $('#selSem1').val());
               formData.append("txtWorkDetails1", $('#txtWorkDetails1').val());
               formData.append("selCompanyAddress1", $('#selCompanyAddress1').val());
               formData.append("txtGstin1", $('#txtGstin1').val());
               formData.append("txtEmail1", $('#txtEmail1').val());
               formData.append("txtContact1", $('#txtContact1').val());
               formData.append("txtCompanyAddress1", $('#txtCompanyAddress1').val());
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
                  url: "{{ url('/update/post/course_reg') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit_course").prop("disabled", false);

                      location.reload();
                      $('#edit_course_model').modal('hide');
                     
                  }
              });
             }
           }

    function ajaxCoursePayHistory(action) {

      if(action == "edit") {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
   
        formData.append("edit_id", $('#edit_id').val());
        $("#tblChistory tr:gt(0)").remove();
        formData.append("txtID", $("#txtID").val());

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
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);
                            $("input[type=checkbox]").prop('checked',false);
                            var count = 0;
                             for(var i = 0; i < lclObj.length; i++) {
                              count++;
                                // alert(lclObj[i].cpay_cg_id);
                                $("#tblChistory").append("<tr><td style='display:none;'>"+lclObj[i].cpay_id+"</td><td>"+count+"</td><td>"+lclObj[i].cpay_payment_mode+"</td><td>"+lclObj[i].cpay_transaction_id+"</td><td>"+lclObj[i].cpay_pay_date+"</td><td>"+lclObj[i].cpay_amount+"</td><td style='display:none;'>"+lclObj[i].cpay_pay_image+"</td><td><a href='"+lclObj[i].cpay_pay_image+"' target='_blank'><img src="+lclObj[i].cpay_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].cpay_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td><td onclick='getFirstCloumnValue();'><button class='pay_history_edit' id="+lclObj[i].cpay_id+"><span class='fa fa-pencil'></span></button></td><td onclick='getFirstCloumnValue1();'><button type='button' class='view_history' id="+lclObj[i].cpay_id+"><span class='fa fa-eye'></span</button></td></tr>");
                             }

                  }
              });
            }
        }
            

        function refreshAdd() {
          $("#CimgBioData").attr('src', 'uploaded-images/img/no_image.png');
          $("#txtCImage").val("");
          $("#txtCFullName").val(""); 
          $("#txtCEmail").val("");     
          $("#txtCMobile").val("");     
          $("#selOccupation").val("");     
          $("#selCollage").val("");     
          $("#selDepartment").val("");     
          $("#selSem").val("");     
          $("#txtWorkDetails").val("");     
          $("#txtArea").val("");
          $("#txtCity").val("");
          $("#txtPinCode").val("");
          $("#txtState").val("");
          $("#txtCountry").val("");
          $("#txtPerArea").val("");
          $("#txtPerCity").val("");
          $("#txtPerPinCode").val("");
          $("#txtPerState").val("");
          $("#txtPerCountry").val("");
          $("#txtCDuration").val("");     
          $("#txtCRegDate").val("");
          $('#selRegStatus').val();
          $("#txtCTotalFees").val("0");     
          $("#txtCPaidFees").val("");     
          $("#txtCBalance").val(""); 
          $("#selCPayMode").val("");
          $("#txtCTranId").val("");
          $("#txtCPayDate").val("");
          $("#txtCPayAmount").val("0"); 
          $("#txtCPImage").val("");
          $("#txtSendSms").val("");
          $("#txtSendEmail").val("");
          // $("#CPimgBioData").val("NoImage");
          $("#CPimgBioData").attr('src', 'uploaded-images/img/no_image.png');
          $("#selCPayMode1").val("");
          $("#txtCTranId1").val("");
          $("#txtCPayDate1").val("");
          $("#txtCPayAmount1").val("0");   
          $("#CPimgBioData1").attr('src', 'uploaded-images/img/no_image.png');   
          $("#txtCFullName").focus();     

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

<div id="div-course" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-course" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Course</button></div>


                  <div id="table-course" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="creg_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="creg_reg_id">Registration Id</th>
                              <th data-column-id="creg_student_fullname">Student Name</th>
                              <th data-column-id="creg_stu_email">Email Id</th>
                              <th data-column-id="creg_stu_photo" data-formatter="image1">Photo</th>
                              <th data-column-id="creg_stu_phone_no">Mobile No</th>
                              <th data-column-id="creg_occupation">Occupation</th>
                              <th data-column-id="creg_course_name">Course Name</th>
                              <th data-column-id="creg_duration">Duration</th>
                              <th data-column-id="creg_reg_date">Registration Date</th>
                              <th data-column-id="creg_status" data-visible="false"></th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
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
                                   <td>{{$details->creg_status}}</td>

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

                <div class="row">
                      <div class="col-sm-12">

                        <div class="col-sm-9">
                          <div class="form-group">
                            <label class="control-label">Full Name:*</label><input type="text" class="form-control" id="txtCFullName" name="txtCFullName" autofocus  onkeypress="return isAlpha(event);">
                          </div>

                          <div class="form-group">
                             <label class="control-label">Email Id:*</label>
                            <input type="text" class="form-control" id="txtCEmail" name="txtCEmail" autofocus>
                          </div>

                      </div>

                      <div class="col-sm-3">
                              <div class="form-group">
                                <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CimgBioData', 1)"></i>
                          <input type='file' name="txtCImage" id="txtCImage" onchange="readAttachImage(this,'CimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="CimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CimgBioData" onclick="openUpload('txtCImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="CimagePath" id="CimagePath">
                              </div>
                          </div>
                    </div>
                  </div>

                <div class="row">
                <div class="col-sm-12">

                  <div class="form-group col-sm-4">
                      <label class="control-label"> Select Company Address:*</label>
                      <select class="form-control" id="selCompanyAddress" name="selCompanyAddress" autofocus>
                          <option value="">Select Company Address:</option>

                              @foreach($lclAddress as $companyName) 
                               <option value="{{ $companyName->adm_company_name}}">{{ $companyName->adm_company_name }}
                                 @endforeach
                               </option>

                        </select>
                  </div>

                  <div class="form-group col-sm-4">
                      <label class="control-label">Mobile No:*</label>
                      <input type="text" class="form-control" id="txtCMobile" name="txtCMobile" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-4">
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
                      <label class="control-label">College Name:*</label>
                      <select class="form-control" id="selCollage" name="selCollage" autofocus>
                          <option value="">Select Collage:</option>
                          @foreach($lclCollage as $clg)
                               <option value="{{ $clg->clg_name}}">{{ $clg->clg_name }}</option>
                            @endforeach
                        </select>
                    </div>

                  <div class="form-group col-sm-4">
                    <label class="control-label"> Education:*</label>
                    <select class="form-control" id="selDepartment" name="selDepartment" autofocus>
                        <option value="">Select Department:</option>
                        
                          @foreach($lclEducation as $edu)
                             <optgroup label="{{ $edu->dp_higher_education}}">{{ $edu->dp_higher_education }}

                            @foreach($lclDepartment as $dept)
                              @if($edu->dp_department_name === $dept->dp_department_name)
                                <option value="{{ $dept->dp_department_name}}">{{ $dept->dp_department_name }}
                                </option>
                              @endif
                            @endforeach
                             
                            </optgroup>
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

                  <div class="col-sm-12">
                      <label for="txtPermanentAdress" class="control-label">Corresponding Address:*</label>
                  </div>

                  <div class="row">
                  <div class="col-sm-12">
                    
                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">Address:</label>
                      <textarea class="form-control" id="txtArea" name="txtArea">
                      </textarea>
                    </div>

                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">City:</label>
                      <input type="text" class="form-control" id="txtCity" name="txtCity" onkeypress="return isAlpha(event);">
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
                    <input type="text" class="form-control" id="txtState" name="txtState" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Country:</label>
                    <input type="text" class="form-control" id="txtCountry" name="txtCountry" onkeypress="return isAlpha(event);">
                  </div>
                  </div>
                </div>

                   <div class="row">
                    <div class="col-sm-12">
                    <div class="formFieldWrap col-sm-6">    
                          <input type="checkbox" name="chkSameAsAbove" id="chkSameAsAbove" onclick="copyadd();">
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

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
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

                  <div class="form-group col-sm-6">
                  <label class="control-label">Duration:*</label>
                  <input type="text" class="form-control" id="txtCDuration" name="txtCDuration" placeholder="Duration In Weeks">
                  </div>
                </div>
                </div>

                 <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Registartion Date:*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtCRegDate" name="txtCRegDate">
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
                  <input type="text" class="form-control" id="txtCTotalFees" name="txtCTotalFees" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Paid Fees:*</label>
                  <input type="text" class="form-control" id="txtCPaidFees" name="txtCPaidFees" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                  <label for="name" class="control-label">Balance:</label>
                  <input type="text" class="form-control" id="txtCBalance" name="txtCBalance" readonly>
                  </div>
                  </div>
                 </div>

              <input type="hidden" class="form-control" id="txtCompanyName" name="txtCompanyName">
              <input type="hidden" class="form-control" id="txtGstin" name="txtGstin">
              <input type="hidden" class="form-control" id="txtEmail" name="txtEmail">
              <input type="hidden" class="form-control" id="txtContact" name="txtContact">
              <input type="hidden" class="form-control" id="txtCompanyAddress" name="txtCompanyAddress">


                <div class="form-group col-sm-12">
                  <button type="button" id="btn_pay_course" class="btn btn-primary">Pay</button>
                  <button type="button" id="btn_his_course" class="btn btn-primary">Payment History</button>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                  <button type="button" id="btnPrint" class="btn btn-primary" style="display: none;">Print</button>
                  <button type="button" id="btn_add_course" class="btn btn-primary">Save</button>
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

                  <div class="form-group col-sm-4">
                  <label class="control-label"> Select Company Address:*</label>
                  <select class="form-control" id="selCompanyAddress1" name="selCompanyAddress1" autofocus>
                      <option value="">Select Company Address:</option>

                          @foreach($lclAddress as $companyName) 
                           <option value="{{ $companyName->adm_company_name}}">{{ $companyName->adm_company_name }}
                             @endforeach
                           </option>

                    </select>
                  </div>

                  <div class="form-group col-sm-4">
                  <label class="control-label">Mobile No:*</label>
                  <input type="text" class="form-control" id="txtCMobile1" name="txtCMobile1" autofocus onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group col-sm-4">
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
                      @foreach($lclEducation as $edu)
                            <optgroup label="{{ $edu->dp_higher_education}}">{{ $edu->dp_higher_education }}

                            @foreach($lclDepartment as $dept) 
                             <option value="{{ $dept->dp_department_name}}">{{ $dept->dp_department_name }}
                              </option>
                              @endforeach
                             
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
                      <label for="txtPermanentAdress1" class="control-label">Corresponding Address:*</label>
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
                          <input type="checkbox" name="chkSameAsAbove1" id="chkSameAsAbove1" onclick="copyadd1();" >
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

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                  <label class="control-label">Course Name:*</label>
                  <div class="selectBox form-group" onclick="showCheckboxes1()">
                  <select class="form-control">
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

                  <input type="hidden" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                  <input type="hidden" class="form-control" id="txtGstin1" name="txtGstin1">
                  <input type="hidden" class="form-control" id="txtEmail1" name="txtEmail1">
                  <input type="hidden" class="form-control" id="txtContact1" name="txtContact1">
                  <input type="hidden" class="form-control" id="txtCompanyAddress1" name="txtCompanyAddress1">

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
                      @foreach($lclCPayment as $cpay)
                           <option value="{{ $cpay->pm_payment}}">{{ $cpay->pm_payment }}</option>
                        @endforeach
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
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CPimgBioData', 1)"></i>
                          <input type='file' name="txtCPImage" id="txtCPImage" onchange="readAttachImage(this,'CPimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="CPimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CPimgBioData" onclick="openUpload('txtCPImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="CPimagePath" id="CPimagePath" value="NoImage">
                      </div>
                  </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add_pay_course" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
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

<div id="course_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>

             <div id="table-course" class="well clearfix table-responsive" >

                <table class="table table-condensed table-hover table-striped" id="tblChistory">  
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

<div id="edit_course_his_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('CPHimgBioData1', 1)"></i>
                          <input type='file' name="txtCPHImage1" id="txtCPHImage1" onchange="readAttachImage(this,'CPHimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="CPHimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="CPHimgBioData1" 
                          onclick="openUpload('txtCPHImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="CPHimagePath1" id="CPHimagePath1">
                      </div>
                  </div>
          

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_pay_course_his" class="btn btn-primary">Update Payment</button>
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
<!-- print section -->
<div style="display: none;">
<table id="txtNameOfPage">
   <tr>
      <td width="900">
          <center><h4>REGISTRATION FORM</h4></center><br>
          <div class="input-add">
            
            <p align="right" text="right"><img src="registration/uploaded-images/logo.jpg" id="printLogo" width="150" height="50" align="left"> <span id="printCompanyName" style="max-width: 100px;"></span><br><span id="printCompanyGSTIN" style="max-width: 100px;"></span><br><span id="printCompanyAddress" style="max-width: 100px;"></span></p> 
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
                  <img src="" id="CPrintimgBioData"  height="150" width="150" >
                          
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
                    <!-- <input type="text" class="form-control" id="txtPrintArea" style="width: 60px" > -->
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

        <div class="container col-sm-6">
              <label class="control-label">Profession:</label><input type="text" class="form-control" id="txtPrintprofession" >
        </div>

    </td>
  </tr>
</table>

<table id="printTable3">
  <tr>
    <td width="900">

        <div class="container col-sm-6" id="div-Pworking">
              <label class="control-label">Job Description:</label><input type="text" class="form-control" id="txtPrintJobDescription" >
        </div>   
    </td>
  </tr>
</table>

<table id="printTable4">
  <tr>
    <td width="900">
        <div class="row">
        <div class="container" id="div-Pstudent">
               <div class="groupthree col-sm-4">
                    <label class="control-label">Name Of Collage:</label><br>
                    <span id="txtPrintClgName"></span>
                    <!-- <input type="text" class="form-control" id="txtPrintClgName"> -->
                </div>

                <div class="groupthree col-sm-4">
                    <label class="control-label">Higher Education:</label>
                    <input type="text" class="form-control" id="txtPrintEducation">
                </div>

                <div class="groupthree col-sm-4">
                    <label class="control-label">Semester:</label>
                    <input type="text" class="form-control" id="txtPrintSem">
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
              <label class="control-label">Course Name:</label><input type="text" class="form-control" id="txtPrintCourseName">
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Duration:</label><input type="text" class="form-control" id="txtPrintDuration">
            </div>
          </div>

          <!-- <div class="centerhalf">
            <div class="col-sm-4">
              <label class="control-label">Registartion Status:</label><input type="text" class="form-control" id="txtPrintRegStatus">
            </div>
          </div> -->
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

           <div class="container"><br>
            <div class="col-sm-12">
               <p>&nbsp; The particulars furnished above by us are true. During the stay at your organisation we will abide the rules and regulations stipulated by yoy. The total peroid available for doing the Course is from ___to__ in the Infy SKY</p><br><br>
               <b>NOTE:</b> Remittance of the Registration amount and the violation of organisation protocols will not ne entertained at any cost.<br>
             </div>
          </div>
  
          <br><br>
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