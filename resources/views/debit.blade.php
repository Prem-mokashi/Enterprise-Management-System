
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
  <title>AASTHA | DEBIT NOTE</title>
  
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
  <script src="{{ URL::asset('/js/jsDebit.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>

  <script>


$( document ).ready(function() {

  $('#txtNonIGST').prop('checked', true);
  $("#txtNonIGST").val("1");
  $(".IGST").hide();

  $(document).on("click", "#btnPrint", function (e) {
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({
                      $("#txtNameOfPage, #printTable1, #printTable2, #printTable3, #printTable4, #printTable5, #printTable6").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"utility/css/sale_print.css", // path to additional css file - use an array [] for multiple
                        pageTitle: "TAX INVOICE",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });

            // var startDate = new Date('01-01-2018'),
            //       endDate = new Date('1998-12-31');
              
            //     $('#txtSaleDate').datepicker({
            //         format: "yyyy-mm-dd",
            //         autoclose : true
                
            //     });

          $('#txtSaleDate').datepicker({
                format: "yyyy-mm-dd",
                autoclose : true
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

        $('#sale').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#purchase').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#sale_history').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#purchase_history').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#vendor').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#credit').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#debit').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#product').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
            alert("Please save unsaved bill and then proceed");
            return false;
          }
        });

        $('#report').click(function() {
          if(localStorage.getItem("lclProductDesc") != null && $("#txtSearch").val() == "") {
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
    url: "backend/process_damage.php",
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

                    if(lclConfirm){
                                $.post('backend/process_damage.php', { id: $(this).data("row-id"), action:'delete'}
                                    ,function(){
                                        // when ajax returns (callback), 
                                        $("#dataRecord").bootgrid('reload');
                                      }),
                                  alert('Delete Successful:')
                    }
    });
});

   // function ajaxAction(action) {
   //        data = $("#frm_"+action).serializeArray();
   //        // alert(JSON.stringify(data));
   //        $.ajax({
   //          type: "POST",
   //          url: "backend/process_debit.php",
   //          data: data,
   //          dataType: "json",
   //          success: function(response) {

   //          alert("Debit Note Saved Successfully. Thank You!!!");
   //          location.reload();

   //          $('#'+action+'_model').modal('hide');
   //          $("#dataRecord").bootgrid('reload');
              
   //          }
   //        });
   //    }

      var lclValue = 0;
      $("#txtParticular").change(function() {
          var lclGSTValue = $("#txtGSTIN").val().substring(0, 2);

          if($("#txtGSTIN").val() != "") {
            if($("#radIGST").val() != "1") {
              if(lclGSTValue != "29") {
                  alert("Please Select IGST TAB");
                  $("#txtParticular").val('');
                  $("#txtHSN").val('');
                
              }
            }
          }

          // alert(lclValue);

          if(lclValue == 0) {
            if($("#txtGSTIN").val() == "") {
              if($("#radIGST").val() != "1") {
                if(lclGSTValue != "29") {

                var lclConfirm = confirm('The selected Customer Dont have GSTIN Number, Are you sure, you want to continue?');
                  if(!lclConfirm) {
                    $("#txtParticular").val('');
                    $("#txtHSN").val('');
                  } else {
                    lclValue = 1;
                  }
                  
                }
              }
            }
          }
      });

      $("#btn_add").click(function() {

        if($("#txtSaleBillNo").val() == "") {
          alert("Please Enter Sale Bill No");
          $("#txtSaleBillNo").focus();
          return false;
        }

        if($("#txtTotal").val() == "0.00"){
           alert("Please Enter some Product");
           // $("#txtTotal").focus();
           return false;
        }

        $("#btn_add").prop('disabled', true);
        $("#btn_add").html('Please wait saving');
        ajaxAction('add');
    
      });

      $("#txtSearch").keydown(function(e) {
        if(e.keyCode == 13) {
          debitData();
        }
      });

      $("#newBill").click(function() {
          
          if($("#txtTotal").val() != "0.00" && $("#txtSearch").val() == "") {
            alert("Please delete the Product From the Table and then Proceed!!!");
            return false;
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
        Debit
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Debit</li>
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

          <input type="hidden" name="selProduct1" id="selProduct1">
          <input type="hidden" name="txtHSN1" id="txtHSN1">
          <input type="hidden" name="txtQTY1" id="txtQTY1">
          <input type="hidden" name="txtSqFt1" id="txtSqFt1">
          <input type="hidden" name="txtRate1" id="txtRate1">
          <input type="hidden" name="txtGST1" id="txtGST1">
          <input type="hidden" name="txtCGST1" id="txtCGST1">
          <input type="hidden" name="txtSGST1" id="txtSGST1">
          <input type="hidden" name="txtIGST1" id="txtIGST1">
          <input type="hidden" name="txtAmount1" id="txtAmount1">

            <div class="row">
              <div class="col-sm-12">
                  <button type="button" id="newBill" class="btn btn-primary"> New Bill</button>
              </div>
            </div>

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

                    <div class="form-group col-sm-2 search-box2">
                      <label style="color: green;">Sale Bill Number : *</label>
                      <input type="text" name="txtSaleBillNo" id="txtSaleBillNo" class="" placeholder="Sale Bill Number *" title="Sale Bill Number *">
                    </div>

                    <div class="form-group col-sm-2">
                      <label class="form-label">Customer Name:*</label>
                      <input type="text" class="" name="txtCusName" id="txtCusName" maxlength="25">
                    </div>

                    <div class="form-group col-sm-2">
                      <label class="form-label">GSTIN:</label>
                      <input type="text" class="" name="txtGSTIN" id="txtGSTIN" maxlength="15" onkeypress="return isAlphaNumeric(event);" onkeyup="toUpperCaseLet();">
                    </div>

                    <div class="form-group col-sm-2" style="top: 22px;">
                       <button type="button" class="" onclick="disEna1();" style="width: 100%;">Enable Search</button>
                    </div>

                    <div class="form-group col-sm-2 search-box">
                      <label>Search bill number:</label>
                      <input type="text" class="" name="txtSearch" id="txtSearch" placeholder="search bill number" readonly>
                    </div>

                    <div class="form-group col-sm-2 search-box5">
                      <label>Mobile No: * </label>
                      <input type="text" class="" name="txtMobile" id="txtMobile" onkeypress="return isNumber(event);" maxlength="10" readonly>
                      <input type="hidden" class="" name="txtMobile1" id="txtMobile1">
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Date:*</label>
                      <input type="text" class="" name="txtSaleDate" id="txtSaleDate" value="<?php echo date("Y-m-d");?>">
                    </div>

                    <div class="form-group col-sm-2" style="display: none;">
                      <label id="invoice-no">Invoice No.</label>
                      <input type="text" class="" name="txtUniqueNo" id="txtUniqueNo" value="" readonly>
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Address:*</label>
                      <input type="text" class="" name="txtAddress" id="txtAddress" maxlength="48">
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Transporter Name:</label>
                      <input type="text" class="" name="txtTransporterName" id="txtTransporterName" maxlength="25">
                    </div>

                    <div class="form-group col-sm-2">
                      <label>Transporter Vehicle Number:</label>
                      <input type="text" class="" name="txtTransporterVehicleNo" id="txtTransporterVehicleNo" maxlength="20">
                    </div>

                    <div class="form-group search-box3" style="display: none;">
                      <input type="text" id="txtProductQty">
                    </div>

                    <div class="form-group search-box4" style="display: none;">
                      <input type="text" id="txtProductQtyAdd">
                    </div>
                  </div>

                  <b><hr style="border: 1px solid black; width: 98%;"></b>

                    <div class="row">
                      <div class="col-sm-12">
                        <!-- <div class="col-sm-6"> -->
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
                                <label class="control-label">HSN/SAC:</label>
                                <input type="text" class="" id="txtHSN" name="txtHSN" title="HSN" onkeypress="return RestrictCommaSemicolon(event);">
                          </div>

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
                            <label>Amount:</label>
                            <input type="text" class="" name="txtAmount" id="txtAmount" value="0.00" disabled>
                          </div>

                          <div class="form-group col-sm-2">

                             <button type="button" id="add" class="" onclick="tableAdd1();" style="position: relative; top: 22px; width: 100%;" onkeydown="tableAdd1();"><span class="glyphicon glyphicon-plus"></span>Add</button> 
                          </div>

                          <div class="form-group col-sm-2">
                            <label>Pay to Customer:</label>
                            <input type="text" name="txtPaidAmount" id="txtPaidAmount" class="" onkeypress="return isNumber(event);" readonly>
                          </div>

                          <div class="form-group col-sm-2">
                            <label>Total Previous Balance:</label>
                            <input type="text" name="txtPreviousBalance" id="txtPreviousBalance" class="" readonly value="0">
                          </div>
                          <input type="hidden" id="txtPreviousBalance1">

                          <div class="form-group col-sm-2">
                            <label>Total Balance:</label>
                            <input type="text" name="txtTotalBalance" id="txtTotalBalance" class="" value="0" readonly>
                          </div>

                          <div class="form-group col-sm-2" style="display: none;">
                            <label>Round Off:</label>
                            <input type="text" class="" name="txtRoundOff" id="txtRoundOff" value="0.00">
                          </div>
                        <!-- </div> -->

                        <div style="display: none;">
                          <input type="text" id="getCusDetailsFromSaleNo" url="{{ url('/get_cus_details_from_sale_no/post/debit') }}">
                          <input type="text" id="getPaymentHistory" url="{{ url('/search_payment_history/post/debit') }}">
                          <input type="text" id="insertPostDebit" url="{{ url('/insert/post/debit') }}">
                          <input type="text" id="getProductHSN" url="{{ url('/get_product_hsn/post/debit') }}">
                          <input type="text" id="getDebitData" url="{{ url('/get_debit_data/post/debit') }}">
                          <input type="text" id="getDebitTable" url="{{ url('/get_debit_table/post/debit') }}">
                          <input type="text" id="insertGetProduct" url="{{ url('/insert_product/post/debit') }}">
                          <input type="text" id="getProduct" url="{{ url('/get_product/post/debit') }}">
                          <input type="text" id="removeProductQTY" url="{{ url('/remove_product_qty/post/debit') }}">
                          <input type="text" id="checkProductQTY" url="{{ url('/check_product_qty/post/debit') }}">
                          <input type="text" id="removeProductQTYEditUpdate" url="{{ url('/remove_product_qty_edit_update/post/debit') }}">
                        </div>

                        <div id="table" class="col-sm-12 table-responsive formFieldWrap nonIGST" style="overflow:auto; max-height: 320px; height: 350px; top: 22px; background-color: #f5f5f5">
                          <table id="tabledata" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                               <thead>
                                   <tr>
                                      <th style="text-align: center;">select</th>
                                      <th style="text-align: center;">Sl.No</th>
                                      <th style="text-align: center;">Particulars</th>
                                      <th style="text-align: center;">HSN/SAC</th>
                                      <th style="text-align: center;">QTY</th>
                                      <th style="text-align: center;">sqft/sqmt</th>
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

                          <div id="table" class="col-sm-6 table-responsive formFieldWrap IGST" style="overflow:auto; max-height: 320px; height: 350px; top: 22px; background-color: #f5f5f5">
                              <table id="tabledataIGST" width="1000" style="font-family: arial; text-align: center;  border-collapse: collapse; border: 0.1px solid black;">
                               <thead>
                                   <tr>
                                      <th style="text-align: center;">select</th>
                                      <th style="text-align: center;">Sl.No</th>
                                      <th style="text-align: center;">Particulars</th>
                                      <th style="text-align: center;">HSN/SAC</th>
                                      <th style="text-align: center;">QTY</th>
                                      <th style="text-align: center;">sqft/sqmt</th>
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
                <!-- </div> -->
            <!-- </div> -->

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
                  <!-- <button type="button" class="btn btn-primary" id="btnPrint" onclick="printData();" style="width: 15%;">Print</button> -->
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
                <input type="text" name="txtIGSTValue" id="txtIGSTValue" value="0.00">
              </div>


              <div class="form-group col-sm-6">
                  <label style="position: relative; margin-left: 310px;">SubTotal</label>
                  <input type="text" name="txtSubTotal" id="txtSubTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
              </div>

              <div class="CSGST">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 332px;">CGST</label>
                    <input type="text" name="txtCGST" id="txtCGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>

                <div class="form-group col-sm-6">
                  <label style="position: relative; margin-left: 332px;">SGST</label>
                  <input type="text" name="txtSGST" id="txtSGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              <div class="IGST" style="display: none;">
                <div class="form-group col-sm-6">
                    <label style="position: relative; margin-left: 335px;">IGST</label>
                    <input type="text" name="txtIGST" id="txtIGST" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
                </div>
              </div>

              <div class="form-group col-sm-6">      
                  <label style="position: relative; margin-left: 334px;">Total</label>
                  <input type="text" name="txtTotal" id="txtTotal" size="8" value="0.00" style="text-align: right; border: none; background-color: #8ab38282;" readonly>
              </div>
              <!-- onclick="txtWord.innerHTML = convert1(this.value);" -->

          </div>
        <!-- </div> -->
      </div>           

  </form>


<div style="display: none;">
  <table id="txtNameOfPage" border="1">

    <tr>
      <td id="tdPrintTable1" width="500">&nbsp;&nbsp;GSTIN : 29ABJFA7861K1ZT</td>
      <td id="tdtxtPrintTable1" width="200"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Head">&nbsp;Aastha Plywood</td>
      <td id="tdtxtPrintTable1Tax">TAX - INVOICE</td>
    </tr>

    <tr>
      <td id="tdPrintTable1Dealer">&nbsp;Dealers in : Plywood, Laminates, Particle Board & Hardware Items</td>
      <td id="tdtxtPrintTable1"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Add">&nbsp;Shop No. G-3, CTS No.8159, Plot No.618, Sector No.5, Shrinagar</td>
      <td id="tdtxtPrintTable1"></td>
    </tr>

    <tr>
      <td id="tdPrintTable1Add">&nbsp;M.M. Extn, Belagavi-16. E-mail : aasthaplywood2017@gmail.com</td>
      <td id="tdtxtPrintTable1">CASH / CREDIT</td>
    </tr>
  </table>

  <table id="printTable1" border="1">

    <tr>
      <td id="tdPrintTableName1" width="400">&nbsp;M/s. <input type="text" class="input-val1" id="txtPrintName" size="45"></td>
      <td id="tdPrintDate" width="300">&nbsp;Date : <input type="text" class="input-val1" id="txtPrintDate" size="6"> <span style="color: black; width: 50%;">||</span> &nbsp;DEBIT No : <input type="text" class="input-val1" id="txtPrintInvoice" size="6"></td>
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
    
  </table>

    <table id="printTable2" border="1">

      <tr id="trPrintTable2">
        <th width="15" id="printHead">slno</th>
        <th width="355" id="">PARTICULARS</th>
        <th width="65" id="printHead">HSN /ACS</th>
        <th width="30" id="printHead">QTY</th>
        <th width="75" id="printHead"> Sqft/Sqmt</th>
        <th width="60" id="printHead">Rate</th>
        <th width="90" id="printHead1">Amount</th>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint1" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint1" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint1" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint1" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint1" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint1" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint1" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint2" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint2" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint2" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint2" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint2" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint2" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint2" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint3" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint3" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint3" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint3" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint3" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint3" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint3" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint4" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint4" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint4" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint4" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint4" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint4" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint4" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint5" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint5" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint5" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint5" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint5" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint5" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint5" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint6" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint6" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint6" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint6" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint6" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint6" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint6" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint7" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint7" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint7" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint7" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint7" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint7" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint7" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint8" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint8" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint8" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint8" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint8" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint8" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint8" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint9" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint9" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint9" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint9" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint9" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint9" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint9" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint10" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint10" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint10" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint10" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint10" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint10" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint10" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint11" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint11" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint11" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint11" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint11" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint11" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint11" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint12" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint12" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint12" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint12" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint12" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint12" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint12" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint13" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint13" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint13" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint13" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint13" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint13" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint13" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint14" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint14" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint14" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint14" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint14" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint14" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint14" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint15" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint15" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint15" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint15" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint15" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint15" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint15" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint16" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint16" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint16" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint16" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint16" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint16" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint16" size="14"></td>
      </tr>

      <tr>
        <td id="tdPrintTableSlno2"><input type="text" class="input-val" id="txtslnoPrint17" size="3"></td>
        <td id="tdPrintTablePart2"><input type="text" class="input-val3" id="txtPartPrint17" size="62"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint17" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint17" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint17" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint17" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val-total" id="txtAmountPrint17" size="14"></td>
      </tr>

      <!-- <tr>
        <td id="tdPrintTablePart2"><input type="text" class="input-val" id="txtPartPrint18" size="54"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint18" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint18" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint18" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint18" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val" id="txtAmountPrint18" size="11"></td>
      </tr> -->

      <!-- <tr>
        <td id="tdPrintTablePart2"><input type="text" class="input-val" id="txtPartPrint19" size="54"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint19" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint19" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint19" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint19" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val" id="txtAmountPrint19" size="11"></td>
      </tr>

      <tr>
        <td id="tdPrintTablePart2"><input type="text" class="input-val" id="txtPartPrint20" size="54"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint20" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint20" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint20" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint20" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val" id="txtAmountPrint20" size="11"></td>
      </tr> -->

    <!--   <tr>
        <td id="tdPrintTablePart2"><input type="text" class="input-val" id="txtPartPrint21" size="54"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint21" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint21" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint21" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint21" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val" id="txtAmountPrint21" size="11"></td>
      </tr>

      <tr>
        <td id="tdPrintTablePart2"><input type="text" class="input-val" id="txtPartPrint22" size="54"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint22" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint22" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint22" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint22" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val" id="txtAmountPrint22" size="11"></td>
      </tr>

      <tr>
        <td id="tdPrintTablePart2"><input type="text" class="input-val" id="txtPartPrint23" size="54"></td>
        <td id="tdPrintTableHSN2"><input type="text" class="input-val" id="txtHSNPrint23" size="8"></td>
        <td id="tdPrintTableQTY2"><input type="text" class="input-val" id="txtQTYPrint23" size="3"></td>
        <td id="tdPrintTableSqft2"><input type="text" class="input-val" id="txtSqftPrint23" size="5"></td>
        <td id="tdPrintTableRate2"><input type="text" class="input-val" id="txtRatePrint23" size="5"></td>
        <td id="tdPrintTableAmount2"><input type="text" class="input-val" id="txtAmountPrint23" size="11"></td>
      </tr> -->


    </table>

          <table id="printTable3">
            <tr id="trPrintTable3">
              <td width="120">&nbsp;GST TAX</td>
              <td width="120">&nbsp;GST TAX</td>
              <td width="120">&nbsp;GST TAX</td>
              <td width="163" id="td1printTable3"><span id="txtTotal">&nbsp;TOTAL</span></td>
              <td width="177"><input type="text" id="txtPrintTotal" class="input-val2" size="18"></td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;Add : SGST</td>
              <td><input type="text" id="txtPrintSGST" class="input-val2" size="18"></td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;Add : CGST</td>
              <td><input type="text" id="txtPrintCGST" class="input-val2" size="18"></td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;Add : IGST</td>
              <td><input type="text" id="txtPrintIGST" class="input-val2" size="18"></td>

            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;Round off</td>
              <td><input type="text" id="txtPrintRoundOff" class="input-val2" size="18"></td>
            </tr>

            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;GRAND TOTAL</td>
              <td><input type="text" id="txtPrintGrandTotal" class="input-val2" size="18"></td>
            </tr>

          </table>

        <table id="printTable6" border="1">
          <tr>
            <td id="td2printTable4" width="700">&nbsp;Rs in words : <input type="text" id="txtPrintRsWords" class="input-val1" size="80"></td>
          </tr>
        </table>
        <table id="printTable4">
            <tr>
              <td id="td1printTable4" width="700">RTGS/NEFT Details<br>Bank : Yes Bank<br>Branch : Club Road, Belgaum<br>A/C No : 054761900000190<br>IFSC Code : YESB0000547</td>
              
              
            </tr>
          </table>

          <table id="printTable5">
            <tr>
              <td id="td1printTable5" width="300">Goods once sold will not be taken back or exchanged We are not Responsible for breakage or damage in transit 14% interest will be charged if Payment is not made  within 7 days from that date of billing. No guarantee or waranty for above materials  Subject to Belagavi Jurisdiction.<br> E.&.O.E.</td>
              <td id="td2printTable5" width="200"><span id="spanReceive">Receiver`s Signature</span></td>
              <td id="td3printTable5" width="200"> <span id="spanName">For <b>Aastha Plywood</b></span><br><span id="spanAuth"> Authorised Signatory</span></td>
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
