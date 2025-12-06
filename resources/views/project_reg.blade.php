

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
  <title>REGISTRATION | PROJECT REGISTRATION </title>
  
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
  <script src="{{ URL::asset('/js/JSContent.js') }}"></script>
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="{{ URL::asset('/js/print.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>

<style type="text/css">
  .modal {
      overflow-y: auto;
    }
    
  .icon_remove1 {
        position: relative;
        top: 34px;
        color: red;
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

   #printTable8 {
      border: 1px solid black;
      /*border-bottom: none;*/
      border-top: none;
    }

    #printTable4 {
      border: 1px solid black;
      border-bottom: none;
      border-top: none;
    }

    #printTable5 {
      border: 1px solid black;
      border-bottom: none;
      border-top: none;
    }

    #printTable6 {
      border: 1px solid black;
      border-bottom: none;
      border-top: none;
    }

    #printTable7 {
      border: 1px solid black;
      border-bottom: none;
      border-top: none;
    }

    #ProPrintimgBioData {
      position: relative;
      margin-left: 100px;
    }

    #AssoPrintimgBioData1 {
      position: relative;
      margin-left: 100px;
    }

    #AssoPrintimgBioData2 {
      position: relative;
      margin-left: 100px;
    }

    #AssoPrintimgBioData3 {
      position: relative;
      margin-left: 100px;
    }

    #AssoPrintimgBioData4 {
      position: relative;
      margin-left: 100px;
    }

    #printLogo {
      padding-left: 10px;
    }
</style>

<script type="text/javascript">

var numRows = 1;
var numRows1 = 1;
var newNumRows = 1;

