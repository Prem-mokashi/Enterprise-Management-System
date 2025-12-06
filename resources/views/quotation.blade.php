<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title>LIFT MANAGEMENT | QUOTATION</title>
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
    <script src="{{ URL::asset('/js/jsQuotation.js') }}"></script>
    <script src="{{ URL::asset('/js/jsAutoSave.js')}}"></script>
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

        #printFooter {
          border-top: 0.1px solid;
        }

        #printHeader {
          border-bottom: 0.1px solid;
        }

        #tdPrintTable14Border5, #tdPrintTable14Border8, #tdPrintTable14Border19 {
          border-bottom: 0.1px solid;
          border-left: 0.1px solid;
          border-right: 0.1px solid;
        }

        #printTable8 {
          border-top: hidden;
        }

        #txtSubject, #txtPermanentAddress, #txtSiteAddress {
          resize: none;
        }

    </style>

        <script type="text/javascript">
         $(document).ready(function() {

           $(".msLabelStart").hide();
            
            $("#btn_save").click(function() {

                ajaxAction("add");
            });
            

            $("#txtBasicValue").keyup(function() {
                var lclBasicValue = parseFloat($("#txtBasicValue").val());
                var lclGSTValue = (lclBasicValue * 18) / 100;

                $("#txtGST").val(lclGSTValue);
                $("#txtTotalPrice").val(lclBasicValue + lclGSTValue);

                if($("#txtBasicValue").val() === "") {

                  $("#txtGST").val("");
                  $("#txtTotalPrice").val("");
                }
            });

            $("#txtBasicValueMS").keyup(function() {
                var lclBasicValue = parseFloat($("#txtBasicValueMS").val());
                var lclGSTValue = (lclBasicValue * 18) / 100;

                $("#txtGSTMS").val(lclGSTValue);
                $("#txtTotalPriceMS").val(lclBasicValue + lclGSTValue);

                if($("#txtBasicValueMS").val() === "") {

                  $("#txtGSTMS").val("");
                  $("#txtTotalPriceMS").val("");
                }
            });

            $("#txtNumberPassenger").keyup(function() {
              var lclNoPassenger = parseInt($("#txtNumberPassenger").val());
              $("#txtRatedLoad").val(lclNoPassenger * 68 + " kgs");

              if($("#txtNumberPassenger").val() === "") {

                  $("#txtRatedLoad").val("");

                }
            });

            $("#txtTotalMaterialValue").keyup(function() {
              var lclTotalMaterial = parseFloat($("#txtTotalMaterialValue").val());
              var lclTotalMaterialGST = (lclTotalMaterial * 18) / 100;
              $("#txtTotalMaterialGST").val(lclTotalMaterialGST);

              if($("#txtTotalMaterialValue").val() == "") {
                 $("#txtTotalMaterialGST").val("");
              }

              // var lclTotalMaterialValue = parseInt(lclTotalMaterial + lclTotalMaterialGST);

              // var lclGrandTotal = document.getElementById('txtGrandTotal');

              // if (!lclGrandTotal.value) {
              //       $('#txtGrandTotal').val(parseInt(lclTotalMaterialValue));
              //     } else {
              //       lclGrandTotal.value =  (parseInt(lclGrandTotal.value) + parseInt(lclTotalMaterialValue));
              //     }
            });

            // $("#txtNumberofStops").keyup(function() {
            //     var val = $("#txtNumberofStops").val();
            //     // console.log("Count : ",val.split(",").length);
            //     $("#txtStops").val("0" + val.split(",").length);
            // });

            $("#txtTransportationValue").keyup(function() {
              var lclTransportation = parseFloat($("#txtTransportationValue").val());
              var lclTransportationGST = (lclTransportation * 18) / 100;
              $("#txtTransportationGSTValue").val(lclTransportationGST);


              if($("#txtTransportationValue").val() == "") {
                 $("#txtTransportationGSTValue").val("");
              }
              // var lclTransportationValue = parseInt(lclTransportation + lclTransportationGST);

              // var lclGrandTotal = document.getElementById('txtGrandTotal');

              // if (!lclGrandTotal.value) {
              //       $('#txtGrandTotal').val(parseInt(lclTransportationValue));
              //     } else {
              //       lclGrandTotal.value =  (parseInt(lclGrandTotal.value) + parseInt(lclTransportationValue));
              //     }
            });


            $("#txtToCustomerName").keyup(function() {
              $("#txtNameofCustomer").val($("#txtToCustomerName").val());
            });

            $("#txtToMobileNumber").keyup(function() {
              $("#txtMobileNumber").val($("#txtToMobileNumber").val());
            });

            // top checkbox selection for type of lift
            // 1=passenger, 2=goods, 3=hydraulic.
            $("#txtCheckPassenger").click(function() {
              $('#txtCheckGoods').prop('checked', false);
              $('#txtCheckHydraulic').prop('checked', false);
              $('#txtCheckPassenger').prop('checked', true);
              $("#txtTypeOfLift").val("1");
              $("#txtListofItems").val("Elevator");
              $("#txtDriveSystem").val("yaskawa V3F Drive");

            });

            $("#txtCheckGoods").click(function() {
              $('#txtCheckPassenger').prop('checked', false);
              $('#txtCheckHydraulic').prop('checked', false);
              $('#txtCheckGoods').prop('checked', true);
              $("#txtTypeOfLift").val("2");
              $("#txtListofItems").val("Goods");
              $("#txtDriveSystem").val("yaskawa V3F Drive");
              $("#txtControlOperations").val("");
              
            });

            $("#txtCheckHydraulic").click(function() {
              $('#txtCheckHydraulic').prop('checked', true);
              $('#txtCheckPassenger').prop('checked', false);
              $('#txtCheckGoods').prop('checked', false);
              $("#txtTypeOfLift").val("3");
              $("#txtListofItems").val("Hydraulic");
              $("#txtDriveSystem").val("Morris Power Pack");

            });

            // top checkbox ends

              $("#txtSubject").keyup(function() {
                 if($("#txtCheckPassenger"). prop("checked") == true) {
                  var lclSub = $("#txtSubject").val();

                  var lclMRLSSCabin = lclSub.search("MRL SS Cabin");
                  if(lclMRLSSCabin != -1) {
                    $("#txtDriveSystem").val("Embedded C program with 0 count error");
                  }

                }
              });

            $("#txtCheckPermanent").click(function() {
              $('#txtCheckSiteAddress').prop('checked', false);
              $('#txtCheckPermanent').prop('checked', true);

            });

            $("#txtCheckSiteAddress").click(function() {
              $('#txtCheckPermanent').prop('checked', false);
              $('#txtCheckSiteAddress').prop('checked', true);

            });

            $("#txtNumberPassenger").keyup(function() {
              var lclPassenger = $("#txtNumberPassenger").val();
              $("#txtPassenger").val(lclPassenger);
            });

            $("#txtToCity").keyup(function() {
              var lclCity = $("#txtToCity").val();
              $("#txtSubject").val("Subject : Vertical Transportation solution for your prestigious project in at "+lclCity);
            });

            // subject checking code starts
            $("#txtSubject").keyup(function() {
              var lclSub = $("#txtSubject").val();
              // SS Coating Starts
              var lclCarCabinFinishSS1 = lclSub.search("SS");
              if(lclCarCabinFinishSS1 != -1) {
                $("#txtCarCabinFinishing").val("SS 304 Grade Finished and with Blower Fan ");
                $("#txtCarCabinDoor").val("SS 304 Grade Finished Door ");
                $("#txtLandingDoor").val("SS 304 Grade Finished Door ");
                $("#txtEntranceDoorFrame").val("SS 304 Grade Finished ");
                $(".msLabelStart").hide();
              }

              var lclCarCabinFinishSS2 = lclSub.search("ss 304 GRADE");
              if(lclCarCabinFinishSS2 != -1) {
                $("#txtCarCabinFinishing").val("SS 304 Grade Finished and with Blower Fan ");
                $("#txtCarCabinDoor").val("SS 304 Grade Finished Door ");
                $("#txtLandingDoor").val("SS 304 Grade Finished Door ");
                $("#txtEntranceDoorFrame").val("SS 304 Grade Finished ");
                $(".msLabelStart").hide();
              }
              // SS Coating Ends

              // MS Coating Starts
              var lclCarCabinFinishMS1 = lclSub.search("MS");
              if(lclCarCabinFinishMS1 != -1) {
                $("#txtCarCabinFinishing").val("MS Powder Coated Finished and with Blower Fan");
                $("#txtCarCabinDoor").val("MS Powder Coated Finished Door ");
                $("#txtLandingDoor").val("MS Powder Coated Finished Door");
                $("#txtEntranceDoorFrame").val("MS Powder Coated Finished ");
                $(".msLabelStart").hide();
              }
              // Ms Coating Ends

              // SS/MS starts
              var lclCarCabinFinishSSMS1 = lclSub.search("SS/MS");
              if(lclCarCabinFinishSSMS1 != -1) {
                $("#txtCarCabinFinishing").val("SS/MS Finished ");
                $("#txtCarCabinDoor").val("SS/MS Finished ");
                $("#txtLandingDoor").val("SS/MS Finished ");
                $("#txtEntranceDoorFrame").val("SS/MS Finished ");
                $(".msLabelStart").show();
              }
              // SS/MS ends


              var lclCarCabinFinishSS1 = lclSub.search("SS Auto Lift");
              if(lclCarCabinFinishSS1 != -1) {
                $("#txtCarCabinDoor").val("SS 304 Grade Finished Auto Door ");
                $("#txtLandingDoor").val("SS 304 Grade Finished Auto Door ");
                $("#txtSafetySystem").val("Infra-Red screen safety for car Door Ultimate final Limit Switch, fireman switch, ARD");
                $("#txtEntranceDoorFrame").val("SS 304 Grade Finished ");
                $(".msLabelStart").hide();
              }

              var lclCarCabinFinishMS1 = lclSub.search("SS Manual Lift");
              if(lclCarCabinFinishMS1 != -1) {
                $("#txtCarCabinDoor").val("SS 304 Grade Finished Manual Door ");
                $("#txtLandingDoor").val("SS 304 Grade Finished Manual Door ");
                $("#txtSafetySystem").val("Safety Limit Switch for Car Door, Ultimate Final Limit Switch, Fireman Switch, ARD");
                $("#txtEntranceDoorFrame").val("SS 304 Grade Finished ");
                $(".msLabelStart").hide();
              }

              var lclCarCabinFinishSS1 = lclSub.search("MS Auto Lift");
              if(lclCarCabinFinishSS1 != -1) {
                $("#txtCarCabinDoor").val("MS Powder Coated Finished Auto Door ");
                $("#txtLandingDoor").val("MS Powder Coated Finished Auto Door");
                $("#txtSafetySystem").val("Infra-Red screen safety for car Door Ultimate final Limit Switch, fireman switch, ARD");
                $("#txtEntranceDoorFrame").val("MS Powder Coated Finished ");
                $(".msLabelStart").hide();
              }

              var lclCarCabinFinishMS1 = lclSub.search("MS Manual Lift");
              if(lclCarCabinFinishMS1 != -1) {
                $("#txtCarCabinDoor").val("MS Powder Coated Finished Manual Door ");
                $("#txtLandingDoor").val("MS Powder Coated Finished Manual Door");
                $("#txtSafetySystem").val("Safety Limit Switch for Car Door, Ultimate Final Limit Switch, Fireman Switch, ARD");
                $("#txtEntranceDoorFrame").val("MS Powder Coated Finished ");
                $(".msLabelStart").hide();
              }

              var lclSearchBG = lclSub.search("B,G");
              if(lclSearchBG != -1) {
                var lclBG = lclSub.slice(lclSub.indexOf('', lclSearchBG-1));
                var lclBGValue = lclBG.split(" ")[1];
                $("#txtStops").val("0" + lclBGValue.split(",").length);
                $("#txtNumberofStops").val(lclBGValue.split(","));
                return false;
              }

              var lclSearchPG = lclSub.search("P,G");
              if(lclSearchPG != -1) {
                var lclPG = lclSub.slice(lclSub.indexOf('', lclSearchPG-1));
                var lclPGValue = lclPG.split(" ")[1];
                $("#txtStops").val("0" + lclPGValue.split(",").length);
                $("#txtNumberofStops").val(lclPGValue.split(","));
                return false;

              }

              var lclSearchG = lclSub.search("G,1");
              if(lclSearchG != -1) {
                var lclG = lclSub.slice(lclSub.indexOf('', lclSearchG-1));
                var lclGValue = lclG.split(" ")[1];
                $("#txtStops").val("0" + lclGValue.split(",").length);
                $("#txtNumberofStops").val(lclGValue.split(","));
                return false;

              }

              var lclSearchP = lclSub.search("P,1");
              if(lclSearchP != -1) {
                var lclP = lclSub.slice(lclSub.indexOf('', lclSearchP-1));
                var lclPValue = lclP.split(" ")[1];
                $("#txtStops").val("0" + lclPValue.split(",").length);
                $("#txtNumberofStops").val(lclPValue.split(","));
                return false;

              }

              var lclSearchB = lclSub.search("B,1");
              if(lclSearchB != -1) {
                var lclB = lclSub.slice(lclSub.indexOf('', lclSearchB-1));
                var lclBValue = lclB.split(" ")[1];
                $("#txtStops").val("0" + lclBValue.split(",").length);
                $("#txtNumberofStops").val(lclBValue.split(","));
                return false;

              }

            });
            // subject checking code ends

            // on keyup save to local storage
            $("#txtDate, #txtQuotationNo, #txtToCustomerName, #txtToArea, #txtToCity, #txtToMobileNumber, #txtToAlternateMobile, #txtSubject, #txtElevatorNumber, #txtNumberofUnits, #txtClearShaft, #txtPitDepth, #txtMinFloor, #txtOverheadHeight, #txtLintelHeight, #txtLockableStorageRoom, #txtStiltArea, #txtRatedLoad, #txtNumberPassenger, #txtNumberofStops, #txtSpeedofTravel, #txtDriveSystem, #txtControl, #txtControlOperations, #txtIndicators, #txtPositionOpening, #txtClearCarSize, #txtCarCabinFinishing, #txtCarCabinDoor, #txtLandingDoor, #txtClearOpening, #txtCarCabinFlooring, #txtEntranceDoorFrame, #txtSafetySystem, #txtMajorGuideRailsCar, #txtMinorGuideRailCounter, #txtPowerRequirement, #txtConformity, #txtListofItems, #txtProductLine, #txtPassenger, #txtStops, #txtQTY, #txtPriceValidity, #txtHandoverValidity, #txtBasicValue, #txtGST, #txtTotalPrice, #txtBasicValueMS, #txtGSTMS, #txtTotalPriceMS, #txtTotalMaterialValue, #txtTotalMaterialGST, #txtTransportationValue, #txtTransportationGSTValue, #txtInstallationTesting, #txtGrandTotal, #txtNameofCustomer, #txtMobileNumber, #txtProjectName, #txtPermanentAddress, #txtSiteAddress").on("keyup click keydown", function() {

              saveToLocalStorage();

            });

            // on click clear localstorage
            $("#lclClearStorage").click(function() {
              localStorage.clear();
              refreshAdd();
            });

            $("#lclGetStorage").click(function() {
              localStorage.clear();
              refreshAdd();
            });

            $("#btn_search").click(function() {

              if($("#txtQuotationNoSearch").val() == "") {
                alert("Please Enter Quotation Number");
                $("#txtQuotationNoSearch").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append("txtQuotationNoSearch", $("#txtQuotationNoSearch").val());

              $.ajax({
                  url: "{{ url('/search/post/quotation') }}",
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
                        
                          $("#txtDate").val(lclJSON[i].qt_date);
                          $("#txtQuotationNo").val(lclJSON[i].qt_quotation_no);
                          $("#txtToCustomerName").val(lclJSON[i].qt_cus_name);
                          $("#txtToArea").val(lclJSON[i].qt_area);
                          $("#txtToCity").val(lclJSON[i].qt_city);
                          $("#txtToMobileNumber").val(lclJSON[i].qt_mobile_no);
                          $("#txtToAlternateMobile").val(lclJSON[i].qt_alternate_mobile);
                          $("#txtSubject").val(lclJSON[i].qt_subject);
                          $("#txtElevatorNumber").val(lclJSON[i].qt_elevator_no);
                          $("#txtNumberofUnits").val(lclJSON[i].qt_no_of_units);
                          $("#txtClearShaft").val(lclJSON[i].qt_clear_shift_dimension);
                          $("#txtPitDepth").val(lclJSON[i].qt_pit_depth);
                          $("#txtMinFloor").val(lclJSON[i].qt_min_floor_height);
                          $("#txtOverheadHeight").val(lclJSON[i].qt_overhead_height);
                          $("#txtLintelHeight").val(lclJSON[i].qt_lintel_height);
                          $("#txtLockableStorageRoom").val(lclJSON[i].qt_lockable_storage_room);
                          $("#txtStiltArea").val(lclJSON[i].qt_still_area_under_roof);
                          $("#txtRatedLoad").val(lclJSON[i].qt_rated_load);
                          $("#txtNumberPassenger").val(lclJSON[i].qt_no_of_passengers);
                          $("#txtNumberofStops").val(lclJSON[i].qt_no_of_stop);
                          $("#txtSpeedofTravel").val(lclJSON[i].qt_speed_of_travel);
                          $("#txtDriveSystem").val(lclJSON[i].qt_drive_system);
                          $("#txtControl").val(lclJSON[i].qt_control);
                          $("#txtControlOperations").val(lclJSON[i].qt_control_operation);
                          $("#txtIndicators").val(lclJSON[i].qt_indicators);
                          $("#txtPositionOpening").val(lclJSON[i].qt_position_of_opening);
                          $("#txtClearCarSize").val(lclJSON[i].qt_clear_car_size);
                          $("#txtCarCabinFinishing").val(lclJSON[i].qt_car_cabin_finishing);
                          $("#txtCarCabinDoor").val(lclJSON[i].qt_car_cabin_door);
                          $("#txtLandingDoor").val(lclJSON[i].qt_landing_door);
                          $("#txtClearOpening").val(lclJSON[i].qt_clear_opening);
                          $("#txtCarCabinFlooring").val(lclJSON[i].qt_car_cabin_flooring);
                          $("#txtEntranceDoorFrame").val(lclJSON[i].qt_entrance_door_frame);
                          $("#txtSafetySystem").val(lclJSON[i].qt_safety_system);
                          $("#txtMajorGuideRailsCar").val(lclJSON[i].qt_major_guide_rails);
                          $("#txtMinorGuideRailCounter").val(lclJSON[i].qt_minor_guide_rails);
                          $("#txtPowerRequirement").val(lclJSON[i].qt_power_requirement);
                          $("#txtConformity").val(lclJSON[i].qt_conformity);
                          $("#txtListofItems").val(lclJSON[i].qt_list_of_items);
                          $("#txtProductLine").val(lclJSON[i].qt_product_line);
                          $("#txtPassenger").val(lclJSON[i].qt_passenger);
                          $("#txtStops").val(lclJSON[i].qt_stops);
                          $("#txtQTY").val(lclJSON[i].qt_qty);
                          $("#txtPriceValidity").val(lclJSON[i].qt_price_validity);
                          $("#txtHandoverValidity").val(lclJSON[i].qt_handover_validity);
                          $("#txtBasicValue").val(lclJSON[i].qt_basic_value);
                          $("#txtGST").val(lclJSON[i].qt_gst);
                          $("#txtTotalPrice").val(lclJSON[i].qt_total_price);
                          $("#txtTotalMaterialValue").val(lclJSON[i].qt_total_material_value);
                          $("#txtTotalMaterialGST").val(lclJSON[i].qt_total_material_gst);
                          $("#txtTransportationValue").val(lclJSON[i].qt_transportation);
                          $("#txtTransportationGSTValue").val(lclJSON[i]. qt_transportation_gst);
                          $("#txtInstallationTesting").val(lclJSON[i].qt_installation_testing);
                          $("#txtGrandTotal").val(lclJSON[i].qt_grand_total);
                          $("#txtNameofCustomer").val(lclJSON[i].qt_name_of_customer);
                          $("#txtMobileNumber").val(lclJSON[i].qt_mobile_table_no);
                          $("#txtPermanentAddress").val(lclJSON[i].qt_permanent_address);
                          $("#txtProjectName").val(lclJSON[i].qt_project_name);
                          $("#txtSiteAddress").val(lclJSON[i].qt_site_address);
                          $("#txtBasicValueMS").val(lclJSON[i].qt_basic_value_ms);
                          $("#txtGSTMS").val(lclJSON[i].qt_gst_ms);
                          $("#txtTotalPriceMS").val(lclJSON[i].qt_total_price_ms);

                          if(lclJSON[i].qt_type_of_lift == "1") {
                            $('#txtCheckPassenger').prop('checked', true);
                            $('#txtCheckGoods').prop('checked', false);
                            $('#txtCheckHydraulic').prop('checked', false);
                            
                          } else if(lclJSON[i].qt_type_of_lift == "2") {
                            $('#txtCheckPassenger').prop('checked', false);
                            $('#txtCheckGoods').prop('checked', true);
                            $('#txtCheckHydraulic').prop('checked', false);
                          } else if(lclJSON[i].qt_type_of_lift == "3") {
                            $('#txtCheckPassenger').prop('checked', false);
                            $('#txtCheckGoods').prop('checked', false);
                            $('#txtCheckHydraulic').prop('checked', true);
                          }

                      }

                  }
              });
            });

          });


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
                    alert("Please Enter Area of the Customer");
                    $("#txtToArea").focus();
                    return false;
                }

                if($("#txtToCity").val() == "") {
                    alert("Please Enter City Name");
                    $("#txtToCity").focus();
                    return false;
                }

                if($("#txtToMobileNumber").val() == "") {
                    alert("Please Enter Mobile Number");
                    $("#txtToMobileNumber").focus();
                    return false;
                }

                if(!$('input[name="txtAgree"]').is(':checked')) {
                    alert("Please Accept the Content is verified");
                    return false;
                  }

                var formData = new FormData();

                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtQuotationNo", $("#txtQuotationNo").val());
                formData.append("txtToCustomerName", $("#txtToCustomerName").val());
                formData.append("txtToArea", $("#txtToArea").val());
                formData.append("txtToCity", $("#txtToCity").val());
                formData.append("txtToMobileNumber", $("#txtToMobileNumber").val());
                formData.append("txtToAlternateMobile", $("#txtToAlternateMobile").val());
                formData.append("txtSubject", $("#txtSubject").val());
                formData.append("txtElevatorNumber", $("#txtElevatorNumber").val());
                formData.append("txtNumberofUnits", $("#txtNumberofUnits").val());
                formData.append("txtClearShaft", $("#txtClearShaft").val());
                formData.append("txtPitDepth", $("#txtPitDepth").val());
                formData.append("txtMinFloor", $("#txtMinFloor").val());
                formData.append("txtOverheadHeight", $("#txtOverheadHeight").val());
                formData.append("txtLintelHeight", $("#txtLintelHeight").val());
                formData.append("txtLockableStorageRoom", $("#txtLockableStorageRoom").val());
                formData.append("txtStiltArea", $("#txtStiltArea").val());
                formData.append("txtRatedLoad", $("#txtRatedLoad").val());
                formData.append("txtNumberPassenger", $("#txtNumberPassenger").val());
                formData.append("txtNumberofStops", $("#txtNumberofStops").val());
                formData.append("txtSpeedofTravel", $("#txtSpeedofTravel").val());
                formData.append("txtDriveSystem", $("#txtDriveSystem").val());
                formData.append("txtControl", $("#txtControl").val());
                formData.append("txtControlOperations", $("#txtControlOperations").val());
                formData.append("txtIndicators", $("#txtIndicators").val());
                formData.append("txtPositionOpening", $("#txtPositionOpening").val());
                formData.append("txtClearCarSize", $("#txtClearCarSize").val());
                formData.append("txtCarCabinFinishing", $("#txtCarCabinFinishing").val());
                formData.append("txtCarCabinDoor", $("#txtCarCabinDoor").val());
                formData.append("txtLandingDoor", $("#txtLandingDoor").val());
                formData.append("txtClearOpening", $("#txtClearOpening").val());
                formData.append("txtCarCabinFlooring", $("#txtCarCabinFlooring").val());
                formData.append("txtEntranceDoorFrame", $("#txtEntranceDoorFrame").val());
                formData.append("txtSafetySystem", $("#txtSafetySystem").val());
                formData.append("txtMajorGuideRailsCar", $("#txtMajorGuideRailsCar").val());
                formData.append("txtMinorGuideRailCounter", $("#txtMinorGuideRailCounter").val());
                formData.append("txtPowerRequirement", $("#txtPowerRequirement").val());
                formData.append("txtConformity", $("#txtConformity").val());
                formData.append("txtListofItems", $("#txtListofItems").val());
                formData.append("txtProductLine", $("#txtProductLine").val());
                formData.append("txtPassenger", $("#txtPassenger").val());
                formData.append("txtStops", $("#txtStops").val());
                formData.append("txtQTY", $("#txtQTY").val());
                formData.append("txtPriceValidity", $("#txtPriceValidity").val());
                formData.append("txtHandoverValidity", $("#txtHandoverValidity").val());

                formData.append("txtBasicValue", $("#txtBasicValue").val());
                formData.append("txtGST", $("#txtGST").val());
                formData.append("txtTotalPrice", $("#txtTotalPrice").val());

                formData.append("txtBasicValueMS", $("#txtBasicValueMS").val());
                formData.append("txtGSTMS", $("#txtGSTMS").val());
                formData.append("txtTotalPriceMS", $("#txtTotalPriceMS").val());

                formData.append("txtTotalMaterialValue", $("#txtTotalMaterialValue").val());
                formData.append("txtTotalMaterialGST", $("#txtTotalMaterialGST").val());
                formData.append("txtTransportationValue", $("#txtTransportationValue").val());
                formData.append("txtTransportationGSTValue", $("#txtTransportationGSTValue").val());
                formData.append("txtInstallationTesting", $("#txtInstallationTesting").val());
                formData.append("txtGrandTotal", $("#txtGrandTotal").val());
                formData.append("txtNameofCustomer", $("#txtNameofCustomer").val());
                formData.append("txtMobileNumber", $("#txtMobileNumber").val());
                formData.append("txtProjectName", $("#txtProjectName").val());
                formData.append("txtPermanentAddress", $("#txtPermanentAddress").val());
                formData.append("txtSiteAddress", $("#txtSiteAddress").val());
                formData.append("txtTypeOfLift", $("#txtTypeOfLift").val());
        
               $.ajax({
                  url: "{{ url('/insert/post/quotation') }}",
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


      </script>

</head>

<body class="hold-transition skin-sky sidebar-mini" onload="getLocalStorage();">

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
        <li class="active">Admin</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Quotation</h3>
            </div>
                  <!-- /.box-header -->
                  <div class="box-body">
                        <div class="col-sm-12">
                          <button type="button" class="btn btn-danger" id="lclClearStorage">Clear Local Storage</button>
                          <button type="button" class="btn btn-success" id="lclGetStorage">Get Local Storage</button>
                        </div>

                        <div class="form-group col-sm-12">
                          <label>Quotation is For</label>
                          <span style="font-size: 20px;">&emsp;<b>Passenger</b></span><input type="checkbox" name="txtCheckPassenger" id="txtCheckPassenger">
                          <span style="font-size: 20px;"> &emsp;&emsp;<b>Goods</b></span><input type="checkbox" name="txtCheckGoods" id="txtCheckGoods">
                          <span style="font-size: 20px;"> &emsp;&emsp;<b>Hydraulic</b></span><input type="checkbox" name="txtCheckHydraulic" id="txtCheckHydraulic">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Date : *</label>
                          <input type="date" name="txtDate" id="txtDate" class="form-control">
                        </div>
                          
                        <div class="form-group col-sm-3">
                          <label>Quotation Number</label>
                          <input type="text" name="txtQuotationNo" id="txtQuotationNo" class="form-control" value="{{ $lclLastID }}" readonly>
                        </div>

                        <div class="form-group col-sm-3">
                          <label>Search with Quotation Number</label>
                          <input type="text" name="txtQuotationNoSearch" id="txtQuotationNoSearch" class="form-control" placeholder="search previous quotation" value="00">
                        </div>

                        <div class="form-group col-sm-3">
                          <label>SEARCH</label>
                          <input type="button" id="btn_search" value="SEARCH" class="btn btn-default form-control">
                        </div>

                        <!-- <fieldset> -->
                          <h4><b>&emsp;To Address Details</b></h4>

                          <div class="form-group col-sm-4">
                            <label>Customer Name: *</label>
                            <input type="text" name="txtToCustomerName" id="txtToCustomerName" class="form-control" value="Mr/Ms: ">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Area: *</label>
                            <input type="text" name="txtToArea" id="txtToArea" class="form-control">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>City: *</label>
                            <input type="text" name="txtToCity" id="txtToCity" class="form-control">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Mobile Number*</label>
                            <input type="text" name="txtToMobileNumber" id="txtToMobileNumber" class="form-control" maxlength="10" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Alternate Mobile Number</label>
                            <input type="text" name="txtToAlternateMobile" id="txtToAlternateMobile" class="form-control" maxlength="10" onkeypress="return isNumber(event);">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>&emsp;</label>
                            <input type="text" class="form-control" style="border: none; background-color: white;" readonly>
                          </div>
                          
                          <div class="form-group col-sm-12">
                            <label>Subject: <span style="color: red;">Note: Travel => Ex: G,1,2.  Auto Lift, Manual Lift. SS, MS, SS/MS.</span></label>
                            <textarea name="txtSubject" id="txtSubject" class="form-control" rows="4">Subject: Vertical Transportation solution for your prestigious project in at </textarea>
                          </div>

                          <h4><b>&nbsp;&nbsp; Product Description</b></h4>
                          <h5>&emsp;Technical Datasheet</h5>
                          <div class="form-group col-sm-6">
                            <label>Elevator Number</label>
                            <input type="text" name="txtElevatorNumber" id="txtElevatorNumber" class="form-control" value="{{ $lclLastOrderCopyNo}}">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Number of Units</label>
                            <input type="text" name="txtNumberofUnits" id="txtNumberofUnits" class="form-control" value="01">
                          </div>

                          <h5>&emsp;Civil Requirements</h5>

                          <div class="form-group col-sm-4">
                            <label>Clear inside shaft (Available)</label>
                            <input type="text" name="txtClearShaft" id="txtClearShaft" class="form-control" value="Width 1850mm x Depth 1500mm">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Pit depth (Required)</label>
                            <input type="text" name="txtPitDepth" id="txtPitDepth" class="form-control" value="1600 mm">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Minimum Floor to Floor Height Required</label>
                            <input type="text" name="txtMinFloor" id="txtMinFloor" class="form-control" value="2700 mm">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Overhead Height</label>
                            <input type="text" name="txtOverheadHeight" id="txtOverheadHeight" class="form-control" value="Available">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Lintel Height (Required)</label>
                            <input type="text" name="txtLintelHeight" id="txtLintelHeight" class="form-control" value="2250 mm">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Lockable Storage Room (Required)</label>
                            <input type="text" name="txtLockableStorageRoom" id="txtLockableStorageRoom" class="form-control" value="200 Sq.feet">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Stilt Area under roof (Required)</label>
                            <input type="text" name="txtStiltArea" id="txtStiltArea" class="form-control" value="200  Sq.feet">
                          </div>

                          <div class="form-group col-sm-8">
                            <label>&emsp;</label>
                            <input type="text" class="form-control" style="border: none; background-color: white;" readonly>
                          </div>

                          <h5>&emsp;Elevator Specifications</h5>

                          <div class="form-group col-sm-4">
                            <label>Rated Load</label>
                            <input type="text" name="txtRatedLoad" id="txtRatedLoad" class="form-control" value="272Kgs">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Number of Passengers</label>
                            <input type="text" name="txtNumberPassenger" id="txtNumberPassenger" class="form-control" value="4">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Number of Stops(Travel) :</label>
                            <input type="text" name="txtNumberofStops" id="txtNumberofStops" class="form-control" value="G,1,2,3">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Speed of Travel</label>
                            <input type="text" name="txtSpeedofTravel" id="txtSpeedofTravel" class="form-control" value="0.66 m/s">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Drive System</label>
                            <input type="text" name="txtDriveSystem" id="txtDriveSystem" class="form-control" value="yaskawa V3F Drive">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Control</label>
                            <input type="text" name="txtControl" id="txtControl" class="form-control" value="Up down collective mode control with close loop">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Control Operations</label>
                            <input type="text" name="txtControlOperations" id="txtControlOperations" class="form-control" value="Full Collective and Selective Mode">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Indicators</label>
                            <input type="text" name="txtIndicators" id="txtIndicators" class="form-control" value="Up and Down Arrows and Floor position Indicators at all Landings.">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Position of opening </label>
                            <input type="text" name="txtPositionOpening" id="txtPositionOpening" class="form-control" value="All Landings will be same side opening">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Clear Car Size</label>
                            <input type="text" name="txtClearCarSize" id="txtClearCarSize" class="form-control" value="As per Shaft size">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Car Cabin Finishing</label>
                            <input type="text" name="txtCarCabinFinishing" id="txtCarCabinFinishing" class="form-control" value="MS powder coated finished and with Blower Fan">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Car Cabin Door</label>
                            <input type="text" name="txtCarCabinDoor" id="txtCarCabinDoor" class="form-control" value="MS powder coated  finished with Manual car door">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Landing Door</label>
                            <input type="text" name="txtLandingDoor" id="txtLandingDoor" class="form-control" value="MS powder coated finished with Manual Landing Door">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Clear Opening</label>
                            <input type="text" name="txtClearOpening" id="txtClearOpening" class="form-control" value="700mm Size">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Car Cabin Flooring</label>
                            <input type="text" name="txtCarCabinFlooring" id="txtCarCabinFlooring" class="form-control" value="PVC Tiled Flooring">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Entrance Door Frame and Finish</label>
                            <input type="text" name="txtEntranceDoorFrame" id="txtEntranceDoorFrame" class="form-control" value="MS Powder Coated Finished">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Safety Systems</label>
                            <input type="text" name="txtSafetySystem" id="txtSafetySystem" class="form-control" value="Safety  Limit Switch for Car Door, Ultimate Final Limit Switch, Fireman Switch, ARD">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Major Guide Rails for Car</label>
                            <input type="text" name="txtMajorGuideRailsCar" id="txtMajorGuideRailsCar" class="form-control" value="T70-70x69x9-Imported">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Minor Guide Rails for Counter</label>
                            <input type="text" name="txtMinorGuideRailCounter" id="txtMinorGuideRailCounter" class="form-control" value="T50-50x50x5-Imported">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Power Requirement</label>
                            <input type="text" name="txtPowerRequirement" id="txtPowerRequirement" class="form-control" value="430V;  3 Phase 50HZ, 230V;  1 Phase 50HZ.">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Conformity</label>
                            <input type="text" name="txtConformity" id="txtConformity" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>List of Items</label>
                            <input type="text" name="txtListofItems" id="txtListofItems" class="form-control" value="Elevator">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Product Line</label>
                            <input type="text" name="txtProductLine" id="txtProductLine" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Number of Passenger</label>
                            <input type="text" name="txtPassenger" id="txtPassenger" class="form-control" value="4">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>Stops</label>
                            <input type="text" name="txtStops" id="txtStops" class="form-control" value="04">
                          </div>

                          <div class="form-group col-sm-3">
                            <label>QTY</label>
                            <!-- <input type="text"> -->
                            <select name="txtQTY" id="txtQTY" class="form-control">
                              <option value="01">01</option>
                              <option value="02">02</option>
                              <option value="03">03</option>
                              <option value="04">04</option>
                              <option value="05">05</option>
                              <option value="06">06</option>
                              <option value="07">07</option>
                              <option value="08">08</option>
                              <option value="09">09</option>
                              <option value="10">10</option>
                              
                            </select>
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Price Validity</label>
                            <input type="text" name="txtPriceValidity" id="txtPriceValidity" class="form-control" value="2 months">
                          </div>

                          <div class="form-group col-sm-6">
                            <label>Handover Validity</label>
                            <input type="text" name="txtHandoverValidity" id="txtHandoverValidity" class="form-control" value="">
                          </div>
                          <!-- SS Box Starts -->
                          <div class="form-group col-sm-12 ssLabel">
                            <h4><b>SS Amount</b></h4>
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Basic Value (Exclusive of taxes)</label>
                            <input type="text" name="txtBasicValue" id="txtBasicValue" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>GST 18 %</label>
                            <input type="text" name="txtGST" id="txtGST" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Total Price (inclusive Taxes GST 18%)</label>
                            <input type="text" name="txtTotalPrice" id="txtTotalPrice" class="form-control" value="">
                          </div>
                          <!-- SS Box Ends -->

                          <!-- MS Box Starts -->
                          <div class="msLabelStart">
                            <div class="form-group col-sm-12 msLabel">
                              <h4><b>MS Amount</b></h4>
                            </div>

                            <div class="form-group col-sm-4">
                              <label>Basic Value (Exclusive of taxes)</label>
                              <input type="text" name="txtBasicValueMS" id="txtBasicValueMS" class="form-control">
                            </div>

                            <div class="form-group col-sm-4">
                              <label>GST 18 %</label>
                              <input type="text" name="txtGSTMS" id="txtGSTMS" class="form-control">
                            </div>

                            <div class="form-group col-sm-4">
                              <label>Total Price (inclusive Taxes GST 18%)</label>
                              <input type="text" name="txtTotalPriceMS" id="txtTotalPriceMS" class="form-control">
                            </div>
                          </div>
                          <!-- MS Box Ends -->

                          <h4>Taxes and Duties</h4>

                          <div class="form-group col-sm-4">
                            <label>Total Material Value</label>
                            <input type="text" name="txtTotalMaterialValue" id="txtTotalMaterialValue" class="form-control" value="0">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>18 % GST</label>
                            <input type="text" name="txtTotalMaterialGST" id="txtTotalMaterialGST" class="form-control" value="0">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Transportation of Material Value</label>
                            <input type="text" name="txtTransportationValue" id="txtTransportationValue" class="form-control" value="0">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>18 % GST</label>
                            <input type="text" name="txtTransportationGSTValue" id="txtTransportationGSTValue" class="form-control" value="0">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Installation Testing & Commissioning</label>
                            <input type="text" name="txtInstallationTesting" id="txtInstallationTesting" class="form-control" value="0">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Grand Total</label>
                            <input type="text" name="txtGrandTotal" id="txtGrandTotal" class="form-control" value="0">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Name of Customer</label>
                            <input type="text" name="txtNameofCustomer" id="txtNameofCustomer" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Mobile Number</label>
                            <input type="text" name="txtMobileNumber" id="txtMobileNumber" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-4">
                            <label>Project Name</label>
                            <input type="text" name="txtProjectName" id="txtProjectName" class="form-control" value="">
                          </div>

                          <div class="form-group col-sm-12">
                            <label>Permanent Address</label>
                            <textarea type="text" name="txtPermanentAddress" id="txtPermanentAddress" class="form-control" rows="3"></textarea>
                          </div>
                          <div class="form-group col-sm-12">
                            <label><input type="checkbox" id="txtCheckPermanent">Permanent Address</label>
                          </div>

                          <div class="form-group col-sm-12">
                            <label>Site Address</label>
                            <textarea type="text" name="txtSiteAddress" id="txtSiteAddress" class="form-control" rows="3"></textarea>
                          </div>

                          <div class="form-group col-sm-12">
                            <label><input type="checkbox" id="txtCheckSiteAddress">Site Address</label>
                          </div>

                          <input type="hidden" id="cssQuotation" url="{{ URL::asset('utility/css/quotation.css') }}">
                          <input type="hidden" name="txtTypeOfLift" id="txtTypeOfLift" value="1">
                          <div class="form-group col-sm-12">
                            <label>
                              <input type="checkbox" id="txtAgree" name="txtAgree"><b> Agreed that content is Verified.</b>
                            </label>
                          </div>

                          <div class="col-sm-6">
                            <button type="button" id="btn_save" class="btn btn-primary">Save</button>
                            <button type="button" class="edit-row btn btn-default" id="btnPrint" onclick="printData();">Print</button>
                          </div>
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
                  <td width="400" id="tdPrintOrderNo">Q.No : &nbsp;<input type="text" id="txtQuotationNoPrint" class="text-box"></td>
                  <!-- <td width="100"></td> -->
                  <td width="300" id="tdPrintOrderDate">Date &nbsp;<input type="text" id="txtDatePrint" class="text-box"></td>
                </tr>
              </table>

              <table id="printTable2">
                <tr>
                  <td>To,</td>
                </tr>

                <tr>
                  <td id="toName"><input type="text" id="txtToCustomerNamePrint" size="50" class="text-box"></td>
                </tr>

                <tr>
                  <td id="toMobile"><input type="text" id="txtToAreaPrint" size="50" class="text-box"></td>
                </tr>

                <tr>
                  <td id="toEmail"><input type="text" id="txtToCityPrint" size="50" class="text-box"></td>
                </tr>

                <tr>
                  <td id="tdSubject"><textarea id="txtSubjectPrint" class="form-control" rows="4"></textarea></td>
                </tr>
              
                <tr>
                  <td width="800" id="tdBodyStart"><b>Dear Sir,</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body1">Thank you for giving us an opportunity to provide a proposal for supply, Installation and Maintenance of <b>Infy SKY</b> at your prestigious project. We would like to give you a brief synopsis about our company, product and after sale service setup.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body2">&emsp;&emsp;<b>Infy SKY</b> is one of the emerging Indian Elevator company from Belgaum, providing expertise solution in <b>“Advance Moving Technology”</b> Our product range in Elevators include passenger, goods, Hospitals, dumb waiter which also extends to home Elevators as well as parking solutions including stacker as well as escalators.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body3"><b>Infy SKY</b> provides integrated system in design, manufacturing, supply, installation, maintenance and modernisation. It has strong practice to research, develop and innovate their products and systems which aim at providing cost-effective as well as user friendly solutions to their esteemed clients.
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body4"><b>About Company</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body5">We wish to introduce ourselves as one of the pioneer elevators company in the Indian market. Having professionals and technical expert worked in renowned International and National companies from the same industries having satisfactory experience in completed several projects to our esteemed client. With these knowledge and experience in the elevator industry forced us to Launch our own brand <b>Infy SKY</b>.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body6"><b>Our Vision</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body7">&emsp;&emsp;To achieve excellence in vertical transportation and safety customer needs.</td>
                </tr>

                 <tr>
                  <td id="tdPrintTable2Body8"><b>Our Mission</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body9">&emsp;&emsp;At all times maintain and embody the principles of integrity, honesty and quality. These efforts bring prosperity to our business associates and our customers, and robust growth in us.</td>
                </tr>

              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

              <!-- Second Page Print -->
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

              <table id="printTable23">

                <tr>
                  <td id="tdPrintTable2Body10"><b>Quality and Safety</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable2Body11">&emsp;&emsp;<b>Infy SKY</b> keeps its promise for SAFETY, RELIABILITY, COST EFFICIENCY and QUALITY.</td>
                </tr>
                
              </table>

              <table id="printTable3">
                <tr>
                  <td id="tdProduct"><b>THE PRODUCT</b></td>
                </tr>

                <tr>
                  <td><b>ECO</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body1">&emsp;&emsp;This is the basic model of gearless lift with different speed options. This model is suitable for with or without machine room applications. Gearless machines powered by Permanent Magnet Synchronous Motors which provides less power consumption (up to 30%) and Low operating noise levels absolutely comfortable with silent and jerk free ride. Maintenance also less in comparison with Geared machines. It saves cost and space by offering Effective Utilization of shaft. Completely safe with Automatic Rescue Device and Overload as standard.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body2">&emsp;&emsp;Please find enclosed the Vertical Transportation solution for your project. We are confident you will find our proposal in line with your expectation. If you have any queries, please do not hesitate to contact me. The undersigned, backed by the entire <b>Infy SKY</b>, will be responsible for all activities related to this project starting from submission of our offer to the satisfactory handing over the elevator, the undersigned will be your single point of contact.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body3"><b>Enclose with:</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body4">&emsp;&emsp;I. Product Description</td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body5">&emsp;&emsp;II. Scope of work</td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body6">&emsp;&emsp;III. Financial Justification</td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body7">&emsp;&emsp;IV. Commercial Term and Condition (As per Annexure - I) We thank you once again for &emsp;&emsp;&emsp;your interest shown in <b>Infy SKY</b> and look forward to receiving your valued order.
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body8">For more information, kindly Visit our website <b>www.infysky.com</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body8"><b>Yours Sincerely</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body8"><b>For, Infy SKY</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable3Body9"><b>Santosh.K.Yadav</b></td>
                </tr>
              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>


              <!-- Third Page Print -->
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

              <table id="printTable17">
                <tr>
                  <td id="tdProductDescName" align="center"><b>I. Product Description</b></td>
                </tr>
              </table>

              <table id="printTable4Passenger">

                <tr>
                  <td id="tdPrintTable4Border">Technical Data Sheet</td>
                  <td id="tdPrintTable4Border"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Elevator No.</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtElevatorNumberPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Number of Units</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberofUnitsPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <th id="tdPrintTable4Border">Civil Requirements</th>
                  <th id="tdPrintTable4Border"></th>
                </tr>
                <tr>
                  <td id="tdPrintTable4Border">Clear inside shaft (Available)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearShaftPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Pit depth (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPitDepthPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Minimum Floor to Floor Height Required</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMinFloorPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Overhead Height</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtOverheadHeightPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Lintel Height (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLintelHeightPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Lockable Storage Room (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLockableStorageRoomPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Stilt Area under roof (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtStiltAreaPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><b>Elevator Specifications</b></td>
                  <td id="tdPrintTable4Border"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Roted Load</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtRatedLoadPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanPassengerGoods">Number of Passengers</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberPassengerPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Travel</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberofStopsPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Speed of Travel</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtSpeedofTravelPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanDriveSystem">Drive System</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtDriveSystemPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Control</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtControlPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Control Operations</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtControlOperationsPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanIndicators">Indicators</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtIndicatorsPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Position of opening </td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPositionOpeningPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Clear Car Size</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearCarSizePrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Finishing</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinFinishingPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Door</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinDoorPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Landing Door</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLandingDoorPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Clear Opening </td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearOpeningPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Flooring</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinFlooringPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Entrance Door Frame and Finish</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtEntranceDoorFramePrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Safety Systems</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtSafetySystemPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Major Guide Rails for Car</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMajorGuideRailsCarPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanMinorGuideRailsCounter">Minor Guide Rails for Counter</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMinorGuideRailCounterPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Power Requirement</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPowerRequirementPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Conformity</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtConformityPrint" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tableProductDescLastRow"></td>
                </tr>
                
              </table>
              <!-- Goods Table -->
              <table id="printTable4Goods">

                <tr>
                  <td id="tdPrintTable4Border">Technical Data Sheet</td>
                  <td id="tdPrintTable4Border"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Elevator No.</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtElevatorNumberPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Number of Units</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberofUnitsPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <th id="tdPrintTable4Border">Civil Requirements</th>
                  <th id="tdPrintTable4Border"></th>
                </tr>
                <tr>
                  <td id="tdPrintTable4Border">Clear inside shaft (Available)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearShaftPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Pit depth (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPitDepthPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Minimum Floor to Floor Height Required</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMinFloorPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Overhead Height</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtOverheadHeightPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Lintel Height (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLintelHeightPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Lockable Storage Room (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLockableStorageRoomPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Stilt Area under roof (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtStiltAreaPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><b>Elevator Specifications</b></td>
                  <td id="tdPrintTable4Border"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Roted Load</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtRatedLoadPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanPassengerGoods">Number of Passengers</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberPassengerPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Travel</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberofStopsPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Speed of Travel</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtSpeedofTravelPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Control</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtControlPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Control Operations</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtControlOperationsPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Position of opening </td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPositionOpeningPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Clear Car Size</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearCarSizePrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Finishing</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinFinishingPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Door</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinDoorPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Landing Door</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLandingDoorPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Clear Opening </td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearOpeningPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Flooring</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinFlooringPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Entrance Door Frame and Finish</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtEntranceDoorFramePrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Safety Systems</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtSafetySystemPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Major Guide Rails for Car</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMajorGuideRailsCarPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Power Requirement</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPowerRequirementPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Conformity</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtConformityPrintG" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tableProductDescLastRow"></td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>


                
              </table>

              <table id="printTable4Hydraulic">

                <tr>
                  <td id="tdPrintTable4Border">Technical Data Sheet</td>
                  <td id="tdPrintTable4Border"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Elevator No.</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtElevatorNumberPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Number of Units</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberofUnitsPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <th id="tdPrintTable4Border">Civil Requirements</th>
                  <th id="tdPrintTable4Border"></th>
                </tr>
                <tr>
                  <td id="tdPrintTable4Border">Clear inside shaft (Available)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearShaftPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Pit depth (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPitDepthPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Minimum Floor to Floor Height Required</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMinFloorPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Overhead Height</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtOverheadHeightPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Lintel Height (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLintelHeightPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Lockable Storage Room (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLockableStorageRoomPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Stilt Area under roof (Required)</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtStiltAreaPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><b>Elevator Specifications</b></td>
                  <td id="tdPrintTable4Border"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Roted Load</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtRatedLoadPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanPassengerGoods">Number of Passengers</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberPassengerPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Travel</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtNumberofStopsPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Speed of Travel</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtSpeedofTravelPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanDriveSystem">Drive System</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtDriveSystemPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Control</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtControlPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Control Operations</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtControlOperationsPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border"><span id="txtSpanIndicators">Indicators</span></td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtIndicatorsPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Position of opening </td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPositionOpeningPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Clear Car Size</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearCarSizePrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Finishing</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinFinishingPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Door</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinDoorPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Landing Door</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtLandingDoorPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Clear Opening </td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtClearOpeningPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Car Cabin Flooring</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtCarCabinFlooringPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Entrance Door Frame and Finish</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtEntranceDoorFramePrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Safety Systems</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtSafetySystemPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Major Guide Rails for Car</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtMajorGuideRailsCarPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Power Requirement</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtPowerRequirementPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable4Border">Conformity</td>
                  <td id="tdPrintTable4Border"><input type="text" id="txtConformityPrintH" class="text-box" size="75"></td>
                </tr>

                <tr>
                  <td id="tableProductDescLastRow"></td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>
                
              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

              <!-- Fourth Page Print -->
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

              <table id="printTable5">
                <tr>
                  <th id="tdPrintTable5Body1" align="center">II. SCOPE OF WORK</th>
                </tr>

                <tr>
                  <td id="tdPrintTable5Body2"><b>GENERAL CONTRACT REQUIREMENT</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable5Body3">&emsp;&emsp;All statutory permissions for starting, executing, completing and handling over the works from various authorities will be obtained by you. Also, elevator installation will commence after receiving all necessary statutory approvals applicable as per the state laws. Fees or any other payment required to be paid, for concerned liaison for getting above work done will be paid directly by you. While we will co-ordinate for inspections required as per statutory requirements as applicable on the date of this order, any out of pocket expenses will be to your account.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable5Body4"><b>Preparatory work (Your scope of work):</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable5Body5"><b>#. Minor civil work requirements</b></td>
                </tr>

                <tr>
                  <td>
                    <ol id="olPrintTable5Body1">
                      <li>All minor builder work related to the installation of the elevator.</li>
                      <li>Enclosed and Lockable area near the hoist way for storage of material to be provided as per our requirements.</li>
                      <li>Provide us with finished and dry hoist way, machine room, pit and complete the preparatory work as per the norms laid out in the Indian standards 14665-2000.</li>
                      <li>The lobby architrave would need to be carried out on our completing the entrances. Also after the installation of doors, adequate measures would need to be taken to protect the landing fixtures from damage and breakage during the architrave work.</li>
                      <li>Adequate measures need to be taken to prevent water from seeping in to the hoist way.</li>
                      <li>Adequate ventilation for Headroom with rain protected windows or louvers. Temperature of the machine area not be exceeded 45’C</li>
                      <li>White washing and plastering of elevator hoist way before start of installation.</li>
                      <li>Making of buffer blocks in lift pit (Making to be given by <b>Infy SKY</b>, as per the layout).</li>
                      <li>Providing lintels as per our requirements as specified in the layout at each landing.</li>
                      <li>Necessary hoisting beams/hooks need to be provided.</li>
                      <li>Supply and Fixing of pit Ladder</li>
                      <li>Only <b>Infy SKY</b> authorized personnel shall remove the barricades.</li>
                      <li>Fascia for Flush hoist way walls free of setbacks or projections.</li>
                      <li>Full height Fascia to be provided where the distance between car still to front wall shaft inside is more than 135mm.</li>

                    </ol>
                  </td>
                </tr>

                <tr>
                  <td><b id="tdPrintTable5Body5">#. Electrical Work and Requirements:</b></td>
                </tr>

                <tr>
                  <td>
                    <ol id="olPrintTable5Body1" start="15">
                      <li>The necessary electric and services work would be in your scope of work.</li>
                      <li>Single and three phase power supply would be required as per the Indian standard.</li>
                      <li>In his power is not available in quantity quality you need to provide us with alternative source of power supply through a generator during our commissioning work.</li>
                      <li>Adequate lighting in lift shift lobby and store room shall be provided as per <b>Infy SKY</b> layout.</li>
                    </ol>
                  </td>
                </tr>

              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

              <!-- Fourth Page Print -->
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

              <table id="printTable18">

                <tr>
                  <td><b id="tdPrintTable5Body5">#. Storage requirements for Lift materials</b></td>
                </tr>

                <tr>
                  <td>
                    <ol id="olPrintTable5Body1" start="19">
                      <li>Availability and position of storage room with weather protection and locking arrangement till the complete handover to the building owner this required at first in the vicinity of the shafts the store room shall have adequate lighting arrangement with the power plug of 15Amp capacity and ventilation storage. Area should be safe dry lockable and weatherproof.</li>
                      <li>Storage for heavy materials like guide rails machine CWT frame, car package. This area should be accessible by forklift and truck and should be protected from rains and water logging. This year I should be within a radius of 50 feet from the lift shafts.</li>
                    </ol>
                  </td>
                </tr>

                <tr>
                  <td><b id="tdPrintTable5Body5">#. Scaffolding</b></td>
                </tr>

                <tr>
                  <td>
                    <ol id="olPrintTable5Body1" start="21">
                      <li>Scaffolding to be provided as per <b>Infy SKY</b> requirement. Incase scaffolding is in scope site readiness that is civil work is lift shaft and electrical enabling should be done by using your own scaffolding.</li>
                      <li>For 12 15-16 passenger elevators where shop walls are in brick necessary arrangements for fixing bricks fixation plate including scaffolding fixing and finishing of plates on opposite wall need to be provided by customer</li>
                      <li>Service pipes ventilation duct electrical conduits etc for other purpose are not allowed to running lift well.</li>
                      <li>The highest weight should be without any projection and recession from shaft top slab to the pit floor.</li>
                    </ol>
                  </td>
                </tr>

              </table>

              <table id="printTable6">
                <tr>
                  <td id="tdPrintTable6Body1"><b>III.FINANCIAL JUSTIFICATION</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable6Body2">Our proposition for the delivery, Complete installation and testing of Elevators as described in this offer will be under taken at the following conditions. The prices at in INR.</td>
                </tr>
                <tr>
                  <td id="ssShow"><input type="text" id="txtSSHead" size="80" class="text-box"></td>
                </tr>
              </table>

              <table id="printTable7">
                <tr>
                  <td id="tdPrintTable7Border">List of Items</td>
                  <td id="tdPrintTable7Border">Product Line</td>
                  <td id="tdPrintTable7Border"><span id="txtSpanPassengerGoods1">Number of Passengers</span></td>
                  <td id="tdPrintTable7Border">Stops</td>
                  <td id="tdPrintTable7Border">Qty</td>
                  <td id="tdPrintTable7Border">Price Validity</td>
                  <td id="tdPrintTable7Border">Handover Validity</td>
                  <td id="tdPrintTable7Border">Basic Value (Exclusive of taxes)</td>
                  <td id="tdPrintTable7Border">GST 18 %</td>
                </tr>

                <tr>
                  <td id="tdPrintTable7Border"><input type="text" id="txtListofItemsPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtProductLinePrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtNumberofPassengerPrint" class="text-box" size="10"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtStopsPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtQTYPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtPriceValidityPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtHandoverValidityPrint" class="text-box" size="8"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtBasicValuePrint" class="text-box" size="16"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtGSTPrint" class="text-box" value="Extra" size="5"></td>
                </tr>
              </table>

              <table id="printTable8">
                <tr>
                  <td id="tdPrintTable8Border"><input type="text" id="txtTotalPricePrint" class="text-box" size="115"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable8Border"><input type="text" id="txtTotalPriceInWordsPrint" class="text-box" size="115"></td>
                </tr>

                <!-- MS Table Starts -->
                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td id="msShow"><input type="text" id="txtMSHead" size="80" class="text-box"></td>
                </tr>
              </table>

              <table id="printTable29" class="msLabelStartPrint">
                <tr>
                  <td id="tdPrintTable7Border">List of Items</td>
                  <td id="tdPrintTable7Border">Product Line</td>
                  <td id="tdPrintTable7Border"><span id="txtSpanPassengerGoods2">Number of Passengers</span></td>
                  <td id="tdPrintTable7Border">Stops</td>
                  <td id="tdPrintTable7Border">Qty</td>
                  <td id="tdPrintTable7Border">Price Validity</td>
                  <td id="tdPrintTable7Border">Handover Validity</td>
                  <td id="tdPrintTable7Border">Basic Value (Exclusive of taxes)</td>
                  <td id="tdPrintTable7Border">GST 18 %</td>
                </tr>

                <tr>
                  <td id="tdPrintTable7Border"><input type="text" id="txtListofItemsMSPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtProductLineMSPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtNumberofPassengerMSPrint" class="text-box" size="10"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtStopsMSPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtQTYMSPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtPriceValidityMSPrint" class="text-box" size="5"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtHandoverValidityMSPrint" class="text-box" size="8"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtBasicValueMSPrint" class="text-box" size="16"></td>
                  <td id="tdPrintTable7Border"><input type="text" id="txtGSTMSPrint" class="text-box" value="Extra" size="5"></td>
                </tr>
              </table>

              <table id="printTable30" class="msLabelStartWordsPrint">
                <tr>
                  <td id="tdPrintTable8Border"><input type="text" id="txtTotalPriceMSPrint" class="text-box" size="115"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable8Border"><input type="text" id="txtTotalPriceInWordsMSPrint" class="text-box" size="115"></td>
                </tr>
              </table>

              <table id="printTable9">
                <tr>
                  <td id="tdPrintTable9Body1"><b>Note: Shaft Construction will be Customer Scope.</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable9Body2">Note: The above price is inclusive of all prevailing taxes, duties and levies.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable9Body3">Commercial Terms and Conditions for Contract.</td>
                </tr>

              </table>

              <table id="printTable31">
                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>
              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

                <!-- Fourth Page Print -->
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

              <table id="printTable19">
                <tr>
                  <td id="tdPrintTable9Body4"> <b>1. Payment Terms</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable9Body4">&emsp;60% on order reception</td>
                </tr>

                <tr>
                  <td id="tdPrintTable9Body4">&emsp;30% before Start of Production Notice 10% on end of Installation</td>
                </tr>

                <tr>
                  <td id="tdPrintTable9Body5">&emsp;18% GST Extra</td>
                </tr>

                <tr>
                  <td id="tdPrintTable9Body6">Irrespective of any delay in building completion, availability of permanent power supply or by any cause beyond our control the final payment will be due to us within 60 days from the date of intimation that the material the material is at warehouse.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable19Body1">Payment Acceptance only through <b>Cheque/DD/NEFT/RTGS</b> In Favour of <b>Infy SKY</b></td>
                </tr>
              </table>

              <table id="printTable10">
                <tr>
                  <td align="center" id="tdPrintTable10Border"><b>Account Number</b></td>
                  <td align="center" id="tdPrintTable10Border"><b>Bank Name</b></td>
                  <td align="center" id="tdPrintTable10Border"><b>Branch Name</b></td>
                  <td align="center" id="tdPrintTable10Border"><b>IFSC Code</b></td>
                </tr>

                <tr>
                  <td width="200" align="center" id="tdPrintTable10Border">054763300000370</td>
                  <td width="200" align="center" id="tdPrintTable10Border">Yes Bank</td>
                  <td width="200" align="center" id="tdPrintTable10Border">Club Road</td>
                  <td width="200" align="center" id="tdPrintTable10Border">YESB0000547</td>
                </tr>
              </table>

              <table id="printTable11">
                <tr>
                  <td id="tdPrintTable11Body1"><b>2. Taxes and Duties</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable11Body2">Quoted prices are inclusive of the taxes and duties prevailing on the date of this proposal. The prevailing rate of VAT (and additional taxes if any) and service tax rates are as displayed in the below table.
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable11Body3">Break Up of Total Price (Inclusive of Tax) New Installation</td>
                </tr>
              </table>

              <table id="printTable12">
                <tr>
                  <td align="center" id="tdPrintTable12Border" width="50"><b>Sl No</b></td>
                  <td align="center" id="tdPrintTable12Border" width="300"><b>Particulars</b></td>
                  <td align="center" id="tdPrintTable12Border" width="400"><b>Amount</b></td>
                </tr>

                <tr>
                  <td align="center" id="tdPrintTable12Border">1</td>
                  <td id="tdPrintTable12Border">Total Material Value</td>
                  <td id="tdPrintTable12Border"><input type="text" id="txtTotalMaterialValuePrint" size="60"></td>
                </tr>

                <tr>
                  <td align="center" id="tdPrintTable12Border">2</td>
                  <td id="tdPrintTable12Border">Add GST 18%</td>
                  <td id="tdPrintTable12Border"><input type="text" id="txtTotalMaterialGSTPrint" size="60"></td>
                </tr>

                <tr>
                  <td align="center" id="tdPrintTable12Border">3</td>
                  <td id="tdPrintTable12Border">Transportation of Material Supply</td>
                  <td id="tdPrintTable12Border"><input type="text" id="txtTransportationValuePrint" size="60"></td>
                </tr>

                <tr>
                  <td align="center" id="tdPrintTable12Border"></td>
                  <td id="tdPrintTable12Border">Add GST 18%</td>
                  <td id="tdPrintTable12Border"><input type="text" id="txtTransportationGSTValuePrint" size="60"></td>
                </tr>

                <tr>
                  <td align="center" id="tdPrintTable12Border">4</td>
                  <td id="tdPrintTable12Border">Installation Testing & Commissioning</td>
                  <td id="tdPrintTable12Border"><input type="text" id="txtInstallationTestingPrint" size="60"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable12Border"></td>
                  <td id="tdPrintTable12Border"><b>Grand Total (Inclusive of all taxes)</b></td>
                  <td id="tdPrintTable12Border"><input type="text" id="txtGrandTotalPrint" size="60"></td>
                </tr>


              </table>

              <table id="printTable13">
                <tr>
                  <td id="tdPrintTable13Body1">Any increase in the personal taxation structure of introduction of additional taxes by the state /Central (including but not limited to excise duty)/ local Authorities will be borne by you. If any levy, taxes, duties, or control, applicable at the time of accepting this work order is revised.  Reviewed, renamed, and modified in any manner whatsoever till the time of execution and completion of work order, then the increase will be exclusively borne by you.
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable13Body2"><b>3. Validity</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable13Body3">This offer is not subjected to any variation and is firm and valid for your acceptance within 60 days of this offer date. On acceptance of the offer, the contract is valid for Handover. After completion of installation after the price validity date, the price and delivery terms must be renegotiated.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable13Body4"><b>4. Dispatch and Installation</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable13Body5">Delivery of material shall be 45days from the release for ordering of materials, approval of layout, technical specifications and full compliances of contractual payment terms whichever is later. Installation of each unit shall be completed in 45days from the date of start of installation work at site, provided all our request mentioned in the preparatory work are adhered to contractual terms complied.
                  </td>
                </tr>

              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

                <!-- Fourth Page Print -->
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

              <table id="printTable20">
                <tr>
                  <td id="tdPrintTable20Body1"><b>5. Free Maintenance.</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable20Body2">The free maintenance period of 12 months comments from the date of initiation to you the physical completion of installation the date of commencement of free maintenance will be remain unchanged respective of any delay in building completion in availability of permanent power supply inspection taking over off coming Singh use of the elevator the terms and conditions specified in this offer shall on acceptance by both parties constituted legal binding agreement between <b>Infy SKY</b> Belgaum Karnataka.</td>
                </tr>

              </table>

              <table id="printTable14">


                <tr>
                  <td id="tdPrintTable14Border" width="200">Name of Customer</td>
                  <td id="tdPrintTable14Border" width="500"><input type="text" id="txtNameofCustomerPrint" class="text-box" size="90"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border">Project Name</td>
                  <td id="tdPrintTable14Border"><input type="text" id="txtProjectNamePrint" class="text-box" size="90"></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border"><span id="spanSitePermanentAddress">Site Address</span></td>
                  <td id="tdPrintTable14Border"><textarea id="txtSitePermanentAddress" rows="3"></textarea></td>
                </tr>

              </table>

              <table id="printTable25">
                <tr>
                  <td><b>Order confirmation and Accepted: </b></td>
                </tr>
              </table>

              <table id="printTable24">
                <tr>
                  <td id="tdPrintTable14Border1" width="400">For and on Behalf of:</td>
                  <td id="tdPrintTable14Border1" width="400">For and on behalf of <b>Infy SKY</b>:</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border2"></td>
                  <td id="tdPrintTable14Border2"><b>R/O 471, 1ST Floor,  2nd Main, 1st Cross</b></td>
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

              <table id="printTable15">
                <tr>
                  <td id="tdPrintTable15Body1"><b>IV. COMMERCIAL TERMS AND CONDITIONS</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable15Body2"><b>1. Taxes and Duties</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable15Body3">Quoted prices are inclusive of the taxes and duties prevailing on the date of proposal. Any increase in the present taxation structure or introduction of additional taxes by the State / Central (including but not limited to excise duty/ local authorities will be by you. If any levy, taxes, duties, or octrol, applicable at the time of accepting this work order is revised, reviewed and renamed, modified in any manner whatsoever till the time of execution and completion of work order. Then the increase will be exclusively borne by the customer.</td>
                </tr>

                

              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

                <!-- Fourth Page Print -->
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

              <table id="printTable22">

                <tr>
                  <td></td>
                </tr>

                <tr>
                  <td id="tdPrintTable15Body4"><b>2. Price Variation</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable15Body5">The price variation the price quoted is based on the raw materials / components and labour cost as on the date of the proposal. </td>
                </tr>

                <tr>
                  <td id="tdPrintTable15Body6"><b>3. Warranty</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable22Body1">The warranty is for a period of 18 months from the date of installation from <b>Infy SKY</b> that material is at warehouse for 12 months from the intimation to the customer of the physical completion of installation whichever is earlier the warranty covers component defeats and does not intend to cover at any time any damages caused by vandalism, riots theft, negligence, rain, fire, rodents, pests, acts of nature and God, absence of stable and permanent power supply according to is 14655(Part 2/sec 1):2000 Clause 5.2, improper use, use during construction or any cause beyond <b>Infy SKY</b> control, including normal wear and tear. Warning shall be void in case of tempering and /or if the equipments are installed, maintained is serviced by a technician not authorized by <b>Infy SKY</b>. In all the above cases <b>Infy SKY</b> will not be liable to the customer or to any other person to whomsoever, in respect any loss or damage or delay caused, including liquidated damages.</td>
                </tr>

              </table>

              
              <table id="printTable21">
                <tr>
                  <td id="tdPrintTable21Body1"><b>4. Free Maintenance</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body2">The free maintenance is for a period of 12 months and comments from the date of intimation to you of the physical completion of installation the date of commencement of free maintenance will remain unchanged irrespective of any delay in building completion unavailability of permanent power supply inspection taking over or coming use of the elevator.</td>
                </tr>

              
                <tr>
                  <td id="tdPrintTable21Body3"><b>5. Statutory Permissions from the various Authorities</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body4">All statutory permission from various authorities secretary permission for starting / executive completing and handing over the work from various authorities including PWD shall be obtained by the customer fees of any other physical required to be paid for concerned liaison for getting above work done shall be paid directly by the customer. While <b>Infy SKY</b> will co-ordinate for or inspections required as per Statutory requirements as applicable on the date of contract any fees charges pertinent license Inspectorates and incident charges for getting works 35 and alternative expenses will be to the customer’s account.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body5"><b>6. Validity</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body6">After the expiry of equipment for / contract validity date except for reasons so lonely attributable to increase chi price and dispatch terms must be renegotiated within 90 days failing which termination as per clause 13 shall be applicable.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body7"><b>7. Preparatory Work</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body8">All civil and electrical preparatory work shall remain in customer's scope. Customer service responsible to provide</td>
                </tr>

                <tr>
                  <td>
                    <ul id="tdPrintTable21Body9">
                      <li>A finished dry and moist Hue and machine room as side out in the Indian standards 14665: 2000</li>
                      
                    </ul>
                  </td>
                </tr>
              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

                <!-- Fourth Page Print -->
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

              <table id="printTable26">

                <tr>
                  <td>
                    <ul id="tdPrintTable21Body9">
                      <li>Single phase MCB withELCB fixed as per <b>Infy SKY</b>’s approved GAD.</li>
                      <li>Three phase MCB/RCBO with ELCB  fixed as per <b>Infy SKY</b>’s' GAD</li>
                      <li>Proper lightning available in shaft, work area and store room.</li>
                      <li>Service pipe ventilation dogs electrical etc, for other purposes are not allowed to run in lift well</li>
                      <li>Provision of scaffolding hosting beam and pit ladder.</li>
                      <li>Architrave fixing and final finishing to be done after fixing of doors and door frames on the floor. </li>
                      <li>Smoke cut-out of 300 mm X 300mm with aluminum louver and mesh.</li>
                    </ul>
                  </td>
                </tr>

                <tr>
                  <td>
                    <ul id="tdPrintTable21Body9">
                      <li>Full length fascia where the distance between car still to front wall shaft inside is more than 135 mm.</li>
                      <li>Pit floor should be strong enough to bear the load per GAD.</li>
                      <li>RCC  soccics for fixing car and counter weight buffers</li>
                      <li>Adequate dry, safe, lockableand weather-proof storage space in the proximity of the Hoist way. </li>
                      <li>Adequate coverage against any damage, pilferage of theft at site for the materials at customers site and kept in the designated storage area allocated by the customer, as all such storage and safeguarding risk shall be to the customers account.</li>
                      <li>Electrical Rubber Mat – 2</li>
                      <li>Free Extinguisher ABC – 1</li>
                      <li>In case of Machine Room Holes Cutting and Chipping provide by the customer.</li>
                      <li>Shaft reduction channel provide by the customer as per <b>Infy SKY</b>’s GAD.</li>
                      <li>Machine fixing ISMB Provide by the customer as per <b>Infy SKY</b>’s GAD</li>
                    </ul>
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body10"><b>8. Dispatch of material, Installation and Acceptance</b></td>
                </tr>

                <tr>
                  <td>
                    <ol type="a">
                      <span id="tdPrintTable21Body11"><b>a. Dispatch</b></span><br>
                      <span id="tdPrintTable21Body12"><b>Infy SKY</b> shall give release for ordering the materials only if following conditions at site are meet</span>
                      <ul id="tdPrintTable21Body13">
                        <li>Approval of Infy SKY’s GAD from the Customer</li>
                        <li>Availability of “A“ Form documents from the customer for Submission to PWD / Inspection Authorities.</li>
                        <li>Fulfillments of Payment Terms against release for ordering of materials. In case above conditions are not meet and not made ready as per the above requirements, <b>Infy SKY’s</b> reserves the right to differ date of dispatch of materials and subsequent activities. In such an event a fresh completion date will be depending upon the minimum installation period required.</li>
                      </ul>
                    </ol>
                  </td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
               

              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

                <!-- Fourth Page Print -->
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

              <table id="printTable27">

                <tr>
                  <td>
                    <ol type="a">
                      
                      <span id="tdPrintTable21Body14"><b>b. Installation</b></span><br>
                      <span id="tdPrintTable21Body15"><b>Infy SKY’s</b> shall start installation Work only if following conditions are met.</span>
                      <ul id="tdPrintTable21Body16">
                        <li>Completion of all technical activities at site as per <b>Infy SKY</b> Checklist.</li>
                        <li><b>Fulfillment of Payment Terms as agreed upon by the parties. In case the site is not made ready as per the checklist even after weeks of dispatch of materials at site. Remobilization of 12 shall be applicable</b></li>
                      </ul>
                      <span id="tdPrintTable21Body17"><b>c. Acceptance</b></span>
                      <ul id="tdPrintTable21Body18">
                        <li>If the job of any portion is ready for delivery of performances and cannot be delivered due to reasons beyond <b>Infy SKY</b> control. Acceptance of Customer shall be deemed to have taken place upon notification to customer of readiness for delivery or performance.</li>
                      </ul>
                    </ol>
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body19"><b>9. Delayed payments and demurrages </b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body20">If in case <b>Infy SKY</b> elevator fails to handover the Elevator/Escalator(s)on specified handover validity then <b>Infy SKY</b> shall extend the maintenance/ Warranty validity for the time delayed.</td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body21"><b>10. Ownership of Material</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body22">Till the final payment is made the customer cannot claim right of ownership of lien over any materials. The <b>Infy SKY</b> shall have the right to take back / retain the possession of the same or any part their off at the customers cost. In case the payment is not made as per terms of the Contract. <b>Infy SKY </b> have the right to dismantle its equipment’s and takes the materials supplied back in its possession. </td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body24">Prejudice to its legal right to recover the unpaid amounts, interests, legal expenses and the incurred in dismantling the equipment’s logistics cost of moving the same, labour cost arising with such dismantling / moving and all the applicable taxes / duties/ cases. <b>Infy SKY</b> is not bound to furnish by documentary proof in support of such recoveries. The depreciation in the value of the material / resale value shall also be taken into account. In the event this class is applied, it is agreed between the parties to contract that all the dispatched material and installed parts here under shall be removed without any material damage to the property to which it is attached and <b>Infy SKY</b> retain the title of thereto until final payment is made by the customer under the contract. Any unutilized material, packing material etc, remaining after completion the job shall remain the property of <b>Infy SKY</b>, Who shall have the right to take back such material.</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                </tr>
                
              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

                <!-- Fourth Page Print -->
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

              <table id="printTable28">

                <tr>
                  <td id="tdPrintTable21Body25"><b>11. Right to use</b><br>
                    &emsp;&emsp;Neither the customer nor any 3rd party shall be entitled to use the elevator / escalators for any purpose whatsoever print.
                    <ul id="tdPrintTable21Body25">
                      <li>The formal written hand over later by <b>Infy SKY</b> to the customer.</li>
                      <li>The receipt of the full and final payment by <b>Infy SKY</b>.</li>
                      <li>The building construction being completed.</li>
                      Any unauthorised use or attempt of unauthorised use shall tender the warranty and free maintenance period null and void and all the subsequent aspects their off shall be solely at the customers own cost and risk.
                    </ul>
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body25"><b>12. Remobilization and Reconditioning Charges</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body26">In case the Elevator / escalator job is stopped for more than 4 weeks in between due to  any reasons not attributable to <b>Infy SKY</b>, including unavailability of  power supply etc, remobilization charges  of 2%  of total contract value is asked to restart the job. This would need to be paid upfront before restart of any siteactivity. In case if the material is in a non workable condition or pilferage reconditioning or replacement cost shall be to the customer’s account.</td>
                </tr>


                <tr>
                  <td id="tdPrintTable21Body27"><b>13. Termination of Contract</b><br></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body28">
                    In the event of cancellation of contract by the customer, <b>Infy SKY</b> in addition to applicable taxes. Shall be charging from the customer as follows.
                    <ul>
                      <li>Acceptance of Proposal- 60% of the contract value</li>  
                      <li>Before Start of Production notice- 30% of the contract value.</li>  
                      <li>After start of installation – 5% of the commissioning and installation charges.</li>
                      <li>After the Handover of Escalator(s)/ Elevator(s)- 5% of the Contract Commissioning and installation charges. Upon the cancelation or termination of the contract by the customer prior to the installation, the customer cannot claim right of ownership or lean over any materials irrespective of the percentage of contract value paid. <b>Infy SKY</b> shall be entitled to take back / reclaim possession of the materials or any part thereof.</li>
                    </ul>
                  </td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body29"><b>14. Payment and free Maintenance for multiple units</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body30">Every elevator / Escalators in a contract of multiple units will be considered as individual equipments. The commencement of free maintenance and final payment for each elevators / escalators will not be linked to any other unit of the Group or of the Contract. <b>Infy SKY</b> shall be entitled to demand payment and commence free maintenance period as when each unit is physically complete. <b>Infy SKY</b> shall have the right to suspend the installation activities for other units in the group, due to delay in the final payment of the earlier unit. <b>Infy SKY</b> shall also have right to change the dispatch and installation schedule of the full project if the payment is not received as per the terms of the contract <b>Infy SKY</b> shall not be responsible for any delay due to the above circumstances.</td>
                </tr>

              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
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

              <table id="printTable24">
                <tr>
                  <td id="tdPrintTable21Body31"><b>15. Liability</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable21Body32">All liabilities of <b>Infy SKY</b> regardless whether under the contract, tort, strict liability or any other theory shall cease at the end of the warranty period. <b>Infy SKY</b> shall under no circumstances be liable for any loss of use or production, loss of profit, interest or revenues, loss of data or for any indirect or consequential damages or losses. The maximum liability of <b>Infy SKY</b> to the customer under or in connection with the contract shall in no event be higher than 50% of the contract price actually received by <b>Infy SKY</b>. The limitations of liability under this clause shall also apply for <b>Infy SKY</b> direction, employs, subcontractors, agents, licensors or any of their employees.</td>
                </tr>
              </table>


              <table id="printTable24">
                <tr>
                  <td id="tdPrintTable14Border1" width="400">For and on Behalf of:</td>
                  <td id="tdPrintTable14Border1" width="400">For and on behalf of <b>Infy SKY</b>:</td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border2"></td>
                  <td id="tdPrintTable14Border2"><b>R/O 471, 1ST Floor,  2nd Main, 1st Cross</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border3"></td>
                  <td id="tdPrintTable14Border3"><b>Sadashiv Nagar Belagavi - 590001</b></td>
                </tr>

                <tr>
                  <td id="tdPrintTable14Border4">&emsp;</td>
                  <td id="tdPrintTable14Border4">&emsp;</td>
                </tr>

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

              <table id="printTable24">

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td id="lastRowThanking">Thanking You</td>
                </tr>

                <tr>
                  <td id="lastRowThankingCompanyName"><b>Infy SKY</b></td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>

                <tr>
                  <td>&nbsp;</td>
                </tr>
               
              </table>

              <table id="printFooter">
                <tr>
                  <td width="300"><i class="fa fa-globe" aria-hidden="true"></i> &emsp;www.infysky.com</td>
                  <td width="300">&emsp;&emsp;&nbsp;<i class="fa fa-envelope-o"></i> &emsp;info@infysky.com</td>
                  <td width="300">&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<i class="fa fa-phone"></i> &emsp;+91 886 145 5599</td>
                </tr>
              </table>

            </div>
              
</body>

</html>