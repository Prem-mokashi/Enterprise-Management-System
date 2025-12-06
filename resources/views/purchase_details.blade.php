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
  <title> BILL-LARAVEL | SALE DETAILS</title>
  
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
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>

  <style type="text/css">
    
    .pagination {
      display: none;
    }
  </style>
  
  <script type="text/javascript">

$( document ).ready(function() {

                $('#txtTransactionDate1').datepicker({
                    format: "dd-mm-yyyy",
                    autoclose : true
                }); 

                $('#txtTransactionDate2').datepicker({
                    format: "dd-mm-yyyy",
                    autoclose : true
                }); 

          $(document).on('keydown', 'input,select,button', function (ee) {
            if (ee.which == 13) {
                // ee.preventDefault();
                // Get all focusable elements on the page
                var $canfocus = $("#selProductName, #txtHSN, #txtQTY, #txtSqFt, #txtRate");

                var index = $canfocus.index(this) + 1;
                if (index >= $canfocus.length) index = 0;
                $canfocus.eq(index).focus();

               }
            });

        $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.pd_id + "\" data-pd_invoice_no=\"" + row.pd_invoice_no + "\" data-pd_date=\"" + row.pd_date + "\" data-pd_supplier=\"" + row.pd_supplier + "\" data-sd_cgst=\"" + row.pd_cgst + "\" data-pd_sgst=\"" + row.pd_sgst + "\" data-pd_igst=\"" + row.pd_igst + "\" data-pd_sub_total=\"" + row.pd_total + "\" data-pd_grand_total=\"" + row.pd_grand_total + "\" data-pd_pay_amount=\"" + row.pd_pay_amount + "\"><span style='color: red; font-weight: bold;'>PAY</span></button> " + 
                
                 "<button type=\"button\" class=\"btn btn-xs btn-default command-receive\" data-id=\"" + row.pd_id + "\" data-pd_invoice_no=\"" + row.pd_invoice_no + "\" data-pd_date=\"" + row.pd_date + "\" data-pd_supplier=\"" + row.pd_supplier + "\" data-sd_cgst=\"" + row.pd_cgst + "\" data-pd_sgst=\"" + row.pd_sgst + "\" data-pd_igst=\"" + row.pd_igst + "\" data-pd_sub_total=\"" + row.pd_total + "\" data-pd_grand_total=\"" + row.pd_grand_total + "\" data-pd_pay_amount=\"" + row.pd_pay_amount + "\"><span style='color: red; font-weight: bold;'>RECEIVE</span></button>";
               }
             }
           }).on("loaded.rs.jquery.bootgrid", function() {
              /* Executes after data is loaded and rendered */
              $(this).find(".command-edit").click(function (e) {
                  
                $('#edit_model').modal('show');
                // collect the data
                $('#edit_id').val($(this).data("row-id"));  // in case we're changing the key             
                $("#txtPaidAmt1").val('');
                $("#txtTransactionDate1").val('');
                $("#txtTransactionID1").val('');
                $("#txtPaidAmt1").focus();
                $("#txtBillNo1").val($(this).data("pd_invoice_no"));
                $("#txtSupplier1").val($(this).data("pd_supplier"));
                $("#tableOnTopName").html($(this).data("pd_supplier"));
                $("#txtPaidAmtPrevious").val($(this).data("pd_paid_amount"));               

              });

              $(".command-receive").click(function() {

               $('#payment_receive_model').modal('show');
                // collect the data
                $('#edit_id').val($(this).data("row-id"));  // in case we're changing the key             
                $("#txtPaidAmt2").val('');
                $("#txtTransactionDate2").val('');
                $("#txtTransactionID2").val('');
                $("#txtPaidAmt2").focus();
                $("#txtBillNo2").val($(this).data("pd_invoice_no"));
                $("#txtSupplier2").val($(this).data("pd_supplier"));
                $("#txtSupplier3").val($(this).data("pd_supplier"));
                $("#tableOnTopName").html($(this).data("pd_supplier"));
                $("#txtPaidAmtPrevious2").val($(this).data("pd_paid_amount"));
                  
            });

          });

            

   $("#btn_edit").click(function() {

        if($("#txtPaidAmt1").val() == '') {
            alert("Please Enter Paid Amount.");
            $("#txtPaidAmt1").focus();
            return false;
        }

        if($("#txtPaidAmt1").val() == '0') {
            alert("Please Don`t Enter Zero in Paid Amount.");
            $("#txtPaidAmt1").focus();
            return false;
        }

        if($("#txtTransactionDate1").val() == '') {
            alert("Please Select Transaction Date.");
            $("#txtTransactionDate1").focus();
            return false;
        }

        if($("#txtTransactionID1").val() == '') {
            alert("Please Enter Transaction ID.");
            $("#txtTransactionID1").focus();
            return false;
        }
        // $("#btn_edit").prop('readonly', true);
        ajaxAction('edit');
      });

      $("#btn-payment-history").click(function() {
        ajaxPaymentHistory();
      });

      $("#btn-payment-history1").click(function() {
        ajaxPaymentHistory1();
      });

      $("#btn_payment_receive").click(function() {

        if($("#txtPaidAmt2").val() == '') {
            alert("Please Enter Paid Amount.");
            $("#txtPaidAmt2").focus();
            return false;
        }

        if($("#txtPaidAmt2").val() == '0') {
            alert("Please Don`t Enter Zero in Paid Amount.");
            $("#txtPaidAmt2").focus();
            return false;
        }

         if($("#txtTransactionDate2").val() == '') {
            alert("Please Select Transaction Date.");
            $("#txtTransactionDate2").focus();
            return false;
        }

        if($("#txtTransactionID2").val() == '') {
            alert("Please Enter Transaction ID.");
            $("#txtTransactionID2").focus();
            return false;
        }

        $("#btn_payment_receive").prop('readonly', true);
          ajaxPaymentReceive();
        });
 });

  function ajaxAction(action) {

          var formData = new FormData();
          formData.append("txtPaidAmt1", $("#txtPaidAmt1").val());
          formData.append("txtBillNo1", $("#txtBillNo1").val());
          formData.append("txtSupplier1", $("#txtSupplier1").val());
          formData.append("txtTransactionDate1", $("#txtTransactionDate1").val());
          formData.append("txtTransactionID1", $("#txtTransactionID1").val());

          $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
          });

          $.ajax({
            type: "POST",  
            url: "{{ url('/insert_payment_history_pay/post/purchase_details') }}",
            data: formData,
            dataType: "json",
            processData: false,
            contentType: false, 
            success: function(response) {

              if(response == "1") {
                alert("Paid Amount Updated Successfully");
                $('#'+action+'_model').modal('hide');
                $("#dataRecord").bootgrid('reload');
              } else {
                var lclResponse = response.a.toString();
                alert("Please Check Amount is Exceeding the Total Amount to be Paid to customer and Total Balance is  " + lclResponse + "  Rupees");
                $("#txtPaidAmt1").focus();
              
              }
            }
          });
    }

    function ajaxPaymentReceive(action) {

          var formData = new FormData();
          formData.append("txtPaidAmt2", $("#txtPaidAmt2").val());
          formData.append("txtBillNo2", $("#txtBillNo2").val());
          formData.append("txtSupplier2", $("#txtSupplier2").val());
          formData.append("txtTransactionDate2", $("#txtTransactionDate2").val());
          formData.append("txtTransactionID2", $("#txtTransactionID2").val());

          $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
          });

          $.ajax({
            type: "POST",  
            url: "{{ url('/insert_payment_history_receive/post/purchase_details') }}",
            data: formData,
            dataType: "json",
            processData: false,
            contentType: false, 
            success: function(response) {

              $("#btn_payment_receive").prop('readonly', true);
              // alert(response);
              if(response == "1") {
                alert("Received Amount Updated Successfully");
                $('#payment_receive_model').modal('hide');
                $("#dataRecord").bootgrid('reload');
              } else {
                var lclResponse = response.a.toString();
                alert("Please Check Total Credit Amount, will come from Customer is Exceeding the total Entered Amount and Balance with Vendor is  " + lclResponse + "  Rupees");
                $("#txtPaidAmt1").focus();
              
              }
            }
          });
    }

     function ajaxPaymentHistory() {

          var formData = new FormData();
          formData.append("txtSupplier1", $("#txtSupplier1").val());

          $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
          });

          $.ajax({
            type: "POST",  
            url: "{{ url('/get_payment_history_receive/post/purchase_details') }}",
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
              if(lclJSON.length != 0) {
                
                $("#tablePaymentHistory tr:gt(0)").remove();
                for(var i = 0; i < lclJSON.length; i++) {
                  var lclIdentify = "";
                  if(lclJSON[i].pp_identify == '1') {
                         lclIdentify = "Purchase";
                  } else if(lclJSON[i].pp_identify == '2') {
                         lclIdentify = "Debit";
                  } else if(lclJSON[i].pp_identify == '3') {
                         lclIdentify = "Paid";
                  } else if(lclJSON[i].pp_identify == '4') {
                         lclIdentify = "Received";
                  } else {
                         lclIdentify = "Balance";
                  }
                  var j = i + 1;
                  var lclPPCreditAmt = lclJSON[i].pp_credit_amount;
                  var lclPPCredit = lclJSON[i].pp_credit == null ? "0" : lclJSON[i].pp_credit;
                  var lclBillNo = lclJSON[i].pp_bill_no == null ? "" : lclJSON[i].pp_bill_no;

                  $("#tablePaymentHistory").append("<tr><td>"+j+"</td><td>"+lclJSON[i].pp_date+"</td><td>"+lclIdentify+"</td><td>"+lclBillNo+"</td><td>"+lclJSON[i].pp_supplier_name+"</td><td>"+lclJSON[i].pp_transaction_id+"</td><td>"+lclJSON[i].pp_transaction_date+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_purchase_amount).toFixed(2)+"</td><td style='text-align: right;'>"+lclPPCreditAmt+"</td><td style='text-align: right;'>"+lclPPCredit+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_receive_history).toFixed(2)+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_pay_history).toFixed(2)+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_debit).toFixed(2)+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_total_balance).toFixed(2)+"</td><tr");
                }

                $("#payment_history").modal('show');

              } else {
                alert("No Result Found...");
              }
          }
        
      });
    }

    function ajaxPaymentHistory1() {
          
          var formData = new FormData();
          formData.append("txtSupplier1", $("#txtSupplier3").val());

          $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
          });

          $.ajax({
            type: "POST",  
            url: "{{ url('/get_payment_history_receive/post/purchase_details') }}",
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
              if(lclJSON.length != 0) {
                $("#tablePaymentHistory tr:gt(0)").remove();
                for(var i = 0; i < lclJSON.length; i++) {
                  var lclIdentify = "";
                  if(lclJSON[i].pp_identify == '1') {
                         lclIdentify = "Purchase";
                  } else if(lclJSON[i].pp_identify == '2') {
                         lclIdentify = "Debit";
                  } else if(lclJSON[i].pp_identify == '3') {
                         lclIdentify = "Paid";
                  } else if(lclJSON[i].pp_identify == '4') {
                         lclIdentify = "Received";
                  } else {
                         lclIdentify = "Balance";
                  }
                  var j = i + 1;
                  var lclPPCreditAmt = lclJSON[i].pp_credit_amount;
                  var lclPPCredit = lclJSON[i].pp_credit == null ? "0" : lclJSON[i].pp_credit;
                  var lclBillNo = lclJSON[i].pp_bill_no == null ? "" : lclJSON[i].pp_bill_no;

                  $("#tablePaymentHistory").append("<tr><td>"+j+"</td><td>"+lclJSON[i].pp_date+"</td><td>"+lclIdentify+"</td><td>"+lclBillNo+"</td><td>"+lclJSON[i].pp_supplier_name+"</td><td>"+lclJSON[i].pp_transaction_id+"</td><td>"+lclJSON[i].pp_transaction_date+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_purchase_amount).toFixed(2)+"</td><td style='text-align: right;'>"+lclPPCreditAmt+"</td><td style='text-align: right;'>"+(lclPPCredit)+"</td><td style='text-align: right;'>"+lclPPCredit+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_pay_history).toFixed(2)+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_debit).toFixed(2)+"</td><td style='text-align: right;'>"+parseFloat(lclJSON[i].pp_total_balance).toFixed(2)+"</td><tr");
                }

                $("#payment_history").modal('show');

              } else {
                alert("No Result Found...");
              }
          }
        
      });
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
        Purchase Details
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Purchase Details</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Purchase Details</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 
                    <div class="well clearfix table-responsive">
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="pd_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">id</th>
                              <th data-column-id="pd_invoice_no">Invoice No</th>
                              <th data-column-id="pd_date">Date</th>
                              <th data-column-id="pd_supplier">Supplier Name</th>
                              <th data-column-id="pd_cgst">CGST</th>
                              <th data-column-id="pd_sgst">SGST</th>
                              <th data-column-id="pd_igst">IGST</th>
                              <th data-column-id="pd_total">Sub Total</th>
                              <th data-column-id="pd_grand_total">Grand Total</th>
                              <th data-column-id="pd_pay_amount">Paid Amount</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>

                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->pd_id}}</td>
                                   <td>{{$details->pd_invoice_no}}</td>
                                   <td>{{$details->pd_date}}</td>
                                   <td>{{$details->pd_supplier}}</td>
                                   <td>{{$details->pd_cgst}}</td>
                                   <td>{{$details->pd_sgst}}</td>
                                   <td>{{$details->pd_igst}}</td>
                                   <td>{{$details->pd_total}}</td>
                                   <td>{{$details->pd_grand_total}}</td>
                                   <td>{{$details->pd_pay_amount}}</td>
                                   
                                </tr>
                                @endforeach
                             </tbody>
                   </table>
                 </div>
               </div>
            <!-- </div> -->
            <!-- /.box-body -->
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

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>

