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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.pd_id + "\" data-pd_product_name=\"" + row.pd_product_name + "\" data-pd_hsn_sac=\"" + row.pd_hsn_sac + "\" data-pd_qty=\"" + row.pd_qty + "\" data-pd_sqft_sqmt=\"" + row.pd_sqft_sqmt + "\" data-pd_rate=\"" + row.pd_rate + "\"><span class=\"fa fa-pencil\"></span></button> " + 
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

</body>
</html>