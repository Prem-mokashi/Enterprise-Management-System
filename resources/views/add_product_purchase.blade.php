<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title> BILL-LARAVEL | ADD PRODUCT</title>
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
    <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ URL::asset('/js/appKey.js')}}"></script>
    <script src="{{ URL::asset('/js/base64.js')}}"></script>
    <script src="{{ URL::asset('/js/aes.js')}}"></script>

    <script type="text/javascript">

         $(document).ready(function() {

          $("#command-product").click(function() {   
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#btn_add").click(function() {

            if($("#selProductName").val() == '') {
                alert("Please Enter Product Name.");
                $("#selProductName").focus();
                return false;
            }

            if($("#txtMRP").val() == '') {
                alert("Please Enter Product Quantity.");
                $("#txtMRP").focus();
                return false;
            }

            if($("#txtOfferPrice").val() == '') {
                alert("Please Enter Rate per Product.");
                $("#txtOfferPrice").focus();
                return false;
            }

            if($("#selGST").val() == '') {
                alert("Please Select GST.");
                $("#selGST").focus();
                return false;
            }

            if($("#txtQTY").val() == '') {
                alert("Please Enter Sub Quantity.");
                $("#txtQTY").focus();
                return false;
            }

            $("#btn_add").prop("disabled", true);

            ajaxActionAdd('add');
          });

          $("#btn_stock").click(function() {

            if($("#selProductNameStock").val() == '') {
                alert("Please Select Product Name.");
                $("#selProductNameStock").focus();
                return false;
            }

            if($("#txtQTYStock").val() == '') {
                alert("Please Enter Quantity.");
                $("#txtQTYStock").focus();
                return false;
            }
            ajaxActionStock();
          });

          $("#btn_consume").click(function() {
            if($("#txtDesc").val() == '') {
                alert("Please Enter Description.");
                $("#txtDesc").focus();
                return false;
            }

            ajaxConsumeProduct();
          })

          $("#btn_edit").click(function() {

            if($("#selProductName1").val() == ''){
                alert("Please Select Product Name OR Enter New Product Name.");
                $("#selProductName1").focus();
                return false;
            }

            if(($("#txtAddQTY1").val() == '') && ($("#txtRemoveQTY1").val() == '')) {
                alert("Please Enter Quantity.");
                $("#txtAddQTY1").focus();
                return false;
            }
      
            ajaxActionUpdate('edit');

          });

          $("#selProductName").change(function() {
               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append('selProductName', $("#selProductName").val());
               // var getProductDetails= $("#getProductDetails").attr('url');


               $.ajax({
                  url: "{{ url('/get_product_details/post/add_product_purchase') }}",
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
                    var lclObj = JSON.parse(strImgSrc);
                      for(var i = 0; i < lclObj.length; i++) {

                          $('#selGST').val(lclObj[i].pd_gst);
                          $('#txtQTY').val(lclObj[i].pd_qty);
                      }

                  }
                });
               });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.mp_id + "\" data-mp_product_name=\"" + row.mp_product_name + "\" data-mp_qty=\"" + row.mp_qty + "\" data-mp_barcode=\"" + row.mp_barcode + "\" data-mp_mrp=\"" + row.mp_mrp + "\" data-mp_offer_price=\"" + row.mp_offer_price + "\" data-mp_gst=\"" + row.mp_gst + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.mp_id + "\"><span class=\"fa fa-trash-o\"></span></button>" + "<button type=\"button\" class=\"btn btn-xs btn-default command-consume\" data-id=\"" + row.mp_id + "\" data-mp_product_name=\"" + row.mp_product_name + "\" data-mp_qty=\"" + row.mp_qty + "\" data-mp_barcode=\"" + row.mp_barcode + "\" data-mp_mrp=\"" + row.mp_mrp + "\" data-mp_offer_price=\"" + row.mp_offer_price + "\" data-mp_gst=\"" + row.mp_gst + "\"><span class=\"fa fa-random\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#selProductName1').val($(this).data("mp_product_name"));
                 $('#txtMRP1').val($(this).data("mp_mrp"));
                 $('#txtBarcode1').val($(this).data("mp_barcode"));
                 $('#txtOfferPrice1').val($(this).data("mp_offer_price"));
                 $('#txtQTY1').val($(this).data("mp_qty"));
                 $('#selGST1').val($(this).data("mp_gst"));
                
                 $('#edit_model').modal('show');

               });

               $(this).find(".command-consume").click(function (e) {

                 $('#consume_id').val($(this).data("id"));
                 $('#selProductName2').val($(this).data("mp_product_name"));
                 $('#txtMRP2').val($(this).data("mp_mrp"));
                 $('#txtBarcode2').val($(this).data("mp_barcode"));
                 $('#txtOfferPrice2').val($(this).data("mp_offer_price"));
                 $('#txtQTY2').val($(this).data("mp_qty"));
                 $('#selGST2').val($(this).data("mp_gst"));
                
                 $('#consume_model').modal('show');

               });

              $(".command-delete").click(function() {

                var lclConfirm = confirm('Are you sure, you want to delete?');
    
                    if(lclConfirm) {
                        $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          }
                        });

                          $.post('delete/post/add_product_purchase', {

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
             });
          });


          function ajaxActionAdd(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("selProductName", $("#selProductName").val());
               formData.append("txtBarcode", $("#txtBarcode").val());
               formData.append("txtMRP", $("#txtMRP").val());
               formData.append("txtOfferPrice", $("#txtOfferPrice").val());
               formData.append("selGST", $("#selGST").val());
               formData.append("txtQTY", $("#txtQTY").val());

               $.ajax({
                  url: "{{ url('/insert/post/add_product_purchase') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else {
                        alert("Product already Exist.");
                        $("#btn_add").prop("disabled", false);
                        $("#selProductName").focus();
                     }

                  }
              });

             }

        function ajaxActionUpdate(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("selProductName1", $("#selProductName1").val());
               formData.append("txtBarcode1", $("#txtBarcode1").val());
               formData.append("txtMRP1", $("#txtMRP1").val());
               formData.append("txtOfferPrice1", $("#txtOfferPrice1").val());
               formData.append("selGST1", $("#selGST1").val());
               formData.append("txtQTY1", $("#txtQTY1").val());
               formData.append("id", $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/add_product_purchase') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product Updated successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response == "20") {
                        alert("Removing Quantity More than the Available Quantity...");
                        $("#txtRemoveQTY").focus();
                        return false;
                      } else {

                        alert("Product Details Updated Successfully");
                        location.reload();
                        $('#'+action+'_model').modal('hide');
                        $("#dataRecord").bootgrid('reload');
                      }

                  }
              });

             }

          function ajaxActionStock(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("selProductNameStock", $("#selProductNameStock").val());
               formData.append("txtQTYStock", $("#txtQTYStock").val());

               $.ajax({
                  url: "{{ url('/update_stock/post/product_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product Stock Updated successfully");
                        $("#btn_add").prop("disabled", false);
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     }

                  }
              });

             } 
  
            function ajaxConsumeProduct(action) {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               formData.append("selProductName2", $("#selProductName2").val());
               formData.append("selGST2", $("#selGST2").val());
               formData.append("txtQTY2", $("#txtQTY2").val());
               formData.append("txtMRP2", $("#txtMRP2").val());
               formData.append("txtOfferPrice2", $("#txtOfferPrice2").val());
               formData.append("txtBarcode2", $("#txtBarcode2").val());
               formData.append("txtDesc", $("#txtDesc").val());

               $.ajax({
                  url: "{{ url('/consume_product/post/add_product_purchase') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product Consume successfully");
                        $("#btn_add").prop("disabled", false);
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     }

                  }
              });

             }             
          function refreshAdd() {

              $('#selProductName').val('');
              $('#txtHSN').val('');
              $('#txtQTY').val('');
              $('#txtSqFt').val('');
              $('#txtOfferPrice').val('');
              $('#selProductName').focus();
          }

          function refreshAdd1() {

              $('#selProductNameStock').val('');
              $('#txtHSNStock').val('');
              $('#txtQTYStock').val('');
              $('#txtSqFtStock').val('');
              $('#txtOfferPriceStock').val('');
              $('#selProductNameStock').focus();
          }

      </script>

