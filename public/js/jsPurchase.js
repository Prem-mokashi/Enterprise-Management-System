
  
 var lclCount = 0;
    // $("#add").keydown(function() {
      function tableAdd(){

        if ($('#selSupplier').val() == "") {
            alert("Please Select Supplier.");
            $('#selSupplier').focus();
            return false;
        }

        if ($('#txtDCNo').val() == "") {
            alert("Please Enter Bill No.");
            $('#txtDCNo').focus();
            return false;
        }

        if ($('#selProduct').val() == "") {
            alert("Please Select Product.");
            $('#selProduct').focus();
            return false;
        }

        if ($('#txtQTY').val() == "" && $("#txtSqFt").val() == "") {
            alert("Please Enter Anyone Quantity or Square Feet/Square Meter.");
            $('#txtQTY').focus();
            return false;
        }

        if ($('#txtRate').val() == "") {
            alert("Please Enter Rate.");
            $('#txtRate').focus();
            return false;
        }

        if ($('#selGST').val() == "") {
            alert("Please Select GST.");
            $('#selGST').focus();
            return false;
        }

        var sl_no = ($('#tabledata tr').length) - 1;
        var sl_no1 = ($('#tabledataIGST tr').length) - 1;
        // sl_no++;
        // sl_no1++;
        // lclCount++;
        var service = $("#selProduct").val();
        var hsn = $('#txtHSN').val();
        var QTY = $("#txtQTY").val();
        var sqft = $('#txtSqFt').val();
        var rate = $('#txtRate').val();
        var gst = $('#selGST').val();
        
        $("#txtProductQty").val(service+","+QTY);
        $("#txtProductQty").click();

        $("#txtProductQty").val("");

        if(sqft == "") {
            var lclBasicAmt = parseFloat(QTY * rate).toFixed(2);
        } else if(QTY == "") {
            var lclBasicAmt = parseFloat(sqft * rate).toFixed(2);
        } else {
            var lclBasicAmt = parseFloat(QTY * rate * sqft).toFixed(2);
        }

        if($("#radIGST").val() == "1") {
            
            sl_no1++;
            lclCount++;
            // alert(lclBasicAmt);
            $("#txtBasicAmt").val(lclBasicAmt);
            var lclRateGST = parseFloat((lclBasicAmt * gst)/100).toFixed(2);
            $("#txtSubTotal").val(parseFloat(lclBasicAmt) + parseFloat(lclRateGST));
            var amt = $('#txtSubTotal').val();
            var lclRateQTY = parseFloat(lclRateGST);
            // var lclCGST = parseFloat(lclRateQTY).toFixed(2);
            var lclIGST = parseFloat(lclRateQTY).toFixed(2);
            $("#txtIGSTValue").val(parseFloat(lclRateQTY).toFixed(2));

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no1 + "' style='text-align:center;'>" +
                sl_no1 + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                service + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                hsn + "</td><td>" +
                QTY + "</td><td>" +
                sqft + "</td><td>" +
                rate + "</td><td>" +
                lclIGST + "</td><td>" +
                gst + "</td><td>" +
                lclBasicAmt +"</td><td style='width= 1px;' id='txtSubTotal-" + lclCount + "'>"+
                parseFloat(amt).toFixed(2) + "</td></tr>";

                $("#tabledataIGST").append(markup);
                summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);

        } else {
                sl_no++;
                lclCount++;
                // alert(lclBasicAmt);
                $("#txtBasicAmt").val(lclBasicAmt);
                var lclRateGST = parseFloat((lclBasicAmt * gst)/100).toFixed(2);
                $("#txtSubTotal").val(parseFloat(lclBasicAmt) + parseFloat(lclRateGST));
                var amt = $('#txtSubTotal').val();
                var lclRateQTY = parseFloat(lclRateGST)/2;
                var lclCGST = parseFloat(lclRateQTY).toFixed(2);
                var lclSGST = parseFloat(lclRateQTY).toFixed(2);
                $("#txtCGST2").val(parseFloat(lclRateQTY).toFixed(2));

                var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
                    sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                    service + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                    hsn + "</td><td>" +
                    // expiry + "</td><td>" +
                    QTY + "</td><td>" +
                    sqft + "</td><td>" +
                    rate + "</td><td>" +
                    lclCGST + "</td><td>" +
                    lclSGST + "</td><td>" +
                    gst + "</td><td>" +
                    lclBasicAmt +"</td><td style='width= 1px;' id='txtSubTotal-" + lclCount + "'>"+
                    parseFloat(amt).toFixed(2) + "</td></tr>";

                    $("#tabledata").append(markup);
                    summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);
        }

        if($("#txtSearch").val() == "") {
            $("#txtPayAmount").val('');
        }
        addProductQTY();
        refreshAdd();
        $('#selProduct').focus();
    }

    function tableAdd1() {

        if ($('#sel').val() == "") {
            alert("Please Select Supplier.");
            $('#sel').focus();
            return false;
        }

        if ($('#txtDCNo').val() == "") {
            alert("Please Enter Bill No.");
            $('#txtDCNo').focus();
            return false;
        }

        if ($('#txtProduct').val() == "") {
            alert("Please Select Product.");
            $('#txtProduct').focus();
            return false;
        }

        if ($('#txtQTY').val() == "" && $("#txtSqFt").val() == "") {
            alert("Please Enter Anyone Quantity or Square Feet/Square Meter.");
            $('#txtQTY').focus();
            return false;
        }

        if ($('#txtRate').val() == "") {
            alert("Please Enter Rate.");
            $('#txtRate').focus();
            return false;
        }

        if ($('#txtGST').val() == "") {
            alert("Please Select GST.");
            $('#txtGST').focus();
            return false;
        }


        var sl_no = ($('#tabledata tr').length) - 1;
        var sl_no1 = ($('#tabledataIGST tr').length) - 1;

        // sl_no++;
        // lclCount++;
        var service = $("#txtProduct").val();
        var hsn = $('#txtHSN').val();
        var QTY = $("#txtQTY").val();
        var sqft = $('#txtSqFt').val();
        var rate = $('#txtRate').val();
        var gst = $('#txtGST').val();
        
        $("#txtProductQty").val(service+","+QTY);
        $("#txtProductQty").click();

        $("#txtProductQty").val("");

        if(sqft == "") {
            var lclBasicAmt = parseFloat(QTY * rate).toFixed(2);
        } else if(QTY == "") {
            var lclBasicAmt = parseFloat(sqft * rate).toFixed(2);
        } else {
            var lclBasicAmt = parseFloat(QTY * rate * sqft).toFixed(2);
        }

        if($("#radIGST").val() == "1") {
            
            sl_no1++;
            lclCount++;
            // alert(lclBasicAmt);
            $("#txtBasicAmt").val(lclBasicAmt);
            var lclRateGST = parseFloat((lclBasicAmt * gst)/100).toFixed(2);
            $("#txtSubTotal").val(parseFloat(lclBasicAmt) + parseFloat(lclRateGST));
            var amt = $('#txtSubTotal').val();
            var lclRateQTY = parseFloat(lclRateGST);
            // var lclCGST = parseFloat(lclRateQTY).toFixed(2);
            var lclIGST = parseFloat(lclRateQTY).toFixed(2);
            $("#txtIGSTValue").val(parseFloat(lclRateQTY).toFixed(2));

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no1 + "' style='text-align:center;'>" +
                sl_no1 + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                service + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                hsn + "</td><td>" +
                QTY + "</td><td>" +
                sqft + "</td><td>" +
                rate + "</td><td>" +
                lclIGST + "</td><td>" +
                gst + "</td><td>" +
                lclBasicAmt +"</td><td style='width= 1px;' id='txtSubTotal-" + lclCount + "'>"+
                parseFloat(amt).toFixed(2) + "</td></tr>";

                $("#tabledataIGST").append(markup);
                summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);

        } else {
                sl_no++;
                lclCount++;
                // alert(lclBasicAmt);
                $("#txtBasicAmt").val(lclBasicAmt);
                var lclRateGST = parseFloat((lclBasicAmt * gst)/100).toFixed(2);
                $("#txtSubTotal").val(parseFloat(lclBasicAmt) + parseFloat(lclRateGST));
                var amt = $('#txtSubTotal').val();
                var lclRateQTY = parseFloat(lclRateGST)/2;
                var lclCGST = parseFloat(lclRateQTY).toFixed(2);
                var lclSGST = parseFloat(lclRateQTY).toFixed(2);
                $("#txtCGST2").val(parseFloat(lclRateQTY).toFixed(2));

                var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
                    sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                    service + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                    hsn + "</td><td>" +
                    // expiry + "</td><td>" +
                    QTY + "</td><td>" +
                    sqft + "</td><td>" +
                    rate + "</td><td>" +
                    lclCGST + "</td><td>" +
                    lclSGST + "</td><td>" +
                    gst + "</td><td>" +
                    lclBasicAmt +"</td><td style='width= 1px;' id='txtSubTotal-" + lclCount + "'>"+
                    parseFloat(amt).toFixed(2) + "</td></tr>";

                    $("#tabledata").append(markup);
                    summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);
        }

        if($("#txtSearch").val() != "") {
            $("#chkUpdate").val('2');
        }

        if($("#txtSearch").val() == "") {

            // taxCal();
            // summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);
            var lclPreviousBalance = parseInt($("#txtPreviousBalance").val());
            var lclTotal1 = document.getElementById('txtGraTot').value;
            var lclTotalBalance = document.getElementById('txtTotalBalance');

                if(lclPreviousBalance > 0) {

                    var lclTotalBalance1 = (parseFloat(lclPreviousBalance) - parseFloat(lclTotal1)).toFixed(2);
                    if(lclTotalBalance1 > 0) {
                        $("#txtTotalBalance").val(lclTotalBalance1);
                        $("#txtPayAmount").val('0');

                    } else {
                        var lclTotalBalance2 = lclTotalBalance1.substr(1);
                        $("#txtPayAmount").val(lclTotalBalance2);
                        $("#txtTotalBalance").val('0');
                    }
                    
                } else {
                        $("#txtPayAmount").val(parseFloat(lclTotal1).toFixed(2));
                }

        } else if($("#chkUpdate").val() == "1") {


            var lclPreviousBalance = parseInt($("#txtPreviousBalance").val());
            var lclTotal1 = document.getElementById('txtGraTot').value;
            var lclTotalBalance = document.getElementById('txtTotalBalance');

                if(lclPreviousBalance > 0) {

                    var lclTotalBalance1 = (parseFloat(lclPreviousBalance) - parseFloat(lclTotal1)).toFixed(2);
                    if(lclTotalBalance1 > 0) {
                        $("#txtTotalBalance").val(lclTotalBalance1);
                        $("#txtPayAmount").val('0');

                    } else {
                        var lclTotalBalance2 = lclTotalBalance1.substr(1);
                        $("#txtPayAmount").val(lclTotalBalance2);
                        $("#txtTotalBalance").val('0');
                    }
                    
                } else {
                        $("#txtPayAmount").val(parseFloat(lclTotal1).toFixed(2));
                }

                // taxCal();
                summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);

        } else if(($("#chkUpdate").val() == "0") || ($("#onEditUpdate").val() == "1")) {
            // taxCal();
            
            var lclPreviousBalance = parseInt($("#txtPreviousBalance").val());
            // alert(lclPreviousBalance);
            var lclTotal1 = amt;
            // alert(lclTotal1);
            var lclTotalBalance = parseFloat($('#txtTotalBalance').val());
            // alert(lclTotalBalance);

                if(lclPreviousBalance > 0) {

                    var lclTotalBalance1 = (parseFloat(lclTotalBalance) - parseFloat(lclTotal1)).toFixed(2);
                    if(lclTotalBalance1 > 0) {
                        $("#txtTotalBalance").val(lclTotalBalance1);
                        $("#txtPayAmount").val('0');

                    } else {
                        var lclTotalBalance2 = lclTotalBalance1.substr(1);
                        $("#txtPayAmount").val(lclTotalBalance2);
                        $("#txtTotalBalance").val('0');
                    }
                    
                } else {
                        $("#txtPayAmount").val(parseFloat(lclTotal1).toFixed(2));
                }
                summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);

        } else if($("#chkUpdate").val() == "2") {

            var lclPreviousBalance = parseInt($("#txtPreviousBalance").val());
            // alert(lclPreviousBalance);
            var lclTotal1 = amt;
            // alert(lclTotal1);
            var lclTotalBalance = parseFloat($('#txtTotalBalance').val());
            // alert(lclTotalBalance);

                if(lclPreviousBalance > 0) {

                    var lclTotalBalance1 = (parseFloat(lclPreviousBalance) - parseFloat(lclTotal1)).toFixed(2);
                    if(lclTotalBalance1 > 0) {
                        $("#txtTotalBalance").val(lclTotalBalance1);
                        $("#txtPayAmount").val('0');

                    } else {
                        var lclTotalBalance2 = lclTotalBalance1.substr(1);
                        $("#txtPayAmount").val(lclTotalBalance2);
                        $("#txtTotalBalance").val('0');
                    }
                    
                } else {
                        $("#txtPayAmount").val(parseFloat(lclTotal1).toFixed(2));
                }
                summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt);
        }

        
        lclSave();

        refreshAdd();
        $('#txtProduct').focus();
    }
