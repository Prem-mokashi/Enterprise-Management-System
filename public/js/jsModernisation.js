

function printModern() {

	var monthNames = [
	    "Jan", "Feb", "Mar",
	    "Apr", "May", "June", "July",
	    "Aug", "Sep", "Oct",
	    "Nov", "Dec"
  	];
  $(".table-text").val('');
  var lclTopDate = $("#txtDate").val();

  var lclYear = lclTopDate.substring(0,4);
  var lclMonth1 = lclTopDate.substring(5,7);
  var lclMonth = monthNames[lclMonth1 - 1];
  var lclDate = lclTopDate.substring(8,10);
  var lclTopDateFormat = lclDate +" "+ lclMonth +" "+ lclYear;

  $("#txtDatePrint").val(lclTopDateFormat);
	$("#txtCusNamePrint").val($("#txtToCustomerName").val());
	$("#txtAreaPrint").val($("#txtToArea").val());
	$("#txtCityPrint").val($("#txtToCity").val());
	$("#txtSubPrint").val($("#txtSubject").val());
	$("#txtNameofBuildingPrint").val($("#txtNameofBuilding").val());
	var lclNoLiftsTravel = $("#txtNoOfLifts").val() + " Travel : " + $("#txtTravels").val();
	$("#txtNoOfLiftsPrint").val(lclNoLiftsTravel);
  $("#txtTypeOfLiftPrint").val($("#txtTypeOfLift").val());
	// $("#txtTypeOfLiftPrint1").val($("#txtTypeOfLift").val());
	$("#txtNoOfFloorsPrint").val($("#txtNoOfFloors").val());
  $("#txtSubTotalPrint").val($("#txtSubTotal").val());
  // $("#txtGSTPrint").val($("#txtGSTValue").val());
  // $("#txtGrandTotalPrint").val($("#txtGrandTotal").val());
	// $("#txtContractPeriodPrint").val("From  " + lclContractDateFrom + "  To  " + lclContractDateTo);

	// get values from local storage
            var lclPerticular = localStorage["lclPerticular"] || [];
            var lclQTY = localStorage["lclQTY"] || [];
            var lclPrice = localStorage["lclPrice"] || [];
            var lclAmount = localStorage["lclAmount"] || [];

            // parse value from local storage
            var lclPerticular1 = JSON.parse(lclPerticular);
            var lclQTY1 = JSON.parse(lclQTY);
            var lclPrice1 = JSON.parse(lclPrice);
            var lclAmount1 = JSON.parse(lclAmount);

            var lclSlNo = 1;
          if(lclPerticular1.length > 0) {
            for(var i = 0; i < lclPerticular1.length; i++) {
                // alert(lclSlNo++);
                var lclPert2  = lclPerticular1[i];
                // alert(lclPert2);
                var lclQTY2 = lclQTY1[i];
                var lclPrice2 = lclPrice1[i];
                var lclAmount2 = lclAmount1[i];
                var lclSlNo1 = lclSlNo++;
                // alert(lclSlNo1);

                $("#txtSlNoPrint"+lclSlNo1).val(lclSlNo1);
                $("#txtPerticularsPrint"+lclSlNo1).val(lclPert2);
                $("#txtQTYPrint"+lclSlNo1).val(lclQTY2);
                $("#txtPricePrint"+lclSlNo1).val(lclPrice2);
                $("#txtAmountPrint"+lclSlNo1).val(lclAmount2);
               
            }
          } else {
            $(".table-text").val('');
          }

        var lclCustomerName = $("#txtToCustomerName").val().replace("Mr/Ms:", "");
        var lclTravelLength = $("#txtTravels").val().length;

        document.title = "Modernization_" + lclCustomerName + "_G+" + (lclTravelLength - 1)/2;
	
		}

