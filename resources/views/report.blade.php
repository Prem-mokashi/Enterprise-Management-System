
<!DOCTYPE html>
<html>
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
  <title> BILL-LARAVEL | REPORT </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  <!-- <link rel="stylesheet" href="utility/css"> -->
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap-datetimepicker.css') }}">
 
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ URL::asset('/css/theme.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/common.css') }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
  <script src="{{ URL::asset('/js/appKey.js')}}"></script>
  <script src="{{ URL::asset('/js/base64.js')}}"></script>
  <script src="{{ URL::asset('/js/aes.js')}}"></script>
  <script src="{{ URL::asset('/js/print.js')}}"></script>
  <script src="{{ URL::asset('/js/jsPurchase.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>

  <style type="text/css">
    #txtPurchase {
      height: 17px;
      width: 28px;
    }

    /*#tablePrintRows {
      border-left: hidden;
      border-right: hidden;
    }*/
  </style>
  <script type="text/javascript">

  function getDateValidation() {
    if($("#selDateFrom").val() == "") {
      alert("Please Select Date From");
      $("#selDateFrom").focus();
      return false;

    } else {
      $("#txtDate1").val($("#selDateFrom").val());
      $("#txtDate3").val($("#selDateFrom").val());
      $("#txtDate5").val($("#selDateFrom").val());
      $("#txtDate7").val($("#selDateFrom").val());
    }

    if($("#selDateTo").val() == "") {
      alert("Please Select Date To");
      $("#selDateTo").focus();
      return false;

    } else {
      $("#txtDate2").val($("#selDateTo").val());
      $("#txtDate4").val($("#selDateTo").val());
      $("#txtDate6").val($("#selDateTo").val());
      $("#txtDate8").val($("#selDateTo").val());
    }
  }

