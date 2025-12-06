
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <!--
    ====================================
      Designed By : Infy SKY Team
      Author      : Santosh Yadav
    ====================================
  -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title> ASSET | ASSET DETAILS</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">
 
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ URL::asset('/css/theme.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/common.css') }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>

  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>

  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>

  <script src="{{ URL::asset('/js/appKey.js')}}"></script>
  <script src="{{ URL::asset('/js/base64.js')}}"></script>
  <script src="{{ URL::asset('/js/aes.js')}}"></script>
  

<script>
     $(document).ready(function() {

          $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
          });

          $("#btn_add").click(function() {

              if($("#txtDesc").val() == "") {
                 alert("Please Enter Description");
                 $("#txtDesc").focus();
                 return false;
              }

              if($("#selModel").val() == "") {
                 alert("Please Select Model");
                 $("#selModel").focus();
                 return false;
              }

              if($("#txtManufacturer").val() == "") {
                 alert("Please Enter Manufacturer");
                 $("#txtManufacturer").focus();
                 return false;
              }

              if($("#selDepartment").val() == "") {
                 alert("Please Select Department");
                 $("#selDepartment").focus();
                 return false;
              }

              if($("#txtEmpName").val() == "") {
                 alert("Please Enter Employee Name");
                 $("#txtEmpName").focus();
                 return false;
              }

              if($("#txtDateAquisition").val() == "") {
                 alert("Please Select Aquisition Date");
                 $("#txtDateAquisition").focus();
                 return false;
              }

              if($("#txtCost").val() == "") {
                 alert("Please Enter Cost");
                 $("#txtCost").focus();
                 return false;
              }

              if($("#selCategory").val() == "") {
                 alert("Please Select Category");
                 $("#selCategory").focus();
                 return false;
              }

              if($("#selCommodity").val() == "") {
                 alert("Please Select Commodity ");
                 $("#selCommodity").focus();
                 return false;
              }

              if($("#txtFundSource").val() == "") {
                 alert("Please Enter Fund Source ");
                 $("#txtFundSource").focus();
                 return false;
              }

              if($("#txtLifeSpanAsset").val() == "") {
                 alert("Please Enter Life Span of Asset");
                 $("#txtLifeSpanAsset").focus();
                 return false;
              }

              if($("#txtSalvageCost").val() == "") {
                 alert("Please Enter Salvage Cost of Asset");
                 $("#txtSalvageCost").focus();
                 return false;
              }

              var rowCount = $('#assetTable tr').length;
              var rowCount = rowCount - 1;

              if(rowCount == 0) {
                alert("Please Add Some Assets in Table");
                $("#txtAssetTagNo").focus();
                return false;
              }

              $("#btn_add").prop("disabled", true);
              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

              if($("#txtDesc1").val() == "") {
                 alert("Please Enter Description");
                 $("#txtDesc1").focus();
                 return false;
              }

              if($("#selModel1").val() == "") {
                 alert("Please Select Model");
                 $("#selModel1").focus();
                 return false;
              }

              if($("#txtManufacturer1").val() == "") {
                 alert("Please Enter Manufacturer");
                 $("#txtManufacturer1").focus();
                 return false;
              }

              if($("#selDepartment1").val() == "") {
                 alert("Please Select Department");
                 $("#selDepartment1").focus();
                 return false;
              }

              if($("#txtEmpName1").val() == "") {
                 alert("Please Enter Employee Name");
                 $("#txtEmpName1").focus();
                 return false;
              }

              if($("#txtDateAquisition1").val() == "") {
                 alert("Please Select Aquisition Date");
                 $("#txtDateAquisition1").focus();
                 return false;
              }

              if($("#txtCost1").val() == "") {
                 alert("Please Enter Cost");
                 $("#txtCost1").focus();
                 return false;
              }

              if($("#selCategory1").val() == "") {
                 alert("Please Select Category");
                 $("#selCategory1").focus();
                 return false;
              }

              if($("#selCommodity1").val() == "") {
                 alert("Please Select Commodity ");
                 $("#selCommodity1").focus();
                 return false;
              }

              if($("#txtFundSource1").val() == "") {
                 alert("Please Enter Fund Source ");
                 $("#txtFundSource1").focus();
                 return false;
              }

              if($("#txtLifeSpanAsset1").val() == "") {
                 alert("Please Enter Life Span of Asset");
                 $("#txtLifeSpanAsset1").focus();
                 return false;
              }

              if($("#txtSalvageCost1").val() == "") {
                 alert("Please Enter Salvage Cost of Asset");
                 $("#txtSalvageCost1").focus();
                 return false;
              }

              if($("#txtAssetTagNo1").val() == "") {
                 alert("Please Enter Asset Tag Number ");
                 $("#txtAssetTagNo1").focus();
                 return false;
              }

            $("#btn_edit").prop("disabled", true);
            ajaxAction('edit');

          });

          $("#btn_Excel_upload").click(function() {

              if( $('#file').val().trim().length <=0 ){
                alert("Please Select File.");
                $('#file').focus();
                return false;
              }

              if( $('#file').val().trim().length <=0 ){
                alert("Please Select File.");
                $('#file').focus();
                return false;
              }
              

            });

          $("#command-add").click(function() {
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#txtAdd").click(function() {
            tableAdd();
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.as_id + "\" data-as_desc=\"" + row.as_desc + "\" data-as_model=\"" + row.as_model + "\" data-as_manufacture=\"" + row.as_manufacture + "\" data-as_department=\"" + row.as_department + "\" data-as_employee_name=\"" + row.as_employee_name + "\" data-as_date_of_aquisition=\"" + row.as_date_of_aquisition + "\" data-as_original_cost=\"" + row.as_original_cost + "\" data-as_category=\"" + row.as_category + "\" data-as_commodity=\"" + row.as_commodity + "\" data-as_fund_source=\"" + row.as_fund_source + "\" data-as_life_span=\"" + row.as_life_span + "\" data-as_salvage_cost=\"" + row.as_salvage_cost + "\" data-as_asset_tag=\"" + row.as_asset_tag + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.as_id + "\"><span class=\"fa fa-trash-o\"></span></button>" + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-view\" data-row-id=\"" + row.as_id + "\" data-as_desc=\"" + row.as_desc + "\"><span class=\"fa fa-eye\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtDesc1').val($(this).data("as_desc"));
                 $('#selModel1').val($(this).data("as_model"));
                 $('#txtManufacturer1').val($(this).data("as_manufacture"));
                 $('#selDepartment1').val($(this).data("as_department"));
                 $('#txtEmpName1').val($(this).data("as_employee_name"));
                 $('#txtDateAquisition1').val($(this).data("as_date_of_aquisition"));
                 $('#txtCost1').val($(this).data("as_original_cost"));
                 $('#selCategory1').val($(this).data("as_category"));
                 $('#selCommodity1').val($(this).data("as_commodity"));
                 $('#txtFundSource1').val($(this).data("as_fund_source"));
                 $('#txtLifeSpanAsset1').val($(this).data("as_life_span"));
                 $('#txtSalvageCost1').val($(this).data("as_salvage_cost"));
                 $('#txtAssetTagNo1').val($(this).data("as_asset_tag"));
                 $('#edit_model').modal('show');

               });

               $(".command-delete").click(function() {
                  var lclConfirm = confirm('Are you sure, you want to delete?');
    
                    if(lclConfirm) {
                        $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('delete/post/asset_details', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
                        location.reload();
                    }
                });

                $(".command-view").click(function() {
                   // alert($(this).data("as_desc"));
                   $("#txtViewDesc").html($(this).data("as_desc"));
                   $('#view_model').modal('show');
                });

           // $(".delete-row").click(function() {
           // // alert("yes");
           //  $("table tbody").find('input[name="record"]').each(function() {

           //      if ($(this).is(":checked")) {

           //          var lclTotal = $('input[name="record"]:checked').length;
           //              if(lclTotal < 2) {

           //                  // ******adjustment of sl_no ************

           //                  var $tr = $(this).closest("tr");
           //                  $tr.nextAll().find('td:nth-child(2)').text(function(i, text) {
           //                      return parseFloat($.trim(text)) - 1;
           //                  });
           //                  $tr.remove();
           //                  } else {
           //                      alert("Please select one checkbox at a time:");
           //                      return false;
           //                  }

           //              }

           //      });

           //  });

           $('.delete-row').on("click", function(event){
                $("tr").has('#chkBox:checked').remove()
            });

            $("#selCategory").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selCategory', $("#selCategory").val());

               $.ajax({
                  url: "{{ url('/select_category/post/asset_details') }}",
                  method: 'post',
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
                    $("#selCommodity").val('');
                    $("#commodity").empty();
                    // $('#commodity').append($('<option />').val("").html("Select Commodity"));
                      for(var i = 0; i < lclJSON.length; i++) {
                        $('#commodity').append($('<option />').val(lclJSON[i].cd_commodity_name).html(lclJSON[i].cd_commodity_name));
                      }

                  }
                });
               });

            $("#selCategory1").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selCategory', $("#selCategory1").val());

               $.ajax({
                  url: "{{ url('/select_category/post/asset_details') }}",
                  method: 'post',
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
                    $("#selCommodity1").val('');
                    $("#commodity1").empty();
                    // $('#commodity').append($('<option />').val("").html("Select Commodity"));
                      for(var i = 0; i < lclJSON.length; i++) {
                        $('#commodity1').append($('<option />').val(lclJSON[i].cd_commodity_name).html(lclJSON[i].cd_commodity_name));
                      }

                  }
                });
               });

            $("#selDepartment").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selDepartment', $("#selDepartment").val());

               $.ajax({
                  url: "{{ url('/select_employee/post/transfer_asset') }}",
                  method: 'post',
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
                    $("#employee").empty();
                    $("#txtEmpName").val('');
                    // $('#employee').append($('<option />').val("").html("Select Employee"));
                      for(var i = 0; i < lclJSON.length; i++) {
                        $('#employee').append($('<option />').val(lclJSON[i].email).html(lclJSON[i].email));
                      }

                  }
                });
               });

            $("#selDepartment1").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selDepartment', $("#selDepartment1").val());

               $.ajax({
                  url: "{{ url('/select_employee/post/transfer_asset') }}",
                  method: 'post',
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
                    $("#employee1").empty();
                    $("#txtEmpName1").val('');
                    // $('#selEmployee1').append($('<option />').val("").html("Select Employee"));
                      for(var i = 0; i < lclJSON.length; i++) {
                        $('#employee1').append($('<option />').val(lclJSON[i].email).html(lclJSON[i].email));
                      }

                  }
                });
               });

          $(".edit-row").click(function() {

            $("table tbody").find('input[name="record"]').each(function() {

                if ($(this).is(":checked")) {
                    
                        var lclTotal = $('input[name="record"]:checked').length;
                        if(lclTotal < 2) {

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

          $("#txtAssetTagNo").keydown(function(e) {

              if(e.keyCode == 13) {
                tableAdd();
              }
            });

        });

      });


    function ajaxAction(action) {

              if(action == "add") {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append('txtDesc', $("#txtDesc").val());
               formData.append('selModel', $("#selModel").val());
               formData.append('txtManufacturer', $("#txtManufacturer").val());
               formData.append('selDepartment', $("#selDepartment").val());
               formData.append('txtEmpName', $("#txtEmpName").val());
               formData.append('txtDateAquisition', $("#txtDateAquisition").val());
               formData.append('txtCost', $("#txtCost").val());
               formData.append('txtLifeSpanAsset', $("#txtLifeSpanAsset").val());
               formData.append('txtSalvageCost', $("#txtSalvageCost").val());
               formData.append('selCategory', $("#selCategory").val());
               formData.append('selCommodity', $("#selCommodity").val());
               formData.append('txtFundSource', $("#txtFundSource").val());
               formData.append('txtAssetTagNo2', $("#txtAssetTagNo2").val());

               $.ajax({
                  url: "{{ url('/insert/post/asset_details') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Asset saved successfully");
                        location.reload();
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Department already Present, Please try different one");
                        $("#btn_add").prop("disabled", false);
                     }

                  }
              });

             } else {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append('txtDesc1', $("#txtDesc1").val());
              formData.append('selModel1', $("#selModel1").val());
              formData.append('txtManufacturer1', $("#txtManufacturer1").val());
              formData.append('selDepartment1', $("#selDepartment1").val());
              formData.append('txtEmpName1', $("#txtEmpName1").val());
              formData.append('txtDateAquisition1', $("#txtDateAquisition1").val());
              formData.append('txtCost1', $("#txtCost1").val());
              formData.append('txtLifeSpanAsset1', $("#txtLifeSpanAsset1").val());
              formData.append('txtSalvageCost1', $("#txtSalvageCost1").val());
              formData.append('selCategory1', $("#selCategory1").val());
              formData.append('selCommodity1', $("#selCommodity1").val());
              formData.append('txtFundSource1', $("#txtFundSource1").val());
              formData.append('txtAssetTagNo1', $("#txtAssetTagNo1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/asset_details') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Asset Updated successfully");
                      location.reload();
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

        var lclCount = 0;
        function tableAdd() {

          if($("#txtDesc").val() == "") {
             alert("Please Enter Description");
             $("#txtDesc").focus();
             return false;
          }

          if($("#selModel").val() == "") {
             alert("Please Select Model");
             $("#selModel").focus();
             return false;
          }

          if($("#txtManufacturer").val() == "") {
             alert("Please Enter Manufacturer");
             $("#txtManufacturer").focus();
             return false;
          }

          if($("#selDepartment").val() == "") {
             alert("Please Select Department");
             $("#selDepartment").focus();
             return false;
          }

          if($("#txtEmpName").val() == "") {
             alert("Please Enter Employee Name");
             $("#txtEmpName").focus();
             return false;
          }

          if($("#txtDateAquisition").val() == "") {
             alert("Please Select Aquisition Date");
             $("#txtDateAquisition").focus();
             return false;
          }

          if($("#txtCost").val() == "") {
             alert("Please Enter Cost");
             $("#txtCost").focus();
             return false;
          }

          if($("#selCategory").val() == "") {
             alert("Please Select Category");
             $("#selCategory").focus();
             return false;
          }

          if($("#selCommodity").val() == "") {
             alert("Please Select Commodity ");
             $("#selCommodity").focus();
             return false;
          }

          if($("#txtFundSource").val() == "") {
             alert("Please Enter Fund Source ");
             $("#txtFundSource").focus();
             return false;
          }

          if($("#txtLifeSpanAsset").val() == "") {
             alert("Please Enter Life Span of Asset");
             $("#txtLifeSpanAsset").focus();
             return false;
          }

          if($("#txtSalvageCost").val() == "") {
             alert("Please Enter Salvage Cost");
             $("#txtSalvageCost").focus();
             return false;
          }

          if($("#txtAssetTagNo").val() == "") {
             alert("Please Enter Asset Tag");
             $("#txtAssetTagNo").focus();
             return false;
          }

          var lclAssetTag = $("#txtAssetTagNo").val();
          var sl_no = ($('#assetTable tr').length);
          // alert(lclAssetTag);

          $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

          var formData = new FormData();
          formData.append('txtAssetTagNo', $("#txtAssetTagNo").val());

              $.ajax({
                  url: "{{ url('/check_barcode/post/asset_details') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    if(response == "1") {
                      alert("Asset already Present.");
                    } else {

                      var sl_no = ($('#assetTable tr').length);
                      
                      // $("#assetTable").children("tbody").children("tr").children("td:nth-child(3)").each(function () {
                        // var lclAssetTagTable = "";
                          // lclAssetTagTable = $(this).html();
                          // console.log(typeof lclAssetTag);
                          // console.log(typeof lclAssetTagTable);

                          // if(String(lclAssetTag) != String(lclAssetTagTable)) {
                            var markup = "<tr><td><input type='checkbox' name='record' id='chkBox'></td><td id = 'slno-" + sl_no + "''>" +
                            sl_no + "</td><td style='width: 10em; word-wrap: break-word;' id='tdCell'>" +
                            lclAssetTag + "</td></tr>";

                            $("#assetTable").append(markup);
                          // }
                          
                      // });

                      // if(sl_no == 1) {
                      //     var markup = "<tr><td><input type='checkbox' name='record' id='chkBox'></td><td id = 'slno-" + sl_no + "''>" +
                      //     sl_no + "</td><td style='width: 10em; word-wrap: break-word;' id='tdCell'>" +
                      //     lclAssetTag + "</td></tr>";
                      //     $("#assetTable").append(markup);
                      // }

                        $("#txtAssetTagNo").val('');
                        $("#txtAssetTagNo").focus();
                      }
                    }

              });

          
        }

        function save() {
        
          $('#txtAssetTagNo2').val('');

          $("#assetTable").children("tbody").children("tr").children("td:nth-child(3)").each(function () {

              var lclAssetTag = $(this).html();

               if($('#txtAssetTagNo2').val() != "") {
                  $('#txtAssetTagNo2').val($('#txtAssetTagNo2').val()+"<>"+lclAssetTag);
                } else {
                  $('#txtAssetTagNo2').val(lclAssetTag);
                }
          });
        }

        function refreshAdd() {
          $("#txtDesc").val('');
          $("#selModel").val('');
          $("#txtManufacturer").val('');
          $("#selDepartment").val('');
          $("#txtEmpName").val('');
          $("#txtDateAquisition").val('');
          $("#txtCost").val('');
          $("#selCategory").val('');
          $("#selCommodity").val('');
          $("#txtFundSource").val('');
          $("#txtLifeSpanAsset").val('');
          $("#txtSalvageCost").val('');
          $("#txtAssetTagNo").val('');
          $("#assetTable tr:gt(0)").remove();
        }