</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
    @include('layouts.nav_url')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Product</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Product Master</h3>
            </div>
              <!-- /.box-header -->
              <div class="box-body">
                  
                    <div class="pull-left" style="display: inline-block;">
                      <button type="button" class="btn btn-xs btn-primary" id="command-product" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add Product</button>
                    </div>
                  
                        <!-- <div id="tag_container"> -->
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                   <th data-column-id="sl_no">sl no</th>
                                   <th data-column-id="mp_id" data-order="desc" data-type="numeric" data-visible="false" data-identifier="true">id</th>
                                   <th data-column-id="mp_product_name">Name</th>
                                   <th data-column-id="mp_barcode">Barcode</th>
                                   <th data-column-id="mp_qty">QTY</th>
                                   <th data-column-id="mp_mrp">Rate</th>
                                   <th data-column-id="mp_gst" data-visible="false">GST</th>
                                   <th data-column-id="mp_offer_price">Offer Price</th>
                                  
                                    <th data-column-id="actions" data-formatter="actions" data-sortable="false">Actions</th>
                                   
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->mp_id}}</td>
                                   <td>{{$details->mp_product_name}}</td>
                                   <td>{{$details->mp_barcode}}</td>
                                   <td>{{$details->mp_qty}}</td>
                                   <td>{{$details->mp_mrp}}</td>
                                   <td>{{$details->mp_gst}}</td>
                                   <td>{{$details->mp_offer_price}}</td>
                                   
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                            

                </div>
  
            </div>
            <!-- /.box-body 
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
    </div>
      <!-- /.row -->
  </section>
    <!-- /.content -->
