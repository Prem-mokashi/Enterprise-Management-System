
<!DOCTYPE html>
<html>
<html lang="en">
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
  <title> BILL-LARAVEL | ADD PRODUCT</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=yes" name="viewport">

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
  <link rel="stylesheet" href="{{ URL::asset('/css/sale_product.css') }}">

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
  <script src="{{ URL::asset('/js/add_sale_product.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>


  <script>

    $( document ).ready(function() {

                 $(document).on("keyup", function() {

                var lclSum = 0;
                var lclSum1 = 0;
                var lclSum2 = 0;
                var lclValue = 1;
                var lclValue1 = 1;
                var lclRound = 0;
                var lclRound1 = 0;
                $("#txtQTY").each(function() {
                    lclSum += +$(this).val();
                    lclValue = (lclSum) == "" ? 1 : parseInt(lclSum);
                    // alert(lclValue);
                });

                // $("#txtMRP").each(function() {
                //     lclSum1 += +$(this).val();
                //     lclValue1 = (lclSum1) == "" ? 1 : parseInt(lclSum1);
                // });

                $("#txtOfferPrice").each(function() {
                    lclSum2 += +$(this).val();
                });

                if($("#txtQTY").val() == ""){
                  $('#txtAmount').val("0.00");
                } else {
                  var lclRes = (parseFloat(lclValue) * parseFloat(lclValue1) * parseFloat(lclSum2)).toFixed(2);
                // alert(lclRes);

                $('#txtAmount').val(lclRes);

                }

                $("#txtMRP").each(function() {
                    lclSum1 += +$(this).val();
                });

                //  if($("#txtQTY").val() == ""){
                //   $('#txtTotalSave').val("0.00");
                // } else {
                //   var lclRes = (parseFloat(lclValue) * parseFloat(lclSum1)).toFixed(2);
                // // alert(lclRes);

                // $('#txtTotalSave').val(lclRes);

                // }

               
                
            
    });

 $(document).on("click", "#btnPrint", function (e) {

                  if($("#txtPaidAmount").val() == "") {
                         alert("Please Enter Paid Amount");
                         $("#txtPaidAmount").focus();
                         return false;
                      }
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({
                      $("#txtNameOfPage, #printTable1, #printTable2, #printTable3, #printTable4, #printTable5, #printTable6, #printTable8").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('/css/sale_product.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "TAX INVOICE",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",         
                        doctypeString: '<!DOCTYPE html>',        // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });
          $("#command-product").click(function() {   
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#add").click(function() {

            if($("#selProductName").val() == '') {
                alert("Please Enter Product Name.");
                $("#selProductName").focus();
                return false;
            }

            if($("#txtQTY").val() == '') {
                alert("Please Enter Product Quantity.");
                $("#txtQTY").focus();
                return false;
            }

            if($("#txtMRP").val() == '') {
                alert("Please Enter MRP per Product.");
                $("#txtMRP").focus();
                return false;
            }

            if($("#selGST").val() == '') {
                alert("Please Select GST.");
                $("#selGST").focus();
                return false;
            }

            if($("#txtQTY").val() == '') {
                alert("Please Enter Quantity.");
                $("#txtQTY").focus();
                return false;
            }

            $("#btn_add").prop("disabled", true);

            ajaxActionAdd('add');
          });


          $("#btn_edit").click(function() {

            if($("#selProductName1").val() == ''){
                alert("Please Select Product Name OR Enter New Product Name.");
                $("#selProductName1").focus();
                return false;
            }

            if(($("#txtAddQTY1").val() == '') && ($("#txtRemoveQTY1").val() == '')) {
                alert("Please Enter Quantity.");
                $("#txtAddQTY1").focus();
                return false;
            }
      
            ajaxActionUpdate('edit');

          });

          $("#selProductName").change(function() {
                     $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                     });

               var formData = new FormData();
               formData.append('selProductName', $("#selProductName").val());
               // var getProductDetails= $("#getProductDetails").attr('url');


               $.ajax({
                  url: "{{ url('/get_product_details/post/add_sale_product') }}",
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
                    var lclObj = JSON.parse(strImgSrc);
                      for(var i = 0; i < lclObj.length; i++) {


                          $('#selGST').val(lclObj[i].cp_gst);
                          $('#txtMRP').val(lclObj[i].cp_mrp);
                          $('#txtOfferPrice').val(lclObj[i].cp_offer_price);

                      }

                  }
                });
               });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.mp_id + "\" data-mp_product_name=\"" + row.mp_product_name + "\" data-mp_qty=\"" + row.mp_qty + "\" data-mp_barcode=\"" + row.mp_barcode + "\" data-mp_rate=\"" + row.mp_rate + "\" data-mp_total_qty=\"" + row.mp_total_qty + "\" data-mp_gst=\"" + row.mp_gst + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.pd_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#selProductName1').val($(this).data("mp_product_name"));
                 $('#txtQTY1').val($(this).data("mp_qty"));
                 $('#txtBarcode1').val($(this).data("mp_barcode"));
                 $('#txtMRP1').val($(this).data("mp_rate"));
                 $('#txtQTY1').val($(this).data("mp_total_qty"));
                 $('#selGST1').val($(this).data("mp_gst"));
                
                 $('#edit_model').modal('show');

               });

              $(".command-delete").click(function() {

                var lclConfirm = confirm('Are you sure, you want to delete?');
    
                    if(lclConfirm) {
                        $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('delete/post/product_master', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
                        location.reload();
                    }
                  
                });

             });

          // });


          function ajaxActionAdd(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("txtSubTotal", $("#txtSubTotal").val());
               formData.append("txtTotalSave", $("#txtTotalSave").val());
               formData.append("txtCGST", $("#txtCGST").val());
               formData.append("txtSGST", $("#txtSGST").val());
               formData.append("txtTotal1", $("#txtTotal1").val());

               // table Values
                formData.append("selProduct1", $("#selProduct1").val());
                formData.append("txtBarcode1", $("#txtBarcode1").val());
                formData.append("txtQTY1", $("#txtQTY1").val());
                formData.append("txtMRP1", $("#txtMRP1").val());
                formData.append("txtOfferPrice1", $("#txtOfferPrice1").val());
                formData.append("selGST1", $("#selGST1").val());

                formData.append("txtAmount1", $("#txtAmount1").val());

               $.ajax({
                  url: "{{ url('/insert/post/add_sale_product') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else {
                        alert("Product already Exist.");
                        $("#btn_add").prop("disabled", false);
                        $("#selProductName").focus();
                     }

                  }
              });

             }

        function ajaxActionUpdate(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("selProductName1", $("#selProductName1").val());
               formData.append("txtBarcode1", $("#txtBarcode1").val());
               formData.append("txtQTY1", $("#txtQTY1").val());
               formData.append("txtMRP1", $("#txtMRP1").val());
               formData.append("selGST1", $("#selGST1").val());
               formData.append("txtQTY1", $("#txtQTY1").val());
               formData.append("id", $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/add_product_purchase') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product Updated successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response == "20") {
                        alert("Removing Quantity More than the Available Quantity...");
                        $("#txtRemoveQTY").focus();
                        return false;
                      } else {

                        alert("Product Details Updated Successfully");
                        location.reload();
                        $('#'+action+'_model').modal('hide');
                        $("#dataRecord").bootgrid('reload');
                      }

                  }
              });

             }

          function ajaxActionStock(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("selProductNameStock", $("#selProductNameStock").val());
               formData.append("txtQTYStock", $("#txtQTYStock").val());

               $.ajax({
                  url: "{{ url('/update_stock/post/product_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product Stock Updated successfully");
                        $("#btn_add").prop("disabled", false);
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     }

                  }
              });

             } 
            
          function refreshAdd() {

              $('#selProductName').val('');
              $('#txtBarcode').val('');
              $('#txtQTY').val('');
              $('#selGST').val('');
              $('#txtCGST').val('');
              $('#txtSGST').val('');
              $('#txtDiscount').val('');
              $('#txtMRP').val('');
              $('#selProductName').focus();
          }

          function refreshAdd1() {

              $('#selProductName').val('');
              $('#txtHSNStock').val('');
              $('#txtQTYStock').val('');
              $('#txtSqFtStock').val('');
              $('#txtMRPStock').val('');
              $('#selProductNameStock').focus();
          }

      $("#btn_add").click(function() {

        $("#btn_add").prop('disabled', true);
        $("#btn_add").html('Please wait saving');
        ajaxAction('add');
    
      });

      $("#txtSearch").keydown(function(e) {
        if(e.keyCode == 13) {
          saleData();
        }
      });

      $("#newBill").click(function() {

        if($("#txtTotal").val() != $("#txtTotal1").val()) {
           alert("Please Save the Bill or delete the Product From the Table and then Proceed");
           return false;

          if($("#txtTotal").val() != "0.00") {
            alert("Please delete the Product From the Table and then Proceed!!!");
            return false;
          } else {
            location.reload();
          }

        } else {
          location.reload();
        }
        
      });

    });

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
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Sale Product
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sale Product</li>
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
          <input type="hidden" value="add" name="action" id="action">
          <div style="display: none;">
            <input type="text" name="selProduct1" id="selProduct1">
            <input type="text" name="txtBarcode1" id="txtBarcode1">
            <input type="text" name="txtQTY1" id="txtQTY1">
            <input type="text" name="txtOfferPrice1" id="txtOfferPrice1">
            <input type="text" name="txtMRP1" id="txtMRP1">
            <input type="text" name="selGST1" id="selGST1">
          <!--   <input type="text" name="selGST1" id="selGST1">
            <input type="text" name="txtCGST1" id="txtCGST1">
            <input type="text" name="txtSGST1" id="txtSGST1">
            <input type="text" name="txtIGST1" id="txtIGST1"> -->
            <input type="text" name="txtAmount1" id="txtAmount1">
          </div>
            <!-- <div class="row">
              <div class="col-sm-6">
                  <button type="button" id="newBill" class="btn btn-primary"> New Bill</button>
              </div>

              <div class="col-sm-6">
                  <button type="button" onclick="save();" id="deleteBill" class="btn btn-danger"> Delete Bill</button>
              </div>
            </div> -->

            <!-- <div class="row">
              <div class="form-group col-sm-3">
                <label>IGST</label>
                <input type="radio" id="radIGST" value="0">
              </div>

              <div class="form-group col-sm-3">
                <label>Non IGST</label>
                <input type="radio" id="txtNonIGST" value="0">
              </div>
            </div> -->
            <!-- <span style="color: red;"><b>Note : Please select IGST or Non IGST(CGST + SGST) Before adding any products. Thank you.</b></span> -->

                    <div class="row">
                      <div class="col-sm-12">
                        <!-- <div class="col-sm-6"> -->
                          <div class="form-group col-sm-3">
                            <label class="control-label">Particulars:*</label>
                            <select class="form-control" id="selProductName">
                                <option value="">Select Product</option>
                                @foreach($lclProduct as $product)
                                  <option value="{{$product->cp_product_name}}">{{$product->cp_product_name}}</option>
                                @endforeach
                            </select>
                          </div>

                          <div class="form-group col-sm-3">
                              <label>GST Rate:*</label>
                              <input type="text" id="selGST" list="gst" title="GST Value" class="form-control">
                                <datalist id="gst">
                                @foreach($lclGST as $gst)
                                  <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                                @endforeach
                                </datalist>
                          </div>

                          <div class="form-group col-sm-3">
                              <label>MRP:*</label>
                              <input type="text" name="txtMRP" id="txtMRP" class="form-control" onkeypress="return isNumber(event);">
                          </div>

                           <div class="form-group col-sm-3">
                              <label>Offer Price:*</label>
                              <input type="text" name="txtOfferPrice" id="txtOfferPrice" class="form-control" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-3">
                              <label>Barcode:</label>
                              <input type="text" name="txtBarcode" id="txtBarcode" class="form-control">
                            </div>

                            <div class="form-group col-sm-3">
                              <label>Quantity:*</label>
                              <input type="text" name="txtQTY" id="txtQTY" class="form-control">
                            </div>
  
                            <div class="form-group col-sm-3">
                              <label>Amount:</label>
                              <input type="text" class="form-control" name="txtAmount" id="txtAmount" value="0.00" disabled>
                            </div>


                          <div class="form-group col-sm-2">

                             <button type="button" id="add" class="" onclick="tableAdd();" style="position: relative; top: 25px; width: 100%;" onkeydown="tableAdd();"><span class="glyphicon glyphicon-plus"></span>Add</button> 
                          </div>
 

                         <!--  <div class="form-group col-sm-2">
                            <label>Paid Amount:</label>
                            <input type="text" name="txtPaidAmount" id="txtPaidAmount" class="" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-2">
                            <label>Total Pre. Balance:</label>
                            <input type="text" name="txtPreviousBalance" id="txtPreviousBalance" class="" value="0" readonly>
                          </div>
                          <input type="hidden" id="txtPreviousBalance1"> -->

                         <!--  <div class="form-group col-sm-2">
                            <label>Total Balance:</label>
                            <input type="text" name="txtTotalBalance" id="txtTotalBalance" class="" value="0" readonly>
                          </div> -->

                          <div class="form-group col-sm-2" style="display: none;">
                            <label>Round Off:</label>
                            <input type="text" class="" name="txtRoundOff" id="txtRoundOff" value="0.00">
                          </div>
                        <!-- </div> -->

                <div style="display: none;">
                  <input type="text" id="getCusDetails" url="{{ url('/get_cus_details/post/billing_quotation') }}">
                  <input type="text" id="getPaymentHistory" url="{{ url('/search_payment_history/post/billing_quotation') }}">
                  <input type="text" id="insertPostSale" url="{{ url('/insert/post/add_sale_product') }}">
                  <input type="text" id="getProductHSN" url="{{ url('/get_product_hsn/post/billing_quotation') }}">
                  <input type="text" id="getSaleData" url="{{ url('/get_sale_data/post/billing_quotation') }}">
                  <input type="text" id="getSaleTable" url="{{ url('/get_sale_table/post/billing_quotation') }}">
                  <input type="text" id="insertGetProduct" url="{{ url('/insert_product/post/billing_quotation') }}">
                  <input type="text" id="getProduct" url="{{ url('/get_product/post/billing_quotation') }}">
                  <input type="text" id="removeProductQTY" url="{{ url('/remove_product_qty/post/billing_quotation') }}">
                  <input type="text" id="checkProductQTY" url="{{ url('/check_product_qty/post/billing_quotation') }}">
                  <input type="text" id="removeProductQTYEditUpdate" url="{{ url('/remove_product_qty_edit_update/post/billing_quotation') }}">
                  <input type="text" id="deleteBillSale" url="{{url('/delete_bill/billing_quotation')}}">
                  <input type="text" name="txtSaveAmount" id="txtSaveAmount">
                </div>

                <div id="table" class="col-sm-12 table-responsive formFieldWrap nonIGST" style="overflow:auto; max-height: 320px; height: 350px; top: 22px; background-color: #f5f5f5">
                  <table id="tabledata" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                       <thead>
                           <tr>
                              <th style="text-align: center;">select</th>
                              <th style="text-align: center;">Sl.No</th>
                              <th style="text-align: center;">Particulars</th>
                              <th style="text-align: center;">Barcode</th>
                              <th style="text-align: center;">QTY</th>
                              <th style="text-align: center;">MRP</th>
                              <th style="text-align: center;">Offer Price</th>
                              <th style="text-align: center;">GST</th>
                              <!-- <th style="text-align: center;">GST</th> -->
                              <!-- <th style="text-align: center;">CGST</th>
                              <th style="text-align: center;">SGST</th> -->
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
           <br><br>
            <div class="row">
              <div class="col-sm-12">
                <div class="col-sm-6">

                  <div class="form-group col-sm-12">
                  <button type="button" class="delete-row btn btn-primary" style="width: 15%;">Delete</button>
                  <button type="button" class="edit-row btn btn-primary" style="width: 15%">Edit</button>
              <!-- </div> -->

              <!-- <div class="form-group col-sm-12"> -->
                  <button type="button" class="btn btn-primary" id="btnPrint" onclick="printData();" style="width: 15%;">Print</button>
                  <button type="button" class="btn btn-success" onclick="save();" id="btn_add" style="width: 30%;">Save</button>
              <!-- </div> -->
