
var numRows1 = 1;
$(document).ready(function() {
  // Pending
	$("#tdTotalPending").click(function() {
       // alert("Hello");

       		  var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selRegStatus", $("#selRegStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            var lclPendingURL = $("#getPending").attr('url');
            $("#txtRegStatus").val("2");

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: lclPendingURL,
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();
                 $("#divSchoolListOccupation tr:gt(0)").remove();

                        var key = lclAppKey;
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
                        // remove td cells on each click
                        $("#tableSchoolList tr:gt(0)").remove();
                        $("#divSchoolList").show();
                        $("#regStatus").text("Pending");
                      for(var i = 0; i < lclJSON.length; i++) {
                        // add new row
                        var j = i + 1;

                        if($("#selRegistration").val() == "1") {
                          $("#divShowStatus").show();
                          $("#divSchoolListOccupation").show();
                          if(lclJSON[i].creg_collage_name == null || lclJSON[i].creg_collage_name == "") {
                          $("#tableSchoolListOccupation").append("<tr><td>"+j+"</td><td><span onClick='getSchoolListOccupation()';><a href='#'>"+lclJSON[i].creg_working_details+"</a></span></td onClick='getSchoolListOccupation()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");

                        } else {
                          $("#divSchoolListOccupation").hide();

                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].creg_collage_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");

                        }
                        } else if($("#selRegistration").val() == "2") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].in_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "3") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].pro_stu_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "4") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].wreg_name_of_clg+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");

                        }
                      }
                
              }
          });
     });

    // Enquiry
    $("#tdTotalEnquiry").click(function() {
       // alert("Hello");

            var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selRegStatus", $("#selRegStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            var lclEnquiryURL = $("#getEnquiry").attr('url');
            $("#txtRegStatus").val("1");

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: lclEnquiryURL,
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();
                 $("#divSchoolListOccupation tr:gt(0)").remove();

                        var key = lclAppKey;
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
                        // remove td cells on each click
                        $("#divShowStatus").hide();

                        $("#tableSchoolList tr:gt(0)").remove();
                        $("#divShowStatus").show();
                        $("#divSchoolList").show();
                        $("#regStatus").text("Enquiry");
                        $("#divSchoolListOccupation").hide();
                      for(var i = 0; i < lclJSON.length; i++) {
                        // add new row
                        var j = i + 1;
                        if($("#selRegistration").val() == "1") {
                          $("#divSchoolListOccupation").show();

                        if(lclJSON[i].creg_collage_name == null || lclJSON[i].creg_collage_name == "") {
                          $("#tableSchoolListOccupation").append("<tr><td>"+j+"</td><td><span onClick='getSchoolListOccupation()';><a href='#'>"+lclJSON[i].creg_working_details+"</a></span></td onClick='getSchoolListOccupation()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");

                        } else{
                          $("#divSchoolListOccupation").hide();

                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].creg_collage_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        }
                        } else if($("#selRegistration").val() == "2") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].in_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "3") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].pro_stu_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "4") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].wreg_name_of_clg+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                          
                        }

                      }
                
              }
          });
     });

    // Paid
    $("#tdTotalPaid").click(function() {
       // alert("Hello");

            var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selRegStatus", $("#selRegStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            var lclPaidURL = $("#getPaid").attr('url');
            $("#txtRegStatus").val("3");

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: lclPaidURL,
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();
                 $("#divSchoolListOccupation tr:gt(0)").remove();

                        var key = lclAppKey;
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
                        // remove td cells on each click
                        $("#tableSchoolList tr:gt(0)").remove();
                        $("#divShowStatus").show();
                        $("#divSchoolList").show();
                        $("#regStatus").text("Paid");
                        $("#divSchoolListOccupation").hide();
                      for(var i = 0; i < lclJSON.length; i++) {
                        // add new row
                        var j = i + 1;
                        if($("#selRegistration").val() == "1") {
                          $("#divSchoolListOccupation").show();
                        if(lclJSON[i].creg_collage_name == null || lclJSON[i].creg_collage_name == "") {
                          $("#tableSchoolListOccupation").append("<tr><td>"+j+"</td><td><span onClick='getSchoolListOccupation()';><a href='#'>"+lclJSON[i].creg_working_details+"</a></span></td onClick='getSchoolListOccupation()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");

                        } else{
                          $("#divSchoolListOccupation").hide();

                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].creg_collage_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        }
                         
                        } else if($("#selRegistration").val() == "2") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].in_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "3") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].pro_stu_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "4") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].wreg_name_of_clg+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                          
                        }

                      }
                
              }
          });
     });

     // All
    $("#tdTotalAll").click(function() {
       // alert("Hello");

            var formData = new FormData();
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selRegStatus", $("#selRegStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            $("#txtRegStatus").val('');
            var lclAllURL = $("#getAll").attr('url');


              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

              $.ajax({
                type: "POST",  
                url: lclAllURL,
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableSchoolList1 tr:gt(0)").remove();
                 $("#divSchoolListOccupation tr:gt(0)").remove();

                        var key = lclAppKey;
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
                        // remove td cells on each click
                        $("#tableSchoolList tr:gt(0)").remove();
                        $("#divShowStatus").show();
                        $("#divSchoolList").show();
                        $("#regStatus").text("All");
                        $("#divSchoolListOccupation").hide();
                      for(var i = 0; i < lclJSON.length; i++) {
                        // add new row
                        var j = i + 1;
                        if($("#selRegistration").val() == "1") {
                        $("#divSchoolListOccupation").show();
                        // alert(lclJSON[i].creg_working_details);
                        if(lclJSON[i].creg_collage_name == null || lclJSON[i].creg_collage_name == "") {
                          $("#tableSchoolListOccupation").append("<tr><td>"+j+"</td><td><span onClick='getSchoolListOccupation()';><a href='#'>"+lclJSON[i].creg_working_details+"</a></span></td onClick='getSchoolListOccupation()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");

                        }
                          else{
                          $("#divSchoolListOccupation").hide();
                            
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].creg_collage_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        }
                        } else if($("#selRegistration").val() == "2") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].in_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "3") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].pro_stu_clg_name+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                        } else if($("#selRegistration").val() == "4") {
                          $("#tableSchoolList").append("<tr><td>"+j+"</td><td><span onClick='getSchoolList()';><a href='#'>"+lclJSON[i].wreg_name_of_clg+"</a></span></td onClick='getSchoolList()';><td><a href='#'><span class='label label-danger spanNumber'>"+lclJSON[i].total+"</span></a></td> </tr>");
                          
                        }

                      }
                
              }
          });
     });
});