<div id="edit_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Paid Amount:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
        
                <div class="form-group">
                  <label>Paid by You: (Amount)*</label>
                  <input type="text" name="txtPaidAmt1" id="txtPaidAmt1" class="form-control" onkeypress="return isNumber(event);">
                  <input type="hidden" name="txtPaidAmtPrevious" id="txtPaidAmtPrevious" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group">
                  <label>Transaction Date * (dd-mm-yyyy)</label>
                  <input type="text" name="txtTransactionDate1" id="txtTransactionDate1" class="form-control">
                </div>

                <div class="form-group">
                  <label>Transaction ID *</label>
                  <input type="text" name="txtTransactionID1" id="txtTransactionID1" class="form-control">
                </div>

                <div class="form-group" style="display: none;">
                  <input type="text" name="txtSupplier1" id="txtSupplier1" class="form-control">
                  <input type="text" name="txtBillNo1" id="txtBillNo1">
                </div>

                <h4><b>PAYMENT HISTORY</b></h4>

                <button type="button" id="btn-payment-history" class="btn btn-danger">Payment History</button>
                <br>
                <br>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_edit" class="btn btn-primary">Pay</button>
                </div>
              </form>
          </div>
      </div>
   </div>
</div>

<div id="payment_receive_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Receive Paid Amount:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
        
                <div class="form-group">
                  <label>Paid by Vendor: (Amount)*</label>
                  <input type="text" name="txtPaidAmt2" id="txtPaidAmt2" class="form-control" onkeypress="return isNumber(event);">
                  <input type="hidden" name="txtPaidAmtPreviou2" id="txtPaidAmtPreviou2" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group">
                  <label>Transaction Date * (dd-mm-yyyy)</label>
                  <input type="text" name="txtTransactionDate2" id="txtTransactionDate2" class="form-control">
                </div>

                <div class="form-group">
                  <label>Transaction ID *</label>
                  <input type="text" name="txtTransactionID2" id="txtTransactionID2" class="form-control">
                </div>

                <div class="form-group" style="display: none;">
                  <input type="text" name="txtSupplier2" id="txtSupplier2" class="form-control">
                  <input type="text" name="txtBillNo2" id="txtBillNo2">
                </div>

                <div class="form-group" style="display: none;">
                  <input type="text" name="txtSupplier3" id="txtSupplier3" class="form-control">
                  <!-- <input type="text" name="txtBillNo1" id="txtBillNo1"> -->
                </div>

                <h4><b>PAYMENT HISTORY</b></h4>

                <button type="button" id="btn-payment-history1" class="btn btn-danger">Payment History</button>
                <br>
                <br>

                <!-- <h4><b>PAYMENT HISTORY</b></h4> -->

                <!-- <input type="button" id="btn-payment-history" class="btn btn-danger" value="Payment History"> -->
                <!-- <br> -->
                <!-- <br> -->

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_payment_receive" class="btn btn-primary">Receive</button>
                </div>
              </form>
          </div>
      </div>
   </div>
