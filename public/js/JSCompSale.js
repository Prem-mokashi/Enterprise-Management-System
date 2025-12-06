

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

        if ($('#txtCusName').val() == "") {
            alert("Please Enter Customer Name.");
            $('#txtCusName').focus();
            return false;
        }

        if ($('#txtGSTIN').val().trim().length > 0 && $('#txtGSTIN').val().trim().length < 15) {
            alert("Please Enter 15 digits of GSTIN No. or Leave Blank:");
            $('#txtGSTIN').focus();
            return false;
        }

        if ($('#txtMobile').val() == "") {
            alert("Please Enter Mobile No.");
            $('#txtMobile').focus();
            return false;
        } else if($('#txtMobile').val().length < 10) {
                alert("Please Enter 10 Digits Mobile No.");
                $('#txtMobile').focus();
            return false;
            
        }

        if($("#txtEmail").val() != "") {
            if(!validateEmail($('#txtEmail').val())) {
                  alert("Please Enter Valid Email ID or Leave Blank.");
                  $('#txtEmail').focus();
                  return false;
              }
        }

        if ($('#txtSaleDate').val() == "") {
            alert("Please select Sale Date.");
            $('#txtSaleDate').focus();
            return false;
        }

        // if ($('#txtWarranty').val() == "") {
        //     alert("Please Enter Warranty of the Product.");
        //     $('#txtWarranty').focus();
        //     return false;
        // }

        if ($('#txtAddress').val() == "") {
            alert("Please Enter Address.");
            $('#txtAddress').focus();
            return false;
        }

        if ($('#selAddress').val() == "") {
            alert("Please Select Company Address.");
            $('#selAddress').focus();
            return false;
        }

        // if ($('#selAccount').val() == "") {
        //     alert("Please Select Account.");
        //     $('#selAccount').focus();
        //     return false;
        // }

        
        if ($('#txtProductDesc').val() == "") {
            alert("Please Enter Product Description.");
            $('#txtProductDesc').focus();
            return false;
        }

        if ($('#txtQTY').val() == "") {
            alert("Please Enter Quantity.");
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
        sl_no++;
        lclCount++;
        // var lclHSN = $("#txtHSN").val();

        if($("#radIGST").val() == "1") {

            // alert("Hi");
            // igst code starts 
            var lclProDesc = $('#txtProductDesc').val();
            var lclQTY = $('#txtQTY').val();
            var lclRate = $("#txtRate").val();
            var lclGST = $('#txtGST').val();
            var lclAmount = $('#txtAmount').val();
            var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            var lclIGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2));
            $('#txtIGSTValue').val(lclIGST);
            // var lclSGST = document.getElementById('txtCSGST').value;
            // var lclCGST = document.getElementById('txtCSGST').value;

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
            sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
            lclProDesc + "</td><td>" +
            lclQTY + "</td><td>" +
            lclRate + "</td><td>" +
            lclGST + "</td><td>" +
            lclIGST + "</td><td>" +
            lclAmount +"</td></tr>";

            $("#tabledataIGST").append(markup);
            lclCalQtyRateIGST(lclQTY, lclRate, lclGST);

        } else {

            // sgst and cgst code starts
            var lclProDesc = $('#txtProductDesc').val();
            var lclQTY = $('#txtQTY').val();
            var lclRate = $("#txtRate").val();
            var lclGST = $('#txtGST').val();
            var lclAmount = $('#txtAmount').val();
            var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            var lclCSGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2))/2;
            $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
            $('#txtCSGST').val(parseFloat(lclCSGST).toFixed(2));
            var lclSGST = document.getElementById('txtCSGST').value;
            var lclCGST = document.getElementById('txtCSGST').value;

            var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
            sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
            lclProDesc + "</td><td>" +
            lclQTY + "</td><td>" +
            lclRate + "</td><td>" +
            lclGST + "</td><td>" +
            lclCGST + "</td><td>" +
            lclSGST + "</td><td>" +
            lclAmount +"</td></tr>";

            $("#tabledata").append(markup);
            lclCalQtyRate(lclQTY, lclRate, lclGST);

        }
        
        lclSave();
        // $('#txtTotal').click();
        refreshAdd();
        
    }

    function lclSave() {

        if($("#radIGST").val() == "1") {

            var lclIGST = document.getElementById("txtIGSTValue").value;
            var IGST = JSON.parse(localStorage.getItem("lclIGST")) || [];
            IGST.push(lclIGST);
            localStorage.setItem("lclIGST", JSON.stringify(IGST));

        } else {

            var lclCGST = document.getElementById("txtCSGST").value;
            var CGST = JSON.parse(localStorage.getItem("lclCGST")) || [];
            CGST.push(lclCGST);
            localStorage.setItem("lclCGST", JSON.stringify(CGST));

            var lclSGST = document.getElementById("txtCSGST").value;
            var SGST = JSON.parse(localStorage.getItem("lclSGST")) || [];
            SGST.push(lclSGST);
            localStorage.setItem("lclSGST", JSON.stringify(SGST));

        }

            var lclProductDesc = document.getElementById("txtProductDesc").value;
            var lclDesc = JSON.parse(localStorage.getItem("lclProductDesc")) || [];
            lclDesc.push(lclProductDesc);
            localStorage.setItem("lclProductDesc", JSON.stringify(lclDesc));

            var lclQTY = document.getElementById("txtQTY").value;
            var QTY = JSON.parse(localStorage.getItem("lclQTY")) || [];
            QTY.push(lclQTY);
            localStorage.setItem("lclQTY", JSON.stringify(QTY));

            var lclRate = document.getElementById("txtRate").value;
            var rate = JSON.parse(localStorage.getItem("lclRate")) || [];
            rate.push(lclRate);
            localStorage.setItem("lclRate", JSON.stringify(rate));

            var lclGST = document.getElementById("txtGST").value;
            var GST = JSON.parse(localStorage.getItem("lclGST")) || [];
            GST.push(lclGST);
            localStorage.setItem("lclGST", JSON.stringify(GST));

            var lclAmount = document.getElementById("txtAmount").value;
            var amt = JSON.parse(localStorage.getItem("lclAmount")) || [];
            amt.push(lclAmount);
            localStorage.setItem("lclAmount", JSON.stringify(amt));

    }

  $( document ).ready(function() {

        $(document).on("keyup", function() {
            var lclSum = 0;
            var lclSum1 = 0;
            $("#txtQTY").each(function() {
                lclSum += +$(this).val();
            });

            $("#txtRate").each(function() {
                lclSum1 += +$(this).val();
            });
            var lclRes = (parseFloat(lclSum) * parseFloat(lclSum1)).toFixed(2);

            $('#txtAmount').val(lclRes);
            
        });

    });

   function lclCalQtyRate(lclQTY, lclRate, lclGST) {
            
            var lclCGSTVal = document.getElementById('txtCGST');
            var lclSGSTVal = document.getElementById('txtSGST');
            var lclSubTotal = document.getElementById('txtSubTotal');
            var lclAmount = document.getElementById('txtAmount').value;
            var lclTotal = document.getElementById('txtTotal');

            var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            var lclCSGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2))/2;
            var lclGSTAmt = (parseFloat(lclQTY) * parseFloat(lclGSTVal)).toFixed(2);
             if (!lclCGSTVal.value) {
                    $('#txtCGST').val(parseFloat(lclCSGST).toFixed(2));
                    $('#txtSGST').val(parseFloat(lclCSGST).toFixed(2));
                  } else {
                    lclCGSTVal.value =  (parseFloat(lclCGSTVal.value) + parseFloat(lclCSGST)).toFixed(2);
                    lclSGSTVal.value =  (parseFloat(lclSGSTVal.value) + parseFloat(lclCSGST)).toFixed(2);
                  }

                if (!lclSubTotal.value){
                    $('#txtSubTotal').val(parseFloat(lclAmount).toFixed(2));
                  } else {
                    lclSubTotal.value =  (parseFloat(lclSubTotal.value) + parseFloat(lclAmount)).toFixed(2);
                  }

                if (!lclTotal.value){
                    $('#txtSubTotal').val(parseFloat(lclGSTAmt).toFixed(2));
                  } else {
                    lclTotal.value =  (parseFloat(lclTotal.value) + parseFloat(lclGSTAmt)).toFixed(2);
                  }
      
            }

    function lclCalQtyRateIGST(lclQTY, lclRate, lclGST) {
            
            var lclIGSTVal = document.getElementById('txtIGST');
            var lclSubTotal = document.getElementById('txtSubTotal');
            var lclAmount = document.getElementById('txtAmount').value;
            var lclTotal = document.getElementById('txtTotal');

            var lclGSTVal = parseFloat(lclRate) + ((parseFloat(lclRate) * parseFloat(lclGST)/100));
            var lclCSGST = (parseFloat(lclQTY) * (parseFloat(lclGSTVal) - parseFloat(lclRate)).toFixed(2));
            // alert(lclCSGST);
            var lclGSTAmt = (parseFloat(lclQTY) * parseFloat(lclGSTVal)).toFixed(2);
             if (!lclIGSTVal.value) {
                    $('#txtIGST').val(parseFloat(lclCSGST).toFixed(2));
                  } else {
                    lclIGSTVal.value =  (parseFloat(lclIGSTVal.value) + parseFloat(lclCSGST)).toFixed(2);
                  }

                if (!lclSubTotal.value) {
                    $('#txtSubTotal').val(parseFloat(lclAmount).toFixed(2));
                  } else {
                    lclSubTotal.value =  (parseFloat(lclSubTotal.value) + parseFloat(lclAmount)).toFixed(2);
                  }

                if (!lclTotal.value){
                    $('#txtSubTotal').val(parseFloat(lclGSTAmt).toFixed(2));
                  } else {
                    lclTotal.value =  (parseFloat(lclTotal.value) + parseFloat(lclGSTAmt)).toFixed(2);
                  }
      
            }

 $( document ).ready(function() {
    $(".delete-row").click(function() {
       // alert("yes");
        $("table tbody").find('input[name="record"]').each(function() {

                if ($(this).is(":checked")) {

                    if($("#radIGST").val() == "1") {

                            var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {

                            var lclIGST = $(this).parent().siblings(':nth-of-type(7)').html();
                            var lclSubTotal = $(this).parent().siblings(':nth-of-type(8)').html();

                            // *********** Sub Total Calculation ********
                            var lclSubTotalVal = $('#txtSubTotal').val();
                            var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclSubTotal)).toFixed(2);
                            $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));
                            
                            // ******** IGST Calculation ********
                            var lclCGSTVal = $('#txtIGST').val();
                            var lclCGSTRes = (parseFloat(lclCGSTVal) - parseFloat(lclCGST)).toFixed(2);
                            $('#txtIGST').val(parseFloat(lclCGSTRes).toFixed(2));
                            
                            // ******** Total Calculation **********
                            var lclTotalVal = $('#txtTotal').val();
                            var lclTotal = (parseFloat(lclCGST) + parseFloat(lclSGST) + parseFloat(lclSubTotal)).toFixed(2);
                            var lclTotalRes = (parseFloat(lclTotalVal) - parseFloat(lclTotal)).toFixed(2);
                            $('#txtTotal').val(parseFloat(lclTotalRes).toFixed(2))
                            
                            // **********delete row from localStorage*********
                            var total = $('input[name="record"]:checked').length;
                            var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                            var lclSlInc = lclSlNo - 1;
                            lclEdit(lclSlInc, total);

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

                    } else {
                            var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {

                            var lclCGST = $(this).parent().siblings(':nth-of-type(7)').html();
                            var lclSGST = $(this).parent().siblings(':nth-of-type(8)').html();
                            var lclSubTotal = $(this).parent().siblings(':nth-of-type(9)').html();

                            // *********** Sub Total Calculation ********
                            var lclSubTotalVal = $('#txtSubTotal').val();
                            var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclSubTotal)).toFixed(2);
                            $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));
                            
                            // ******** CGST Calculation ********
                            var lclCGSTVal = $('#txtCGST').val();
                            var lclCGSTRes = (parseFloat(lclCGSTVal) - parseFloat(lclCGST)).toFixed(2);
                            $('#txtCGST').val(parseFloat(lclCGSTRes).toFixed(2));

                            // ******** SGST Calculation ********
                            var lclSGSTVal = $('#txtSGST').val();
                            var lclSGSTRes = (parseFloat(lclSGSTVal) - parseFloat(lclSGST)).toFixed(2);
                            $('#txtSGST').val(parseFloat(lclSGSTRes).toFixed(2));
                            
                            // ******** Total Calculation **********
                            var lclTotalVal = $('#txtTotal').val();
                            var lclTotal = (parseFloat(lclCGST) + parseFloat(lclSGST) + parseFloat(lclSubTotal)).toFixed(2);
                            var lclTotalRes = (parseFloat(lclTotalVal) - parseFloat(lclTotal)).toFixed(2);
                            $('#txtTotal').val(parseFloat(lclTotalRes).toFixed(2))
                            
                            // **********delete row from localStorage*********
                            var total = $('input[name="record"]:checked').length;
                            var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                            var lclSlInc = lclSlNo - 1;
                            lclEdit(lclSlInc, total);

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
                    if(lclTotal < 2) {

                        // ***************edit of values***************

                        var lclProdesc = $(this).parent().siblings(':nth-of-type(3)').html();
                        // var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                        var lclQTY = $(this).parent().siblings(':nth-of-type(4)').html();
                        var lclRate = $(this).parent().siblings(':nth-of-type(5)').html();
                        var lclGST = $(this).parent().siblings(':nth-of-type(6)').html();
                        var lclIGST = $(this).parent().siblings(':nth-of-type(7)').html();
                        var lclAmount = $(this).parent().siblings(':nth-of-type(8)').html();

                        $("#txtProductDesc").val(lclProdesc);
                        // $("#txtHSN").val(lclHSN);
                        $("#txtQTY").val(lclQTY);
                        $("#txtRate").val(lclRate);
                        $("#txtGST").val(lclGST);
                        $("#txtAmount").val(lclAmount);

                        // ***********Delete local storage values************
                        var total = $('input[name="record"]:checked').length;
                        var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                        var lclSlInc = lclSlNo - 1;
                        lclEdit(lclSlInc, total);

                       // *********** Sub Total Calculation ********
                        var lclSubTotalVal = $('#txtSubTotal').val();
                        var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclAmount)).toFixed(2);
                        $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));
                        
                        // ******** IGST Calculation ********
                        var lclCGSTVal = $('#txtIGST').val();
                        var lclCGSTRes = (parseFloat(lclCGSTVal) - parseFloat(lclCGST)).toFixed(2);
                        $('#txtIGST').val(parseFloat(lclCGSTRes).toFixed(2));
                        
                        // *********** Total Calculation **********
                        var lclTotalVal = $('#txtTotal').val();
                        var lclTotal = (parseFloat(lclCGST) + parseFloat(lclSGST) + parseFloat(lclAmount)).toFixed(2);
                        var lclTotalRes = (parseFloat(lclTotalVal) - parseFloat(lclTotal)).toFixed(2);
                        $('#txtTotal').val(parseFloat(lclTotalRes).toFixed(2))
                  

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

                    // ***************edit of values***************

                    var lclProdesc = $(this).parent().siblings(':nth-of-type(3)').html();
                    // var lclHSN = $(this).parent().siblings(':nth-of-type(4)').html();
                    var lclQTY = $(this).parent().siblings(':nth-of-type(4)').html();
                    var lclRate = $(this).parent().siblings(':nth-of-type(5)').html();
                    var lclGST = $(this).parent().siblings(':nth-of-type(6)').html();
                    var lclCGST = $(this).parent().siblings(':nth-of-type(7)').html();
                    var lclSGST = $(this).parent().siblings(':nth-of-type(8)').html();
                    var lclAmount = $(this).parent().siblings(':nth-of-type(9)').html();

                    $("#txtProductDesc").val(lclProdesc);
                    // $("#txtHSN").val(lclHSN);
                    $("#txtQTY").val(lclQTY);
                    $("#txtRate").val(lclRate);
                    $("#txtGST").val(lclGST);
                    $("#txtAmount").val(lclAmount);

                    // ***********Delete local storage values************
                    var total = $('input[name="record"]:checked').length;
                    var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                    var lclSlInc = lclSlNo - 1;
                    lclEdit(lclSlInc, total);

                   // *********** Sub Total Calculation ********
                    var lclSubTotalVal = $('#txtSubTotal').val();
                    var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclAmount)).toFixed(2);
                    $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));
                    
                    // ******** CGST Calculation ********
                    var lclCGSTVal = $('#txtCGST').val();
                    var lclCGSTRes = (parseFloat(lclCGSTVal) - parseFloat(lclCGST)).toFixed(2);
                    $('#txtCGST').val(parseFloat(lclCGSTRes).toFixed(2));

                    // ******** SGST Calculation ********
                    var lclSGSTVal = $('#txtSGST').val();
                    var lclSGSTRes = (parseFloat(lclSGSTVal) - parseFloat(lclSGST)).toFixed(2);
                    $('#txtSGST').val(parseFloat(lclSGSTRes).toFixed(2));
                    
                    // *********** Total Calculation **********
                    var lclTotalVal = $('#txtTotal').val();
                    var lclTotal = (parseFloat(lclCGST) + parseFloat(lclSGST) + parseFloat(lclAmount)).toFixed(2);
                    var lclTotalRes = (parseFloat(lclTotalVal) - parseFloat(lclTotal)).toFixed(2);
                    $('#txtTotal').val(parseFloat(lclTotalRes).toFixed(2))
              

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

        $(document).ready(function() {

            $("#txtSearch").keydown(function(e) {

             if(e.keyCode == 13) {

              if($("#txtSearch").val() == "") {
                alert("Please Enter Bill Number");
                $("#txtSearch").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append("txtSearch", $("#txtSearch").val());
              var lclBillSearchURL = $("#billSearchURL").attr('url');

              $.ajax({
                  url: lclBillSearchURL,
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      // alert(response);
                        var key = "hrAdlecumdPEQz02lnEtApMvbrG64GLOI9gUatH/UHQ=";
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
                        
                          $("#txtCusName").val(lclJSON[i].sd_cus_name);
                          $("#txtGSTIN").val(lclJSON[i].sd_gstin);
                          $("#txtMobile").val(lclJSON[i].sd_mobile_no);
                          $("#txtEmail").val(lclJSON[i].sd_email_id);
                          $("#txtSaleDate").val(lclJSON[i].sd_sale_date);
                          $("#txtWarranty").val(lclJSON[i].sd_warranty);
                          $("#txtUniqueNo").val(lclJSON[i].sd_sale_no);
                          $("#txtAddress").val(lclJSON[i].sd_address);
                          $("#txtAddress1").val(lclJSON[i].sd_address1);
                          $("#txtAccountNo").val(lclJSON[i].sd_account_no);
                          $("#selDiscount").val(lclJSON[i].sd_discount);
                          $("#txtBeneficiaryName").val(lclJSON[i].sd_beneficiary_name);
                          $("#txtAccountNo").val(lclJSON[i].sd_account_no);
                          $("#txtIFSCCode").val(lclJSON[i].sd_ifsc_code);
                          $("#txtCompanyName").val(lclJSON[i].sd_company_name);
                          $("#selAddress").val(lclJSON[i].sd_company_name);
                          $("#txtCompanyAddress").val(lclJSON[i].sd_company_address);
                          $("#txtCompanyGSTIN").val(lclJSON[i].sd_company_gstin);
                          $("#txtCompanyEmail").val(lclJSON[i].sd_company_email);
                          $("#txtCompanyContact").val(lclJSON[i].sd_company_contact);
                          $("#txtSubTotal").val(lclJSON[i].sd_sub_total);
                          $("#txtCGST").val(lclJSON[i].sd_cgst);
                          $("#txtSGST").val(lclJSON[i].sd_sgst);
                          $("#txtIGST").val(lclJSON[i].sd_igst);
                          $("#txtTotal").val(lclJSON[i].sd_total);
                         

                      }

                  }
              });

          var lclBillSearchTableURL = $("#billSearchTableURL").attr('url');
            $("#tabledata tr:gt(0)").remove();
            $("#tabledataIGST tr:gt(0)").remove();
            localStorage.clear();
            
            $.ajax({
                  url: lclBillSearchTableURL,
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      // alert(response);
                        var key = "hrAdlecumdPEQz02lnEtApMvbrG64GLOI9gUatH/UHQ=";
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
                        var lclSlNo = 0;
                        var lclCount = 0;
                        for(var i = 0; i < lclJSON.length; i++) {

                            if(lclJSON[i].st_is_igst == 1) {

                                // alert("IGST");
                                $("#radIGST").val("1");
                                $('#radIGST').prop('checked', true);
                                $('#txtNonIGST').prop('checked', false);
                                $(".CSGST").hide();
                                $(".IGST").show();
                                $(".nonIGST").hide();
                                $(".IGST").show();

                                lclSlNo++;
                                lclCount++;
                                
                                var lclPerticular = lclJSON[i].st_product_desc;
                                var lclQTY = lclJSON[i].st_qty;
                                var lclRate = lclJSON[i].st_rate;
                                var lclGST = lclJSON[i].st_gst;
                                var lclIGST = lclJSON[i].st_igst;
                                var lclTotal = lclJSON[i].st_total;
                                // var lclSGST = "";
                               
                                var tr = "<tr>";
                                var td1 = "<td class='mar'><input type='checkbox' name='record' class='chk' id='"+ lclCount +"'>"
                                var td2 = "<td style='text-align:center;'>"+lclSlNo+"</td>";
                                var td3 = "<td>"+lclJSON[i].st_product_desc+"</td>";
                                var td4 = "<td>"+lclJSON[i].st_qty+"</td>";
                                var td5 = "<td>"+lclJSON[i].st_rate+"</td>";
                                var td6 = "<td>"+lclJSON[i].st_gst+"</td>";
                                var td7 = "<td>"+lclJSON[i].st_igst+"</td>";
                                var td8 = "<td>"+lclJSON[i].st_total+"</td>";
                               
                                lclSave1(lclPerticular, lclQTY, lclRate, lclGST, lclIGST, lclSGST, lclTotal);
                                $("#tabledataIGST").append(tr+td1+td2+td3+td4+td5+td6+td7+td8);

                            } else {

                                $("#radIGST").val("0");
                                $('#radIGST').prop('checked', false);
                                $('#txtNonIGST').prop('checked', true);
                                $(".CSGST").show();
                                $(".IGST").hide();
                                $(".nonIGST").show();
                                $(".IGST").hide();

                                lclSlNo++;
                                lclCount++;
                                
                                var lclPerticular = lclJSON[i].st_product_desc;
                                var lclQTY = lclJSON[i].st_qty;
                                var lclRate = lclJSON[i].st_rate;
                                var lclGST = lclJSON[i].st_gst;
                                var lclCGST = lclJSON[i].st_cgst;
                                var lclSGST = lclJSON[i].st_sgst;
                                var lclTotal = lclJSON[i].st_total;
                               
                                var tr = "<tr>";
                                var td1 = "<td class='mar'><input type='checkbox' name='record' class='chk' id='"+ lclCount +"'>"
                                var td2 = "<td style='text-align:center;'>"+lclSlNo+"</td>";
                                var td3 = "<td>"+lclJSON[i].st_product_desc+"</td>";
                                var td4 = "<td>"+lclJSON[i].st_qty+"</td>";
                                var td5 = "<td>"+lclJSON[i].st_rate+"</td>";
                                var td6 = "<td>"+lclJSON[i].st_gst+"</td>";
                                var td7 = "<td>"+lclJSON[i].st_cgst+"</td>";
                                var td8 = "<td>"+lclJSON[i].st_sgst+"</td>";
                                var td9 = "<td>"+lclJSON[i].st_total+"</td>";
                               
                                lclSave1(lclPerticular, lclQTY, lclRate, lclGST, lclCGST, lclSGST, lclTotal);
                                $("#tabledata").append(tr+td1+td2+td3+td4+td5+td6+td7+td8+td9);
                            }
                          
                           
                        
                        }

                  }
              });
            }
             
        });

    });



        // save details to local Storage

        function lclSave1(lclProductDesc, lclQTY, lclRate, lclGST, lclCGST, lclSGST, lclAmount) {

            if($("#radIGST").val() == "1") {

                var lclIGST = lclCGST;

                var lclDesc = JSON.parse(localStorage.getItem("lclProductDesc")) || [];
                lclDesc.push(lclProductDesc);
                localStorage.setItem("lclProductDesc", JSON.stringify(lclDesc));

                var QTY = JSON.parse(localStorage.getItem("lclQTY")) || [];
                QTY.push(lclQTY);
                localStorage.setItem("lclQTY", JSON.stringify(QTY));

                var rate = JSON.parse(localStorage.getItem("lclRate")) || [];
                rate.push(lclRate);
                localStorage.setItem("lclRate", JSON.stringify(rate));

                var GST = JSON.parse(localStorage.getItem("lclGST")) || [];
                GST.push(lclGST);
                localStorage.setItem("lclGST", JSON.stringify(GST));

                var IGST = JSON.parse(localStorage.getItem("lclIGST")) || [];
                IGST.push(lclIGST);
                localStorage.setItem("lclIGST", JSON.stringify(IGST));

                var amt = JSON.parse(localStorage.getItem("lclAmount")) || [];
                amt.push(lclAmount);
                localStorage.setItem("lclAmount", JSON.stringify(amt));

            } else {

                var lclDesc = JSON.parse(localStorage.getItem("lclProductDesc")) || [];
                lclDesc.push(lclProductDesc);
                localStorage.setItem("lclProductDesc", JSON.stringify(lclDesc));

                var QTY = JSON.parse(localStorage.getItem("lclQTY")) || [];
                QTY.push(lclQTY);
                localStorage.setItem("lclQTY", JSON.stringify(QTY));

                var rate = JSON.parse(localStorage.getItem("lclRate")) || [];
                rate.push(lclRate);
                localStorage.setItem("lclRate", JSON.stringify(rate));

                var GST = JSON.parse(localStorage.getItem("lclGST")) || [];
                GST.push(lclGST);
                localStorage.setItem("lclGST", JSON.stringify(GST));

                var CGST = JSON.parse(localStorage.getItem("lclCGST")) || [];
                CGST.push(lclCGST);
                localStorage.setItem("lclCGST", JSON.stringify(CGST));

                var SGST = JSON.parse(localStorage.getItem("lclSGST")) || [];
                SGST.push(lclSGST);
                localStorage.setItem("lclSGST", JSON.stringify(SGST));

                var amt = JSON.parse(localStorage.getItem("lclAmount")) || [];
                amt.push(lclAmount);
                localStorage.setItem("lclAmount", JSON.stringify(amt));

            }

        }


        function lclEdit(lclSlInc, total) {

            if($("#radIGST").val() == "1") {
                var lclProDesc = localStorage["lclProductDesc"] || [];
                var lclQTY = localStorage["lclQTY"] || [];
                var lclRate = localStorage["lclRate"] || [];
                var lclGST = localStorage["lclGST"] || [];
                var lclIGST = localStorage["lclIGST"] || [];
                var lclAmount = localStorage["lclAmount"] || [];

                localStorage.removeItem("lclProDesc");
                localStorage.removeItem("lclQTY");
                localStorage.removeItem("lclRate");
                localStorage.removeItem("lclGST");
                localStorage.removeItem("lclIGST");
                localStorage.removeItem("lclAmount");

                var lclProDesc1 = JSON.parse(lclProDesc);
                var lclQTY1 = JSON.parse(lclQTY);
                var lclRate1 = JSON.parse(lclRate);
                var lclGST1 = JSON.parse(lclGST);
                var lclIGST1 = JSON.parse(lclIGST);
                var lclAmount1 = JSON.parse(lclAmount);
                
            for(var i = 0; i < total; i++) {

                var desc = lclProDesc1.splice(lclSlInc,1);
                var qty = lclQTY1.splice(lclSlInc,1);
                var rate = lclRate1.splice(lclSlInc, 1);
                var gst = lclGST1.splice(lclSlInc, 1);
                var igst = lclIGST1.splice(lclSlInc,1);
                var amount = lclAmount1.splice(lclSlInc,1);
            
            }
        
               localStorage.setItem("lclProductDesc", JSON.stringify(lclProDesc1));
               localStorage.setItem("lclQTY", JSON.stringify(lclQTY1));
               localStorage.setItem("lclRate", JSON.stringify(lclRate1));
               localStorage.setItem("lclGST", JSON.stringify(lclGST1));
               localStorage.setItem("lclIGST", JSON.stringify(lclIGST1));
               localStorage.setItem("lclAmount", JSON.stringify(lclAmount1));

            } else {

                var lclProDesc = localStorage["lclProductDesc"] || [];
                // var lclHSN = localStorage["lclHSN"] || [];
                var lclQTY = localStorage["lclQTY"] || [];
                var lclRate = localStorage["lclRate"] || [];
                var lclGST = localStorage["lclGST"] || [];
                var lclCGST = localStorage["lclCGST"] || [];
                var lclSGST = localStorage["lclSGST"] || [];
                var lclAmount = localStorage["lclAmount"] || [];

                // localStorage.removeItem("lclHSN");
                localStorage.removeItem("lclProDesc");
                localStorage.removeItem("lclQTY");
                localStorage.removeItem("lclRate");
                localStorage.removeItem("lclGST");
                localStorage.removeItem("lclCGST");
                localStorage.removeItem("lclSGST");
                localStorage.removeItem("lclAmount");

                var lclProDesc1 = JSON.parse(lclProDesc);
                // var lclHSN1 = JSON.parse(lclHSN);
                var lclQTY1 = JSON.parse(lclQTY);
                var lclRate1 = JSON.parse(lclRate);
                var lclGST1 = JSON.parse(lclGST);
                var lclCGST1 = JSON.parse(lclCGST);
                var lclSGST1 = JSON.parse(lclSGST);
                var lclAmount1 = JSON.parse(lclAmount);
                
            for(var i = 0; i<total; i++) {

               var desc = lclProDesc1.splice(lclSlInc,1);
               // var hsn = lclHSN1.splice(lclSlInc, 1);
               var qty = lclQTY1.splice(lclSlInc,1);
               var rate = lclRate1.splice(lclSlInc, 1);
               var gst = lclGST1.splice(lclSlInc, 1);
               var cgst = lclCGST1.splice(lclSlInc,1);
               var sgst = lclSGST1.splice(lclSlInc,1);
               var amount = lclAmount1.splice(lclSlInc,1);
            
            }
        
               localStorage.setItem("lclProductDesc", JSON.stringify(lclProDesc1));
               // localStorage.setItem("lclHSN", JSON.stringify(lclHSN1));
               localStorage.setItem("lclQTY", JSON.stringify(lclQTY1));
               localStorage.setItem("lclRate", JSON.stringify(lclRate1));
               localStorage.setItem("lclGST", JSON.stringify(lclGST1));
               localStorage.setItem("lclCGST", JSON.stringify(lclCGST1));
               localStorage.setItem("lclSGST", JSON.stringify(lclSGST1));
               localStorage.setItem("lclAmount", JSON.stringify(lclAmount1));

          }
    
           
        }


    function refreshAdd() {

        // $('#txtHSN').val('');
        $('#txtProductDesc').val('');
        $('#txtQTY').val('');
        $('#txtRate').val('');
        $('#txtGST').val('');
        $('#txtAmount').val('0.00');
        $('#txtCSGST').val('');
        $("#txtIGSTValue").val('');

    }


    function save() {

        var lclProDesc = JSON.parse(localStorage.getItem("lclProductDesc")) || [];
        // var lclHSN = JSON.parse(localStorage.getItem("lclHSN")) || [];
        var lclQTY = JSON.parse(localStorage.getItem("lclQTY")) || [];
        var lclRate = JSON.parse(localStorage.getItem("lclRate")) || [];
        var lclGST = JSON.parse(localStorage.getItem("lclGST")) || [];

        if($("#radIGST").val() == "1") {
            var lclIGST = JSON.parse(localStorage.getItem("lclIGST")) || [];
            var lclSGST = "";
            var lclCGST = "";
        } else {
            var lclCGST = JSON.parse(localStorage.getItem("lclCGST")) || [];
            var lclSGST = JSON.parse(localStorage.getItem("lclSGST")) || [];
            var lclIGST = "";

        }
        
        var lclAmount = JSON.parse(localStorage.getItem("lclAmount")) || [];

        // $("#txtHSN1").val(lclHSN);
        $("#txtProductDesc1").val(lclProDesc);
        $("#txtQTY1").val(lclQTY);
        $("#txtRate1").val(lclRate);
        $("#txtGST1").val(lclGST);
        $("#txtCGST1").val(lclCGST);
        $("#txtSGST1").val(lclSGST);
        $("#txtIGST1").val(lclIGST);
        $("#txtAmount1").val(lclAmount);

    }


    $("form")

        .submit(function() {
            localStorage.clear();
        });

        $(window).unload(function() {
            localStorage.clear();
            // alert("local cleared");
        });

        function disEna() {

        $("#txtSearch").prop("readonly", false);
        $('#txtSearch').focus();
         
        }

        function accountInfo(data) {

                var lclObj = JSON.parse(data);
                    for(var i = 0; i < lclObj.length; i++) {
                        var lclAccHolderName = lclObj[i].am_holder_name;
                        var lclAccNo = lclObj[i].am_account_no;
                        var lclIFSCCode = lclObj[i].am_ifsc_code;
                           
                    }

                        $("#txtBeneficiaryName").val(lclAccHolderName);
                        $("#txtAccountNo").val(lclAccNo);
                        $("#txtIFSCCode").val(lclIFSCCode);
                         
            }

        $(document).ready(function() {

            $("#txtCusName").keydown(function(e) {

            if(e.keyCode == 13) {

              if($("#txtCusName").val() == "") {
                alert("Please Enter Customer Name");
                $("#txtCusName").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append("txtCusName", $("#txtCusName").val());
              var lclCusSearch = $("#cusSearchURL").attr('url');

              $.ajax({
                  url: lclCusSearch,
                  method: 'post',
                  data: {
                    formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                      // alert(response);
                        var key = "hrAdlecumdPEQz02lnEtApMvbrG64GLOI9gUatH/UHQ=";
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
                        
                          $("#txtCusName").val(lclJSON[i].sd_cus_name);
                          $("#txtGSTIN").val(lclJSON[i].sd_gstin);
                          $("#txtMobile").val(lclJSON[i].sd_mobile_no);
                          $("#txtEmail").val(lclJSON[i].sd_email_id);
                          $("#txtAddress").val(lclJSON[i].sd_address);
                          $("#txtAddress1").val(lclJSON[i].sd_address1);
                          
                         
                      }

                    }
                });
            }
        });
    });

        function printData() {

            var lclCGST = $("#txtCGST").val();
            var lclSGST = $("#txtSGST").val();
            var lclTotalTaxAmount = (parseFloat(lclCGST) + parseFloat(lclSGST)).toFixed(2);

            $("#txtNamePrint").val($("#txtCusName").val());
            $("#txtAddressPrint").val($("#txtAddress").val());
            $("#txtAddressPrint1").val($("#txtAddress1").val());
            $("#txtGSTINPrint").val($("#txtGSTIN").val());
            $("#txtMobilePrint").val($("#txtMobile").val());
            $("#txtUniqueNoPrint").val($("#txtUniqueNo").val());
            $("#txtDatePrint").val($("#txtSaleDate").val());
            $("#txtSupplierRefPrint").val($("#txtUniqueNo").val());
            $("#txtAmountCGSTPrint").val($("#txtCGST").val());
            $("#txtAmountSGSTPrint").val($("#txtSGST").val());
            $("#txtAmountCGSTPrint1").val($("#txtCGST").val());
            $("#txtAmountSGSTPrint1").val($("#txtSGST").val());
            $("#txtTotalTaxAmount").val(lclTotalTaxAmount);
            $("#txtTotalTaxAmount1").val(lclTotalTaxAmount);
            $("#txtTaxableValue").val($("#txtSubTotal").val());
            $("#txtTaxableValue1").val($("#txtSubTotal").val());
            $("#txtTotalAmount").val(Math.round($("#txtTotal").val()).toFixed(2));
            $("#td31-table1").text($("#txtCompanyName").val());
            $("#td41-table1").text($("#txtCompanyAddress").val());
            $("#td61-table1").text(" GSTIN " + $("#txtCompanyGSTIN").val());
            $("#td71-table1").text(" EMAIL " + $("#txtCompanyEmail").val());
            $("#td81-table1").text(" Contact " + $("#txtCompanyContact").val());

            $("#txtWord").html(convert($("#txtTotalAmount").val()));

            $("#txtBeneficiaryNamePrint").val($("#txtBeneficiaryName").val());
            $("#txtAccountNoPrint").val($("#txtAccountNo").val());
            $("#txtIFSCCodePrint").val($("#txtIFSCCode").val());

            var lclSeparateDecimal = lclTotalTaxAmount.toString().split('.');
            var lclHoleAmount = lclSeparateDecimal[0]; // 70
            var lclPaisa = lclSeparateDecimal[1]; // 07
            var lclAmountWords = convert(lclHoleAmount);
            var lclAmountPaisa = convertPaisa(lclPaisa) == "" ? " Zero" : convertPaisa(lclPaisa);
            // alert(lclAmountWords);
            $("#txtTaxWord1").text("Indian Rupees " + lclAmountWords);

            // get values from local storage
            var lclProDesc = localStorage["lclProductDesc"] || [];
            var lclQTY = localStorage["lclQTY"] || [];
            var lclRate = localStorage["lclRate"] || [];
            var lclAmount = localStorage["lclAmount"] || [];

            // parse value from local storage
            var lclProArray = JSON.parse(lclProDesc);
            var lclQTY1 = JSON.parse(lclQTY);
            var lclRate1 = JSON.parse(lclRate);
            var lclAmount1 = JSON.parse(lclAmount);
            $('#txtTotalQTYPrint').val('');

            var lclSlNo = 1;

            for(var i = 0; i < lclProArray.length; i++) {
                
                var lclPro2  = lclProArray[i];
                // var lclHSN2 = lclHSN1[i];
                var lclQTY2 = lclQTY1[i];
                var lclRate2 = lclRate1[i];
                var lclAmount2 = lclAmount1[i];
                var lclSlNo1 = lclSlNo++;

                $("#txtSlNoPrint"+lclSlNo1).val(lclSlNo1);
                $("#txtDescPrint"+lclSlNo1).val(lclPro2);
                // $("#txtHSNPrint"+lclSlNo1).val(lclHSN2);
                $("#txtQTYPrint"+lclSlNo1).val(lclQTY2);
                $("#txtRatePrint"+lclSlNo1).val(lclRate2);
                $("#txtPerPrint"+lclSlNo1).val("Per");
                $("#txtAmountPrint"+lclSlNo1).val(lclAmount2);

                var lclTotalQTY = document.getElementById('txtTotalQTYPrint');
               
            }
            var lclSLno = lclSlNo1++;
            var lclSLNo1 = lclSLno + 1;
            var lclSlNo2 = lclSLno + 2;
            // for Discount text Print
            var lclSlNo3 = lclSLno + 2;
            var lclSlNo4 = lclSLno + 3;
            var lclSlNo5 = lclSLno + 1;
            // var hundred = 100;
            // alert($("#selDiscount").val());

            if($("#txtDiscount").val() != "") {

                    var lclSLno = lclSlNo1++;
                    var lclSLNo1 = lclSLno + 1;
                    var lclSlNo2 = lclSLno + 2;
                    // for Discount text Print
                    var lclSlNo3 = lclSLno + 2;
                    var lclSlNo4 = lclSLno + 3;
                    var lclSlNo5 = lclSLno + 0;

                    var lclDiscount = (100/$("#txtDiscount").val()).toFixed(2);
                    // alert(lclDiscount);
                    var lclDiscountValue = ($("#txtSubTotal").val()/lclDiscount).toFixed(2);
                    // alert(lclDiscountValue);
                    $("#txtAmountPrint"+lclSlNo3).val("-"+lclDiscountValue);
                    // alert(lclSLno1);
                    $("#txtAmountPrint"+lclSlNo5).val($("#txtSubTotal").val());
                    $("#txtDescPrint"+lclSlNo3).val("Discount");
                    $("#txtDescPrint"+lclSlNo4).val($("#txtDiscount").val() + "%");

                    if($("#radIGST").val() == "1") {
                        $("#txtDescPrint"+lclSLNo1).val("IGST OUTPUT 18%");
                    } else {
                        $("#txtDescPrint"+lclSLNo1).val("CGST OUTPUT 9%");
                        $("#txtDescPrint"+lclSlNo2).val("SGST OUTPUT 9%");
                    }
                    

                    var lclDisGST = $("#txtSubTotal").val() - lclDiscountValue;
                    // alert(lclDisGST);

                    var lclGST = (lclDisGST * 0.18)/2;
                    $("#txtTotalAmount").val(parseFloat(lclDisGST + (lclGST*2)).toFixed(2));
                    $("#txtTotal").val(parseFloat(lclDisGST + (lclGST*2)).toFixed(2));

                    $("#txtCGST").val(parseFloat(lclGST).toFixed(2));
                    $("#txtSGST").val(parseFloat(lclGST).toFixed(2));
                    $("#txtAmountPrint"+lclSlNo4).val(parseFloat(lclDisGST).toFixed(2));
                    // alert($("#radIGST").val());
                    if($("#radIGST").val() == "1") {
                        alert("IGST");
                        $("#txtAmountIGSTPrint").val($("#txtIGST").val());
                        $("#txtAmountIGSTPrint1").val($("#txtIGST").val());
                        $("#txtTotalIGSTTaxAmount").val(parseFloat(lclGST*2).toFixed(2));
                        $("#txtTotalIGSTTaxAmount1").val(parseFloat(lclGST*2).toFixed(2));
                        // $("#txtTaxableValue").val(parseFloat(lclDisGST).toFixed(2));
                        // $("#txtTaxableValue1").val(parseFloat(lclDisGST).toFixed(2));
                        $("#txtTaxableIGSTValue").val($("#txtSubTotal").val());
                        $("#txtAmountPrint"+lclSLNo1).val($("#txtIGST").val());

                        var lclAmountWords = convert($("#txtIGST").val());
                        // alert(lclAmountWords);
                        $("#txtTaxWord1").text("Indian Rupees " + lclAmountWords);
                        // alert($("#txtIGST").val());
                        // $("#txtAmountPrint"+lclSlNo2).val($("#txtSGST").val());

                    } else {
                        // alert("CGST");

                        $("#txtAmountCGSTPrint").val($("#txtCGST").val());
                        $("#txtAmountSGSTPrint").val($("#txtSGST").val());
                        $("#txtAmountCGSTPrint1").val($("#txtCGST").val());
                        $("#txtAmountSGSTPrint1").val($("#txtSGST").val());
                        $("#txtTotalTaxAmount").val(parseFloat(lclGST*2).toFixed(2));
                        $("#txtTotalTaxAmount1").val(parseFloat(lclGST*2).toFixed(2));
                        $("#txtTaxableValue").val(parseFloat($("#txtSubTotal").val()).toFixed(2));
                        $("#txtTaxableValue1").val(parseFloat($("#txtSubTotal").val()).toFixed(2));

                        $("#txtAmountPrint"+lclSLNo1).val($("#txtCGST").val());
                        $("#txtAmountPrint"+lclSlNo2).val($("#txtSGST").val());
                    }

            } else {

                    var lclSLno = lclSlNo1++;
                    var lclSLNo1 = lclSLno + 1;
                    var lclSlNo2 = lclSLno + 2;
                    // for Discount text Print
                    var lclSlNo5 = lclSLno + 0;

                    $("#txtAmountPrint"+lclSlNo5).val($("#txtSubTotal").val());

                    if($("#radIGST").val() == "1") {
                        $("#txtDescPrint"+lclSLNo1).val("IGST OUTPUT 18%");

                        $("#txtAmountPrint"+lclSLNo1).val($("#txtIGST").val());

                        $("#txtAmountIGSTPrint").val($("#txtIGST").val());
                        $("#txtAmountIGSTPrint1").val($("#txtIGST").val());
                        $("#txtTotalIGSTTaxAmount").val($("#txtIGST").val());
                        $("#txtTotalIGSTTaxAmount1").val($("#txtIGST").val());
                        // $("#txtTaxableValue").val(parseFloat(lclDisGST).toFixed(2));
                        // $("#txtTaxableValue1").val(parseFloat(lclDisGST).toFixed(2));
                        $("#txtTaxableIGSTValue").val($("#txtSubTotal").val());
                        $("#txtAmountPrint"+lclSLNo1).val($("#txtIGST").val());
                        var lclAmountWords = convert($("#txtIGST").val());
                        // alert(lclAmountWords);
                        $("#txtTaxWord1").text("Indian Rupees " + lclAmountWords);
                        
                    } else {

                        $("#txtDescPrint"+lclSLNo1).val("CGST OUTPUT 9%");
                        $("#txtDescPrint"+lclSlNo2).val("SGST OUTPUT 9%");

                        $("#txtAmountPrint"+lclSLNo1).val($("#txtCGST").val());
                        $("#txtAmountPrint"+lclSlNo2).val($("#txtSGST").val());

                        $("#txtAmountCGSTPrint").val($("#txtCGST").val());
                        $("#txtAmountSGSTPrint").val($("#txtSGST").val());
                        $("#txtAmountCGSTPrint1").val($("#txtCGST").val());
                        $("#txtAmountSGSTPrint1").val($("#txtSGST").val());
                        $("#txtTotalTaxAmount").val(parseFloat($("#txtCGST").val()) * 2);
                        $("#txtTotalTaxAmount1").val(parseFloat($("#txtCGST").val()) * 2);
                        $("#txtTaxableValue").val(parseFloat($("#txtSubTotal").val()).toFixed(2));
                        $("#txtTaxableValue1").val(parseFloat($("#txtSubTotal").val()).toFixed(2));

                        $("#txtAmountPrint"+lclSLNo1).val($("#txtCGST").val());
                        $("#txtAmountPrint"+lclSlNo2).val($("#txtSGST").val());

                    }
                    
                }

            }