<!--                   <div class="form-group col-sm-6">
                    <p><b>Terms and Conditions</b></p>
                    <li>First Term</li>
                    <li>Second Term</li>
                    <li>Third Term</li>
                    <li>Fourth Term</li>
                  </div> -->
              
            </div>
          </div>
              <div style="display: none;">
                <input type="text" name="txtCSGST" id="txtCSGST" value="0.00">
                <input type="text" id="checkPrint">
              </div>
              <div class="form-group col-sm-6">
                  <label style="position: relative; margin-left: 115px;">SubTotal</label>
                  <input type="text" name="txtSubTotal" id="txtSubTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
              </div>

              <div class="CSGST">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 132px;">CGST</label>
                    <input type="text" name="txtCGST" id="txtCGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>

                <div class="form-group col-sm-6">
                  <label style="position: relative; margin-left: 132px;">SGST</label>
                  <input type="text" name="txtSGST" id="txtSGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              <div class="IGST" style="display: none;">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 135px;">IGST</label>
                    <input type="text" name="txtIGST" id="txtIGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              <div class="form-group col-sm-6">      
                  <label style="position: relative; margin-left: 134px;">Total</label>
                  <input type="text" name="txtTotal" id="txtTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                  <input type="hidden" name="txtTotal1" id="txtTotal1" value="0.00">
              </div>

              <input type="hidden" name="txtTotalSave" id="txtTotalSave" value="0.00">

              <div id="demo"></div>   

          </div>
        <!-- </div> -->
      </div>           

  </form>

  <div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Add Product:</h4>
                    </div>

                    <div class="modal-body">
                        <form method="post" id="frm_add_product">
                        <input type="hidden" value="add_product" name="action" id="action">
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


