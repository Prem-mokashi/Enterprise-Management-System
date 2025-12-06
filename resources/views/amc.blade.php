<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title>LIFT MANAGEMENT | AMC</title>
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
    <script src="{{ URL::asset('/js/jsAMC.js') }}"></script>
    <script src="{{ URL::asset('/js/appKey.js')}}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>
    <style type="text/css">
        #td1Table3  {
          border: 0.1px solid;
        }

        #txtSubject, #txtBody1, #txtBody2 {
          resize: none;
        }

    </style>

        <script type="text/javascript">
         $(document).ready(function() {

          // print code starts

           $(document).on("click", "#btnPrint", function (e) {
                   
                    // $("#supplier-info, #invoice-no, #txtUniqueNo, #delivery-note, #supplier-reference, #txtSupplierRef, #buyer, #buyer-label, #buyer-label, #txtCusName, #txtAddress, #txtGSTIN").printThis({

                      if($("#txtDate").val() == "") {
                        alert("Please Select Date");
                        $("#txtDate").focus();
                        return false;
                      }

                      if($("#txtToCustomerName").val() == "") {
                        alert("Please Enter Customer Name");
                        $("#txtToCustomerName").focus();
                        return false;
                      }

                      if($("#txtToMobileNo").val() == "") {
                        alert("Please Enter Mobile No");
                        $("#txtToMobileNo").focus();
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

                      $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('utility/css/amc.css') }}", // path to additional css file - use an array [] for multiple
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

            $("#txtTotalLifts").keyup(function() {
                var lclAMCValue = parseInt($("#txtAMCCharge").val() * $("#txtTotalLifts").val() * $("#txtYearsMaintenance").val());
                // alert(lclBasicValue);
                var lclGSTValue = (lclAMCValue * 18) / 100;

                $("#txtSGST").val(lclGSTValue/2);
                $("#txtCGST").val(lclGSTValue/2);
                $("#txtTotalGross").val(parseFloat(lclAMCValue + lclGSTValue));

                if($("#txtBasicValue").val() === "") {

                  $("#txtGST").val("");
                  $("#txtTotalPrice").val("");
                }
            });

            $("#txtSubject").keyup(function() {
              var lclSub = $("#txtSubject").val();
              var lclSearch = lclSub.search("Manual");
              if(lclSearch == -1) {
                
              } else {
                $("#txtTypeOfLift").val("Manual");
              }

              var lclSearch1 = lclSub.search("Auto");

              if(lclSearch1 == -1) {
                
              } else {
                $("#txtTypeOfLift").val("Auto");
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

            $("#txtContractFrom").change(function() {

              var lclFromDate = $("#txtContractFrom").val();
              var lclNoYear = $("#txtYearsMaintenance").val();
              
              var lclFullDate = new Date(lclFromDate);

              var year = lclFullDate.getFullYear();
              var month = lclFullDate.getMonth();
              var day = lclFullDate.getDate();
              var lclNextDate = new Date(year + parseInt(lclNoYear), month, day - 1);

              var lclNextYear = lclNextDate.getFullYear();
              var lclNextMonth1 = lclNextDate.getMonth()+1;
              var lclNextMonth2 = lclNextMonth1.toString();
              var lclNextDay1 = lclNextDate.getDate();
              var lclNextDay2 = lclNextDay1.toString();

              if(lclNextMonth2.length == 1) {
                var lclNextMonth = "0"+lclNextMonth2;
              } else {
                var lclNextMonth = lclNextMonth2;
              }
                
              if(lclNextDay2.length == 1) {
                var lclNextDay = "0"+lclNextDay2;
              } else {
                var lclNextDay = lclNextDay2;
              }

              var lclNextDateSet = lclNextYear+"-"+lclNextMonth+"-"+lclNextDay;
              $("#txtContractTo").val(lclNextDateSet);

            });

            $("#btn_amc").click(function() {

              if($("#txtSearchAMC").val() == "AMC-") {
                alert("Please Enter AMC Number");
                $("#txtSearchAMC").focus();
                return false;
              }

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append("txtSearchAMC", $("#txtSearchAMC").val());

              $.ajax({
                  url: "{{ url('/searchAMC/post/amc') }}",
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

                        for(var i = 0; i < lclJSON.length; i++) {
                        
                          $("#txtDate").val(lclJSON[i].amc_date);
                          $("#txtAMCNo").val(lclJSON[i].amc_no);
                          $("#txtToCustomerName").val(lclJSON[i].amc_customer_name);
                          $("#txtToEmailID").val(lclJSON[i].amc_email_id);
                          $("#txtToMobileNo").val(lclJSON[i].amc_mobile_no);
                          $("#txtToArea").val(lclJSON[i].amc_area);
                          $("#txtToCity").val(lclJSON[i].amc_city);
                          $("#txtSubject").val(lclJSON[i].amc_subject);
                          $("#txtNameofBuilding").val(lclJSON[i].amc_name_of_building);
                          $("#txtNoOfLifts").val(lclJSON[i].amc_no_of_units);
                          $("#txtTravels").val(lclJSON[i].amc_travels);
                          $("#txtTypeOfLift").val(lclJSON[i].amc_type_of_lift);
                          $("#txtNoOfFloors").val(lclJSON[i].amc_no_of_floors);
                          $("#txtContractFrom").val(lclJSON[i].amc_contract_period_from);
                          $("#txtContractTo").val(lclJSON[i].amc_contract_period_to);
                          $("#txtAMCCharge").val(lclJSON[i].amc_charges);
                          $("#txtTotalLifts").val(lclJSON[i].amc_total_no_of_lifts);
                          $("#txtYearsMaintenance").val(lclJSON[i].amc_total_year_maintenance);
                          $("#txtSGST").val(lclJSON[i].amc_sgst);
                          $("#txtCGST").val(lclJSON[i].amc_cgst);
                          $("#txtTotalGross").val(lclJSON[i].amc_gross_amount);
                          

                      }

                  }
              });
            });

          });


         function ajaxAction(action) {

            // if(action == "add") {
               if($("#txtDate").val() == "") {
                  alert("Please Select Date");
                  $("#txtDate").focus();
                  return false;

               }
               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

                var formData = new FormData();

                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtAMCNo", $("#txtAMCNo").val());
                formData.append("txtToCustomerName", $("#txtToCustomerName").val());
                formData.append("txtToEmailID", $("#txtToEmailID").val());
                formData.append("txtToMobileNo", $("#txtToMobileNo").val());
                formData.append("txtToArea", $("#txtToArea").val());
                formData.append("txtToCity", $("#txtToCity").val());
                formData.append("txtSubject", $("#txtSubject").val());
                formData.append("txtNameofBuilding", $("#txtNameofBuilding").val());
                formData.append("txtNoOfLifts", $("#txtNoOfLifts").val());
                formData.append("txtTravels", $("#txtTravels").val());
                formData.append("txtTypeOfLift", $("#txtTypeOfLift").val());
                formData.append("txtNoOfFloors", $("#txtNoOfFloors").val());
                formData.append("txtContractFrom", $("#txtContractFrom").val());
                formData.append("txtContractTo", $("#txtContractTo").val());
                formData.append("txtAMCCharge", $("#txtAMCCharge").val());
                formData.append("txtTotalLifts", $("#txtTotalLifts").val());
                formData.append("txtYearsMaintenance", $("#txtYearsMaintenance").val());
                // formData.append("txtTotalAmount", $("#txtTotalAmount").val());
                formData.append("txtSGST", $("#txtSGST").val());
                formData.append("txtCGST", $("#txtCGST").val());
                formData.append("txtTotalGross", $("#txtTotalGross").val());
                
        
               $.ajax({
                  url: "{{ url('/insert/post/amc') }}",
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert(response)
                      location.reload();
                      $("#dataRecord").bootgrid('reload');
                      $('#add_model').modal('hide');

                  }
              });
             
            // }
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
        <li class="active">AMC</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>AMC</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                       <form>
                        @csrf
                        <div class="form-group col-sm-3">
                          <label>Date : *</label>
                          <input type="date" name="txtDate" id="txtDate" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>AMC No : *</label>
                          <input type="text" name="txtAMCNo" id="txtAMCNo" class="form-control" value="{{ $lclAMCNo }}">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Search AMC Number</label>
                          <input type="text" name="txtSearchAMC" id="txtSearchAMC" class="form-control" value="AMC-">
                        </div>
                          
                        <div class="form-group col-sm-3">
                          <label>SEARCH</label>
                          <input type="button" id="btn_amc" value="Search AMC No" class="btn btn-default form-control">
                        </div>

                     
                        <div class="form-group col-sm-3">
                          <label>Customer Name: *</label>
                          <input type="text" name="txtToCustomerName" id="txtToCustomerName" class="form-control" value="Mr/Ms: ">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Email ID</label>
                          <input type="text" name="txtToEmailID" id="txtToEmailID" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Mobile Number: *</label>
                          <input type="text" name="txtToMobileNo" id="txtToMobileNo" class="form-control" maxlength="10" onkeypress="return isNumber(event);">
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
                          <textarea name="txtSubject" id="txtSubject" class="form-control" rows="6">Sub: Non-Comprehensive Maintenance and Service Contract for Your </textarea>
                        </div>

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

                        <div class="form-group col-sm-3">
                          <label>Type of Lift</label>
                          <input type="text" name="txtTypeOfLift" id="txtTypeOfLift" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Number of Stops</label>
                          <input type="text" name="txtNoOfFloors" id="txtNoOfFloors" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Total Years of Maintenance</label>
                          <input type="text" name="txtYearsMaintenance" id="txtYearsMaintenance" class="form-control" value="1">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Contract Period From</label>
                          <input type="date" name="txtContractFrom" id="txtContractFrom" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Contract Period To</label>
                          <input type="date" name="txtContractTo" id="txtContractTo" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>AMC Charges per year for each lift</label>
                          <input type="text" name="txtAMCCharge" id="txtAMCCharge" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Total No. Of Lifts</label>
                          <input type="text" name="txtTotalLifts" id="txtTotalLifts" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>SGST</label>
                          <input type="text" name="txtSGST" id="txtSGST" class="form-control">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>CGST</label>
                          <input type="text" name="txtCGST" id="txtCGST" class="form-control">
                        </div>

                        <div class="form-group col-sm-6">
                          <label>Gross Amount (in Rs.) (Total amt.+Service Tax)</label>
                          <input type="text" name="txtTotalGross" id="txtTotalGross" class="form-control">
                        </div>

                        <div class="col-sm-6">
                          <button type="button" id="btn_save" class="btn btn-primary">Save AMC</button>
                          <button type="button" class="edit-row btn btn-default" id="btnPrint" onclick="printAMC();">Print AMC</button>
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
                   <!--  <td id="tdTable1">
                      Order No : <input type="text" id="txtOrderNoPrint" size="35">
                    </td> -->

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
                    <td id="td2Table1"><input type="text" id="txtEmailIDPrint" size="90"></td>
                  </tr>

                  <tr>
                    <td id="td2Table1"><input type="text" id="txtMobileNoPrint" size="90"></td>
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
                    <td id="td4Table1">This has a reference to your enquiry for Non-comprehensive Maintenance and service Contract for your existing lift. Accordingly, we are pleased to quote and hereby agree to maintain the Lifts under the following terms and conditions:</td>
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
                    <td id="td5Table1">No. Of Floors &emsp;&emsp;&emsp;&nbsp; : <input type="text" id="txtNoOfFloorsPrint" size="60"></td>
                  </tr>

                  <tr>
                    <td id="td6Table1">Contract Period &emsp;&emsp; : <input type="text" id="txtContractPeriodPrint" size="60"></td>
                  </tr>

                  

                  <tr>
                    <td id="td7Table1">The above Lifts offered for Maintenance should be in good operation condition on the date of execution of the contract. If we found breakdown or immediate parts/components required to be replaced, then execution of the contract will be done after bringing the lifts  in smooth running condition only.</td>
                  </tr>

                  <tr>
                    <td id="td8Table1">Carry out repairs to normal wear and tear of the lifts and also to attends Emergency and breakdown calls on intimation apart from our regular monthly Maintenance.  All the monthly maintenance and call back will be recorded in maintenance and call back Cards which are usually keeping in your M/C Room as well as in our office. <b>Infy SKY will send once a monthly 3 times visit during their normal working days. One time service and 2 times call back. If in case more than 3 visits to visit for call back extra charges will be applied.</b></td>
                  </tr>

                  <tr>
                    <td id="td9Table1">SCOPE OF NON COMPREHENSIVE CONTRACT: Does not cover free replacement of any spare Parts for the maintenance of the Lifts and we do not carry any responsibility for the Removable Materials like: Panels, Lights Car Enclosure, Doors Frames, V3F, Drive, ARD, Control Panel, Hoist Way Ropes or replacement of complete Machinery of Motor etc. For which to replace the same will be charged extra.</td>
                  </tr>

                  <tr>
                    <td id="td10Table1">We shall not be liable for any loss or damage or delay due to any cause  beyond our reasonable control including but not limited to,  Acts of Government, Lockouts, Fire explosion, Theft, Floods, Riot, Civil War, Delay in Supply of materials, Electricity failure, Bandth, Strikes, Act of God etc.. We shall be liable for consequential damages.</td>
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

                

                <table id="printTable2">
                  <tr>
                    <td id="td1Table2">This contract is for a minimum period of One Year/s and continuing thereafter until this contract is terminated 60 days notice to that effect given in writing by either of us.</td>
                  </tr>
                </table>

                <table id="printTable3">
                  <tr>
                    <th id="td1Table3" width="100">AMC Charges per year for each lift</th>
                    <th id="td1Table3" width="50">Total No. Of Lifts</th>
                    <th id="td1Table3" width="100">Total Years of Maintenance</th>
                    <th id="td1Table3">Total amount (In Rs.)</th>
                    <th id="td1Table3" align="center">SGST</th>
                    <th id="td1Table3" align="center">CGST</th>
                    <th id="td1Table3">Gross Amount (in Rs.) (Total amt.+ Service Tax)</th>
                  </tr>

                   <tr>
                    <td id="td1Table3"><input type="text" id="txtAMCChargePrint" size="8"></td>
                    <td id="td1Table3"><input type="text" id="txtTotalLiftsPrint" size="3"></td>
                    <td id="td1Table3"><input type="text" id="txtYearsMaintenancePrint" size="8"></td>
                    <td id="td1Table3"><input type="text" id="txtTotalAmountPrint" size="10"></td>
                    <td id="td1Table3"><input type="text" id="txtSGSTPrint" size="9"></td>
                    <td id="td1Table3"><input type="text" id="txtCGSTPrint" size="9"></td>
                    <td id="td1Table3"><input type="text" id="txtTotalGrossPrint" size="18"></td>
                  </tr>
                </table>

                <table id="printTable4">

                  <tr>
                    <td id="td1Table4">Terms of Payment: 100% in advance.</td>
                  </tr>

                  <tr>
                    <td id="td2Table4">This offer when accepted by you and confirmed by our Authorized official shall constitute the entire contract between all prior representations and arrangements not incorporated herein are superseded and the contract.</td>
                  </tr>
                  <tr>
                    <td id="thankingTd">Thanking and Regards</td>
                  </tr>

                  <tr>
                    <td id="customerSig">Customer Signature</td>
                  </tr>

                  <tr>
                    <td id="td3Table4"><b>Breakdown calls will be attended on the intimation during our working days on Phone Nos.</b></td>
                  </tr>

                  <tr>
                    <td id="td4Table4"><b>Technical Support & Maintenance: </b>+91 960 651 9201/ +91 973 903 9737</td>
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