var lclSlNo = 0 ;
  $( document ).ready(function() {

    $(document).on("click", "#btnPrint", function (e) {
                   
                      $("#tableSrcAddress, #tableDesAddress, #tableSaleBalance, #tabPrintTotalAmt, #printDate, #headerOFPage").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/search_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "LEDGER ACCOUNT",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

    $(document).on("click", "#btnPrint1", function (e) {
                   
                      $("#tableSrcAddress, #tableDesAddress, #tableSaleBalance, #tabPrintTotalAmt, #printDate, #headerOFPage").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/search_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "LEDGER ACCOUNT",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

    $(document).on("click", "#printSalePurchase", function (e) {

                      $("#dateFromPurchaseSale").text($("#selDateFrom").val());
                      $("#dateToPurchaseSale").text($("#selDateTo").val());
                   
                      $("#printPurchase, #tableData, #tableData1").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/search_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "LEDGER ACCOUNT",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

     $(document).on("click", "#printTotalAmountBtn", function (e) {

                      $("#dateFromTotalAmount").text($("#selDateFrom").val());
                      $("#dateToTotalAmount").text($("#selDateTo").val());
                   
                      $("#printTotalAmountSummary, #totalAmount").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/search_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "LEDGER ACCOUNT",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

     $(document).on("click", "#printAllTotalAmountBtn", function (e) {

                      $("#dateFromTotalAmountAll").text($("#selDateFrom").val());
                      $("#dateToTotalAmountAll").text($("#selDateTo").val());
                   
                      $("#totalBalPaidAmt, #totalALLAmount, #printTotalAllBalance").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/search_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "LEDGER ACCOUNT",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

     $(document).on("click", "#printAllTotalAmountBtn1", function (e) {

                      $("#dateFromTotalAmountAll").text($("#selDateFrom").val());
                      $("#dateToTotalAmountAll").text($("#selDateTo").val());
                   
                      $("#totalBalPaidAmt1, #totalALLAmount1, #printTotalAllBalance").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/search_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "LEDGER ACCOUNT",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });


        $("#txtGetVendor").click(function(e) {
                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

          var formData = new FormData();
          formData.append('selSaleBalance', $("#selSaleBalance").val());

          $.ajax({
              url: "{{ url('/get_cus_name/post/report') }}",
              type: "POST",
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
                var lclJSON = JSON.parse(strImgSrc);

                for(var i = 0; i < lclJSON.length; i++) {

                  $("#txtPrintDesName").text($("#purchaseSaleBalanace").val());
                  $("#txtPrintDesAddress").text(lclJSON[i].sd_address);
                  $("#txtMobileNo").text(lclJSON[i].sd_mobile_no);
                  $("#txtEmailID").text(lclJSON[i].sd_gstin);

                  $("#txtPrintFromDate").text($("#selDateFrom").val());
                  $("#txtPrintToDate").text($("#selDateTo").val());
                  $("#txtDebitBalanceAmt").html("Credit Amount");
                  $("#txtPrintTotalAmt").html($("#totalPurchaseSaleAmount").html());
                  $("#txtPrintPaidAmt").html($("#totalPaidAmt").html());
                  $("#txtPrintBalanceAmt").html($("#totalBalanceAmt").html());
                  $("#txtPrintDebitAmt").html($("#totalDebitAmountSale").html());
                  $("#txtPrintTotalBalanceAmt").html($("#totalBalanceDebitAmt").html());
                  $("#txtPrintTotalBalanceWithVendor").html($("#totalBalanceWithVendor").html());
                  $("#txtPrintTotalBalanceWithVendorText").html("Total Balance Amount with Vendor");
                  

                }
                $("#btnPrint").click();

              }
            });
          });

        $("#txtGetVendor1").click(function(e) {
                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

          var formData = new FormData();
          formData.append('selPurchaseBalance', $("#selPurchaseBalance").val());

          $.ajax({
              url: "{{ url('/get_vendor_name/post/report') }}",
              type: "POST",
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
                var lclJSON = JSON.parse(strImgSrc);
                // console.log(lclJSON);
                for(var i = 0; i < lclJSON.length; i++) {

                  $("#txtPrintDesName").text($("#purchaseSaleBalanace").val());
                  $("#txtPrintDesAddress").text(lclJSON[i].vm_street_address1);
                  $("#txtMobileNo").text(lclJSON[i].vm_mobile_no);
                  $("#txtEmailID").text(lclJSON[i].vm_email_id);

                  $("#txtPrintFromDate").text($("#selDateFrom").val());
                  $("#txtPrintToDate").text($("#selDateTo").val());
                  $("#txtDebitBalanceAmt").html("Credit Amount");
                  $("#txtPrintTotalAmt").html($("#totalPurchaseSaleAmount").html());
                  $("#txtPrintPaidAmt").html($("#totalPaidAmt").html());
                  $("#txtPrintBalanceAmt").html($("#totalBalanceAmt").html());
                  $("#txtPrintDebitAmt").html($("#totalDebitAmountSale").html());
                  $("#txtPrintTotalBalanceAmt").html($("#totalBalanceDebitAmt").html());
                  $("#txtPrintTotalBalanceWithVendor").html($("#totalBalanceWithVendor").html());
                  $("#txtPrintTotalBalanceWithVendorText").html("Total Balance Amount with Vendor");

                  $("#btnPrint1").click();

                }

              }
            });
          });

    $("#backup").click(function() {

        var params = $("#backupform").serializeArray();

        $.ajax({
                type: "POST",
                url: "backend/backup/myphp-backup.php",
                data: params,
                dataType: "json",
                success: function(response) {
                    alert("Backup of your Files Done successfully");

                }
            });
      });

      $('#selDateFrom').datepicker({
          format: "dd-mm-yyyy",
          autoclose : true
      }); 

      $('#selDateTo').datepicker({
          format: "dd-mm-yyyy",
          autoclose : true
      });

    $("#totalAmount").hide();
    $("#txtCusName").hide();
    $("#tableSaleBalance").hide();
    $("#tablePaidData").hide();
    $("#tableBalanceData").hide();
    $("#totalBalPaidAmt").hide();
    $("#totalALLAmountEnd").hide();
    $("#totalBalPaidAmt1").hide();
    $("#totalALLAmountEnd1").hide();
    $("#totalALLAmount").hide();
    $("#printSalePurchase").hide();
    $("#printTotalAmountBtn").hide();
    $("#txtGetVendor").hide();
    $("#txtGetVendor1").hide();
    $("#debitTable").hide();
    $("#printAllTotalAmountBtn").hide();
    $("#printAllTotalAmountBtn1").hide();
    $("#totalALLAmount1").hide();
    $("#txtTotalAmt1").hide();
    $("#totalBalanceWithVendor").hide();


 function ajaxAction(action) {

          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

          var formData = new FormData();
          formData.append('radioBoxValue', $("#radioBoxValue").val());
          formData.append('selDateFrom', $("#selDateFrom").val());
          formData.append('selDateTo', $("#selDateTo").val());
          formData.append('selSaleBalance', $("#selSaleBalance").val());
          formData.append('selPurchaseBalance', $("#selPurchaseBalance").val());

          $.ajax({
              url: "{{ url('/get_details/post/report') }}",
              type: "POST",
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
                var pos = lclDecryptedStr.indexOf("{");
                var strLen = lclDecryptedStr.length - 2;
                var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                var lclJSON = JSON.parse(strImgSrc);
                // console.log(lclJSON);
                // alert(lclJSON.response.c);
                // console.log(lclJSON.c);

                if(lclJSON.a == 1) {

                  alert("No Records Found");
                  $("#tableSaleBalance").hide();
                  $("#totalBalPaidAmt").hide();
                  $("#totalBalPaidAmt1").hide();
                  $("#totalALLAmountEnd1").hide();
                  $("#tableData").hide();
                  $("#totalALLAmountEnd").hide();
                  $("#totalPurchaseSaleAmount").html("0.00");
                  $("#printTotalAmountBtn").hide();
                  $("#txtGetVendor").hide();
                  $("#txtGetVendor1").hide();
                  $("#debitTable").hide();
                  $("#printAllTotalAmountBtn").hide();
                  $("#printAllTotalAmountBtn1").hide();
                  $("#totalALLAmount1").hide();
                  $("#txtTotalAmt1").hide();
                  $("#totalBalanceWithVendor").hide();

                } else if(lclJSON.c == "purchase" || lclJSON.c == "sales") {
                  // alert("Purchase");
                  $("#printSalePurchase").show();
                  $("#printTotalAmountBtn").hide();
                  $("#txtGetVendor").hide();
                  $("#txtGetVendor1").hide();
                  $("#totalAmount").hide();
                  $("#tableData").show();
                  $("#txtTotalAmt").show();
                  $("#totalALLAmountEnd").hide();
                  $("#totalPurchaseSaleAmount").show();
                  $("#debitTable").hide();
                  $("#printAllTotalAmountBtn").hide();
                  $("#totalBalPaidAmt1").hide();
                  $("#totalALLAmountEnd1").hide();
                  $("#printAllTotalAmountBtn1").hide();
                  $("#totalALLAmount1").hide();
                  $("#txtTotalAmt1").hide();
                  $("#totalBalanceWithVendor").hide();

                  if(lclJSON.c == "purchase") {
                    $("#tdCustomerName").text("Vendor Name");
                    $("#txtSalePurchase").text("PURCHASE");
                  } else {
                    $("#tdCustomerName").text("Customer Name");
                    $("#txtSalePurchase").text("SALE");

                  }
                    $("#tableSaleBalance").hide();
                    $("#tablePaidData").hide();
                    $("#tableBalanceData").hide();
                    $("#tableSaleBalance").hide();
                    $("#txtCusName").hide();
                    $("#totalBalPaidAmt").hide();
                    $("#totalALLAmount").hide();

                    $("#tableData tr:gt(0)").remove();
                    // $("#printPurchaseTable tr:gt(0)").remove();
                    // var lclRes = response.a.toString();
                    // $("#tableData").append(lclRes);
                    // $("#printPurchaseTable").append(lclRes);
                    // alert(response.b);
                    var lclSubTotal = 0;

                    if($("#radioBoxValue").val() == "1") {

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        var j = i + 1;
                        $("#tableData").append("<tr><td style='text-align: center;'>"+j+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_date+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_invoice_no+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_supplier+"</td><td style='text-align: center;' height='15'>"+lclJSON.a[i].pt_product_name+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_hsn_sac+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_qty+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_sqft_sqmt+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_rate+"</td><td style='text-align: right;'>"+lclJSON.a[i].pt_subtotal+"</td></tr>");
                        var lclSubTotal = lclSubTotal + lclJSON.a[i].pt_subtotal;
                      }

                    } else {

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        var j = i + 1;
                        $("#tableData").append("<tr><td style='text-align: center;'>"+j+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_date+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_sale_no+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_cus_name+"</td><td style='text-align: center;' height='15'>"+lclJSON.a[i].st_particulars+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_hsn+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_qty+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_sqft_sqmt+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_rate+"</td><td style='text-align: right;'>"+lclJSON.a[i].st_amount+"</td></tr>");
                        var lclSubTotal = lclSubTotal + lclJSON.a[i].st_amount;
                      }
                    }

                    $("#totalPurchaseSaleAmount").html(parseFloat(lclSubTotal).toFixed(2));


                  } else if(lclJSON.c == "salePurchaseAmt") {
                    $("#txtGetVendor").hide();
                    $("#txtGetVendor1").hide();
                    $("#printTotalAmountBtn").show();
                    $("#printSalePurchase").hide();
                    $("#totalAmount").show();
                    $("#tableData").hide();
                    $("#txtTotalAmt").hide();
                    $("#totalPurchaseSaleAmount").hide();
                    $("#tableSaleBalance").hide();
                    $("#tablePaidData").hide();
                    $("#tableBalanceData").hide();
                    $("#txtCusName").hide();
                    $("#totalSaleAmount").show();
                    $("#totalBalPaidAmt").hide();
                    $("#totalALLAmountEnd").hide();
                    $("#totalALLAmount").hide();
                    $("#printAllTotalAmountBtn").hide();
                    $("#totalBalPaidAmt1").hide();
                    $("#totalALLAmountEnd1").hide();
                    $("#printAllTotalAmountBtn1").hide();
                    $("#totalALLAmount1").hide();
                    $("#txtTotalAmt1").hide();
                    $("#totalBalanceWithVendor").hide();

                    for(var i = 0; i < lclJSON.a.length; i++) {

                      $("#totalPurchaseAmount").html(parseFloat((lclJSON.a[0].total) == null ? "0.00" : lclJSON.a[0].total).toFixed(2));
                      $("#totalSaleAmount").html(parseFloat((lclJSON.b[0].total) == null ? "0.00" : lclJSON.b[0].total).toFixed(2));

                      $("#totalCreditAmount").html(parseFloat((lclJSON.d[0].total) == null ? "0.00" : lclJSON.d[0].total).toFixed(2));
                      $("#totalDebitAmount").html(parseFloat((lclJSON.e[0].total) == null ? "0.00" : lclJSON.e[0].total).toFixed(2));

                      $("#totalGrandPuchaseAmount").html((lclJSON.a[0].total - lclJSON.d[0].total).toFixed(2));
                      $("#totalGrandSaleAmount").html((lclJSON.b[0].total - lclJSON.e[0].total).toFixed(2));
                    }


                  } else if(lclJSON.c == "SalesBalance") {
                    $("#txtGetVendor").show();
                    $("#txtGetVendor1").hide();
                    $("#printTotalAmountBtn").hide();
                    $("#printSalePurchase").hide();
                    $("#totalAmount").hide();
                    $("#tableData").hide();
                    $("#txtTotalAmt").show();
                    $("#totalPurchaseSaleAmount").show();
                    $("#txtCusName").show();
                    $("#tableSaleBalance").show();
                    $("#tablePaidData").show();
                    $("#tableBalanceData").show();
                    $("#totalBalPaidAmt").hide();
                    $("#totalALLAmountEnd").hide();
                    $("#totalALLAmount").hide();
                    $("#debitTable").hide();
                    $("#txtCreditAmt").text("Debit Amount");
                    $("#printAllTotalAmountBtn").hide();
                    $("#totalBalPaidAmt1").hide();
                    $("#totalALLAmountEnd1").hide();
                    $("#printAllTotalAmountBtn1").hide();
                    $("#totalALLAmount1").hide();
                    $("#txtTotalAmt1").hide();
                    $("#totalBalanceWithVendor").hide();

                    $("#head").text("LEDGER ACCOUNT SALES");

                    $("#tableSaleBalance tr:gt(0)").remove();
                    // var lclRes = response.a.toString();

                    $("#salePurchaseNo").text("Sale No");

                    for(var i = 0; i < lclJSON.a.length; i++) {
                      var j = i + 1;

                      var totalAmountSale = lclJSON.a[i].st_igst + lclJSON.a[i].st_cgst + lclJSON.a[i].st_sgst + lclJSON.a[i].st_amount;
                      $("#tableSaleBalance").append("<tr><td style='text-align: center;'>"+j+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_date+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_sale_no+"</td><td style='text-align: center;' height='15'>"+lclJSON.a[i].st_particulars+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_hsn+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_qty+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_sqft_sqmt+"</td><td style='text-align: center;'>"+lclJSON.a[i].st_rate+"</td><td style='text-align: right;'>"+totalAmountSale+"</td></tr>");
                    }
                    // $("#tableSaleBalance").append(lclRes);
                    // alert(response.b);
                    $("#totalPurchaseSaleAmount").html(Math.round(lclJSON.b).toFixed(2));
                    $("#txtCustomerName").text(lclJSON.d);
                    $("#totalPaidAmt").text(Math.round(lclJSON.paid).toFixed(2));
                    $("#totalBalanceAmt").text(Math.round(lclJSON.balance).toFixed(2));
                    $("#totalDebitAmountSale").text(Math.round(lclJSON.debitAmount).toFixed(2));
                    $("#totalBalanceDebitAmt").text(Math.round(lclJSON.debitTotal).toFixed(2));

                  } else if(lclJSON.c == "PurchaseBalance") {
                    $("#txtGetVendor").hide();
                    $("#txtGetVendor1").show();
                    $("#printTotalAmountBtn").hide();
                    $("#printSalePurchase").hide();
                    $("#totalAmount").hide();
                    $("#tableData").hide();
                    $("#txtTotalAmt").show();
                    $("#totalPurchaseSaleAmount").show();
                    $("#txtCusName").show();
                    $("#tableSaleBalance").show();
                    $("#tablePaidData").show();
                    $("#tableBalanceData").show();
                    $("#totalBalPaidAmt").hide();
                    $("#totalALLAmountEnd").hide();
                    $("#totalALLAmount").hide();
                    $("#debitTable").hide();
                    $("#txtCreditAmt").text("Credit Amount");
                    $("#printAllTotalAmountBtn").hide();
                    $("#totalBalPaidAmt1").hide();
                    $("#totalALLAmountEnd1").hide();
                    $("#printAllTotalAmountBtn1").hide();
                    $("#totalALLAmount1").hide();
                    $("#txtTotalAmt1").show();
                    $("#totalBalanceWithVendor").show();

                    $("#head").text("LEDGER ACCOUNT PURCHASE");

                    $("#tableSaleBalance tr:gt(0)").remove();
                    // var lclRes = response.a.toString();
                    $("#salePurchaseNo").text("Puchase No");
                    // $("#tableSaleBalance").append(lclRes);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        var j = i + 1;
                        $("#tableSaleBalance").append("<tr><td style='text-align: center;'>"+j+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_date+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_invoice_no+"</td><td style='text-align: center;' height='15'>"+lclJSON.a[i].pt_product_name+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_hsn_sac+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_qty+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_sqft_sqmt+"</td><td style='text-align: center;'>"+lclJSON.a[i].pt_rate+"</td><td style='text-align: right;'>"+lclJSON.a[i].pt_subtotal+"</td></tr>");
                        var lclSubTotal = lclSubTotal + lclJSON.a[i].pt_subtotal;
                      }

                      // alert(lclJSON.b);
                      $("#totalPurchaseSaleAmount").text(Math.round(lclJSON.b).toFixed(2));
                      $("#txtCustomerName").text(lclJSON.d);
                      $("#totalPaidAmt").text(Math.round(lclJSON.paid).toFixed(2));
                      $("#totalBalanceAmt").text(Math.round(lclJSON.balance).toFixed(2));
                      $("#totalDebitAmountSale").text(Math.round(lclJSON.creditAmount).toFixed(2));
                      $("#totalBalanceDebitAmt").text(Math.round(lclJSON.balanceTotalToPaid).toFixed(2));
                      $("#totalBalanceWithVendor").text(Math.round(lclJSON.balanceWithVendor).toFixed(2));

                  } else if(lclJSON.b == "totalSaleAllAmount" || lclJSON.b == "totalPurchaseAllAmount") {

                    $("#printTotalAmountBtn").hide();
                    $("#printSalePurchase").hide();
                    $("#totalAmount").hide();
                    $("#tableData").hide();
                    $("#txtTotalAmt").hide();
                    $("#totalPurchaseSaleAmount").hide();
                    $("#txtCusName").hide();
                    $("#tableSaleBalance").hide();
                    $("#tablePaidData").hide();
                    $("#tableBalanceData").hide();
                    // $("#totalALLAmount").show();
                    $("#txtGetVendor1").hide();
                    $("#debitTable").hide();

                    // $("#printAllTotalAmountBtn").show();

                    if(lclJSON.b == "totalSaleAllAmount") {
                      $("#totalBalPaidAmt").show();
                      $("#totalALLAmountEnd").show();
                      $("#totalBalPaidAmt1").hide();
                      $("#totalALLAmountEnd1").hide();
                      $("#totalBalanceAll").text("Total All Sale Balance");
                      $("#printAllTotalAmountBtn").show();
                      $("#printAllTotalAmountBtn1").hide();
                      $("#totalBalPaidAmt tr:gt(0)").remove();
                      $("#totalALLAmount1").hide();
                      $("#totalALLAmount").show();
                      $("#txtTotalAmt1").hide();
                      $("#totalBalanceWithVendor").hide();

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        var j = i + 1;
                        $("#totalBalPaidAmt").append("<tr><td>"+j+"</td><td>"+lclJSON.a[i].sd_cus_name+"</td><td>"+lclJSON.a[i].sd_mobile_no+"</td><td style='text-align: right;'>"+lclJSON.a[i].grandTotal+"</td><td style='text-align: right;'>"+lclJSON.a[i].totalPaid+"</td><td style='text-align: right'>"+lclJSON.c+"</td></tr>");
                      }
                      // var lclRes = response.a.toString();
                      // $("#totalBalPaidAmt").append(lclRes);
                      $("#totalALLAmountEnd").text(parseFloat(lclJSON.c).toFixed(2));

                    } else {

                      $("#totalBalanceAll").text("Total All Purchase Balance");
                      $("#totalBalPaidAmt").hide();
                      $("#totalALLAmountEnd").hide();
                      $("#totalBalPaidAmt1").show();
                      // $("#totalALLAmountEndText").text();
                      $("#totalALLAmountEnd1").show();
                      $("#printAllTotalAmountBtn").hide();
                      $("#printAllTotalAmountBtn1").show();
                      $("#totalALLAmount1").show();
                      $("#totalALLAmount").hide();
                      $("#txtTotalAmt1").show();
                      $("#totalBalanceWithVendor").show();

                      $("#totalBalPaidAmt1 tr:gt(0)").remove();
                      // var lclRes = response.a.toString();
                      // $("#totalBalPaidAmt1").append(lclRes);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        var j = i + 1;
                        $("#totalBalPaidAmt1").append("<tr><td>"+j+"</td><td>"+lclJSON.a[i].pd_supplier+"</td><td>"+'0'+"</td><td style='text-align: right;'>"+lclJSON.a[i].grandTotal+"</td><td style='text-align: right;'>"+lclJSON.a[i].totalPaid+"</td></tr>");
                      }
                      $("#totalALLAmountEnd1").text(response.c);

                    }

            }

            }   
          });
      }

     $("#command-add").click(function() {
        refreshAdd();
        $('#add_model').modal('show');
        
      });

     $( "#btn_add" ).click(function() {


      if(!$('input[name="txtPurchase"]').is(':checked')) { 
          alert("Please Select Anyone Radio Box:");
          return false;
       } else {
        $("#radioBoxValue").val($("input[type='radio']:checked").val());

        if($("#radioBoxValue").val() == "1" || $("#radioBoxValue").val() == "2" || $("#radioBoxValue").val() == "3") {

          if($("#selDateFrom").val() == ""){
            alert("Please Select From Date:");
             $("#selDateFrom").focus();
             return false;

          }

          if($("#selDateTo").val() == ""){
            alert("Please Select To Date:");
             $("#selDateTo").focus();
             return false;

          }

        }

        if($("#selSaleBalance").val() == "All" && $("#radioBoxValue").val() == "4") {

          $("#selPurchaseBalance").val("");
          $("#txtGetVendor").hide();

        }

        if($("#selPurchaseBalance").val() == "All" && $("#radioBoxValue").val() == "5") {

          $("#selSaleBalance").val("");
          $("#txtGetVendor").hide();

        }

        if($("#radioBoxValue").val() == "4" && $("#selSaleBalance").val() != "All") {
           $("#selPurchaseBalance").val('');
           $("#txtGetVendor").show();

          if($("#selSaleBalance").val() == ""){
             alert("Please Select Name Whom You Sold Products:");
             $("#selSaleBalance").focus();
             return false;

          }

        }

        if($("#radioBoxValue").val() == "5" && $("#selPurchaseBalance").val() != "All") {
           $("#selSaleBalance").val('');
           // $("#txtGetVendor").hide();

          if($("#selPurchaseBalance").val() == ""){
             alert("Please Select Name From Whom You Purchased Products:");
             $("#selPurchaseBalance").focus();
             return false;

          }

        }


       }

      ajaxAction('add');
      });

  });

        
</script>

</head>
<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">

  @include('layouts.nav_url')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Report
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
              <h3 class="box-title">Report</h3>
              <!-- <table class="pull-right" style="position: relative; right: 15px;">
                  <form id="backupform" name="backupform" method="POST">

                    <tr>
                      <td>
                        <input type="button" class="btn btn-success" name="backup" value="backup" id="backup">
                        <button type="button" class="btn btn-success" name="backup" value="backup" id="backup">backup</button>
                      </td>
                    </tr>
                   
                  </form>

              </table> -->
            </div>
                  
            <!-- /.box-header -->
            <div class="box-body">
              <div class="row">
                <div class="col-sm-12">

                <form method="post" id="frm_add" value="reset" >
                    <input type="hidden" value="add" name="action" id="action">
                    <input type="hidden" name="radioBoxValue" id="radioBoxValue">

                  <div class="form-group col-sm-3">
                    <label class="control-label">From Date:*</label>
                    <input type="text" class="form-control" id="selDateFrom" name="selDateFrom" title="From Date" autofocus>
                  </div>

                  <div class="form-group col-sm-3">
                    <label class="control-label">To Date:*</label>
                    <input type="text" class="form-control" id="selDateTo" name="selDateTo" title="To Date">
                  </div>

                  <div class="form-group col-sm-3">
                    <label class="control-label">Name (Sale):</label>
                    <!-- <input type="text" class="form-control" id="selSaleBalance" name="selSaleBalance" list="name" title="Sale Name"> -->

                    <select class="form-control" id="selSaleBalance" name="selSaleBalance" list="name" title="Sale Name">
                      <option value="">Select Name</option>
                      <option value="All">All</option>
                        @foreach($lclSaleData as $cusName)
                          <option value="{{ $cusName->sd_cus_name }}">{{ $cusName->sd_cus_name }}</option>
                        @endforeach
                      </select>
                  </div>

                  <div class="form-group col-sm-3">
                    <label class="control-label">Name (Purchase):</label>
                    <!-- <input type="text" class="form-control" id="selPurchaseBalance" name="selPurchaseBalance" list="name1" title="Purchase Name"> -->

                    <select class="form-control" id="selPurchaseBalance" name="selPurchaseBalance" list="name1" title="Purchase Name">
                      <option value="">Select Name</option>
                      <option value="All">All</option>
                        @foreach($lclPurchaseData as $supplier)
                          <option value="{{ $supplier->pd_supplier }}">{{ $supplier->pd_supplier }}</option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group col-sm-2">
                    <button type="button" id="btn_add" class="btn btn-danger" style="position: relative; top: 25px; width: 100%;">SEARCH</button>
                  </div>
                  
                </form>

               <div class="col-sm-2">
                <form action="{{ route('report_data') }}" method="POST" onsubmit="return(getDateValidation());">
                  {{ csrf_field() }}
                  <input type="hidden" name="txtDate1" id="txtDate1">
                  <input type="hidden" name="txtDate2" id="txtDate2">
                  <button type="submit" class="btn btn-primary" style="position: relative; top: 25px; width: 100%;">Download GSTR 3B Report</button>
                </form>
               </div>

               
              <!-- </div> -->
            <!-- </div> -->
               <!-- <br> -->
               <!-- <div class="row"> -->
                <!-- <div class="col-sm-12"> -->

               <div class="form-group col-sm-2">
                <form action="{{ route('report_sale') }}" method="POST" onsubmit="return(getDateValidation());">
                  {{ csrf_field() }}
                  <input type="hidden" name="txtDate1" id="txtDate1">
                  <input type="hidden" name="txtDate2" id="txtDate2">
                    <button type="submit" class="btn btn-primary" style="position: relative; top: 25px; width: 100%;">Download Sales Details Summary</button>
                </form>
               </div>

               <div class="form-group col-sm-2">
                <form action="{{ route('report_purchase') }}" method="POST" onsubmit="return(getDateValidation());">
                  {{ csrf_field() }}
                  <input type="hidden" name="txtDate1" id="txtDate3">
                  <input type="hidden" name="txtDate2" id="txtDate4">
                    <button type="submit" class="btn btn-primary" style="position: relative; top: 25px; width: 100%;">Download Purchase Details Summary</button>
                </form>
              </div>

              <div class="col-sm-2">
                <form action="{{ route('report_purchase_tally') }}" method="POST" onsubmit="return(getDateValidation());">
                  {{ csrf_field() }}
                  <input type="hidden" name="txtDate1" id="txtDate5">
                  <input type="hidden" name="txtDate2" id="txtDate6">
                  <button type="submit" class="btn btn-primary" style="position: relative; top: 25px; width: 100%;">Download Purchase Tally Format</button>
                </form>
               </div>

               <div class="col-sm-2">
                <form action="{{ route('report_sale_tally') }}" method="POST" onsubmit="return(getDateValidation());">
                  {{ csrf_field() }}
                  <input type="hidden" name="txtDate1" id="txtDate7">
                  <input type="hidden" name="txtDate2" id="txtDate8">
                  <button type="submit" class="btn btn-primary" style="position: relative; top: 25px; width: 100%;">Download Sale Tally Format</button>
                </form>
               </div>
              </div>
             </div>
            

              <div class="row">
               <div class="col-sm-12" style="position: relative; margin-left: 15px; top: 15px;">
                  <div class="form-group col-sm-2">
                    <label style="position: relative;">Purchase</label>
                    <input type="radio" name="txtPurchase" id="txtPurchase" value="1">
                  </div>

                  <div class="form-group col-sm-2">
                    <label style="position: relative;">Sale</label>
                    <input type="radio" name="txtPurchase" id="txtPurchase" value="2">
                  </div>

                  <div class="form-group col-sm-3">
                    <label style="position: relative;">Sale and Purchase Total Amount</label>
                    <input type="radio" name="txtPurchase" id="txtPurchase" value="3">
                  </div>

                  <div class="form-group col-sm-2">
                    <label style="position: relative;">Sales Balance</label>
                    <input type="radio" name="txtPurchase" id="txtPurchase" value="4">
                  </div>

                  <div class="form-group col-sm-2">
                    <label style="position: relative;">Purchase Balance</label>
                    <input type="radio" name="txtPurchase" id="txtPurchase" value="5">
                  </div>

                </div>
              </div>

                <!-- <br><br><br> -->
               <div>
               
                <div id="txtCusName">
                  <h4 style="color: green;">Name:&nbsp;&nbsp;<span id="txtCustomerName"></span></h4>
                </div>
                  <!-- Print of Purchase -->
                  <table id="printPurchase" style="display: none;">
                    <tr>
                      <th id="txtSalePurchase"></th>
                    </tr>
                    <tr>
                      <td><b>Aastha Plywood</b></td>
                    </tr>

                    <tr>
                      <td>Shop No. G-3, CTS No.8159 Plot No.5, Shrinagar M.M. Extn, Belagavi-16.</td>
                    </tr>

                    <tr>
                      <td>Email : aasthaplywood2017@gmail.com</td>
                    </tr>

                    <tr>
                      <td>Mobile No : 8951225261/ 9035627020</td>
                    </tr>

                    <tr>
                      <td>Date From : <span id="dateFromPurchaseSale"></span>&emsp; TO : <span id="dateToPurchaseSale"></span></td>
                    </tr>

                    <tr>
                      <td>&nbsp;</td>
                    </tr>
                    
                  </table>

                  <!-- Print purchase end -->

                  <!-- print code starts -->
                <div style="display: none;" id="divSrcAddress">

                  <table id="headerOFPage">
                    <tr>
                      <td></td>
                      <th id="head"></th>
                      <td></td>
                    </tr>
                  </table>

                  <table id="tableSrcAddress">
                    <tr>
                      <td><b>Aastha Plywood</b></td>
                      <th width="100">&nbsp;</th>
                      <td><b><span id="txtPrintDesName"></span></b></td>
                    </tr>

                    <tr>
                      <!-- <th></th> -->
                      <td>Shop No. G-3, CTS No.8159 Plot No.5, </td>
                      <th></th>
                      <td><span id="txtPrintDesAddress"></span></td>
                    </tr>

                    <tr>
                      <!-- <th></th> -->
                      <td>Shrinagar M.M. Extn, Belagavi-16.</td>
                      <th></th>
                      <td><span id="txtMobileNo"></span></td>
                    </tr>

                    <tr>
                      
                      <td>Email:aasthaplywood2017@gmail.com</td>
                      <td></td>
                      <td><span id="txtEmailID"></span></td>
                      
                    </tr>

                    <tr>
                      <td>Mobile No : 8951225261/ 9035627020</td>
                      <td></td>
                      
                    </tr>
                    
                  </table>
                  <br>

                  <div id="printDate">
                    Date From <b><span id="txtPrintFromDate"></span></b> To <b><span id="txtPrintToDate"></span></b>
                  </div>

                  
                </div>
              <!-- print code ends -->

                <!-- For Sale and Purchase -->

                <button type="button" id="printSalePurchase" class="btn btn-danger">Print</button>
                <table id="tableData" class="table" style="position: relative;">

                   <tr>
                     <th style="text-align: center;">slno</th>
                     <th style="text-align: center;">Date</th>
                     <th style="text-align: center;">Bill No</th>
                     <th style="text-align: center;" id="tdCustomerName"></th>
                     <th style="text-align: center;">Product Name</th>
                     <th style="text-align: center;">HSN</th>
                     <th style="text-align: center;">QTY</th>
                     <th style="text-align: center;">Sqft/ Sqmt</th>
                     <th style="text-align: center;">Rate</th>
                     <th style="text-align: right;">Amount</th>
                   </tr>
                </table>

                <!-- For Sale Balance -->

                <button type="button" class="btn btn-primary" id="txtGetVendor">Print</button>
                <button type="button" class="btn btn-primary" id="txtGetVendor1">Print</button>
                   
                <table id="tableSaleBalance" class="table">

                   <tr>
                     <th style="text-align: center;">slno</th>
                     <th style="text-align: center;">Date</th>
                     <th style="text-align: center;" id="salePurchaseNo"></th>
                     <th style="text-align: center;">Product Name</th>
                     <th style="text-align: center;">HSN</th>
                     <th style="text-align: center;">QTY</th>
                     <th style="text-align: center;">Sqft/Sqmt</th>
                     <th style="text-align: center;">Rate</th>
                     <th style="text-align: right;">Amount</th>
                   </tr>
                </table>

                <!-- Print TOtal Amount Start -->

                  <table id="tabPrintTotalAmt" class="table" style="display: none;">
                    <br><br>
                    <tr>
                      <th width="280" height="10">&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>Total Amount</th>
                      <th id="txtPrintTotalAmt"></th>
                    </tr>

                    <tr>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>Paid Amount</th>
                      <th id="txtPrintPaidAmt"></th>
                    </tr>

                    <tr>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>Balance Amount</th>
                      <th id="txtPrintBalanceAmt"></th>
                    </tr>

                    <tr>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th id="txtDebitBalanceAmt">Debit Amount</th>
                      <th id="txtPrintDebitAmt"></th>
                    </tr>

                    <tr>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>Total Balance Amount to be Paid</th>
                      <th id="txtPrintTotalBalanceAmt"></th>
                    </tr>

                    <tr>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th>&nbsp;</th>
                      <th id="txtPrintTotalBalanceWithVendorText">Total Balance Amount with Vendor</th>
                      <th id="txtPrintTotalBalanceWithVendor"></th>
                    </tr>
                  </table>

                  <table id="tabPrintTotalAmt1" class="table" style="display: none;">
                    
                    

                  </table>



                  <!-- Print TOtal Amount Ends -->

                <table id="tableData1" class="table" style="position: relative; right: 30px;">
                  <tr>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="60"></th>
                    <th width="120" style="text-align: right; height: 20px;" id="txtTotalAmt">Total Amount</th>
                    <th width="100" style="text-align: right; font-size: 15px;" id="totalPurchaseSaleAmount">0.00</th>
                  </tr>
                  
                </table>

                <table id="tableBalanceData" class="table" style="position: relative; right: 30px;">

                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="60"></th>
                    <th width="120" style="text-align: right;" id="txtTotalAmt">Paid Amount</th>
                    <th width="100" style="text-align: right; font-size: 15px;" id="totalPaidAmt">0.00</th>
                  <tr>

                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="60"></th>
                    <th width="120" style="text-align: right;" id="txtTotalAmt">Balance Amount</th>
                    <th width="100" style="text-align: right; font-size: 15px;" id="totalBalanceAmt">0.00</th>
                  </tr>

                  <tr>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="60"></th>
                    <th width="120" style="text-align: right;" id="txtCreditAmt">Debit Amount</th>
                    <th width="100" style="text-align: right; font-size: 15px;" id="totalDebitAmountSale">0.00</th>
                  </tr>

                  <tr>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="60"></th>
                    <th width="120" style="text-align: right;" id="txtTotalAmt">Total Balance Amount to be Paid</th>
                    <th width="100" style="text-align: right; font-size: 15px;" id="totalBalanceDebitAmt">0.00</th>
                  </tr>

                  <tr>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="100"></th>
                    <th width="60"></th>
                    <th width="120" style="text-align: right;" id="txtTotalAmt1">Total Balance Amount with Vendor</th>
                    <th width="100" style="text-align: right; font-size: 15px;" id="totalBalanceWithVendor">0.00</th>
                  </tr>

                  
                </table>

                <table id="debitTable" class="table" style="position: relative; right: 30px;">
                  
                </table>

                  <input type="button" class="btn btn-primary" id="btnPrint" value="print" style="display: none;">
                  <input type="button" class="btn btn-primary" id="btnPrint1" value="print" style="display: none;">

                <!-- Print of Total Amount Summary start -->
                  <input type="button" id="printTotalAmountBtn" class="btn btn-danger" value="Print">
                  <table id="printTotalAmountSummary" style="display: none;">
                    <tr>
                      <th>Total Amount Summary</th>
                    </tr>
                    <tr>
                      <td><b>Aastha Plywood</b></td>
                    </tr>

                    <tr>
                      <td>Shop No. G-3, CTS No.8159 Plot No.5, Shrinagar M.M. Extn, Belagavi-16.</td>
                    </tr>

                    <tr>
                      <td>Email:aasthaplywood2017@gmail.com</td>
                    </tr>

                    <tr>
                      <td>Mobile No : 8951225261/ 9035627020</td>
                    </tr>

                    <tr>
                      <td>Date From : <span id="dateFromTotalAmount"></span>&emsp; TO : &emsp;<span id="dateToTotalAmount"></span></td>
                    </tr>

                    <tr>
                      <td>&nbsp;</td>
                    </tr>
                    
                  </table>

                  <!-- Print Total Amount Summary end -->
                <table id="totalAmount" class="table">
                    <tr>
                      <th width="50" style="text-align: center; font-size: 20px;">Purchase Amount &emsp;<i class="fa fa-inr" aria-hidden="true"></i></th>
                      <th id="totalPurchaseAmount" style="text-align: right; font-size: 20px;" width="50"></th>
                      <th width="300">&nbsp;</th>
                    </tr>


                    <tr>
                      <th width="50" style="text-align: center; font-size: 20px;">Credit Amount &emsp;<i class="fa fa-inr" aria-hidden="true"></i></th>
                      <th id="totalCreditAmount" style="text-align: right; font-size: 20px;" width="50"></th>
                      <th width="300">&nbsp;</th>
                    </tr>

                    <tr>
                      <th style="text-align: center; font-size: 20px;">====================================</th>
                      <th style="text-align: right; font-size: 20px;">==============</th>
                    </tr>

                    <tr>
                      <th width="50" style="text-align: center; font-size: 20px;">Total Purchase Amount &emsp;<i class="fa fa-inr" aria-hidden="true"></i></th>
                      <th id="totalGrandPuchaseAmount" style="text-align: right; font-size: 20px;" width="50"></th>
                    </tr>

                    <tr>
                      <th style="text-align: center; font-size: 20px;">====================================</th>
                      <th style="text-align: right; font-size: 20px;">==============</th>
                    </tr>

                    <tr>
                      <th width="50" style="text-align: center; font-size: 20px;">Sale Amount &emsp;<i class="fa fa-inr" aria-hidden="true"></i></th>
                      <th id="totalSaleAmount" style="text-align: right; font-size: 20px;" width="50"></th>
                    </tr>

                    <tr>
                      <th width="50" style="text-align: center; font-size: 20px;">Debit Amount &emsp;<i class="fa fa-inr" aria-hidden="true"></i></th>
                      <th id="totalDebitAmount" style="text-align: right; font-size: 20px;" width="50"></th>
                    </tr>

                    <tr>
                      <th style="text-align: center; font-size: 20px;">====================================</th>
                      <th style="text-align: right; font-size: 20px;">==============</th>
                    </tr>

                    <tr>
                      <th width="50" style="text-align: center; font-size: 20px;">Total Sale Amount &emsp;<i class="fa fa-inr" aria-hidden="true"></i></th>
                      <th id="totalGrandSaleAmount" style="text-align: right; font-size: 20px;" width="50"></th>
                    </tr>

                    <tr>
                      <th style="text-align: center; font-size: 20px;">====================================</th>
                      <th style="text-align: right; font-size: 20px;">==============</th>
                    </tr>
                  
                </table>


                <!-- Sales and Purchase Print for all starts -->
                <table id="printTotalAllBalance" style="display: none;">
                    <tr>
                      <th id="totalBalanceAll"></th>
                    </tr>
                    <tr>
                      <td><b>Aastha Plywood</b></td>
                    </tr>

                    <tr>
                      <td>Shop No. G-3, CTS No.8159 Plot No.5, Shrinagar M.M. Extn, Belagavi-16.</td>
                    </tr>

                    <tr>
                      <td>Email:aasthaplywood2017@gmail.com</td>
                    </tr>

                    <tr>
                      <td>Mobile No : 8951225261/ 9035627020</td>
                    </tr>

                    <tr>
                      <td>Date From : <span id="dateFromTotalAmountAll"></span>&emsp; TO : &emsp;<span id="dateToTotalAmountAll"></span></td>
                    </tr>

                    <tr>
                      <td>&nbsp;</td>
                    </tr>
                    
                  </table>

                <button type="button" id="printAllTotalAmountBtn" class="btn btn-danger" value="Print">Print</button>
                <button type="button" id="printAllTotalAmountBtn1" class="btn btn-danger" value="Print">Print</button>
                <table id="totalBalPaidAmt" class="table">

                  <tr>
                    <th>slno</th>
                    <th>Name</th>
                    <th>Mobile No</th>
                    <th style="text-align: right;">Total Amount</th>
                    <th style="text-align: right;">Paid Amount</th>
                    <th style="text-align: right;">Balance Amount</th>
                    <!-- <th style="text-align: right;">Debit Amount</th> -->
                    <!-- <th style="text-align: right;">Total Balance Amount</th> -->
                  </tr>
                 
                </table>

                <table id="totalALLAmount" class="table">
                  <tr>

                    <th style="text-align: right;"></th>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;">Total Balance Amount &nbsp; <i class="fa fa-inr" aria-hidden="true"></i></th>
                    <th style="text-align: right;">&emsp;<span id="totalALLAmountEnd">0.00</span></th>
                  </tr>
                </table>

                <table id="totalBalPaidAmt1" class="table">

                  <tr>
                    <th>slno</th>
                    <th>Name</th>
                    <th>Mobile No</th>
                    <th style="text-align: right;">Total Amount</th>
                    <th style="text-align: right;">Paid Amount</th>
                    <th style="text-align: right;">Balance Amount</th>
                    <!-- <th style="text-align: right;">Credit Amount</th> -->
                    <!-- <th style="text-align: right;">Total Balance Amount</th> -->
                  </tr>
                 
                </table>

                <table id="totalALLAmount1" class="table">
                  <tr>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;"></th>
                    <th style="text-align: right;" id="totalALLAmountEndText">Total Balance Amount &nbsp; <i class="fa fa-inr" aria-hidden="true"></i></th>
                    <th style="text-align: right;">&emsp;<span id="totalALLAmountEnd1">0.00</span></th>
                  </tr>
                </table>

                <!-- Sales and Purchase Print for all ends -->
              </div>

            </div>

            <!-- /.box-body 
          </div>
          .box -->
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


</body>
</html>