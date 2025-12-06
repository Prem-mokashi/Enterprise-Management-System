<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title>LIFT MANAGEMENT | MODERNISATION</title>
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
    <script src="{{ URL::asset('/js/jsModernisation.js') }}"></script>
    <script src="{{ URL::asset('/js/appKey.js')}}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>
    <style type="text/css">
        #td1Table3, #td1Table5  {
          border: 0.1px solid;
        }

        #txtSubject, #txtBody1, #txtBody2 {
          resize: none;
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

                      if($("#txtToCustomerName").val() == "Mr/Ms: ") {
                        alert("Please Enter Customer Name");
                        $("#txtToCustomerName").focus();
                        return false;
                      }

                      if($("#txtToArea").val() == "") {
                        alert("Please Enter Area");
                        $("#txtToArea").focus();
                        return false;
                      }

                      if($("#txtToCity").val() == "") {
                        alert("Please Enter City");
                        $("#txtToCity").focus();
                        return false;
                      }

                      if($("#txtNameofBuilding").val() == "") {
                        alert("Please Enter Name of Building");
                        $("#txtNameofBuilding").focus();
                        return false;
                      }
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({
                      $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4, #printTable5, #printTable6, #printTable7, #printTable8").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('utility/css/modernisation.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "QUOTATION",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });

                });
            
            $("#btn_save").click(function() {

                ajaxAction("add");
            });

            $("#btn_confirm").click(function() {
                ajaxConfirm("confirm");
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

            $("#txtSubject").keyup(function() {
              var lclSub = $("#txtSubject").val();
              var lclSearch = lclSub.search("Manual");

              if(lclSearch != -1) {
                  $("#txtTypeOfLift").val("Manual");
                  $("#txtTypeOfLiftPrint1").val("Manual Lift");

              }

              var lclSearch1 = lclSub.search("Auto");

              if(lclSearch1 != -1) {
                $("#txtTypeOfLift").val("Auto");
                $("#txtTypeOfLiftPrint1").val("Auto Lift");
              }

              var lclSearchStops = lclSub.search("B,G");

              if(lclSearchStops != -1) {
                  var lclBG  = lclSub.slice(lclSub.indexOf('', lclSearchStops-1));
                  var lclBGValue = lclBG.split(" ")[1];
                  $("#txtNoOfFloors").val("0" + lclBGValue.split(",").length);
                  $("#txtTravels").val(lclBGValue.split(","));
                  return false;
              }

              var lclSearchPG = lclSub.search("P,G");

              if(lclSearchPG != -1) {
                  var lclPG = lclSub.slice(lclSub.indexOf('', lclSearchPG-1));
                  var lclPGValue = lclPG.split(" ")[1];
                  $("#txtNoOfFloors").val("0" + lclPGValue.split(",").length);
                  $("#txtTravels").val(lclPGValue.split(","));
                  return false;
              }

              var lclSearchG = lclSub.search("G,");
              if(lclSearchG != -1) {
                var lclG = lclSub.slice(lclSub.indexOf('', lclSearchG-1));
                var lclGValue = lclG.split(" ")[1];
                $("#txtNoOfFloors").val("0" + lclGValue.split(",").length);
                $("#txtTravels").val(lclGValue.split(","));
                return false;

              }

              var lclSearchP = lclSub.search("P,");
              if(lclSearchP != -1) {
                var lclP = lclSub.slice(lclSub.indexOf('', lclSearchP-1));
                var lclPValue = lclP.split(" ")[1];
                $("#txtNoOfFloors").val("0" + lclPValue.split(",").length);
                $("#txtTravels").val(lclPValue.split(","));
                return false;

              }

              var lclSearchB = lclSub.search("B,");
              if(lclSearchB != -1) {
                var lclB = lclSub.slice(lclSub.indexOf('', lclSearchB-1));
                var lclBValue = lclB.split(" ")[1];
                $("#txtNoOfFloors").val("0" + lclBValue.split(",").length);
                $("#txtTravels").val(lclBValue.split(","));
                return false;

              }
              
            });

            $("#txtToCity").keyup(function() {
              var lclCity = $("#txtToCity").val();
              $("#txtSubject").val("Sub : Vertical Transportation solution for your prestigious project at "+lclCity);
            });

          });

         function ajaxConfirm(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

                var formData = new FormData();

                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtModernNo", $("#txtModernNo").val());
                formData.append("txtToCustomerName", $("#txtToCustomerName").val());
                formData.append("txtToArea", $("#txtToArea").val());
                formData.append("txtToCity", $("#txtToCity").val());
                formData.append("txtSubject", $("#txtSubject").val());
                formData.append("txtNameofBuilding", $("#txtNameofBuilding").val());
                formData.append("txtNoOfLifts", $("#txtNoOfLifts").val());
                formData.append("txtTravels", $("#txtTravels").val());
                formData.append("txtTypeOfLift", $("#txtTypeOfLift").val());
                formData.append("txtNoOfFloors", $("#txtNoOfFloors").val());
                formData.append("txtSubTotal", $("#txtSubTotal").val());
                formData.append("txtGSTValue", $("#txtGSTValue").val());
                formData.append("txtGrandTotal", $("#txtGrandTotal").val());

                // table Values
                formData.append("txtPerticulars1", $("#txtPerticulars1").val());
                formData.append("txtQty1", $("#txtQty1").val());
                formData.append("txtPrice1", $("#txtPrice1").val());
                formData.append("txtAmount1", $("#txtAmount1").val());

               $.ajax({
                  url: "{{ url('/confirm/post/modernisation') }}",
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



         function ajaxAction(action) {

            if(action == "add") {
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

                      if($("#txtToCustomerName").val() == "Mr/Ms: ") {
                        alert("Please Enter Customer Name");
                        $("#txtToCustomerName").focus();
                        return false;
                      }

                      if($("#txtToArea").val() == "") {
                        alert("Please Enter Area");
                        $("#txtToArea").focus();
                        return false;
                      }

                      if($("#txtToCity").val() == "") {
                        alert("Please Enter City");
                        $("#txtToCity").focus();
                        return false;
                      }

                      if($("#txtNameofBuilding").val() == "") {
                        alert("Please Enter Name of Building");
                        $("#txtNameofBuilding").focus();
                        return false;
                      }

                var formData = new FormData();

                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtModernNo", $("#txtModernNo").val());
                formData.append("txtToCustomerName", $("#txtToCustomerName").val());
                formData.append("txtToArea", $("#txtToArea").val());
                formData.append("txtToCity", $("#txtToCity").val());
                formData.append("txtSubject", $("#txtSubject").val());
                formData.append("txtNameofBuilding", $("#txtNameofBuilding").val());
                formData.append("txtNoOfLifts", $("#txtNoOfLifts").val());
                formData.append("txtTravels", $("#txtTravels").val());
                formData.append("txtTypeOfLift", $("#txtTypeOfLift").val());
                formData.append("txtNoOfFloors", $("#txtNoOfFloors").val());
                formData.append("txtSubTotal", $("#txtSubTotal").val());
                formData.append("txtGSTValue", $("#txtGSTValue").val());
                formData.append("txtGrandTotal", $("#txtGrandTotal").val());

                // table Values
                formData.append("txtPerticulars1", $("#txtPerticulars1").val());
                formData.append("txtQty1", $("#txtQty1").val());
                formData.append("txtPrice1", $("#txtPrice1").val());
                formData.append("txtAmount1", $("#txtAmount1").val());

               $.ajax({
                  url: "{{ url('/insert/post/modernisation') }}",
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
    @include('layouts.admin_nav')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">modernisation</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Modernization of Lift</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                
                        <form>
                          @csrf

                          <input type="hidden" name="txtPerticulars1" id="txtPerticulars1">
                          <input type="hidden" name="txtQty1" id="txtQty1">
                          <input type="hidden" name="txtPrice1" id="txtPrice1">
                          <input type="hidden" name="txtAmount1" id="txtAmount1">
                          <!-- </div> -->

                          <div class="form-group col-sm-3">
                            <label>Date : *</label>
                            <input type="date" name="txtDate" id="txtDate" class="form-control">
                          </div>

                          <!-- <div class="form-group col-sm-3"> -->
                            <!-- <label>Modernization No : *</label> -->
                            <input type="hidden" name="txtModernNo" id="txtModernNo" class="form-control" value="{{ $lclMDNo }}">
                          <!-- </div> -->

                          <div class="form-group col-sm-3">
                            <label>Search by Customer/Building Name</label>
                            <input type="text" name="txtSearchModern" id="txtSearchModern" class="form-control" list="cusName">
                            <datalist id="cusName">
                              @foreach($lclCustomerName as $cusName)
                                <option value="{{ $cusName->md_customer_name }}">{{ $cusName->md_customer_name }}</option>
                              @endforeach
                            </datalist>
                          </div>
                            
                          <div class="form-group col-sm-3">
                            <label>SEARCH</label>
                            <input type="button" id="btn_modern" value="Search" class="btn btn-default form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Customer Name: *</label>
                            <input type="text" name="txtToCustomerName" id="txtToCustomerName" class="form-control" value="Mr/Ms: ">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Area: *</label>
                            <input type="text" name="txtToArea" id="txtToArea" class="form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>City: *</label>
                            <input type="text" name="txtToCity" id="txtToCity" class="form-control">
                          </div>

                            
                          <div class="form-group col-sm-12">
                            <label>Subject : </label>
                            <textarea name="txtSubject" id="txtSubject" class="form-control" rows="6">Sub : Vertical Transportation solution for your prestigious project at </textarea>
                          </div>
                          <hr>

                          <div class="form-group col-sm-4">
                            <label>Name of Building: *</label>
                            <input type="text" name="txtNameofBuilding" id="txtNameofBuilding" class="form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Number of Lifts</label>
                            <input type="text" name="txtNoOfLifts" id="txtNoOfLifts" class="form-control">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Travels</label>
                            <input type="text" name="txtTravels" id="txtTravels" class="form-control">
                          </div>
                          <div class="form-group col-sm-5">
                            <label>Type of Lift</label>
                            <input type="text" name="txtTypeOfLift" id="txtTypeOfLift" class="form-control">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Number of Stops</label>
                            <input type="text" name="txtNoOfFloors" id="txtNoOfFloors" class="form-control">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Particular</label>
                            <input type="text" name="txtPerticulars" id="txtPerticulars" class="form-control" onkeypress="return RestrictCommaSemicolon(event);">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>QTY</label>
                            <input type="text" name="txtQty" id="txtQty" class="form-control" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Price</label>
                            <input type="text" name="txtPrice" id="txtPrice" class="form-control" onkeypress="return isNumber(event);">
                          </div>

                          <input type="hidden" name="txtSubTotal" id="txtSubTotal"><br>
                          <input type="hidden" name="txtGSTValue" id="txtGSTValue"><br>
                          <input type="hidden" name="txtGrandTotal" id="txtGrandTotal">
                          <input type="hidden" name="txtAmount" id="txtAmount">

                          <div class="form-group col-sm-2">
                            <button type="button" id="add" class="btn" onclick="tableAdd();" style="position: relative; top: 24px; right: 9px;" onkeydown="tableAdd();"><span class="glyphicon glyphicon-plus"></span>Add</button> 
                          </div>

                          <div id="table" class="col-sm-12 table-responsive formFieldWrap" style="overflow:auto; max-height:185px; height: 350px; top: 22px; background-color: #f5f5f5">
                            <table id="tabledata" width="1000" style="font-family: arial; text-align: center; border-collapse: collapse; border: 0.1px solid black;">
                                 <thead>
                                     <tr>
                                        <th style="text-align: center;"></th>
                                        <th style="text-align: center;">Sl.No</th>
                                        <th style="text-align: center;">Particulers</th>
                                        <th style="text-align: center;">Quantity</th>
                                        <th style="text-align: center;">Price</th>
                                        <th style="text-align: center;">Amount</th>
                                     </tr>
                                     </thead>
                                   <tbody>
                                 </tbody>
                               </table>
                          </div>
                          <br><br>
                          <input type="hidden" id="modernFetchDetails" url="{{ url('/searchModern/post/modernisation') }}">
                          <input type="hidden" id="modernFetchTableDetails" url="{{ url('/searchModernTable/post/modernisation') }}">

                          <div class="col-sm-12" style="position: relative; top: 0px;">
                            <button type="button" id="btn_save" class="btn btn-primary" onclick="save();">Save Modernization</button>
                            <!-- <button type="button" id="btn_confirm" class="btn btn-danger" onclick="save();">Confrim</button> -->
                            <button type="button" class="delete-row btn btn-default">Delete</button>
                            <button type="button" class="edit-row btn btn-default">Edit</button>
                            <button type="button" class="edit-row btn btn-default" id="btnPrint" onclick="printModern();">Print Modernization</button>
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

                    <td id="td1Table1">
                      Date : <input type="text" id="txtDatePrint" size="15">
                    </td>
                  </tr>

                </table>

                <table id="printTable1">
                  <tr>
                    <td id="tdTable1">To,</td>
                  </tr>

                  <tr>
                    <td id="td2Table1"><input type="text" id="txtCusNamePrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="td2Table1"><input type="text" id="txtAreaPrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="td2Table1"><input type="text" id="txtCityPrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="tdDearSir">Dear Sir,</td>
                  </tr>

                  <tr>
                    <td><textarea id="txtSubPrint" rows="4"></textarea></td>
                  </tr>

                  <tr>
                    <td id="td4Table1">This has a reference to your enquiry for modernisation of your existing <input type="text" id="txtTypeOfLiftPrint1" size="20"></td>
                  </tr>

                  <tr>
                    <td id="td5Table1">Name of the Building : <input type="text" id="txtNameofBuildingPrint" size="60"></td>
                  </tr>

                  <tr>
                    <td id="td5Table1">No/s. Of Lifts &emsp;&emsp;&emsp;&nbsp;&nbsp; : <input type="text" id="txtNoOfLiftsPrint" size="60"></td>
                  </tr>

                  <tr>
                    <td id="td5Table1">Type of Lifts &emsp;&emsp;&emsp;&nbsp;&nbsp;&nbsp; : <input type="text" id="txtTypeOfLiftPrint" size="60"></td>
                  </tr>

                  <tr>
                    <td id="td6Table1">No. Of Floors &emsp;&emsp;&emsp;&nbsp; : <input type="text" id="txtNoOfFloorsPrint" size="60"></td>
                  </tr>

                </table>

                <table id="printTable5">
                  <tr>
                    <th id="td1Table5">Sl No.</th>
                    <th id="td1Table5">Particulers</th>
                    <th id="td1Table5">Quantity</th>
                    <th id="td1Table5">Price</th>
                    <th id="td1Table5">Amount</th>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint1" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint1" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint1" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint1" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint1" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint2" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint2" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint2" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint2" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint2" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint3" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint3" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint3" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint3" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint3" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint4" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint4" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint4" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint4" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint4" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint5" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint5" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint5" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint5" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint5" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint6" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint6" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint6" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint6" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint6" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint7" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint7" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint7" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint7" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint7" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint8" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint8" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint8" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint8" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint8" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint9" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint9" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint9" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint9" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint9" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint10" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint10" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint10" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint10" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint10" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint11" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint11" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint11" class="table-text" size="4"></td>
                    <td id="td1Table5"><b>Sub Total</b></td>
                    <td id="td1Table5"><input type="text" id="txtSubTotalPrint" class="table-text1" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint12" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint12" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint12" class="table-text" size="4"></td>
                    <td id="td1Table5"><b>GST 18 %</b></td>
                    <td id="td1Table5"><input type="text" id="txtGSTPrint" class="table-text1" size="12" value="Extra"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint13" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint13" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint13" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint13" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint13" class="table-text" size="12"></td>
                  </tr>

                  <tr>
                    <td id="td1Table5"><input type="text" id="txtSlNoPrint14" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPerticularsPrint14" class="table-text" size="45"></td>
                    <td id="td1Table5"><input type="text" id="txtQTYPrint14" class="table-text" size="4"></td>
                    <td id="td1Table5"><input type="text" id="txtPricePrint14" class="table-text" size="10"></td>
                    <td id="td1Table5"><input type="text" id="txtAmountPrint14" class="table-text" size="12"></td>
                  </tr>

                </table>

                <table id="printTable6">
                  <tr>
                    <td id="td1Table4">Terms of Payment: 100% in advance.</td>
                  </tr>

                  <tr>
                    <td id="td2Table4">This offer when accepted by you and confirmed by our Authorized official shall constitute the entire contract between all prior representations and arrangements not incorporated herein are superseded and the contract.</td>
                  </tr>
                </table>

                <table id="printFooter">
                  <tr>
                    <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com &emsp;</td>
                    <td width="300"><i class="fa fa-envelope-o"></i> &emsp;info@infysky.com &emsp; &emsp;</td>
                    <td width="300"><i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                  </tr>
                </table>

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

              <table id="printTable7">
                <tr>
                  <td id="td1Table7"><b>Order confirmation and Accepted: </b></td>
                </tr>
              </table>

              <table id="printTable8">
                <tr>
                  <td id="tdPrintTable14Border1" width="400">For and on Behalf of:</td>
                  <td id="tdPrintTable14Border1" width="400">For and on behalf of <b>Infy SKY</b>:</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border2"></td>
                  <td id="tdPrintTable14Border2"><b>R/O 471, 1ST Floor, 2nd Main, 1st Cross</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border3"></td>
                  <td id="tdPrintTable14Border3"><b>Sadashiv Nagar Belagavi - 590001</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border4">&emsp;</td>
                  <td id="tdPrintTable14Border4">&emsp;</td>
                </tr>

                <!-- <tr>
                  <td id="tdPrintTable14Border5">&emsp;</td>
                  <td id="tdPrintTable14Border5">&emsp;</td>
                </tr> -->

                <tr>
                  <td id="tdPrintTable14Border6" width="400">Name:</td>
                  <td id="tdPrintTable14Border6" width="400">Name: <b>Infy SKY</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border7">&emsp;</td>
                  <td id="tdPrintTable14Border7">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border8">&emsp;</td>
                  <td id="tdPrintTable14Border8">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border9" width="400">Signature/Date: </td>
                  <td id="tdPrintTable14Border9" width="400">Signature/Date: </td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border10">&emsp;</td>
                  <td id="tdPrintTable14Border10">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border11">&emsp;</td>
                  <td id="tdPrintTable14Border11">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border12" width="400">Designation/ Title:</td>
                  <td id="tdPrintTable14Border12" width="400">Designation/ Title:</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border13">&emsp;</td>
                  <td id="tdPrintTable14Border13">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border14">&emsp;</td>
                  <td id="tdPrintTable14Border14">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border15" width="400">Address Stamp/Seal:</td>
                  <td id="tdPrintTable14Border15" width="400">Address Stamp/Seal:</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border16">&emsp;</td>
                  <td id="tdPrintTable14Border16">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border17">&emsp;</td>
                  <td id="tdPrintTable14Border17">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border18">&emsp;</td>
                  <td id="tdPrintTable14Border18">&emsp;</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border19">&emsp;</td>
                  <td id="tdPrintTable14Border19">&emsp;</td>
                </tr>

              </table>

                <table id="printTable4">

                  <tr>
                    <td id="td6Table4"></td>
                  </tr>

                  <tr>
                    <td id="td3Table4">Thanking You</td>
                  </tr>

                  <tr>
                    <td id="td4Table4"><b>Infy SKY</b></td>
                  </tr>


                  <tr>
                    <td id="td5Table4"><b>Contact Numbers:</b> +91 960 651 9201/ +91 973 903 9737</td>
                  </tr>
                </table>

                <table id="printFooter">
                  <tr>
                    <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com &emsp;</td>
                    <td width="300"><i class="fa fa-envelope-o"></i> &emsp;info@infysky.com &emsp; &emsp;</td>
                    <td width="300"><i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                  </tr>
                </table>


            </div>
              
</body>

</html>