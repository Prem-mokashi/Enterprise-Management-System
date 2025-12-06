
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
  <title>COMPONENTS | TRACK MASTER</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}"  />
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

  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>

  <script type="text/javascript">

  $( document ).ready(function() {
           $( "#btn_add" ).click(function() {

                if( $('#txtProduct').val().trim().length <=0 ) {
                    alert("Please Enter Product Name.");
                    $('#txtProduct').focus();
                    return false;
                }

                if( $('#txtQTY').val().trim().length <=0 ) {
                    alert("Please Enter Quantity.");
                    $('#txtQTY').focus();
                    return false;
                } else if( $('#txtQTY').val() == "0"){
                          alert("Invalid Quantity");
                          $('#txtQTY').focus();
                          return false;
                }

                if( $('#txtVendor').val().trim().length <=0 ) {
                     alert("Please Enter Vendor Name.");
                    $('#txtVendor').focus();
                    return false;
                }

                if( $('#txtTraveller').val().trim().length <=0 ) {
                     alert("Please Enter Traveller Name.");
                    $('#txtTraveller').focus();
                    return false;
                }

                if( $('#txtOrderDate').val().trim().length <=0 ) {
                      alert("Please Enter Order Date.");
                     $('#txtOrderDate').focus();
                     return false;
                }

                if( $('#txtShippedDate').val().trim().length <=0 ) {
                    alert("Please Enter Shipped Date.");
                    $('#txtShippedDate').focus();
                    return false;
                }


                if( $('#txtWebsite').val().trim().length <=0 ) {
                    alert("Please Enter website Name.");
                    $('#txtWebsite').focus();
                    return false;
                }

                 if( $('#txtAmount').val().trim().length <=0 ) {
                     alert("Please Enter Amount in Rupees.");
                     $('#txtAmount').focus();
                     return false;
                }
             

                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            
            ajaxAction('edit');

          });

          $("#command-add").click(function() {

            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.to_id + "\" data-productname=\"" + row.to_product_name + "\" data-qty=\"" + row.to_qty + "\" data-vendor=\"" + row.to_vendor + "\" data-traveller=\"" + row.to_traveller + "\" data-orderdate=\"" + row.to_order_date + "\" data-shippeddate=\"" + row.to_shipped_date + "\" data-website=\"" + row.to_website + "\" data-amount=\"" + row.to_amount + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.to_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                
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

                          $.post('delete/post/track', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                          location.reload();
                          alert('Delete Successful:');
                    }
                });

             });
           var lclCount = 0;
           $("#txtBarcode").keydown(function(e) {
            // alert("Hi");
              if(e.keyCode == 13) {
                if ($('#txtCategory').val() == "") {
                  alert("Please Select Category.");
                  $('#txtCategory').focus();
                  $("#txtCategory").val('');
                  $("#txtBarcode").val('');
                  $("#selComponent").val('');
                  return false;
                }

                if ($('#selComponent').val() == "") {
                    alert("Please Select Component Name.");
                    $('#selComponent').focus();;
                    $("#txtBarcode").val('');
                    $("#selComponent").val('');
                    return false;
                }
                // $("#txtBarcode").val('');

                var lclCategory = $("#txtCategory").val();
                var lclComponent = $("#selComponent").val();
                var lclBarcode = $("#txtBarcode").val();

                var sl_no = ($('#tableComponent tr').length) - 1;
                sl_no++;
                lclCount++;
               
                var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "'>" +
                    sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                    lclCategory + "</td><td>" +
                    lclComponent + "</td><td>" +
                    lclBarcode + "</td></tr>";

                $("#tableComponent").append(markup);

                $("#txtCategory").val('');
                $("#selComponent").val('');
                $("#txtBarcode").val('');
              }
            });

           $("#txtCategory").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                // alert("Hi");

               var formData = new FormData();
               formData.append('txtCategory', $("#txtCategory").val());

               $.ajax({
                  url: "{{ url('/select/post/component') }}",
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
                    $("#component").empty();
                      for(var i = 0; i < lclJSON.length; i++) {
                        $('#component').append($('<option />').val(lclJSON[i].cl_component).html(lclJSON[i].cl_component));

                      }

                  }
                });
               });

          });

    function save() {
      $('#txtCategory1').val('');
      $('#selComponent1').val('');
      $('#txtBarcode1').val('');

        $("#tableComponent").children("tbody").children("tr").children("td:nth-child(3)").each(function () {
             // console.log("Vegetable Column Value: " + $(this).html());

            var lclCategory = $(this).html();

             if($('#txtCategory1').val() != "") {
                $('#txtCategory1').val($('#txtCategory1').val()+"<>"+lclCategory);
              } else {
                $('#txtCategory1').val(lclCategory);
              }
        });


        $("#tableComponent").children("tbody").children("tr").children("td:nth-child(4)").each(function () {
             // console.log("Vegetable Column Value: " + $(this).html());

            var lclComponent = $(this).html();

             if($('#selComponent1').val() != "") {
                $('#selComponent1').val($('#selComponent1').val()+"<>"+lclComponent);
              } else {
                $('#selComponent1').val(lclComponent);
              }
        });

        $("#tableComponent").children("tbody").children("tr").children("td:nth-child(5)").each(function () {
             // console.log("Vegetable Column Value: " + $(this).html());

            var lclBarcode = $(this).html();

             if($('#txtBarcode1').val() != "") {
                $('#txtBarcode1').val($('#txtBarcode1').val()+"<>"+lclBarcode);
              } else {
                $('#txtBarcode1').val(lclBarcode);
              }
        });
    }


    function ajaxAction(action) {

              if(action == "add") {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("productname", $("#txtProduct").val());
               formData.append("qty", $("#txtQTY").val());
               formData.append("vendor", $("#txtVendor").val());
               formData.append("traveller", $("#txtTraveller").val());
               formData.append("orderdate", $("#txtOrderDate").val());
               formData.append("shippeddate", $("#txtShippedDate").val());
               formData.append("website", $("#txtWebsite").val());
               formData.append("amount", $("#txtAmount").val());
               formData.append("txtCategory1", $("#txtCategory1").val());
               formData.append("selComponent1", $("#selComponent1").val());
               formData.append("txtBarcode1", $("#txtBarcode1").val());

               $.ajax({
                  url: "{{ url('/insert/post/track') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == "5") {
                        alert("Please select component from the Component list Otherwise enter new component in the Component Master");
                        $('#txtProduct').val('');
                        $('#txtProduct').focus();

                     } else {

                      alert("Data Saved Successfully. Thank You!!!");
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');
                        location.reload();

                     }

                  }
              });

             } else {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
               $.ajax({
                  url: "{{ url('/update/post/track') }}",
                  method: 'post',
                  data: {
                    
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
                      $('#edit_model').modal('hide');
                      location.reload();
                     
                  }
              });
             }
            }

      function refreshAdd() {
          $("#tableComponent tr:gt(0)").remove();
          $('#txtProduct').val('');
          $('#txtQTY').val('');
          $('#txtVendor').val('');
          $('#txtTraveller').val('');
          $('#txtShippedDate').val('');
          $('#txtWebsite').val('');
          $('#txtAmount').val('');
          $('#txtProduct').focus();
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
        Track Order
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Track Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Track Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <div class="pull-left" style="display: inline-block;">
                 <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>

                              <!-- <th data-column-id="sl_no" data-type="numeric">Sl No</th> -->
                              <th data-column-id="to_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;" >Id</th>
                              <th data-column-id="to_product_name">Product Name</th>
                              <th data-column-id="to_qty">Quantity</th>
                              <th data-column-id="to_vendor">Vendor</th>
                              <th data-column-id="to_traveller">Traveller</th>
                              <th data-column-id="to_order_date">Order Date</th>
                              <th data-column-id="to_shipped_date">Shipped Date</th>
                              <th data-column-id="to_website">Website</th>
                              <th data-column-id="to_amount">Amount</th>
                              <th data-column-id="created_at">Date and Time</th>
                             
                             <!-- <th data-column-id="commands" data-formatter="commands" data-sortable="false">Action</th> -->
                             
                            </tr>
                          </thead>
                            <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->to_id}}</td>
                                   <td>{{$details->to_product_name}}</td>
                                   <td>{{$details->to_qty}}</td>
                                   <td>{{$details->to_vendor}}</td>
                                   <td>{{$details->to_traveller}}</td>
                                   <td>{{$details->to_order_date}}</td>
                                   <td>{{$details->to_shipped_date}}</td>
                                   <td>{{$details->to_website}}</td>
                                   <td>{{$details->to_amount}}</td>
                                   <td>{{$details->created_at}}</td>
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

  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Order Details:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                    <input type="hidden" id="txtCategory1">
                    <input type="hidden" id="selComponent1">
                    <input type="hidden" id="txtBarcode1">

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Product:*</label>
                    <input type="text" class="form-control" id="txtProduct" name="txtProduct" list="product" autofocus="autofocus">
                    <datalist id="product">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cl_component }}">{{ $comp->cl_component }}</option>
                        @endforeach
                    </datalist>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Quantity:*</label>
                    <input type="text" class="form-control" id="txtQTY" name="txtQTY" onkeypress="return isNumber(event);">
                  </div>
                </div>
                
                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Vendor:*</label>
                    <input type="text" class="form-control" id="txtVendor" name="txtVendor" list="vendor">
                    <datalist id="vendor">
                        @foreach($lclVendorName as $vendor)
                          <option value="{{ $vendor->vm_name }}">{{ $vendor->vm_name }}</option>
                        @endforeach
                    </datalist>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Traveller:*</label>
                    <input type="text" class="form-control" id="txtTraveller" name="txtTraveller">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Order Date:*</label>
                    <input type="date" class="form-control" id="txtOrderDate" name="txtOrderDate">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Shipped Date:*</label>
                    <input type="date" class="form-control" id="txtShippedDate" name="txtShippedDate">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Website:</label>
                    <input type="text" class="form-control" id="txtWebsite" name="txtWebsite">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Amount:*</label>
                    <input type="text" class="form-control" id="txtAmount" name="txtAmount" onkeypress="return isNumber(event);">
                  </div>
                </div>
                <h5 style="color: red;">*  is compulsory</h5>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                      <label class="control-label">Category:*</label>
                      <input type="text" class="form-control" id="txtCategory" name="txtCategory" list="category">
                      <datalist id="category">
                          @foreach($lclCategory as $category)
                            <option value="{{ $category->cm_category }}">{{ $category->cm_category }}</option>
                          @endforeach
                      </datalist>
                    </div>

                    <div class="form-group col-sm-4">
                      <label class="control-label">Component:*</label>
                      <input type="text" class="form-control" id="selComponent" list="component">
                      <datalist id="component">
                          
                      </datalist>
                    </div>

                    <div class="form-group col-sm-4">
                      <label class="control-label">Barcode:*</label>
                      <input type="text" class="form-control" id="txtBarcode" name="txtBarcode">
                      
                    </div>
                  </div>
                </div>

                <table class="table" id="tableComponent">
                  <tr>
                    <th>Select</th>
                    <th>SlNo</th>
                    <th>Category</th>
                    <th>Component</th>
                    <th>Barcode</th>
                  </tr>
                </table>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_add" class="btn btn-primary" onclick="save();">Save</button>
                  </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
