<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title>LIFT MANAGEMENT | ADVANCE AMOUNT</title>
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

    <!-- jQuery 2.2.0 -->
    <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
    <script src="{{ URL::asset('/js/app.min.js') }}"></script>
    <script src="{{ URL::asset('/js/common.js') }}"></script>
    <script src="{{ URL::asset('/js/print.js') }}"></script>
    <script src="{{ URL::asset('/js/jsAdvanceAmount.js') }}"></script>
    <script src="{{ URL::asset('/js/appKey.js')}}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>
    <style type="text/css">
        #td3Table2  {
          /*border: 0.1px solid;*/
          border-bottom-right-radius: 35%;
        }

        #txtSubject, #txtBody1, #txtBody2 {
          resize: none;
        }

        #printTable8, #td1Table7, #td2Table7, #td3Table7, #td4Table7 {
          border: 0.1px solid;
        }

    </style>

        <script type="text/javascript">
         $(document).ready(function() {

          // print code starts

           $(document).on("click", "#btnPrint", function (e) {

            if($("#txtDate").val() == "") {
              alert("Please Select Date");
              $("#txtDate").focus();
              return false;
            }
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({
                      $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4, #printTable5, #printTable8").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('utility/css/advanceAmount.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "QUOTATION",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                      });

                      // window.print();
                      // console.log("printed");
                      ajaxAction();

                });

           $(document).on("click", "#btnPrintAll", function (e) {
                  
                  if($("#txtDateAll").val() == "") {
                    alert("Please Select Date");
                    $("#txtDateAll").focus();
                    return false;
                  }
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({
                      $("#printHeader, #printFooter, #printTable6, #printTable7").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('utility/css/advanceAmount.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "QUOTATION",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                      });

                });
            
            // $("#btn_save").click(function() {

            //     ajaxAction("add");
            // });

            $("#txtAdvanceAmount").keyup(function() {

                var lclAmt = parseFloat($("#txtAdvanceAmount").val()) + parseFloat($("#txtPreviousAdvanceAmount").val());
                // alert(lclAmt);
                var lclBalance = parseFloat($("#txtTotalAmount").val() - lclAmt);

                $("#txtBalanceAmount").val(parseFloat(lclBalance));

                if($("#txtAdvanceAmount").val() == "") {
                  if($("#txtBalanceAmount").val() == "") {
                    // $("#txtBalanceAmount")
                    $("#txtBalanceAmount").val("");
                  } else {
                    $("#txtBalanceAmount").val("");
                  }
                  
                }

                if(lclBalance < 0) {
                  alert("Please Make sure that Blance should not go Negative Value");
                  $("#txtAdvanceAmount").val("");
                  $("#txtBalanceAmount").val("0");
                }
                
            });

            $("#btn_advance").click(function() {

              if($("#txtSearchAdavance").val() == "") {
                alert("Please Enter Order Number");
                $("#txtSearchAdavance").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append("txtSearchAdavance", $("#txtSearchAdavance").val());

              $.ajax({
                  url: "{{ url('/searchAdvanceAmount/post/advance_amount') }}",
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
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(lclJSON);
                        $("#txtAdvanceAmount").prop("readonly", false);
                        for(var i = 0; i < lclJSON.length; i++) {
                          
                          if(!lclJSON[i].aa_customer_name) {
                            var lclName = lclJSON[i].oc_customer_name;
                            $("#txtToCustomerName").val(lclName.replace('Mr/Ms: ',''));
                            $("#txtTotalAmount").val(lclJSON[i].oc_total_amount);

                          } else {
                            
                            var lclNewName = lclJSON[i].aa_customer_name.replace('Mr/Ms: ','');
                            $("#txtToCustomerName").val(lclNewName);
                            $("#txtPreviousAdvanceAmount").val(lclJSON[i].aa_previous_amount);
                            $("#txtBalanceAmount").val(lclJSON[i].aa_balance_amount);
                            $("#txtTotalAmount").val(lclJSON[i].aa_total_amount);
                            lclJSON[i].aa_customer_name = "";

                        }

                  }
              }
            });

          });

            $("#btn_all_advance").click(function() {

              if($("#txtSearchAdavanceAll").val() == "") {
                alert("Please Enter Order Number");
                $("#txtSearchAdavanceAll").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append("txtSearchAdavanceAll", $("#txtSearchAdavanceAll").val());

              $.ajax({
                  url: "{{ url('/searchAllAdvanceAmount/post/advance_amount') }}",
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
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(lclJSON);
                        var lclSlNo = 0;
                        $(".advanceAllAmountTable tr:gt(0)").remove();
                        $("#printTable6 tr:gt(0)").remove();
                        for(var i = 0; i < lclJSON.length; i++) {
                          lclSlNo++;
                          var tr = "<tr>";
                          var td1 = "<td style='text-align:center;'>"+lclSlNo+"</td>";
                          var td2 = "<td>"+lclJSON[i].aa_date +"</td>";
                          var td3 = "<td>"+lclJSON[i].aa_advance_amount +"</td>";
                          var td4 = "<td>"+lclJSON[i].aa_balance_amount +"</td>";
                          var td5 = "<td>"+lclJSON[i].aa_total_amount+"</td>";
                          var td6 = "<td>"+lclJSON[i].aa_user_name+"</td>";
                          $("#txtCustomerNameAll").val(lclJSON[i].aa_customer_name);
                          $(".advanceAllAmountTable").append(tr+td1+td2+td3+td4+td5+td6);
                          $("#printTable6").append(tr+td1+td2+td3+td4+td5+td6);

                        }
                    }
                });

            });

        });


         function ajaxAction() {

            // if(action == "add") {
               // if($("#txtDate").val() == "") {
               //    alert("Please Select Date");
               //    $("#txtDate").focus();
               //    return false;
               // }

               // if($("#txtAdvanceAmount").val() == "") {
               //    alert("Please Fill Advance Amount");
               //    $("#txtAdvanceAmount").focus();
               //    return false;
               // }

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

                var formData = new FormData();

                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtSearchAdavance", $("#txtSearchAdavance").val());
                formData.append("txtToCustomerName", $("#txtToCustomerName").val());
                formData.append("txtAdvanceAmount", $("#txtAdvanceAmount").val());
                formData.append("txtPreviousAdvanceAmount", $("#txtPreviousAdvanceAmount").val());
                formData.append("txtBalanceAmount", $("#txtBalanceAmount").val());
                formData.append("txtTotalAmount", $("#txtTotalAmount").val());
                formData.append("txtUserName", $("#txtUserName").val());
                formData.append("txtUserEmail", $("#txtUserEmail").val());
        
               $.ajax({
                  url: "{{ url('/insert/post/advance_amount') }}",
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert(response);
                      refreshAdd();
                      
                  }
              });

          }


      function refreshAdd() {
          $("#txtToCustomerName").val('');
          $("#txtAdvanceAmount").val('');
          $("#txtBalanceAmount").val('');
          $("#txtTotalAmount").val('');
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
        <li class="active">Advance Amount</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>ADVANCE AMOUNT</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <!-- <div class="col-sm-12" style="position: relative; right: 60px;"> -->
                    <!-- <div class="container"> -->
                      <!-- <div class="col-sm-12"> -->
                        <form>
                          @csrf
                          <div class="form-group col-sm-3">
                            <label>Date : *</label>
                            <input type="date" name="txtDate" id="txtDate" class="form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Search Advance</label>
                            <input type="text" name="txtSearchAdavance" id="txtSearchAdavance" class="form-control" value="infysky/001/2019">
                          </div>
                            
                          <div class="form-group col-sm-3">
                            <label>SEARCH</label>
                            <input type="button" id="btn_advance" value="Search" class="btn btn-default form-control">
                          </div>
                       
                          <div class="form-group col-sm-3">
                            <label>Customer Name</label>
                            <input type="text" name="txtToCustomerName" id="txtToCustomerName" class="form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Advance Amount</label>
                            <input type="text" name="txtAdvanceAmount" id="txtAdvanceAmount" class="form-control" readonly>
                          </div>
                          <input type="hidden" name="txtPreviousAdvanceAmount" id="txtPreviousAdvanceAmount" value="0">

                          <div class="form-group col-sm-3">
                            <label>Balance Amount</label>
                            <input type="text" name="txtBalanceAmount" id="txtBalanceAmount" class="form-control" readonly>
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Total Amount</label>
                            <input type="text" name="txtTotalAmount" id="txtTotalAmount" class="form-control" readonly>
                          </div>

                          <div class="form-group col-sm-3">
                            <!-- <label>Total Amount</label> -->
                            <input type="hidden" name="txtUserName" id="txtUserName" class="form-control" value="Karthik">
                          </div>

                          <div class="form-group col-sm-3">
                            <!-- <label>Total Amount</label> -->
                            <input type="hidden" name="txtUserEmail" id="txtUserEmail" class="form-control" value="karthikhanasi123@gmail.com">
                          </div>

                          <div class="col-sm-6" style="position: relative;">
                            <!-- <button type="button" id="btn_save" class="btn btn-primary">Save Advance Amount</button> -->
                            <button type="button" class="edit-row btn btn-primary" id="btnPrint" onclick="printAdvanceAmount();">Print and Save</button>
                          </div>
                        </form>
                        
                        <!-- </div> -->

                      <!-- </div> -->

                    <!-- </div> -->

                  <!-- <div class="col-sm-12" style="position: relative; right: 60px;"> -->
                    <div class="row">
                      <div class="col-sm-12">
                        <br>
                        <br>

                        <form>
                          @csrf
                          <div class="form-group col-sm-3">
                            <label>Date : *</label>
                            <input type="date" name="txtDateAll" id="txtDateAll" class="form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Search All Advance</label>
                            <input type="text" name="txtSearchAdavanceAll" id="txtSearchAdavanceAll" class="form-control" value="infysky/001/2019">
                          </div>
                            
                          <div class="form-group col-sm-3">
                            <label>SEARCH</label>
                            <input type="button" id="btn_all_advance" value="Search" class="btn btn-default form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Customer Name</label>
                            <input type="text" name="txtCustomerNameAll" id="txtCustomerNameAll" class="form-control">
                          </div>

                          <div class="col-sm-6" style="position: relative;">
                            <!-- <button type="button" id="btn_save" class="btn btn-primary">Save Advance Amount</button> -->
                            <button type="button" class="edit-row btn btn-danger" id="btnPrintAll" onclick="printAllAdvanceAmount();">Print All Advance Amount</button>
                          </div>
                        </form>

                          <div class="col-sm-8 advanceAllAmount">
                            <table class="table advanceAllAmountTable">
                              <th>Sl No</th>
                              <th>Date</th>
                              <th>Advance Amt</th>
                              <th>Balance Amt</th>
                              <th>Total Amt</th>
                              <th>User</th>
                            </table>
                          </div>
                        
                        </div>

                      </div>

                    <!-- </div> -->

                  </div>
                  <!-- /.box-body /.box -->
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

            <div class="printDiv" style="display: none;">
            
                <!-- First Page Print -->
                <table id="printHeader">
                  <tr>
                    <td width="200"><img src="{{ URL::asset('utility/img/infy.png') }}" height="50" width="150"></td>
                    <td width="400"></td>
                    <td width="200"> Address: <br>
                        R/O 471, 1st Floor, 2nd main<br>
                        1st Cross, Sadashiv Nagar,<br>
                        Belagavi - 590001.
                    </td>
                  </tr>
                </table>

                <table id="printTable1">
                  <tr>
                    <td id="td1Table1" align="center"><b>Elevator/Escalator Installation Contract</b></td>
                  </tr>
                </table>

                <table id="printTable2">
                  
                  <tr>
                    <td id="td1Table2">
                      Order No : <input type="text" id="txtOrderNoPrint" size="25">
                    </td>

                    <td id="td3Table2"><b id="txtReceipt">Receipt</b></td>

                    <td id="td2Table2">
                      Date : <input type="text" id="txtDatePrint" size="15">
                    </td>
                  </tr>

                </table>

                <table id="printTable7">
                  
                  <tr>
                    <td id="td1Table9">
                      Order No : <input type="text" id="txtOrderNoPrint1" size="20">
                    </td>

                    <td id="td3Table2"><b id="txtReceipt">Summary</b></td>

                    <td id="td2Table2">
                      Date : <input type="text" id="txtDatePrint1" size="10">
                    </td>
                  </tr>

                </table>

                <table id="printTable3">
                  <tr>
                    <td id="td1Table3">Received with thanks From Mr/Ms <input type="text" id="txtCusNamePrint" size="50"></td>
                  </tr>

                  <tr>
                    <td id="td2Table3">the sum of rupees <input type="text" id="txtSumRupeesPrint" size="75"></td>
                  </tr>

                  <tr>
                    <td id="td3Table3">towards <input type="text" id="txtTowardsPrint" size="74" value="Infy SKY"></td>
                  </tr>       
                </table>

                <table id="printTable7">
                  <tr>
                    <td id="td2Table1">Customer Name : <input type="text" id="txtCusNamePrintAll"></td>
                  </tr>
                </table>

                <table id="printTable8">

                  <tr>
                    <td width="300" id="td1Table7">Total Contract</td>
                    <td width="400" id="td1Table7"><input type="text" id="txtTotalContractAmountPrint" size="12"></td>
                  </tr>

                  <tr>
                    <td width="300" id="td2Table7">Paid Amount</td>
                    <td id="td2Table7"><input type="text" id="txtPaidAmountPrint" size="12"></td>
                  </tr>
                  
                  <tr>
                    <td width="300" id="td3Table7">Advance Amount</td>
                    <td id="td3Table7"><input type="text" id="txtAdvanceAmountPrint" size="12"></td>
                  </tr>
                  
                  <tr>
                    <td width="300" id="td2Table7">Balance Amount</td>
                    <td id="td4Table7"><input type="text" id="txtBalanceAmountPrint" size="12"></td>
                  </tr>
                  
                </table>

                <table id="printTable4">
                  <tr>
                    
                    <td id="td2Table4">Name & Receiver Sign</td>
                    <td id="td3Table4">Signature of Customer</td>
                  </tr>
                </table>

                <!-- <table id="printTable5">
                  <tr>
                    <td id="td1Table5">Balance Amount : <i class="fa fa-inr" aria-hidden="true"></i>&nbsp;&nbsp;<input type="text" id="txtBalanceAmountPrint"></td>
                  </tr>
                </table> -->

                <table id="printTable6" class="table">
                  <th>Sl No</th>
                  <th>Date</th>
                  <th>Advance Amt</th>
                  <th>Balance Amt</th>
                  <th>Total Amt</th>
                  <th>User</th>
                </table>

                <table id="printFooter">
                  <tr>
                    <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                    <td width="300"><i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                    <td width="300"><i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                  </tr>
                </table>

            </div>
              
</body>

</html>