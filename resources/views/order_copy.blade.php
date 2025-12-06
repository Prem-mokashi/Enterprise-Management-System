<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title>LIFT MANAGEMENT | ORDER COPY</title>
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
      
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

    <!-- DataTables -->
    <!-- <link rel="stylesheet" href="utility/plugins/datatables/dataTables.bootstrap.css"> -->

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
    <script src="{{ URL::asset('/js/jsOrdercopy.js') }}"></script>
    <script src="{{ URL::asset('/js/appKey.js')}}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>
    <style type="text/css">
        #tdPrintTable4Border, #tdPrintTable7Border, #tdPrintTable10Border, #tdPrintTable12Border, #tdPrintTable14Border, #tdPrintTable8Border  {
          border: 0.1px solid;
        }


        #tdPrintTable14Border1, #tdPrintTable14Border6, #tdPrintTable14Border12, #tdPrintTable14Border15 {
          border: 0.1px solid;
        }

        #tdPrintTable14Border1, #tdPrintTable14Border6, #tdPrintTable14Border12, #tdPrintTable14Border15 {
          border-bottom: hidden;
        }

        #tdPrintTable14Border2, #tdPrintTable14Border3, #tdPrintTable14Border4, #tdPrintTable14Border7, #tdPrintTable14Border9, #tdPrintTable14Border10, #tdPrintTable14Border11, #tdPrintTable14Border13, #tdPrintTable14Border14, #tdPrintTable14Border16, #tdPrintTable14Border17, #tdPrintTable14Border18, #tdPrintTable14Border15 {
          border-left: 0.1px solid;
          border-right: 0.1px solid;

        }

        #tdPrintTable14Border5, #tdPrintTable14Border8, #tdPrintTable14Border19 {
          border-bottom: 0.1px solid;
          border-left: 0.1px solid;
          border-right: 0.1px solid;
        }

        #printTable8 {
          border-top: hidden;
        }

        #txtSubject, #txtBody1, #txtBody2 {
          resize: none;
        }

    </style>

        <script type="text/javascript">
         $(document).ready(function() {

          // print code starts

           // $(document).on("click", "#btnPrint", function (e) {
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({
                    //   $("#printHeader, #printFooter, #printTable1, #printTable2").printThis({
                    //     debug: false,               // show the iframe for debugging
                    //     importCSS: true,            // import page CSS
                    //     importStyle: true,          // import style tags
                    //     printContainer: true,       // grab outer container as well as the contents of the selector
                    //     loadCSS:"{{ URL::asset('utility/css/ordercopy.css') }}", // path to additional css file - use an array [] for multiple
                    //     pageTitle: "QUOTATION",   // add title to print page
                    //     removeInline: true,         // remove all inline styles from print elements
                    //     printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                    //     base: true,                
                    //     footer: "",                 // prefix to html
                    //     formValues: true            // preserve input/form values
                    // });

                // });
            
            $("#btn_save").click(function() {

                ajaxAction("add");
            });

            $("#btn_update").click(function() {

                ajaxUpdate();
            });

            $("#txtCheckQuotationNo").click(function() {
              $('#txtCheckOrderNo').prop('checked', false);
              $('#txtCheckQuotationNo').prop('checked', true);

            });

            $("#txtCheckOrderNo").click(function() {
              $('#txtCheckQuotationNo').prop('checked', false);
              $('#txtCheckOrderNo').prop('checked', true);

            });


            $("#btn_order_quotation").click(function() {

              if($("#txtSearchOrderQuotation").val() == "") {
                alert("Please Enter Quotation/Order Number");
                $("#txtSearchOrderQuotation").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();

              if($("#txtCheckOrderNo").prop("checked") == true) {
                // alert("Order Number Checked");
                var lclOrderNo = "infysky/" + $("#txtSearchOrderQuotation").val() + "/2019";
                // alert(lclOrderNo);
                formData.append("txtSearchOrderQuotation", lclOrderNo);
              $.ajax({
                  url: "{{ url('/searchOrderCopy/post/ordercopy') }}",
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    if(response == "20") {
                      alert("Order Copy Number is Not Present with us Please import Quotation");
                    } else {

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

                        for(var i = 0; i < lclJSON.length; i++) {
                        
                          $("#txtDated").val(lclJSON[i].oc_dated);
                          $("#txtDate").val(lclJSON[i].oc_date);
                          $("#txtToCustomerName").val(lclJSON[i].oc_customer_name);
                          $("#txtToArea").val(lclJSON[i].oc_area);
                          $("#txtToCity").val(lclJSON[i].oc_city);
                          $("#txtSubject").val(lclJSON[i].oc_sub);
                          $("#id").val(lclJSON[i].oc_id);
                          $("#txtQuotation").val(lclJSON[i].oc_quotation_no);

                          var lclSub = lclJSON[i].oc_order_no.split("/");
                          $("#txtOrderNo").val(lclSub[1]);
                          
                      }
                    }

                  }
              });

             } else {

              formData.append("txtSearchOrderQuotation", $("#txtSearchOrderQuotation").val());
               $.ajax({
                  url: "{{ url('/searchQuotation/post/ordercopy') }}",
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    if(response == "10") {
                      alert("Order Copy already generated for this Quotation Number");
                    } else {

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

                        for(var i = 0; i < lclJSON.length; i++) {
                        
                          $("#txtDated").val(lclJSON[i].qt_date);
                          $("#txtToCustomerName").val(lclJSON[i].qt_cus_name);
                          $("#txtToArea").val(lclJSON[i].qt_area);
                          $("#txtToCity").val(lclJSON[i].qt_city);
                          $("#txtSubject").val(lclJSON[i].qt_subject);
                          $("#txtQuotation").val(lclJSON[i].qt_quotation_no);
                          $("#txtTotalAmount").val(lclJSON[i].qt_total_price); 

                        }
                      }
                    }
                  });
                }
              });
            });


         function ajaxAction(action) {

                // alert("ADD QUERY");
               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               if($("#txtDate").val() == "") {
                  alert("Please Select Date");
                  $("#txtDate").focus();
                  return false;

               }

                var formData = new FormData();
                var lclOrderNoInsert = "infysky/" + $("#txtOrderNo").val() + "/2019";
                formData.append("orderNo", $("#txtOrderNo").val());
                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtDated", $("#txtDated").val());
                formData.append("txtQuotation", $("#txtQuotation").val());
                formData.append("txtOrderNo", lclOrderNoInsert);
                formData.append("txtToCustomerName", $("#txtToCustomerName").val());
                formData.append("txtToArea", $("#txtToArea").val());
                formData.append("txtToCity", $("#txtToCity").val());
                formData.append("txtSubject", $("#txtSubject").val());
                formData.append("txtBody1", $("#txtBody1").val());
                formData.append("txtBody2", $("#txtBody2").val());
                formData.append("txtTotalAmount", $("#txtTotalAmount").val());
                
                $.ajax({
                  url: "{{ url('/insert/post/ordercopy') }}",
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      // alert("Order Copy Saved Successfully");
                      alert(response);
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
    @if(Auth::user()->role === 1)

      @include('layouts.super_admin_nav')

    @elseif(Auth::user()->role === 2)

      @include('layouts.main_admin_nav')

    @elseif(Auth::user()->role === 3)

      @include('layouts.admin_nav')

    @elseif(Auth::user()->role === 4)

      @include('layouts.employee_hrms')

    @elseif(Auth::user()->role === 5)

      @include('layouts.employee_reg')

    @elseif(Auth::user()->role === 6)

      @include('layouts.employee_inventory')

    @endif

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Order Copy</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard<i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Order Copy</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <!-- <div class="col-sm-12" style="position: relative; right: 60px;"> -->
                    <!-- <div class="container"> -->
                      <!-- <div class="col-sm-12"> -->
                        <!-- <div class="col-sm-12"> -->
                          
                        <!-- </div> -->
                      <form>
                        @csrf
                      <div class="row">
                        <div class="form-group col-sm-2">
                          <label>Date : *</label>
                          <input type="date" name="txtDate" id="txtDate" class="form-control">
                        </div>

                        <div class="form-group col-sm-2">
                          <label>Dated : *</label>
                          <input type="text" name="txtDated" id="txtDated" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Search Quotation/Order Copy</label>
                          <input type="text" name="txtSearchOrderQuotation" id="txtSearchOrderQuotation" class="form-control" value="00">
                        </div>

                        <div class="form-group col-sm-3" style="position: relative; top: 30px;">
                         <label class="checkbox-inline"> Q.No </label><input type="checkbox" name="txtCheckQuotationNo" id="txtCheckQuotationNo">
                         <label class="checkbox-inline"> Order No </label><input type="checkbox" name="txtCheckOrderNo" id="txtCheckOrderNo">
                        </div>

                        <div class="form-group col-sm-2">
                          <label>SEARCH</label>
                          <input type="button" id="btn_order_quotation" value="Search" class="btn btn-default form-control">
                        </div>
                        
                      </div>
                      <div class="row">
                        <div class="form-group col-sm-2">
                          <label>Quotation Number</label>
                          <input type="text" name="txtQuotation" id="txtQuotation" class="form-control">
                        </div>

                        <div class="form-group col-sm-2">
                          <label>Order No</label>
                          <input type="text" name="txtOrderNo" id="txtOrderNo" class="form-control" value="{{ $lclLastID }}">
                        </div>
                        <input type="hidden" name="id" id="id">
                     
                        <div class="form-group col-sm-4">
                          <label>Customer Name</label>
                          <input type="text" name="txtToCustomerName" id="txtToCustomerName" class="form-control">
                        </div>

                        <div class="form-group col-sm-2">
                          <label>Area</label>
                          <input type="text" name="txtToArea" id="txtToArea" class="form-control">
                        </div>

                        <div class="form-group col-sm-2">
                          <label>City</label>
                          <input type="text" name="txtToCity" id="txtToCity" class="form-control">
                        </div>

                        <input type="hidden" name="txtTotalAmount" id="txtTotalAmount">
                          
                        <div class="form-group col-sm-12">
                          <label>Subject : </label>
                          <textarea name="txtSubject" id="txtSubject" class="form-control" rows="6">Sub : Vertical Transportation solution for your prestigious project at Belagavi (Basement + 2nd + 3rd MS imperforated door with RFID system Lift and Purchase order lift).  </textarea>
                        </div>

                        <div class="form-group col-sm-12">
                          <label>Body1 : </label>
                          <textarea name="txtBody1" id="txtBody1" class="form-control" rows="6">Dated 9 Aug, 2017 for Basement + 2nd + 3rd MS imperforated door ARD battery Backup System, Yasakava VVVF Drive,  MS cabin with good interior and ceiling. COP and LOP with RFID system </textarea>
                        </div>

                        <div class="form-group col-sm-12">
                          <label>Body2 : </label>
                          <textarea name="txtBody2" id="txtBody2" class="form-control" rows="6">Under reference with all terms and conditions contained has been accepted. An amount of Dated  9th, Aug 2017  as an advance amount taken. We are asked to execute this order within the stipulated time span specified in the quotation. With approval copy of HESCOM.</textarea>
                        </div>

                        <input type="hidden" id="cssOrderCopy" url="{{ URL::asset('utility/css/ordercopy.css') }}">

                        <div class="col-sm-6">
                          <button type="button" id="btn_save" class="btn btn-primary">Save</button>
                          <button type="button" class="edit-row btn btn-default" id="btnPrint" onclick="printOrderCopy();">Print</button>
                        </div>
                      </form>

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
                    <td width="400">+91 9606519201/ +91 9739039737/ +91 8861455599</td>
                    <td width="200"> Address: <br>
                        R/O 471, 1st Floor, 2nd main<br>
                        1st Cross, Sadashiv Nagar,<br>
                        Belagavi - 590001.
                    </td>
                  </tr>
                </table>

                <table id="printTable1">
                  <tr>
                    <td id="tdTable1">
                      Order No : <input type="text" id="txtOrderNoPrint" size="35">
                    </td>

                    <td id="tdTable1">
                      Date : <input type="text" id="txtDatePrint" size="15">
                    </td>
                  </tr>

                </table>

                <table id="printTable2">
                  <tr>
                    <td id="tdTable2">To,</td>
                  </tr>

                  <tr>
                    <td id="td2Table2"><input type="text" id="txtCusNamePrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="td2Table2"><input type="text" id="txtAreaPrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="td2Table2"><input type="text" id="txtCityPrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="td3Table2">Kind Attn:</td>
                  </tr>

                  <tr>
                    <td><textarea id="txtSubPrint" rows="5"></textarea></td>
                  </tr>

                  <tr>
                    <td><textarea id="txtBody1Print" rows="8"></textarea></td>
                  </tr>

                  <tr>
                    <td><textarea id="txtBody2Print" rows="8"></textarea></td>
                  </tr>

                  <tr>
                    <td id="thankingTd">Thanks and Regards</td>
                  </tr>

                  <tr>
                    <td id="customerSig">Customer Signature</td>
                  </tr>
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