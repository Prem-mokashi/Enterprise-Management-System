

 function convertAmount(amount) {

    var words = new Array();
    words[0] = '';
    words[1] = 'One';
    words[2] = 'Two';
    words[3] = 'Three';
    words[4] = 'Four';
    words[5] = 'Five';
    words[6] = 'Six';
    words[7] = 'Seven';
    words[8] = 'Eight';
    words[9] = 'Nine';
    words[10] = 'Ten';
    words[11] = 'Eleven';
    words[12] = 'Twelve';
    words[13] = 'Thirteen';
    words[14] = 'Fourteen';
    words[15] = 'Fifteen';
    words[16] = 'Sixteen';
    words[17] = 'Seventeen';
    words[18] = 'Eighteen';
    words[19] = 'Nineteen';
    words[20] = 'Twenty';
    words[30] = 'Thirty';
    words[40] = 'Forty';
    words[50] = 'Fifty';
    words[60] = 'Sixty';
    words[70] = 'Seventy';
    words[80] = 'Eighty';
    words[90] = 'Ninety';
    amount = amount.toString();
    // alert(amount);
    var atemp = amount.split(".");
    // alert(atemp);
    var number = atemp[0].split(",").join("");
    var n_length = number.length;
    // alert(n_length);
    var words_string = "";
    // var str = "Rupees only";
    if (n_length <= 9) {
        var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        var received_n_array = new Array();
        for (var i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
            // alert(received_n_array[i]);
        }
        for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (var i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (var i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
                // alert(value);
            } else {
                value = n_array[i];
                // alert(value);
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Crores ";
            }
            // alert(i);
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Lakhs ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "Hundred and ";
            } else if (i == 6 && value != 0) {
                words_string += "Hundred ";
            }
        }
        words_string = words_string.split("  ").join("  ");
      
    }

    var res = words_string.substring(0, 9);
    var res1 = words_string.substring(9);

     if(res === "One Lakhs") {
            // alert("Got");
            var lclNewValue1 = words_string.replace(words_string, "One Lakh ");
            var lclNewValue = lclNewValue1 +""+ res1; 
        } else {
            // alert("Not Got");
            var lclNewValue = words_string;

        }
        // alert(lclNewValue);
    return lclNewValue;
}