// code for geting values for edit_project_his_payment_model  
function getFirstCloumnValue() {
            $('#edit_pro_his_payment_model').modal('show');
            // $('#edit_id').val($(this).data("pro_pay_id"));
            $("#tblProhistory tr").click(function() {
                      
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            // alert(col1);
            $("#payment_edit_id").val(col1);
            var strImgTag = currentRow.find("td:eq(8)").text();
            document.getElementById("PHimgBioData1").src = strImgTag;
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

               var lclPHImage1 = document.getElementById("txtPHImage1");
                var lclPHImage2 = lclPHImage1.files[0];

                var formData = new FormData();
                formData.append("phimage1", lclPHImage2);

                formData.append("payment_edit_id", $("#payment_edit_id").val());

               $.ajax({
                  url: "{{ url('/update_payment_transaction_image/post/project_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     alert("Image Uploaded successfully");
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#edit_pro_his_payment_model').modal('hide');
                        $('#pro_history_model').modal('hide');


                  }
              });
}

// code for geting values for view_payment_model
function getFirstCloumnValue1() {
    $('#view_pro_history_model').modal('show');
      $("#tblProhistory tr").click(function() {
                      
           var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();

            $("#selPayHisMode1").val(currentRow.find("td:eq(2)").text());
            $("#selPayHisMode1").val(currentRow.find("td:eq(2)").text());
            $("#txtHisTranId1").val(currentRow.find("td:eq(3)").text());
            $("#txtPayHisDate1").val(currentRow.find("td:eq(4)").text());
            $("#txtPayHisAmount1").val(currentRow.find("td:eq(5)").text());
            // alert(col1);
            $("#payment_edit_id").val(col1);
            var strImgTag = currentRow.find("td:eq(8)").text();
            document.getElementById("PHisimgBioData1").src = strImgTag;
            // alert(strImgSrc); 
          });
  
}

function encodeImageFileAsURL(element) {
          // alert("File");
          var file = element.files[0];
          var reader = new FileReader();
          reader.onloadend = function() {
          var url = reader.result;
            // console.log(url);
            var lclNewNumRows = numRows - 1;
            $('#AssimgBioData'+ lclNewNumRows).attr('src', url);

            // $('#txtImageURL'+lclNewNumRows).val(url);

        }
      reader.readAsDataURL(file);

    }

function encodeImageFileAsURL1(element) {
  $("#tableasso1 tr").change(function() {

    var currentRow = $(this).closest("tr");
    var tdCell1 = currentRow.find("td:eq(0)").text();
    // alert(tdCell1);
    var file = element.files[0];
    var reader = new FileReader();
    reader.onloadend = function() {
          var url = reader.result;
          // console.log(url);
            var lclNewNumRows = numRows1 - 1;
            // alert(numRows1);

            $('#AssimgBioData1'+ tdCell1).attr('src', url);

            // $('#txtImageURL1'+ tdCell1).val(url);
          
          // console.log(url);
        }
    reader.readAsDataURL(file);
  });
}

var lclSlNo = 0 ;
  $( document ).ready(function() {
     // $(document).on("click", "#btnPrint", function (e) {
      $("#btn_Print").click(function(){
               
                    // alert("hi");
                  setTimeout(function(){ 
                    var lclTable = "";
                    var lclAssociateCount = parseInt($("#checkAssociateCount").val());
                    // alert(lclAssociateCount);
                    if(lclAssociateCount == 1) {
                      lclTable = "#txtNameOfPage, #printTable4, #printTable8";
                    } else if(lclAssociateCount == 2) {
                      
                      lclTable = "#txtNameOfPage, #printTable4, #printTable5, #printTable8";
                    } else if(lclAssociateCount == 3) {
                     
                        lclTable = "#txtNameOfPage, #printTable4, #printTable5, #printTable6, #printTable8";
                    } else if(lclAssociateCount == 4) {

                        lclTable = "#txtNameOfPage, #printTable4, #printTable5, #printTable6, #printTable7, #printTable8";
                    } else {

                        lclTable = "#txtNameOfPage, #printTable8";
                    }

                    // alert(lclTable);
                     
                      $(lclTable).printThis({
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

                  }, 1000);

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

    
    $("#btn_asso").click(function () {
      if(numRows > 1) {
              // alert(numRows);
              var newNumRows = numRows - 1;
              // alert($('#txtAssoFullname'+newNumRows).val());
              if($("#txtAssoFullname"+newNumRows).val() == "" || $("#txtAssoEmail"+newNumRows).val() == "" || $("#txtAssoMobile"+newNumRows).val() == "" || $("#txtAssImage"+newNumRows).val() == "") {
                alert("Please Fill All Fields for Associate");
                $("#txtAssoFullname"+newNumRows).focus();
                return false;
              }

              // alert($('#txtAssoEmail'+newNumRows).val());

              if($('#txtAssoEmail'+newNumRows).val() != undefined) {

                if( !validateEmail($('#txtAssoEmail'+newNumRows).val())){
                    alert("Please Enter Valid Email ID");
                    $('#txtAssoEmail'+newNumRows).focus();
                    return false;
                }
              }

              if($('#txtAssoMobile'+newNumRows).val() != undefined) {

                if( $('#txtAssoMobile'+newNumRows).val().trim().length < 10 ){
                    alert("Please Enter 10 digits of Mobile Number");
                    $('#txtAssoMobile'+newNumRows).focus();
                    return false;
                }
              }

            }
      var rowCount = $('#tableasso tr').length;
      if(rowCount < 4) {
        $('#tableasso').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname'+numRows+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail'+numRows+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile'+numRows+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData'+numRows+'")></i><input type="file" name="txtAssImage'+numRows+'" id="txtAssImage'+numRows+'" onchange=encodeImageFileAsURL(this,"AssimgBioData'+numRows+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData'+numRows+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows+'" id="AssimgBioData'+numRows+'" onclick=openUpload("txtAssImage'+numRows+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath'+numRows+'"></td><td><a href="#" class="remove_field"><span class="fa fa-minus-circle fa-lg icon_remove1"></span></a></td></tr></tbody>');
          numRows++;

        } else {
          alert("You can add max 4 Associates");
        }

        });

    $("#btn_asso1").click(function () {
      if(numRows1 > 1) {
              // alert(numRows);
              var newNumRows1 = numRows1 - 1;

              if($("#txtAssoFullname1"+newNumRows1).val() == "" || $("#txtAssoEmail1"+newNumRows1).val() == "" || $("#txtAssoMobile1"+newNumRows1).val() == "") {
                alert("Please Fill All Fields for Associate");
                $("#txtAssoFullname1"+newNumRows1).focus();
                return false;
              }

              if($('#txtAssoEmail1'+newNumRows1).val() != undefined) {

                if( !validateEmail($('#txtAssoEmail1'+newNumRows1).val())){
                  alert("Please Enter Valid Email ID");
                  $('#txtAssoEmail1'+newNumRows1).focus();
                  return false;
                }
                
              }

              if($('#txtAssoMobile1'+newNumRows1).val() != undefined) {

                  if( $('#txtAssoMobile1'+newNumRows1).val().trim().length < 10 ){
                    alert("Please Enter 10 digits of Mobile Number");
                    $('#txtAssoMobile1'+newNumRows1).focus();
                    return false;
                  }
                }
              
            }

           // alert($("#tdValue").html());

      var rowCount = $('#tableasso1 tr').length;
      if(rowCount < 4) {
        $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden" id="AssimagePath1'+numRows1+'"></td><td><a href="#" class="remove_field1"><span class="fa fa-minus-circle fa-lg icon_remove1"></span></a></td></tr></tbody>');
          numRows1++;

        } else {
          alert("You can add max 4 Associates");
        }
           
        });

    $('#div_new_expense').on("click", ".remove_field", function(e) {
              //user click on remove text links
              e.preventDefault();
              var tableRow = $(this).closest('tr');
              var firstCell = tableRow.find("td:eq(0)").text();
              $(this).closest("tr").remove();
              // var rowCount = $('#tableasso tr').length;

              // $('#txtImageURL'+rowCount).val('');
              // numRows--;
              // newNumRows--;

          });

    $('#div_new_expense1').on("click", ".remove_field1", function(e) {
              //user click on remove text links
              e.preventDefault();
              var tableRow = $(this).closest('tr');
              var firstCell = tableRow.find("td:eq(0)").text();
              $(this).closest("tr").remove();
          });

    //calculation for payment
    $("#txtPayAmount").keyup(function () {

      var lclPayAmount = $("#txtPayAmount").val();
      var lclTotalAmount = $("#txtPTotalFees").val();
      var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

      $("#txtPBalance").val(lclTotalAmount1);

      if(lclPayAmount == "") {
        $("#txtPPaidFees").val('0');
      } else {
        $("#txtPPaidFees").val(lclPayAmount);

      }

      if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
        alert("Please Check Entered Amount is Exceeding the Total Amount");
        $("#txtPPaidFees").val('0');
        $("#txtPayAmount").val('0');
        $("#txtPBalance").val('0');
      }

    });

    $("#txtPayAmount1").keyup(function () {
      if($("#selRegStatus1").val() == 1 || $("#selRegStatus1").val() ==2){
          var lclPayAmount = $("#txtPayAmount1").val();
          var lclTotalAmount = $("#txtPTotalFees1").val();
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclPayAmount);

          $("#txtPBalance1").val(lclTotalAmount1);

          if(lclPayAmount == "") {
            $("#txtPPaidFees1").val('0');
          } else {
            $("#txtPPaidFees1").val(lclPayAmount);

          }

          if(parseFloat(lclTotalAmount) < parseFloat(lclPayAmount)) {
            alert("Please Check Entered Amount is Exceeding the Total Amount");
            $("#txtPPaidFees1").val('0');
            $("#txtPayAmount1").val('0');
            $("#txtPBalance1").val('0');
          }
      } else{
          var lclPayAmount = $("#txtPayAmount1").val();
          var lclTotalAmount = $("#txtPTotalFees1").val();
          var lclTotalPaid = $("#txtPEPaidFees1").val();
          var lclBalance = $("#txtPreviousBalance1").val();

          // var lclTotalAmount = $("#txtPaidFees1").val();

          var lclTotalPaidAmount = parseFloat(lclPayAmount) + parseFloat(lclTotalPaid);
          // alert(lclTotalPaidAmount);
          var lclTotalAmount1 = parseFloat(lclTotalAmount) - parseFloat(lclTotalPaidAmount);

          $("#txtPBalance1").val(lclTotalAmount1);

           if(lclPayAmount == "") {
            $("#txtPPaidFees1").val('0');
            $("#txtPBalance1").val(lclBalance);
            // alert(lclBalance);
          } else {
            $("#txtPPaidFees1").val(lclTotalPaidAmount);

          }

          if(parseFloat(lclTotalAmount) < parseFloat(lclTotalPaidAmount)) {
            alert("Please Check Entered Amount is Exceeding the Total Amount");
            $("#txtPPaidFees1").val('0');
            $("#txtPayAmount1").val('0');
            
          }
      }
      
    });
 

           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {
                if(row.pro_status == 0) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_pro\" data-pro_id=\"" + row.pro_id + "\" data-pro_reg_id=\"" + row.pro_reg_id + "\" data-pro_led_fullname=\"" + row.pro_led_fullname + "\" data-pro_led_photo=\"" + row.pro_led_photo + "\" data-pro_led_email=\"" + row.pro_led_email + "\" data-pro_led_mobile_no=\"" + row.pro_led_mobile_no + "\" data-pro_title=\"" + row.pro_title + "\" data-pro_reg_date=\"" + row.pro_reg_date + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-pro_id=\"" + row.pro_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-pro_id=\"" + row.pro_id + "\" data-pro_reg_id=\"" + row.pro_reg_id + "\" data-pro_led_fullname=\"" + row.pro_led_fullname + "\" data-pro_led_photo=\"" + row.pro_led_photo + "\" data-pro_led_email=\"" + row.pro_led_email + "\" data-pro_led_mobile_no=\"" + row.pro_led_mobile_no + "\" data-pro_title=\"" + row.pro_title + "\" data-pro_reg_date=\"" + row.pro_reg_date + "\"><span class=\"fa fa-print\"></span></button> " +
                "<button type=\"button\" class=\"btn btn-xs btn-default command-send\" data-row-pro_id=\"" + row.pro_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                } else{
                  return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit_pro\" data-pro_id=\"" + row.pro_id + "\" data-pro_reg_id=\"" + row.pro_reg_id + "\" data-pro_led_fullname=\"" + row.pro_led_fullname + "\" data-pro_led_photo=\"" + row.pro_led_photo + "\" data-pro_led_email=\"" + row.pro_led_email + "\" data-pro_led_mobile_no=\"" + row.pro_led_mobile_no + "\" data-pro_title=\"" + row.pro_title + "\" data-pro_reg_date=\"" + row.pro_reg_date + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-pro_id=\"" + row.pro_id + "\"><span class=\"fa fa-trash-o\"></span></button>" +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-print\" data-pro_id=\"" + row.pro_id + "\" data-pro_reg_id=\"" + row.pro_reg_id + "\" data-pro_led_fullname=\"" + row.pro_led_fullname + "\" data-pro_led_photo=\"" + row.pro_led_photo + "\" data-pro_led_email=\"" + row.pro_led_email + "\" data-pro_led_mobile_no=\"" + row.pro_led_mobile_no + "\" data-pro_title=\"" + row.pro_title + "\" data-pro_reg_date=\"" + row.pro_reg_date + "\"><span class=\"fa fa-print\"></span></button> " +
                  "<button type=\"button\" class=\"btn btn-xs btn-default command-msg-sent\" data-row-pro_id=\"" + row.pro_id + "\"><span class=\"fa fa-envelope\"></span></button>";
                }
               },
               "image1": function(column, row) {
                    if (row.pro_led_photo != "") {
                        return '<img height="60" width="60" src="' + row.pro_led_photo + '"';
                        }
             }
              
           }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit_pro").click(function (e) {
                 $('#edit_id').val($(this).data("pro_id"));

                $('#txtLedFullname1').val($(this).data("pro_led_fullname"));
                 $('#txtLedEmail1').val($(this).data("pro_led_email"));
                 $('#txtLedMobile1').val($(this).data("pro_led_mobile_no"));
                 $('#selCollage1').val($(this).data("pro_stu_clg_name"));
                 $('#selDepartment1').val($(this).data("pro_stu_department_name"));
                 $('#selSem1').val($(this).data("pro_stud_sem"));
                 $('#txtProTitle1').val($(this).data("pro_title"));
                 $('#txtProRegDate1').val($(this).data("pro_reg_date"));
                 $('#txtPUniqueId1').val($(this).data("pro_reg_id"));
                 $('#LedimagePath1').val($(this).data("pro_led_photo"));
                 document.getElementById("LimgBioData1").src = $(this).data("pro_led_photo");
                 $('#edit_pro_model').modal('show');

                    var formData = new FormData();

                        formData.append("inputVal", $(this).data("pro_id"));
                    // alert($(this).data("creg_id"));
                         $.ajaxSetup({
                     

                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_project_data/post/project_reg') }}",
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
                            numRows1 = 1;

                            $("#tableasso1").empty();
                             for(var i = 0; i < lclObj.length; i++) {
                                $("#selCompanyAddress1").val(lclObj[i].pro_company_name);
                                $('#selRegStatus1').val(lclObj[i].pro_reg_status);
                                $('#selCollage1').val(lclObj[i].pro_stu_clg_name);
                                $('#selDepartment1').val(lclObj[i].pro_stu_department_name);
                                $('#selSem1').val(lclObj[i].pro_stud_sem);
                                $("#txtPTotalFees1").val(lclObj[i].pro_total_fees);
                                $("#txtPEPaidFees1").val(lclObj[i].pro_fees_paid);
                                $("#txtPBalance1").val(lclObj[i].pro_fees_bal);
                                $("#txtCompanyName1").val(lclObj[i].pro_company_name);
                                $("#txtGstin1").val(lclObj[i].pro_gstin);
                                $("#txtContact1").val(lclObj[i].pro_contact);
                                $("#txtEmail1").val(lclObj[i].pro_email);
                                $("#txtCompanyAddress1").val(lclObj[i].pro_company_address);
                                if(lclObj[i].pro_asso_fullname1 != "") {
                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td><td><a href="#" class="remove_field1"><span class="fa fa-minus-circle fa-lg icon_remove1"></span></a></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname1);
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email1);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i].pro_asso_mobile_no1);
                                      document.getElementById("AssimgBioData11").src = lclObj[i].pro_asso_photo1;

                                    // $("#txtImageURL11").val(lclObj[i].pro_asso_photo1);
                                    numRows1++;
                                }

                                if(lclObj[i].pro_asso_fullname2 != "") {
                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td><td><a href="#" class="remove_field1"><span class="fa fa-minus-circle fa-lg icon_remove1"></span></a></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname2);
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email2);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i]. pro_asso_mobile_no2);
                                    document.getElementById("AssimgBioData12").src = lclObj[i].pro_asso_photo2;
                                    // $("#txtImageURL12").val(lclObj[i].pro_asso_photo2);
                                    numRows1++;

                                }

                                if(lclObj[i].pro_asso_fullname3 != "") {

                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td><td><a href="#" class="remove_field1"><span class="fa fa-minus-circle fa-lg icon_remove1"></span></a></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname3);
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email3);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i]. pro_asso_mobile_no3);
                                    document.getElementById("AssimgBioData13").src = lclObj[i].pro_asso_photo3;
                                    // $("#txtImageURL13").val(lclObj[i].pro_asso_photo3);
                                    numRows1++;

                                }

                                if(lclObj[i].pro_asso_fullname4 != "") {

                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td><td><a href="#" class="remove_field1"><span class="fa fa-minus-circle fa-lg icon_remove1"></span></a></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname4);
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email4);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i]. pro_asso_mobile_no4);
                                    document.getElementById("AssimgBioData14").src = lclObj[i].pro_asso_photo4;
                                    // $("#txtImageURL14").val(lclObj[i].pro_asso_photo4);
                                    numRows1++;

                                } 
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

                          $.post('delete/post/project_reg', {

                            id: $(this).data("row-pro_id"),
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

                $(".command-send").click(function() {
                 $("#txtSMSID").val($(this).data("row-pro_id"));
                 refreshAdd();
                // alert("send")
                 $('#sms_email').modal('show');

               });

               $(".command-print").click(function() {

                 $('#txtPrintFullName').val($(this).data("pro_led_fullname"));
                 $('#txtPrintEmail').val($(this).data("pro_led_email"));
                 $('#txtPrintMobile').val($(this).data("pro_led_mobile_no"));
                 $('#txtPrintTitle').val($(this).data("pro_title"));
                 $('#txtPrintDate').val($(this).data("pro_reg_date"));
                 $('#txtPrintRegId').val($(this).data("pro_led_fullname"));
                 $('#ProPrintimgBioData').val($(this).data("pro_led_photo"));
                 document.getElementById("ProPrintimgBioData").src = $(this).data("pro_led_photo");
                     var formData = new FormData();

                        formData.append("inputVal", $(this).data("pro_id"));
                    // alert($(this).data("in_id"));
                         $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: "{{ url('/get_project_data/post/project_reg') }}",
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
                                $("#printCompanyName").text(lclObj[i].pro_company_name);
                                $("#printCompanyGSTIN").text(lclObj[i].pro_gstin);
                                $("#printCompanyAddress").text(lclObj[i].pro_company_address);

                                $("#txtPrintProTitle").val(lclObj[i].pro_title);
                                $("#txtPrintTotalFees").val(lclObj[i].pro_total_fees);
                                $("#txtPrintPaidFees").val(lclObj[i].pro_fees_paid);
                                $("#txtPrintBalence").val(lclObj[i].pro_fees_bal);
                                $("#txtPrintClg").val(lclObj[i].pro_stu_clg_name);
                                $("#txtPrintDepartment").val(lclObj[i].pro_stu_department_name);
                                $("#txtPrintSem").val(lclObj[i].pro_stud_sem);
                                $("#checkAssociateCount").val('');
                                $("#txtPrintAssoFullName1").val(lclObj[i].pro_asso_fullname1);
                                if(lclObj[i].pro_asso_fullname1 != "") {
                                  $("#checkAssociateCount").val("1");
                                }
                                $("#txtAssoPrintEmail1").val(lclObj[i].pro_asso_email1);
                                $("#txtAssoPrintMobile1").val(lclObj[i].pro_asso_mobile_no1);
                                $('#AssoPrintimgBioData1').val($(this).data("pro_asso_photo1"));
                                document.getElementById("AssoPrintimgBioData1").src = lclObj[i].pro_asso_photo1;

                                $("#txtPrintAssoFullName2").val(lclObj[i].pro_asso_fullname2);
                                if(lclObj[i].pro_asso_fullname2 != "") {
                                  var lclCountAssociate = $("#checkAssociateCount").val();
                                  $("#checkAssociateCount").val(parseInt(lclCountAssociate) + 1);

                                }
                                $("#txtAssoPrintEmail2").val(lclObj[i].pro_asso_email2);
                                $("#txtAssoPrintMobile2").val(lclObj[i].pro_asso_mobile_no2);
                                $('#AssoPrintimgBioData2').val($(this).data("pro_asso_photo2"));
                                document.getElementById("AssoPrintimgBioData2").src = lclObj[i].pro_asso_photo2;

                                $("#txtPrintAssoFullName3").val(lclObj[i].pro_asso_fullname3);

                                if(lclObj[i].pro_asso_fullname3 != "") {
                                  var lclCountAssociate = $("#checkAssociateCount").val();
                                  $("#checkAssociateCount").val(parseInt(lclCountAssociate) + 1);

                                }
                                $("#txtAssoPrintEmail3").val(lclObj[i].pro_asso_email3);
                                $("#txtAssoPrintMobile3").val(lclObj[i].pro_asso_mobile_no3);
                                $('#AssoPrintimgBioData3').val($(this).data("pro_asso_photo3"));
                                document.getElementById("AssoPrintimgBioData3").src = lclObj[i].pro_asso_photo3;

                                $("#txtPrintAssoFullName4").val(lclObj[i].pro_asso_fullname4);
                                if(lclObj[i].pro_asso_fullname4 != "") {
                                  var lclCountAssociate = $("#checkAssociateCount").val();
                                  $("#checkAssociateCount").val(parseInt(lclCountAssociate) + 1);

                                }
                                $("#txtAssoPrintEmail4").val(lclObj[i].pro_asso_email4);
                                $("#txtAssoPrintMobile4").val(lclObj[i].pro_asso_mobile_no4);
                                $('#AssoPrintimgBioData4').val($(this).data("pro_asso_photo4"));
                                document.getElementById("AssoPrintimgBioData4").src = lclObj[i].pro_asso_photo4;
                              }

                              $("#btn_Print").click();
                           }
   
                        });
                });

             });

            $("#command-add-pro").click(function() {
                refreshAdd(); 
                $('#add_pro_model').modal('show');
            });

           
            $("#btn_add_pro").click(function() {
        
              if( $('#txtLedFullname').val().trim().length <=0 ){
                  alert("Please Enter Project Leader FullName.");
                  $('#txtLedFullname').focus();
                  return false;
              } 

              if( $('#txtLedEmail').val().trim().length <=0 ){
                  alert("Please Enter  Project Leader Email Id.");
                  $('#txtLedEmail').focus();
                  return false;
              }

              if(!validateEmail($('#txtLedEmail').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtLedEmail').focus();
                  return false;
              }

              if( $('#txtLedMobile').val().trim().length <10 ){
                  alert("Please Enter 10 digits of Mobile Number ");
                  $('#txtLedMobile').focus();
                  return false;
              } 

              if( $('#txtLedImage').val() == ""){
                  alert("Please Select Image.");
                  $('#txtLedImage').focus();
                  return false;
              } 

              if( $('#selCollage').val() == ""){
                  alert("Please Select Collage Name.");
                  $('#selCollage').focus();
                  return false;
              } 

              if( $('#selDepartment').val() == ""){
                  alert("Please Select Department Name.");
                  $('#txtPADeartment').focus();
                  return false;
              } 

              if( $('#selSem').val() == ""){
                  alert("Please Select Semester.");
                  $('#selSem').focus();
                  return false;
              } 

              if( $('#txtProTitle').val().trim().length <=0 ){
                  alert("Please Enter Project Title.");
                  $('#txtProTitle').focus();
                  return false;
              } 

              if( $('#txtProRegDate').val().trim().length <=0 ){
                  alert("Please Enter Project Registration Date.");
                  $('#txtProRegDate').focus();
                  return false;
              } 

              if( $('#selRegStatus').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus').focus();
                  return false;
              }

              if( $('#txtAssoFullname1').val() == ""){
                  alert("Atlest add 1 project Associate.");
                  $('#txtAssoFullname1').focus();
                  return false;
              } 

              if( $('#selCompanyAddress').val().trim().length <=0 ){
                  alert("Please Enter Comapany Address.");
                  $('#selCompanyAddress').focus();
                  return false;
              }

              if( $('#txtPTotalFees').val() == 0 ){
                  alert("Please Enter Total Fees.");
                  $('#txtPTotalFees').focus();
                  return false;
              }

              var newRow = numRows - 1;
              if($('#txtAssoEmail'+newRow).val() != undefined) {

                if( !validateEmail($('#txtAssoEmail'+newRow).val())){
                  alert("Please Enter Valid Email ID");
                  $('#txtAssoEmail'+newRow).focus();
                  return false;
                }
                
              }

              if($('#txtAssoMobile'+newRow).val() != undefined) {

                  if( $('#txtAssoMobile'+newRow).val().trim().length < 10 ){
                    alert("Please Enter 10 digits of Mobile Number");
                    $('#txtAssoMobile'+newRow).focus();
                    return false;
                  }
                }
                $("#btn_add_pro").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit_pro").click(function() {
                if( $('#txtLedFullname1').val().trim().length <=0 ){
                  alert("Please Enter Project Leader FullName.");
                  $('#txtLedFullname1').focus();
                  return false;
              } 

              if( $('#txtLedEmail1').val().trim().length <=0 ){
                  alert("Please Enter  Project Leader Email Id.");
                  $('#txtLedEmail1').focus();
                  return false;
              }

              if(!validateEmail($('#txtLedEmail1').val()) ){
                  alert("Please Enter Valid Email ID.");
                  $('#txtLedEmail1').focus();
                  return false;
              }

              if( $('#txtLedMobile1').val().trim().length <10 ){
                  alert("Please Enter 10 digits of Mobile Number ");
                  $('#txtLedMobile1').focus();
                  return false;
              } 

              if( $('#selCollage1').val().trim().length <=0 ){
                  alert("Please Enter Collage Name.");
                  $('#selCollage1').focus();
                  return false;
              } 

              if( $('#selDepartment1').val().trim().length <=0 ){
                  alert("Please Enter Department Name.");
                  $('#txtPADeartment1').focus();
                  return false;
              } 

              if( $('#selSem1').val().trim().length <=0 ){
                  alert("Please Enter Semester.");
                  $('#selSem1').focus();
                  return false;
              } 

              if( $('#txtProTitle1').val().trim().length <=0 ){
                  alert("Please Enter Project Title.");
                  $('#txtProTitle1').focus();
                  return false;
              } 

              if( $('#txtProRegDate1').val().trim().length <=0 ){
                  alert("Please Enter Project Registration Date.");
                  $('#txtProRegDate1').focus();
                  return false;
              } 

              if( $('#selRegStatus1').val().trim().length <=0 ){
                  alert("Please Select Registration Status.");
                  $('#selRegStatus1').focus();
                  return false;
              }

              if( $("#LimgBioData1").attr('src') == "uploaded-images/img/no_image.png") {
                    alert("Please Select Image");
                    $("#LimgBioData1").focus();
                    return false;
              }

              if( $('#selCompanyAddress1').val().trim().length <=0 ){
                  alert("Please Enter Comapany Address.");
                  $('#selCompanyAddress1').focus();
                  return false;
              }
              // alert(numRows1);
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
                $("#btn_edit_pro").prop("disabled", true);

                ajaxAction("edit");
            });

             $("#btn_pay_pro").click(function() {
              if($("#txtPTotalFees").val() == 0){
                alert("Please Enter Total Amount Then Proceed For Payment."); 
                return false;   
              } 
               $('#project_payment_model').modal('show');
            });

             $("#btn_pay_pro_edit").click(function() {
              refreshAdd();
              if($("#txtCTotalFees1").val() == 0){
                alert("Please Enter Total Amount Then Proceed For Payment."); 
                return false;   
              } 
               $('#edit_project_payment_model').modal('show');
            });

             $("#btn_add_pay_project").click(function() {
              
              if( $('#selPayMode').val().trim().length <=0 ){
                  alert("Please Select Payment Mode.");
                  $('#selPayMode').focus();
                  return false;
              } 
              
              if( $('#txtTranId').val().trim().length <=0 ){
                  alert("Please Enter Transaction ID.");
                  $('#txtTranId').focus();
                  return false;
              } 

              if( $('#txtPayDate').val().trim().length <=0 ){
                  alert("Please Enter Payment Date.");
                  $('#txtPayDate').focus();
                  return false;
              } 

              if( $('#txtPayAmount').val().trim().length <=0 ){
                  alert("Please Enter Amount.");
                  $('#txtPayAmount').focus();
                  return false;
              } 

              if( $('#txtPImage').val() == ""){
                  alert("Please Select Image.");
                  $('#txtPImage').focus();
                  return false;
              } 
                // ajaxCoursePay("add");
                $('#project_payment_model').modal('hide');

            });

            $("#btn_edit_add_pay_project").click(function() {
              
              if( $('#selPayMode1').val() == "" ){
                  alert("Please Select Payment Mode.");
                  $('#selPayMode1').focus();
                  return false;
              } 
              
              if( $('#txtTranId1').val() == "" ){
                  alert("Please Enter Transaction ID.");
                  $('#txtTranId1').focus();
                  return false;
              } 

              if( $('#txtPayDate1').val() == "" ){
                  alert("Please Enter Payment Date.");
                  $('#txtPayDate1').focus();
                  return false;
              } 

              if( $('#txtPayAmount1').val() == ""){
                  alert("Please Enter Amount.");
                  $('#txtPayAmount1').focus();
                  return false;
              } 

              if( $('#txtPImage1').val() == ""){
                  alert("Please Select Image.");
                  $('#txtPImage1').focus();
                  return false;
              } 
                // ajaxCoursePay("add");
                $('#edit_project_payment_model').modal('hide');

            });

            $("#btn_his_pro").click(function() {
              $('#project_history_model').modal('show');
            });

             $("#btn_his_pro_edit").click(function() {
              $('#project_history_model').modal('show');

                ajaxProPayHistory("edit");

            });

             $("#btn_edit_pay_pro_his").click(function() {
              if($("#txtPHImage1").val() == ""){
                alert("Please Select Transaction Image.");
                return false;
              } else{
                updatePaymentHistoryImage();
              }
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
                    formData.append("txtSMS", $("#txtSendSms").val());
                    formData.append("txtMail", $("#txtSendEmail").val());

                         $.ajaxSetup({
                            headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                          });
                        $.ajax({
                            url: "{{ url('/send_sms_details/post/project_reg') }}",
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

               var lclImage1 = document.getElementById("txtLedImage");
               var formData = new FormData();
               if($("#txtPImage").val() != ""){
                 var lclPImage1 = document.getElementById("txtPImage");
                 var lclPImage2 = lclPImage1.files[0];
                 formData.append("pimage", lclPImage2);
                 $("#PimagePath").val('');  
                 formData.append("PimagePath", $("#PimagePath").val());

              } else {
                 // $("#CPimagePath").val('');  
                 formData.append("PimagePath", $("#PimagePath").val());
              }
                var lclImage2 = lclImage1.files[0];
                formData.append("limage", lclImage2);
                formData.append("action", action);
                $("#txtNewAssoName").val('');
                $("#txtNewAssoEmail").val('');
                $("#txtNewAssoMobile").val('');
                $("#txtImageURL1").val('');
                $("#txtImageURL2").val('');
                $("#txtImageURL3").val('');
                $("#txtImageURL4").val('');

              for (var x = 1; x < numRows; x++) {
                var lclAssoName = $("#txtAssoFullname"+x).val();
                // alert(lclAssoName);
                var lclAssoEmail = $("#txtAssoEmail"+x).val();
                var lclAssoMobile = $("#txtAssoMobile"+x).val();
                var lclAssoImage = $("#AssimgBioData"+x).prop('src');
                // alert(lclAssoImage);
                // alert( $("#AssimgBioData"+x).prop('src') );
                
                if(lclAssoName == undefined || lclAssoName == ""){

                } else {

                  $("#txtNewAssoName").val($("#txtNewAssoName").val()+","+lclAssoName);
                  $("#txtNewAssoEmail").val($("#txtNewAssoEmail").val()+","+lclAssoEmail);
                  $("#txtNewAssoMobile").val($("#txtNewAssoMobile").val()+","+lclAssoMobile);

                  if($("#txtImageURL1").val() == "") {
                    $("#txtImageURL1").val(lclAssoImage);
                  } else if($("#txtImageURL2").val() == "") {
                    $("#txtImageURL2").val(lclAssoImage);
                  } else if($("#txtImageURL3").val() == "") {
                    $("#txtImageURL3").val(lclAssoImage);
                  } else if($("#txtImageURL4").val() == "") {
                    $("#txtImageURL4").val(lclAssoImage);
                  }

                }

              }

               formData.append("txtLedFullname", $('#txtLedFullname').val());
               formData.append("txtLedEmail", $('#txtLedEmail').val());
               formData.append("txtLedMobile", $('#txtLedMobile').val());
               formData.append("selCollage", $('#selCollage').val());
               formData.append("selDepartment", $('#selDepartment').val());
               formData.append("selSem", $('#selSem').val());
               formData.append("txtProTitle", $('#txtProTitle').val());
               formData.append("txtProRegDate", $('#txtProRegDate').val());
               formData.append("selRegStatus", $('#selRegStatus').val());
               formData.append("selCompanyAddress", $('#selCompanyAddress').val());
               formData.append("txtGstin", $('#txtGstin').val());
               formData.append("txtEmail", $('#txtEmail').val());
               formData.append("txtContact", $('#txtContact').val());
               formData.append("txtCompanyAddress", $('#txtCompanyAddress').val());
               formData.append("txtPTotalFees", $('#txtPTotalFees').val());
               formData.append("txtPPaidFees", $('#txtPPaidFees').val());
               formData.append("txtPBalance", $('#txtPBalance').val());
               formData.append("selPayMode", $('#selPayMode').val());
               formData.append("txtTranId", $('#txtTranId').val());
               formData.append("txtPayDate", $('#txtPayDate').val());
               formData.append("txtPayAmount", $('#txtPayAmount').val());
               formData.append('txtNewAssoName', $("#txtNewAssoName").val());
               formData.append('txtNewAssoEmail', $("#txtNewAssoEmail").val());
               formData.append('txtNewAssoMobile', $("#txtNewAssoMobile").val());
               formData.append('txtImageURL1', $("#txtImageURL1").val());
               formData.append('txtImageURL2', $("#txtImageURL2").val());
               formData.append('txtImageURL3', $("#txtImageURL3").val());
               formData.append('txtImageURL4', $("#txtImageURL4").val());

               $.ajax({
                  url: "{{ url('/insert/post/project_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#btn_add_pro").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_pro_model').modal('hide');
                     } 
                  }
              });

             } else {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              $("#txtNewAssoName1").val('');
              $("#txtNewAssoEmail1").val('');
              $("#txtNewAssoMobile1").val('');
              $("#txtNewAssoImage1").val('');
              $("#txtImageURL11").val('');
              $("#txtImageURL12").val('');
              $("#txtImageURL13").val('');
              $("#txtImageURL14").val('');

              var numRows = 1;
              for (var x = 1; x < numRows1; x++) {

                var lclAssoName = $("#txtAssoFullname1"+x).val();
                var lclAssoEmail = $("#txtAssoEmail1"+x).val();
                var lclAssoMobile = $("#txtAssoMobile1"+x).val();
                var lclAssoImage = $("#AssimgBioData1"+x).prop('src');
                
                
                if(lclAssoName == undefined || lclAssoName == "") {

                } else {

                  $("#txtNewAssoName1").val($("#txtNewAssoName1").val()+","+lclAssoName);
                  $("#txtNewAssoEmail1").val($("#txtNewAssoEmail1").val()+","+lclAssoEmail);
                  $("#txtNewAssoMobile1").val($("#txtNewAssoMobile1").val()+","+lclAssoMobile);
                  // alert(lclAssoImage);

                  // alert($("#txtImageURL11").val());
                  // alert(numRows);
                  if(numRows == 1) {
                    // alert(lclAssoImage);
                    $("#txtImageURL11").val(lclAssoImage);
                  } else if(numRows == 2) {
                    // alert(lclAssoImage);
                    $("#txtImageURL12").val(lclAssoImage);
                  } else if(numRows == 3) {
                    $("#txtImageURL13").val(lclAssoImage);
                  } else if(numRows == 4) {
                    $("#txtImageURL14").val(lclAssoImage);
                  }

                  numRows++;
                  
                }

              }
                
              var formData = new FormData();
              if($("#txtLedImage1").val() != ""){
                 var lclImage1 = document.getElementById("txtLedImage1");
                 var lclImage2 = lclImage1.files[0];
                formData.append("limage1", lclImage2);
                $("#LedimagePath1").val(''); 
              } 

              if($("#txtPImage1").val() != ""){
                 var lclPImage1 = document.getElementById("txtPImage1");
                 var lclPImage2 = lclPImage1.files[0];
                formData.append("pimage1", lclPImage2);
                 $("#PimagePath1").val('');  
                formData.append("PimagePath1", $("#PimagePath1").val());1 
              } else {
                 formData.append("PimagePath1", $("#PimagePath1").val());
              }
    
               formData.append("LedimagePath1", $("#LedimagePath1").val());
               formData.append("edit_id", $("#edit_id").val());
               formData.append("txtPUniqueId1", $("#txtPUniqueId1").val());
               formData.append("txtLedFullname1", $('#txtLedFullname1').val());
               formData.append("txtLedEmail1", $('#txtLedEmail1').val());
               formData.append("txtLedMobile1", $('#txtLedMobile1').val());
               formData.append("selCollage1", $('#selCollage1').val());
               formData.append("selDepartment1", $('#selDepartment1').val());
               formData.append("selSem1", $('#selSem1').val());
               formData.append("txtProTitle1", $('#txtProTitle1').val());
               formData.append("txtProRegDate1", $('#txtProRegDate1').val());
               formData.append("selRegStatus1", $('#selRegStatus1').val());
               formData.append("selCompanyAddress1", $('#selCompanyAddress1').val());
               formData.append("txtGstin1", $('#txtGstin1').val());
               formData.append("txtEmail1", $('#txtEmail1').val());
               formData.append("txtContact1", $('#txtContact1').val());
               formData.append("txtCompanyAddress1", $('#txtCompanyAddress1').val());
               formData.append("txtPTotalFees1", $('#txtPTotalFees1').val());
               formData.append("txtPBalance1", $('#txtPBalance1').val());
               formData.append("selPayMode1", $('#selPayMode1').val());
               formData.append("txtTranId1", $('#txtTranId1').val());
               formData.append("txtPayDate1", $('#txtPayDate1').val());
               formData.append("txtPayAmount1", $('#txtPayAmount1').val());
               if($("#txtPPaidFees1").val() == ""){
                formData.append("txtPEPaidFees1", $('#txtPEPaidFees1').val());
              } else{
                formData.append("txtPEPaidFees1", $('#txtPPaidFees1').val());
              }
               formData.append("txtPUniqueId1", $("#txtPUniqueId1").val());
               formData.append('txtNewAssoName1', $("#txtNewAssoName1").val());
               formData.append('txtNewAssoEmail1', $("#txtNewAssoEmail1").val());
               formData.append('txtNewAssoMobile1', $("#txtNewAssoMobile1").val());
               formData.append('txtImageURL11', $("#txtImageURL11").val());
               formData.append('txtImageURL12', $("#txtImageURL12").val());
               formData.append('txtImageURL13', $("#txtImageURL13").val());
               formData.append('txtImageURL14', $("#txtImageURL14").val());
                // formData.append("creg_id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/project_reg') }}",
                  method: 'post',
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
                  }
              });
             }
            }

    function ajaxProPayHistory(action) {

      if(action == "edit") {

        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });

        var formData = new FormData();
   
        formData.append("edit_id", $('#edit_id').val());
        $("#tblProhistory tr:gt(0)").remove();
        formData.append("txtID", $("#txtID").val());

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
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);
                            $("input[type=checkbox]").prop('checked',false);
                            var count = 0;
                             for(var i = 0; i < lclObj.length; i++) {
                              count++;
                                // alert(lclObj[i].ipay_ig_id);
                                $("#tblProhistory").append("<tr><td style='display:none;'>"+lclObj[i].pro_pay_id+"</td><td>"+count+"</td><td>"+lclObj[i].pro_pay_payment_mode+"</td><td>"+lclObj[i].pro_pay_transaction_id+"</td><td>"+lclObj[i].pro_pay_date+"</td><td>"+lclObj[i].pro_pay_amount+"</td><td><a href='"+lclObj[i].pro_pay_image+"' target='_blank'><img src="+lclObj[i].pro_pay_image+" height='40' width='30'></a><a href='"+lclObj[i].pro_pay_image+"' download><i class='fa fa-download' aria-hidden='true' id='downloadBtn'></i></a></td><td onclick='getFirstCloumnValue();'><button class='pay_history_edit' type='button' id="+lclObj[i].pro_pay_id+"><span class='fa fa-pencil'></span></button></td><td style='display:none;'>"+lclObj[i].pro_pay_image+"</td><td onclick='getFirstCloumnValue1();'><button type='button' class='view_history' id="+lclObj[i].pro_pay_id+"><span class='fa fa-eye'></span</button></td></tr>")
                             }

                  }
              });
            }
        }
        function refreshAdd() {

          var numRows = 1;
          $("#txtLedFullname").val(""); 
          $("#txtLedEmail").val("");     
          $("#txtLedMobile").val("");          
          $("#selCollage").val("");     
          $("#selDepartment").val("");     
          $("#selSem").val("");     
          $("#txtProTitle").val("");     
          $("#txtProRegDate").val(""); 
          $("#selRegStatus").val("");         
          $("#txtPTotalFees").val("");     
          $("#txtPPaidFees").val("");     
          $("#txtPBalance").val("");     
          $("#txtLedFullname").val("");  
          $('#tableasso tbody').empty(); 
          $("#selPayMode").val("");
          $("#txtTranId").val("");
          $("#txtPayDate").val("");
          $("#txtPayAmount").val("0"); 
          $("#txtPImage").val("");
          $("#txtSendSms").val("");
          $("#txtSendEmail").val("");
          // $("#CPimgBioData").val("NoImage");
          $("#").attr('src', 'uploaded-images/img/no_image.png');
          $("#selPayMode1").val("");
          $("#txtTranId1").val("");
          $("#txtPayDate1").val("");
          $("#txtPayAmount1").val("0");   
          $("#PimgBioData1").attr('src', 'uploaded-images/img/no_image.png'); 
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



<div id="div-project" class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add-pro" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Project</button></div>

                  <div id="table-project" class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="pro_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="pro_reg_id">Registration Id</th>
                              <th data-column-id="pro_led_fullname">Project Leader Name</th>
                              <th data-column-id="pro_led_email">Email Id</th>
                              <th data-column-id="pro_led_photo" data-formatter= "image1">Photo</th>
                              <th data-column-id="pro_led_mobile_no">Mobile No</th>
                              <th data-column-id="pro_reg_date">Registration Date</th>
                              <th data-column-id="pro_title">Project Title</th>
                              <th data-column-id="pro_status" data-visible="false"></th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                            <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->pro_id}}</td>
                                   <td>{{$details->pro_reg_id}}</td>
                                   <td>{{$details->pro_led_fullname}}</td>
                                   <td>{{$details->pro_led_email}}</td>
                                   <td>{{$details->pro_led_photo}}</td>
                                   <td>{{$details->pro_led_mobile_no}}</td>
                                   <td>{{$details->pro_reg_date}}</td>
                                   <td>{{$details->pro_title}}</td>
                                   <td>{{$details->pro_status}}</td>


                                </tr>
                                @endforeach
                        </tbody>  
                        </table>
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

