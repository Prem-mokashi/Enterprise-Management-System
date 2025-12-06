

 function convert(amount) {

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
        // alert(words_string);
    }
    return words_string;
}

 function convertPaisa(amount) {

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
        // alert(words_string);
    }
    return words_string;
}

   var lclCount = 0;

      function tableAdd() {

        if ($('#selProductName').val() == "") {
            alert("Please Select Product.");
            $('#selProductName').focus();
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


        $("#txtProductQty").val(lclProDesc+","+lclQTY);
        $("#txtProductQty").click();

        $("#txtProductQty").val("");


            sl_no++;
            lclCount++;
            // sgst and cgst code starts
            var lclProDesc = $('#selProductName').val();
            var lclBarcode = $('#txtBarcode').val();
            var lclQTY = $('#txtQTY').val();
            var lclRate = $("#txtMRP").val();
            var lclOfferPrice = $("#txtOfferPrice").val();
            var lclGST = $('#selGST').val();
            var lclAmount = $('#txtAmount').val();
            // var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            // alert(lclGSTVal);
            // var lclCSGST = (parseFloat(lclGSTVal).toFixed(2))/2;
            // // var lclCSGST = parseFloat(lclGST)/2;
            // // alert(lclCSGST);

            // $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
            // $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
            // var lclSGST = document.getElementById('txtCSGST').value;
            // var lclCGST = document.getElementById('txtCSGST').value;


  // $("#txtBarcode").each(function() {
  //               alert("barcode");

  //   var thecode = $(this).text();
  //   var $bars = $('<div class="thebars"><br /><svg class="barcodes"></div></svg>').appendTo(this);
  //   $bars.find('.barcodes').JsBarcode(thecode, {
  //     displayValue: false,
  //     height: 20
  //   });
  // });

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
                sl_no + "</td><td style='width: 10em; word-wrap: break-word;' id='tdCell'>" +
                lclProDesc + "</td><td>" +
                lclBarcode + "</td><td>" +
                lclQTY + "</td><td>" +
                lclRate + "</td><td>" +
                lclOfferPrice + "</td><td>" +
                lclGST + "</td><td>" +
                // lclSGST + "</td><td>" +
                // lclCGST + "</td><td>" +
                lclAmount +"</td></tr>";

                $("#tabledata").append(markup);
                lclCalQtyRate(lclQTY, lclRate, lclGST, lclOfferPrice);

            // removeProductQTY();
            refreshAdd();
 
    }

    function tableAdd1() {

        if($("#txtSearch").val() == "") {

            if ($('#txtSaleBillNo').val() == "") {
                alert("Please Enter Sale Bill Number.");
                $('#txtSaleBillNo').focus();
                return false;
            }
        }

        if ($('#txtCusName').val() == "") {
            alert("Please Enter Customer Name or select customer name from drop down list.");
            $('#txtCusName').focus();
            return false;
        }

        // if ($('#selGSTIN').val().trim().length > 0 && $('#selGSTIN').val().trim().length < 15) {
        //     alert("Please Enter 15 digits of GSTIN No. or Leave Blank:");
        //     $('#selGSTIN').focus();
        //     return false;
        // }

        if ($('#txtMobile').val() == "") {
            alert("Please Enter Mobile No.");
            $('#txtMobile').focus();
            return false;
        } else if($('#txtMobile').val().length < 10) {
                alert("Please Enter 10 Digits Mobile No.");
                $('#txtMobile').focus();
            return false;
            
        }

        if ($('#txtSaleDate').val() == "") {
            alert("Please select Sale Date.");
            $('#txtSaleDate').focus();
            return false;
        }

        if ($('#txtAddress').val() == "") {
            alert("Please Enter Address.");
            $('#txtAddress').focus();
            return false;
        }

        if ($('#selProduct').val() == "") {
            alert("Please Select Particular.");
            $('#selProduct').focus();
            return false;
        }

        if ($('#txtQTY').val() == "" && $("#txtSqft").val() == "") {
            alert("Please Enter Anyone Quantity or Square Feet/ Square Meter.");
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

        if($("#sameBarcode").val() == "1") {
            sl_no1++;
            lclCount++;

            // igst code starts 
            var lclHSN = $("#txtHSN").val();
            var lclProDesc = $('#selProduct').val();
            var lclQTY = $('#txtQTY').val();
            var lclSqft = $('#txtSqft').val();
            var lclRate = $("#txtRate").val();
            var lclGST = $('#selGST').val();
            var lclAmount = $('#txtAmount').val();
            var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            // alert(lclGSTVal);
            var lclIGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2));
            // alert(lclIGST);
            $('#txtIGSTValue').val(lclIGST);

            if(lclSqft == "") {
                var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                var lclIGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2));
                $('#txtIGSTValue').val(lclIGST);
                var lclIGST = document.getElementById('txtIGSTValue').value;

            } else if(lclQTY == "") {
                var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                var lclIGST = (parseFloat(lclSqft) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2));
                $('#txtIGSTValue').val(lclIGST);
                var lclIGST = document.getElementById('txtIGSTValue').value;
            } else {

                var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                var lclIGST = (parseFloat(lclQTY) * (parseFloat(lclSqft)) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2));
                $('#txtIGSTValue').val(lclIGST);
                var lclIGST = document.getElementById('txtIGSTValue').value;

            }

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no1 + "' style='text-align:center;'>" +
            sl_no1 + "</td><td style='width: 10em; word-wrap: break-word;' id='tdCell'>" +
            lclProDesc + "</td><td>" +
            lclHSN + "</td><td>" +
            lclQTY + "</td><td>" +
            lclSqft + "</td><td>" +
            lclRate + "</td><td>" +
            lclGST + "</td><td>" +
            lclIGST + "</td><td>" +
            lclAmount +"</td></tr>";

            $("#tabledataIGST").append(markup);
            lclCalQtyRate(lclQTY, lclSqft, lclRate, lclGST);

        } else {

            sl_no++;
            lclCount++;
            // sgst and cgst code starts
            var lclHSN = $("#txtHSN").val();
            var lclProDesc = $('#selProduct').val();
            var lclQTY = $('#txtQTY').val();
            var lclSqft = $('#txtSqft').val();
            var lclRate = $("#txtRate").val();
            var lclGST = $('#selGST').val();
            var lclAmount = $('#txtAmount').val();
            var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            var lclCSGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2))/2;
            $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
            $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
            var lclSGST = document.getElementById('txtCSGST').value;
            var lclCGST = document.getElementById('txtCSGST').value;

            if(lclSqft == "") {
                var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                var lclCSGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2))/2;
                $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
                $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
                var lclSGST = document.getElementById('txtCSGST').value;
                var lclCGST = document.getElementById('txtCSGST').value;

            } else if(lclQTY == "") {
                var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                var lclCSGST = (parseFloat(lclSqft) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2))/2;
                $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
                $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
                var lclSGST = document.getElementById('txtCSGST').value;
                var lclCGST = document.getElementById('txtCSGST').value;
            } else {

                var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                var lclCSGST = (parseFloat(lclQTY) * (parseFloat(lclSqft)) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2))/2;
                $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
                $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
                var lclSGST = document.getElementById('txtCSGST').value;
                var lclCGST = document.getElementById('txtCSGST').value;

            }

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
            sl_no + "</td><td style='width: 10em; word-wrap: break-word;' id='tdCell'>" +
            lclProDesc + "</td><td>" +
            lclHSN + "</td><td>" +
            lclQTY + "</td><td>" +
            lclSqft + "</td><td>" +
            lclRate + "</td><td>" +
            lclGST + "</td><td>" +
            lclCGST + "</td><td>" +
            lclSGST + "</td><td>" +
            lclAmount +"</td></tr>";

            $("#tabledata").append(markup);
            lclCalQtyRate(lclQTY, lclSqft, lclRate, lclGST);

        }


            var lclPreviousBalance = parseInt($("#txtPreviousBalance").val());
            var lclTotal1 = document.getElementById('txtTotal').value;
            var lclTotalBalance = document.getElementById('txtTotalBalance');

                if(lclPreviousBalance > 0) {

                    var lclTotalBalance1 = (parseFloat(lclPreviousBalance) - parseFloat(lclTotal1)).toFixed(2);
                    if(lclTotalBalance1 > 0) {
                        $("#txtTotalBalance").val(lclTotalBalance1);
                        $("#txtPaidAmount").val('0');

                    } else {
                        var lclTotalBalance2 = lclTotalBalance1.substr(1);
                        $("#txtPaidAmount").val(lclTotalBalance2);
                        $("#txtTotalBalance").val('0');
                    }
                    
                } else {
                        $("#txtPaidAmount").val(parseFloat(lclTotal1).toFixed(2));
                }
        refreshAdd();
        
    }

  $( document ).ready(function() {

           $(document).on("keyup", function() {

                var lclSum = 0;
                var lclSum1 = 0;
                var lclSum2 = 0;
                var lclValue = 1;
                var lclValue1 = 1;
                var lclRound = 0;
                var lclRound1 = 0;
                $("#txtQTY").each(function() {
                    lclSum += +$(this).val();
                    lclValue = (lclSum) == "" ? 1 : parseInt(lclSum);
                    // alert(lclValueSSS2);
                });

                $("#txtSqft").each(function() {
                    lclSum1 += +$(this).val();
                    lclValue1 = (lclSum1) == "" ? 1 : parseInt(lclSum1);
                });

                $("#txtRate").each(function() {
                    lclSum2 += +$(this).val();
                });
                var lclRes = (parseFloat(lclValue) * parseFloat(lclValue1) * parseFloat(lclSum2)).toFixed(2);
                // alert(lclRes);

                $('#txtAmount').val(lclRes);

            
    });

});

    function lclCalQtyRate(lclQTY, lclRate, lclGST, lclOfferPrice) {


                        var lclCGSTVal = document.getElementById('txtCGST');
                        var lclSGSTVal = document.getElementById('txtSGST');
                        var lclSubTotal = document.getElementById('txtSubTotal');
                        var lclAmount = document.getElementById('txtAmount').value;
                        var lclTotal = document.getElementById('txtTotal');
                        var lclTotalSave = document.getElementById('txtTotalSave');
                        // alert(lclTotal);
                        var lclGSTVal = ((parseFloat(lclRate) * parseFloat(lclGST)/100));
                        // alert(lclGSTVal);
                        var lclCSGST = (parseFloat(lclQTY) * parseFloat(lclGSTVal).toFixed(2))/2;
                        // alert(lclCSGST);
                        var lclGSTAmt = (parseFloat(lclQTY) * parseFloat(lclGSTVal)).toFixed(2);
                           // alert(lclGSTAmt);
                            if (!lclCGSTVal.value) {
                                $('#txtCGST').val(parseFloat(lclCSGST).toFixed(2));
                                $('#txtSGST').val(parseFloat(lclCSGST).toFixed(2));
                              } else {
                                lclCGSTVal.value =  (parseFloat(lclCGSTVal.value) + parseFloat(lclCSGST)).toFixed(2);
                                lclSGSTVal.value =  (parseFloat(lclSGSTVal.value) + parseFloat(lclCSGST)).toFixed(2);
                              }

                            if (!lclSubTotal.value) {
                                $('#txtSubTotal').val(parseFloat(lclAmount).toFixed(2));
                              } else {
                                lclSubTotal.value =  (parseFloat(lclSubTotal.value) + parseFloat(lclAmount)).toFixed(2);
                              }

                            var lclNewTotal = parseFloat(lclCSGST * 2) + parseFloat(lclAmount);

                            if (!lclTotal.value){
                                $('#txtTotal').val(parseFloat(lclNewTotal).toFixed(2));
                              } else {
                                lclTotal.value =  (parseFloat(lclTotal.value) + parseFloat(lclNewTotal)).toFixed(2);
                              }

                            var lclSubTotalCal = parseInt(lclQTY) * parseInt(lclRate) - parseInt(lclAmount);

                            if (!lclTotalSave.value){
                                $('#txtTotalSave').val(parseFloat(lclSubTotalCal).toFixed(2));
                              } else {
                                lclTotalSave.value =  (parseFloat(lclTotalSave.value) + parseFloat(lclSubTotalCal)).toFixed(2);
                              }

    }

 $( document ).ready(function() {
    $(".delete-row").click(function() {
       // alert("yes");
        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {


                   var lclTotal = $('input[name="record"]:checked').length;
                    if(lclTotal < 2) {

                        var lclProdesc = $(this).parent().siblings(':nth-of-type(3)').html();
                        var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                        var lclMRP = $(this).parent().siblings(':nth-of-type(6)').html();
                        var lclOfferPrice = $(this).parent().siblings(':nth-of-type(7)').html();
                        var lclGST = $(this).parent().siblings(':nth-of-type(8)').html();
                        var lclAmt = $(this).parent().siblings(':nth-of-type(9)').html();

                        // *********** Sub Total Calculation ********
                        var lclSubTotalVal = $('#txtSubTotal').val();
                        var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclAmt)).toFixed(2);
                        $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));

                        var lclCGST = (((parseFloat(lclMRP) * parseFloat(lclQTY)) / 100) * parseInt(lclGST))/2;
                        // alert(lclCGST);
                        
                        // ******** CGST Calculation ********
                        var lclCGSTVal = $('#txtCGST').val();
                        var lclCGSTRes = (parseFloat(lclCGSTVal) - parseFloat(lclCGST)).toFixed(2);
                        $('#txtCGST').val(parseFloat(lclCGSTRes).toFixed(2));

                        // ******** SGST Calculation ********
                        var lclSGSTVal = $('#txtSGST').val();
                        var lclSGSTRes = (parseFloat(lclSGSTVal) - parseFloat(lclCGST)).toFixed(2);
                        $('#txtSGST').val(parseFloat(lclSGSTRes).toFixed(2));
                        
                        // ******** Total Calculation **********
                        var lclTotalVal = $('#txtTotal').val();
                        var lclTotal = (parseFloat(lclCGST) + parseFloat(lclCGST) + parseFloat(lclAmt)).toFixed(2);
                        var lclTotalRes = (parseFloat(lclTotalVal) - parseFloat(lclTotal)).toFixed(2);
                        $('#txtTotal').val(parseFloat(lclTotalRes).toFixed(2));

                        // offer price deduction
                        var lclFinalSave = parseFloat(lclMRP) - parseFloat(lclOfferPrice);
                        var lclTotalSave = $('#txtTotalSave').val();
                        var lclSaveRes = (parseFloat(lclTotalSave) - parseFloat(lclFinalSave)).toFixed(2);
                        $('#txtTotalSave').val(parseFloat(lclSaveRes).toFixed(2));

                        
                        // **********delete row from localStorage*********
                        var total = $('input[name="record"]:checked').length;
                        var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                        var lclSlInc = lclSlNo - 1;
                        // lclEdit(lclSlInc, total);

                        // ******adjustment of sl_no ************

                        var $tr = $(this).closest("tr");
                        $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                            return parseFloat($.trim(text)) - 1;
                        });
                        $tr.remove();
                        } else {
                            alert("Please select one checkbox at a time:");
                            return false;
                        }

        
                    if($("#txtSearch").val() == "") {
                        $("#txtPaidAmount").val('');
                    }

            }

        });
    });
    // ************edit row************

    $(".edit-row").click(function() {

        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {
            

                    var lclTotal = $('input[name="record"]:checked').length;
                    if(lclTotal < 2) {

                    // ***************edit of values***************

                        var lclProdesc = $(this).parent().siblings(':nth-of-type(3)').html();
                        var lclBarcode = $(this).parent().siblings(':nth-of-type(4)').html();
                        var lclQTY = $(this).parent().siblings(':nth-of-type(5)').html();
                        var lclMRP = $(this).parent().siblings(':nth-of-type(6)').html();
                        var lclOfferPrice = $(this).parent().siblings(':nth-of-type(7)').html();
                        var lclGST = $(this).parent().siblings(':nth-of-type(8)').html();
                        var lclAmt = $(this).parent().siblings(':nth-of-type(9)').html();

                        $("#selProductName").val(lclProdesc);
                        $("#txtBarcode").val(lclBarcode);
                        $("#selGST").val(lclGST);
                        $("#txtMRP").val(lclMRP);
                        $("#txtOfferPrice").val(lclOfferPrice);
                        $("#txtBarcode").val();
                        $("#txtQTY").val(lclQTY);
                        $("#txtAmount").val();

                        // *********** Sub Total Calculation ********
                        var lclSubTotalVal = $('#txtSubTotal').val();
                        var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclAmt)).toFixed(2);
                        $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));

                        var lclCGST = (((parseFloat(lclMRP) * parseFloat(lclQTY)) / 100) * parseInt(lclGST))/2;
                        // alert(lclCGST);
                        
                        // ******** CGST Calculation ********
                        var lclCGSTVal = $('#txtCGST').val();
                        var lclCGSTRes = (parseFloat(lclCGSTVal) - parseFloat(lclCGST)).toFixed(2);
                        $('#txtCGST').val(parseFloat(lclCGSTRes).toFixed(2));

                        // ******** SGST Calculation ********
                        var lclSGSTVal = $('#txtSGST').val();
                        var lclSGSTRes = (parseFloat(lclSGSTVal) - parseFloat(lclCGST)).toFixed(2);
                        $('#txtSGST').val(parseFloat(lclSGSTRes).toFixed(2));
                        
                        // ******** Total Calculation **********
                        var lclTotalVal = $('#txtTotal').val();
                        var lclTotal = (parseFloat(lclCGST) + parseFloat(lclCGST) + parseFloat(lclAmt)).toFixed(2);
                        var lclTotalRes = (parseFloat(lclTotalVal) - parseFloat(lclTotal)).toFixed(2);
                        $('#txtTotal').val(parseFloat(lclTotalRes).toFixed(2));

                        // offer price deduction
                        var lclFinalSave = parseFloat(lclMRP) - parseFloat(lclOfferPrice);
                        var lclTotalSave = $('#txtTotalSave').val();
                        var lclSaveRes = (parseFloat(lclTotalSave) - parseFloat(lclFinalSave)).toFixed(2);
                        $('#txtTotalSave').val(parseFloat(lclSaveRes).toFixed(2));
                  

                        var $tr = $(this).closest("tr");
                        $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
                            return parseFloat($.trim(text)) - 1;
                        });
                        $tr.remove();
                        } else {
                        alert("Please select one checkbox at a time:");
                        return false;
                    }


                if($("#txtSearch").val() == "") {
                    $("#txtPaidAmount").val('');
                }
            }
        });
    });

});



    function refreshAdd() {

        $('#txtBarcode').val('');
        $('#selProductName').val('');
        $('#txtQTY').val('');
        $('#txtOfferPrice').val('');
        $('#txtMRP').val('');
        $('#selGST').val('');
        $('#txtAmount').val('0.00');
        $('#txtCSGST').val('');
        $('#selProductName').focus();

    }


    $("form")

        .submit(function() {
            localStorage.clear();
        });

        $(window).unload(function() {
            localStorage.clear();
        });

        function disEna() {

            if($("#txtTotal").val() != 0.00) {

                alert("Please Complete the Present Bill.");
            } else {

                $("#txtSearch").prop("readonly", false);
                $("#txtSearch").focus();
            }
         
        }

        function disEna1() {

            if($("#txtTotal").val() != 0.00) {

                alert("Please Complete the Present Bill.");
            } else {

                $("#txtSearch").prop("readonly", false);
                $("#txtSearch").focus();
                $("#add").prop("disabled", true);
                $(".delete-row").prop("disabled", true);
                $(".edit-row").prop("disabled", true);
                $("#btn_add").prop("disabled", true);
                $('#txtSearch').focus();
            }
         
        }

        function cusDetails(data) {

                var lclObj = JSON.parse(data);

                    var lclCusName = lclObj.cm_name;
                    var lclGSTIN = lclObj.cm_gstin_no;
                    var lclMobileNo = lclObj.cm_mobile_no;
                    var lclAddress1 = lclObj.cm_address;

                    $("#txtCusName").val(lclCusName);
                    $("#selGSTIN").val(lclGSTIN);
                    $("#txtMobile").val(lclMobileNo);
                    $("#txtAddress").val(lclAddress1);
                    $("#txtMobile").prop("readonly", true);

            }

                     // function formatDate (input) {
                     //      var datePart = input.match(/\d+/g),
                     //      year = datePart[0].substring(), // get only two digits
                     //      month = datePart[1], day = datePart[2];

                     //      return day+'-'+month+'-'+year;
                     //      // alert(year);
                     //    }

        function printData() {
            $(".input-val").val('');
            var lclTotal = parseFloat($("#txtTotal").val()).toFixed(2);
            // alert(lclTotal);
            var lclRoundOffValue = parseFloat(Math.round(lclTotal)).toFixed(2);
            // alert(lclRoundOffValue);

            var lclSeparateDecimal = lclTotal.toString().split('.');
            var lclPaisa = parseInt(lclSeparateDecimal[1]);
            var lclPaisaInt = parseInt(lclPaisa);

            if(lclPaisa > 50 && lclPaisa != 00) {
                var lclRoundedValue = parseFloat(lclRoundOffValue - lclTotal).toFixed(2);
                $("#txtRoundOff").val(lclRoundedValue);
                // alert("IF  "+lclRoundedValue);
            } else if(lclPaisa <= 50 && lclPaisa != 00){
                var lclRoundedValue = parseFloat(lclRoundOffValue - lclTotal).toFixed(2);
                $("#txtRoundOff").val(lclRoundedValue);
                // alert("ELSE "+lclRoundedValue);

            }

            // $("#txtRoundOff").val(lclRoundedValue);
            $("#txtTotal").val(lclRoundOffValue);
           
            $("#txtPrintName").val($("#txtCusName").val());
            $("#txtPrintAddress").val($("#txtAddress").val());
            $("#txtPrintMobile").val($("#txtMobile").val());

            // $("#txtPrintDate").val(formatDate($("#txtSaleDate").val()));
            $("#txtPrintInvoice").val($("#txtUniqueNo").val());
            $("#txtPrintTransportName").val($("#txtTransporterName").val());
            $("#txtPrintTransportVehicleNo").val($("#txtTransporterVehicleNo").val());
            $("#txtPrintGSTNo").val($("#selGSTIN").val());
            $("#txtPrintTotal").val(parseFloat(Math.round($("#txtSubTotal").val())).toFixed(2));
            $("#txtPrintSGST").val(parseFloat($("#txtSGST").val()).toFixed(2));
            $("#txtPrintCGST").val(parseFloat($("#txtCGST").val()).toFixed(2));
            $("#txtPrintIGST").val(parseFloat($("#txtIGST").val()).toFixed(2));
            $("#txtPrintRoundOff").val($("#txtRoundOff").val());
            $("#txtPrintGrandTotal").val(parseFloat($("#txtTotal").val()).toFixed(2));

            $("#txtPrintPrevousBalance").val($("#txtPreviousBalance").val()+".00");
            $("#txtPrintPresentTotalBill").val($("#txtTotal").val());
            $("#txtPrintPaidAmount").val($("#txtPaidAmount").val()+".00");
            $("#txtPrintDelAddress").text("Del Addr : "+$("#txtDeliveryAddress").val());

            // if($("#txtSearch").val() != "") {
                // $("#txtPrintTotalBalance").val(parseInt($("#txtPreviousBalance").val()) + parseInt($("#txtTotal").val())+".00");
            // } else {
                $("#txtPrintTotalBalance").val($("#txtTotalBalance").val());
                $("#txtPrintTotalSave").text($("#txtTotalSave").val());
            // }
            

            $("#checkPrint").val("checked");

            var lclSeparateDecimal = lclRoundOffValue.toString().split('.');
            var lclHoleAmount = lclSeparateDecimal[0]; // 69
            var lclPaisa = lclSeparateDecimal[1]; // 07
            var lclAmountWords = convert(lclHoleAmount);
            // var lclAmountPaisa = convertPaisa(lclPaisa) == "" ? " Zero" : convertPaisa(lclPaisa);
            $("#txtPrintRsWords").val(lclAmountWords+" Rupees");

            var lclSlNo = 0;
            var lclSlNo1 = 0;
            var lclTotal = 0;

                $('#tabledata tr').each(function() {

                    lclSlNo1++;
                    $("#tdPrintSlno"+lclSlNo1).text('');
                    $("#tdPrintPart"+lclSlNo1).text('');
                    $("#tdPrintQTY"+lclSlNo1).text('');
                    $("#tdPrintMRP"+lclSlNo1).text('');
                    $("#tdPrintOfferPrice"+lclSlNo1).text('');
                    $("#tdPrintGst"+lclSlNo1).text('');
                    $("#tdPrintAmount"+lclSlNo1).text('');

                });

                $('#tabledata tr').each(function() {
                    
                    var lclParticulars = $(this).find("td").eq(2).html();
                    var lclQTY = $(this).find("td").eq(4).html();
                    var lclRate = $(this).find("td").eq(5).html();
                    var lclOfferPrice = $(this).find("td").eq(6).html();
                    var lclGst = $(this).find("td").eq(7).html();
                    var lclAmount = $(this).find("td").eq(8).html();

                    if(lclParticulars != undefined) {
                        lclSlNo++;
                        
                        $("#tdPrintSlno"+lclSlNo).text(lclSlNo);
                        $("#tdPrintPart"+lclSlNo).text(lclParticulars);
                        $("#tdPrintQTY"+lclSlNo).text(lclQTY);
                        $("#tdPrintMRP"+lclSlNo).text(lclRate);
                        $("#tdPrintOfferPrice"+lclSlNo).text(lclOfferPrice);
                        $("#tdPrintGst"+lclSlNo).text(lclGst);
                        $("#tdPrintAmount"+lclSlNo).text(lclAmount);
                        
                        // lclTotal = (parseFloat(lclAmount) + parseFloat(lclTotal)).toFixed(2);
                    }

                });
    }

    function vendorDetails(data) {
        if(data == 1) {
            alert("No Client Present");
        } else {

            var lclObj = JSON.parse(data);

                lclAddress = lclObj.sd_address;
                lclMobileNo = lclObj.sd_mobile_no;
                lclGSTIN = lclObj.sd_gstin;

            $("#txtPrintDesName").text($("#selSaleBalanace").val());
            $("#txtPrintDesAddress").text(lclAddress);
            $("#txtMobileNo").text(lclMobileNo);
            $("#txtEmailID").text(lclGSTIN);

            $("#txtPrintFromDate").text($("#selDateFrom").val());
            $("#txtPrintToDate").text($("#selDateTo").val());

            $("#txtDebitBalanceAmt").html("Debit Amount");
            $("#txtPrintTotalBalanceWithVendorText").html("");
            $("#txtPrintTotalBalanceWithVendor").html("");
            $("#txtPrintTotalAmt").html($("#totalPurchaseSaleAmount").html());
            $("#txtPrintPaidAmt").html($("#totalPaidAmt").html());
            $("#txtPrintBalanceAmt").html($("#totalBalanceAmt").html());
            $("#txtPrintDebitAmt").html($("#totalDebitAmountSale").html());
            $("#txtPrintTotalBalanceAmt").html($("#totalBalanceDebitAmt").html());

            $("#btnPrint").click();
            // console.clear();

        }
    }

    function vendorDetails1(data) {
        if(data == 1) {
            alert("No Vendor Present");
        } else {

            var lclObj = JSON.parse(data);

                lclAddress = lclObj.vm_street_address1;
                lclMobileNo = lclObj.vm_mobile_no;
                lclGSTIN = lclObj.vm_gstin;

            $("#txtPrintDesName").text($("#purchaseSaleBalanace").val());
            $("#txtPrintDesAddress").text(lclAddress);
            $("#txtMobileNo").text(lclMobileNo);
            $("#txtEmailID").text(lclGSTIN);

            $("#txtPrintFromDate").text($("#selDateFrom").val());
            $("#txtPrintToDate").text($("#selDateTo").val());
            $("#txtDebitBalanceAmt").html("Credit Amount");
            $("#txtPrintTotalAmt").html($("#totalPurchaseSaleAmount").html());
            $("#txtPrintPaidAmt").html($("#totalPaidAmt").html());
            $("#txtPrintBalanceAmt").html($("#totalBalanceAmt").html());
            $("#txtPrintDebitAmt").html($("#totalDebitAmountSale").html());
            $("#txtPrintTotalBalanceAmt").html($("#totalBalanceDebitAmt").html());
            $("#txtPrintTotalBalanceWithVendor").html($("#totalBalanceWithVendor").html());
            $("#txtPrintTotalBalanceWithVendorText").html("Total Balance Amount with Vendor");

            $("#btnPrint1").click();
            // console.clear();

        }
    }


    // new code starts.
    function save() {

            $('#selProduct1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(3)").each(function () {
                var lclProduct = $(this).html();
                 if($('#selProduct1').val() != "") {
                    $('#selProduct1').val($('#selProduct1').val()+"<>"+lclProduct);
                  } else {
                    $('#selProduct1').val(lclProduct);
                  }
            });

            $('#txtBarcode1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(4)").each(function () {
                var lclHSN = $(this).html();

                if(lclHSN != "") {
                    if($('#txtBarcode1').val() != "") {
                        $('#txtBarcode1').val($('#txtBarcode1').val()+"<>"+lclHSN);
                    } else {
                        $('#txtBarcode1').val(lclHSN);
                    }
                } else {
                    if($('#txtBarcode1').val() != "") {
                        $('#txtBarcode1').val($('#txtBarcode1').val()+"<>"+"0");
                    } else {
                        $('#txtBarcode1').val("0");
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

            $('#txtMRP1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(6)").each(function () {
                var lclRate = $(this).html();
                 if($('#txtMRP1').val() != "") {
                    $('#txtMRP1').val($('#txtMRP1').val()+"<>"+lclRate);
                  } else {
                    $('#txtMRP1').val(lclRate);
                  }
            });

            $('#txtOfferPrice1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(7)").each(function () {
                var lclSqFt = $(this).html();
                if(lclSqFt != "") {
                    if($('#txtOfferPrice1').val() != "") {
                        $('#txtOfferPrice1').val($('#txtOfferPrice1').val()+"<>"+lclSqFt);
                    } else {
                        $('#txtOfferPrice1').val(lclSqFt);
                    }
                } else {
                    if($('#txtOfferPrice1').val() != "") {
                        $('#txtOfferPrice1').val($('#txtOfferPrice1').val()+"<>"+"0");
                    } else {
                        $('#txtOfferPrice1').val("0");
                    }
                }
            });

            $('#selGST1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(8)").each(function () {
                var lclGST = $(this).html();
                 if($('#selGST1').val() != "") {
                    $('#selGST1').val($('#selGST1').val()+"<>"+lclGST);
                  } else {
                    $('#selGST1').val(lclGST);
                  }
            });

            // $('#txtCGST1').val('');
            // $("#tabledata").children("tbody").children("tr").children("td:nth-child(9)").each(function () {
            //     var lclCGST = $(this).html();
            //     if(lclCGST != "") {
            //         if($('#txtCGST1').val() != "") {
            //             $('#txtCGST1').val($('#txtCGST1').val()+"<>"+lclCGST);
            //         } else {
            //             $('#txtCGST1').val(lclCGST);
            //         }
            //     } else {
            //         if($('#txtCGST1').val() != "") {
            //             $('#txtCGST1').val($('#txtCGST1').val()+"<>"+"0");
            //         } else {
            //             $('#txtCGST1').val("0");
            //         }
            //     }
            // });

            // $('#txtSGST1').val('');
            // $("#tabledata").children("tbody").children("tr").children("td:nth-child(10)").each(function () {
            //     var lclSGST = $(this).html();
            //     if(lclSGST != "") {
            //         if($('#txtSGST1').val() != "") {
            //             $('#txtSGST1').val($('#txtSGST1').val()+"<>"+lclSGST);
            //         } else {
            //             $('#txtSGST1').val(lclSGST);
            //         }
            //     } else {
            //         if($('#txtSGST1').val() != "") {
            //             $('#txtSGST1').val($('#txtSGST1').val()+"<>"+"0");
            //         } else {
            //             $('#txtSGST1').val("0");
            //         }
            //     }
            // });


            $('#txtAmount1').val('');
            $("#tabledata").children("tbody").children("tr").children("td:nth-child(9)").each(function () {
                var lclAmount = $(this).html();
                 if($('#txtAmount1').val() != "") {
                    $('#txtAmount1').val($('#txtAmount1').val()+"<>"+lclAmount);
                  } else {
                    $('#txtAmount1').val(lclAmount);
                  }
            });

            var count = ($('#txtAmount1').val().match(/<>/g) || []).length;
            // alert(count);

            for(var i = 0; i <= count; i++) {

                  if(i != 0) {
                    $('#txtIGST1').val($('#txtIGST1').val()+"<>"+ "0");
                  } else {
                    $('#txtIGST1').val("0");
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

                formData.append("selProduct1", $("#selProduct1").val());
                formData.append("txtBarcode1", $("#txtBarcode1").val());
                formData.append("txtQTY1", $("#txtQTY1").val());
                formData.append("txtMRP1", $("#txtMRP1").val());
                formData.append("txtOfferPrice1", $("#txtOfferPrice1").val());
                formData.append("selGST1", $("#selGST1").val());

                formData.append("txtAmount1", $("#txtAmount1").val());
                formData.append("txtSubTotal", $("#txtSubTotal").val());
                formData.append("txtCGST", $("#txtCGST").val());
                formData.append("txtSGST", $("#txtSGST").val());
                formData.append("txtTotal", $("#txtTotal").val());

                var lclInsertPostSale = $("#insertPostSale").attr('url');

               $.ajax({
                  url: lclInsertPostSale,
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

    
        function saleData() {
                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append("txtSearch",  $("#txtSearch").val());

              var lclSaleData = $("#getSaleData").attr('url');

              $.ajax({
                  url: lclSaleData,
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
                            saleTable();
                            for(var i = 0; i < lclJSON.length; i++) {
                                $("#txtSaleNo").val(lclJSON[i].sd_sale_no);
                                $("#txtSaleDate").val(lclJSON[i].sd_date);
                                $("#txtCusName").val(lclJSON[i].sd_cus_name);
                                $("#selGSTIN").val(lclJSON[i].sd_gstin);
                                $("#txtMobile").val(lclJSON[i].sd_mobile_no);
                                $("#txtMobile1").val(lclJSON[i].sd_mobile_no);
                                $("#txtAddress").val(lclJSON[i].sd_address);
                                $("#txtTransporterName").val(lclJSON[i].sd_transport_name);
                                $("#txtTransporterVehicleNo").val(lclJSON[i].sd_transport_vehicle_no);
                                $("#txtDeliveryAddress").val(lclJSON[i].sd_delivery_address);
                                $("#txtCGST").val(parseFloat(lclJSON[i].sd_cgst).toFixed(2));
                                $("#txtSGST").val(parseFloat(lclJSON[i].sd_sgst).toFixed(2));
                                $("#txtIGST").val(parseFloat(lclJSON[i].sd_igst).toFixed(2));
                                $("#txtSubTotal").val(parseFloat(lclJSON[i].sd_sub_total).toFixed(2));
                                $("#txtTotal").val(parseFloat(lclJSON[i].sd_grand_total).toFixed(2));
                                $("#txtTotal1").val(parseFloat(lclJSON[i].sd_grand_total).toFixed(2));
                                $("#txtRoundOff").val(lclJSON[i].sd_round_off);
                                $("#txtPaidAmount").val(lclJSON[i].sd_paid_amount);
                                $("#txtPreviousBalance").val(lclJSON[i].sd_previous_balance);

                            }

                        } else {
                            alert("No Bill is Present for this Bill Number");
                        }

                    }
                });
            }

        function saleTable() {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append("txtSearch",  $("#txtSearch").val());

              var lclSaleTable = $("#getSaleTable").attr('url');

              $.ajax({
                  url: lclSaleTable,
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
                            for(var i = 0; i < lclJSON.length; i++) {
                                  lclCount++;
                                  lclSlNo++;

                                  var lclIGST = lclJSON[i].st_igst;
                                  var lclHSN1 = lclJSON[i].st_hsn == "0" ? "" : lclJSON[i].st_hsn;
                                  var lclSqFt1 = lclJSON[i].st_sqft_sqmt == "0" ? "" : lclJSON[i].st_sqft_sqmt;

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
                                    var td3 = "<td>"+lclJSON[i].st_particulars+"</td>";
                                    var td4 = "<td>"+lclHSN1+"</td>";
                                    var td5 = "<td>"+lclJSON[i].st_qty+"</td>";
                                    var td6 = "<td>"+lclSqFt1+"</td>";
                                    var td7 = "<td>"+lclJSON[i].st_rate+"</td>";
                                    var td8 = "<td>"+lclJSON[i].st_gst_rate+"</td>";
                                    var td9 = "<td>"+lclJSON[i].st_cgst+"</td>";
                                    var td10 = "<td>"+lclJSON[i].st_sgst+"</td>";
                                    var td11 = "<td>"+lclJSON[i].st_amount+"</td>";
                                    $("#tabledata").append(tr+td1+td2+td3+td4+td5+td6+td7+td8+td9+td10+td11); 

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
                                    var td3 = "<td>"+lclJSON[i].st_particulars+"</td>";
                                    var td4 = "<td>"+lclHSN1+"</td>";
                                    var td5 = "<td>"+lclJSON[i].st_qty+"</td>";
                                    var td6 = "<td>"+lclSqFt1+"</td>";
                                    var td7 = "<td>"+lclJSON[i].st_rate+"</td>";
                                    var td8 = "<td>"+lclJSON[i].st_gst_rate+"</td>";
                                    var td9 = "<td>"+lclJSON[i].st_igst+"</td>";
                                    var td10 = "<td>"+lclJSON[i].st_amount+"</td>";
                                    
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
          formData.append("txtBarcode10", $("#txtBarcode10").val());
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
                $("#txtBarcode10").val('');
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
                        // $('#product').append($('<option />').val("").html("Please Select Perticulars"));
                        var lclObj = JSON.parse(response);
                          for(var i = 0; i < lclJSON.length; i++) {
                            var lclProduct = lclJSON[i].pd_product_name;
                            $('#productName').append($('<option />').val(lclProduct).html(lclProduct));

                          }
                }   
          });
        }

        function removeProductQTY() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var formData = new FormData();
            formData.append("selProduct", $("#selProduct").val());
            formData.append("txtQTY", $("#txtQTY").val());
            var lclAddProductQTY = $("#removeProductQTY").attr('url');

              $.ajax({
                  url: lclAddProductQTY,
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


    $( document ).ready(function() {

        $("#selCusName").change(function() {

            // alert("Hello");
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("selCusName",  $("#selCusName").val());

              var lclGetCusDetails = $("#getCusDetails").attr('url');

              $.ajax({
                  url: lclGetCusDetails,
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
                                $("#txtCusName").val(lclJSON[i].cm_name);
                                $("#selGSTIN").val(lclJSON[i].cm_gstin_no);
                                $("#txtMobile").val(lclJSON[i].cm_mobile_no);
                                $("#txtAddress").val(lclJSON[i].cm_address);
                                $("#txtMobile").prop("readonly", true);
                                $("#txtMobile").click();

                            }

                        }
                });
            });

        $("#txtMobile").click(function() {

            // alert("Hello");
              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              var formData = new FormData();
              formData.append("txtMobile",  $("#txtMobile").val());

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
                                $("#txtPreviousBalance").val(lclJSON[i].ph_total_balance);
                            }
                        } else {
                            $("#txtPreviousBalance").val("0");
                        }

                    }
                });
            });

        // $('#txtQTY').keyup( function(e) {
            
        //       if($("#selProduct").val() == "") {
        //         alert("Please Select Product");
        //         $("#selProduct").focus();
        //         $("#txtQTY").val('');
        //         return false;

        //       }

        //         $.ajaxSetup({
        //             headers: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             }
        //         });

        //         var formData = new FormData();
        //         formData.append("selProduct", $("#selProduct").val());
        //         formData.append("txtQTY", $("#txtQTY").val());
        //         var lclCheckProductQTY = $("#checkProductQTY").attr('url');

        //             $.ajax({
        //               url: lclCheckProductQTY,
        //               type: "POST",
        //               data: formData,
        //               processData: false,
        //               contentType: false,
        //               success: function(response) {
        //                 if(response != "") {
        //                     alert("Insufficient Stock, Available Quantity is : "+ response);
        //                     $("#txtQTY").val('');
        //                 }
        //               }   
        //         });

        // });

            var lclValue = 0;
            $("#selProduct").change(function() {
              var lclGSTValue = $("#txtGSTIN").val().substring(0, 2);
              
              if($("#txtCusName").val() == "") {
                alert("Please Select Customer Name");
                $("#selCusName").focus();
                $("#selProduct").val('');
                $("#txtHSN").val('');
                return false;
              }

              if($("#txtGSTIN").val() != "") {
                if($("#radIGST").val() != "1") {
                  if(lclGSTValue != "29") {
                      alert("Please Select IGST TAB");
                      $("#selProduct").val('');
                      $("#txtHSN").val('');
                    
                  }
                }
              }

              // alert(lclValue);

              if(lclValue == 0) {
                if($("#txtGSTIN").val() == "") {
                  if($("#radIGST").val() != "1") {
                    if(lclGSTValue != "29") {

                    var lclConfirm = confirm('The selected Customer Dont have GSTIN Number, Are you sure, you want to continue?');
                      if(!lclConfirm) {
                        $("#txtParticular").val('');
                        $("#txtHSN").val('');
                      } else {
                        lclValue = 1;
                      }
                      
                    }
                  }
                }
              }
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
                    formData.append("txtTotal", $("#txtTotal").val());
                    formData.append("txtMobile", $("#txtMobile").val());

                    var lclDeleteBill = $("#deleteBillSale").attr('url');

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