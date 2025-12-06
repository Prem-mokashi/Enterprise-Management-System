 
    function refreshAdd() {

            $("#txtToCustomerName").val("Mr/Ms: ");
            $("#txtToArea").val("");
            $("#txtToCity").val("");
            $("#txtToMobileNumber").val("");
            $("#txtToAlternateMobile").val("");
            $("#txtSubject").val("Subject: Vertical Transportation solution for your prestigious project in at ");
            $("#txtNumberofUnits").val("01");
            $("#txtClearShaft").val("Width 1850mm x Depth 1500mm");
            $("#txtPitDepth").val("1600 mm");
            $("#txtMinFloor").val("2700 mm");
            $("#txtOverheadHeight").val("Available");
            $("#txtLintelHeight").val("2250 mm");
            $("#txtLockableStorageRoom").val("200 Sq.feet");
            $("#txtStiltArea").val("200  Sq.feet");
            $("#txtRatedLoad").val("272Kgs");
            $("#txtNumberPassenger").val("4");
            $("#txtNumberofStops").val("G,1,2,3");
            $("#txtSpeedofTravel").val("0.66 m/s");
            $("#txtDriveSystem").val("Yaswaka V3F Drive");
            $("#txtControl").val("Full Collective and Selective Mode");
            $("#txtControlOperations").val("Up down  Collective and Selective System");
            $("#txtIndicators").val("Up and Down Arrows and Floor position Indicators at all Landings.");
            $("#txtPositionOpening").val("All Landings will be same side opening");
            $("#txtClearCarSize").val("As per Shaft size");
            $("#txtCarCabinFinishing").val("MS powder coated finished and with Blower Fan");
            $("#txtCarCabinDoor").val("MS powder coated finished with Manual car door");
            $("#txtLandingDoor").val("MS powder coated finished with Manual Landing Door");
            $("#txtClearOpening").val("700mm Size");
            $("#txtCarCabinFlooring").val("PVC Tiled Flooring");
            $("#txtEntranceDoorFrame").val("MS Powder Coated Finished");
            $("#txtSafetySystem").val("Safety Limit Switch for Car Door, Ultimate Final Limit Switch, Fireman Switch, ARD");
            $("#txtMajorGuideRailsCar").val("T70-70x69x9-Imported");
            $("#txtMinorGuideRailCounter").val("T50-50x50x5-Imported");
            $("#txtPowerRequirement").val("430V; 3 Phase 50HZ, 230V; 1 Phase 50HZ.");
            $("#txtConformity").val("");
            $("#txtListofItems").val("Elevator");
            $("#txtProductLine").val("");
            $("#txtPassenger").val("4");
            $("#txtStops").val("5");
            $("#txtQTY").val("01");
            $("#txtPriceValidity").val("2 months");
            $("#txtHandoverValidity").val("");
            $("#txtBasicValue").val("");
            $("#txtGST").val("");
            $("#txtTotalPrice").val("");
            $("#txtBasicValueMS").val("");
            $("#txtGSTMS").val("");
            $("#txtTotalPriceMS").val("");
            $("#txtTotalMaterialValue").val("0");
            $("#txtTotalMaterialGST").val("0");
            $("#txtTransportationValue").val("0");
            $("#txtTransportationGSTValue").val("0");
            $("#txtInstallationTesting").val("0");
            $("#txtGrandTotal").val("0");
            $("#txtNameofCustomer").val("");
            $("#txtMobileNumber").val("");
            $("#txtProjectName").val("");
            $("#txtPermanentAddress").val("");
            $("#txtSiteAddress").val("");
    }

        $(document).on('keydown', 'input, select, textarea', function (ee) {
            if (ee.which == 13) {
                // ee.preventDefault();
                // Get all focusable elements on the page
                var $canfocus1 = $("#txtToCustomerName, #txtToArea, #txtToCity, #txtToMobileNumber, #txtToAlternateMobile, #txtSubject, #txtNumberofUnits, #txtClearShaft, #txtPitDepth, #txtMinFloor, #txtOverheadHeight, #txtLintelHeight, #txtLockableStorageRoom, #txtStiltArea, #txtRatedLoad, #txtNumberPassenger, #txtNumberofStops, #txtSpeedofTravel, #txtDriveSystem, #txtControl, #txtControlOperations, #txtIndicators, #txtPositionOpening, #txtClearCarSize, #txtCarCabinFinishing, #txtCarCabinDoor, #txtLandingDoor, #txtClearOpening, #txtCarCabinFlooring, #txtEntranceDoorFrame, #txtSafetySystem, #txtMajorGuideRailsCar, #txtMinorGuideRailCounter, #txtPowerRequirement, #txtConformity, #txtListofItems, #txtProductLine, #txtPassenger, #txtStops, #txtQTY, #txtPriceValidity, #txtHandoverValidity, #txtBasicValue, #txtGST, #txtTotalPrice, #txtBasicValueMS, #txtGSTMS, #txtTotalPriceMS, #txtTotalMaterialValue, #txtTotalMaterialGST, #txtTransportationValue, #txtTransportationGSTValue, #txtInstallationTesting, #txtGrandTotal, #txtNameofCustomer, #txtMobileNumber, #txtProjectName, #txtPermanentAddress, #txtSiteAddress ");

                var index = $canfocus1.index(this) + 1;
                if (index >= $canfocus1.length) index = 0;
                $canfocus1.eq(index).focus();

               }
            });

 function saveToLocalStorage() {

 	// local storage before saving new data
 	localStorage.clear();
 	// clear input boxes before iteration
 	$("#txtSelectedValuesSubFromCategory").val("");
    $("#txtSelectedValuesFromCategory").val("");
    $("#txtSelectedValuesSupFromCategory").val("");

    // get Type of Lift
 	var lclTypeOfLift = document.getElementById("txtTypeOfLift").value;
    var typeOfLift = JSON.parse(localStorage.getItem("lclTypeOfLift")) || [];
    typeOfLift.push(lclTypeOfLift);
    localStorage.setItem("lclTypeOfLift", JSON.stringify(typeOfLift));

    var lclDate = document.getElementById("txtDate").value;
    var date = JSON.parse(localStorage.getItem("lclDate")) || [];
    date.push(lclDate);
    localStorage.setItem("lclDate", JSON.stringify(date));

    var lclQuotationNo = document.getElementById("txtQuotationNo").value;
    var quotationNo = JSON.parse(localStorage.getItem("lclQuotationNo")) || [];
    quotationNo.push(lclQuotationNo);
    localStorage.setItem("lclQuotationNo", JSON.stringify(quotationNo));

    var lclToCustomerName = document.getElementById("txtToCustomerName").value;
    var toCustomerName = JSON.parse(localStorage.getItem("lclToCustomerName")) || [];
    toCustomerName.push(lclToCustomerName);
    localStorage.setItem("lclToCustomerName", JSON.stringify(toCustomerName));

    var lclToArea = document.getElementById("txtToArea").value;
    var toArea = JSON.parse(localStorage.getItem("lclToArea")) || [];
    toArea.push(lclToArea);
    localStorage.setItem("lclToArea", JSON.stringify(toArea));

    var lclToCity = document.getElementById("txtToCity").value;
    var toCity = JSON.parse(localStorage.getItem("lclToCity")) || [];
    toCity.push(lclToCity);
    localStorage.setItem("lclToCity", JSON.stringify(toCity));

    var lclToMobileNumber = document.getElementById("txtToMobileNumber").value;
    var toMobileNumber = JSON.parse(localStorage.getItem("lclToMobileNumber")) || [];
    toMobileNumber.push(lclToMobileNumber);
    localStorage.setItem("lclToMobileNumber", JSON.stringify(toMobileNumber));

    var lclToAlternateMobile = document.getElementById("txtToAlternateMobile").value;
    var toAlternateMobile = JSON.parse(localStorage.getItem("lclToAlternateMobile")) || [];
    toAlternateMobile.push(lclToAlternateMobile);
    localStorage.setItem("lclToAlternateMobile", JSON.stringify(toAlternateMobile));

    var lclSubject = document.getElementById("txtSubject").value;
    var subject = JSON.parse(localStorage.getItem("lclSubject")) || [];
    subject.push(lclSubject);
    localStorage.setItem("lclSubject", JSON.stringify(subject));

    var lclElevatorNumber = document.getElementById("txtElevatorNumber").value;
    var elevatorNumber = JSON.parse(localStorage.getItem("lclElevatorNumber")) || [];
    elevatorNumber.push(lclElevatorNumber);
    localStorage.setItem("lclElevatorNumber", JSON.stringify(elevatorNumber));

    var lclNumberofUnits = document.getElementById("txtNumberofUnits").value;
    var numberofUnits = JSON.parse(localStorage.getItem("lclNumberofUnits")) || [];
    numberofUnits.push(lclNumberofUnits);
    localStorage.setItem("lclNumberofUnits", JSON.stringify(numberofUnits));

    var lclClearShaft = document.getElementById("txtClearShaft").value;
    var clearShaft = JSON.parse(localStorage.getItem("lclClearShaft")) || [];
    clearShaft.push(lclClearShaft);
    localStorage.setItem("lclClearShaft", JSON.stringify(clearShaft));

    var lclPitDepth = document.getElementById("txtPitDepth").value;
    var pitDepth = JSON.parse(localStorage.getItem("lclPitDepth")) || [];
    pitDepth.push(lclPitDepth);
    localStorage.setItem("lclPitDepth", JSON.stringify(pitDepth));

    var lclMinFloor = document.getElementById("txtMinFloor").value;
    var minFloor = JSON.parse(localStorage.getItem("lclMinFloor")) || [];
    minFloor.push(lclMinFloor);
    localStorage.setItem("lclMinFloor", JSON.stringify(minFloor));

    var lclOverheadHeight = document.getElementById("txtOverheadHeight").value;
    var overHeadHeight = JSON.parse(localStorage.getItem("lclOverheadHeight")) || [];
    overHeadHeight.push(lclOverheadHeight);
    localStorage.setItem("lclOverheadHeight", JSON.stringify(overHeadHeight));

    var lclLintelHeight = document.getElementById("txtLintelHeight").value;
    var lintelHeight = JSON.parse(localStorage.getItem("lclLintelHeight")) || [];
    lintelHeight.push(lclLintelHeight);
    localStorage.setItem("lclLintelHeight", JSON.stringify(lintelHeight));

    var lclLockableStorageRoom = document.getElementById("txtLockableStorageRoom").value;
    var lockableStorageRoom = JSON.parse(localStorage.getItem("lclLockableStorageRoom")) || [];
    lockableStorageRoom.push(lclLockableStorageRoom);
    localStorage.setItem("lclLockableStorageRoom", JSON.stringify(lockableStorageRoom));

    var lclStiltArea = document.getElementById("txtStiltArea").value;
    var stiltArea = JSON.parse(localStorage.getItem("lclStiltArea")) || [];
    stiltArea.push(lclStiltArea);
    localStorage.setItem("lclStiltArea", JSON.stringify(stiltArea));

    var lclRatedLoad = document.getElementById("txtRatedLoad").value;
    var ratedLoad = JSON.parse(localStorage.getItem("lclRatedLoad")) || [];
    ratedLoad.push(lclRatedLoad);
    localStorage.setItem("lclRatedLoad", JSON.stringify(ratedLoad));


    var lclNumberPassenger = document.getElementById("txtNumberPassenger").value;
    var numberPassenger = JSON.parse(localStorage.getItem("lclNumberPassenger")) || [];
    numberPassenger.push(lclNumberPassenger);
    localStorage.setItem("lclNumberPassenger", JSON.stringify(numberPassenger));

    var lclNumberofStops = document.getElementById("txtNumberofStops").value;
    var numberofStops = JSON.parse(localStorage.getItem("lclNumberofStops")) || [];
    numberofStops.push(lclNumberofStops);
    localStorage.setItem("lclNumberofStops", JSON.stringify(numberofStops));

    var lclSpeedofTravel = document.getElementById("txtSpeedofTravel").value;
    var speedofTravel = JSON.parse(localStorage.getItem("lclSpeedofTravel")) || [];
    speedofTravel.push(lclSpeedofTravel);
    localStorage.setItem("lclSpeedofTravel", JSON.stringify(speedofTravel));

    var lclDriveSystem = document.getElementById("txtDriveSystem").value;
    var driveSystem = JSON.parse(localStorage.getItem("lclDriveSystem")) || [];
    driveSystem.push(lclDriveSystem);
    localStorage.setItem("lclDriveSystem", JSON.stringify(driveSystem));

    var lclControl = document.getElementById("txtControl").value;
    var control = JSON.parse(localStorage.getItem("lclControl")) || [];
    control.push(lclControl);
    localStorage.setItem("lclControl", JSON.stringify(control));

    var lclControlOperations = document.getElementById("txtControl").value;
    var controlOperations = JSON.parse(localStorage.getItem("lclControlOperations")) || [];
    controlOperations.push(lclControlOperations);
    localStorage.setItem("lclControlOperations", JSON.stringify(controlOperations));

    var lclIndicators = document.getElementById("txtIndicators").value;
    var indicators = JSON.parse(localStorage.getItem("lclIndicators")) || [];
    indicators.push(lclIndicators);
    localStorage.setItem("lclIndicators", JSON.stringify(indicators));

    var lclPositionOpening = document.getElementById("txtPositionOpening").value;
    var positionOpening = JSON.parse(localStorage.getItem("lclPositionOpening")) || [];
    positionOpening.push(lclPositionOpening);
    localStorage.setItem("lclPositionOpening", JSON.stringify(positionOpening));

    var lclClearCarSize = document.getElementById("txtClearCarSize").value;
    var clearCarSize = JSON.parse(localStorage.getItem("lclClearCarSize")) || [];
    clearCarSize.push(lclClearCarSize);
    localStorage.setItem("lclClearCarSize", JSON.stringify(clearCarSize));

    var lclCarCabinFinishing = document.getElementById("txtCarCabinFinishing").value;
    var carCabinFinishing = JSON.parse(localStorage.getItem("lclCarCabinFinishing")) || [];
    carCabinFinishing.push(lclCarCabinFinishing);
    localStorage.setItem("lclCarCabinFinishing", JSON.stringify(carCabinFinishing));

    var lclCarCabinDoor = document.getElementById("txtCarCabinDoor").value;
    var carCabinDoor = JSON.parse(localStorage.getItem("lclCarCabinDoor")) || [];
    carCabinDoor.push(lclCarCabinDoor);
    localStorage.setItem("lclCarCabinDoor", JSON.stringify(carCabinDoor));

    var lclLandingDoor = document.getElementById("txtLandingDoor").value;
    var landingDoor = JSON.parse(localStorage.getItem("lclLandingDoor")) || [];
    landingDoor.push(lclLandingDoor);
    localStorage.setItem("lclLandingDoor", JSON.stringify(landingDoor));

    var lclClearOpening = document.getElementById("txtClearOpening").value;
    var clearOpening = JSON.parse(localStorage.getItem("lclClearOpening")) || [];
    clearOpening.push(lclClearOpening);
    localStorage.setItem("lclClearOpening", JSON.stringify(clearOpening));

    var lclCarCabinFlooring = document.getElementById("txtCarCabinFlooring").value;
    var carCabinFlooring = JSON.parse(localStorage.getItem("lclCarCabinFlooring")) || [];
    carCabinFlooring.push(lclCarCabinFlooring);
    localStorage.setItem("lclCarCabinFlooring", JSON.stringify(carCabinFlooring));

    var lclEntranceDoorFrame = document.getElementById("txtEntranceDoorFrame").value;
    var entranceDoorFrame = JSON.parse(localStorage.getItem("lclEntranceDoorFrame")) || [];
    entranceDoorFrame.push(lclEntranceDoorFrame);
    localStorage.setItem("lclEntranceDoorFrame", JSON.stringify(entranceDoorFrame));

    var lclSafetySystem = document.getElementById("txtSafetySystem").value;
    var safetySystem = JSON.parse(localStorage.getItem("lclSafetySystem")) || [];
    safetySystem.push(lclSafetySystem);
    localStorage.setItem("lclSafetySystem", JSON.stringify(safetySystem));

    var lclMajorGuideRailsCar = document.getElementById("txtMajorGuideRailsCar").value;
    var majorGuideRailsCar = JSON.parse(localStorage.getItem("lclMajorGuideRailsCar")) || [];
    majorGuideRailsCar.push(lclMajorGuideRailsCar);
    localStorage.setItem("lclMajorGuideRailsCar", JSON.stringify(majorGuideRailsCar));

    var lclMinorGuideRailCounter = document.getElementById("txtMinorGuideRailCounter").value;
    var minorGuideRailCounter = JSON.parse(localStorage.getItem("lclMinorGuideRailCounter")) || [];
    minorGuideRailCounter.push(lclMinorGuideRailCounter);
    localStorage.setItem("lclMinorGuideRailCounter", JSON.stringify(minorGuideRailCounter));

    var lclPowerRequirement = document.getElementById("txtPowerRequirement").value;
    var powerRequirement = JSON.parse(localStorage.getItem("lclPowerRequirement")) || [];
    powerRequirement.push(lclPowerRequirement);
    localStorage.setItem("lclPowerRequirement", JSON.stringify(powerRequirement));

    var lclConformity = document.getElementById("txtConformity").value;
    var conformity = JSON.parse(localStorage.getItem("lclConformity")) || [];
    conformity.push(lclConformity);
    localStorage.setItem("lclConformity", JSON.stringify(conformity));

    var lclListofItems = document.getElementById("txtListofItems").value;
    var listofItems = JSON.parse(localStorage.getItem("lclListofItems")) || [];
    listofItems.push(lclListofItems);
    localStorage.setItem("lclListofItems", JSON.stringify(listofItems));

    var lclProductLine = document.getElementById("txtProductLine").value;
    var productLine = JSON.parse(localStorage.getItem("lclProductLine")) || [];
    productLine.push(lclProductLine);
    localStorage.setItem("lclProductLine", JSON.stringify(productLine));

    var lclPassenger = document.getElementById("txtPassenger").value;
    var passenger = JSON.parse(localStorage.getItem("lclPassenger")) || [];
    passenger.push(lclPassenger);
    localStorage.setItem("lclPassenger", JSON.stringify(passenger));

    var lclStops = document.getElementById("txtStops").value;
    var stops = JSON.parse(localStorage.getItem("lclStops")) || [];
    stops.push(lclStops);
    localStorage.setItem("lclStops", JSON.stringify(stops));

    var lclQTY = document.getElementById("txtQTY").value;
    var qty = JSON.parse(localStorage.getItem("lclQTY")) || [];
    qty.push(lclQTY);
    localStorage.setItem("lclQTY", JSON.stringify(qty));

    var lclPriceValidity = document.getElementById("txtPriceValidity").value;
    var priceValidity = JSON.parse(localStorage.getItem("lclPriceValidity")) || [];
    priceValidity.push(lclPriceValidity);
    localStorage.setItem("lclPriceValidity", JSON.stringify(priceValidity));

    var lclHandoverValidity = document.getElementById("txtHandoverValidity").value;
    var handoverValidity = JSON.parse(localStorage.getItem("lclHandoverValidity")) || [];
    handoverValidity.push(lclHandoverValidity);
    localStorage.setItem("lclHandoverValidity", JSON.stringify(handoverValidity));

    var lclBasicValue = document.getElementById("txtBasicValue").value;
    var basicValue = JSON.parse(localStorage.getItem("lclBasicValue")) || [];
    basicValue.push(lclBasicValue);
    localStorage.setItem("lclBasicValue", JSON.stringify(basicValue));

    var lclGST = document.getElementById("txtGST").value;
    var gst = JSON.parse(localStorage.getItem("lclGST")) || [];
    gst.push(lclGST);
    localStorage.setItem("lclGST", JSON.stringify(gst));

    var lclTotalPrice = document.getElementById("txtTotalPrice").value;
    var totalPrice = JSON.parse(localStorage.getItem("lclTotalPrice")) || [];
    totalPrice.push(lclTotalPrice);
    localStorage.setItem("lclTotalPrice", JSON.stringify(totalPrice));

    var lclBasicValueMS = document.getElementById("txtBasicValueMS").value;
    var basicValueMS = JSON.parse(localStorage.getItem("lclBasicValueMS")) || [];
    basicValueMS.push(lclBasicValueMS);
    localStorage.setItem("lclBasicValueMS", JSON.stringify(basicValueMS));

    var lclGSTMS = document.getElementById("txtGSTMS").value;
    var gstms = JSON.parse(localStorage.getItem("lclGSTMS")) || [];
    gstms.push(lclGSTMS);
    localStorage.setItem("lclGSTMS", JSON.stringify(gstms));

    var lclTotalPriceMS = document.getElementById("txtTotalPriceMS").value;
    var totalPriceMS = JSON.parse(localStorage.getItem("lclTotalPriceMS")) || [];
    totalPriceMS.push(lclTotalPriceMS);
    localStorage.setItem("lclTotalPriceMS", JSON.stringify(totalPriceMS));

    var lclTotalMaterialValue = document.getElementById("txtTotalMaterialValue").value;
    var totalMaterialValue = JSON.parse(localStorage.getItem("lclTotalMaterialValue")) || [];
    totalMaterialValue.push(lclTotalMaterialValue);
    localStorage.setItem("lclTotalMaterialValue", JSON.stringify(totalMaterialValue));

    var lclTotalMaterialGST = document.getElementById("txtTotalMaterialGST").value;
    var totalMaterialGST = JSON.parse(localStorage.getItem("lclTotalMaterialGST")) || [];
    totalMaterialGST.push(lclTotalMaterialGST);
    localStorage.setItem("lclTotalMaterialGST", JSON.stringify(totalMaterialGST));

    var lclTransportationValue = document.getElementById("txtTransportationValue").value;
    var transportationValue = JSON.parse(localStorage.getItem("lclTransportationValue")) || [];
    transportationValue.push(lclTransportationValue);
    localStorage.setItem("lclTransportationValue", JSON.stringify(transportationValue));

    var lclTransportationGSTValue = document.getElementById("txtTransportationGSTValue").value;
    var transportationGSTValue = JSON.parse(localStorage.getItem("lclTransportationGSTValue")) || [];
    transportationGSTValue.push(lclTransportationGSTValue);
    localStorage.setItem("lclTransportationGSTValue", JSON.stringify(transportationGSTValue));

    var lclInstallationTesting = document.getElementById("txtInstallationTesting").value;
    var installationTesting = JSON.parse(localStorage.getItem("lclInstallationTesting")) || [];
    installationTesting.push(lclInstallationTesting);
    localStorage.setItem("lclInstallationTesting", JSON.stringify(installationTesting));

    var lclGrandTotal = document.getElementById("txtGrandTotal").value;
    var grandTotal = JSON.parse(localStorage.getItem("lclGrandTotal")) || [];
    grandTotal.push(lclGrandTotal);
    localStorage.setItem("lclGrandTotal", JSON.stringify(grandTotal));

    var lclNameofCustomer = document.getElementById("txtNameofCustomer").value;
    var nameofCustomer = JSON.parse(localStorage.getItem("lclNameofCustomer")) || [];
    nameofCustomer.push(lclNameofCustomer);
    localStorage.setItem("lclNameofCustomer", JSON.stringify(nameofCustomer));

    var lclMobileNumber = document.getElementById("txtMobileNumber").value;
    var mobileNumber = JSON.parse(localStorage.getItem("lclMobileNumber")) || [];
    mobileNumber.push(lclMobileNumber);
    localStorage.setItem("lclMobileNumber", JSON.stringify(mobileNumber));

    var lclProjectName = document.getElementById("txtProjectName").value;
    var projectName = JSON.parse(localStorage.getItem("lclProjectName")) || [];
    projectName.push(lclProjectName);
    localStorage.setItem("lclProjectName", JSON.stringify(projectName));

    var lclPermanentAddress = document.getElementById("txtPermanentAddress").value;
    var permanentAddress = JSON.parse(localStorage.getItem("lclPermanentAddress")) || [];
    permanentAddress.push(lclPermanentAddress);
    localStorage.setItem("lclPermanentAddress", JSON.stringify(permanentAddress));

    var lclSiteAddress = document.getElementById("txtSiteAddress").value;
    var siteAddress = JSON.parse(localStorage.getItem("lclSiteAddress")) || [];
    siteAddress.push(lclSiteAddress);
    localStorage.setItem("lclSiteAddress", JSON.stringify(siteAddress));


    // address check box

    if($("#txtCheckPermanent").prop("checked") == true) {
        var lclCheckedAddress = "1";
        var checkedAddress = JSON.parse(localStorage.getItem("lclCheckedAddress")) || [];
        checkedAddress.push(lclCheckedAddress);
        localStorage.setItem("lclCheckedAddress", JSON.stringify(checkedAddress));
    }

    if($("#txtCheckSiteAddress").prop("checked") == true) {
        var lclCheckedAddress = "2";
        var checkedAddress = JSON.parse(localStorage.getItem("lclCheckedAddress")) || [];
        checkedAddress.push(lclCheckedAddress);
        localStorage.setItem("lclCheckedAddress", JSON.stringify(checkedAddress));
    }

 }

 function getLocalStorage() {

        $('#txtCheckPassenger').prop('checked', true);
        $("#txtCheckSiteAddress").prop('checked', true);

        var lclTypeOfLift = JSON.parse(localStorage.getItem("lclTypeOfLift")) || [];

        if(lclTypeOfLift == "1") {
            $('#txtCheckPassenger').prop('checked', true);
            $('#txtCheckGoods').prop('checked', false);
            $('#txtCheckHydraulic').prop('checked', false);
        } else if(lclTypeOfLift == "2") {
            $('#txtCheckPassenger').prop('checked', false);
            $('#txtCheckGoods').prop('checked', true);
            $('#txtCheckHydraulic').prop('checked', false);
        } else if(lclTypeOfLift == "3") {
            $('#txtCheckPassenger').prop('checked', false);
            $('#txtCheckGoods').prop('checked', false);
            $('#txtCheckHydraulic').prop('checked', true);
        }

        var lclCheckedAddress = JSON.parse(localStorage.getItem("lclCheckedAddress")) || [];

        if(lclCheckedAddress == "1") {
            $('#txtCheckPermanent').prop('checked', true);
            $('#txtCheckSiteAddress').prop('checked', false);
        } else if(lclCheckedAddress == "2") {
            $('#txtCheckPermanent').prop('checked', false);
            $('#txtCheckSiteAddress').prop('checked', true);
        } 

        $("#txtDate").val(JSON.parse(localStorage.getItem("lclDate")) || []);
        $("#txtToCustomerName").val(JSON.parse(localStorage.getItem("lclToCustomerName")) || []);
        $("#txtToArea").val(JSON.parse(localStorage.getItem("lclToArea")) || []);
        $("#txtToCity").val(JSON.parse(localStorage.getItem("lclToCity")) || []);
        $("#txtToMobileNumber").val(JSON.parse(localStorage.getItem("lclToMobileNumber")) || []);
        $("#txtToAlternateMobile").val(JSON.parse(localStorage.getItem("lclToAlternateMobile")) || []);
        $("#txtSubject").val(JSON.parse(localStorage.getItem("lclSubject")) || []);
        // $("#txtElevatorNumber").val(JSON.parse(localStorage.getItem("lclElevatorNumber")) || []);
        $("#txtNumberofUnits").val(JSON.parse(localStorage.getItem("lclNumberofUnits")) || []);
        $("#txtClearShaft").val(JSON.parse(localStorage.getItem("lclClearShaft")) || []);
        $("#txtPitDepth").val(JSON.parse(localStorage.getItem("lclPitDepth")) || []);
        $("#txtMinFloor").val(JSON.parse(localStorage.getItem("lclMinFloor")) || []);
        $("#txtOverheadHeight").val(JSON.parse(localStorage.getItem("lclOverheadHeight")) || []);
        $("#txtLintelHeight").val(JSON.parse(localStorage.getItem("lclLintelHeight")) || []);
        $("#txtLockableStorageRoom").val(JSON.parse(localStorage.getItem("lclLockableStorageRoom")) || []);
        $("#txtStiltArea").val(JSON.parse(localStorage.getItem("lclStiltArea")) || []);
        $("#txtRatedLoad").val(JSON.parse(localStorage.getItem("lclRatedLoad")) || []);
        $("#txtNumberPassenger").val(JSON.parse(localStorage.getItem("lclNumberPassenger")) || []);
        $("#txtNumberofStops").val(JSON.parse(localStorage.getItem("lclStops")) || []);
        $("#txtSpeedofTravel").val(JSON.parse(localStorage.getItem("lclSpeedofTravel")) || []);
        $("#txtDriveSystem").val(JSON.parse(localStorage.getItem("lclDriveSystem")) || []);
        $("#txtControl").val(JSON.parse(localStorage.getItem("lclControl")) || []);
        $("#txtControlOperations").val(JSON.parse(localStorage.getItem("lclControlOperations")) || []);
        $("#txtIndicators").val(JSON.parse(localStorage.getItem("lclIndicators")) || []);
        $("#txtPositionOpening").val(JSON.parse(localStorage.getItem("lclPositionOpening")) || []);
        $("#txtClearCarSize").val(JSON.parse(localStorage.getItem("lclClearCarSize")) || []);
        $("#txtCarCabinFinishing").val(JSON.parse(localStorage.getItem("lclCarCabinFinishing")) || []);
        $("#txtCarCabinDoor").val(JSON.parse(localStorage.getItem("lclCarCabinDoor")) || []);
        $("#txtLandingDoor").val(JSON.parse(localStorage.getItem("lclLandingDoor")) || []);
        $("#txtClearOpening").val(JSON.parse(localStorage.getItem("lclClearOpening")) || []);
        $("#txtCarCabinFlooring").val(JSON.parse(localStorage.getItem("lclCarCabinFlooring")) || []);
        $("#txtEntranceDoorFrame").val(JSON.parse(localStorage.getItem("lclEntranceDoorFrame")) || []);
        $("#txtSafetySystem").val(JSON.parse(localStorage.getItem("lclSafetySystem")) || []);
        $("#txtMajorGuideRailsCar").val(JSON.parse(localStorage.getItem("lclMajorGuideRailsCar")) || []);
        $("#txtMinorGuideRailCounter").val(JSON.parse(localStorage.getItem("lclMinorGuideRailCounter")) || []);
        $("#txtPowerRequirement").val(JSON.parse(localStorage.getItem("lclPowerRequirement")) || []);
        $("#txtConformity").val(JSON.parse(localStorage.getItem("lclConformity")) || []);
        $("#txtListofItems").val(JSON.parse(localStorage.getItem("lclListofItems")) || []);
        $("#txtProductLine").val(JSON.parse(localStorage.getItem("lclProductLine")) || []);
        $("#txtPassenger").val(JSON.parse(localStorage.getItem("lclPassenger")) || []);
        $("#txtStops").val(JSON.parse(localStorage.getItem("lclStops")) || []);
        $("#txtQTY").val(JSON.parse(localStorage.getItem("lclQTY")) || []);
        $("#txtPriceValidity").val(JSON.parse(localStorage.getItem("lclPriceValidity")) || []);
        $("#txtHandoverValidity").val(JSON.parse(localStorage.getItem("lclHandoverValidity")) || []);
        $("#txtBasicValue").val(JSON.parse(localStorage.getItem("lclBasicValue")) || []);
        $("#txtGST").val(JSON.parse(localStorage.getItem("lclGST")) || []);
        $("#txtTotalPrice").val(JSON.parse(localStorage.getItem("lclTotalPrice")) || []);
        $("#txtBasicValueMS").val(JSON.parse(localStorage.getItem("lclBasicValueMS")) || []);
        $("#txtGSTMS").val(JSON.parse(localStorage.getItem("lclGSTMS")) || []);
        $("#txtTotalPriceMS").val(JSON.parse(localStorage.getItem("lclTotalPriceMS")) || []);
        $("#txtTotalMaterialValue").val(JSON.parse(localStorage.getItem("lclTotalMaterialValue")) || []);
        $("#txtTotalMaterialGST").val(JSON.parse(localStorage.getItem("lclTotalMaterialGST")) || []);
        $("#txtTransportationValue").val(JSON.parse(localStorage.getItem("lclTransportationValue")) || []);
        $("#txtTransportationGSTValue").val(JSON.parse(localStorage.getItem("lclTransportationGSTValue")) || []);
        $("#txtInstallationTesting").val(JSON.parse(localStorage.getItem("lclInstallationTesting")) || []);
        $("#txtGrandTotal").val(JSON.parse(localStorage.getItem("lclGrandTotal")) || []);
        $("#txtNameofCustomer").val(JSON.parse(localStorage.getItem("lclNameofCustomer")) || []);
        $("#txtMobileNumber").val(JSON.parse(localStorage.getItem("lclMobileNumber")) || []);
        $("#txtProjectName").val(JSON.parse(localStorage.getItem("lclProjectName")) || []);
        $("#txtPermanentAddress").val(JSON.parse(localStorage.getItem("lclPermanentAddress")) || []);
        $("#txtSiteAddress").val(JSON.parse(localStorage.getItem("lclSiteAddress")) || []);
        // $("#txtToCustomerName").click();
		
	}