<div id="add_pro_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 90%">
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

              <div class="row">
                <div class="col-sm-12">

                  <div class="col-sm-9">
                    <div class="form-group">
                        <label class="control-label">Full Name:*</label>
                        <input type="text" class="form-control" id="txtLedFullname" name="txtLedFullname" autofocus onkeypress="return isAlpha(event);">
                    </div>

                     <div class="form-group">
                        <label class="control-label">Email:*</label>
                        <input type="text" class="form-control" id="txtLedEmail" name="txtLedEmail" autofocus >
                    </div>

                    <div class="form-group">
                        <label class="control-label">Mobile No:*</label>
                        <input type="text" class="form-control" id="txtLedMobile" name="txtLedMobile" autofocus onkeypress="return isNumber(event);" maxlength="10">
                    </div>

                  </div>

                  <div class="col-sm-3">
                      <div class="form-group">
                          <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('LimgBioData', 1)"></i>
                          <input type='file' name="txtLedImage" id="txtLedImage" onchange="readAttachImage(this,'LimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="LimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="LimgBioData" onclick="openUpload('txtLedImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="LedimagePath" id="LedimagePath">
                      </div>
                    </div>
                  </div>
                </div>

              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">College Name:</label>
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
                             <option value="{{ $dept->dp_department_name}}">{{ $dept->dp_department_name }}
                               @endforeach
                             </option>
   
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

              <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-6">
                      <label for="name" class="control-label">Registration Date*</label>
                      <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                            <input class="form-control" type="text" id="txtProRegDate" name="txtProRegDate">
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
                  <div class="form-group col-sm-6">
                     <label class="control-label">Project Title:*</label>
                    <input type="text" class="form-control" id="txtProTitle" name="txtProTitle" autofocus>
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

                </div>
              </div>

                 <div class="form-group col-sm-12">
                    <button type="button" class="btn btn-xs btn-default" style="z-index: 999;" id="btn_asso" ><span class="glyphicon glyphicon-plus"></span> Add Associate</button>
                    
                  </div>

                  <div class="row"  id="div_new_expense">
                    <div class="col-sm-12">
                      <table id="tableasso" class="table">
                        
                      </table>
                    </div>
                  </div>

                  <div class="row" id="urlInputs" style="display: none;">

                  <input type="text" id="txtImageURL1">
                  <input type="text" id="txtImageURL2">
                  <input type="text" id="txtImageURL3">
                  <input type="text" id="txtImageURL4">
                  <input type="text" id="checkAssociateCount">
                  <input type="text" id="txtNewAssoName">
                  <input type="text" id="txtNewAssoEmail">
                  <input type="text" id="txtNewAssoMobile">
                  <input type="text" id="txtID">
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">Total Fees:*</label>
                      <input type="text" class="form-control" id="txtPTotalFees" name="txtPTotalFees" onkeypress="return isNumber(event);">
                    </div>

                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">Paid Fees:*</label>
                      <input type="text" class="form-control" id="txtPPaidFees" name="txtPPaidFees" onkeypress="return isNumber(event);" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label for="name" class="control-label">Balance:</label>
                      <input type="text" class="form-control" id="txtPBalance" name="txtPBalance" onkeypress="return isNumber(event);" readonly>
                    </div>
                  </div>
                </div>

                <input type="hidden" class="form-control" id="txtCompanyName" name="txtCompanyName">
                <input type="hidden" class="form-control" id="txtGstin" name="txtGstin">
                <input type="hidden" class="form-control" id="txtEmail" name="txtEmail">
                <input type="hidden" class="form-control" id="txtContact" name="txtContact">
                <input type="hidden" class="form-control" id="txtCompanyAddress" name="txtCompanyAddress">

                <div class="form-group col-sm-12">
                    <button type="button" id="btn_pay_pro" class="btn btn-primary">Pay</button>
                    <button type="button" id="btn_his_pro" class="btn btn-primary">Payment History</button>
                </div> 

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_Print" class="btn btn-primary" style="display: none;">Print</button>
                    <button type="button" id="btn_add_pro" class="btn btn-primary">Save</button>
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
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

            <div class="form-group">
                  <h4><b>Project Leader</b></h4>
                </div>
      
          <div class="row">
                <div class="col-sm-12">

                  <div class="col-sm-9">
                    <div class="form-group">
                        <label class="control-label">Full Name:*</label>
                        <input type="text" class="form-control" id="txtLedFullname1" name="txtLedFullname1" autofocus onkeypress="return isAlpha(event);">
                    </div>

                    <div class="form-group">
                        <label class="control-label">Email:*</label>
                        <input type="text" class="form-control" id="txtLedEmail1" name="txtLedEmail1" autofocus >
                    </div>

                    <div class="form-group">
                        <label class="control-label">Mobile No:*</label>
                        <input type="text" class="form-control" id="txtLedMobile1" name="txtLedMobile1" autofocus onkeypress="return isNumber(event);" maxlength="10">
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
                           <option value="{{ $dept->dp_department_name}}">{{ $dept->dp_department_name }}
                             @endforeach
                           </option>
 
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

              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Registration Date*</label>
                    <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtProRegDate1" name="txtProRegDate1">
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
                  <div class="form-group col-sm-6">
                    <label class="control-label">Project Title:*</label>
                    <input type="text" class="form-control" id="txtProTitle1" name="txtProTitle1" autofocus>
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

                </div>
              </div>

              <div class="form-group col-sm-12">
                    <button type="button" class="btn btn-xs btn-default" style="z-index: 999;" id="btn_asso1" ><span class="glyphicon glyphicon-plus"></span> Add Associate</button>  
              </div>

              <div class="row" id="div_new_expense1">
                <div class="container">
                  <div id="tableasso1" class="table">
                      
                  </div>
                </div>
              </div>

                <div class="row" id="urlInputs" style="display: none;">
                  <input type="hidden" id="txtNewAssoName1">
                  <input type="hidden" id="txtNewAssoEmail1">
                  <input type="hidden" id="txtNewAssoMobile1">
                  <input type="hidden" id="txtID">

                  <input type="text" id="txtImageURL11">
                  <input type="text" id="txtImageURL12">
                  <input type="text" id="txtImageURL13">
                  <input type="text" id="txtImageURL14">
                </div>

                <div class="row">
                  <div class="col-sm-12">
                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Total Fees:*</label>
                    <input type="text" class="form-control" id="txtPTotalFees1" name="txtPTotalFees1" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Paid Fees:*</label>
                    <input type="text" class="form-control" id="txtPPaidFees1" name="txtPPaidFees1" onkeypress="return isNumber(event);" readonly>
                    <input type="hidden" class="form-control" id="txtPEPaidFees1" name="txtPEPaidFees1" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-4">
                    <label for="name" class="control-label">Balance:</label>
                    <input type="text" class="form-control" id="txtPBalance1" name="txtPBalance1" onkeypress="return isNumber(event);" readonly>
                  </div>
                  </div> 
                  </div>
                </div>

               
                  <input type="hidden" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                  <input type="hidden" class="form-control" id="txtGstin1" name="txtGstin1">
                  <input type="hidden" class="form-control" id="txtEmail1" name="txtEmail1">
                  <input type="hidden" class="form-control" id="txtContact1" name="txtContact1">
                  <input type="hidden" class="form-control" id="txtCompanyAddress1" name="txtCompanyAddress1">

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