</script>
</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
    @include('layouts.nav_url')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        ASSET Details
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">ASSET Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">ASSET Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <div class="pull-left" style="display: inline-block;">
                  <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button>

                </div>

                          <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data" onsubmit="return(fileUploadValidate());">
                              {{ csrf_field() }}
                              <br>
                              <div class="row">
                                <div class="col-sm-12">
                                  <div class="col-sm-4">
                                    <br>
                                    <input type="file" name="file" id="file" class="form-control" onchange="fileCheckType(this);">
                                  </div>

                                  <div class="col-sm-4">
                                    <br>
                                    <button type="submit" class="btn btn-success" id="btn_Excel_upload">Upload File</button>
                                  </div>
                                </div>
                              </div>
                          </form>
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="sl_no">sl no</th>
                              <th data-column-id="as_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">id</th>
                              <th data-column-id="as_desc" data-visible="false">Description</th>
                              <th data-column-id="as_model">Model</th>
                              <th data-column-id="as_manufacture">Manufacturer</th>
                              <th data-column-id="as_department">Department</th>
                              <th data-column-id="as_employee_name">Employee Name</th>
                              <th data-column-id="as_date_of_aquisition">Date of Aquisition</th>
                              <th data-column-id="as_original_cost">Cost</th>
                              <th data-column-id="as_category">Category</th>
                              <th data-column-id="as_commodity">Commodity</th>
                              <th data-column-id="as_fund_source">Fund Source</th>
                              <th data-column-id="as_life_span">Life Span</th>
                              <th data-column-id="as_salvage_cost">Salvage Cost</th>
                              <th data-column-id="as_asset_tag">Asset Tag</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>

                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->as_id}}</td>
                                   <td>{{$details->as_desc}}</td>
                                   <td>{{$details->as_model}}</td>
                                   <td>{{$details->as_manufacture}}</td>
                                   <td>{{$details->as_department}}</td>
                                   <td>{{$details->as_employee_name}}</td>
                                   <td>{{$details->as_date_of_aquisition}}</td>
                                   <td>{{$details->as_original_cost}}</td>
                                   <td>{{$details->as_category}}</td>
                                   <td>{{$details->as_commodity}}</td>
                                   <td>{{$details->as_fund_source}}</td>
                                   <td>{{$details->as_life_span}}</td>
                                   <td>{{$details->as_salvage_cost}}</td>
                                   <td>{{$details->as_asset_tag}}</td>
                                </tr>
                                @endforeach
                        </tbody>    
                   </table>

                 </div>

               </div>
 
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Asset Details:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">
                  <input type="hidden" id="txtAssetTagNo2">

                  <div class="row">
                    <div class="col-sm-12">
                      <div class="col-sm-6">
                        <div class="form-group col-sm-12">
                          <label for="name" class="control-label">Asset Description: *</label>
                          <textarea type="text" class="form-control" id="txtDesc" autofocus="autofocus"></textarea>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Model: *</label>
                          <input type="text" id="selModel" list="model" class="form-control">
                          <datalist id="model">
                                @foreach($lclModel as $model) 
                                <option value="{{ $model->md_model}}">{{ $model->md_model }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Manufacturer: *</label>
                          <input type="text" id="txtManufacturer" list="manufacture" class="form-control">
                          <datalist id="manufacture">
                                @foreach($lclManufacture as $manufacture) 
                                <option value="{{ $manufacture->as_manufacture}}">{{ $manufacture->as_manufacture }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Department: *</label>
                          <input type="text" id="selDepartment" list="department" class="form-control">
                          <datalist id="department">
                                @foreach($lclDepartment as $department) 
                                <option value="{{ $department->dp_department}}">{{ $department->dp_department }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Employee Name: *</label>
                          <input type="text" id="txtEmpName" list="employee" class="form-control" onkeypress="return isAlpha(event);">
                          <datalist id="employee"> 

                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Date of Aquisition: *</label>
                          <input type="date" id="txtDateAquisition" class="form-control">
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Original Cost: *</label>
                          <input type="text" id="txtCost" class="form-control" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Category: *</label>
                          <input type="text" id="selCategory" list="category" class="form-control">
                          <datalist id="category">
                                @foreach($lclCategory as $category) 
                                <option value="{{ $category->cm_category}}">{{ $category->cm_category }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Commodity: *</label>
                          <input type="text" id="selCommodity" list="commodity" class="form-control">
                          <datalist id="commodity">
                              
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Fund Source *</label>
                          <input type="text" id="txtFundSource" list="fundsource" class="form-control">
                          <datalist id="fundsource">
                                @foreach($lclFundSource as $fundsource) 
                                <option value="{{ $fundsource->fs_source}}">{{ $fundsource->fs_source }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-6">
                          <label>Life Span of Asset*</label>
                          <input type="text" id="txtLifeSpanAsset" class="form-control" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group col-sm-6">
                          <label>Salvage Cost (Scrap Cost)*</label>
                          <input type="text" id="txtSalvageCost" class="form-control" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group col-sm-6">
                          <label>Asset Tag No *</label>
                          <input type="text" id="txtAssetTagNo" class="form-control">
                        </div>

                        <!-- <div class="form-group col-sm-6">
                          <input type="button" id="txtAdd" value="ADD +" class="btn btn-danger form-control" style="position: relative; top: 25px;">
                        </div> -->

                      </div>

                      <div class="col-sm-6 table-responsive formFieldWrap" style="overflow:auto; max-height:355px;">
                        <table id="assetTable" class="table">
                          <tr>
                            <th>Select</th>
                            <th>Sl No</th>
                            <th>Asset Tag Number</th>
                          </tr>
                        </table>

                      </div>
                        &emsp;&emsp;<input type="button" class="delete-row" value="delete">
                  </div>
                </div>

                  <h5 style="color: red;">* is compulsory</h5>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_add" class="btn btn-primary" onclick="save();">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Asset Details:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                  <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group col-sm-12">
                          <label for="name" class="control-label">Asset Description: *</label>
                          <textarea type="text" class="form-control" id="txtDesc1" autofocus="autofocus"></textarea>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Model: *</label>
                          <input type="text" id="selModel1" list="model" class="form-control">
                          <datalist id="model">
                                @foreach($lclModel as $model) 
                                <option value="{{ $model->md_model}}">{{ $model->md_model }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Manufacturer: *</label>
                          <input type="text" id="txtManufacturer1" list="manufacture" class="form-control">
                          <datalist id="manufacture">
                                @foreach($lclManufacture as $manufacture) 
                                <option value="{{ $manufacture->as_manufacture}}">{{ $manufacture->as_manufacture }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Department: *</label>
                          <input type="text" id="selDepartment1" list="department" class="form-control">
                          <datalist id="department">
                                @foreach($lclDepartment as $department) 
                                <option value="{{ $department->dp_department}}">{{ $department->dp_department }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Employee Name: *</label>
                          <input type="text" id="txtEmpName1" list="employee1" class="form-control">
                          <datalist id="employee1"> 

                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Date of Aquisition: *</label>
                          <input type="date" id="txtDateAquisition1" class="form-control">
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Original Cost: *</label>
                          <input type="text" id="txtCost1" class="form-control" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Category: *</label>
                          <input type="text" id="selCategory1" list="category" class="form-control">
                          <datalist id="category">
                                @foreach($lclCategory as $category) 
                                <option value="{{ $category->cm_category}}">{{ $category->cm_category }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Commodity: *</label>
                          <input type="text" id="selCommodity1" list="commodity1" class="form-control">
                          <datalist id="commodity1">
                                
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Fund Source *</label>
                          <input type="text" id="txtFundSource1" list="fundsource" class="form-control">
                          <datalist id="fundsource">
                                @foreach($lclFundSource as $fundsource) 
                                <option value="{{ $fundsource->fs_source}}">{{ $fundsource->fs_source }}
                                  @endforeach
                                </option>
                          </datalist>
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Life Span of Asset*</label>
                          <input type="text" id="txtLifeSpanAsset1" class="form-control" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Salvage Cost (Scrap Cost)*</label>
                          <input type="text" id="txtSalvageCost1" class="form-control" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group col-sm-4">
                          <label>Asset Tag No *</label>
                          <input type="text" id="txtAssetTagNo1" class="form-control">
                        </div>

                        <!-- <div class="form-group col-sm-6">
                          <input type="button" id="txtAdd" value="ADD +" class="btn btn-danger form-control" style="position: relative; top: 25px;">
                        </div> -->

                      </div>

                  </div>
                  
                  <h5 style="color: red;">* is compulsory</h5>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit" class="btn btn-primary">Update</button>
                  </div>
              </form>
          </div>
      </div>
   </div>
</div>

<div id="view_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Description:</h4>
            </div>
            <div class="modal-body">
                  
                  <div class="form-group">
                    <div id="txtViewDesc">
                    </div>
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                  </div>
          </div>
      </div>
   </div>
</div>

</body>
</html>
