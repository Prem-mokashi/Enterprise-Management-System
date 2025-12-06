
<!DOCTYPE html>
<html>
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
  <title> BILL-LARAVEL | PURCHASE MASTER </title>
  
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
  <script type="text/javascript">

$(document).ready(function() {

      $('#txtNonIGST').prop('checked', true);
      $("#txtNonIGST").val("1");
      $(".IGST").hide();

                $('#txtDate').datepicker({
                    format: "yyyy-mm-dd",
                    autoclose : true
                }); 

            $("#txtSearch").click(function() {
               // if($("#txtSearch").val() == "") {
                $("#txtDCNo").val('');
                $("#txtSearch").val('');
               // } 
              });


             $("#txtDCNo, #txtProduct").click(function() {
                $("#txtSearch").prop("readonly", true);
             });

              $("#txtPayAmount").keyup(function() {
                var lclPresentTotalBill = Math.round(parseFloat($("#txtGraTot").val()));
                $("#txtGraTot").val(parseFloat(lclPresentTotalBill).toFixed(2));
                var lclPresentTotalBill = Math.round(parseFloat($("#txtGraTot").val()));
                var lclPaidAmount = parseFloat($("#txtPayAmount").val());
                var lclTotalPreviousBalance = parseFloat($("#txtPreviousBalance").val());

                  var lclTotalBalance = ((lclPresentTotalBill + lclTotalPreviousBalance) - lclPaidAmount).toFixed(2);
                  $("#txtTotalBalance").val(lclTotalBalance);

                if($("#txtPayAmount").val() == "") {
                  $("#txtTotalBalance").val('0');
                }
              });

              $("#txtDCNo").keyup(function() {
                if($("#sel").val() == "") {
                  alert("Please Select Supplier");
                  $("#sel").focus();
                  return false;
                }
              });

              $("#txtSearch").keydown(function(e) {
                if(e.keyCode == 13) {
                  purchaseData();
                }
              });

              $("#txtQTY").keyup(function() {
                if($("#txtProduct").val() == "") {
                  alert("Please Select Product");
                  $("#txtProduct").focus();
                  // $("#txtQTY").val('');
                  return false;
                }
              });
          
        });