function getSchoolListOccupation() {
    
    $("#tableSchoolListOccupation tr").click(function() {
            
        
            var currentRow = $(this).closest("tr");
            var lclSchoolName = currentRow.find("td:eq(1)").text();

            var formData = new FormData();
            formData.append("txtID", lclSchoolName);
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selRegStatus", $("#selRegStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            formData.append("txtRegStatus", $("#txtRegStatus").val());

            var lclSchoolDetailsOccupationURL = $("#getSchoolDetailsOccupation").attr('url');

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

                  $.ajax({
                    type: "POST",
                    url: lclSchoolDetailsOccupationURL,
                    data: formData,
                    processData: false,
                    contentType: false,
                    // dataType: "json",
                      success: function(response) {

                        var key = lclAppKey;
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

                        $("#mainDiv").hide();
                        $("#divSchoolList").hide();
                        $("#divSchoolListOccupation").hide();
                        $("#divSchoolDetails").show();
                        $("#tableCourseReg tr:gt(0)").remove();
                        $("#tableInternshipReg tr:gt(0)").remove();
                        $("#tableProjectReg tr:gt(0)").remove();
                        $("#tableWorkshopReg tr:gt(0)").remove();

                        $("#divCourseReg").hide();
                        $("#divInternshipReg").hide();
                        $("#divProjectReg").hide();
                        $("#divWorkshopReg").hide();
                        // alert(response);
                       for(var i = 0; i < lclJSON.length; i++) {

                        if($("#selRegistration").val() == "1") {
                        $("#divCourseReg").show();
                        
                          var j = i + 1;

                         if(lclJSON[i].creg_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].creg_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].creg_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableCourseReg").append("<tr><td style='display: none;'>"+lclJSON[i].creg_id+"</td><td>"+j+"</td><td>"+lclJSON[i].creg_reg_id+"</td><td>"+lclJSON[i].creg_student_fullname+"</td><td>"+lclJSON[i].creg_stu_email+"</td><td>"+lclJSON[i].creg_stu_phone_no+"</td><td>"+lclJSON[i].creg_course_name+"</td><td>"+lclJSON[i].creg_occupation+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getCourseStudentDetails()';>View</a></td></tr>");

                        } else if($("#selRegistration").val() == "2") {
                        $("#divInternshipReg").show();
                          var j = i + 1;

                         if(lclJSON[i].in_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].in_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].in_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableInternshipReg").append("<tr><td style='display: none;'>"+lclJSON[i].in_id+"</td><td>"+j+"</td><td>"+lclJSON[i].in_reg_id+"</td><td>"+lclJSON[i].in_student_fullname+"</td><td>"+lclJSON[i].in_stu_email+"</td><td>"+lclJSON[i].in_stu_phone_no+"</td><td>"+lclJSON[i].in_clg_name+"</td><td>"+lclJSON[i].in_reg_date+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getInterenshipStudentDetails()';>View</a></td></tr>");

                         
                       } else if($("#selRegistration").val() == "3") {
                        $("#divProjectReg").show();

                          var j = i + 1;

                         if(lclJSON[i].pro_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].pro_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].pro_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableProjectReg").append("<tr><td style='display: none;'>"+lclJSON[i].pro_id+"</td><td>"+j+"</td><td>"+lclJSON[i].pro_reg_id+"</td><td>"+lclJSON[i].pro_led_fullname+"</td><td>"+lclJSON[i].pro_led_email+"</td><td>"+lclJSON[i].pro_led_mobile_no+"</td><td>"+lclJSON[i].pro_stu_clg_name+"</td><td>"+lclJSON[i].pro_reg_date+"</td><td>"+lclJSON[i].pro_title+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getProjectStudentDetails()';>View</a></td></tr>");

                         
                       } else if($("#selRegistration").val() == "4") {
                        $("#divWorkshopReg").show();
                          var j = i + 1;

                         if(lclJSON[i].wreg_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].wreg_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].wreg_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableWorkshopReg").append("<tr><td style='display: none;'>"+lclJSON[i].wreg_id+"</td><td>"+j+"</td><td>"+lclJSON[i].wreg_reg_id+"</td><td>"+lclJSON[i].wreg_title+"</td><td>"+lclJSON[i].wreg_name_of_clg+"</td><td>"+lclJSON[i].wreg_clg_address+"</td><td>"+lclJSON[i].wreg_con_per_name+"</td><td>"+lclJSON[i].wreg_reg_date+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getWorkshopStudentDetails()';>View</a></td></tr>");

                         
                       }

                }

            }

        });

      });

  }