// *******************delete rows**************
    
 $( document ).ready(function() {
    $(".delete-row").click(function() {
        // alert(JSON.stringify($(this)));
        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {
                
                    if($("#radIGST").val() == "1") {

                        var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {

                            // ***********Grand Total Calculation**********
                            var lclGrandTotal = $('#txtGrandTotal').val();
                            var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                            lclGrandTotal = parseFloat(lclGrandTotal).toFixed(2) - parseFloat(lclCurTot).toFixed(2);
                            $('#txtGrandTotal').val(parseFloat(lclGrandTotal).toFixed(2));

                            // **********delete row from localStorage*********
                            var lclTotalLen = $('input[name="record"]:checked').length;
                            // alert(lclTotalLen);
                            var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                            var lclSlInc = lclSlNo - 1;

                            // *******summary table calculation********
                            var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                            var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                            var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                            var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                            var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                            var lclIGST = $(this).parent().siblings(':nth-of-type(8)').html();
                            var lclGST = $(this).parent().siblings(':nth-of-type(9)').html();
                            var lclBasic = $(this).parent().siblings(':nth-of-type(10)').html();
                            var lclAmt = $(this).parent().siblings(':nth-of-type(11)').html();
                            // alert(lclAmt);
                            removeProductQTYEditUpdate(lclProduct, lclQTY);
                            $("#txtProductQtyAdd").val(lclProduct+","+lclQTY);
                            $("#txtProductQtyAdd").click();

                            $("#txtProductQtyAdd").val("");

                            if($("#txtSearch").val() == "") {
                                $("#txtPayAmount").val('');
                            }

                            summaryEditDelete(lclQTY, lclRate, lclIGST, lclGST, lclBasic, lclAmt);

                            // ******adjustment of sl_no************

                            var $tr = $(this).closest("tr");
                            $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                                return parseFloat($.trim(text)) - 1;
                            });
                            $tr.remove();
                            } else {
                                alert("Please select one checkbox at a time:");
                                return false;

                            }


                    } else {

                        var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {
                            // ***********Grand Total Calculation**********
                            var lclGrandTotal = $('#txtGrandTotal').val();
                            var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                            lclGrandTotal = parseFloat(lclGrandTotal).toFixed(2) - parseFloat(lclCurTot).toFixed(2);
                            $('#txtGrandTotal').val(parseFloat(lclGrandTotal).toFixed(2));

                            // **********delete row from localStorage*********
                            var lclTotalLen = $('input[name="record"]:checked').length;
                            // alert(lclTotalLen);
                            var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                            var lclSlInc = lclSlNo - 1;

                            // lclEdit(lclSlInc, lclTotalLen, 0);

                            // *******summary table calculation********
                            var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                            var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                            var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                            var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                            var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                            var lclCSGST = $(this).parent().siblings(':nth-of-type(8)').html();
                            var lclGST = $(this).parent().siblings(':nth-of-type(10)').html();
                            var lclBasic = $(this).parent().siblings(':nth-of-type(11)').html();
                            var lclAmt = $(this).parent().siblings(':nth-of-type(12)').html();
                            // alert(lclAmt);
                            removeProductQTYEditUpdate(lclProduct, lclQTY);
                            $("#txtProductQtyAdd").val(lclProduct+","+lclQTY);
                            $("#txtProductQtyAdd").click();

                            $("#txtProductQtyAdd").val("");

                            if($("#txtSearch").val() == "") {
                                $("#txtPayAmount").val('');
                            }

                            summaryEditDelete(lclQTY, lclRate, lclCSGST, lclGST, lclBasic, lclAmt);

                            // ******adjustment of sl_no************

                            var $tr = $(this).closest("tr");
                            $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                                return parseFloat($.trim(text)) - 1;
                            });
                            $tr.remove();
                            } else {
                                alert("Please select one checkbox at a time:");
                                return false;

                            }
                    }

                }

        });
    });

     $( document ).ready(function() {
    $(".delete-row1").click(function() {
        // alert(JSON.stringify($(this)));
        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {

                if($("#radIGST").val() == "1") {

                        var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {

                            // ***********Grand Total Calculation**********
                            var lclGrandTotal = $('#txtGrandTotal').val();
                            var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                            lclGrandTotal = parseFloat(lclGrandTotal).toFixed(2) - parseFloat(lclCurTot).toFixed(2);
                            $('#txtGrandTotal').val(parseFloat(lclGrandTotal).toFixed(2));

                            // **********delete row from localStorage*********
                            var lclTotalLen = $('input[name="record"]:checked').length;
                            // alert(lclTotalLen);
                            var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                            var lclSlInc = lclSlNo - 1;

                            lclEdit(lclSlInc, lclTotalLen, 0);

                            // *******summary table calculation********
                            var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                            var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                            var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                            var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                            var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                            var lclIGST = $(this).parent().siblings(':nth-of-type(8)').html();
                            var lclGST = $(this).parent().siblings(':nth-of-type(9)').html();
                            var lclBasic = $(this).parent().siblings(':nth-of-type(10)').html();
                            var lclAmt = $(this).parent().siblings(':nth-of-type(11)').html();
                            // alert(lclAmt);

                            $("#txtProductQtyAdd").val(lclProduct+","+lclQTY);
                            $("#txtProductQtyAdd").click();

                            $("#txtProductQtyAdd").val("");

                            if($("#txtSearch").val() == "") {
                                $("#txtPayAmount").val('');
                            }

                            summaryEditDelete(lclQTY, lclRate, lclIGST, lclGST, lclBasic, lclAmt);

                            // ******adjustment of sl_no************

                            var $tr = $(this).closest("tr");
                            $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                                return parseFloat($.trim(text)) - 1;
                            });
                            $tr.remove();
                            } else {
                                alert("Please select one checkbox at a time:");
                                return false;

                            }


                    } else {

                        var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {
                            // ***********Grand Total Calculation**********
                            var lclGrandTotal = $('#txtGrandTotal').val();
                            var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                            lclGrandTotal = parseFloat(lclGrandTotal).toFixed(2) - parseFloat(lclCurTot).toFixed(2);
                            $('#txtGrandTotal').val(parseFloat(lclGrandTotal).toFixed(2));

                            // **********delete row from localStorage*********
                            var lclTotalLen = $('input[name="record"]:checked').length;
                            // alert(lclTotalLen);
                            var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                            var lclSlInc = lclSlNo - 1;

                            lclEdit(lclSlInc, lclTotalLen, 0);

                            // *******summary table calculation********
                            var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                            var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                            var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                            var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                            var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                            var lclCSGST = $(this).parent().siblings(':nth-of-type(8)').html();
                            var lclGST = $(this).parent().siblings(':nth-of-type(10)').html();
                            var lclBasic = $(this).parent().siblings(':nth-of-type(11)').html();
                            var lclAmt = $(this).parent().siblings(':nth-of-type(12)').html();
                            // alert(lclAmt);

                            if($("#txtSearch").val() == "") {
                                $("#txtPayAmount").val('');
                            }

                            summaryEditDelete(lclQTY, lclRate, lclCSGST, lclGST, lclBasic, lclAmt);

                            // ******adjustment of sl_no************

                            var $tr = $(this).closest("tr");
                            $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                                return parseFloat($.trim(text)) - 1;
                            });
                            $tr.remove();
                            } else {
                                alert("Please select one checkbox at a time:");
                                return false;

                            }
                    }
                

                }

        });
    });
    // ************edit row************

    $(".edit-row").click(function() {

        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {

                if($("#radIGST").val() == "1") {

                var lclTotal = $('input[name="record"]:checked').length;
                // alert(lclTotal);
                if(lclTotal < 2) {

                    // *************************Edit of values***********************

                    var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                    var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                    var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                    var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                    var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                    var lclIGST = $(this).parent().siblings(':nth-of-type(8)').html();
                    var lclGST = $(this).parent().siblings(':nth-of-type(9)').html();
                    var lclBasic = $(this).parent().siblings(':nth-of-type(10)').html();
                    var lclAmt = $(this).parent().siblings(':nth-of-type(11)').html();
                    // alert(lclAmt);
                    removeProductQTYEditUpdate(lclProduct, lclQTY);

                    $("#txtProductQtyAdd").val(lclProduct+","+lclQTY);
                    $("#txtProductQtyAdd").click();

                    $("#txtProductQtyAdd").val("");

                    $("#selProduct").val(lclProduct);
                    $("#txtHSN").val(lclHSN);
                    $("#txtQTY").val(lclQTY);
                    $("#txtSqFt").val(lclSqft);
                    $("#txtRate").val(lclRate);
                    $("#txtGST").val(lclGST);
                    $("#txtSubTotal").val(lclAmt);

                    // ***********Delete local storage values************
                    var lclTotalLen = $('input[name="record"]:checked').length;

                    var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                    var lclSlInc = lclSlNo - 1;
                    lclEdit(lclSlInc, lclTotalLen,0);

                    if($("#txtSearch").val() == "") {
                        $("#txtPayAmount").val('');
                    }

                    // **************Grand Total after delete or edit of values****************

                    var total = $('#txtGrandTotal').val();
                    var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                    total = parseFloat(total).toFixed(2) - parseFloat(lclCurTot).toFixed(2);

                    $('#txtGrandTotal').val(parseFloat(total).toFixed(2));

                    summaryEditDelete(lclQTY, lclRate, lclIGST, lclGST, lclBasic, lclAmt);

                    var $tr = $(this).closest("tr");
                    $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                        return parseFloat($.trim(text)) - 1;
                    });
                    $tr.remove();
                } else {
                    alert("Please select one checkbox at a time:");
                    return false;
                }

            } else {


                var lclTotal = $('input[name="record"]:checked').length;
                // alert(lclTotal);
                if(lclTotal < 2) {

                   // *************************Edit of values***********************

                    var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                    var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                    var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                    var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                    var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                    var lclCSGST = $(this).parent().siblings(':nth-of-type(8)').html();
                    var lclGST = $(this).parent().siblings(':nth-of-type(10)').html();
                    var lclBasic = $(this).parent().siblings(':nth-of-type(11)').html();
                    var lclAmt = $(this).parent().siblings(':nth-of-type(12)').html();
                    // alert(lclAmt);
                    removeProductQTYEditUpdate(lclProduct, lclQTY);

                    $("#selProduct").val(lclProduct);
                    $("#txtHSN").val(lclHSN);
                    $("#txtQTY").val(lclQTY);
                    $("#txtSqFt").val(lclSqft);
                    $("#txtRate").val(lclRate);
                    $("#txtGST").val(lclGST);
                    $("#txtSubTotal").val(lclAmt);

                    // ***********Delete local storage values************
                    var lclTotalLen = $('input[name="record"]:checked').length;

                    var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                    var lclSlInc = lclSlNo - 1;
                    // lclEdit(lclSlInc, lclTotalLen, 0);

                    if($("#txtSearch").val() == "") {
                        $("#txtPayAmount").val('');
                    }

                    // **************Grand Total after delete or edit of values****************

                    var total = $('#txtGrandTotal').val();
                    var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                    total = parseFloat(total).toFixed(2) - parseFloat(lclCurTot).toFixed(2);

                    $('#txtGrandTotal').val(parseFloat(total).toFixed(2));

                    summaryEditDelete(lclQTY, lclRate, lclCSGST, lclGST, lclBasic, lclAmt);

                    var $tr = $(this).closest("tr");
                    $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                        return parseFloat($.trim(text)) - 1;
                    });
                    $tr.remove();
                } else {
                    alert("Please select one checkbox at a time:");
                    return false;
                }

              }


            } 
        });
    });
});