var lclCount = 0;
function tableAdd() {

        if ($('#txtPerticulars').val() == "") {
            alert("Please Enter Perticular.");
            $('#txtPerticulars').focus();
            return false;
        }

        if ($('#txtQty').val() == "") {
            alert("Please Enter Quantity.");
            $('#txtQty').focus();
            return false;
        }

        if ($('#txtPrice').val() == "") {
            alert("Please Enter Price.");
            $('#txtPrice').focus();
            return false;
        }


        var sl_no = ($('#tabledata tr').length) - 1;
        // alert(sl_no);
        sl_no++;
        lclCount++;
        var lclPerticular = $("#txtPerticulars").val();
        var lclQTY = $('#txtQty').val();
        var lclPrice = $('#txtPrice').val();
       	
        var lclGrandTotal = parseFloat(lclPrice) + ((parseFloat(lclPrice) * 18/100));
        // alert(lclGrandTotal)
        var lclGST = (parseFloat(lclQTY) * (parseFloat(lclGrandTotal) - parseFloat(lclPrice)).toFixed(2));
        // alert(lclGST);
        var lclSubTotal = parseFloat(lclQTY) * parseFloat(lclPrice);
        $("#txtAmount").val(lclSubTotal);
       
        var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "' style='text-align:center;'>" +
            sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
            lclPerticular + "</td><td>" +
            lclQTY + "</td><td>" +
            lclPrice + "</td><td>" +
            lclSubTotal + "</td></tr>";

        $("#tabledata").append(markup);

        lclCalQtyRate(lclGrandTotal, lclGST, lclSubTotal);
        lclSave();
        // $('#txtTotal').click();
        refreshAdd();
        
    }

    function refreshAdd() {

    	$("#txtPerticulars").val("");
    	$("#txtQty").val("");
    	$("#txtPrice").val("");
    	$("#txtPerticulars").focus();
    }

    function lclCalQtyRate(lclGrandTotal, lclGST, lclSubTotal) {

    		var lclGSTVal = document.getElementById('txtGSTValue');
            var lclSubTotalVal = document.getElementById('txtSubTotal');
            var lclGrandTotalVal = document.getElementById('txtGrandTotal');
            
             if (!lclGSTVal.value) {
                    $('#txtGSTValue').val(parseFloat(lclGST).toFixed(2));
                  } else {
                    lclGSTVal.value =  (parseFloat(lclGSTVal.value) + parseFloat(lclGST)).toFixed(2);
                  }

                if (!lclSubTotalVal.value){
                    $('#txtSubTotal').val(parseFloat(lclSubTotal).toFixed(2));
                  } else {
                    lclSubTotalVal.value =  (parseFloat(lclSubTotalVal.value) + parseFloat(lclSubTotal)).toFixed(2);
                  }

                if (!lclGrandTotalVal.value){
                    $('#txtGrandTotal').val(parseFloat(lclGrandTotal).toFixed(2));
                  } else {
                    lclGrandTotalVal.value =  (parseFloat(lclGrandTotalVal.value) + parseFloat(lclGrandTotal)).toFixed(2);
                  }
      
            }

        function lclSave() {

            var lclPerticular = document.getElementById("txtPerticulars").value;
            var lclPert = JSON.parse(localStorage.getItem("lclPerticular")) || [];
            lclPert.push(lclPerticular);
            localStorage.setItem("lclPerticular", JSON.stringify(lclPert));

            var lclQTY = document.getElementById("txtQty").value;
            var QTY = JSON.parse(localStorage.getItem("lclQTY")) || [];
            QTY.push(lclQTY);
            localStorage.setItem("lclQTY", JSON.stringify(QTY));

            var lclPrice = document.getElementById("txtPrice").value;
            var price = JSON.parse(localStorage.getItem("lclPrice")) || [];
            price.push(lclPrice);
            localStorage.setItem("lclPrice", JSON.stringify(price));

            var lclAmount = document.getElementById("txtAmount").value;
            var amt = JSON.parse(localStorage.getItem("lclAmount")) || [];
            amt.push(lclAmount);
            localStorage.setItem("lclAmount", JSON.stringify(amt));

  		}

        function lclSave1(lclPerticular, lclQTY, lclPrice, lclAmount) {

            var perticular = JSON.parse(localStorage.getItem("lclPerticular")) || [];
            perticular.push(lclPerticular);
            localStorage.setItem("lclPerticular", JSON.stringify(perticular));

            var qty = JSON.parse(localStorage.getItem("lclQTY")) || [];
            qty.push(lclQTY);
            localStorage.setItem("lclQTY", JSON.stringify(qty));

            var price = JSON.parse(localStorage.getItem("lclPrice")) || [];
            price.push(lclPrice);
            localStorage.setItem("lclPrice", JSON.stringify(price));

            var amt = JSON.parse(localStorage.getItem("lclAmount")) || [];
            amt.push(lclAmount);
            localStorage.setItem("lclAmount", JSON.stringify(amt));

        }


        $(document).ready(function() {

            $("#btn_modern").click(function() {

              if($("#txtSearchModern").val() == "") {
                alert("Please Select Customer Name");
                $("#txtSearchModern").focus();
                return false;
              }

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              var formData = new FormData();
              formData.append("txtSearchModern", $("#txtSearchModern").val());
              var lclModernURL = $("#modernFetchDetails").attr('url');

              $.ajax({
                  url: lclModernURL,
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
                        
                          $("#txtDate").val(lclJSON[i].md_date);
                          $("#txtToCustomerName").val(lclJSON[i].md_customer_name);
                          $("#txtToArea").val(lclJSON[i].md_area);
                          $("#txtToCity").val(lclJSON[i].md_city);
                          $("#txtSubject").val(lclJSON[i].md_subject);
                          $("#txtNameofBuilding").val(lclJSON[i].md_name_of_building);
                          $("#txtNoOfLifts").val(lclJSON[i].md_no_of_lifts);
                          $("#txtTravels").val(lclJSON[i].md_travels);
                          $("#txtTypeOfLift").val(lclJSON[i].md_type_of_lift);
                          $("#txtNoOfFloors").val(lclJSON[i].md_no_of_floors);
                          $("#txtSubTotal").val(lclJSON[i].md_sub_total);
                          $("#txtGSTValue").val(lclJSON[i].md_gst );
                          $("#txtGrandTotal").val(lclJSON[i].md_grand_total);
                          $("#txtModernNo").val(lclJSON[i].md_modern_no);

                      }

                  }
              });

          var lclModernTableURL = $("#modernFetchTableDetails").attr('url');
         
           $.ajax({
                  url: lclModernTableURL,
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
                        $("#tabledata tr:gt(0)").remove();
                        for(var i = 0; i < lclJSON.length; i++) {
                          
                           lclSlNo++;
                           lclCount++;
                                
                                var lclPerticular = lclJSON[i].mt_particular;
                                var lclQTY = lclJSON[i].mt_quantity;
                                var lclPrice = lclJSON[i].mt_price;
                                var lclAmount = lclJSON[i].mt_amount;
                               
                                var tr = "<tr>";
                                var td1 = "<td class='mar'><input type='checkbox' name='record' class='chk' id='"+ lclCount +"'>"
                                var td2 = "<td style='text-align:center;'>"+lclSlNo+"</td>";
                                var td3 = "<td>"+lclJSON[i].mt_particular+"</td>";
                                var td4 = "<td>"+lclJSON[i].mt_quantity+"</td>";
                                var td5 = "<td>"+lclJSON[i].mt_price+"</td>";
                                var td6 = "<td>"+lclJSON[i].mt_amount+"</td>";
                               
                                lclSave1(lclPerticular, lclQTY, lclPrice, lclAmount);
                                $("#tabledata").append(tr+td1+td2+td3+td4+td5+td6); 
                         

                      }

                  }
              });
             
            });

        });

     
    function save() {

        var lclPert = JSON.parse(localStorage.getItem("lclPerticular")) || [];
        var lclQTY = JSON.parse(localStorage.getItem("lclQTY")) || [];
        var lclPrice = JSON.parse(localStorage.getItem("lclPrice")) || [];
        var lclAmount = JSON.parse(localStorage.getItem("lclAmount")) || [];

        $("#txtPerticulars1").val(lclPert);
        $("#txtQty1").val(lclQTY);
        $("#txtPrice1").val(lclPrice);
        $("#txtAmount1").val(lclAmount);
        

      }

    function lclEdit(lclSlInc, total) {
      
            var lclPert = localStorage["lclPerticular"] || [];
            var lclQTY = localStorage["lclQTY"] || [];
            var lclPrice = localStorage["lclPrice"] || [];
            var lclAmount = localStorage["lclAmount"] || [];

            localStorage.removeItem("lclPert");
            localStorage.removeItem("lclQTY");
            localStorage.removeItem("lclPrice");
            localStorage.removeItem("lclAmount");;

            var lclPert1 = JSON.parse(lclPert);
            var lclQTY1 = JSON.parse(lclQTY);
            var lclPrice1 = JSON.parse(lclPrice);
            var lclAmount1 = JSON.parse(lclAmount);
            
          for(var i = 0; i < total; i++) {

           var pert = lclPert1.splice(lclSlInc,1);
           var qty = lclQTY1.splice(lclSlInc, 1);
           var price = lclPrice1.splice(lclSlInc,1);
           var amount = lclAmount1.splice(lclSlInc, 1);
        
          }
        
           localStorage.setItem("lclPerticular", JSON.stringify(lclPert1));
           localStorage.setItem("lclQTY", JSON.stringify(lclQTY1));
           localStorage.setItem("lclPrice", JSON.stringify(lclPrice1));
           localStorage.setItem("lclAmount", JSON.stringify(lclAmount1));
           
      }


  $( document ).ready(function() {
    $(".delete-row").click(function() {
       // alert("yes");
        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {

                var lclTotal = $('input[name="record"]:checked').length;
                if(lclTotal < 2) {

                var lclQty = $(this).parent().siblings(':nth-of-type(4)').html();
                var lclPrice = $(this).parent().siblings(':nth-of-type(5)').html();
                var lclAmount = $(this).parent().siblings(':nth-of-type(6)').html();

                var lclGrandTotal = parseFloat(lclPrice) + ((parseFloat(lclPrice) * 18/100));
                // alert(lclGrandTotal);
                var lclGST = (parseFloat(lclQty) * (parseFloat(lclGrandTotal) - parseFloat(lclPrice)).toFixed(2));
                // alert(lclGST);

                // *********** Sub Total Calculation ********
                var lclSubTotalVal = $('#txtSubTotal').val();
                var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclAmount)).toFixed(2);
                $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));
                
                // ******** GST Calculation ********
                var lclGSTVal = $('#txtGSTValue').val();
                var lclGSTRes = (parseFloat(lclGSTVal) - parseFloat(lclGST)).toFixed(2);
                $('#txtGSTValue').val(parseFloat(lclGSTRes).toFixed(2));

                // ******** Grand Total Calculation ********
                var lclGrandTotalVal = $('#txtGrandTotal').val();
                var lclGrandTotalRes = (parseFloat(lclGrandTotalVal) - parseFloat(lclGrandTotal)).toFixed(2);
                $('#txtGrandTotal').val(parseFloat(lclGrandTotalRes).toFixed(2));
                
                // **********delete row from localStorage*********
                var total = $('input[name="record"]:checked').length;
                // alert(total);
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

        });
    });
    
    // ************edit row************

    $(".edit-row").click(function() {

        $("table tbody").find('input[name="record"]').each(function() {

            if ($(this).is(":checked")) {
                var lclTotal = $('input[name="record"]:checked').length;
                if(lclTotal < 2) {

                // ***************edit of values***************

                var lclPert = $(this).parent().siblings(':nth-of-type(3)').html();
                var lclQty = $(this).parent().siblings(':nth-of-type(4)').html();
                var lclPrice = $(this).parent().siblings(':nth-of-type(5)').html();
                var lclAmount = $(this).parent().siblings(':nth-of-type(6)').html();

                $("#txtPerticulars").val(lclPert);
                $("#txtQty").val(lclQty);
                $("#txtPrice").val(lclPrice);
                $("#txtAmount").val(lclAmount);

                var lclGrandTotal = parseFloat(lclPrice) + ((parseFloat(lclPrice) * 18/100));
                // alert(lclGrandTotal);
                var lclGST = (parseFloat(lclQty) * (parseFloat(lclGrandTotal) - parseFloat(lclPrice)).toFixed(2));
                // alert(lclGST);

                // *********** Sub Total Calculation ********
                var lclSubTotalVal = $('#txtSubTotal').val();
                var lclSubRes = (parseFloat(lclSubTotalVal) - parseFloat(lclAmount)).toFixed(2);
                $('#txtSubTotal').val(parseFloat(lclSubRes).toFixed(2));
                
                // ******** GST Calculation ********
                var lclGSTVal = $('#txtGSTValue').val();
                var lclGSTRes = (parseFloat(lclGSTVal) - parseFloat(lclGST)).toFixed(2);
                $('#txtGSTValue').val(parseFloat(lclGSTRes).toFixed(2));

                // ******** Grand Total Calculation ********
                var lclGrandTotalVal = $('#txtGrandTotal').val();
                var lclGrandTotalRes = (parseFloat(lclGrandTotalVal) - parseFloat(lclGrandTotal)).toFixed(2);
                $('#txtGrandTotal').val(parseFloat(lclGrandTotalRes).toFixed(2));

                // ***********Delete local storage values************
                var total = $('input[name="record"]:checked').length;
                var lclSlNo = $(this).parent().siblings(':nth-of-type(2)').html();
                var lclSlInc = lclSlNo - 1;
                lclEdit(lclSlInc, total);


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
        });
    });

});

        $(window).unload(function() {
            // localStorage.clear();
            localStorage.removeItem('lclPerticular');
            localStorage.removeItem('lclPrice');
            localStorage.removeItem('lclAmount');
            localStorage.removeItem('lclQTY');
        });