</div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Product:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                <input type="hidden" value="add" name="action" id="action">


                <div class="form-group col-sm-6">
                  <label class="control-label">Product Name:*</label>
                  <select class="form-control" id="selProductName">
                      <option value="">Select Product</option>
                      @foreach($lclProduct as $product)
                        <option value="{{$product->pd_product_name}}">{{$product->pd_product_name}}</option>
                      @endforeach
                  </select>
                </div>

                <div class="form-group col-sm-6">
                  <label>GST Rate(%):*</label>
                  <input type="text" id="selGST" list="gst" title="GST Value" class="form-control">
                    <datalist id="gst">
                    @foreach($lclGST as $gst)
                      <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                    @endforeach
                    </datalist>
                </div>

                <div class="form-group col-sm-6">
                  <label>Quantity:*</label>
                  <input type="text" name="txtQTY" id="txtQTY" class="form-control">
                </div>

                <div class="form-group col-sm-6">
                  <label>MRP:*</label>
                  <input type="text" name="txtMRP" id="txtMRP" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Offer Price:*</label>
                  <input type="text" name="txtOfferPrice" id="txtOfferPrice" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Barcode:</label>
                  <textarea name="txtBarcode" id="txtBarcode" class="form-control"></textarea>
                </div>

                <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>



<div id="edit_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Product:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  <input type="hidden" value="edit" name="action" id="action">
                  <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group col-sm-6">
                  <label class="control-label">Product Name:*</label>
                  <select class="form-control" id="selProductName1">
                      <option value="">Select Product</option>
                      @foreach($lclProduct as $product)
                        <option value="{{$product->pd_product_name}}">{{$product->pd_product_name}}</option>
                      @endforeach
                  </select>
                </div>

                 <div class="form-group col-sm-6">
                  <label>GST Rate(%):*</label>
                  <input type="text" id="selGST1" list="gst" title="GST Value" class="form-control">
                    <datalist id="gst">
                    @foreach($lclGST as $gst)
                      <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                    @endforeach
                    </datalist>
                </div>

                <div class="form-group col-sm-6">
                  <label>Quantity:*</label>
                  <input type="text" name="txtQTY1" id="txtQTY1" class="form-control">
                </div>

                <div class="form-group col-sm-6">
                  <label>MRP:*</label>
                  <input type="text" name="txtMRP1" id="txtMRP1" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Offer Price:*</label>
                  <input type="text" name="txtOfferPrice1" id="txtOfferPrice1" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Barcode:</label>
                  <textarea name="txtBarcode1" id="txtBarcode1" class="form-control"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_edit" class="btn btn-primary">Update</button>
                </div>
              </form>
          </div>
      </div>
   </div>
</div>


<div id="consume_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Consume Product:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  <input type="hidden" value="edit" name="action" id="action">
                  <input type="hidden" value="0" name="consume_id" id="consume_id">

                  <div class="form-group col-sm-6">
                  <label class="control-label">Product Name:*</label>
                  <select class="form-control" id="selProductName2">
                      <option value="">Select Product</option>
                      @foreach($lclProduct as $product)
                        <option value="{{$product->pd_product_name}}">{{$product->pd_product_name}}</option>
                      @endforeach
                  </select>
                </div>

                 <div class="form-group col-sm-6">
                  <label>GST Rate(%):*</label>
                  <input type="text" id="selGST2" list="gst" title="GST Value" class="form-control">
                    <datalist id="gst">
                    @foreach($lclGST as $gst)
                      <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                    @endforeach
                    </datalist>
                </div>

                <div class="form-group col-sm-6">
                  <label>Quantity:*</label>
                  <input type="text" name="txtQTY2" id="txtQTY2" class="form-control">
                </div>

                <div class="form-group col-sm-6">
                  <label>MRP:*</label>
                  <input type="text" name="txtMRP2" id="txtMRP2" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Offer Price:*</label>
                  <input type="text" name="txtOfferPrice2" id="txtOfferPrice2" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Barcode:</label>
                  <textarea name="txtBarcode2" id="txtBarcode2" class="form-control"></textarea>
                </div>

                 <div class="form-group col-sm-12">
                  <label>Description:</label>
                  <textarea name="txtDesc" id="txtDesc" class="form-control"></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_consume" class="btn btn-primary">Consume</button>
                </div>
              </form>
          </div>
      </div>
   </div>
</div>
</body>
</html>
