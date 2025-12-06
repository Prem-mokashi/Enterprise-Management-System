
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <!--
    ====================================
      Designed By : Infy SKY Team
      Author      : Santosh Yadav
    ====================================
  -->
    <title>BILLING | BILLING</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">
  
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

  <!-- DataTables -->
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
  <script src="{{ URL::asset('/js/JSSale.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/print.js') }}"></script>
  <script src="{{ URL::asset('/js/appKey.js')}}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>

  <script>

    function funYear() {
      
      for(i = 1; i < 101; i++) {
          $('#selDiscount').append($('<option />').val(i+".00").html(i));
        }

      }

$(document).ready(function() {

  $('#txtNonIGST').prop('checked', true);
  $(".IGST").hide();

  $(document).on("click", "#btnPrint", function (e) {
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({

                    if($("#radIGST").val() == "1") {
                      // alert("IGST");
                      $("#txtNameOfPage, #printTable1, #printTable2, #txtAmountIn, #txtWord, #printTable4, #printTable5, #printTable6").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('/css/sale_multiple.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "TAX INVOICE",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                      });

                    } else {

                      $("#txtNameOfPage, #printTable1, #printTable2, #txtAmountIn, #txtWord, #printTable3, #printTable4, #printTable5").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('/css/sale_multiple.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "TAX INVOICE",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                      });
                    }

                });

            var startDate = new Date('01-01-2018'),
                  endDate = new Date('1998-12-31');
              
                $('#txtSaleDate').datepicker({
                    format: "dd-mm-yyyy",
                    autoclose : true,
                    startDate: startDate, 
                    endDate: '+30d',
                    setDate: startDate
                });  

            
            $("#btn_add").click(function() {

              if($("#txtTotal").val() == "0.00"){
                 alert("Please Enter some Product");
                 $("#txtTotal").focus();
                 return false;
              }
              ajaxAction('add');
          
            });

            $("#radIGST").click(function() {

              if($("#txtTotal").val() == "0.00" || $("#txtTotal").val() == "") {
                // alert("IGST");
                $("#radIGST").val("1");
                $('#radIGST').prop('checked', true);
                $('#txtNonIGST').prop('checked', false);
                $(".CSGST").hide();
                $(".IGST").show();
                $(".nonIGST").hide();
                $(".IGST").show();
              } else {
                alert("Please complete present Bill");

                if($("#radIGST").val() == 1) {
                  $('#radIGST').prop('checked', true);
                  $('#txtNonIGST').prop('checked', false);
                } else {
                  $('#radIGST').prop('checked', false);
                  $('#txtNonIGST').prop('checked', true);
                }
                
              }

            });

            $("#txtNonIGST").click(function() {

              if($("#txtTotal").val() == "0.00" || $("#txtTotal").val() == "") {
                // alert("NONGST");
                $("#radIGST").val("0");
                $('#radIGST').prop('checked', false);
                $('#txtNonIGST').prop('checked', true);
                $(".CSGST").show();
                $(".IGST").hide();
                $(".nonIGST").show();
                $(".IGST").hide();

                } else {
                  alert("Please complete present Bill");

                if($("#txtNonIGST").val() == 1) {
                  $('#radIGST').prop('checked', false);
                  $('#txtNonIGST').prop('checked', true);
                } else {
                  $('#radIGST').prop('checked', true);
                  $('#txtNonIGST').prop('checked', false);
                }
              }

            });

            $("#txtBasicValue").keyup(function() {
                var lclBasicValue = parseInt($("#txtBasicValue").val());
                // alert(lclBasicValue);
                var lclGSTValue = (lclBasicValue * 18) / 100;

                $("#txtGST").val(lclGSTValue);
                $("#txtTotalPrice").val(lclBasicValue + lclGSTValue);

                if($("#txtBasicValue").val() === "") {

                  $("#txtGST").val("");
                  $("#txtTotalPrice").val("");
                }
            });

            $("#selAddress").change(function() {
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("selAddress",  $("#selAddress").val());
              // formData.append("action", "search");

              $.ajax({
                  url: "{{ url('/search_address/post/final_bill') }}",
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
                                $("#txtCompanyName").val(myJSON[i].adm_company_name);
                                $("#txtCompanyAddress").val(myJSON[i].adm_address);
                                $("#txtCompanyGSTIN").val(myJSON[i].adm_gstin);
                                $("#txtCompanyEmail").val(myJSON[i].adm_email);
                                $("#txtCompanyContact").val(myJSON[i].adm_contact_no);
                                

                              }

                        }
                });
            });

          });


         function ajaxAction(action) {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

                var formData = new FormData();

                formData.append("txtCusName", $("#txtCusName").val());
                formData.append("txtGSTIN", $("#txtGSTIN").val());
                formData.append("txtMobile", $("#txtMobile").val());
                formData.append("txtEmail", $("#txtEmail").val());
                formData.append("txtSaleDate", $("#txtSaleDate").val());
                formData.append("txtWarranty", $("#txtWarranty").val());
                formData.append("txtUniqueNo", $("#txtUniqueNo").val());
                formData.append("txtAddress", $("#txtAddress").val());
                formData.append("txtAddress1", $("#txtAddress1").val());
                // formData.append("selAccount", $("#selAccount").val());
                formData.append("selDiscount", $("#selDiscount").val());
                formData.append("txtBeneficiaryName", $("#txtBeneficiaryName").val());
                formData.append("txtAccountNo", $("#txtAccountNo").val());
                formData.append("txtIFSCCode", $("#txtIFSCCode").val());
                formData.append("txtCompanyName", $("#txtCompanyName").val());
                formData.append("txtCompanyAddress", $("#txtCompanyAddress").val());
                formData.append("txtCompanyGSTIN", $("#txtCompanyGSTIN").val());
                formData.append("txtCompanyEmail", $("#txtCompanyEmail").val());
                formData.append("txtCompanyContact", $("#txtCompanyContact").val());
                formData.append("txtSubTotal", $("#txtSubTotal").val());
                formData.append("txtCGST", $("#txtCGST").val());
                formData.append("txtSGST", $("#txtSGST").val());
                formData.append("txtIGST", $("#txtIGST").val());
                formData.append("radIGST", $("#radIGST").val());
                formData.append("txtTotal", $("#txtTotal").val());
                formData.append("txtDiscount", $("#txtDiscount").val());

                // table Values
                formData.append("txtProductDesc1", $("#txtProductDesc1").val());
                formData.append("txtQTY1", $("#txtQTY1").val());
                formData.append("txtRate1", $("#txtRate1").val());
                formData.append("txtGST1", $("#txtGST1").val());
                formData.append("txtCGST1", $("#txtCGST1").val());
                formData.append("txtSGST1", $("#txtSGST1").val());
                formData.append("txtIGST1", $("#txtIGST1").val());
                formData.append("txtAmount1", $("#txtAmount1").val());

               $.ajax({
                  url: "{{ url('/insert/post/final_bill') }}",
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      alert(response);
                      localStorage.clear();
                      location.reload();
                      $("#dataRecord").bootgrid('reload');
                      $('#add_model').modal('hide');

                  }
              });
          }


</script>
</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
    @include('layouts.admin_nav')
    
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        SALE
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">SALE</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <!-- <div class="box-header">
              <h3 class="box-title"></h3>
            </div> -->

            <div class="box-body">

                <form method="post" id="frm_add" value="reset">
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                    <input type="hidden" name="txtProductDesc1" id="txtProductDesc1">
                    <input type="hidden" name="txtQTY1" id="txtQTY1">
                    <input type="hidden" name="txtRate1" id="txtRate1">
                    <input type="hidden" name="txtGST1" id="txtGST1">
                    <input type="hidden" name="txtCGST1" id="txtCGST1">
                    <input type="hidden" name="txtSGST1" id="txtSGST1">
                    <input type="hidden" name="txtIGST1" id="txtIGST1">
                    <input type="hidden" name="txtAmount1" id="txtAmount1">

                  <div class="row">

                    <div class="form-group col-sm-3">
                      <label>IGST</label>
                      <input type="radio" id="radIGST" value="0">
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Non IGST</label>
                      <input type="radio" id="txtNonIGST" value="0">
                    </div>
                  </div>
                  <span style="color: red;"><b>Note : Please select IGST or Non IGST(CGST + SGST) Before adding any products. Thank you.</b></span>

                  <div class="row">

                    <div class="form-group col-sm-4">
                      <label>Customer Name:*</label>
                      <input type="text" class="form-control" name="txtCusName" id="txtCusName" maxlength="50" list="cusName" autofocus>
                      <datalist id="cusName">
                        @foreach($lclCusName as $cusName)
                          <option value="{{ $cusName->sd_cus_name }}">{{ $cusName->sd_cus_name }}</option>
                        @endforeach
                      </datalist>
                    </div>

                    <div class="form-group col-sm-4">
                      <label class="form-label">GSTIN:</label>
                      <input type="text" class="form-control" name="txtGSTIN" id="txtGSTIN" maxlength="15" onkeypress="return isAlphaNumeric(event);" onkeyup="toUpperCaseLet();">
                    </div>

                    <div class="form-group col-sm-2" style="top: 25px;">
                       <button type="button" class="form-control btn btn-default" onclick="disEna();">Enable Search</button>
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Search:</label>
                      <input type="text" class="form-control" name="txtSearch" id="txtSearch" placeholder="search" readonly>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Mobile No: * </label>
                      <input type="text" class="form-control" name="txtMobile" id="txtMobile" onkeypress="return isNumber(event);" maxlength="10">
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Email:</label>
                      <input type="text" class="form-control" name="txtEmail" id="txtEmail">
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Date:*</label>
                      <input type="text" class="form-control" name="txtSaleDate" id="txtSaleDate">
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Warranty:</label>
                      <input type="text" class="form-control" name="txtWarranty" id="txtWarranty">
                    </div>

                    <div class="form-group col-sm-4">
                      <label id="invoice-no">Invoice No.</label>
                      <input type="text" class="form-control" name="txtUniqueNo" id="txtUniqueNo" value="{{ $lclIDNo }}">
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Address1:*</label>
                      <input type="text" class="form-control" name="txtAddress" id="txtAddress" maxlength="38">
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Address2:</label>
                      <input type="text" class="form-control" name="txtAddress1" id="txtAddress1" maxlength="45">
                    </div>

                    <div class="form-group col-sm-4 search-box1">
                      <label for="name" class="control-label">Select Account:*</label>
                      <input type="text" class="form-control" id="selAccount" name="selAccount" list="account">
                    </div>

                    <div class="form-group col-sm-4 search-box1">
                      <label for="name" class="control-label">Select Company Address:*</label>
                      <!-- <input type="text" class="form-control" id="selAddress" name="selAddress" list="account"> -->
                      <select class="form-control" id="selAddress" name="selAddress">
                        <option value="">Select Address</option>
                        @foreach($lclAddress as $address)
                          <option value="{{ $address->adm_company_name }}">{{ $address->adm_company_name }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="form-group col-sm-4">
                      <label>Discount:</label>
                      <input type="text" name="txtDiscount" id="txtDiscount" class="form-control">
                      <!-- <select class="form-control" id="selDiscount" name="selDiscount">
                        <option value="">Select Discount</option>
                      </select> -->
                    </div>
                    <div style="display: none;">
                        <input type="text" name="txtBeneficiaryName" id="txtBeneficiaryName" value="M/S.INFYSKY">
                        <input type="text" name="txtAccountNo" id="txtAccountNo" value="054763300000370">
                        <input type="text" name="txtIFSCCode" id="txtIFSCCode" value="YESB0000547">

                        <input type="text" id="txtCompanyName">
                        <input type="text" id="txtCompanyAddress">
                        <input type="text" id="txtCompanyGSTIN">
                        <input type="text" id="txtCompanyEmail">
                        <input type="text" id="txtCompanyContact">
                    
                    </div>
                    <!-- <hr> -->
                  <b><hr style="border-top: 1px solid #000;"></b>

                    <div class="row">
                      <div class="col-sm-12">
                        <div class="col-sm-6">

                          <div class="form-group col-sm-6">
                            <label>Product Description:*</label>
                            <input type="text" class="form-control" name="txtProductDesc" id="txtProductDesc" title="Enter Name of the Component">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>QTY:*</label>
                            <input type="text" class="form-control" name="txtQTY" id="txtQTY" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Rate:*</label>
                            <input type="text" class="form-control" name="txtRate" id="txtRate" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>GST Rate:*</label>
                            <select type="text" class="form-control" name="txtGST" id="txtGST">
                              <option value="">Select GST:</option>
                              <option value="0.00">0%</option>
                              <option value="5.00">5%</option>
                              <option value="12.00">12%</option>
                              <option value="18.00">18%</option>
                              <option value="28.00">28%</option>
                            </select>
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Amount:</label>
                            <input type="text" class="form-control" name="txtAmount" id="txtAmount" value="0.00" disabled>
                          </div>

                          <div class="form-group col-sm-2">
                             <button type="button" id="add" class="btn btn-default" onclick="tableAdd();" style="position: relative; top: 24px; right: 9px;" onkeydown="tableAdd();"><span class="glyphicon glyphicon-plus"></span>Add</button>
                          </div>
                        </div>
                        <input type="hidden" id="billSearchURL" url="{{ url('/searchBill/post/final_bill') }}">
                        <input type="hidden" id="billSearchTableURL" url="{{ url('/searchBillTable/post/final_bill') }}">
                        <input type="hidden" id="cusSearchURL" url="{{ url('/getCustomer/post/final_bill') }}">

                        <div id="table" class="col-sm-6 table-responsive formFieldWrap nonIGST" style="overflow:auto; max-height:185px; height: 350px; top: 22px; background-color: #f5f5f5">
                          <table id="tabledata" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                               <thead>
                                   <tr>
                                      <th style="text-align: center;">select</th>
                                      <th style="text-align: center;">Sl.No</th>
                                      <th style="text-align: center;">Product Description</th>
                                      <th style="text-align: center;">QTY</th>
                                      <th style="text-align: center;">Rate</th>
                                      <th style="text-align: center;">GST</th>
                                      <th style="text-align: center;">CGST</th>
                                      <th style="text-align: center;">SGST</th>
                                      <th style="text-align: center;">Amount</th>
                                   </tr>
                                   </thead>
                                 <tbody>
                               </tbody>
                             </table>
                          </div>

                        <div id="table" class="col-sm-6 table-responsive formFieldWrap IGST" style="overflow: auto; max-height:185px; height: 350px; top: 22px; background-color: #f5f5f5; display: none;">
                          <table id="tabledataIGST" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                                  <thead>
                                   <tr>
                                      <th style="text-align: center;">select</th>
                                      <th style="text-align: center;">Sl.No</th>
                                      <th style="text-align: center;">Product Description</th>
                                      <th style="text-align: center;">QTY</th>
                                      <th style="text-align: center;">Rate</th>
                                      <th style="text-align: center;">GST</th>
                                      <th style="text-align: center;">IGST</th>
                                      <th style="text-align: center;">Amount</th>
                                   </tr>
                                  </thead>
                                 <tbody>
                               </tbody>
                             </table>
                          </div>
                </div>
            </div>

            <!-- <div id="border">
              PRINT BORDER
            </div> -->
           
            <div class="row">
              <div class="col-sm-12">
                <div class="col-sm-6">

                  <div class="form-group col-sm-12">
                  <button type="button" class="delete-row btn btn-danger" style="width: 15%;">Delete</button>
                  <button type="button" class="edit-row btn btn-info" style="width: 15%">Edit</button>
              <!-- </div> -->

              <!-- <div class="form-group col-sm-12"> -->
                  <button type="button" class="btn btn-primary" id="btnPrint" style="width: 15%;" onclick="printData();">Print</button>
                  <button type="button" class="btn btn-success" onclick="save();" id="btn_add" style="width: 15%;">Save</button>
              <!-- </div> -->
                  <div class="form-group col-sm-6">
                    <p><b>Terms and Conditions</b></p>
                    <li>First Term</li>
                    <li>Second Term</li>
                    <li>Third Term</li>
                    <li>Fourth Term</li>
                  </div>
              
            </div>
          </div>

              <div style="display: none;">
                <input type="text" name="txtCSGST" id="txtCSGST" value="0.00">
                <input type="text" name="txtIGSTValue" id="txtIGSTValue" value="0.00">

              </div>

              <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 310px;">SubTotal</label>
                    <input type="text" name="txtSubTotal" id="txtSubTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>

              <div class="CSGST">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 327px;">CGST</label>
                    <input type="text" name="txtCGST" id="txtCGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>

                <div class="form-group col-sm-6">
                  <label style="position: relative; margin-left: 329px;">SGST</label>
                  <input type="text" name="txtSGST" id="txtSGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              <div class="IGST" style="display: none;">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 332px;">IGST</label>
                    <input type="text" name="txtIGST" id="txtIGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              

              <div class="form-group col-sm-6">      
                  <label style="position: relative; margin-left: 298px;">Final Total</label>
                  <input type="text" name="txtTotal" id="txtTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
              </div>

          </div>
        <!-- </div> -->
      </div>           

  </form>


<!-- <div id="allDiv"> -->
  <table id="txtNameOfPage" border="1" style="display: none;">
    <tr>
      <td width="330" id="txtHeader">&emsp;</td>
      <td id="textTaxInvoice">Tax Invoice</td>
      <td width="286" id="txtHeaderReciept">(ORIGINAL FOR RECIPIENT)</td>
    </td>
  </table>
  <table id="printTable1" border="1" style="display: none;">

    <tr>
     <td id="td11-table1" style="border: none;"></td>
     <td id="td12-table1" style="border-bottom: none;">Invoice No. &emsp;&emsp;&emsp;&emsp;&emsp;</td>
     <td id="td13-table1" style="border-bottom: none;">Dated</td>
    </tr>

   <tr>
     <td id="td21-table1" style="border: none;"><img src="{{ URL::asset('public/img/infy.png') }}" height="15" width="100"></td>
     <td id="td22-table1" style="border-top: none;"><input type="text" id="txtUniqueNoPrint" size="10"></td>
     <td id="td23-table1" style="border-top: none;"><input type="text" id="txtDatePrint" size="7"></td>
    </tr>

    <tr>
     <td id="td31-table1" style="border-bottom: none;"><b>Infy SKY</b></td>
     <td id="td32-table1" style="border-bottom: none;">Delivery Note.</td>
     <td id="td33-table1" style="border-bottom: none;">Mode/Terms of Payment &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
    </tr>

    <tr>
     <td id="td41-table1" style="border: none;">R/O 471, CTS4842A/45, 1st Floor 2nd Main &emsp;&emsp;&emsp;&emsp;&emsp;</td>
     <td id="td42-table1" style="border-top: none;"></td>
     <td id="td43-table1" style="border-top: none;">Cash</td>
    </tr>

    <tr>
     <td id="td51-table1" style="border: none;"></td>
     <td id="td52-table1" style="border-bottom: none;">Supplier`s Ref.</td>
     <td id="td53-table1" style="border-bottom: none;">Other References</td>
    </tr>

    <tr>
     <td id="td61-table1" style="border: none;">GSTIN : 29AFRPY8105J1ZJ</td>
     <td id="td62-table1" style="border-top: none;"><input type="text" id="txtSupplierRefPrint" size="5"></td>
     <td id="td63-table1" style="border-top: none;"></td>
    </tr>

    <tr>
     <td id="td71-table1" style="border: none;">E-Mail : santosh.yadav@infysky.com</td>
     <td id="td72-table1" style="border-bottom: none;">Buyer`s Order No.</td>
     <td id="td73-table1" style="border-bottom: none;">Dated</td>
    </tr>

    <tr>
     <td id="td81-table1" style="border: none;">Contact : 08861455599/08095939999</td>
     <td id="td82-table1" style="border-top: none;"></td>
     <td id="td83-table1" style="border-top: none;"></td>
    </tr>

    <tr>
     <td id="td91-table1" style="border-bottom: none;">Buyer,</td>
     <td id="td92-table1" style="border-bottom: none;">Despatch Document No</td>
     <td id="td93-table1" style="border-bottom: none;">Delivery Note Date &nbsp;&emsp;</td>
    </tr>

    <tr>
     <td id="td101-table1" style="border: none;">Name :&nbsp;<input type="text" id="txtNamePrint" size="55"></td>
     <td id="td102-table1" style="border-top: none;"></td>
     <td id="td103-table1" style="border-top: none;"></td>
    </tr>

    <tr>
     <td id="td111-table1" style="border: none;">Mobile No :&nbsp;<input type="text" id="txtMobilePrint"></td>
     <td id="td112-table1" style="border-bottom: none;">Despatched through</td>
     <td id="td113-table1" style="border-bottom: none;">Destination</td>
    </tr>

    <tr>
     <td id="td121-table1" style="border: none;">GSTIN :&nbsp;<input type="text" id="txtGSTINPrint" size="30"></td>
     <td id="td122-table1" style="border-top: none;">Self</td>
     <td id="td123-table1" style="border-top: none;"></td>
    </tr>

    <tr>
     <td id="td131-table1" style="border: none;">Address :&nbsp;<input type="text" id="txtAddressPrint" size="50"></td>
     <td id="td132-table1" style="border-bottom: none; border-right: none;">Terms of Delivery</td>
     <td id="td133-table1" style="border-bottom: none; border-left: none;"></td>
    </tr>

    <tr>
     <td id="td141-table1" style="border: none;"><input type="text" id="txtAddressPrint1" size="55"></td>
     <td id="td142-table1" style="border-top: none; border-bottom: none; border-right: none;">&emsp;</td>
     <td id="td143-table1" style="border-top: none; border-bottom: none; border-left: none;"></td>
    </tr>

    <tr>
     <td id="td151-table1" style="border: none;"></td>
     <td id="td152-table1" style="border-top: none; border-right: none; border-right: none; font-size: 10px;">&emsp;</td>
     <td id="td153-table1" style="border-top: none; border-right: none; border-left: none;"></td>
    </tr>


  </table>
<!-- </div> -->
    <table id="printTable2" border="1" style="display: none;">

          <tr style="border-top: hidden;">
            <th width="20">Sl No</th>
            <th width="400">Description of Goods</th>
            <th width="30" id="thHead">QTY</th>
            <th width="50" id="thHead">Rate</th>
            <th width="50" id="thHead">Amount</th>
          </tr>
          <tr>
            <td id="txtSLNOBot"><input type="text" id="txtSlNoPrint1" size="1"></td>
            <td id="txtDescBot"><input type="text" id="txtDescPrint1" size="50"></td>
            <!-- <td id="txtHSNBot"><input type="text" id="txtHSNPrint1" size="6"></td> -->
            <td id="txtQTYBot"><input type="text" id="txtQTYPrint1" size="3"></td>
            <td id="txtRateBot"><input type="text" id="txtRatePrint1" size="8"></td>
            <!-- <td id="txtPerBot"><input type="text" id="txtPerPrint1" size="3"></td> -->
            <td id="txtAmountBot"><input type="text" id="txtAmountPrint1" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint2" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint2" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint2" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint2" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint2" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint2" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint2" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint3" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint3" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint3" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint3" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint3" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint3" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint3" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint4" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint4" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint4" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint4" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint4" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint4" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint4" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint5" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint5" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint5" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint5" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint5" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint5" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint5" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint6" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint6" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint6" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint6" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint6" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint6" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint6" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint7" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint7" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint7" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint7" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint7" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint7" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint7" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint8" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint8" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint8" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint8" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint8" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint8" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint8" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint9" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint9" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint9" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint9" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint9" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint9" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint9" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint10" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint10" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint10" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint10" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint10" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint10" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint10" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint11" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint11" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint11" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint11" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint11" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint11" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint11" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint12" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint12" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint12" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint12" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint12" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint12" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint12" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint13" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint13" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint13" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint13" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint13" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint13" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint13" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint14" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint14" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint14" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint14" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint14" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint14" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint14" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint15" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint15" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint15" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint15" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint15" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint15" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint15" size="9"></td>
          </tr>

          <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint16" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint16" size="50"></td>
            <!-- <td id="txtHSNTop"><input type="text" id="txtHSNPrint16" size="6"></td> -->
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint16" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint16" size="8"></td>
            <!-- <td id="txtPerTop"><input type="text" id="txtPerPrint16" size="3"></td> -->
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint16" size="9"></td>
          </tr>


           <!-- <tr>
            <td id="txtSLNOTop"><input type="text" id="txtSlNoPrint17" size="1"></td>
            <td id="txtDescTop"><input type="text" id="txtDescPrint17" size="50"></td>
            <td id="txtQTYTop"><input type="text" id="txtQTYPrint17" size="3"></td>
            <td id="txtRateTop"><input type="text" id="txtRatePrint17" size="8"></td>
            <td id="txtAmountTop"><input type="text" id="txtAmountPrint17" size="9"></td>
          </tr> -->


         <!--  <tr>
            <td id="txtSLNOTop" style="border-top: none; border-bottom: none;">&emsp;</td>
            <td id="txtDescTop" style="border-top: none; border-bottom: none;"></td>
            <td id="txtHSNTop" style="border-top: none; border-bottom: none;"></td>
            <td id="txtQTYTop" style="border-top: none; border-bottom: none;"></td>
            <td id="txtRateTop" style="border-top: none; border-bottom: none;"></td>
            <td id="txtPerTop" style="border-top: none; border-bottom: none;"></td>
            <td id="txtAmountTop" style="border-top: none; border-bottom: none;"></td>
          </tr> -->
          <tr>
            <td id="txtSLNO">&emsp;</td>
            <td id="txtDesc" style="text-align: right;">Total</td>
            <!-- <td id="txtHSN"></td> -->
            <th id="txtQTY"><input type="text" id="txtTotalQTYPrint" size="3"></th>
            <td id="txtRate"></td>
            <!-- <td id="txtPer"></td> -->
            <th id="txtAmount"><input type="text" id="txtTotalAmount" size="6"></th>
          </tr>
           <!-- Amount Chargeable(in words) -->
    </table>
    <div id="txtAmountIn" style="display: none;">Amount Chargeable(in words)</div>
    <span id="txtWord" style="display: none;">&nbsp;</span>

    <table id="printTable3" border="1" style="display: none;">
      <tr>
        <th width="80">HSN/SAC</th>
        <th width="60" id="txtTaxableTextPrint">Taxable</th>
        <th width="70" id="txtCentralTax" style="border-right: none;">Central</th>
        <th width="100" id="txtCentralTax1" style="border-left: none;">Tax</th>
        <th width="70" id="txtStateTax" style="border-right: none;">State</th>
        <th width="100" id="txtStateTax1" style="border-left: none;">Tax</th>
        <th width="122" id="txtTotalTaxTextPrint">Total</th>
      </tr>

      <tr>
        <td id="txtEmpty1-table3">&emsp;</td>
        <td id="txtEmpty2-table3"><b>Value</b></td>
        <td id="txtCenRate-table3">Rate</td>
        <td id="txtCenAmount-table3">Amount</td>
        <td id="txtStateRate-table3">Rate</td>
        <td id="txtStateAmount-table3">Amount</td>
        <td id="txtTotalTaxTextPrint1"><b>Tax Amount</b></td>
      </tr>

      <tr>
        <td id="txtEmpty3-table3">&emsp;</td>
        <td id="txtEmpty4-table3"><input type="text" id="txtTaxableValue" size="23"></td>
        <td id="txtTax91">9%</td>
        <td id="txtEmpty5-table3"><input type="text" id="txtAmountCGSTPrint" size="11"></td>
        <td id="txtTax91">9%</td>
        <td id="txtEmpty6-table3"><input type="text" id="txtAmountSGSTPrint" size="11"></td>
        <td id="txtEmpty7-table3"><input type="text" id="txtTotalTaxAmount" size="14"></td>
      </tr>

      <tr>
        <td id="txtEmpty8-table3">&emsp;</td>
        <td id="txtEmpty9-table3"><input type="text" id="txtTaxableValue1"></td>
        <td id="txtTax91"><b>9%</b></td>
        <td id="txtEmpty10-table3"><b><input type="text" id="txtAmountCGSTPrint1" size="10"></b></td>
        <td id="txtTax91"><b>9%</b></td>
        <td id="txtEmpty11-table3"><b><input type="text" id="txtAmountSGSTPrint1" size="10"></b></td>
        <td id="txtEmpty12-table3"><b><input type="text" id="txtTotalTaxAmount1" size="12"></b></td>
      </tr>

    </table>

    <table id="printTable6" border="1" style="display: none;">
      <tr>
        <th width="120">HSN/SAC</th>
        <th width="100" id="txtTaxableIGSTTextPrint">Taxable</th>
        <th width="130" id="txtIGSTTax" style="border-right: none;">IGST</th>
        <th width="150" id="txtIGSTTax1" style="border-left: none;">Tax</th>
        <th width="170" id="txtTotalIGSTTaxTextPrint">Total</th>
      </tr>

      <tr>
        <td id="txtEmpty1-table3">&emsp;</td>
        <td id="txtEmpty2-table3"><b>Value</b></td>
        <td id="txtCenRate-table3">Rate</td>
        <td id="txtCenAmount-table3"><b>Amount</b></td>
        <td id="txtTotalTaxTextPrint1"><b>Tax Amount</b></td>
      </tr>

      <tr>
        <td id="txtEmpty3-table3">&emsp;</td>
        <td id="txtEmpty4-table3"><input type="text" id="txtTaxableIGSTValue"></td>
        <td id="txtTax91">18%</td>
        <td id="txtEmpty5-table3"><input type="text" id="txtAmountIGSTPrint" size="23"></td>
        <td id="txtEmpty7-table3"><input type="text" id="txtTotalIGSTTaxAmount" size="23"></td>
      </tr>

      <tr>
        <td id="txtEmpty8-table3">&emsp;</td>
        <td id="txtEmpty9-table3"><input type="text" id="txtTaxableIGSTValue1"></td>
        <td id="txtTax91"><b>18%</b></td>
        <td id="txtEmpty10-table3"><b><input type="text" id="txtAmountIGSTPrint1" size="20"></b></td>
        <td id="txtEmpty12-table3"><b><input type="text" id="txtTotalIGSTTaxAmount1" size="20"></b></td>
      </tr>

    </table>

    <table id="printTable4" border="1" style="display: none;">
        <tr>
          <td id="txtTaxAmount-table4" style="border-top: hidden; border-bottom: hidden; border-right: none;">Tax Amount(in words) : &nbsp;&nbsp;</td>
          <td width="571" id="txtTaxWord" style="border-left: none; border-bottom: hidden; border-top: hidden;"><input type="text" id="txtTaxWord1" size="72"></td>
        </tr>
    </table>

    <table id="printTable5" border="1" style="display: none;">
     
      <tr>
        <td id="txtEmpty1-table5" style="border-top: hidden; border-bottom: none; border-right: none;">Beneficiary Name &nbsp;&nbsp;: <input type="text" id="txtBeneficiaryNamePrint"></td>
        <td id="txtEmpty2-table5" style="border: none; border-top: hidden;">&emsp;</td>
        <td id="txtEmpty3-table5" style="border-top: hidden; border-bottom: none; border-left: none;">&emsp;</td>
      </tr>

      <tr>
        <td id="txtEmpty4-table5" style="border-top: none; border-bottom: none; border-right: none;">Current A/C No &emsp; : <input type="text" id="txtAccountNoPrint"></td>
        <td id="txtEmpty5-table5" style="border: none;">&emsp;</td>
        <td id="txtEmpty6-table5" style="border-top: none; border-bottom: none; border-left: none;">&emsp;</td>
      </tr>

      <tr>
        <td id="txtEmpty4-table5" style="border-top: none; border-bottom: none; border-right: none;">IFSC No &emsp;&emsp;&emsp;&nbsp;&emsp;: <input type="text" id="txtIFSCCodePrint"></td>
        <td id="txtEmpty5-table5" style="border: none;">&emsp;</td>
        <td id="txtEmpty6-table5" style="border-top: none; border-bottom: none; border-left: none;">&emsp;</td>
      </tr>

      <tr>
        <td id="txtEmpty61-table5" style="border-top: none; border-bottom: none; border-right: none;">Company`s PAN  &nbsp;&nbsp;&nbsp; : AFRPY8105J</td>
        <td id="txtEmpty62-table5" style="border: none;"></td>
        <td id="txtEmpty63-table5" style="border-top: none; border-bottom: none; border-left: none;"></td>
      </tr>

      <tr>
        <td id="txtMainDec" style="border-top: none; border-bottom: none; border-right: none;">Declaration</td>
        <td id="txtEmpty7-table5" style="border: none;"></td>
        <td id="txtEmpty8-table5" style="border-top: none; border-bottom: none; border-left: none;"></td>
      </tr>

       <tr>
        <td id="txtDeclare" style="border-top: none; border-bottom: none; border-right: none;">we declare that this invoice shows the actual price of the</td>
        <td id="txtEmpty9-table5" style="border-right: none; border-bottom: none;"></td>
        <td id="txtInfysky-table5" width="270" style="border-bottom: none; border-left: none;"><b>For Infy SKY<b></td>
      </tr>

      <tr>
        <td id="txtDeclare1" style="border-top: none; border-right: none;">goods described and that all particular are true and correct.</td>
        <td id="txtEmpty10-table5" style="border-right: none; border-top: none;"></td>
        <td id="txtAuthorised-table5" style="border-top: none; border-left: none;">Authorised Signatory</td>
      </tr>

      <tr>
        <td id="txtEmpty11-table5" style="border-bottom: hidden; border-right: hidden; border-left: hidden;"></td>
        <td id="txtSubject" style="border:none; border-bottom: hidden;">SUBJECTED TO BELAGAVI JURISDICTION <br> &emsp;&nbsp;This is a Computer Generated Invoice</td>
        <td id="txtEmpty12-table5" style="border-bottom: hidden; border-right: hidden; border-left: hidden;"></td>
      </tr>

    </table>

            <!-- <div><br></div> -->
        
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>
<!-- <iframe style="display: none; border: none;" id="printIframe">
  <div style="border: 0.2px solid black;">all</div>
</iframe> -->
</body>
<style type="text/css">

td, th {
    border: 1px solid #000000;
    overflow: hidden;
}

</style>
</html>