$(".edit-row1").click(function() {

        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {

                if($("#radIGST").val() == "1") {

                var lclTotal = $('input[name="record"]:checked').length;
                // alert(lclTotal);
                if(lclTotal < 2) {

                    // *************************Edit of values***********************

                    var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                    var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                    var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                    var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                    var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                    var lclIGST = $(this).parent().siblings(':nth-of-type(8)').html();
                    var lclGST = $(this).parent().siblings(':nth-of-type(9)').html();
                    var lclBasic = $(this).parent().siblings(':nth-of-type(10)').html();
                    var lclAmt = $(this).parent().siblings(':nth-of-type(11)').html();
                    // alert(lclAmt);

                    $("#selProduct").val(lclProduct);
                    $("#txtHSN").val(lclHSN);
                    $("#txtQTY").val(lclQTY);
                    $("#txtSqFt").val(lclSqft);
                    $("#txtRate").val(lclRate);
                    $("#txtGST").val(lclGST);
                    $("#txtSubTotal").val(lclAmt);

                    // ***********Delete local storage values************
                    var lclTotalLen = $('input[name="record"]:checked').length;

                    var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                    var lclSlInc = lclSlNo - 1;
                    // lclEdit(lclSlInc, lclTotalLen, 0);

                    if($("#txtSearch").val() == "") {
                        $("#txtPayAmount").val('');
                    }

                    // **************Grand Total after delete or edit of values****************

                    var total = $('#txtGrandTotal').val();
                    var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                    total = parseFloat(total).toFixed(2) - parseFloat(lclCurTot).toFixed(2);

                    $('#txtGrandTotal').val(parseFloat(total).toFixed(2));

                    summaryEditDelete(lclQTY, lclRate, lclIGST, lclGST, lclBasic, lclAmt);

                    var $tr = $(this).closest("tr");
                    $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                        return parseFloat($.trim(text)) - 1;
                    });
                    $tr.remove();
                } else {
                    alert("Please select one checkbox at a time:");
                    return false;
                }

            } else {


                var lclTotal = $('input[name="record"]:checked').length;
                // alert(lclTotal);
                if(lclTotal < 2) {

                   // *************************Edit of values***********************

                    var lclProduct = $(this).parent().siblings(':nth-of-type(3)').html();
                    var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                    var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                    var lclSqft = $(this).parent().siblings(':nth-of-type(6)').html();
                    var lclRate = $(this).parent().siblings(':nth-of-type(7)').html();
                    var lclCSGST = $(this).parent().siblings(':nth-of-type(8)').html();
                    var lclGST = $(this).parent().siblings(':nth-of-type(10)').html();
                    var lclBasic = $(this).parent().siblings(':nth-of-type(11)').html();
                    var lclAmt = $(this).parent().siblings(':nth-of-type(12)').html();
                    // alert(lclAmt);

                    $("#txtProductQtyAdd").val(lclProduct+","+lclQTY);
                    $("#txtProductQtyAdd").click();

                    $("#txtProductQtyAdd").val("");

                    $("#selProduct").val(lclProduct);
                    $("#txtHSN").val(lclHSN);
                    $("#txtQTY").val(lclQTY);
                    $("#txtSqFt").val(lclSqft);
                    $("#txtRate").val(lclRate);
                    $("#txtGST").val(lclGST);
                    $("#txtSubTotal").val(lclAmt);

                    // ***********Delete local storage values************
                    var lclTotalLen = $('input[name="record"]:checked').length;

                    var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                    var lclSlInc = lclSlNo - 1;

                    if($("#txtSearch").val() == "") {
                        $("#txtPayAmount").val('');
                    }

                    // **************Grand Total after delete or edit of values****************

                    var total = $('#txtGrandTotal').val();
                    var lclCurTot = $("#txtSubTotal-" + $(this).attr('id')).html();
                    total = parseFloat(total).toFixed(2) - parseFloat(lclCurTot).toFixed(2);

                    $('#txtGrandTotal').val(parseFloat(total).toFixed(2));

                    summaryEditDelete(lclQTY, lclRate, lclCSGST, lclGST, lclBasic, lclAmt);

                    var $tr = $(this).closest("tr");
                    $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                        return parseFloat($.trim(text)) - 1;
                    });
                    $tr.remove();
                } else {
                    alert("Please select one checkbox at a time:");
                    return false;
                }

              }


            } 
        });
    });
});


    $("form")

        .submit(function() {
            localStorage.clear();
        });
    $(window).unload(function() {
        localStorage.clear();
    });