<div style="display: none;">
  <table id="txtNameOfPage" border="1">

    <tr>
      <td id="tdPrintTable1" width="500">&nbsp;&nbsp;GSTIN : 29ABJFA7861K1ZT</td>
      <td id="tdtxtPrintTable1" width="200"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Head">&nbsp;INFYSKY</td>
      <td id="tdtxtPrintTable1Tax">TAX - INVOICE</td>
    </tr>

    <!-- <tr>
      <td id="tdPrintTable1Dealer">&nbsp;Dealers in : Plywood, Laminates, Particle Board & Hardware Items</td>
      <td id="tdtxtPrintTable1"></td>
    </tr> -->

    <tr>
      <td id="tdPrintTable1Add">&nbsp;Sadashiv Nagar</td>
      <td id="tdtxtPrintTable1"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Add">&nbsp;Belagavi-590001. <b>E-mail : </b> info@infysky.com</td>
      <td id="tdtxtPrintTable1"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Add">&nbsp;<b>Mobile No : </b> </td>
      <td id="tdtxtPrintTable1">CASH / CREDIT</td>
    </tr>
  </table>

<!--   <table id="printTable1" border="1">

    <tr>
      <td id="tdPrintTableName1" width="400">&nbsp;M/s. <input type="text" class="input-val1" id="txtPrintName" size="45"></td>
      <td id="tdPrintDate" width="300">&nbsp;Date : <input type="text" class="input-val1" id="txtPrintDate" size="6"> <span style="color: black; width: 50%;">||</span> &nbsp;INVOICE No : <input type="text" class="input-val1" id="txtPrintInvoice" size="6"></td>
    </tr>

    <tr>
      <td id="tdPrintTableMobile1">&nbsp;<input type="text" class="input-val1" id="txtPrintMobile" size="45"></td>
      <td>&nbsp;Transport Name : <input type="text" class="input-val1" id="txtPrintTransportName"></td>
    </tr>

    <tr>
      <td id="tdPrintTableMobile1">&nbsp;<input type="text" class="input-val1" id="txtPrintAddress" size="50"></td>
      <td>&nbsp;Vehicle Number : <input type="text" class="input-val1" id="txtPrintTransportVehicleNo"></td>
    </tr>

    <tr>
      <td id="tdPrintTableAddress1"></td>
      <td>&nbsp;GST No : <input type="text" class="input-val1" id="txtPrintGSTNo" size="25"></td>
    </tr>

    <tr>
      <td id="tdPrintTableAddress1"></td>
      <td id="txtPrintDelAddress">&nbsp;</td>
    </tr>
    
  </table> -->

    <table id="printTable2" border="1">

      <tr id="trPrintTable2">
        <th width="15" id="printHead" class="headPrint">Sl.No</th>
        <th width="300" id="printHead" class="headPrint">&nbsp;PARTICULARS</th>
        <!-- <th width="90" id="printHead" class="headPrint">Barcode</th> -->
        <th width="70" id="printHead" class="headPrint">QTY</th>
        <th width="70" id="printHead" class="headPrint">MRP</th>
        <th width="85" id="printHead" class="headPrint">Offer Price</th>
        <th width="75" id="printHead" class="headPrint">Gst</th>
        <th width="65" id="printHead1" class="headPrint">Amount</th>
      </tr>

      <tr>
        <td id="tdPrintSlno1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart1" class="tableRowsHead tdParticular">&nbsp;</td>
        <td id="tdPrintQTY1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart2" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount2" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart3" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount3" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart4" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount4" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart5" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount5" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart6" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount6" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart7" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount7" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart8" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount8" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart9" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount9" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart10" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount10" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart11" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount11" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart12" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount12" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart13" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount13" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart14" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount14" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart15" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount15" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart16" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount16" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart17" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount17" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart18" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount18" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart19" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount19" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart20" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintQTY20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount20" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart21" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount21" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart22" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount22" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart23" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount23" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart24" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount24" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart25" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount25" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart26" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount26" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart27" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount27" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart28" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount28" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart29" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount29" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart30" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount30" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart31" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount31" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart32" class="tableRows tdParticular">&nbsp;</td>
        <td id="tdPrintGst32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintQTY32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount32" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart21" class=" tdParticular">&nbsp;</td>
        <td id="tdPrintQTY21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintMRP21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintOfferPrice21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintGst21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount21" class="tdCommonCenter">&nbsp;</td>
      </tr>


    </table>

          <table id="printTable3">
             <tr id="trPrintTable3">
              <!-- <td width="365">&nbsp; </td> -->
              <!-- <td width="180">&nbsp; </td> -->
              <td width="555" id="td1printTable3"><span id="txtTotal">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;TOTAL</span></td>
              <td width="100"><input type="text" id="txtPrintTotal" class="input-val2" size="18"></td>
            </tr>

            <tr>
             <!--  <td>&nbsp; Present Total Bill</td>
              <td>&nbsp; <input type="text" id="txtPrintPresentTotalBill" class="input-val2" size="20"></td> -->
              <td>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Add : SGST &nbsp; 9%</td>
              <td><input type="text" id="txtPrintSGST" class="input-val2" size="18"></td>
            </tr>

            <tr>
             <!--  <td>&nbsp; Paid Amount</td>
              <td>&nbsp; <input type="text" id="txtPrintPaidAmount" class="input-val2" size="20"></td> -->
              <td>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Add : CGST &nbsp; 9%</td>
              <td><input type="text" id="txtPrintCGST" class="input-val2" size="18"></td>
            </tr>

            <!-- <tr> -->
             <!--  <td>&nbsp; Total Balance</td>
              <td>&nbsp; <input type="text" id="txtPrintTotalBalance" class="input-val2" size="20"></td> -->
              <!-- <td>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;Add : IGST &nbsp; 18%</td>
              <td><input type="text" id="txtPrintIGST" class="input-val2" size="18"></td>

            </tr> -->

            <tr>
          <!--     <td>&nbsp;</td>
              <td>&nbsp;</td> -->
              <td>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;GRAND TOTAL</td>
              <td><input type="text" id="txtPrintGrandTotal" class="input-val2" size="18"></td>
            </tr>

          </table>

        <table id="printTable6" border="1">
          <tr>
            <br>
            <td id="td2printTable4" width="700">&nbsp;Rs in words : <input type="text" id="txtPrintRsWords" class="input-val1" size="80"></td><br>
          </tr>
        </table>
        <table id="printTable4">
            <tr>
              <br>
              <td width="700"><center>You Saved Rs.<b><span id="txtPrintTotalSave"></span></b></center></td><br>
            </tr>
          </table>

          <!-- <table id="printTable5">
            <tr>
              <td id="td1printTable5" width="300">Goods once sold will not be taken back or exchanged We are not Responsible for breakage or damage in transit 14% interest will be charged if Payment is not made  within 7 days from that date of billing. No guarantee or waranty for above materials  Subject to Belagavi Jurisdiction.<br> E.&.O.E.</td>
              <td id="td2printTable5" width="200"><span id="spanReceive">Receiver`s Signature</span></td>
              <td id="td3printTable5" width="200"> <img src="{{ URL::asset('public/img/seal_image1.png') }}" id="seal_image"></td>
            </tr>
          </table> -->

          <table id="printTable8">
            <tr>
              <td align="center" style="border-bottom: hidden; border-left: hidden; border-right: hidden; text-align: center;" width="700">This is computer generated copy, Signature is not Required</td>
            </tr>
          </table>
        </div>
      </div>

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