var lclSlNo = 0 ;
$( document ).ready(function() {

     $( "#addProduct" ).click(function() {

        $('#txtProduct').val('');
        $('#txtProduct').focus();
        // refreshAdd();
        $('#add_model').modal('show');
        
      });

     $("#navLock1, #navLock2, #navLock3, #navLock4, #navLock5, #navLock6, #navLock7, #navLock8, #navLock9, #navLock10, #navLock11").click(function() {
              // alert("Hi");
              var rowCount = $('#tabledata tr').length;
              var rowCount = rowCount - 1;
              if(rowCount != 0) {
                alert("Please Save the Bill and then Proceed");
                return false;
              }

              var rowCount1 = $('#tabledataIGST tr').length;
              var rowCount1 = rowCount1 - 1;
              if(rowCount1 != 0) {
                alert("Please Save the Bill and then Proceed");
                return false;
              }
            });

     $("#radIGST").click(function() {

              if($("#txtTotal").val() == "0.00" || $("#txtTotal").val() == "") {
                // alert("IGST");
                $("#radIGST").val("1");
                $("#txtNonIGST").val("0");
                $('#radIGST').prop('checked', true);
                $('#txtNonIGST').prop('checked', false);
                $(".CSGST").hide();
                $(".IGST").show();
                $(".nonIGST").hide();
                // $(".IGST").show();
              } else {
                alert("Please complete present Bill");
                $("#radIGST").val("0");
                // $("#txtNonIGST").val("0");

                if($("#radIGST").val() == "1") {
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
                $("#txtNonIGST").val("1");
                $('#radIGST').prop('checked', false);
                $('#txtNonIGST').prop('checked', true);
                $(".CSGST").show();
                $(".IGST").hide();
                $(".nonIGST").show();
                // $(".IGST").hide();

                } else {
                  alert("Please complete present Bill");

                  // $("#radIGST").val("0");
                  $("#txtNonIGST").val("0");
                  // alert($("#txtNonIGST").val());
                if($("#txtNonIGST").val() == "1") {
                  $('#radIGST').prop('checked', false);
                  $('#txtNonIGST').prop('checked', true);
                } else {
                  $('#radIGST').prop('checked', true);
                  $('#txtNonIGST').prop('checked', false);
                }
              }

            });

     $( "#btn_add" ).click(function() {

        if($("#txtGraTot").val() == $("#txtGraTot1").val()) {
          alert("You have not changed anything please click on New Bill");
          return false;
        }

        if ($('#sel').val() == "") {
            alert("Please Select Supplier.");
            $('#sel').focus();
            return false;
        }

        if ($('#txtDCNo').val() == "") {
            alert("Please Enter Bill No.");
            $('#txtDCNo').focus();
            return false;
        }

        if (($('#selProduct').val() != "") || ($('#txtQTY').val() != "") || ($('#txtRate').val() != "")) {
            alert("Please Complete the Queue Entry.");
            $('#txtProduct').focus();
            return false;
        }

        
      if($("#txtGraTot").val() == "0.00"){
        alert("Please Enter some Product");
        $("#txtProduct").focus();
        return false;
      }

      if($("#txtPayAmount").val() == "") {
           alert("Please Enter Paid Amount");
           $("#txtPayAmount").focus();
           return false;
        }

        if((parseFloat($("#txtPayAmount").val())) > (parseFloat($("#txtGraTot").val()))) {
           alert("Please Check Paid Amount is Exceeding Total Amount");
           $("#txtPayAmount").focus();
           return false;
        }

        $("#btn_add").prop('disabled', true);
        $("#btn_add").html('Please wait saving');
        ajaxAction('add');
    });

    $("#btn_new_product").click(function() {

        if($("#txtProductName10").val() == "") {
           alert("Please Enter Product Name");
           $("#txtProductName10").focus();
           return false;
        }

        if($("#txtQTY10").val() == "") {
           alert("Please Enter QTY");
           $("#txtQTY10").focus();
           return false;
        }

        ajaxAddProduct();
    });

      $("#newBill").click(function() {

        if($("#txtGraTot").val() != $("#txtGraTot1").val()) {
           alert("Please Save the Bill or delete the Product From the Table and then Proceed");
           return false;

        if($("#txtGraTot").val() != "0.00") {
            alert("Please delete the Product From the Table and then Proceed!!!");
            return false;
          } else {
            location.reload();
          }

        } else {
          location.reload();
        }

      });
            
              $("#txtSearch").keydown(function(e){
                if(e.keyCode == 13) {
                  $('#txtValues').trigger('click');
                }
   
              });

              $("#txtProduct,#txtDate").on('focus',function(){
                $('#txtSearchBillNo').trigger('click');
        
              });
        
    });
  
function getValues(){
        var lclSupplier = $("#sel").val();
        var lclBillNo = $("#txtSearch").val();
        var lclBill = $("#txtDCNo").val();
        $("#txtValues").val(lclSupplier+","+lclBillNo);

        $("#txtSearchBillNo").val(lclSupplier+","+lclBill);
  
      }

      function RestrictCommaSemicolon(e) {
              var theEvent = e || window.event;
              var key = theEvent.keyCode || theEvent.which;
              key = String.fromCharCode(key);
              var regex = /[^,]+$/;
              if (!regex.test(key)) {
                  theEvent.returnValue = false;
                  if (theEvent.preventDefault) {
                      theEvent.preventDefault();
                  }
              }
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
        PURCHASE 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">PURCHASE </li>
      </ol>
    </section>


   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <!-- <h3 class="box-title">Purchase Master</h3> -->
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

          <form method="post" id="frm_add" value="reset">
               <input type="hidden" value="add" name="action" id="action">
               <input type="hidden" id="selProduct1" name="selProduct1">
               <input type="hidden" id="txtHSN1" name="txtHSN1">
               <input type="hidden" id="txtQTY1" name="txtQTY1">
               <input type="hidden" id="txtSqFt1" name="txtSqFt1">
               <input type="hidden" id="txtRate1" name="txtRate1">
               <input type="hidden" id="txtCGST1" name="txtCGST1">
               <input type="hidden" id="txtSGST1" name="txtSGST1">
               <input type="hidden" id="txtIGST1" name="txtIGST1">
               <input type="hidden" id="selGST1" name="selGST1">
               <input type="hidden" id="txtBasicAmt1" name="txtBasicAmt1">
               <input type="hidden" id="txtSubTotal1" name="txtSubTotal1">
               <!-- **************INDIVIDUAL INPUT BOXES************* -->
            
            <div class="row">
              <div class="col-sm-12">
                <!-- <div class="col-sm-6"> -->
                  <div class="col-sm-6">
                    <button type="button" id="newBill" class="btn btn-primary"> New Bill</button>
                  </div>
                <!-- </div> -->
                <!-- <div class="col-sm-6"> -->
                  <div class="col-sm-6">
                    <button type="button" onclick="save();" id="deleteBill" class="btn btn-danger"> Delete Bill</button>
                  </div>
                <!-- </div> -->
              </div>
            </div>
            <br>
            <div class="row">
              <div class="col-sm-12">
                <div class="form-group col-sm-3">
                  <label>IGST</label>
                  <input type="radio" id="radIGST" value="0">
                </div>

                <div class="form-group col-sm-3">
                  <label>Non IGST</label>
                  <input type="radio" id="txtNonIGST" value="0">
                </div>
              </div>
            </div>

            <span style="color: red;"><b>&emsp;&emsp; Note : Please select IGST or Non IGST(CGST + SGST) Before adding any products. Thank you.</b></span>

            <div class="row">

              <div class="col-sm-12">
                <!-- <div class="col-sm-6"> -->
                  <div class="form-group col-sm-2">
                    <label>Select Supplier:*</label>
                      <input type="text" class="" id="selSupplier" list="supplier" autofocus>
                      <datalist id="supplier">
                        @foreach($lclSupplier as $supplier)
                          <option value="{{ $supplier->vm_name }}">{{ $supplier->vm_name }}</option>
                        @endforeach
                      </datalist>
                  </div>

                  <div class="form-group col-sm-2">
                     <label>Bill No:</label>
                     <input type="text" class="" id="txtDCNo" name="txtDCNo" placeholder="New Bill Number" onkeyup="getValues();">
                  </div>
               
                  <div class="form-group col-sm-2">
                     <label >Date:</label>
                     <input type="text" class="" value="<?php echo date("Y-m-d")?>" id="txtDate" name="txtDate" maxlength="10" onkeypress="return isNumber(event);" placeholder="YYYY-MM-DD">
                  </div>

                  <div class="col-sm-2 form-group">
                    <label class="control-label"></label>
                    <button type="button" class="" onclick="onChange();" style="position: relative; top: 2px; width: 100%;">search</button>
                  </div>
              
                  <div class="form-group col-sm-2">
                    <label>Bill No(Search):</label>
                    <input type="text" class="" name="txtSearch" placeholder="search by Bill no" id="txtSearch" onkeyup="getValues();" readonly>
                  </div>
                  <hr style="width: 100%; border-color: black;">
                
                  <div class="col-sm-12">
                    <button type="button" id="addProduct" class="btn btn-danger">Add Product</button>
                  </div>

                  <div class="form-group col-sm-2">
                     <label class="control-label">Particulars:*</label>
                      <input type="text" class="" id="selProduct" list="productName" title="Product">
                      <datalist id="productName">
                        @foreach($lclProduct as $product)
                          <option value="{{ $product->pd_product_name }}">{{ $product->pd_product_name }}</option>
                        @endforeach
                      </datalist>
                  </div>
                
                  <div class="form-group col-sm-2">
                     <label>HSN/SAC:</label>
                     <input type="text" class="" name="txtHSN" id="txtHSN" onkeypress="return RestrictCommaSemicolon(event);">
                  </div>
                  <input type="hidden" id="txtGSTIN">
              
                  <!-- <div class="form-group col-sm-6">
                     <label>Exp date:</label>
                     <input type="text" class="" maxlength="5" name="txtExpiry" id="txtExpiry" placeholder="MM/YY" onkeypress="return isNumber(event);">
                  </div> -->

                  <div class="form-group col-sm-2">
                     <label>QTY:</label>
                     <input type="text" class="" onkeypress="return isNumber(event);" name="txtQTY" id="txtQTY">
                  </div>

                  <div class="form-group col-sm-2">
                     <label>SqFt/Sqmt:</label>
                     <input type="text" class=""  name="txtSqFt" id="txtSqFt" onkeypress="return isNumber(event);">
                  </div>
              
                  <div class="form-group col-sm-2">
                     <label>Rate:*</label>
                     <input type="text" name="txtRate" class="" id="txtRate" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group" style="display: none;">
                    <input type="text" name="txtCreditAmt1" id="txtCreditAmt1" oninput="credit();" value="0.00">
                    <input type="text" name="txtRound1" id="txtRound1" oninput="credit();" value="0.00">
                  </div>
                  
                  <div class="form-group col-sm-2">
                      <label>GST Rate:*</label>
                      <input type="text" class="" id="selGST" list="gst" title="GST Value">
                        <datalist id="gst">
                        @foreach($lclGST as $gst)
                          <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                        @endforeach
                        </datalist>
                  </div>
                

                  <div class="form-group col-sm-2">
                     <button type="button" id="add" class="" onclick="tableAdd();" onkeydown="tableAdd();" style="position: relative; top: 22px; width: 100%;"><span class="glyphicon glyphicon-plus"></span>Add</button> 
                  </div>

                  <div class="form-group col-sm-2">
                     <label>Pay Amount:</label>
                     <input type="text" name="txtPayAmount" id="txtPayAmount" class="" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-3">
                      <label>Total Previous Balance:</label>
                      <input type="text" name="txtPreviousBalance" id="txtPreviousBalance" class="" value="0" readonly>
                  </div>

                  <div class="form-group col-sm-2">
                      <label>Total Balance:</label>
                      <input type="text" name="txtTotalBalance" id="txtTotalBalance" class="" readonly>
                  </div>
                </div>
              <!-- </div> -->
              
              <!-- <div class="row"> -->
                <div class="col-sm-12">
                  <div class="col-sm-6">
                   <!-- <div class="form-group col-sm-3">
                       <button type="button" id="butPrint" class="btn btn-primary" style="position: relative; width: 90px;" disabled>Print</button>
                   </div> -->

                   <div class="form-group col-sm-3">
                      <button type="button" class="btn btn-primary" id="btn_add" style="position: relative; width: 100px;" onclick="save();">Save</button>
                   </div>

                   <div class="form-group col-sm-3">
                      <button type="button" class="delete-row btn btn-primary" style="width: 90px;">Delete-Row</button>
                   </div>

                  <div class="form-group col-sm-3">
                      <button type="button" style="width: 90px;" class="edit-row btn btn-primary">Edit-Row</button>
                  </div>
                </div>
              </div>
            </div>

                  <div class="form-group" style="display: none;">
                    <input type="hidden" name="txtSubTotal" id="txtSubTotal">
                    <input type="hidden" name="txtBasicAmt" id="txtBasicAmt">
                    <input type="hidden" name="txtDiscAmt" id="txtDiscAmt">
                    <input type="hidden" id="txtCGST2">
                    <input type="hidden" id="txtIGSTValue">
                  </div>

                  <div class="search-box" style="display: none;">
                    <input type="text" name="txtValues" id="txtValues">
                  </div>

                  <div class="search-box2" style="display: none;">
                    <input type="text" name="txtSearchBillNo" id="txtSearchBillNo">
                  </div>

                    <div class="form-group search-box3" style="display: none;">
                      <input type="text" id="txtProductQty">
                    </div>

                    <div class="form-group search-box4" style="display: none;">
                      <input type="text" id="txtProductQtyAdd">
                    </div>
              <!-- </div> -->
                
              <!-- <div class="row"> -->
                <div class="col-sm-12">
                  <div id="table" class="col-sm-6 table-responsive formFieldWrap nonIGST" style="overflow:auto; max-height:350px; height: 162px; top: 22px; background-color: #deded787">
                  <table id="tabledata" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                       <thead>
                           <tr>
                              <th style="text-align: center;">select</th>
                              <th style="text-align: center;">Sl.No</th>
                              <th style="text-align: center;">Product</th>
                              <th style="text-align: center;">HSN/SAC</th>
                              <th style="text-align: center;">QTY</th>
                              <th style="text-align: center;">Sqft/Sqmt</th>
                              <th style="text-align: center;">Rate</th>
                              <th style="text-align: center;">CGST</th>
                              <th style="text-align: center;">SGST</th>
                              <th style="text-align: center;">GST</th>
                              <th style="text-align: center;">B.Amt</th>
                              <th style="text-align: center;">Amt</th>
                           </tr>
                           </thead>
                         <tbody>
                       </tbody>
                     </table>
                  </div>
                <!-- </div> -->

                  <div id="table" class="col-sm-6 table-responsive formFieldWrap IGST" style="overflow:auto; max-height:350px; height: 162px; top: 22px; background-color: #deded787">
                    <table id="tabledataIGST" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                       <thead>
                           <tr>
                              <th style="text-align: center;">select</th>
                              <th style="text-align: center;">Sl.No</th>
                              <th style="text-align: center;">Product</th>
                              <th style="text-align: center;">HSN/SAC</th>
                              <th style="text-align: center;">QTY</th>
                              <th style="text-align: center;">Sqft/Sqmt</th>
                              <th style="text-align: center;">Rate</th>
                              <th style="text-align: center;">IGST</th>
                              <th style="text-align: center;">GST</th>
                              <th style="text-align: center;">B.Amt</th>
                              <th style="text-align: center;">Amt</th>
                           </tr>
                           </thead>
                         <tbody>
                       </tbody>
                     </table>
                  </div>

                <div style="display: none;">
                  <input type="text" id="getVendorGSTIN" url="{{ url('/get_vendor_gstin/post/purchase') }}">
                  <input type="text" id="getPaymentHistory" url="{{ url('/search_payment_history/post/purchase') }}">
                  <input type="text" id="insertPostPurchase" url="{{ url('/insert/post/purchase') }}">
                  <input type="text" id="getProductHSN" url="{{ url('/get_product_hsn/post/purchase') }}">
                  <input type="text" id="getPurchaseData" url="{{ url('/get_purchase_data/post/purchase') }}">
                  <input type="text" id="getPurchaseTable" url="{{ url('/get_purchase_table/post/purchase') }}">
                  <input type="text" id="insertGetProduct" url="{{ url('/insert_product/post/purchase') }}">
                  <input type="text" id="getProduct" url="{{ url('/get_product/post/purchase') }}">
                  <input type="text" id="addProductQTY" url="{{ url('/add_product_qty/post/purchase') }}">
                  <input type="text" id="checkVendorExist" url="{{ url('/check_vendor_exist/post/purchase') }}">
                  <input type="text" id="removeProductQTYEditUpdate" url="{{ url('/remove_product_qty_edit_update/post/purchase') }}">
                  <input type="text" id="searchPaymentHistory" url="{{ url('/search_payment_history_update/post/purchase') }}">
                  <input type="text" id="deleteBillPurchase" url="{{url('/delete_bill/purchase')}}">
                </div>


                <div class="col-sm-6" style="top: 28px;">
                  <table id="tabledata1" style="border-collapse: collapse !important;">
                    <tr>
                       <th>Summary</th>
                       <th>Basic Amt</th>
                       <th>CGST</th>
                       <th>SGST</th>
                       <th>IGST</th>
                       <th>Total</th>
                    </tr>
                      <tr>
                        <td><input type="text" size="7" value="  0%" readonly></td>
                        <td><input type="text" size="7" name="txt0A" id="txt0A" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt0B" id="txt0B" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt0C" id="txt0C" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtIGST0D" id="txtIGST0D" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt0E" id="txt0E" value="0.00" readonly></td>
                      </tr>
                  
                      <tr>
                        <td><input type="text" size="7" value="  5%" readonly></td>
                        <td><input type="text" size="7" name="txt5A" id="txt5A" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt5B" id="txt5B" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt5C" id="txt5C" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtIGST5D" id="txtIGST5D" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt5E" id="txt5E" value="0.00" readonly></td>
                      </tr>

                      <tr>
                        <td><input type="text" size="7" value="12%" readonly></td>
                        <td><input type="text" size="7" name="txt12A" id="txt12A" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt12B" id="txt12B" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt12C" id="txt12C" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtIGST12D" id="txtIGST12D" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt12E" id="txt12E" value="0.00" readonly></td>
                      </tr>

                      <tr>
                        <td><input type="text" size="7" value="18%" readonly></td>
                        <td><input type="text" size="7" name="txt18A" id="txt18A" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt18B" id="txt18B" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt18C" id="txt18C" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtIGST18D" id="txtIGST18D" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt18E" id="txt18E" value="0.00" readonly></td>
                      </tr>

                      <tr>
                        <td><input type="text" size="7" value="28%" readonly></td>
                        <td><input type="text" size="7" name="txt28A" id="txt28A" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt28B" id="txt28B" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt28C" id="txt28C" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtIGST28D" id="txtIGST28D" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txt28E" id="txt28E" value="0.00" readonly></td>
                      </tr>

                      <tr>
                        <td><label1>Total</label1></td>
                        <td><input type="text" size="7" name="txtTotal" id="txtTotal" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtCGST" id="txtCGST" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtSGST" id="txtSGST" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtIGSTTotal" id="txtIGSTTotal" value="0.00" readonly></td>
                        <td><input type="text" size="7" name="txtGraTot" id="txtGraTot" oninput="credit();" value="0.00" readonly></td>
                        <input type="hidden" name="txtGraTot1" id="txtGraTot1" value="0.00">
                      </tr>
                  </table>
                </div>
              </div>

            </div>
          </form>
          </form>         
        </div>
      </div>

        <div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Add Product:</h4>
                    </div>

                    <div class="modal-body">
                      <form method="post" id="frm_add_product">
                        <!-- <input type="hidden" value="add_product" name="action" id="action"> -->
                        <div class="row">
                          <div class="form-group col-sm-4">
                            <label class="control-label">Product Name:*</label>
                            <input type="text" class="" id="txtProductName10" name="txtProductName10" title="Enter Name of the Product" list="component" onkeypress="return RestrictCommaSemicolon(event);">
                              
                          </div>

                          <div class="form-group col-sm-4">
                            <label>HSN:</label>
                            <input type="text" name="txtHSN10" id="txtHSN10" class="" onkeypress="return RestrictCommaSemicolon(event);">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>QTY:*</label>
                            <input type="text" name="txtQTY10" id="txtQTY10" class="" onkeypress="return isNumber(event);">
                          </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="button" id="btn_new_product" class="btn btn-primary">Add New Product</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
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

</body>

<style type="text/css">

td, th {
    border: 1px solid #000000;
    overflow: hidden;
}
</style>

</html>