function subTotal() {

     var lclRate = document.getElementById('txtRate').value;// == "" ? 0 : document.getElementById('txtRate').value;
     // alert(lclRate);
     var txtQTY = document.getElementById('txtQTY').value; // == "" ? 0 : document.getElementById('txtQTY').value;
     var txtSubTotal = document.getElementById('txtSubTotal');
     var txtGST = document.getElementById('txtGST').value;
     var txtSqFt = document.getElementById('txtSqFt').value;

     if(txtSqFt == "") {
        var lclRateQtySqFt = lclRate * txtQTY;
     } else if(txtQTY == "") {
        var lclRateQtySqFt = lclRate * txtSqFt;
     } else {
        var lclRateQtySqFt = lclRate * txtQTY * txtSqFt;
     }

     var lclGST = parseFloat(lclRateQtySqFt) + ((parseFloat(lclRateQtySqFt) * parseFloat(txtGST)/100));
     // var lclRes = (parseFloat(txtQTY) * parseFloat(lclGST)).toFixed(2);

     txtSubTotal.value = parseFloat(lclGST).toFixed(2);
 
  
}

  function taxCal() {
   
     var txtGrandTotal = document.getElementById('txtGrandTotal');
     var txtSubTotal = document.getElementById('txtSubTotal').value;
    

  if (!txtGrandTotal.value)
    txtGrandTotal.value =  parseFloat(txtSubTotal).toFixed(2);
  else
    txtGrandTotal.value =  (parseFloat(txtGrandTotal.value) + parseFloat(txtSubTotal)).toFixed(2);
     
  }

  function credit() {
    // credit
    var lclCreditAmt = (document.getElementById('txtCreditAmt').value) == "" ? 00 : document.getElementById('txtCreditAmt').value;
    var lclRound = (document.getElementById('txtRound').value) == "" ? 00 : document.getElementById('txtRound').value;
    var lclGraTot = document.getElementById('txtGraTot').value;
    var lclCreditAmt1 = (document.getElementById('txtCreditAmt1').value) == "" ? 00 : document.getElementById('txtCreditAmt1').value;
    var lclRound1 = (document.getElementById('txtRound1').value) == "" ? 00 : document.getElementById('txtRound1').value;
    // alert(lclRound1);

    var lclResult = (parseFloat(lclGraTot) + parseFloat(lclCreditAmt1)).toFixed(2);

    $('#txtGraTot').val(parseFloat(lclResult).toFixed(2));
    $('#txtCreditAmt1').val(parseFloat(lclCreditAmt).toFixed(2));

    var lclGraTot = document.getElementById('txtGraTot').value;
    var lclCreditAmt1 = document.getElementById('txtCreditAmt1').value;

    var lclRes = (parseFloat(lclGraTot) - parseFloat(lclCreditAmt1)).toFixed(2);
    $('#txtGraTot').val(parseFloat(lclRes).toFixed(2));

    // Round off
    // if(lclRound == '-') {
    //     // alert(lclRound);
    // var lclGraTot = document.getElementById('txtGraTot').value;
    // var lclResult1 = (parseFloat(lclGraTot) + parseFloat(lclRound1)).toFixed(2);

    // $('#txtGraTot').val(parseFloat(lclResult1).toFixed(2));
    // $('#txtRound1').val(parseFloat(lclRound).toFixed(2));

    // var lclGraTot = document.getElementById('txtGraTot').value;
    // var lclRound1 = document.getElementById('txtRound1').value;

    // var lclRes1 = (parseFloat(lclGraTot) + parseFloat(lclRound1)).toFixed(2);
    // $('#txtGraTot').val(parseFloat(lclRes1).toFixed(2));

    // } else {

        if(lclRound.charAt(0) == "-") {
            // alert("inside if");
            // substring(4, 1)
            
            var lclGraTot = document.getElementById('txtGraTot').value;
            var lclResult1 = (parseFloat(lclGraTot) - parseFloat(lclRound1)).toFixed(2);

            $('#txtGraTot').val(parseFloat(lclResult1).toFixed(2));
            $('#txtRound1').val(parseFloat(lclRound).toFixed(2));
    

            var lclGraTot = document.getElementById('txtGraTot').value;
            var lclRound1 = document.getElementById('txtRound1').value;

            var lclRes1 = (parseFloat(lclGraTot) - parseFloat(lclRound1)).toFixed(2);
            $('#txtGraTot').val(parseFloat(lclRes1).toFixed(2));

        } else {

            // alert("else");

            var lclGraTot = document.getElementById('txtGraTot').value;
            var lclResult1 = (parseFloat(lclGraTot) - parseFloat(lclRound1)).toFixed(2);

            $('#txtGraTot').val(parseFloat(lclResult1).toFixed(2));
            $('#txtRound1').val(parseFloat(lclRound).toFixed(2));
    

            var lclGraTot = document.getElementById('txtGraTot').value;
            var lclRound1 = document.getElementById('txtRound1').value;

            var lclRes1 = (parseFloat(lclGraTot) + parseFloat(lclRound1)).toFixed(2);
            $('#txtGraTot').val(parseFloat(lclRes1).toFixed(2));

        }

    }


            function onChange() {

              if ($('#selSupplier').val() == "") {
                    alert("Please Select Supplier.");
                    $('#selSupplier').focus();
                    return false;
                }
 
                    var lclGrandTotal = $('#txtGraTot').val();
                    if(lclGrandTotal == '0.00') {
                        $("#txtSearch").attr("readonly", false);
                        $('#txtSearch').focus();

                    } else {
                        $("#txtSearch").attr("readonly", true);
                        alert("Please complete the present Bill:");
                    }
                }

        function onChange1() {

              if ($('#sel').val() == "") {
                    alert("Please Select Supplier.");
                    $('#sel').focus();
                    return false;
                }
 
                    var lclGrandTotal = $('#txtGraTot').val();
                    if(lclGrandTotal == '0.00') {
                        $("#txtSearch").attr("readonly", false);
                        $('#txtSearch').focus();
                        $("#txtDCNo").prop('readonly', true);
                        $("#btn_add").prop('disabled', true);
                        $("#add").prop('disabled', true);
                        $(".delete-row").prop('disabled', true);
                        $(".edit-row").prop('disabled', true);
                        $("#txtQTY").prop('readonly', true);
                        $("#txtRate").prop('readonly', true);

                    } else {
                        $("#txtSearch").attr("readonly", true);
                        alert("Please complete the present Bill:");
                    }
                }

                function refreshAdd() {

                    $('#selProduct').val('');
                    $('#txtHSN').val('');
                    $('#txtQTY').val('');
                    $('#txtSqFt').val('');
                    $('#txtRate').val('');
                    $('#txtCGST2').val('');
                    // $('#txtGST').val('');
                    $('#txtBasicAmt').val('');
                    $('#txtSubTotal').val('');
                    // $('#txtProduct').focus();
                    $('#txtProduct').focus();

                }

