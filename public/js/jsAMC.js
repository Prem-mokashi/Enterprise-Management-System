

function printAMC() {

	var monthNames = [
	    "Jan", "Feb", "Mar",
	    "Apr", "May", "June", "July",
	    "Aug", "Sep", "Oct",
	    "Nov", "Dec"
  	];

	var lclContractFrom = $("#txtContractFrom").val();
	var lclContractTo = $("#txtContractTo").val();

	var lclYearFrom = lclContractFrom.substring(0,4);
	var lclMonthFrom1 = lclContractFrom.substring(5,7);
	var lclMonthFrom = monthNames[lclMonthFrom1 - 1];
	var lclDateFrom = lclContractFrom.substring(8,10);
	var lclContractDateFrom = lclDateFrom +" "+ lclMonthFrom +" "+ lclYearFrom;


	var lclYearTo = lclContractTo.substring(0,4);
	var lclMonthTo1 = lclContractTo.substring(5,7);
	var lclMonthTo = monthNames[lclMonthTo1 - 1];
	var lclDateTo = lclContractTo.substring(8,10);
	var lclContractDateTo = lclDateTo +" "+ lclMonthTo +" "+ lclYearTo;

	var lclTopDate = $("#txtDate").val();

	var lclYear = lclTopDate.substring(0,4);
	var lclMonth1 = lclTopDate.substring(5,7);
	var lclMonth = monthNames[lclMonth1 - 1];
	var lclDate = lclTopDate.substring(8,10);
	var lclTopDateFormat = lclDate +" "+ lclMonth +" "+ lclYear;

	$("#txtDatePrint").val(lclTopDateFormat);
	$("#txtCusNamePrint").val($("#txtToCustomerName").val());
	$("#txtEmailIDPrint").val($("#txtToEmailID").val());
	$("#txtMobileNoPrint").val($("#txtToMobileNo").val());
	$("#txtAreaPrint").val($("#txtToArea").val());
	$("#txtCityPrint").val($("#txtToCity").val());
	$("#txtSubPrint").val($("#txtSubject").val());
	$("#txtNameofBuildingPrint").val($("#txtNameofBuilding").val());
	var lclNoLiftsTravel = $("#txtNoOfLifts").val() + " Travel : " + $("#txtTravels").val();
	$("#txtNoOfLiftsPrint").val(lclNoLiftsTravel);
	$("#txtTypeOfLiftPrint").val($("#txtTypeOfLift").val());
	$("#txtNoOfFloorsPrint").val($("#txtNoOfFloors").val());
	$("#txtContractPeriodPrint").val("From  " + lclContractDateFrom + "  To  " + lclContractDateTo);
	$("#txtAMCChargePrint").val($("#txtAMCCharge").val());
	$("#txtTotalLiftsPrint").val($("#txtTotalLifts").val());
	$("#txtYearsMaintenancePrint").val($("#txtYearsMaintenance").val());
	$("#txtTotalAmountPrint").val($("#txtTotalAmount").val());
	// $("#txtSGSTPrint").val($("#txtSGST").val());
	// $("#txtCGSTPrint").val($("#txtCGST").val());
	// $("#txtTotalGrossPrint").val($("#txtTotalGross").val());

	var lclCustomerName = $("#txtToCustomerName").val().replace("Mr/Ms:", "");
    var lclTravelLength = $("#txtTravels").val().length;

    document.title = "AMC_" + lclCustomerName + "_G+" + (lclTravelLength - 1)/2;
}