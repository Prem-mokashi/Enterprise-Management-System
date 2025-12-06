<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title> BILL-LARAVEL | PRODUCT MASTER</title>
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

    <script type="text/javascript">

         $(document).ready(function() {

          $("#command-product").click(function() {   
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#command-stock").click(function() {
            refreshAdd1();
            $('#add_stock').modal('show');

          });

          $("#btn_add").click(function() {

            if($("#selProductName").val() == '') {
                alert("Please Enter Product Name.");
                $("#selProductName").focus();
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

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.pd_id + "\" data-pd_product_name=\"" + row.pd_product_name + "\" data-pd_hsn_sac=\"" + row.pd_hsn_sac + "\" data-pd_qty=\"" + row.pd_qty + "\" data-pd_sqft_sqmt=\"" + row.pd_sqft_sqmt + "\" data-pd_rate=\"" + row.pd_rate + "\" data-pd_gst=\"" + row.pd_gst + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.pd_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#selProductName1').val($(this).data("pd_product_name"));
                 $('#txtHSN1').val($(this).data("pd_hsn_sac"));
                 $('#txtSqFt1').val($(this).data("pd_sqft_sqmt"));
                 $('#selGST1').val($(this).data("pd_gst"));
                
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

                          $.post('delete/post/product_master', {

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
               formData.append("txtHSN", $("#txtHSN").val());
               formData.append("txtSqFt", $("#txtSqFt").val());
               formData.append("selGST", $("#selGST").val());

               $.ajax({
                  url: "{{ url('/insert/post/product_master') }}",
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
               formData.append("txtHSN1", $("#txtHSN1").val());
               formData.append("txtSqFt1", $("#txtSqFt1").val());
               formData.append("selGST1", $("#selGST1").val());
               formData.append("txtAddQTY1", $("#txtAddQTY1").val());
               formData.append("txtRemoveQTY1", $("#txtRemoveQTY1").val());
               formData.append("id", $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/product_master') }}",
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
            
          function refreshAdd() {

              $('#selProductName').val('');
              $('#txtHSN').val('');
              $('#txtQTY').val('');
              $('#txtSqFt').val('');
              $('#txtRate').val('');
              $('#selGST').val('');
              $('#selProductName').focus();
          }

          function refreshAdd1() {

              $('#selProductNameStock').val('');
              $('#txtHSNStock').val('');
              $('#txtQTYStock').val('');
              $('#txtSqFtStock').val('');
              $('#txtRateStock').val('');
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
                      <button type="button" class="btn btn-xs btn-primary" id="command-product" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add Product</button>&emsp;
                      <button type="button" class="btn btn-xs btn-primary" id="command-stock" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add Stock</button>
                    </div>
                  
                        <!-- <div id="tag_container"> -->
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                   <th data-column-id="sl_no">sl no</th>
                                   <th data-column-id="pd_id" data-order="desc" data-type="numeric" data-visible="false" data-identifier="true">id</th>
                                   <th data-column-id="pd_product_name">Name</th>
                                   <th data-column-id="pd_hsn_sac">HSN/SAC</th>
                                   <th data-column-id="pd_qty">QTY</th>
                                   <th data-column-id="pd_sqft_sqmt">Sq Ft</th>
                                   <th data-column-id="pd_gst">GST</th>
                                  
                                    <th data-column-id="actions" data-formatter="actions" data-sortable="false">Actions</th>
                                   
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->pd_id}}</td>
                                   <td>{{$details->pd_product_name}}</td>
                                   <td>{{$details->pd_hsn_sac}}</td>
                                   <td>{{$details->pd_qty}}</td>
                                   <td>{{$details->pd_sqft_sqmt}}</td>
                                   <td>{{$details->pd_gst}}</td>
                                   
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
<div id="add_stock" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Stock:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_stock">
                <input type="hidden" value="stock" name="action" id="action">

                <div class="form-group">
                  <label class="control-label">Product Name:*</label>
                  <!-- <input type="text" id="selProductNameStock" list="product" class="form-control"> -->
                  <select class="form-control" id="selProductNameStock">
                        <option value="">Select Product</option>
                        @foreach($lclProduct as $product)
                          <option value="{{$product->pd_product_name}}">{{$product->pd_product_name}}</option>
                        @endforeach
                  </select>
                </div>

                <div class="form-group">
                  <label>Quantity:</label>
                  <input type="text" name="txtQTYStock" id="txtQTYStock" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_stock" class="btn btn-primary">Update Stock</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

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


                <div class="form-group">
                  <label class="control-label">Product Name:*</label>
                  <input type="text" class="form-control" id="selProductName" name="selProductName" title="Enter Name of the Product" list="component" onkeypress="return RestrictCommaSemicolon(event);">
                </div>

                <div class="form-group">
                  <label>HSN:</label>
                  <input type="text" name="txtHSN" id="txtHSN" class="form-control" onkeypress="return RestrictCommaSemicolon(event);">
                </div>

                <div class="form-group">
                  <label>Sqft/Sqmt:</label>
                  <input type="text" name="txtSqFt" id="txtSqFt" class="form-control" onkeypress="return isNumber(event);">
                </div>


                <div class="form-group">
                  <label>GST:</label>
                  <input type="text" id="selGST" list="gst" title="GST Value" class="form-control">
                    <datalist id="gst">
                    @foreach($lclGST as $gst)
                      <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                    @endforeach
                    </datalist>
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
              <div class="row">
                <div class="form-group col-sm-12">
                  <label class="control-label">Product Name:*</label>
                  <input type="text" class="form-control" id="selProductName1" name="selProductName1" title="Enter Name of the Product" list="component" autofocus>  
                </div>

                <div class="form-group col-sm-12">
                  <label>HSN:</label>
                  <input type="text" name="txtHSN1" id="txtHSN1" class="form-control" onkeypress="return RestrictCommaSemicolon(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Add Quantity:</label>
                  <input type="text" name="txtAddQTY1" id="txtAddQTY1" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>Remove Quantity:</label>
                  <input type="text" name="txtRemoveQTY1" id="txtRemoveQTY1" class="form-control" onkeypress="return isNumber(event);">
                </div>


                <div class="form-group col-sm-6">
                  <label>Sqft/Sqmt:</label>
                  <input type="text" name="txtSqFt1" id="txtSqFt1" class="form-control" onkeypress="return isNumber(event);">
                </div>

                <div class="form-group col-sm-6">
                  <label>GST:</label>
                  <input type="text" id="selGST1" list="gst" title="GST Value" class="form-control">
                    <datalist id="gst">
                    @foreach($lclGST as $gst)
                      <option value="{{ $gst->gst_name }}">{{ $gst->gst_name }}</option>
                    @endforeach
                    </datalist>
                </div>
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

</body>
</html>