<div id="project_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 
                  <select class="form-control" id="selPayMode" name="selPayMode" autofocus>
                      <option value="">Select Payment Mode:</option>
                      @foreach($lclPayment as $pay)
                           <option value="{{ $pay->pm_payment}}">{{ $pay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtTranId" name="txtTranId" autofocus>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtPayDate" name="txtPayDate">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtPayAmount" name="txtPayAmount" autofocus>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('PimgBioData', 1)"></i>
                          <input type='file' name="txtPImage" id="txtPImage" onchange="readAttachImage(this,'PimgBioData');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="PimgBioData"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="PimgBioData" onclick="openUpload('txtPImage');" class="btn-upload" value="Upload">
                          <input type="hidden" name="PimagePath" id="PimagePath" value="NoImage">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtPUniqueId1" id="txtPUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_add_pay_project" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="edit_project_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 
                  <select class="form-control" id="selPayMode1" name="selPayMode1" autofocus>
                      <option value="">Select Payment Mode:</option>
                      @foreach($lclPayment as $pay)
                           <option value="{{ $pay->pm_payment}}">{{ $pay->pm_payment }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtTranId1" name="txtTranId1" autofocus>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtPayDate1" name="txtPayDate1">
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtPayAmount1" name="txtPayAmount1" autofocus>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image*</label>
                    <div class="form-group">
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  
                        onclick="delUploadBioData('PimgBioData1', 1)"></i>
                          <input type='file' name="txtPImage1" id="txtPImage1" onchange="readAttachImage(this,'PimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="PimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="PimgBioData1" 
                          onclick="openUpload('txtPImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="PimagePath1" id="PimagePath1" value="NoImage">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtPUniqueId1" id="txtPUniqueId1">

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_add_pay_project" class="btn btn-primary">Pay</button>
                </div>
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="project_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Payment History</h4>
            </div>

             <div id="table-project" class="well clearfix table-responsive" >

                <table class="table table-condensed table-hover table-striped" id="tblProhistory">  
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

<div id="edit_pro_his_payment_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                        <i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick="delUploadBioData('PHimgBioData1', 1)"></i>
                          <input type='file' name="txtPHImage1" id="txtPHImage1" onchange="readAttachImage(this,'PHimgBioData1');" class="hidden">
                          <img src="uploaded-images/img/no_image.png" id="PHimgBioData1"  height="150" width="150" class="border-grey upload">
                          <input type='button' name="btnBioData1" id="PHimgBioData1" 
                          onclick="openUpload('txtPHImage1');" class="btn-upload" value="Upload">
                          <input type="hidden" name="PHimagePath1" id="PHimagePath1">
                      </div>
                  </div>
          
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit_pay_pro_his" class="btn btn-primary">Update Payment</button>
                </div>
              
              </form>
      
        </div>
    </div>
</div>
</div>

<div id="view_pro_history_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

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
                 <input type="text" class="form-control" id="selPayHisMode1" name="selPayHisMode1" readonly>

                </div>

                <div class="form-group">
                  <label class="control-label">Transaction Id/Cheque No:*</label>
                  <input type="text" class="form-control" id="txtHisTranId1" name="txtHisTranId1" readonly>
                  
                </div>

                <div class="form-group">
                  <label class="control-label">Date Of Payment*</label>
                  <div class="input-group date form_datetime" data-date-format="yyyy-mm-dd" data-link-field="dtp_input1">
                          <input class="form-control" type="text" id="txtPayHisDate1" name="txtPayHisDate1" readonly>
                          <span class="input-group-addon"><span class="glyphicon glyphicon-remove"></span></span>
                      <span class="input-group-addon"><span class="glyphicon glyphicon-th"></span></span>
                  </div>
                </div>

                <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Amount:*</label>
                  <input type="text" class="form-control" id="txtPayHisAmount1" name="txtPayHisAmount1" readonly>
                  
                </div>

                <div class="col-sm-6">
                  <label class="control-label">Image</label>
                    <div class="form-group">
                      
                          <input type='file' name="txtWPHisImage1" id="txtPHisImage1" onchange="readAttachImage(this,'PHisimgBioData1');" class="hidden" readonly>
                          <img src="uploaded-images/img/no_image.png" id="PHisimgBioData1"  height="150" width="150" class="border-grey upload" onclick="image(this)">

                          <input type="hidden" name="PHisimagePath1" id="PHisimagePath1">
                      </div>
                  </div>
                </div>

                <input type="hidden" name="txtPHisUniqueId1" id="txtPHisUniqueId1">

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
                  <img src="" id="ProPrintimgBioData"  height="150" width="150" >
                          
              </div>
          </div>
          <br>

    </td>
  </tr>
</table>

<table id="printTable4" >
   <tr>
      <td width="900">
          <h4>Associate Details</h4>
         <div class="container">
              <div class="center">
                <div class="name">
                  <label class="control-label">Full Name:</label><input type="text" class="form-control" id="txtPrintAssoFullName1" >
                </div>

                <div class="email">
                  <label class="control-label">Email Id:</label>
                  <input type="text" class="form-control" id="txtAssoPrintEmail1">
                </div>

                <div class="mobile">
                  <label>Mobile No:</label>
                  <input type="text" class="form-control" id="txtAssoPrintMobile1">
                </div>
              </div>
             
              <div class="col-sm-3">
                <br>
                  <img src="" id="AssoPrintimgBioData1"  height="150" width="150">
                          
              </div>
          </div>
          <br>

    </td>
  </tr>
</table>

<table id="printTable5">
   <tr>
      <td width="900">
          
         <div class="container">
              <div class="center">
                <div class="name">
                  <label class="control-label">Full Name:</label><input type="text" class="form-control" id="txtPrintAssoFullName2" >
                </div>

                <div class="email">
                  <label class="control-label">Email Id:</label>
                  <input type="text" class="form-control" id="txtAssoPrintEmail2">
                </div>

                <div class="mobile">
                  <label>Mobile No:</label>
                  <input type="text" class="form-control" id="txtAssoPrintMobile2">
                </div>
              </div>
             
              <div class="col-sm-3">
                <br>
                  <img src="" id="AssoPrintimgBioData2"  height="150" width="150">
                          
              </div>
          </div>
          <br>

    </td>
  </tr>
</table>

<table id="printTable6" >
   <tr>
      <td width="900">
          
         <div class="container">
              <div class="center">
                <div class="name">
                  <label class="control-label">Full Name:</label><input type="text" class="form-control" id="txtPrintAssoFullName3" >
                </div>

                <div class="email">
                  <label class="control-label">Email Id:</label>
                  <input type="text" class="form-control" id="txtAssoPrintEmail3">
                </div>

                <div class="mobile">
                  <label>Mobile No:</label>
                  <input type="text" class="form-control" id="txtAssoPrintMobile3">
                </div>
              </div>

              <div class="col-sm-3">
                <br>
                  <img src="" id="AssoPrintimgBioData3"  height="150" width="150">
                          
              </div>
          </div>
          <br>

    </td>
  </tr>
</table>

<table id="printTable7" >
   <tr>
      <td width="900">
          
         <div class="container">
              <div class="center">
                <div class="name">
                  <label class="control-label">Full Name:</label><input type="text" class="form-control" id="txtPrintAssoFullName4" >
                </div>

                <div class="email">
                  <label class="control-label">Email Id:</label>
                  <input type="text" class="form-control" id="txtAssoPrintEmail4">
                </div>

                <div class="mobile">
                  <label>Mobile No:</label>
                  <input type="text" class="form-control" id="txtAssoPrintMobile4">
                </div>
              </div>
             
              <div class="col-sm-3">
                <br>
                  <img src="" id="AssoPrintimgBioData4"  height="150" width="150">
                          
              </div>
          </div>
          <br>

    </td>
  </tr>
</table>


<table id="printTable8">
  <tr>
    <td>

        <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">Collage Name:</label><input type="text" class="form-control" id="txtPrintClg">
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Department Name:</label><input type="text" class="form-control" id="txtPrintDepartment">
            </div>
          </div>
        </div>

         <div class="container">
          <div class="centerhalf">
            <div class="">
              <label class="control-label">Semester:</label><input type="text" class="form-control" id="txtPrintSem">
            </div>
          </div>

          <div class="centerhalf">
            <div class="col-sm-6">
              <label class="control-label">Project Title:</label><input type="text" class="form-control" id="txtPrintProTitle">
            </div>
          </div>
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
               <p>&nbsp; The praticulars furnished above by us are true. During the stay at your organization we will abide the rules and regulations stipulated by you. The total period available for doing the Project is from ___to__ in the Infy SKY</p><br>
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