</div>

<div id="payment_history" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 100%;">
        <div class="modal-content" style="background-color: white;">
            <div class="modal-header">
                <button type="button" class="close btn btn-danger" data-dismiss="modal" aria-hidden="true" style="color: red; font-size: 70px; font-weight: bold;">&times;</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <h4 class="modal-title">Purchase Payment History:</h4>
            </div>
            <div class="modal-body">         

              <div>
                <h4>Vendor/Supplier Name <span id="tableOnTopName" style="color: red; font-weight: bold; font-size: 25px;"></span></h4>
              </div>

            <div id="table" class="table table-striped table-responsive" style="overflow:auto; max-height:600px;">
              <table id="tablePaymentHistory" border="1" style="border: 0.1px solid black; width: 100%;">
                <tr>
                  <th>slno</th>
                  <th>Date</th>
                  <th>Mode</th>
                  <th>Invoice No</th>
                  <th>Supplier Name</th>
                  <th>Transaction Date</th>
                  <th>Transaction ID</th>
                  <th style='text-align:right;'>Purchase Amount</th>
                  <th style='text-align:right;'>Credit Amount</th>
                  <th style='text-align:right;'>Balance Amount with Vendor</th>
                  <th style='text-align:right;'>Paid</th>
                  <th style='text-align:right;'>Payment Paid</th>
                  <th style='text-align:right;'>Payment Received</th>
                  <th style='text-align:right;'>Total Balance</th>
                </tr>
              </table>
            </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
          </div>
      </div>
   </div>
</div>

</body>
</html>
