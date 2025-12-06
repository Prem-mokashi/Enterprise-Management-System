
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
  <title> BILLING | QUOTATION</title>
  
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
  <link rel="stylesheet" href="{{ URL::asset('/css/billing_quotation_print.css') }}">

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
  <script src="{{ URL::asset('/js/jsBillingQuotation.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  
  <script>

    $( document ).ready(function() {

      $('#txtNonIGST').prop('checked', true);
      $("#txtNonIGST").val("1");
      $(".IGST").hide();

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
                        loadCSS:"{{ URL::asset('/css/quotation_print.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "TAX INVOICE",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",         
                        doctypeString: '<!DOCTYPE html>',        // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

        $("#txtPaidAmount").keyup(function() {
          var lclPresentTotalBill = Math.round(parseFloat($("#txtTotal").val()));
          $("#txtTotal").val(parseFloat(lclPresentTotalBill).toFixed(2));
          var lclPresentTotalBill = Math.round(parseFloat($("#txtTotal").val()));
          var lclPaidAmount = Math.round(parseFloat($("#txtPaidAmount").val()));
          var lclTotalPreviousBalance = Math.round(parseFloat($("#txtPreviousBalance").val()));

            var lclTotalBalance = ((lclPresentTotalBill + lclTotalPreviousBalance) - lclPaidAmount).toFixed(2);
            $("#txtTotalBalance").val(lclTotalBalance);

          if($("#txtPaidAmount").val() == "") {
            $("#txtTotalBalance").val('0');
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


          $('#txtMobile').keyup( function(e) {
              
                var inputVal = $("#txtMobile").val();
                  $.get("backend/search_mobile_no.php", {term: inputVal}).done(function(data) {
                    var lclObj = JSON.parse(data);
                    alert("This Mobile Number is already present, Please try to select customer from dropdown list:");
                    $("#txtMobile").val('');
                    $("#selCusName").focus();

                  });
          });

        $('#sale').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#purchase').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#sale_history').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#purchase_history').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#vendor').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#credit').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#debit').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#product').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#report').click(function() {
          if(localStorage.getItem("lclProductDesc") != null) {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });


  var grid = $("#dataRecord").bootgrid({
    ajax: true,
    rowSelect: true,
    post: function () {
     
      /* To accumulate custom parameter with the request object */
      return {
        id: "b0df282a-0d67-40e5-8558-c9e93b7befed"
      };
    },
    url: "",
    //url: "backend/process_designation.php",
    formatters: {
            "commands": function(column, row) {
              //alert("Row : [" + JSON.stringify(row) + "]");
                return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-row-id=\"" + row.dm_id + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.dm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";
            }
           
        }
   
   }).on("loaded.rs.jquery.bootgrid", function() {
    /* Executes after data is loaded and rendered */
    grid.find(".command-edit").on("click", function(e) {
        //alert("You pressed edit on row: " + $(this).data("row-id"));
      var ele =$(this).parent();
      var g_id = $(this).parent().siblings(':first').html();
      var g_name = $(this).parent().siblings(':nth-of-type(2)').html();

    $('#edit_model').modal('show');
          if($(this).data("row-id") >0) {
                    // collect the data
                    $('#edit_id').val($(this).data("row-id"));  // in case we're changing the key
                               
                    $('#selComponent1').val((ele.siblings(':nth-of-type(2)').html() == "&npsb") ? "" : ele.siblings(':nth-of-type(2)').html());
                        
                          var selectedText = ele.siblings(':nth-of-type(1)').html();
           

          } else {
           alert('No row selected! First select row, then click on edit button');
          }

    }).end().find(".command-delete").on("click", function(e) {

          var lclConfirm = confirm('Are you sure, you want to delete?');

                    if(lclConfirm) {
                                $.post('backend/process_damage.php', { id: $(this).data("row-id"), action:'delete'}
                                    ,function(){
                                        // when ajax returns (callback), 
                                        $("#dataRecord").bootgrid('reload');
                                      }),
                                  alert('Delete Successful:')
                    }
    });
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


      $("#btn_add").click(function() {

        if($("#selProduct").val() != "" || $("#txtQTY").val() != "" || $("#txtRate").val() != "") {
          alert("Please finish the Queue Product");
          return false;

        }

        if($("#txtTotal").val() == $("#txtTotal1").val()) {
          alert("You have not changed anything please click on New Bill");
          return false;
        }

        if($("#txtPaidAmount").val() == "") {
           alert("Please Enter Paid Amount");
           $("#txtPaidAmount").focus();
           return false;
        }

        if($("#txtTotal").val() == "0.00"){
           alert("Please Enter some Product");
           $("#txtTotal").focus();
           return false;
        }

        // if($("#checkPrint").val() == "") {
        //   alert("Please Print this Bill");
        //   return false;
        // }

        if($("#txtSearch").val() == "") {

          if((parseFloat($("#txtPaidAmount").val())) > (parseFloat($("#txtTotal").val()))) {
             alert("Please Check Paid Amount is Exceeding Total Amount");
             $("#txtPaidAmount").focus();
             return false;
          }

        }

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
        Quotation
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Quotation</li>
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
            <input type="text" name="txtHSN1" id="txtHSN1">
            <input type="text" name="txtQTY1" id="txtQTY1">
            <input type="text" name="txtSqFt1" id="txtSqFt1">
            <input type="text" name="txtRate1" id="txtRate1">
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

                    <div class="form-group col-sm-3">
                      <label>Select Customer:*</label>
                      <input type="text" class="" id="selCusName" maxlength="50" list="cusName" autofocus>
                      <datalist id="cusName">
                        @foreach($lclCustomer as $cusName)
                          <option value="{{ $cusName->cm_name }}">{{ $cusName->cm_name }}</option>
                        @endforeach
                      </datalist>
                    </div>

                    <div class="form-group col-sm-3">
                      <label class="form-label">Customer Name:*</label>
                      <input type="text" class="" name="txtCusName" id="txtCusName" maxlength="50" readonly>
                    </div>
<!-- 
                    <div class="form-group col-sm-2">
                      <label class="form-label">GSTIN:</label>
                      <input type="text" class="" name="selGSTIN" id="selGSTIN" maxlength="15" onkeypress="return isAlphaNumeric(event);" onkeyup="toUpperCaseLet();" readonly>
                    </div> -->

                    <div class="form-group col-sm-2" style="top: 15px;">
                       <button type="button" class="" style="width: 100%;" onclick="disEna();">Enable Search</button>
                    </div>

                    <div class="form-group col-sm-3">
                      <label>Search quotation number:</label>
                      <input type="text" class="" name="txtSearch" id="txtSearch" placeholder="search quotation number" readonly>
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Mobile No: * </label>
                      <input type="text" class="" name="txtMobile" id="txtMobile" onkeypress="return isNumber(event);" maxlength="10">
                      <input type="hidden" class="" name="txtMobile1" id="txtMobile1" readonly>
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Date:*</label>
                      <input type="date" class="" name="txtSaleDate" id="txtSaleDate" value="<?php echo date("Y-m-d");?>">
                    </div>

                    <div class="form-group col-sm-2">
                      <label id="invoice-no">Quotation No.</label>
                      <input type="text" class="" id="txtSaleNo" value="{{ $lclLastID }}" readonly>
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Address:*</label>
                      <input type="text" class="" name="txtAddress" id="txtAddress" maxlength="50" readonly>
                    </div>

              <!--       <div class="form-group col-sm-2">
                      <label>Transporter Name:</label>
                      <input type="text" class="" name="txtTransporterName" id="txtTransporterName" maxlength="25">
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Vehicle Number:</label>
                      <input type="text" class="" name="txtTransporterVehicleNo" id="txtTransporterVehicleNo" maxlength="20">
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Delivery Address:</label>
                      <input type="text" class="" name="txtDeliveryAddress" id="txtDeliveryAddress" maxlength="80">
                    </div> -->

                    <div class="form-group" style="display: none;">
                      <input type="text" id="txtProductQty">
                    </div>

                    <div class="form-group" style="display: none;">
                      <input type="text" id="txtProductQtyAdd">
                    </div>
                  </div>

                  <b><hr style="border: 1px solid black; width: 98%;"></b>
                  <div class="">
                    <button type="button" id="addProduct" class="btn btn-danger">Add Product</button>
                  </div>
                    <div class="row">
                      <div class="col-sm-12">
                        <!-- <div class="col-sm-6"> -->
                          <div class="form-group col-sm-3">
                            <label class="control-label">Particulars:*</label>
                            <input type="text" class="" id="selProduct" list="productName" title="Product">
                              <datalist id="productName">
                                @foreach($lclProduct as $product)
                                  <option value="{{ $product->pd_product_name }}">{{ $product->pd_product_name }}</option>
                                @endforeach
                              </datalist>
                          </div>

                          <!-- <div class="form-group col-sm-6 search-box1">
                            <label>Particulars:*</label>
                            <input type="text" class="" name="txtParticular" id="txtParticular" title="Particulars">
                          </div> -->

<!--                           <div class="form-group col-sm-2">
                                <label class="control-label">HSN/SAC:</label>
                                <input type="text" class="" id="txtHSN" name="txtHSN" title="HSN" onkeypress="return RestrictCommaSemicolon(event);">
                          </div>
 -->
                          <div class="form-group col-sm-2">
                            <label>QTY:</label>
                            <input type="text" class="" name="txtQTY" id="txtQTY" title="QTY" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-2">
                            <label>sqft/sqmt:</label>
                            <input type="text" class="" name="txtSqft" id="txtSqft" title="sqft/sqmt" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-2">
                            <label>Rate:*</label>
                            <input type="text" class="" name="txtRate" id="txtRate" title="Rate" onkeypress="return isNumber(event);">
                          </div>

                         <!--  <div class="form-group col-sm-2">
                            <label>GST Rate:*</label>
                            <input type="text" class="" id="selGST" list="gst" title="GST Value">
                              <datalist id="gst">
                                @foreach($lclGST as $gst)
                                  <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                                @endforeach
                              </datalist>
                          </div> -->

                          <div class="form-group col-sm-2">
                            <label>Amount:</label>
                            <input type="text" class="" name="txtAmount" id="txtAmount" value="0.00" disabled>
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
                  <input type="text" id="insertPostSale" url="{{ url('/insert/post/billing_quotation') }}">
                  <input type="text" id="getProductHSN" url="{{ url('/get_product_hsn/post/billing_quotation') }}">
                  <input type="text" id="getSaleData" url="{{ url('/get_sale_data/post/billing_quotation') }}">
                  <input type="text" id="getSaleTable" url="{{ url('/get_sale_table/post/billing_quotation') }}">
                  <input type="text" id="insertGetProduct" url="{{ url('/insert_product/post/billing_quotation') }}">
                  <input type="text" id="getProduct" url="{{ url('/get_product/post/billing_quotation') }}">
                  <input type="text" id="removeProductQTY" url="{{ url('/remove_product_qty/post/billing_quotation') }}">
                  <input type="text" id="checkProductQTY" url="{{ url('/check_product_qty/post/billing_quotation') }}">
                  <input type="text" id="removeProductQTYEditUpdate" url="{{ url('/remove_product_qty_edit_update/post/billing_quotation') }}">
                  <input type="text" id="deleteBillSale" url="{{url('/delete_bill/billing_quotation')}}">
                </div>

                <div id="table" class="col-sm-12 table-responsive formFieldWrap nonIGST" style="overflow:auto; max-height: 320px; height: 350px; top: 22px; background-color: #f5f5f5">
                  <table id="tabledata" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                       <thead>
                           <tr>
                              <th style="text-align: center;">select</th>
                              <th style="text-align: center;">Sl.No</th>
                              <th style="text-align: center;">Particulars</th>
                              <!-- <th style="text-align: center;">HSN/SAC</th> -->
                              <th style="text-align: center;">QTY</th>
                              <th style="text-align: center;">sqft/sqmt</th>
                              <th style="text-align: center;">Rate</th>
                              <!-- <th style="text-align: center;">GST</th> -->
                              <!-- <th style="text-align: center;">CGST</th> -->
                              <!-- <th style="text-align: center;">SGST</th> -->
                              <th style="text-align: center;">Amount</th>
                           </tr>
                           </thead>
                         <tbody>
                       </tbody>
                     </table>
                  </div>

                  <div id="table" class="col-sm-12 table-responsive formFieldWrap IGST" style="overflow:auto; max-height: 320px; height: 350px; top: 22px; background-color: #f5f5f5">
                      <table id="tabledataIGST" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                       <thead>
                           <tr>
                              <th style="text-align: center;">select</th>
                              <th style="text-align: center;">Sl.No</th>
                              <th style="text-align: center;">Particulars</th>
                              <!-- <th style="text-align: center;">HSN/SAC</th> -->
                              <th style="text-align: center;">QTY</th>
                              <th style="text-align: center;">sqft/sqmt</th>
                              <th style="text-align: center;">Rate</th>
                              <!-- <th style="text-align: center;">GST</th> -->
                              <!-- <th style="text-align: center;">IGST</th> -->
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
                  <button type="button" class="delete-row btn btn-primary" style="width: 15%;">Delete</button>
                  <button type="button" class="edit-row btn btn-primary" style="width: 15%">Edit</button>
              <!-- </div> -->

              <!-- <div class="form-group col-sm-12"> -->
                  <button type="button" class="btn btn-primary" id="btnPrint" onclick="printData();" style="width: 15%;">Print</button>
                  <button type="button" class="btn btn-success" onclick="save();" id="btn_add" style="width: 30%;">Save</button>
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
                <input type="text" id="checkPrint">
              </div>

              <div style="display: none;">
                <!-- <input type="text" name="txtCSGST" id="txtCSGST" value="0.00"> -->
                <!-- for adding total amount for IGST and saving to database. this we will use for IGST amount calculations -->
                <input type="text" name="txtIGSTValue" id="txtIGSTValue" value="0.00">
              </div>

              <div class="form-group col-sm-6">
                  <label style="position: relative; margin-left: 315px;">Total</label>
                  <input type="text" name="txtSubTotal" id="txtSubTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
              </div>

              <div class="CSGST" style="display: none">
                <div class="form-group col-sm-6">
                   <!--  <label style="position: relative; margin-left: 332px;">CGST</label>
                    <input type="text" name="txtCGST" id="txtCGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly> -->
                </div>

                <div class="form-group col-sm-6">
                <!--   <label style="position: relative; margin-left: 332px;">SGST</label>
                  <input type="text" name="txtSGST" id="txtSGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly> -->
                </div>
              </div>

              <div class="IGST" style="display: none;">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 335px;">IGST</label>
                    <input type="text" name="txtIGST" id="txtIGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              <div class="form-group col-sm-6" style="display: none">      
                  <label style="position: relative; margin-left: 334px;">Total</label>
                  <input type="text" name="txtTotal" id="txtTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                  <input type="hidden" name="txtTotal1" id="txtTotal1" value="0.00">
              </div>
              <!-- onclick="txtWord.innerHTML = convert1(this.value);" -->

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
<!-- 
    <tr>
      <td id="tdPrintTable1" width="500">&nbsp;&nbsp;GSTIN : 29ABJFA7861K1ZT</td>
      <td id="tdtxtPrintTable1" width="300"></td>
    </tr> -->

    <tr>
      <!-- <td id="tdtxtPrintTable1Tax">TAX - INVOICE</td> -->
      <td id="tdPrintTable1Head" width="800">&nbsp;INFYSKY </td>

    </tr>

    <!-- <tr> -->
      <!-- <td id="tdPrintTable1Dealer" width="800">&nbsp;Dealers in : Plywood, Laminates, Particle Board & Hardware Items</td> -->
      <!-- <td id="tdtxtPrintTable1"></td> -->
    <!-- </tr> -->

    <tr>
      <td id="tdPrintTable1Add" width="800" style="border-bottom: 1px;">&nbsp;&emsp;R/O 471, 1st Floor, 2nd Main, 1st Cross &nbsp;Sadashiv Nagar Belgavi- 590001 <br>&emsp;Email: info@infysky.com &nbsp;&emsp;Mobile : 8970063613, 8970063613</td>
      <!-- <td id="tdtxtPrintTable1"></td> -->
    </tr>
    

    <!-- <tr>
      <td id="tdPrintTable1Add">&nbsp;Email: aasthaplywoods2017@gmail.com</td>
      <td id="tdtxtPrintTable1"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Add">&nbsp;Mobile : 8951225261, 9035627020</td>
      <td id="tdtxtPrintTable1"></td>
    </tr> -->

    <tr>
      <!-- <td id="tdPrintTable1Add">&nbsp;<b></b> </td> -->
      <!-- <td id="tdtxtPrintTable1">CASH / CREDIT</td> -->
    </tr>
  </table>

  <table id="printTable1" border="1" style="width:50%">

    <tr>
      <td id="tdPrintTableName1" width="400">&nbsp;&nbsp;M/s. <input type="text" class="input-val1" id="txtPrintName" size="45"></td>
      <td id="tdPrintDate" width="400">&nbsp;&nbsp;Date : <input type="text" class="input-val1" id="txtPrintDate" size="6"> <span style="color: black; width: 50%;">||</span> &nbsp;QUOTATION No : <input type="text" class="input-val1" id="txtPrintInvoice" size="6"></td>
    </tr>
<!-- 
    <tr>
      <td id="tdPrintTableMobile1">&nbsp;&nbsp;<input type="text" class="input-val1" id="txtPrintMobile" size="45"></td>
      <td>&nbsp;&nbsp;Transport Name : <input type="text" class="input-val1" id="txtPrintTransportName"></td>
    </tr> -->
<!-- 
    <tr>
      <td id="tdPrintTableMobile1">&nbsp;&nbsp;<input type="text" class="input-val1" id="txtPrintAddress" size="50"></td>
      <td>&nbsp;&nbsp;Vehicle Number : <input type="text" class="input-val1" id="txtPrintTransportVehicleNo"></td>
    </tr> -->
<!-- 
    <tr>
      <td id="tdPrintTableAddress1"></td>
      <td>&nbsp;&nbsp;GST No : <input type="text" class="input-val1" id="txtPrintGSTNo" size="25"></td>
    </tr>

    <tr>
      <td id="tdPrintTableAddress1"></td>
      <td id="txtPrintDelAddress">&nbsp;&nbsp;</td>
    </tr> -->
    
  </table>

    <table id="printTable2" border="1">

      <tr id="trPrintTable2">
        <th width="30" id="printHead" class="headPrint">Sl.No</th>
        <th width="487" id="" class="headPrint">&nbsp;PARTICULARS</th>
        <!-- <th width="70" id="printHead" class="headPrint">HSN/ACS</th> -->
        <th width="50" id="printHead" class="headPrint">QTY</th>
        <th width="75" id="printHead" class="headPrint"> Sqft/Sqmt</th>
        <th width="60" id="printHead" class="headPrint">Rate</th>
        <th width="90" id="printHead1" class="headPrint">Amount</th>
      </tr>

      <tr>
        <td id="tdPrintSlno1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart1" class="tableRowsHead tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN1" class="tableRowsHead tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount1" class="tableRowsHead tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart2" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN2" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate2" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount2" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart3" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN3" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate3" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount3" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart4" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN4" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate4" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount4" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart5" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN5" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate5" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount5" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart6" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN6" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate6" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount6" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart7" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN7" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate7" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount7" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart8" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN8" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate8" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount8" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart9" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN9" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate9" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount9" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart10" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN10" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate10" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount10" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart11" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN11" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate11" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount11" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart12" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN12" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate12" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount12" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart13" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN13" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate13" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount13" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart14" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN14" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate14" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount14" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart15" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN15" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate15" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount15" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart16" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN16" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate16" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount16" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart17" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN17" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate17" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount17" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart18" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN18" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate18" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount18" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart19" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN19" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate19" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount19" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart20" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN20" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate20" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount20" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart21" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN21" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate21" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount21" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart22" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN22" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate22" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount22" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart23" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN23" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate23" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount23" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart24" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN24" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate24" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount24" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart25" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN25" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate25" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount25" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart26" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN26" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate26" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount26" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart27" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN27" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate27" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount27" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart28" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN28" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate28" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount28" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart29" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN29" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate29" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount29" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart30" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN30" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate30" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount30" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart31" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN31" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate31" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount31" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart32" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN32" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate32" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount32" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno33" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart33" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY33" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft33" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate33" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount33" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno34" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart34" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY34" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft34" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate34" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount34" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno35" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart35" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY35" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft35" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate35" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount35" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno36" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart36" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY36" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft36" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate36" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount36" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno37" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart37" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY37" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft37" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate37" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount37" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno38" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart38" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY38" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft38" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate38" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount38" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno39" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart39" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY39" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft39" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate39" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount39" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno40" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart40" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY40" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft40" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate40" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount40" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno41" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart41" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY41" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft41" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate41" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount41" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>
      <tr>
        <td id="tdPrintSlno42" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart42" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY42" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft42" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate42" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount42" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno43" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart43" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY43" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft43" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate43" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount43" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno44" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart44" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY44" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft44" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate44" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount44" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>


      <tr>
        <td id="tdPrintSlno45" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart45" class="tableRows tdParticular">&nbsp;</td>
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
        <td id="tdPrintQTY45" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft45" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate45" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount45" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

   <!--    <tr>
        <td id="tdPrintSlno46" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart46" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
       <!--  <td id="tdPrintQTY46" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft46" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate46" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount46" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno47" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart47" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
       <!--  <td id="tdPrintQTY47" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft47" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate47" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount47" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno48" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart48" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
       <!--  <td id="tdPrintQTY48" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft48" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate48" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount48" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno49" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart49" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
       <!--  <td id="tdPrintQTY49" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft49" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate49" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount49" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr> -->

    <!--  <tr>
        <td id="tdPrintSlno50" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart50" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
      <!--   <td id="tdPrintQTY50" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft50" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate50" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount50" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

       <tr>
        <td id="tdPrintSlno51" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart51" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
      <!--   <td id="tdPrintQTY51" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft51" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate51" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount51" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>


      <tr>
        <td id="tdPrintSlno52" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart52" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
      <!--   <td id="tdPrintQTY52" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft52" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate52" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount52" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>


      <tr>
        <td id="tdPrintSlno53" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart53" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
       <!--  <td id="tdPrintQTY53" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft53" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate53" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount53" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr> -->

    <!--   <tr>
        <td id="tdPrintSlno54" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart54" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
      <!--   <td id="tdPrintQTY54" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft54" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate54" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount54" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

      <tr>
        <td id="tdPrintSlno55" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart55" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
       <!--  <td id="tdPrintQTY55" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft55" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate55" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount55" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

       <tr>
        <td id="tdPrintSlno56" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart56" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
     <!--    <td id="tdPrintQTY56" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft56" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate56" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount56" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>

       <tr>
        <td id="tdPrintSlno57" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart57" class="tableRows tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN33" class="tableRows tdCommonCenter">&nbsp;</td> -->
      <!--   <td id="tdPrintQTY57" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft57" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate57" class="tableRows tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount57" class="tableRows tdCommonCenter">&nbsp;</td>
      </tr>




      <tr>
        <td id="tdPrintSlno21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintPart21" class=" tdParticular">&nbsp;</td> -->
        <!-- <td id="tdPrintHSN21" class="tdCommonCenter">&nbsp;</td> -->
      <!--   <td id="tdPrintQTY21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintSqft21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintRate21" class="tdCommonCenter">&nbsp;</td>
        <td id="tdPrintAmount21" class="tdCommonCenter">&nbsp;</td>
        </tr> -->

    </table>

           <table id="printTable3">
               <tr id="trPrintTable3">
              <!-- <td width="365">&nbsp; </td> -->
              <!-- <td width="180">&nbsp; </td> -->
              <td width="550" id="td1printTable3"><span id="txtTotal">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp;TOTAL</span></td>
              <td width="190"><input type="text" id="txtPrintTotal" class="input-val2" size="18"></td>
            </tr>
<!-- 
            <tr>
              <td>&nbsp; Present Total Bill</td>
              <td>&nbsp; <input type="text" id="txtPrintPresentTotalBill" class="input-val2" size="20"></td>
              <td>&nbsp;Add : SGST &nbsp; 9%</td>
              <td><input type="text" id="txtPrintSGST" class="input-val2" size="18"></td>
            </tr>

            <tr>
              <td>&nbsp; Paid Amount</td>
              <td>&nbsp; <input type="text" id="txtPrintPaidAmount" class="input-val2" size="20"></td>
              <td>&nbsp;Add : CGST &nbsp; 9%</td>
              <td><input type="text" id="txtPrintCGST" class="input-val2" size="18"></td>
            </tr> -->
<!-- 
            <tr>
              <td>&nbsp; Total Balance</td>
              <td>&nbsp; <input type="text" id="txtPrintTotalBalance" class="input-val2" size="20"></td>
              <td>&nbsp;Add : IGST &nbsp; 18%</td>
              <td><input type="text" id="txtPrintIGST" class="input-val2" size="18"></td>

            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;Round off</td>
              <td><input type="text" id="txtPrintRoundOff" class="input-val2" size="18"></td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;GRAND TOTAL</td>
              <td><input type="text" id="txtPrintGrandTotal" class="input-val2" size="18"></td>
            </tr> -->

          </table>

        <!-- <table id="printTable6" border="1">
          <tr>
            <td id="td2printTable4" width="800"><br>&nbsp;&nbsp;Rs in words : <input type="text" id="txtPrintRsWords" class="input-val1" size="80"><br>&emsp;&emsp;</td>
          </tr>
        </table>
         --><!-- <table id="printTable4">
            <tr>
              <td id="td1printTable4" width="800"><br>RTGS/NEFT Details<br>Bank :Yes Bank<br>Branch : Club Road, Belgaum <br>A/C No : 054761900000190 <br>IFSC Code :YESB0000547<br>&emsp;&emsp;</td>
            </tr>
          </table>

          <table id="printTable5">
            <tr>
              <td id="td1printTable5" width="350"><br>Goods once sold will not be taken back or exchanged We are not Responsible for breakage or damage in transit 14% interest will be charged if Payment is not made  within 7 days from that date of billing. No guarantee or waranty for above materials  Subject to Belagavi Jurisdiction.<br> E.&.O.E.</td>
              <td id="td2printTable5" width="200"><span id="spanReceive">Receiver`s Signature</span></td>
              <td id="td3printTable5" width="250"></td>
            </tr>
          </table>
 -->
          <!-- <table id="printTable8">
            <tr>
              <td align="center" style="border-bottom: hidden; border-left: hidden; border-right: hidden; text-align: center;" width="800">This is computer generated copy, Signature is not Required<br>&emsp;&emsp;</td>
            </tr>
          </table> -->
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
