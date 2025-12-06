  
  function openModal(fileLink) {
    //alert(fileLink);
    var fileRes = fileLink.substr(26);
    document.getElementById("downloadFile").href = fileRes;
    // alert(fileRes);
    var lclExtension1 = retExtension(fileLink);
    // alert(lclExtension1);

                        $("#contentView").html("");
                        $("#imageView").val("");
                        $("#pdfView").empty();

                        $("#contentView").hide();
                        $("#imageView").hide();
                        $("#pdfContainer").hide();
                        $("#pdfView").hide();
                        $("#audioContainer1").hide();
                        $("#videoContainer1").hide();
                                if(lclExtension1 == "txt" || lclExtension1 == "php" || lclExtension1 == "sql") {

                                  // read text file start
                                  $("#contentView").show();
                                  $("#imageView").hide();
                                  $("#pdfContainer").hide();
                                  $("#pdfView").hide();
                                   $("#audioContainer1").hide();
                                  $("#videoContainer1").hide();
                                  var formData = new FormData();
                                  formData.append("txtFile", fileLink);

                                  $.ajax({
                                      url: "backend/get_text.php",
                                      type: "POST",
                                      data: formData,
                                      processData: false,
                                      contentType: false,
                                      success: function(response) {

                                        $("#contentView").html(response);

                                      }
                                    });

                                // read text file end

                                } else if(lclExtension1 == "zip") {
                                  $("#pdfView").hide();
                                  $("#imageView").hide();
                                  $("#pdfContainer").hide();
                                  $("#contentView").show();
                                   $("#audioContainer1").hide();
                                  $("#videoContainer1").hide();
                                  // read zip file start
                                  function extractCb(entry, entryContent) {
                                    var cDiv = document.getElementById('contentView');
                                    cDiv.innerHTML = '<b>' + entry.name + '</b></br>' + entryContent.replace(/</g,'&lt;').replace(/>/g,'&gt;') + '</div><br>';

                                  }

                                  function doneReading (zip) {
                                    var len = zip.entries.length;
                                    for(var i = 0; i<len; i++) {
                                      var entry = zip.entries[i];
                                      entry.extract(extractCb);

                                    }

                                  }

                                  var zipFile = new ZipFile(fileLink, doneReading, 1);

                                // read zip file end

                                } else if(lclExtension1 == "png" || lclExtension1 == "jpg" || lclExtension1 == "jpeg" || lclExtension1 == "gif") {
                                  $("#imageView").show();
                                  $("#pdfView").hide();
                                  $("#contentView").hide();
                                  $("#pdfContainer").hide();
                                   $("#audioContainer1").hide();
                                  $("#videoContainer1").hide();

                                  document.getElementById("imageView").src = fileLink;

                                } else if(lclExtension1 == "xls" || lclExtension1 == "xlsx") {

                                  $("#imageView").hide();
                                  $("#pdfView").hide();
                                  $("#pdfContainer").hide();
                                  $("#contentView").show();
                                  $("#audioContainer1").hide();
                                  $("#videoContainer1").hide();
                                  var formData = new FormData();
                                  formData.append("txtFile", fileLink);

                                  $.ajax({
                                      url: "backend/get_xslx.php",
                                      type: "POST",
                                      data: formData,
                                      processData: false,
                                      contentType: false,
                                      success: function(response) {

                                        // alert(response);
                                        $("#contentView").html(response);
                                        
                                      }
                                    });
                                } else if(lclExtension1 == "pdf") {
                                  $("#pdfContainer").show();  
                                  $("#pdfView").show();  
                                  $("#imageView").hide(); 
                                  $("#contentView").hide();
                                  $("#audioContainer1").hide();
                                  $("#videoContainer1").hide();

                                  document.getElementById("pdfView").src = fileLink;

                                 } else if(lclExtension1 == "mp4" || lclExtension1 == "webm" || lclExtension1 == "ogg") {
                                  $("#imageView").hide();
                                  $("#pdfView").hide();
                                  $("#contentView").hide();
                                  $("#pdfContainer").hide();
                                  $("#videoContainer1").show();
                                  $("#audioContainer1").hide();



                                    //alert("response");
                                   document.getElementById("videoView").src = fileLink;
                                   document.getElementById("videoContainer").load();

                                }  else if(lclExtension1 == "mp3" || lclExtension1 == "wav" || lclExtension1 == "ogv") {
                                  $("#imageView").hide();
                                  $("#pdfView").hide();
                                  $("#contentView").hide();
                                  $("#pdfContainer").hide();
                                  $("#videoContainer1").hide();
                                  $("#audioContainer1").show();


                                    //alert("response");
                                   document.getElementById("audioView").src = fileLink;
                                    document.getElementById("audioContainer").load();
                                   
                                } else if(lclExtension1 == "doc" || lclExtension1 == "docx") {

                                  $("#imageView").hide();
                                  $("#pdfView").hide();
                                  $("#pdfContainer").hide();
                                  $("#contentView").show();
                                  $("#videoContainer1").hide();
                                  $("#audioContainer1").hide();
                                  var formData = new FormData();
                                  formData.append("txtFile", fileLink);

                                  $.ajax({
                                      url: "backend/get_docx.php",
                                      type: "POST",
                                      data: formData,
                                      processData: false,
                                      contentType: false,
                                      success: function(response) {

                                        // alert(response);
                                        $("#contentView").html(response);
                                        
                                      }
                                    });
                                } else if(lclExtension1 == "ppt" || lclExtension1 == "pptx") {

                                  $("#imageView").hide();
                                  $("#pdfView").hide();
                                  $("#pdfContainer").hide();
                                  $("#contentView").show();
                                  $("#audioContainer1").hide();
                                  $("#videoContainer1").hide();
                                  var formData = new FormData();
                                  formData.append("txtFile", fileLink);

                                  $.ajax({
                                      url: "backend/get_pptx.php",
                                      type: "POST",
                                      data: formData,
                                      processData: false,
                                      contentType: false,
                                      success: function(response) {

                                        // alert(response);
                                        $("#contentView").html(response);
                                        $("#imageView").html(response);
                                        //document.getElementById("pptView").src = lclURL;
                                        
                                      }
                                    });
                                 }
                          $('#fileShow').show();
                          $('#fileShow').modal('show');

                      }


    function getFirstCloumnValue() {

         $("#tableData tr").click(function() {
          // alert("Hi");
            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

        
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            // alert(col1);
            var col2 = currentRow.find("td:eq(2)").text();
            var col3 = currentRow.find("td:eq(3)").text();
            var col4 = currentRow.find("td:eq(4)").text();
            var colFranchiseEmail = currentRow.find("td:eq(5)").text();
            // alert(col4);

            if(col3 == "Verified") {
               $('#btn_approve').prop('disabled', true);
               $('#btn_reject').prop('disabled', true);
            } else if(col3 == "Pending") {
               $('#btn_approve').prop('disabled', false);
               $('#btn_reject').prop('disabled', false);
            } else {
               $('#btn_approve').prop('disabled', true);
               $('#btn_reject').prop('disabled', true);
            }

            $("#edit_id").val(col1);

            $('#view_model').modal('show');
            
            $("#txtID").val(col1);
            var formData = new FormData();
            formData.append("txtID", $("#txtID").val());
            var lclReportUserInfoURL = $("#reportUserInfoURL").attr('url');
            // alert(lclReportUserInfoURL);
                  $.ajax({
                    type: "POST",
                    url: lclReportUserInfoURL,
                    data: formData,
                    processData: false,
                    contentType: false,
                    // dataType: "json",
                      success: function(response) {

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        // console.log(strImgSrc);
                        var pos = lclDecryptedStr.indexOf('[');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        
                        var lclJSON = JSON.parse(strImgSrc);

                        // alert(response);
                       for(var i = 0; i < lclJSON.length; i++) {
                        
                          $("#txtFirstName1").val(lclJSON[i].us_first_name);
                          $("#txtMiddleName1").val(lclJSON[i].us_middle_name);
                          $("#txtLastName1").val(lclJSON[i].us_last_name);
                          $("#txtNameAsOnCard1").val(lclJSON[i].us_name_on_card);
                          $("#txtDOB1").val(lclJSON[i].us_dob);
                          $("#selGender1").val(lclJSON[i].us_gender);
                          $("#txtFatherFirstName1").val(lclJSON[i].us_father_first_name);
                          $("#txtFatherMiddleName1").val(lclJSON[i].us_father_middle_name);
                          $("#txtFatherLastName1").val(lclJSON[i].us_father_last_name);
                          $("#txtMotherFirstName1").val(lclJSON[i].us_mother_first_name);
                          $("#txtMotherMiddleName1").val(lclJSON[i].us_mother_middle_name);
                          $("#txtMotherLastName1").val(lclJSON[i].us_mother_last_name);
                          $("#txtArea1").val(lclJSON[i].us_area);
                          $("#txtCity1").val(lclJSON[i].us_city);
                          $("#txtPincode1").val(lclJSON[i].us_pincode);
                          $("#selState1").val(lclJSON[i].us_state);
                          $("#txtCountry1").val(lclJSON[i].us_country);
                          $("#txtMobileNo1").val(lclJSON[i].us_mobile_no);
                          $("#txtEmailID1").val(lclJSON[i].us_email_id);
                          $("#txtAadharNo1").val(lclJSON[i].us_aadhar_no);
                          $("#txtPhotoText").val(lclJSON[i].us_photo);
                          $("#selDOB1").val(lclJSON[i].us_proof_dob_text);
                          $("#txtProofDOBText").val(lclJSON[i].us_proof_dob);
                          $("#selIdentity1").val(lclJSON[i].us_proof_identity_text);
                          $("#txtProofIdentityText").val(lclJSON[i].us_proof_identity);
                          $("#selAddress1").val(lclJSON[i].us_proof_address_text);
                          $("#txtProofAddressText").val(lclJSON[i].us_proof_address);
                          $("#txtRemarks1").val(lclJSON[i].us_remarks);
                          $("#txtFees1").val(lclJSON[i].us_fees);
                          
                          document.getElementById("imgData1").src = lclJSON[i].us_photo;
                          document.getElementById("imgData2").src = lclJSON[i].us_proof_dob;
                          document.getElementById("imgData3").src = lclJSON[i].us_proof_identity;
                          document.getElementById("imgData4").src = lclJSON[i].us_proof_address;
                        }
                      }

                  });
                  $("#txtID").val(colFranchiseEmail);

          });

      }

      function getFirstColumnValue() {
         $("#tableData tr").click(function() {

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
        
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            // alert(col1);
            var col2 = currentRow.find("td:eq(2)").text();
            var col3 = currentRow.find("td:eq(3)").text();
            var col4 = currentRow.find("td:eq(4)").text();
            // alert(col4);

            if(col3 == "Verified") {
               $('#btn_approve').prop('disabled', true);
               $('#btn_reject').prop('disabled', true);
            } else if(col3 == "Pending") {
               $('#btn_approve').prop('disabled', false);
               $('#btn_reject').prop('disabled', false);
            } else {
               $('#btn_approve').prop('disabled', true);
               $('#btn_reject').prop('disabled', true);
            }

            $("#edit_id").val(col1);

            $('#edit_model').modal('show');

            $("#txtID").val(col1);
            var formData = new FormData();
            formData.append("txtID", $("#txtID").val());

                    $.ajax({
                      type: "POST",
                      url: "backend/get_user_info.php",
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",
                      success: function(response) {

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('[');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);

                        for(var i = 0; i < lclJSON.length; i++) {
                          $("#txtFirstName1").val(lclJSON[i].us_first_name);
                          $("#txtMiddleName1").val(lclJSON[i].us_middle_name);
                          $("#txtLastName1").val(lclJSON[i].us_last_name);
                          $("#txtNameAsOnCard1").val(lclJSON[i].us_name_on_card);
                          $("#txtDOB1").val(lclJSON[i].us_dob);
                          $("#selGender1").val(lclJSON[i].us_gender);
                          $("#txtFatherFirstName1").val(lclJSON[i].us_father_first_name);
                          $("#txtFatherMiddleName1").val(lclJSON[i].us_father_middle_name);
                          $("#txtFatherLastName1").val(lclJSON[i].us_father_last_name);
                          $("#txtMotherFirstName1").val(lclJSON[i].us_mother_first_name);
                          $("#txtMotherMiddleName1").val(lclJSON[i].us_mother_middle_name);
                          $("#txtMotherLastName1").val(lclJSON[i].us_mother_last_name);
                          $("#txtArea1").val(lclJSON[i].us_area);
                          $("#txtCity1").val(lclJSON[i].us_city);
                          $("#txtPincode1").val(lclJSON[i].us_pincode);
                          $("#selState1").val(lclJSON[i].us_state);
                          $("#txtCountry1").val(lclJSON[i].us_country);
                          $("#txtMobileNo1").val(lclJSON[i].us_mobile_no);
                          $("#txtEmailID1").val(lclJSON[i].us_email_id);
                          $("#txtAadharNo1").val(lclJSON[i].us_aadhar_no);
                          $("#txtPhotoText").val(lclJSON[i].us_photo);
                          $("#selDOB1").val(lclJSON[i].us_proof_dob_text);
                          $("#txtProofDOBText").val(lclJSON[i].us_proof_dob);
                          $("#selIdentity1").val(lclJSON[i].us_proof_identity_text);
                          $("#txtProofIdentityText").val(lclJSON[i].us_proof_identity);
                          $("#selAddress1").val(lclJSON[i].us_proof_address_text);
                          $("#txtProofAddressText").val(lclJSON[i].us_proof_address);
                          $("#txtRemarks1").val(lclJSON[i].us_remarks);
                          $("#txtFees1").val(lclJSON[i].us_fees);
                       
                          document.getElementById("imgData1").src = lclJSON[i].us_photo;
                          document.getElementById("imgData2").src = lclJSON[i].us_proof_dob;
                          document.getElementById("imgData3").src = lclJSON[i].us_proof_identity;
                          document.getElementById("imgData4").src = lclJSON[i].us_proof_address;
                        }
                      }

                  });

          });

      }

      function getFirstColumnValueUser() {
         $("#tableData tr").click(function() {

          $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
        
            var currentRow = $(this).closest("tr");
            var col1 = currentRow.find("td:eq(0)").text();
            // alert(col1);
            var col2 = currentRow.find("td:eq(2)").text();
            var col3 = currentRow.find("td:eq(3)").text();
            var col4 = currentRow.find("td:eq(4)").text();
            

            // alert(col4);

            if(col3 == "Verified") {
               $('#btn_edit').prop('disabled', true);
            } else if(col3 == "Pending") {
               $('#btn_edit').prop('disabled', false);
            } else {
               $('#btn_edit').prop('disabled', false);
            }

            $("#edit_id").val(col1);

            $('#view_model').modal('show');

            $("#txtID").val(col1);
            var formData = new FormData();
            formData.append("txtID", $("#txtID").val());
            var lclReportUserInfoURL = $("#reportUserInfoURL").attr('url');

                    $.ajax({
                      type: "POST",  
                      url: lclReportUserInfoURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                       // dataType: "json",       
                      success: function(response) {

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        // console.log(lclDecryptedStr);
                        var pos = lclDecryptedStr.indexOf('[');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(lclJSON);

                        for(var i = 0; i < lclJSON.length; i++) {
                          $("#txtFirstName1").val(lclJSON[i].us_first_name);
                          $("#txtMiddleName1").val(lclJSON[i].us_middle_name);
                          $("#txtLastName1").val(lclJSON[i].us_last_name);
                          $("#txtNameAsOnCard1").val(lclJSON[i].us_name_on_card);
                          $("#txtDOB1").val(lclJSON[i].us_dob);
                          $("#selGender1").val(lclJSON[i].us_gender);
                          $("#txtFatherFirstName1").val(lclJSON[i].us_father_first_name);
                          $("#txtFatherMiddleName1").val(lclJSON[i].us_father_middle_name);
                          $("#txtFatherLastName1").val(lclJSON[i].us_father_last_name);
                          $("#txtMotherFirstName1").val(lclJSON[i].us_mother_first_name);
                          $("#txtMotherMiddleName1").val(lclJSON[i].us_mother_middle_name);
                          $("#txtMotherLastName1").val(lclJSON[i].us_mother_last_name);
                          $("#txtArea1").val(lclJSON[i].us_area);
                          $("#txtCity1").val(lclJSON[i].us_city);
                          $("#txtPincode1").val(lclJSON[i].us_pincode);
                          $("#selState1").val(lclJSON[i].us_state);
                          $("#txtCountry1").val(lclJSON[i].us_country);
                          $("#txtMobileNo1").val(lclJSON[i].us_mobile_no);
                          $("#txtEmailID1").val(lclJSON[i].us_email_id);
                          $("#txtAadharNo1").val(lclJSON[i].us_aadhar_no);
                          $("#txtPhotoText").val(lclJSON[i].us_photo);
                          $("#selDOB1").val(lclJSON[i].us_proof_dob_text);
                          $("#txtProofDOBText").val(lclJSON[i].us_proof_dob);
                          $("#selIdentity1").val(lclJSON[i].us_proof_identity_text);
                          $("#txtProofIdentityText").val(lclJSON[i].us_proof_identity);
                          $("#selAddress1").val(lclJSON[i].us_proof_address_text);
                          $("#txtProofAddressText").val(lclJSON[i].us_proof_address);
                          $("#txtRemarks1").val(lclJSON[i].us_remarks);
                          $("#txtFees1").val(lclJSON[i].us_fees);
                       
                          document.getElementById("imgData1").src = lclJSON[i].us_photo;
                          document.getElementById("imgData2").src = lclJSON[i].us_proof_dob;
                          document.getElementById("imgData3").src = lclJSON[i].us_proof_identity;
                          document.getElementById("imgData4").src = lclJSON[i].us_proof_address;
                      }
                    }

                });

          });

      }

    function getFirstCloumnValue1() {

         $("#tableData1 tr").click(function() {

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
        
            var currentRow = $(this).closest("tr");
            var colFranchiseEmail = currentRow.find("td:eq(3)").text();
            // alert(colFranchiseEmail);

            $("#txtID").val(colFranchiseEmail);
            var formData = new FormData();
            formData.append("txtID", $("#txtID").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            var lclReportUserInfoURL = $("#reportUserInfoFranchiseURL").attr('url');

                    $.ajax({
                      type: "POST",
                      url: lclReportUserInfoURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",
                      success: function(response) {

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);

                        $("#tableData tr:gt(0)").remove();
                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);
                        // alert(lclJSON.a.length);
                      for(var i = 0; i < lclJSON.a.length; i++) {
                        // alert(lclJSON.a[i].us_id);
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }
                        // alert(response.a[i].us_id);
                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstCloumnValue();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                      }

                  });
              });

          }

      function getFirstCloumnValue2() {

        getData(0);
            
       }

      function getFirstCloumnValue3() {
         getData(2);
      }

      function getFirstCloumnValue4() {
         getData(3);
      }

      function getData(pStatus) {

        var formData = new FormData();
            formData.append("status", pStatus);
            formData.append("txtID", $("#selUserName").val());
        var lclReportUserSpanURL = $("#reportUserSpanURL").attr('url');

         if(($("#txtToDate").val() == "") || ($("#txtFromDate").val() == "")) {

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
          // alert("1");
              formData.append("txtCheck", "NO");
                $.ajax({
                      type: "POST",
                      url: lclReportUserSpanURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",       
                      success: function(response) {

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);
                        // console.log(lclJSON);
                      $("#tableData tr:gt(0)").remove();
                      if(lclJSON == "10") {
                          alert("No Records Found");

                        } else {

                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }
                        // alert(response.a[i].us_id);
                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstCloumnValue();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                    }
                  }
              });
                    
            } else if((($("#txtToDate").val() != "") || ($("#txtFromDate").val() != "")) && ($("#selUserName").val() != "")) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
              // alert("2");
              formData.append("txtCheck", "YES");
              formData.append("txtFromDate", $("#txtFromDate").val());
              formData.append("txtToDate", $("#txtToDate").val());
              formData.append("txtID", $("#selUserName").val());
              $.ajax({
                      type: "POST",  
                      url: lclReportUserSpanURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",      
                       success: function(response) {

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);

                      $("#tableData tr:gt(0)").remove();
                      if(lclJSON == "10") {
                          alert("No Records Found");

                        } else {

                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }

                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstCloumnValue();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                    }
                  }
            });

         } else if(($("#txtToDate").val() != "") || ($("#txtFromDate").val() != "") || ($("#selUserName").val() == "")) {

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              // alert("3");
              formData.append("txtCheck", "YES");
              formData.append("txtFromDate", $("#txtFromDate").val());
              formData.append("txtToDate", $("#txtToDate").val());
              formData.append("txtID", $("#txtID").val());
              $.ajax({
                      type: "POST",
                      url: lclReportUserSpanURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",     
                      success: function(response) {
                      $("#tableData tr:gt(0)").remove();
                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);

                      if(lclJSON == "10") {
                          alert("No Records Found");

                        } else {

                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }

                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstCloumnValue();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                    }
                  }
            });
         }
      }

      function getFirstCloumnValue5() {

        getData1(0);
            
       }

      function getFirstCloumnValue6() {
         getData1(2);
      }

      function getFirstCloumnValue7() {
         getData1(3);
      }

      function getData1(pStatus) {

        var formData = new FormData();
            formData.append("status", pStatus);
            formData.append("txtID", $("#selUserName").val());
        var lclReportUserSpanURL = $("#reportUserSpanURL").attr('url');

         if(($("#txtToDate").val() == "") && ($("#txtFromDate").val() == "")) {

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
          
               formData.append("txtCheck", "NO");
                $.ajax({
                      type: "POST",  
                      url: lclReportUserSpanURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",   
                      success: function(response) {
                        // alert(response);
                      $("#tableData tr:gt(0)").remove();

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);
                      if(lclJSON == "10") {
                          alert("No Records Found");

                        } else {

                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }
                        // alert(response.a[i].us_id);
                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstColumnValueUser();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                    }
                  }
              });
                    
            } else if(($("#txtToDate").val() != "") && ($("#txtFromDate").val() != "") && ($("#selUserName").val() != "")) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
              // alert("2");
              formData.append("txtCheck", "AllNotNull");
              formData.append("txtFromDate", $("#txtFromDate").val());
              formData.append("txtToDate", $("#txtToDate").val());
              formData.append("txtID", $("#selUserName").val());
               // formData.append("txtCheck", "NO");
               // alert("present");
                $.ajax({
                      type: "POST",  
                      url: lclReportUserSpanURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",
                      success: function(response) {
                        // alert(response);
                      $("#tableData tr:gt(0)").remove();

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);

                      if(response == "10") {
                          alert("No Records Found");

                        } else {

                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }
                        // alert(response.a[i].us_id);
                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstColumnValueUser();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                    }
                  }
              });

         } else if(($("#txtToDate").val() != "") || ($("#txtFromDate").val() != "") || ($("#selUserName").val() == "")) {

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              // alert("3");
              formData.append("txtCheck", "YES");
              formData.append("txtFromDate", $("#txtFromDate").val());
              formData.append("txtToDate", $("#txtToDate").val());
              formData.append("txtID", $("#selUserName").val());
              // formData.append("txtCheck", "NO");
                $.ajax({
                      type: "POST",  
                      url: lclReportUserSpanURL,
                      data: formData,
                      processData: false,
                      contentType: false,
                      // dataType: "json",
                      success: function(response) {
                        // alert(response);
                      $("#tableData tr:gt(0)").remove();

                        var key = "NCZf9bMIdoWN5pCDaMjhFEKHt94VXiUT1673I8mNbVY=";
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        var pos = lclDecryptedStr.indexOf('{');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        // console.log(strImgSrc);
                        var lclJSON = JSON.parse(strImgSrc);

                      if(lclJSON == "10") {
                          alert("No Records Found");

                        } else {

                        $("#tdTotalVerified").text(lclJSON.totalVerified[0].total);
                        $("#tdTotalPending").text(lclJSON.totalPending[0].total);
                        $("#tdTotalRejected").text(lclJSON.totalRejected[0].total);

                      for(var i = 0; i < lclJSON.a.length; i++) {
                        if(lclJSON.a[i].us_status == 0) {
                            var lclStatus = "Verified";
                        } else if(lclJSON.a[i].us_status == 2) {
                            var lclStatus = "Pending";
                        } else {
                            var lclStatus = "Rejected";
                        }
                        // alert(response.a[i].us_id);
                        $("#mainDiv").show();
                        $("#mainDivAllUser").hide();
                        $("#tableData").append("<tr><td style='display: none;'>"+lclJSON.a[i].us_id+"</td><td>"+lclJSON.a[i].us_user_name+"</td><td>"+lclJSON.a[i].us_first_name+"</td><td>"+lclStatus+"</td><td>"+lclJSON.a[i].created_at+"</td><td style='display: none;'>"+lclJSON.a[i].us_user_email+"</td><td><button type='button' id='tab' onclick='getFirstColumnValueUser();' style='background-color: green; color: white;'>Preview</button></td> </tr>");
                      }
                       
                    }
                  }
              });
         }
      }