function printData() {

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

    if($("#txtToMobileNumber").val().length < 10) {
        alert("Please Enter 10 Digits of Mobile Number");
        $("#txtToMobileNumber").focus();
        return false;
    }

    if(!$('input[name="txtAgree"]').is(':checked')) {
        alert("Please Accept the Content is verified");
        return false;
    }


    if($("#txtCheckPermanent").prop("checked") == true) {
        $("#spanSitePermanentAddress").text("Permanent Address");
        $("#txtSitePermanentAddress").val($("#txtPermanentAddress").val());
    } else {
        $("#spanSitePermanentAddress").text("Site Address");
        $("#txtSitePermanentAddress").val($("#txtSiteAddress").val());
    }

    $("#txtNameofCustomerPrint").val($("#txtNameofCustomer").val());
    $("#txtProjectNamePrint").val($("#txtProjectName").val());

	var monthNames = [
	    "Jan", "Feb", "Mar",
	    "Apr", "May", "June", "July",
	    "Aug", "Sep", "Oct",
	    "Nov", "Dec"
  	];


	$("#txtQuotationNoPrint").val($("#txtQuotationNo").val());
	var lclFullDate = $("#txtDate").val();
	var lclYear = lclFullDate.substring(0,4);
	var lclMonth1 = lclFullDate.substring(5,7);
	var lclMonth = monthNames[lclMonth1 - 1];
	var lclDate = lclFullDate.substring(8,10);
	var lclPrintDate = lclDate +" "+ lclMonth +" "+ lclYear; 

	$("#txtDatePrint").val(lclPrintDate);
	$("#txtToCustomerNamePrint").val($("#txtToCustomerName").val());
	$("#txtToAreaPrint").val($("#txtToArea").val());
	$("#txtToCityPrint").val($("#txtToCity").val());
	$("#txtSubjectPrint").val($("#txtSubject").val());
	
	$("#txtListofItemsPrint").val($("#txtListofItems").val());
	$("#txtProductLinePrint").val($("#txtProductLine").val());
	$("#txtNumberofPassengerPrint").val($("#txtPassenger").val());
    // $("#txtPassenger").val($("#txtNumberofPassengerPrint").val());
	$("#txtStopsPrint").val($("#txtStops").val());
	$("#txtQTYPrint").val($("#txtQTY").val());
	$("#txtPriceValidityPrint").val($("#txtPriceValidity").val());
	$("#txtHandoverValidityPrint").val($("#txtHandoverValidity").val());
	$("#txtBasicValuePrint").val($("#txtBasicValue").val());
	// SS
	var lclAmount = parseInt($("#txtBasicValue").val());
	var lclAmountInWords = convertAmount(lclAmount);
	$("#txtTotalPricePrint").val("Total Price (in Figure) "  + parseInt($("#txtBasicValue").val()) + " + GST 18%");
	$("#txtTotalPriceInWordsPrint").val("Total Price (in Words) " + lclAmountInWords + "Rupees");
    // MS
    $("#txtStopsMSPrint").val($("#txtStops").val());
    $("#txtQTYMSPrint").val($("#txtQTY").val());
    $("#txtPriceValidityMSPrint").val($("#txtPriceValidity").val());
    $("#txtHandoverValidityMSPrint").val($("#txtHandoverValidity").val());
    $("#txtBasicValueMSPrint").val($("#txtBasicValueMS").val());
    $("#txtListofItemsMSPrint").val($("#txtListofItems").val());
    $("#txtProductLineMSPrint").val($("#txtProductLine").val());
    $("#txtNumberofPassengerMSPrint").val($("#txtPassenger").val());

    var lclAmount1 = parseInt($("#txtBasicValueMS").val());
    var lclAmountInWords1 = convertAmount(lclAmount1);
    $("#txtTotalPriceMSPrint").val("Total Price (in Figure) "  + parseInt($("#txtBasicValueMS").val()) + " + GST 18%");
    $("#txtTotalPriceInWordsMSPrint").val("Total Price (in Words) " + lclAmountInWords1 + "Rupees");
    // alert(parseFloat($("#txtTotalMaterialValue").val()));
    $("#txtTotalMaterialValuePrint").val(parseFloat($("#txtTotalMaterialValue").val()) == "0.00" ? " " : $("#txtTotalMaterialValue").val());
    $("#txtTotalMaterialGSTPrint").val(parseFloat($("#txtTotalMaterialGST").val()) == "0.00" ? "" : $("#txtTotalMaterialGST").val());
    $("#txtTransportationValuePrint").val(parseFloat($("#txtTransportationValue").val()) == "0.00" ? "" : $("#txtTransportationValue").val());
    $("#txtTransportationGSTValuePrint").val(parseFloat($("#txtTransportationGSTValue").val()) == "0.00" ? "" : $("#txtTransportationGSTValue").val());
    $("#txtInstallationTestingPrint").val(parseFloat($("#txtInstallationTesting").val()) == "0.00" ? "" : $("#txtInstallationTesting").val());
    // alert(lclTotalMaterialValue);
    $("#txtGrandTotalPrint").val(parseFloat($("#txtTotalMaterialValue").val()) + parseFloat($("#txtTotalMaterialGST").val()) + parseFloat($("#txtTransportationValue").val()) + parseFloat($("#txtTransportationGSTValue").val()) + parseFloat($("#txtInstallationTesting").val()));

    $("#txtGrandTotal").val(parseFloat($("#txtTotalMaterialValue").val()) + parseFloat($("#txtTotalMaterialGST").val()) + parseFloat($("#txtTransportationValue").val()) + parseFloat($("#txtTransportationGSTValue").val()) + parseFloat($("#txtInstallationTesting").val()));

    if($("#txtGrandTotalPrint").val() == "0") {
        $("#txtGrandTotalPrint").val('');
    } else {
        $("#txtGrandTotalPrint").val(parseFloat($("#txtTotalMaterialValue").val()) + parseFloat($("#txtTotalMaterialGST").val()) + parseFloat($("#txtTransportationValue").val()) + parseFloat($("#txtTransportationGSTValue").val()) + parseFloat($("#txtInstallationTesting").val()));
    }

    if($("#txtGrandTotal").val() == "0") {
        $("#txtGrandTotal").val('');
    } else {
        $("#txtGrandTotal").val(parseFloat($("#txtTotalMaterialValue").val()) + parseFloat($("#txtTotalMaterialGST").val()) + parseFloat($("#txtTransportationValue").val()) + parseFloat($("#txtTransportationGSTValue").val()) + parseFloat($("#txtInstallationTesting").val()));
    }

    if($("#txtCheckPassenger").prop("checked") == true) {

        // Table Print
        $("#txtElevatorNumberPrint").val($("#txtElevatorNumber").val());
        $("#txtNumberofUnitsPrint").val($("#txtNumberofUnits").val());
        $("#txtClearShaftPrint").val($("#txtClearShaft").val());
        $("#txtPitDepthPrint").val($("#txtPitDepth").val());
        $("#txtMinFloorPrint").val($("#txtMinFloor").val());
        $("#txtOverheadHeightPrint").val($("#txtOverheadHeight").val());
        $("#txtLintelHeightPrint").val($("#txtLintelHeight").val());
        $("#txtLockableStorageRoomPrint").val($("#txtLockableStorageRoom").val());
        $("#txtStiltAreaPrint").val($("#txtStiltArea").val());
        $("#txtRatedLoadPrint").val($("#txtRatedLoad").val());
        $("#txtNumberPassengerPrint").val($("#txtNumberPassenger").val());
        $("#txtNumberofStopsPrint").val($("#txtNumberofStops").val());
        $("#txtSpeedofTravelPrint").val($("#txtSpeedofTravel").val());
        $("#txtDriveSystemPrint").val($("#txtDriveSystem").val());
        $("#txtControlPrint").val($("#txtControl").val());
        $("#txtControlOperationsPrint").val($("#txtControlOperations").val());
        $("#txtIndicatorsPrint").val($("#txtIndicators").val());
        $("#txtPositionOpeningPrint").val($("#txtPositionOpening").val());
        $("#txtClearCarSizePrint").val($("#txtClearCarSize").val());
        $("#txtCarCabinFinishingPrint").val($("#txtCarCabinFinishing").val());
        $("#txtCarCabinDoorPrint").val($("#txtCarCabinDoor").val());
        $("#txtLandingDoorPrint").val($("#txtLandingDoor").val());
        $("#txtClearOpeningPrint").val($("#txtClearOpening").val());
        $("#txtCarCabinFlooringPrint").val($("#txtCarCabinFlooring").val());
        $("#txtEntranceDoorFramePrint").val($("#txtEntranceDoorFrame").val());
        $("#txtSafetySystemPrint").val($("#txtSafetySystem").val());
        // document.getElementById('tdPrintTable4BorderSafety').innerHTML = document.getElementById('txtSafetySystem').value;
        $("#txtMajorGuideRailsCarPrint").val($("#txtMajorGuideRailsCar").val());
        $("#txtMinorGuideRailCounterPrint").val($("#txtMinorGuideRailCounter").val());
        $("#txtPowerRequirementPrint").val($("#txtPowerRequirement").val());
        $("#txtConformityPrint").val($("#txtConformity").val());

        $("#txtSpanPassengerGoods").text("Number of Passengers");
        $("#txtSpanPassengerGoods1").text("Number of Passengers");
        $("#txtSpanPassengerGoods2").text("Number of Passengers");
        $("#txtSpanDriveSystem").text("Drive System");
        $("#txtSpanIndicators").text("Indicators");
        $("#txtSpanMinorGuideRailsCounter").text("Minor Guide Rails for Counter");


        var lclCssURL = $("#cssQuotation").attr('url');
        var lclSub = $("#txtSubject").val();
        var lclCarCabinFinishSSMS1 = lclSub.search("SS/MS");
        if(lclCarCabinFinishSSMS1 != -1) {

            var lclAutoManual = lclSub.search("Auto Lift");
            if(lclAutoManual != -1) {
                $("#txtSSHead").val("a. " +$("#txtNumberofStops").val()+ " SS 304 Grade Auto Lift");
                $("#txtMSHead").val("b. " +$("#txtNumberofStops").val()+ " MS Powder Coated Auto Lift");
            } else {
                $("#txtSSHead").val("a. " +$("#txtNumberofStops").val()+ " SS 304 Grade Manual Lift");
                $("#txtMSHead").val("b. " +$("#txtNumberofStops").val()+ " MS Powder Coated Manual Lift");
            }

            $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4Passenger, #printTable5, #printTable6, #printTable7, #printTable8, #printTable9, #printTable10, #printTable11, #printTable12, #printTable13, #printTable14, #printTable15, #printTable16, #printTable17, #printTable18, #printTable19, #printTable20, #printTable21, #printTable22, #printTable23, #printTable24, #printTable25, #printTable26, #printTable27, #printTable28, #printTable29, #printTable30").printThis({
            debug: false,               // show the iframe for debugging
            importCSS: true,            // import page CSS
            importStyle: true,          // import style tags
            printContainer: true,       // grab outer container as well as the contents of the selector
            loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
            pageTitle: "",   // add title to print page
            removeInline: true,         // remove all inline styles from print elements
            printDelay: 500,            // variable print delay; depending on complexity a higher value may be necessary
            base: true,                
            footer: "",                 // prefix to html
            formValues: true            // preserve input/form values
        });

        } else {

            $("#txtSSHead").val("");
            $("#txtMSHead").val("");

            $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4Passenger, #printTable5, #printTable6, #printTable7, #printTable8, #printTable9, #printTable10, #printTable11, #printTable12, #printTable13, #printTable14, #printTable15, #printTable16, #printTable17, #printTable18, #printTable19, #printTable20, #printTable21, #printTable22, #printTable23, #printTable24, #printTable25, #printTable26, #printTable27, #printTable28, #printTable31").printThis({
            debug: false,               // show the iframe for debugging
            importCSS: true,            // import page CSS
            importStyle: true,          // import style tags
            printContainer: true,       // grab outer container as well as the contents of the selector
            loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
            pageTitle: "",   // add title to print page
            removeInline: true,         // remove all inline styles from print elements
            printDelay: 500,            // variable print delay; depending on complexity a higher value may be necessary
            base: true,                
            footer: "",                 // prefix to html
            formValues: true            // preserve input/form values
        }); 

    }

    }

    if($("#txtCheckGoods").prop("checked") == true) {


        $("#txtElevatorNumberPrintG").val($("#txtElevatorNumber").val());
        $("#txtNumberofUnitsPrintG").val($("#txtNumberofUnits").val());
        $("#txtClearShaftPrintG").val($("#txtClearShaft").val());
        $("#txtPitDepthPrintG").val($("#txtPitDepth").val());
        $("#txtMinFloorPrintG").val($("#txtMinFloor").val());
        $("#txtOverheadHeightPrintG").val($("#txtOverheadHeight").val());
        $("#txtLintelHeightPrintG").val($("#txtLintelHeight").val());
        $("#txtLockableStorageRoomPrintG").val($("#txtLockableStorageRoom").val());
        $("#txtStiltAreaPrintG").val($("#txtStiltArea").val());
        $("#txtRatedLoadPrintG").val($("#txtRatedLoad").val());
        $("#txtNumberPassengerPrintG").val("Goods Lift");
        $("#txtNumberofStopsPrintG").val($("#txtNumberofStops").val());
        $("#txtSpeedofTravelPrintG").val($("#txtSpeedofTravel").val());
        $("#txtDriveSystemPrintG").val($("#txtDriveSystem").val());
        $("#txtControlPrintG").val($("#txtControl").val());
        $("#txtControlOperationsPrintG").val($("#txtControlOperations").val());
        $("#txtIndicatorsPrintG").val($("#txtIndicators").val());
        $("#txtPositionOpeningPrintG").val($("#txtPositionOpening").val());
        $("#txtClearCarSizePrintG").val($("#txtClearCarSize").val());
        $("#txtCarCabinFinishingPrintG").val($("#txtCarCabinFinishing").val());
        $("#txtCarCabinDoorPrintG").val($("#txtCarCabinDoor").val());
        $("#txtLandingDoorPrintG").val($("#txtLandingDoor").val());
        $("#txtClearOpeningPrintG").val($("#txtClearOpening").val());
        $("#txtCarCabinFlooringPrintG").val($("#txtCarCabinFlooring").val());
        $("#txtEntranceDoorFramePrintG").val($("#txtEntranceDoorFrame").val());
        $("#txtSafetySystemPrintG").val($("#txtSafetySystem").val());
        $("#txtMajorGuideRailsCarPrintG").val($("#txtMajorGuideRailsCar").val());
        $("#txtMinorGuideRailCounterPrintG").val($("#txtMinorGuideRailCounter").val());
        $("#txtPowerRequirementPrintG").val($("#txtPowerRequirement").val());
        $("#txtConformityPrintG").val($("#txtConformity").val());

        // $("#txtSpanPassengerGoods").text("Goods");
        $("#txtSpanPassengerGoods1").text("Goods");
        $("#txtSpanPassengerGoods2").text("Goods");
        // $("#txtDriveSystemPrint").val("");
        // $("#txtIndicatorsPrint").val("");
        // $("#txtMinorGuideRailCounterPrint").val("");
        // $("#txtNumberofPassengerPrint").val("");
        $("#txtNumberofPassengerPrint").val($("#txtRatedLoad").val());
        // $("#txtSpanDriveSystem").text("");
        // $("#txtSpanIndicators").text("");
        // $("#txtSpanMinorGuideRailsCounter").text("");

        var lclCssURL = $("#cssQuotation").attr('url');
        var lclSub = $("#txtSubject").val();
        var lclCarCabinFinishSSMS1 = lclSub.search("SS/MS");
        if(lclCarCabinFinishSSMS1 != -1) {

            var lclAutoManual = lclSub.search("Auto Lift");
            if(lclAutoManual != -1) {
                $("#txtSSHead").val("a. " +$("#txtNumberofStops").val()+ " SS 304 Grade Auto Lift");
                $("#txtMSHead").val("b. " +$("#txtNumberofStops").val()+ " MS Powder Coated Auto Lift");
            } else {
                $("#txtSSHead").val("a. " +$("#txtNumberofStops").val()+ " SS 304 Grade Manual Lift");
                $("#txtMSHead").val("b. " +$("#txtNumberofStops").val()+ " MS Powder Coated Manual Lift");
            }

            $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4Goods, #printTable5, #printTable6, #printTable7, #printTable8, #printTable9, #printTable10, #printTable11, #printTable12, #printTable13, #printTable14, #printTable15, #printTable16, #printTable17, #printTable18, #printTable19, #printTable20, #printTable21, #printTable22, #printTable23, #printTable24, #printTable25, #printTable26, #printTable27, #printTable28, #printTable29, #printTable30").printThis({
            debug: false,               // show the iframe for debugging
            importCSS: true,            // import page CSS
            importStyle: true,          // import style tags
            printContainer: true,       // grab outer container as well as the contents of the selector
            loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
            pageTitle: "",   // add title to print page
            removeInline: true,         // remove all inline styles from print elements
            printDelay: 500,            // variable print delay; depending on complexity a higher value may be necessary
            base: true,                
            footer: "",                 // prefix to html
            formValues: true            // preserve input/form values
        });

        } else {

            $("#txtSSHead").val("");
            $("#txtMSHead").val("");

            $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4Goods, #printTable5, #printTable6, #printTable7, #printTable8, #printTable9, #printTable10, #printTable11, #printTable12, #printTable13, #printTable14, #printTable15, #printTable16, #printTable17, #printTable18, #printTable19, #printTable20, #printTable21, #printTable22, #printTable23, #printTable24, #printTable25, #printTable26, #printTable27, #printTable28, #printTable31").printThis({
            debug: false,               // show the iframe for debugging
            importCSS: true,            // import page CSS
            importStyle: true,          // import style tags
            printContainer: true,       // grab outer container as well as the contents of the selector
            loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
            pageTitle: "",   // add title to print page
            removeInline: true,         // remove all inline styles from print elements
            printDelay: 500,            // variable print delay; depending on complexity a higher value may be necessary
            base: true,                
            footer: "",                 // prefix to html
            formValues: true            // preserve input/form values
        }); 

    }
    }

    if($("#txtCheckHydraulic").prop("checked") == true) {

        $("#txtElevatorNumberPrintH").val($("#txtElevatorNumber").val());
        $("#txtNumberofUnitsPrintH").val($("#txtNumberofUnits").val());
        $("#txtClearShaftPrintH").val($("#txtClearShaft").val());
        $("#txtPitDepthPrintH").val($("#txtPitDepth").val());
        $("#txtMinFloorPrintH").val($("#txtMinFloor").val());
        $("#txtOverheadHeightPrintH").val($("#txtOverheadHeight").val());
        $("#txtLintelHeightPrintH").val($("#txtLintelHeight").val());
        $("#txtLockableStorageRoomPrintH").val($("#txtLockableStorageRoom").val());
        $("#txtStiltAreaPrintH").val($("#txtStiltArea").val());
        $("#txtRatedLoadPrintH").val($("#txtRatedLoad").val());
        $("#txtNumberPassengerPrintH").val($("#txtNumberPassenger").val());
        $("#txtNumberofStopsPrintH").val($("#txtNumberofStops").val());
        $("#txtSpeedofTravelPrintH").val($("#txtSpeedofTravel").val());
        $("#txtDriveSystemPrintH").val($("#txtDriveSystem").val());
        $("#txtControlPrintH").val($("#txtControl").val());
        $("#txtControlOperationsPrintH").val($("#txtControlOperations").val());
        $("#txtIndicatorsPrintH").val($("#txtIndicators").val());
        $("#txtPositionOpeningPrintH").val($("#txtPositionOpening").val());
        $("#txtClearCarSizePrintH").val($("#txtClearCarSize").val());
        $("#txtCarCabinFinishingPrintH").val($("#txtCarCabinFinishing").val());
        $("#txtCarCabinDoorPrintH").val($("#txtCarCabinDoor").val());
        $("#txtLandingDoorPrintH").val($("#txtLandingDoor").val());
        $("#txtClearOpeningPrintH").val($("#txtClearOpening").val());
        $("#txtCarCabinFlooringPrintH").val($("#txtCarCabinFlooring").val());
        $("#txtEntranceDoorFramePrintH").val($("#txtEntranceDoorFrame").val());
        $("#txtSafetySystemPrintH").val($("#txtSafetySystem").val());
        $("#txtMajorGuideRailsCarPrintH").val($("#txtMajorGuideRailsCar").val());
        $("#txtMinorGuideRailCounterPrintH").val($("#txtMinorGuideRailCounter").val());
        $("#txtPowerRequirementPrintH").val($("#txtPowerRequirement").val());
        $("#txtConformityPrintH").val($("#txtConformity").val());

        $("#txtMinorGuideRailCounterPrint").val("");
        $("#txtSpanMinorGuideRailsCounter").text("");
        $("#txtSpanPassengerGoods1").text("Number of Passengers");

        var lclCssURL = $("#cssQuotation").attr('url');
        var lclSub = $("#txtSubject").val();
        var lclCarCabinFinishSSMS1 = lclSub.search("SS/MS");
        if(lclCarCabinFinishSSMS1 != -1) {

            var lclAutoManual = lclSub.search("Auto Lift");
            if(lclAutoManual != -1) {
                $("#txtSSHead").val("a. " +$("#txtNumberofStops").val()+ " SS 304 Grade Auto Lift");
                $("#txtMSHead").val("b. " +$("#txtNumberofStops").val()+ " MS Powder Coated Auto Lift");
            } else {
                $("#txtSSHead").val("a. " +$("#txtNumberofStops").val()+ " SS 304 Grade Manual Lift");
                $("#txtMSHead").val("b. " +$("#txtNumberofStops").val()+ " MS Powder Coated Manual Lift");
            }

            $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4Hydraulic, #printTable5, #printTable6, #printTable7, #printTable8, #printTable9, #printTable10, #printTable11, #printTable12, #printTable13, #printTable14, #printTable15, #printTable16, #printTable17, #printTable18, #printTable19, #printTable20, #printTable21, #printTable22, #printTable23, #printTable24, #printTable25, #printTable26, #printTable27, #printTable28, #printTable29, #printTable30").printThis({
            debug: false,               // show the iframe for debugging
            importCSS: true,            // import page CSS
            importStyle: true,          // import style tags
            printContainer: true,       // grab outer container as well as the contents of the selector
            loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
            pageTitle: "",   // add title to print page
            removeInline: true,         // remove all inline styles from print elements
            printDelay: 500,            // variable print delay; depending on complexity a higher value may be necessary
            base: true,                
            footer: "",                 // prefix to html
            formValues: true            // preserve input/form values
        });

        } else {

            $("#txtSSHead").val("");
            $("#txtMSHead").val("");

            $("#printHeader, #printFooter, #printTable1, #printTable2, #printTable3, #printTable4Hydraulic, #printTable5, #printTable6, #printTable7, #printTable8, #printTable9, #printTable10, #printTable11, #printTable12, #printTable13, #printTable14, #printTable15, #printTable16, #printTable17, #printTable18, #printTable19, #printTable20, #printTable21, #printTable22, #printTable23, #printTable24, #printTable25, #printTable26, #printTable27, #printTable28, #printTable31").printThis({
            debug: false,               // show the iframe for debugging
            importCSS: true,            // import page CSS
            importStyle: true,          // import style tags
            printContainer: true,       // grab outer container as well as the contents of the selector
            loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
            pageTitle: "",   // add title to print page
            removeInline: true,         // remove all inline styles from print elements
            printDelay: 500,            // variable print delay; depending on complexity a higher value may be necessary
            base: true,                
            footer: "",                 // prefix to html
            formValues: true            // preserve input/form values
        }); 

    }
  }

    $("#txtAgree").prop("checked", false);
    var lclCustomerName = $("#txtToCustomerName").val().replace("Mr/Ms:", "");
    var lclTravelLength = $("#txtNumberofStops").val().length;

    document.title = "Quotation_" + lclCustomerName + "_G+" + (lclTravelLength - 1)/2;

}