function getSchoolList() {
    
    $("#tableSchoolList tr").click(function() {
            
        
            var currentRow = $(this).closest("tr");
            var lclSchoolName = currentRow.find("td:eq(1)").text();
            // alert($("#txtRegStatus").val());

            var formData = new FormData();
            formData.append("txtID", lclSchoolName);
            formData.append("selRegistration", $("#selRegistration").val());
            formData.append("txtRegId", $("#txtRegId").val());
            formData.append("selRegStatus", $("#selRegStatus").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());
            formData.append("txtRegStatus", $("#txtRegStatus").val());

            var lclSchoolDetailsURL = $("#getSchoolDetails").attr('url');

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
              });

                  $.ajax({
                    type: "POST",
                    url: lclSchoolDetailsURL,
                    data: formData,
                    processData: false,
                    contentType: false,
                    // dataType: "json",
                      success: function(response) {

                        var key = lclAppKey;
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

                        $("#mainDiv").hide();
                        $("#divSchoolList").hide();
                        $("#divSchoolListOccupation").hide();
                        $("#divSchoolDetails").show();
                        $("#tableCourseReg tr:gt(0)").remove();
                        $("#tableInternshipReg tr:gt(0)").remove();
                        $("#tableProjectReg tr:gt(0)").remove();
                        $("#tableWorkshopReg tr:gt(0)").remove();

                        $("#divCourseReg").hide();
                        $("#divInternshipReg").hide();
                        $("#divProjectReg").hide();
                        $("#divWorkshopReg").hide();
                        // alert(response);
                       for(var i = 0; i < lclJSON.length; i++) {

                        if($("#selRegistration").val() == "1") {
                        $("#divCourseReg").show();
                        
                          var j = i + 1;

                         if(lclJSON[i].creg_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].creg_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].creg_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableCourseReg").append("<tr><td style='display: none;'>"+lclJSON[i].creg_id+"</td><td>"+j+"</td><td>"+lclJSON[i].creg_reg_id+"</td><td>"+lclJSON[i].creg_student_fullname+"</td><td>"+lclJSON[i].creg_stu_email+"</td><td>"+lclJSON[i].creg_stu_phone_no+"</td><td>"+lclJSON[i].creg_course_name+"</td><td>"+lclJSON[i].creg_occupation+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getCourseStudentDetails()';>View</a></td></tr>");

                        } else if($("#selRegistration").val() == "2") {
                        $("#divInternshipReg").show();

                          var j = i + 1;

                         if(lclJSON[i].in_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].in_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].in_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableInternshipReg").append("<tr><td style='display: none;'>"+lclJSON[i].in_id+"</td><td>"+j+"</td><td>"+lclJSON[i].in_reg_id+"</td><td>"+lclJSON[i].in_student_fullname+"</td><td>"+lclJSON[i].in_stu_email+"</td><td>"+lclJSON[i].in_stu_phone_no+"</td><td>"+lclJSON[i].in_clg_name+"</td><td>"+lclJSON[i].in_reg_date+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getInterenshipStudentDetails()';>View</a></td></tr>");

                         
                       } else if($("#selRegistration").val() == "3") {
                        $("#divProjectReg").show();

                          var j = i + 1;

                         if(lclJSON[i].pro_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].pro_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].pro_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableProjectReg").append("<tr><td style='display: none;'>"+lclJSON[i].pro_id+"</td><td>"+j+"</td><td>"+lclJSON[i].pro_reg_id+"</td><td>"+lclJSON[i].pro_led_fullname+"</td><td>"+lclJSON[i].pro_led_email+"</td><td>"+lclJSON[i].pro_led_mobile_no+"</td><td>"+lclJSON[i].pro_stu_clg_name+"</td><td>"+lclJSON[i].pro_reg_date+"</td><td>"+lclJSON[i].pro_title+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getProjectStudentDetails()';>View</a></td></tr>");

                         
                       } else if($("#selRegistration").val() == "4") {
                        $("#divWorkshopReg").show();
                          var j = i + 1;

                         if(lclJSON[i].wreg_reg_status == 2) {
                           var lclRegStatus = "Pending";
                         } else if(lclJSON[i].wreg_reg_status == 1) {
                           var lclRegStatus = "Enquiry";
                         } else if(lclJSON[i].wreg_reg_status == 3) {
                           var lclRegStatus = "Paid";
                         }
                          $("#tableWorkshopReg").append("<tr><td style='display: none;'>"+lclJSON[i].wreg_id+"</td><td>"+j+"</td><td>"+lclJSON[i].wreg_reg_id+"</td><td>"+lclJSON[i].wreg_title+"</td><td>"+lclJSON[i].wreg_name_of_clg+"</td><td>"+lclJSON[i].wreg_clg_address+"</td><td>"+lclJSON[i].wreg_con_per_name+"</td><td>"+lclJSON[i].wreg_reg_date+"</td><td><span>"+lclRegStatus+"</td><td><a href='#'><button type='button' id='btn_view' onClick='getWorkshopStudentDetails()';>View</a></td></tr>");

                         
                       }

                }

            }

        });

      });

  }

  

   function getCourseStudentDetails() {

        $("#tableCourseReg tr").click(function() {

                var currentRow = $(this).closest("tr");
                var lclStudentID = currentRow.find("td:eq(0)").text();
                // alert(lclStudentID);
                var formData = new FormData();

                formData.append("inputVal", lclStudentID);
                formData.append("selRegistration", $("#selRegistration").val());
                formData.append("txtRegId", $("#txtRegId").val());
                formData.append("selRegStatus", $("#selRegStatus").val());
                formData.append("txtFromDate", $("#txtFromDate").val());
                formData.append("txtToDate", $("#txtToDate").val());

                var lclCourseDataURL = $("#getCourseData").attr('url');

                      $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });

                        $.ajax({
                            url: lclCourseDataURL,
                            method: 'POST',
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
                              lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                              var pos = lclDecryptedStr.indexOf("[");
                              var strLen = lclDecryptedStr.length - 2;
                              var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);

                             for(var i = 0; i < lclObj.length; i++) {
                                $("#course_id").val(lclObj[i].creg_id);
                                $('#CimagePath1').val(lclObj[i].creg_stu_photo);
                                $("#txtCFullName1").val(lclObj[i].creg_student_fullname);
                                $("#txtCEmail1").val(lclObj[i].creg_stu_email);
                                $("#txtCMobile1").val(lclObj[i].creg_stu_phone_no);
                                $("#selOccupation1").val(lclObj[i].creg_occupation);
                                $("#proId1").val(lclObj[i].creg_course_name);
                                $("#txtCDuration1").val(lclObj[i].creg_duration);
                                $("#txtCRegDate1").val(lclObj[i].creg_reg_date);
                                $("#txtCUniqueId1").val(lclObj[i].creg_reg_id);
                                $("#selCollage1").val(lclObj[i].creg_collage_name);
                                $("#selDepartment1").val(lclObj[i].creg_department);
                                $("#selSem1").val(lclObj[i].creg_semester);
                                $("#txtWorkDetails1").val(lclObj[i].creg_working_details);
                                $("#txtArea1").val(lclObj[i].creg_area);
                                $('#proId1').val(lclObj[i].creg_course_name);
                                if($("#selOccupation1").val() == "Student"){
                                  $("#div-student1").show();
                                  $("#div-working1").hide();
                                  $("#selCollage1").val(lclObj[i].creg_collage_name);
                                  $("#selDepartment1").val(lclObj[i].creg_department);
                                  $("#selSem1").val(lclObj[i].creg_semester);
                                } else {
                                  $("#div-student1").hide();
                                  $("#div-working1").show();
                                  $("#txtWorkDetails1").val(lclObj[i].creg_working_details);
                                }
                                $("#txtCity1").val(lclObj[i].creg_city);
                                $("#txtPinCode1").val(lclObj[i].creg_pincode);
                                $("#txtState1").val(lclObj[i].creg_state);
                                $("#txtCountry1").val(lclObj[i].creg_country);
                                $("#txtPerArea1").val(lclObj[i].creg_per_area);
                                $("#txtPerCity1").val(lclObj[i].creg_per_city);
                                $("#txtPerPinCode1").val(lclObj[i].creg_per_pincode);
                                $("#txtPerState1").val(lclObj[i].creg_per_state);
                                $("#txtPerCountry1").val(lclObj[i].creg_per_country);

                                var lclCourse = $('#proId1').val();
                                var array = lclCourse.split(",");

                                $.each(array,function(i) {
                                  // alert(array[i]);
                                  $("input[type=checkbox][value='"+array[i]+"']").prop('checked',true);
                                });

                                if(lclObj[i].creg_reg_status == 2) {
                                   var lclRegStatus = "Pending";
                                 } else if(lclObj[i].creg_reg_status == 1) {
                                   var lclRegStatus = "Enquiry";
                                 } else if(lclObj[i].creg_reg_status == 3) {
                                   var lclRegStatus = "Paid";
                                 }
                                $("#selRegStatus1").val(lclObj[i].creg_reg_status);
                                $("#txtCTotalFees1").val(lclObj[i].creg_total_fees);
                                $("#txtCEPaidFees1").val(lclObj[i].creg_fees_paid);
                                $("#txtCBalance1").val(lclObj[i].creg_fees_bal);
                                document.getElementById("CimgBioData1").src = lclObj[i].creg_stu_photo;


                              }
                           }
   
                        });
          $("#edit_course_model").modal('show');
    });

  }


     function getInterenshipStudentDetails() {

        $("#tableInternshipReg tr").click(function() {

                var currentRow = $(this).closest("tr");
                var lclStudentID = currentRow.find("td:eq(0)").text();
                // alert(lclStudentID);
                var formData = new FormData();

                formData.append("inputVal", lclStudentID);
                formData.append("selRegistration", $("#selRegistration").val());
                formData.append("txtRegId", $("#txtRegId").val());
                formData.append("selRegStatus", $("#selRegStatus").val());
                formData.append("txtFromDate", $("#txtFromDate").val());
                formData.append("txtToDate", $("#txtToDate").val());

                var lclInternshipDataURL = $("#getInternshipData").attr('url');

                      $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });

                        $.ajax({
                            url: lclInternshipDataURL,
                            method: 'POST',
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
                              lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                              var pos = lclDecryptedStr.indexOf("[");
                              var strLen = lclDecryptedStr.length - 2;
                              var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);

                             for(var i = 0; i < lclObj.length; i++) {
                                $("#txtIImage2").val('');
                                $("#internship_id").val(lclObj[i].in_id);
                                $('#IimagePath1').val(lclObj[i].in_stu_photo);
                                $("#txtIFullName2").val(lclObj[i].in_student_fullname);
                                $("#txtIEmail2").val(lclObj[i].in_stu_email);
                                $("#txtIMobile2").val(lclObj[i].in_stu_phone_no);
                                $("#txtIDuration2").val(lclObj[i].in_duration);
                                $("#txtIRegDate2").val(lclObj[i].in_reg_date);
                                $("#txtIUniqueId2").val(lclObj[i].in_reg_id);
                                $("#selField2").val(lclObj[i].in_field_name);
                                $("#txtIntPlan2").val(lclObj[i].in_internship_plan);
                                $("#selCollage2").val(lclObj[i].in_clg_name);
                                $("#txtArea2").val(lclObj[i].in_area);
                                $("#txtCity2").val(lclObj[i].in_city);
                                $("#txtPinCode2").val(lclObj[i].in_pincode);
                                $("#txtState2").val(lclObj[i].in_state);
                                $("#txtCountry2").val(lclObj[i].in_country);
                                $("#txtPerArea2").val(lclObj[i].in_per_area);
                                $("#txtPerCity2").val(lclObj[i].in_per_city);
                                $("#txtPerPinCode2").val(lclObj[i].in_per_pincode);
                                $("#txtPerState2").val(lclObj[i].in_per_state);
                                $("#txtPerCountry2").val(lclObj[i].in_per_country);

                                if(lclObj[i].in_reg_status == 2) {
                                   var lclRegStatus = "Pending";
                                 } else if(lclObj[i].in_reg_status == 1) {
                                   var lclRegStatus = "Enquiry";
                                 } else if(lclObj[i].in_reg_status == 3) {
                                   var lclRegStatus = "Paid";
                                 }
                                $("#selRegStatus2").val(lclObj[i].in_reg_status);
                                $("#txtITotalFees2").val(lclObj[i].in_total_fees);
                                $("#txtIEPaidFees2").val(lclObj[i].in_fees_paid);
                                $("#txtIBalance2").val(lclObj[i].in_fees_bal);
                               
                                document.getElementById("IimgBioData1").src = lclObj[i].in_stu_photo;


                              }
                           }
   
                        });
          $("#edit_int_model").modal('show');
    });

  }

  function getProjectStudentDetails() {

                $("#tableProjectReg tr").click(function() {

                var currentRow = $(this).closest("tr");
                var lclStudentID = currentRow.find("td:eq(0)").text();
                // alert(lclStudentID);
                var formData = new FormData();

                    formData.append("inputVal", lclStudentID);
                    var lclProjectDataURL = $("#getProjectData").attr('url');
                      $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: lclProjectDataURL,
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
                              lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                              var pos = lclDecryptedStr.indexOf("[");
                              var strLen = lclDecryptedStr.length - 2;
                              var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);

                             for(var i = 0; i < lclObj.length; i++) {
                                $("#txtLedImage3").val('');
                                $("#project_id").val(lclObj[i].pro_id);
                                $('#LedimagePath1').val(lclObj[i].pro_led_photo);
                                $("#txtLedFullname3").val(lclObj[i].pro_led_fullname);
                                $("#txtLedEmail3").val(lclObj[i].pro_led_email);
                                $("#txtLedMobile3").val(lclObj[i].pro_led_mobile_no);
                                $("#selCollage3").val(lclObj[i].pro_stu_clg_name);
                                $("#selDepartment3").val(lclObj[i].pro_stu_department_name);
                                $("#selSem3").val(lclObj[i].pro_stud_sem);
                                $("#txtProTitle3").val(lclObj[i].pro_title);
                                $("#txtProRegDate3").val(lclObj[i].pro_reg_date);
                                $("#txtPUniqueId3").val(lclObj[i].pro_reg_id);
                                
                                $("#tableasso1").empty();
                                 if(lclObj[i].pro_asso_fullname1 != "") {
                                  // alert(lclObj[i].pro_asso_photo1);

                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname1);
                                    
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email1);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i].pro_asso_mobile_no1);
                                    document.getElementById("AssimgBioData11").src = lclObj[i].pro_asso_photo1;

                                    $("#txtImageURL11").val(lclObj[i].pro_asso_photo1);
                                    numRows1++;

                                }
                                // alert(lclObj[i].pro_asso_fullname2);
                                if(lclObj[i].pro_asso_fullname2 != "") {
                                  // alert(j);

                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname2);
                                    
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email2);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i]. pro_asso_mobile_no2);
                                    document.getElementById("AssimgBioData12").src = lclObj[i].pro_asso_photo2;
                                    $("#txtImageURL12").val(lclObj[i].pro_asso_photo2);
                                    numRows1++;

                                }

                                if(lclObj[i].pro_asso_fullname3 != "") {
                                  // alert(j);

                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname3);
                                    
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email3);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i]. pro_asso_mobile_no3);
                                    document.getElementById("AssimgBioData13").src = lclObj[i].pro_asso_photo3;
                                    $("#txtImageURL13").val(lclObj[i].pro_asso_photo3);
                                    numRows1++;

                                }

                                if(lclObj[i].pro_asso_fullname4 != "") {
                                  // alert(j);

                                  $('#tableasso1').append('<tbody><tr><td id="tdValue" style="display: none;">'+numRows1+'</td><td><label>Full Name:*</label><input type="text" class="form-control" id="txtAssoFullname1'+numRows1+'" onkeypress="return isAlpha(event);"></td><td><label>Email:*</label><input type="text" class="form-control" id="txtAssoEmail1'+numRows1+'"></td><td><label>Mobile No:*</label><input type="text" class="form-control" id="txtAssoMobile1'+numRows1+'" onkeypress="return isNumber(event);" maxlength="10"></td><td><label></label><i class="fa fa-minus-circle fa-lg icon_remove" aria-hidden="true"  onclick=delUploadBioData("AssimgBioData1'+numRows1+'")></i><input type="file" name="txtAssImage1'+numRows1+'" id="txtAssImage1'+numRows1+'" onchange=encodeImageFileAsURL1(this,"AssimgBioData1'+numRows1+'");  class="hidden"><img src="uploaded-images/img/no_image.png" id="AssimgBioData1'+numRows1+'"  height="150" width="150" class="border-grey upload"><input type="button" name="btnBioData'+numRows1+'" id="AssimgBioData1'+numRows1+'" onclick=openUpload("txtAssImage1'+numRows1+'") class="btn-upload" value="Upload"><input type="hidden"  id="AssimagePath1'+numRows1+'"></td></tr></tbody>');
                                    
                                    $("#txtAssoFullname1"+numRows1).val(lclObj[i].pro_asso_fullname4);
                                    
                                    $("#txtAssoEmail1"+numRows1).val(lclObj[i].pro_asso_email4);
                                    $("#txtAssoMobile1"+numRows1).val(lclObj[i]. pro_asso_mobile_no4);
                                    document.getElementById("AssimgBioData14").src = lclObj[i].pro_asso_photo4;
                                    $("#txtImageURL14").val(lclObj[i].pro_asso_photo4);
                                    numRows1++;

                                }

                                if(lclObj[i].pro_reg_status == 2) {
                                   var lclRegStatus = "Pending";
                                 } else if(lclObj[i].pro_reg_status == 1) {
                                   var lclRegStatus = "Enquiry";
                                 } else if(lclObj[i].pro_reg_status == 3) {
                                   var lclRegStatus = "Paid";
                                 }

                                $("#selRegStatus3").val(lclObj[i].pro_reg_status);
                                $("#txtPTotalFees3").val(lclObj[i].pro_total_fees);
                                $("#txtPEPaidFees3").val(lclObj[i].pro_fees_paid);
                                $("#txtPBalance3").val(lclObj[i].pro_fees_bal);
                                document.getElementById("LimgBioData1").src = lclObj[i].pro_led_photo;


                              }
                           }
   
                        });

              $("#edit_pro_model").modal('show');
        });

      }


  function getWorkshopStudentDetails() {

                $("#tableWorkshopReg tr").click(function() {

                var currentRow = $(this).closest("tr");
                var lclStudentID = currentRow.find("td:eq(0)").text();
                // alert(lclStudentID);
                var formData = new FormData();

                    formData.append("inputVal", lclStudentID);
                    var lclWorkshopDataURL = $("#getWorkshopData").attr('url');
                      $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                      });
                        $.ajax({
                            url: lclWorkshopDataURL,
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
                              lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                              var pos = lclDecryptedStr.indexOf("[");
                              var strLen = lclDecryptedStr.length - 2;
                              var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                              // console.log(strImgSrc);
                              var lclObj = JSON.parse(strImgSrc);

                             for(var i = 0; i < lclObj.length; i++) {
                                $("#Workshop_id").val(lclObj[i].wreg_id);
                                $("#txtWsTitle4").val(lclObj[i].wreg_title);
                                $("#selWClgName4").val(lclObj[i].wreg_name_of_clg);
                                $("#txtWClgAddress4").val(lclObj[i].wreg_clg_address);
                                $("#txtConPerName4").val(lclObj[i].wreg_con_per_name);
                                $("#txtConEmail4").val(lclObj[i].wreg_con_email);
                                $("#txtConMobile4").val(lclObj[i].wreg_con_mobile_no);
                                $("#txtWStartDate4").val(lclObj[i].wreg_start_date);
                                $("#txtWEndDate4").val(lclObj[i].wreg_end_date);
                                $("#txtWStudent4").val(lclObj[i].wreg_no_of_student);
                                $("#txtWRegDate4").val(lclObj[i].wreg_reg_date);
                                $("#txtWUniqueId4").val(lclObj[i].wreg_reg_id);
                                $("#txtWClgAddress4").val(lclObj[i].wreg_clg_address);
                                $("#txtWDays4").val(lclObj[i].wreg_hrs_or_day);

                                if(lclObj[i].wreg_reg_status == 2) {
                                   var lclRegStatus = "Pending";
                                 } else if(lclObj[i].wreg_reg_status == 1) {
                                   var lclRegStatus = "Enquiry";
                                 } else if(lclObj[i].wreg_reg_status == 3) {
                                   var lclRegStatus = "Paid";
                                 }

                                $("#selRegStatus4").val(lclObj[i].wreg_reg_status);
                                $("#txtWTotalFees4").val(lclObj[i].wreg_total_fees);
                                $("#txtWEPaidFees4").val(lclObj[i].wreg_fees_paid);
                                $("#txtWBalance4").val(lclObj[i].wreg_fees_bal);
                                // document.getElementById("imgBioData2").src = lclObj[i].er_photo;


                              }
                           }
   
                        });

              $("#edit_workshop_model").modal('show');
        });

      }



