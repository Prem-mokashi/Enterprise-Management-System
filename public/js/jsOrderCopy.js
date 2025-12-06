

function printOrderCopy() {
	
	if($("#txtDate").val() == "") {
        alert("Please Select Date");
        $("#txtDate").focus();
        return false;
    }

	var monthNames = [
	    "Jan", "Feb", "Mar",
	    "Apr", "May", "June", "July",
	    "Aug", "Sep", "Oct",
	    "Nov", "Dec"
  	];

	var lclFullDate = $("#txtDate").val();
	// alert(lclFullDate);
	var lclYear = lclFullDate.substring(0,4);
	var lclMonth1 = lclFullDate.substring(5,7);
	var lclMonth = monthNames[lclMonth1 - 1];
	var lclDate = lclFullDate.substring(8,10);
	var lclPrintDate = lclDate +" "+ lclMonth +" "+ lclYear; 

	var lclOrderNo = "infysky/"+$("#txtOrderNo").val() + "/2019" + " Dated : " + $("#txtDated").val();
	$("#txtOrderNoPrint").val(lclOrderNo);
	$("#txtDatePrint").val(lclPrintDate);
	$("#txtCusNamePrint").val($("#txtToCustomerName").val());
	$("#txtAreaPrint").val($("#txtToArea").val());
	$("#txtCityPrint").val($("#txtToCity").val());
	$("#txtSubPrint").val($("#txtSubject").val());
	$("#txtBody1Print").val($("#txtBody1").val());
	$("#txtBody2Print").val($("#txtBody2").val());

	var lclCssURL = $("#cssOrderCopy").attr('url');

	$("#printHeader, #printFooter, #printTable1, #printTable2").printThis({
        debug: false,               // show the iframe for debugging
        importCSS: true,            // import page CSS
        importStyle: true,          // import style tags
        printContainer: true,       // grab outer container as well as the contents of the selector
        loadCSS: lclCssURL, // path to additional css file - use an array [] for multiple
        pageTitle: "",   // add title to print page
        removeInline: true,         // remove all inline styles from print elements
        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
        base: true,                
        footer: "",                 // prefix to html
        formValues: true            // preserve input/form values
    });

    var lclCustomerName = $("#txtToCustomerName").val().replace("Mr/Ms:", "");

    document.title = "Order_Copy_" + lclOrderNo + "_" + lclCustomerName;
}