function summaryGst(gst, rate, QTY, amt, lclRateQTY, lclBasicAmt) {

  // var lclDiscount = (parseFloat(discount * QTY)/100).toFixed(2);

  var lcl0A = document.getElementById('txt0A');
  var lcl0B = document.getElementById('txt0B');
  var lcl0C = document.getElementById('txt0C');
  var lcl0D = document.getElementById('txt0D');
  var lcl0D = document.getElementById('txtIGST0D');
  var lcl0E = document.getElementById('txt0E');

  var lcl5A = document.getElementById('txt5A');
  var lcl5B = document.getElementById('txt5B');
  var lcl5C = document.getElementById('txt5C');
  var lcl5D = document.getElementById('txtIGST5D');
  var lcl5E = document.getElementById('txt5E');

  var lcl12A = document.getElementById('txt12A');
  var lcl12B = document.getElementById('txt12B');
  var lcl12C = document.getElementById('txt12C');
  var lcl12D = document.getElementById('txtIGST12D');
  var lcl12E = document.getElementById('txt12E');

  var lcl18A = document.getElementById('txt18A');
  var lcl18B = document.getElementById('txt18B');
  var lcl18C = document.getElementById('txt18C');
  var lcl18D = document.getElementById('txtIGST18D');
  var lcl18E = document.getElementById('txt18E');

  var lcl28A = document.getElementById('txt28A');
  var lcl28B = document.getElementById('txt28B');
  var lcl28C = document.getElementById('txt28C');
  var lcl28D = document.getElementById('txtIGST28D');
  var lcl28E = document.getElementById('txt28E');

  var lclTotal = document.getElementById('txtTotal');
  var lclCGST = document.getElementById('txtCGST');
  var lclSGST = document.getElementById('txtSGST');
  var lclIGST = document.getElementById('txtIGSTTotal');
  var lclGraTotal = document.getElementById('txtGraTot');

  // var lcl+gst+A;
  
  switch(gst){
    case '0':
    // alert("0%");

     if (!lcl0A.value)
        lcl0A.value =  parseFloat(lclBasicAmt).toFixed(2);
     else
        lcl0A.value = (parseFloat(lcl0A.value) + parseFloat(lclBasicAmt)).toFixed(2);

      if (!lcl0D.value)
        lcl0D.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl0D.value = (parseFloat(lcl0D.value) + parseFloat(lclRateQTY)).toFixed(2);

    if (!lcl0E.value)
        lcl0E.value =  parseFloat(amt).toFixed(2);
     else
        lcl0E.value = (parseFloat(lcl0E.value) + parseFloat(amt)).toFixed(2);

// ------------------------------0% total calculation-----------------------------

  
     if (!lclTotal.value)
        lclTotal.value =  parseFloat(lcl0A.value).toFixed(2);
     else
        lclTotal.value = (parseFloat(lclTotal.value) + parseFloat(lclBasicAmt)).toFixed(2);

      if(!lclIGST.value)
        lclIGST.value = parseFloat(lclRateQTY).toFixed(2);
     else
        lclIGST.value = (parseFloat(lclIGST.value) + parseFloat(lclRateQTY)).toFixed(2);


      if (!lclGraTotal.value)
        lclGraTotal.value =  parseFloat(amt).toFixed(2);
     else
        lclGraTotal.value = (parseFloat(lclGraTotal.value) + parseFloat(amt)).toFixed(2);


    break;

    case '5':
    // alert("5%");

     if (!lcl5A.value)
        lcl5A.value =  parseFloat(lclBasicAmt).toFixed(2);
     else
        lcl5A.value = (parseFloat(lcl5A.value) + parseFloat(lclBasicAmt)).toFixed(2);

    if($("#radIGST").val() == "0") {

     if (!lcl5B.value)
        lcl5B.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl5B.value = (parseFloat(lcl5B.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lcl5C.value)
        lcl5C.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl5C.value = (parseFloat(lcl5C.value) + parseFloat(lclRateQTY)).toFixed(2);

    } else {

        if (!lcl5D.value)
            lcl5D.value =  parseFloat(lclRateQTY).toFixed(2);
        else
            lcl5D.value = (parseFloat(lcl5D.value) + parseFloat(lclRateQTY)).toFixed(2);
    }

     if (!lcl5E.value)
        lcl5E.value =  parseFloat(amt).toFixed(2);
     else
        lcl5E.value = (parseFloat(lcl5E.value) + parseFloat(amt)).toFixed(2);

  // --------------------------5% total calculation---------------------------

     if (!lclTotal.value)
        lclTotal.value =  parseFloat(lcl5A.value).toFixed(2);
     else
        lclTotal.value = (parseFloat(lclTotal.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lclCGST.value)
        lclCGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclCGST.value = (parseFloat(lclCGST.value) + parseFloat(lclRateQTY)).toFixed(2);

      if (!lclSGST.value)
        lclSGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclSGST.value = (parseFloat(lclSGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {
      if(!lclIGST.value)
        lclIGST.value = parseFloat(lclRateQTY).toFixed(2);
     else
        lclIGST.value = (parseFloat(lclIGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    }

      if (!lclGraTotal.value)
        lclGraTotal.value =  parseFloat(amt).toFixed(2);
     else
        lclGraTotal.value = (parseFloat(lclGraTotal.value) + parseFloat(amt)).toFixed(2);


 
    break;

    case '12':
    // alert("12%");


     if (!lcl12A.value)
        lcl12A.value =  parseFloat(lclBasicAmt).toFixed(2);
     else
        lcl12A.value = (parseFloat(lcl12A.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lcl12B.value)
        lcl12B.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl12B.value = (parseFloat(lcl12B.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lcl12C.value)
        lcl12C.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl12C.value = (parseFloat(lcl12C.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {
     if (!lcl12D.value)
        lcl12D.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl12D.value = (parseFloat(lcl12D.value) + parseFloat(lclRateQTY)).toFixed(2);
    }

     if (!lcl12E.value)
        lcl12E.value =  parseFloat(amt).toFixed(2);
     else
        lcl12E.value = (parseFloat(lcl12E.value) + parseFloat(amt)).toFixed(2);

  // --------------------12% total calculation-----------------------

     if (!lclTotal.value)
        lclTotal.value =  parseFloat(lcl12A.value).toFixed(2);
     else
        lclTotal.value = (parseFloat(lclTotal.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lclCGST.value)
        lclCGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclCGST.value = (parseFloat(lclCGST.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lclSGST.value)
        lclSGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclSGST.value = (parseFloat(lclSGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {
     if(!lclIGST.value)
        lclDisc.value = parseFloat(lclRateQTY).toFixed(2);
     else
        lclIGST.value = (parseFloat(lclIGST.value) + parseFloat(lclRateQTY)).toFixed(2);

    }

     if (!lclGraTotal.value)
        lclGraTotal.value =  parseFloat(amt).toFixed(2);
     else
        lclGraTotal.value = (parseFloat(lclGraTotal.value) + parseFloat(amt)).toFixed(2);

    break;

    case '18':
    // alert("18%");

     if (!lcl18A.value)
        lcl18A.value =  parseFloat(lclBasicAmt).toFixed(2);
     else
        lcl18A.value = (parseFloat(lcl18A.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lcl18B.value)
        lcl18B.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl18B.value = (parseFloat(lcl18B.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lcl18C.value)
        lcl18C.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl18C.value = (parseFloat(lcl18C.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {

     if (!lcl18D.value)
        lcl18D.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl18D.value = (parseFloat(lcl18D.value) + parseFloat(lclRateQTY)).toFixed(2);

    }

     if (!lcl18E.value)
        lcl18E.value =  parseFloat(amt).toFixed(2);
     else
        lcl18E.value = (parseFloat(lcl18E.value) + parseFloat(amt)).toFixed(2);

// ---------------18% total calculation--------------

     if (!lclTotal.value)
        lclTotal.value =  parseFloat(lcl18A.value).toFixed(2);
     else
        lclTotal.value = (parseFloat(lclTotal.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lclCGST.value)
        lclCGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclCGST.value = (parseFloat(lclCGST.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lclSGST.value)
        lclSGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclSGST.value = (parseFloat(lclSGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {
     if(!lclIGST.value)
        lclIGST.value = parseFloat(lclRateQTY).toFixed(2);
     else
        lclIGST.value = (parseFloat(lclIGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    }

     if (!lclGraTotal.value)
        lclGraTotal.value =  parseFloat(amt).toFixed(2);
     else
        lclGraTotal.value = (parseFloat(lclGraTotal.value) + parseFloat(amt)).toFixed(2);

  
    break;

    case '28':
    // alert("28%");


     if (!lcl28A.value)
        lcl28A.value =  parseFloat(lclBasicAmt).toFixed(2);
     else
        lcl28A.value = (parseFloat(lcl28A.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lcl28B.value)
        lcl28B.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl28B.value = (parseFloat(lcl28B.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lcl28C.value)
        lcl28C.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl28C.value = (parseFloat(lcl28C.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {
     if (!lcl28D.value)
        lcl28D.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lcl28D.value = (parseFloat(lcl28D.value) + parseFloat(lclRateQTY)).toFixed(2);
    }

     if (!lcl28E.value)
        lcl28E.value =  parseFloat(amt).toFixed(2);
     else
        lcl28E.value = (parseFloat(lcl28E.value) + parseFloat(amt)).toFixed(2);

  // -------------------28% total calculation-------------------------

     if (!lclTotal.value)
        lclTotal.value =  parseFloat(lcl28A.value).toFixed(2);
     else
        lclTotal.value = (parseFloat(lclTotal.value) + parseFloat(lclBasicAmt)).toFixed(2);
    if($("#radIGST").val() == "0") {
     if (!lclCGST.value)
        lclCGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclCGST.value = (parseFloat(lclCGST.value) + parseFloat(lclRateQTY)).toFixed(2);

     if (!lclSGST.value)
        lclSGST.value =  parseFloat(lclRateQTY).toFixed(2);
     else
        lclSGST.value = (parseFloat(lclSGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    } else {
     if(!lclIGST.value)
        lclIGST.value = parseFloat(lclRateQTY).toFixed(2);
     else
        lclIGST.value = (parseFloat(lclIGST.value) + parseFloat(lclRateQTY)).toFixed(2);
    }
     if (!lclGraTotal.value)
        lclGraTotal.value =  parseFloat(amt).toFixed(2);
     else
        lclGraTotal.value = (parseFloat(lclGraTotal.value) + parseFloat(amt)).toFixed(2);
        break;

  }
}

function summaryEditDelete(lclQTY, lclRate, lclCSGST, lclGST, lclBasic, lclAmt) {

 var lclRQ = lclQTY * lclRate;
 // var lclDiscount = (parseFloat(lclDisc * lclQTY)/100).toFixed(2);
 var gst = lclGST.replace('.00', '');

  // alert(lclAmt);
    switch(lclGST) {

      case '0':
 
         var lcl0A =  $('#txt0A').val();
         var lcl0E = $('#txt0E').val();
         // alert(lcl0E);
         var lclRateQTY1 = (parseFloat(lcl0A) - parseFloat(lclRQ)).toFixed(2);
         var lclRateQTY2 = (parseFloat(lcl0E) - parseFloat(lclAmt)).toFixed(2);
         // alert(lclRateQTY2);
         $('#txt0A').val(lclRateQTY1);
         $('#txt0E').val(lclRateQTY2);

         var lclTotal1 = $('#txtTotal').val();
         var lclGraTotal1 = $('#txtGraTot').val();

         var lclTotal0A = (parseFloat(lclTotal1) - parseFloat(lclRQ)).toFixed(2);
         var lclGraTotal0A = (parseFloat(lclGraTotal1) - parseFloat(lclAmt)).toFixed(2);

         $('#txtTotal').val(lclTotal0A);
         $('#txtGraTot').val(lclGraTotal0A);

         var lclD =  $('#txtIGST'+gst+'D').val();
         var lclD1 = (parseFloat(lclD) - parseFloat(lclCSGST)).toFixed(2);
         $('#txtIGST'+gst+'D').val(lclD1);

         var lclDisc1 = $('#txtIGSTTotal').val();
         var lclDisc2 = (parseFloat(lclDisc1) - parseFloat(lclCSGST)).toFixed(2);
         $('#txtIGSTTotal').val(lclDisc2);
         break;

      default:
         var lclA = $('#txt'+lclGST+'A').val();
         var lclE = $('#txt'+lclGST+'E').val();

         var lclRateQTY2 = (parseFloat(lclA) - parseFloat(lclBasic)).toFixed(2);
         var lclRateQTY3 = (parseFloat(lclE) - parseFloat(lclAmt)).toFixed(2);

         $('#txt'+lclGST+'A').val(parseFloat(lclRateQTY2).toFixed(2));
         $('#txt'+lclGST+'E').val(lclRateQTY3);

         var lclTotal2 = $('#txtTotal').val();
         var lclGraTotal2 = $('#txtGraTot').val();

         var lclTotal5A = (parseFloat(lclTotal2) - parseFloat(lclBasic)).toFixed(2);
         var lclGraTotal5A = (parseFloat(lclGraTotal2) - parseFloat(lclAmt)).toFixed(2);

         $('#txtTotal').val(parseFloat(lclTotal5A).toFixed(2));
         $('#txtGraTot').val(parseFloat(lclGraTotal5A).toFixed(2));
         if($("#radIGST").val() == "0") {
             var lclB = $('#txt'+lclGST+'B').val();
             var lclCSGST1 = (parseFloat(lclB) - parseFloat(lclCSGST)).toFixed(2);
             $('#txt'+lclGST+'B').val(parseFloat(lclCSGST1).toFixed(2));
             $('#txt'+lclGST+'C').val(parseFloat(lclCSGST1).toFixed(2));

             var lclCGST = $('#txtCGST').val();
             var lclTotCSGST2 = (parseFloat(lclCGST) - parseFloat(lclCSGST)).toFixed(2);
             $('#txtCGST').val(parseFloat(lclTotCSGST2).toFixed(2));
             $('#txtSGST').val(parseFloat(lclTotCSGST2).toFixed(2));

         } else {
            var lclD = $('#txtIGST'+gst+'D').val();
            var lclD1 = (parseFloat(lclD) - parseFloat(lclCSGST)).toFixed(2);
            $('#txtIGST'+gst+'D').val(parseFloat(lclD1).toFixed(2));

            var lclDisc1 = $('#txtIGSTTotal').val();
            var lclDisc2 = (parseFloat(lclDisc1) - parseFloat(lclCSGST)).toFixed(2);
            $('#txtIGSTTotal').val(parseFloat(lclDisc2).toFixed(2));
         }
         
      break;
    }
}
    
$( document ).ready(function() {

    $('#txtDate').bind('keyup','keydown', function(event) {
    var inputLength = event.target.value.length;
    if (event.keyCode != 10){
      if(inputLength === 4 || inputLength === 7){
        var thisVal = event.target.value;
        thisVal += '/';
        $(event.target).val(thisVal);
      }
    }
  });

 $('#txtExpiry').bind('keydown', function(event) {
    var inputLength = event.target.value.length;
    if (event.keyCode != 8){
      if(inputLength === 2){
        var thisVal = event.target.value;
        thisVal += '/';
        $(event.target).val(thisVal);
      }
    }
  });
   
   $(document).keydown(function(event) {
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });

$(document).on('keydown', 'input,select, button', function (ee) {
    if (ee.which == 13) {
        ee.preventDefault();
        // Get all focusable elements on the page
        var $canfocus = $("#txtProduct, #txtHSN, #txtQTY, #txtRate, #txtGST, #txtSqFt, #add");
        var index = $canfocus.index(this) + 1;
        if (index >= $canfocus.length) index = 0;
        $canfocus.eq(index).focus();

       }
    });
  });


function refreshTable() {

    $("#txt0A").val('0.00');
    $("#txt0B").val('0.00');
    $("#txt0C").val('0.00');
    $("#txt0E").val('0.00');

    $("#txt5A").val('0.00');
    $("#txt5B").val('0.00');
    $("#txt5C").val('0.00');
    $("#txt5E").val('0.00');

    $("#txt12A").val('0.00');
    $("#txt12B").val('0.00');
    $("#txt12C").val('0.00');
    $("#txt12E").val('0.00');

    $("#txt18A").val('0.00');
    $("#txt18B").val('0.00');
    $("#txt18C").val('0.00');
    $("#txt18E").val('0.00');

    $("#txt28A").val('0.00');
    $("#txt28B").val('0.00');
    $("#txt28C").val('0.00');
    $("#txt28E").val('0.00');

    $("#txtTotal").val('0.00');
    $("#txtCGST").val('0.00');
    $("#txtSGST").val('0.00');
    $("#txtGraTot").val('0.00');

    $("#txtPreviousBalance").val('0');
    $("#txtPayAmount").val('0');
    $("#txtTotalBalance").val('0');


}
// new code starts
function save() {

        if($("#radIGST").val() == "1") {

            $('#selProduct1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(3)").each(function () {
                var lclProduct = $(this).html();
                 if($('#selProduct1').val() != "") {
                    $('#selProduct1').val($('#selProduct1').val()+"<>"+lclProduct);
                  } else {
                    $('#selProduct1').val(lclProduct);
                  }
            });

            $('#txtHSN1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(4)").each(function () {
                var lclHSN = $(this).html();

                if(lclHSN != "") {
                    if($('#txtHSN1').val() != "") {
                        $('#txtHSN1').val($('#txtHSN1').val()+"<>"+lclHSN);
                    } else {
                        $('#txtHSN1').val(lclHSN);
                    }
                } else {
                    if($('#txtHSN1').val() != "") {
                        $('#txtHSN1').val($('#txtHSN1').val()+"<>"+"0");
                    } else {
                        $('#txtHSN1').val("0");
                    }
                }
                 
            });

            $('#txtQTY1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(5)").each(function () {
                var lclQTY = $(this).html();
                 if($('#txtQTY1').val() != "") {
                    $('#txtQTY1').val($('#txtQTY1').val()+"<>"+lclQTY);
                  } else {
                    $('#txtQTY1').val(lclQTY);
                  }
            });

            $('#txtSqFt1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(6)").each(function () {
                var lclSqFt = $(this).html();
                if(lclSqFt != "") {
                    if($('#txtSqFt1').val() != "") {
                        $('#txtSqFt1').val($('#txtSqFt1').val()+"<>"+lclSqFt);
                    } else {
                        $('#txtSqFt1').val(lclSqFt);
                    }
                } else {
                    if($('#txtSqFt1').val() != "") {
                        $('#txtSqFt1').val($('#txtSqFt1').val()+"<>"+"0");
                    } else {
                        $('#txtSqFt1').val("0");
                    }
                }
            });

            $('#txtRate1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(7)").each(function () {
                var lclRate = $(this).html();
                 if($('#txtRate1').val() != "") {
                    $('#txtRate1').val($('#txtRate1').val()+"<>"+lclRate);
                  } else {
                    $('#txtRate1').val(lclRate);
                  }
            });

            $('#txtIGST1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(8)").each(function () {
                var lclIGST = $(this).html();

                if(lclIGST != "") {
                    if($('#txtIGST1').val() != "") {
                        $('#txtIGST1').val($('#txtIGST1').val()+"<>"+lclIGST);
                    } else {
                        $('#txtIGST1').val(lclIGST);
                    }
                } else {
                    if($('#txtIGST1').val() != "") {
                        $('#txtIGST1').val($('#txtIGST1').val()+"<>"+"0");
                    } else {
                        $('#txtIGST1').val("0");
                    }
                }
            });

            $('#selGST1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(9)").each(function () {
                var lclGST = $(this).html();
                 if($('#selGST1').val() != "") {
                    $('#selGST1').val($('#selGST1').val()+"<>"+lclGST);
                  } else {
                    $('#selGST1').val(lclGST);
                  }
            });
            

            $('#txtBasicAmt1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(10)").each(function () {
                var lclBasicAmount = $(this).html();
                 if($('#txtBasicAmt1').val() != "") {
                    $('#txtBasicAmt1').val($('#txtBasicAmt1').val()+"<>"+lclBasicAmount);
                  } else {
                    $('#txtBasicAmt1').val(lclBasicAmount);
                  }
            });

            $('#txtSubTotal1').val('');
            $("#tabledataIGST").children("tbody").children("tr").children("td:nth-child(11)").each(function () {
                var lclAmount = $(this).html();
                 if($('#txtSubTotal1').val() != "") {
                    $('#txtSubTotal1').val($('#txtSubTotal1').val()+"<>"+lclAmount);
                  } else {
                    $('#txtSubTotal1').val(lclAmount);
                  }
            });

            var count = ($('#txtSubTotal1').val().match(/<>/g) || []).length;

            for(var i = 0; i <= count; i++) {

                 if(i != 0) {
                    $('#txtCGST1').val($('#txtCGST1').val()+"<>"+"0");
                  } else {
                    $('#txtCGST1').val("0");
                  }

                  if(i != 0) {
                    $('#txtSGST1').val($('#txtSGST1').val()+"<>"+"0");
                  } else {
                    $('#txtSGST1').val("0");
                  }
            }

        } else {

            $('#selProduct1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(3)").each(function () {
                var lclProduct = $(this).html();
                 if($('#selProduct1').val() != "") {
                    $('#selProduct1').val($('#selProduct1').val()+"<>"+lclProduct);
                  } else {
                    $('#selProduct1').val(lclProduct);
                  }
            });

            $('#txtHSN1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(4)").each(function () {
                var lclHSN = $(this).html();

                if(lclHSN != "") {
                    if($('#txtHSN1').val() != "") {
                        $('#txtHSN1').val($('#txtHSN1').val()+"<>"+lclHSN);
                    } else {
                        $('#txtHSN1').val(lclHSN);
                    }
                } else {
                    if($('#txtHSN1').val() != "") {
                        $('#txtHSN1').val($('#txtHSN1').val()+"<>"+"0");
                    } else {
                        $('#txtHSN1').val("0");
                    }
                }
                 
            });

            $('#txtQTY1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(5)").each(function () {
                var lclQTY = $(this).html();
                 if($('#txtQTY1').val() != "") {
                    $('#txtQTY1').val($('#txtQTY1').val()+"<>"+lclQTY);
                  } else {
                    $('#txtQTY1').val(lclQTY);
                  }
            });

            $('#txtSqFt1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(6)").each(function () {
                var lclSqFt = $(this).html();
                if(lclSqFt != "") {
                    if($('#txtSqFt1').val() != "") {
                        $('#txtSqFt1').val($('#txtSqFt1').val()+"<>"+lclSqFt);
                    } else {
                        $('#txtSqFt1').val(lclSqFt);
                    }
                } else {
                    if($('#txtSqFt1').val() != "") {
                        $('#txtSqFt1').val($('#txtSqFt1').val()+"<>"+"0");
                    } else {
                        $('#txtSqFt1').val("0");
                    }
                }
            });

            $('#txtRate1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(7)").each(function () {
                var lclRate = $(this).html();
                 if($('#txtRate1').val() != "") {
                    $('#txtRate1').val($('#txtRate1').val()+"<>"+lclRate);
                  } else {
                    $('#txtRate1').val(lclRate);
                  }
            });

            $('#txtCGST1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(8)").each(function () {
                var lclCGST = $(this).html();
                if(lclCGST != "") {
                    if($('#txtCGST1').val() != "") {
                        $('#txtCGST1').val($('#txtCGST1').val()+"<>"+lclCGST);
                    } else {
                        $('#txtCGST1').val(lclCGST);
                    }
                } else {
                    if($('#txtCGST1').val() != "") {
                        $('#txtCGST1').val($('#txtCGST1').val()+"<>"+"0");
                    } else {
                        $('#txtCGST1').val("0");
                    }
                }
            });

            $('#txtSGST1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(9)").each(function () {
                var lclSGST = $(this).html();
                if(lclSGST != "") {
                    if($('#txtSGST1').val() != "") {
                        $('#txtSGST1').val($('#txtSGST1').val()+"<>"+lclSGST);
                    } else {
                        $('#txtSGST1').val(lclSGST);
                    }
                } else {
                    if($('#txtSGST1').val() != "") {
                        $('#txtSGST1').val($('#txtSGST1').val()+"<>"+"0");
                    } else {
                        $('#txtSGST1').val("0");
                    }
                }
            });

            $('#selGST1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(10)").each(function () {
                var lclGST = $(this).html();
                 if($('#selGST1').val() != "") {
                    $('#selGST1').val($('#selGST1').val()+"<>"+lclGST);
                  } else {
                    $('#selGST1').val(lclGST);
                  }
            });

            $('#txtBasicAmt1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(11)").each(function () {
                var lclBasicAmount = $(this).html();
                 if($('#txtBasicAmt1').val() != "") {
                    $('#txtBasicAmt1').val($('#txtBasicAmt1').val()+"<>"+lclBasicAmount);
                  } else {
                    $('#txtBasicAmt1').val(lclBasicAmount);
                  }
            });

            $('#txtSubTotal1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(12)").each(function () {
                var lclAmount = $(this).html();
                 if($('#txtSubTotal1').val() != "") {
                    $('#txtSubTotal1').val($('#txtSubTotal1').val()+"<>"+lclAmount);
                  } else {
                    $('#txtSubTotal1').val(lclAmount);
                  }
            });

            var count = ($('#txtSubTotal1').val().match(/<>/g) || []).length;
            // alert(count);

            for(var i = 0; i <= count; i++) {

                  if(i != 0) {
                    $('#txtIGST1').val($('#txtIGST1').val()+"<>"+ "0");
                  } else {
                    $('#txtIGST1').val("0");
                  }

            }
            
        }

    }

     function ajaxAction(action) {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

                var formData = new FormData();

                formData.append("selSupplier", $("#selSupplier").val());
                formData.append("txtDCNo", $("#txtDCNo").val());
                formData.append("txtGSTIN", $("#txtGSTIN").val());
                formData.append("txtDate", $("#txtDate").val());
                formData.append("txtPayAmount", $("#txtPayAmount").val());
                formData.append("txt0A", $("#txt0A").val());
                formData.append("txt0B", $("#txt0B").val());
                formData.append("txt0C", $("#txt0C").val());
                formData.append("txtIGST0D", $("#txtIGST0D").val());
                formData.append("txt0E", $("#txt0E").val());
                formData.append("txt5A", $("#txt5A").val());
                formData.append("txt5B", $("#txt5B").val());
                formData.append("txt5C", $("#txt5C").val());
                formData.append("txtIGST5D", $("#txtIGST5D").val());
                formData.append("txt5E", $("#txt5E").val());
                formData.append("txt12A", $("#txt12A").val());
                formData.append("txt12B", $("#txt12B").val());
                formData.append("txt12C", $("#txt12C").val());
                formData.append("txtIGST12D", $("#txtIGST12D").val());
                formData.append("txt12E", $("#txt12E").val());
                formData.append("txt18A", $("#txt18A").val());
                formData.append("txt18B", $("#txt18B").val());
                formData.append("txt18C", $("#txt18C").val());
                formData.append("txtIGST18D", $("#txtIGST18D").val());
                formData.append("txt18E", $("#txt18E").val());
                formData.append("txt28A", $("#txt28A").val());
                formData.append("txt28B", $("#txt28B").val());
                formData.append("txt28C", $("#txt28C").val());
                formData.append("txtIGST28D", $("#txtIGST28D").val());
                formData.append("txt28E", $("#txt28E").val());

                formData.append("txtTotal", $("#txtTotal").val());
                formData.append("txtCGST", $("#txtCGST").val());
                formData.append("txtSGST", $("#txtSGST").val());
                formData.append("txtIGSTTotal", $("#txtIGSTTotal").val());
                formData.append("txtGraTot", $("#txtGraTot").val());
                formData.append("txtGraTot1", $("#txtGraTot1").val());

                // table Values
                formData.append("selProduct1", $("#selProduct1").val());
                formData.append("txtHSN1", $("#txtHSN1").val());
                formData.append("txtQTY1", $("#txtQTY1").val());
                formData.append("txtSqFt1", $("#txtSqFt1").val());
                formData.append("txtRate1", $("#txtRate1").val());
                formData.append("txtCGST1", $("#txtCGST1").val());
                formData.append("txtSGST1", $("#txtSGST1").val());
                formData.append("txtIGST1", $("#txtIGST1").val());
                formData.append("selGST1", $("#selGST1").val());
                formData.append("txtPreviousBalance", $("#txtPreviousBalance").val());
                formData.append("txtTotalBalance", $("#txtTotalBalance").val());
                formData.append("txtBasicAmt1", $("#txtBasicAmt1").val());
                formData.append("txtSubTotal1", $("#txtSubTotal1").val());
                formData.append("txtSearch", $("#txtSearch").val());

                var lclInsertPostPurchase = $("#insertPostPurchase").attr('url');

                $.ajax({
                  url: lclInsertPostPurchase,
                  method: 'POST',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      alert(response);
                      location.reload();
                      $("#dataRecord").bootgrid('reload');
                      $('#add_model').modal('hide');

                  }
              });
          }

        function purchaseData() {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append("selSupplier",  $("#selSupplier").val());
              formData.append("txtSearch",  $("#txtSearch").val());

              var lclPurchaseData = $("#getPurchaseData").attr('url');

              $.ajax({
                  url: lclPurchaseData,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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
                          if(lclJSON.length != 0) {
                            purchaseTable();

                            for(var i = 0; i < lclJSON.length; i++) {
                                $("#selSupplier").val(lclJSON[i].pd_supplier);
                                $("#txtDCNo").val(lclJSON[i].pd_invoice_no);
                                $("#txtDate").val(lclJSON[i].pd_date);

                                $("#txt0A").val(parseFloat(lclJSON[i].pd_0a).toFixed(2));
                                $("#txt0B").val(parseFloat(lclJSON[i].pd_0b).toFixed(2));
                                $("#txt0C").val(parseFloat(lclJSON[i].pd_0c).toFixed(2));
                                $("#txtIGST0D").val(parseFloat(lclJSON[i].pd_0d).toFixed(2));
                                $("#txt0E").val(parseFloat(lclJSON[i].pd_0e).toFixed(2));

                                $("#txt5A").val(parseFloat(lclJSON[i].pd_5a).toFixed(2));
                                $("#txt5B").val(parseFloat(lclJSON[i].pd_5b).toFixed(2));
                                $("#txt5C").val(parseFloat(lclJSON[i].pd_5c).toFixed(2));
                                $("#txtIGST5D").val(parseFloat(lclJSON[i].pd_5d).toFixed(2));
                                $("#txt5E").val(parseFloat(lclJSON[i].pd_5e).toFixed(2));

                                $("#txt12A").val(parseFloat(lclJSON[i].pd_12a).toFixed(2));
                                $("#txt12B").val(parseFloat(lclJSON[i].pd_12b).toFixed(2));
                                $("#txt12C").val(parseFloat(lclJSON[i].pd_12c).toFixed(2));
                                $("#txtIGST12D").val(parseFloat(lclJSON[i].pd_12d).toFixed(2));
                                $("#txt12E").val(parseFloat(lclJSON[i].pd_12e).toFixed(2));

                                $("#txt18A").val(parseFloat(lclJSON[i].pd_18a).toFixed(2));
                                $("#txt18B").val(parseFloat(lclJSON[i].pd_18b).toFixed(2));
                                $("#txt18C").val(parseFloat(lclJSON[i].pd_18c).toFixed(2));
                                $("#txtIGST18D").val(parseFloat(lclJSON[i].pd_18d).toFixed(2));
                                $("#txt18E").val(parseFloat(lclJSON[i].pd_18e).toFixed(2));

                                $("#txt28A").val(parseFloat(lclJSON[i].pd_28a).toFixed(2));
                                $("#txt28B").val(parseFloat(lclJSON[i].pd_28b).toFixed(2));
                                $("#txt28C").val(parseFloat(lclJSON[i].pd_28c).toFixed(2));
                                $("#txtIGST28D").val(parseFloat(lclJSON[i].pd_28d).toFixed(2));
                                $("#txt28E").val(parseFloat(lclJSON[i].pd_28e).toFixed(2));

                                $("#txtTotal").val(parseFloat(lclJSON[i].pd_total).toFixed(2));
                                $("#txtCGST").val(parseFloat(lclJSON[i].pd_cgst).toFixed(2));
                                $("#txtSGST").val(parseFloat(lclJSON[i].pd_sgst).toFixed(2));
                                $("#txtGraTot").val(parseFloat(lclJSON[i].pd_grand_total).toFixed(2));
                                $("#txtIGSTTotal").val(parseFloat(lclJSON[i].pd_igst).toFixed(2));
                                $("#txtGraTot1").val(parseFloat(lclJSON[i].pd_grand_total).toFixed(2));
                                $("#txtPayAmount").val(lclJSON[i].pd_pay_amount);


                            }

                        } else {
                            alert("No Bill is Present for this Bill Number");
                            $("#txtSearch").val('');
                        }

                    }
                });
            }

        function purchaseTable() {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append("selSupplier",  $("#selSupplier").val());
              formData.append("txtSearch",  $("#txtSearch").val());

              var lclPurchaseTable = $("#getPurchaseTable").attr('url');

              $.ajax({
                  url: lclPurchaseTable,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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
                        $("#tabledata tr:gt(0)").remove();
                        $("#tabledataIGST tr:gt(0)").remove();
                        var lclCount = 0;
                        var lclSlNo = 0;
                                
                            // alert(data);
                            searchPurchaseHistoryUpdate();
                            for(var i = 0; i < lclJSON.length; i++) {
                                  lclCount++;
                                  lclSlNo++;

                                  var lclIGST = lclJSON[i].pt_igst;
                                  var lclHSN1 = lclJSON[i].pt_hsn_sac == "0" ? "" : lclJSON[i].pt_hsn_sac;
                                  var lclSqFt1 = lclJSON[i].pt_sqft_sqmt == "0" ? "" : lclJSON[i].pt_sqft_sqmt;

                                if(lclIGST == "" || lclIGST == "0.00") {

                                    $("#radIGST").val("0");
                                    $('#radIGST').prop('checked', false);
                                    $('#txtNonIGST').prop('checked', true);
                                    $(".CSGST").show();
                                    $(".IGST").hide();
                                    $(".nonIGST").show();
                               
                                    var tr = "<tr>";
                                    var td1 = "<td class='mar'><input type='checkbox' name='record' class='chk' id='"+ lclCount +"'>"
                                    var td2 = "<td style='text-align:center;' id='tdCell'>"+lclSlNo+"</td>";
                                    var td3 = "<td>"+lclJSON[i].pt_product_name+"</td>";
                                    var td4 = "<td>"+lclHSN1+"</td>";
                                    var td5 = "<td>"+lclJSON[i].pt_qty+"</td>";
                                    var td6 = "<td>"+lclSqFt1+"</td>";
                                    var td7 = "<td>"+lclJSON[i].pt_rate+"</td>";
                                    var td8 = "<td>"+lclJSON[i].pt_cgst+"</td>";
                                    var td9 = "<td>"+lclJSON[i].pt_sgst+"</td>";
                                    var td10 = "<td>"+lclJSON[i].pt_gst+"</td>";
                                    var td11 = "<td>"+lclJSON[i].pt_basic_amt+"</td>";
                                    var td12 = "<td>"+lclJSON[i].pt_subtotal+"</td>";
                                    $("#tabledata").append(tr+td1+td2+td3+td4+td5+td6+td7+td8+td9+td10+td11+td12); 

                                } else {

                                    $("#radIGST").val("1");
                                    $('#radIGST').prop('checked', true);
                                    $('#txtNonIGST').prop('checked', false);
                                    $(".CSGST").hide();
                                    $(".IGST").show();
                                    $(".nonIGST").hide();

                                    var tr = "<tr>";
                                    var td1 = "<td class='mar'><input type='checkbox' name='record' class='chk' id='"+ lclCount +"'>"
                                    var td2 = "<td style='text-align:center;' id='tdCell'>"+lclSlNo+"</td>";
                                    var td3 = "<td>"+lclJSON[i].pt_product_name+"</td>";
                                    var td4 = "<td>"+lclHSN1+"</td>";
                                    var td5 = "<td>"+lclJSON[i].pt_qty+"</td>";
                                    var td6 = "<td>"+lclSqFt1+"</td>";
                                    var td7 = "<td>"+lclJSON[i].pt_rate+"</td>";
                                    var td8 = "<td>"+lclJSON[i].pt_gst_rate+"</td>";
                                    var td9 = "<td>"+lclJSON[i].pt_igst+"</td>";
                                    var td10 = "<td>"+lclJSON[i].pt_amount+"</td>";
                                    
                                    $("#tabledataIGST").append(tr+td1+td2+td3+td4+td5+td6+td7+td8+td9+td10); 

                                }

                            }

                        

                    }
                });

        }

    function ajaxAddProduct(action) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

          var formData = new FormData();
          formData.append("txtProductName10", $("#txtProductName10").val());
          formData.append("txtHSN10", $("#txtHSN10").val());
          formData.append("txtQTY10", $("#txtQTY10").val());
          formData.append("action", 'add_product')
          // console.log(JSON.stringify(data));

          var lclInsertDetails = $("#insertGetProduct").attr('url');

          $.ajax({
            type: "POST",  
            url: lclInsertDetails,  
            data: formData,
            processData: false,
            contentType: false,      
            success: function(response) {
             
                alert("Product Added successfully. Thank You!!!");
                $('#add_model').modal('hide');
                $("#txtProductName10").val('');
                $("#txtHSN10").val('');
                $("#txtQTY10").val('');

                ajaxGetProducts();
                // $("#dataRecord").bootgrid('reload');
            }   
          });
      }

        function ajaxGetProducts() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

          var formData = new FormData();
          var lclGetProduct = $("#getProduct").attr('url');

              $.ajax({
                  url: lclGetProduct,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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
             
                        $('#productName').empty();

                          for(var i = 0; i < lclJSON.length; i++) {
                            var lclProduct = lclJSON[i].pd_product_name;
                            $('#productName').append($('<option />').val(lclProduct).html(lclProduct));

                          }
                }   
          });
        }

        function addProductQTY() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var formData = new FormData();
            formData.append("selProduct", $("#selProduct").val());
            formData.append("txtQTY", $("#txtQTY").val());
            var lclRemoveProductQTY = $("#addProductQTY").attr('url');

              $.ajax({
                  url: lclRemoveProductQTY,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                    
                  }   
          });
        }

        function removeProductQTYEditUpdate(paramProduct, paramQTY) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var formData = new FormData();
            formData.append("selProduct", paramProduct);
            formData.append("txtQTY", paramQTY);
            var lclRemoveProductQTYEditUpdate = $("#removeProductQTYEditUpdate").attr('url');

              $.ajax({
                  url: lclRemoveProductQTYEditUpdate,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                    
                  }   
          });
        }

        function searchPurchaseHistoryUpdate() {
            // alert("Hello");
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("selSupplier",  $("#selSupplier").val());

              var lclGetPaymentHistory = $("#searchPaymentHistory").attr('url');

              $.ajax({
                  url: lclGetPaymentHistory,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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
                        console.log(lclJSON);
                        if(lclJSON.length != 0) {
                            for(var i = 0; i < lclJSON.length; i++) {
                                // alert(lclJSON[i].pp_total_balance);
                                // setTimeout(function() {
                                $("#txtPayAmount").prop("readonly", true);
                                if(lclJSON[i].pp_total_balance == "0") {
                                    $("#txtPreviousBalance").val('0');

                                  } else {
                                    var lclTotalBalance = lclJSON[i].pp_total_balance;
                                    // alert(lclTotalBalance);
                                    $("#txtPreviousBalance").val(lclTotalBalance);
                                  }

                                  var totalVal = ((parseInt($("#txtPreviousBalance").val())) - (parseInt($("#txtGraTot").val())) + parseInt(($("#txtPayAmount").val()))).toFixed(2);

                                  var totalVal1 = ((parseInt($("#txtGraTot").val())) - parseInt(($("#txtPayAmount").val()))).toFixed(2);
                                  $("#txtTotalBalance").val(totalVal1);

                                    //your code to be executed after 1.5 second
                                  // }, 1500);
                            }
                        } 

                    }
                });
        }


    $( document ).ready(function() {

        $("#selSupplier").change(function() {

            // alert("Hello");
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("selSupplier",  $("#selSupplier").val());

              var lclGetVendorGSTIN = $("#getVendorGSTIN").attr('url');

              $.ajax({
                  url: lclGetVendorGSTIN,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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

                            for(var i = 0; i < lclJSON.length; i++) {
                                $("#txtGSTIN").val(lclJSON[i].vm_gstin);
                                

                            }

                        }
                });
            });

        $("#selSupplier").change(function() {

            // alert("Hello");
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("selSupplier",  $("#selSupplier").val());

              var lclGetPaymentHistory = $("#getPaymentHistory").attr('url');

              $.ajax({
                  url: lclGetPaymentHistory,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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
                        if(lclJSON.length != 0) {
                            for(var i = 0; i < lclJSON.length; i++) {
                                $("#txtPreviousBalance").val(lclJSON[i].pp_total_balance);
                            }
                        } else {
                            $("#txtPreviousBalance").val("0");
                        }

                    }
                });
            });

        $('#deleteBill').click( function(e) {
            
                if($("#txtSearch").val() == "") {
                  alert("Please Select Bill");
                  return false;
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var lclConfirm = confirm('Are you sure, you want to delete the Bill?');

                if(lclConfirm) {

                    var formData = new FormData();
                    formData.append("id", $("#txtSearch").val());
                    formData.append("action", "delete");

                    formData.append("selProduct1", $("#selProduct1").val());
                    formData.append("txtQTY1", $("#txtQTY1").val());
                    formData.append("txtGraTot", $("#txtGraTot").val());
                    formData.append("selSupplier", $("#selSupplier").val());

                    var lclDeleteBill = $("#deleteBillPurchase").attr('url');

                        $.ajax({
                          url: lclDeleteBill,
                          type: "POST",
                          data: formData,
                          processData: false,
                          contentType: false,
                          success: function(response) {
                            if(response != "") {
                                alert("Bill Deleted successfully");
                                $("#txtQTY").val('');
                                location.reload();
                            }
                          }   
                        });
                    }
                

        });

        $('#selProduct').change( function(e) {
            
              if($("#selSupplier").val() == "") {
                alert("Please Select Supplier");
                $("#selSupplier").focus();
                $("#txtQTY").val('');
                $("#selProduct").val('');
                $("#txtHSN").val('');
                return false;

              }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var formData = new FormData();
                formData.append("selSupplier", $("#selSupplier").val());
                formData.append("txtDCNo", $("#txtDCNo").val());
                var lclCheckVendorExist = $("#checkVendorExist").attr('url');

                    $.ajax({
                      url: lclCheckVendorExist,
                      type: "POST",
                      data: formData,
                      processData: false,
                      contentType: false,
                      success: function(response) {
                        if(response != "") {
                            alert("Vendor with this bill, already Exist");
                            $("#txtQTY").val('');
                            $("#selProduct").val('');
                            $("#txtHSN").val('');
                        }
                      }   
                    });
                

        });

        $("#selProduct").change(function() {

          if($("#selSupplier").val() == "") {
            alert("Please Select Vendor Name");
            $("#selSupplier").focus();
            $("#selProduct").val('');
            $("#txtHSN").val('');
            return false;
          }

          var lclGSTValue = $("#txtGSTIN").val().substring(0, 2);
          if($("#radIGST").val() != "1") {
            if(lclGSTValue != "29") {
              alert("Please Select IGST");
              $("#selProduct").val('');
              $("#txtHSN").val('');
            }
          }
        });

        $('#selSupplier').change( function(e) {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var formData = new FormData();
                formData.append("selSupplier", $("#selSupplier").val());
                var lclGetGSTIN = $("#getGSTIN").attr('url');

                    $.ajax({
                      url: lclGetGSTIN,
                      type: "POST",
                      data: formData,
                      processData: false,
                      contentType: false,
                      success: function(response) {

                        $("#txtGSTIN").val(response);
                      }   
                    });
                

        });

        $("#selProduct").change(function() {

            // alert("Hello");
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("selProduct",  $("#selProduct").val());

              var lclProductHSN = $("#getProductHSN").attr('url');

              $.ajax({
                  url: lclProductHSN,
                  type: "POST",
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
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
                        if(lclJSON.length != 0) {
                            for(var i = 0; i < lclJSON.length; i++) {
                                $("#txtHSN").val(lclJSON[i].pd_hsn_sac);
                            }
                        } else {
                            $("#txtHSN").val("");
                        }

                    }
                });
            });


    });

