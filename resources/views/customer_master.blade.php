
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
  <title>COMPONENTS | CUSTOMER MASTER</title>
  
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

  <script type="text/javascript">

  $( document ).ready(function() {
      $( "#btn_add" ).click(function() {

              if( $('#txtDate').val().trim().length <= 0 ) {
                  alert("Please Select Date.");
                  $('#txtDate').focus();
                  return false;
              }

              // if( $('#txtControllerSerialNo').val().trim().length <= 0 ) {
              //     alert("Please Enter Controller Serial No.");
              //     $('#txtControllerSerialNo').focus();
              //     return false;
              // }

              if( $('#txtCusName').val().trim().length <= 0 ) {
                  alert("Please Enter Customer Name.");
                  $('#txtCusName').focus();
                  return false;
              }

              if( $('#txtProductName').val().trim().length <= 0 ) {
                  alert("Please Enter Product Name.");
                  $('#txtProductName').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().trim().length <= 0 ) {
                  alert("Please Enter Mobile No.");
                  $('#txtMobileNo').focus();
                  return false;
              } else if($('#txtMobileNo') .val().trim().length < 10){
                  alert("Please Enter 10 digits of Mobile No");
                  $('#txtMobileNo').focus();
                  return false;

              }

              if ($('#txtGST').val().trim().length > 0 && $('#txtGST').val().trim().length < 15) {
                  alert("Please Enter 15 digits of GSTIN No. or Leave Blank:");
                  $('#txtGST').focus();
                  return false;
              }

              if( $('#txtBillNo').val().trim().length <= 0 ) {
                  alert("Please Enter Bill No.");
                  $('#txtBillNo').focus();
                  return false;
              }

              if( $('#txtAddress').val().trim().length <= 0 ) {
                  alert("Please Enter Address.");
                  $('#txtAddress').focus();
                  return false;
              }

              if( $('#txtPassword').val().trim().length <= 0 ) {
                  alert("Please Enter WiFi-Password.");
                  $('#txtPassword').focus();
                  return false;
              }

              if( $('#txtCity').val().trim().length <= 0 ) {
                  alert("Please Enter City.");
                  $('#txtCity').focus();
                  return false;
              }

              if($('#txtEmailID').val() != "") {
                  if(!validateEmail($('#txtEmailID').val())) {
                    alert("Please Enter Valid Email ID or Leave Blank.");
                    $('#txtEmailID').focus();
                    return false;
                  }
              }

              if( $('#txtWebsite').val().trim().length <= 0 ) {
                  alert("Please Enter Website.");
                  $('#txtWebsite').focus();
                  return false;
              }
                $("#btn_add").prop("disabled", true);
                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#txtDate1').val().trim().length <= 0 ) {
                  alert("Please Select Date.");
                  $('#txtDate1').focus();
                  return false;
            }
            
            // if( $('#txtControllerSerialNo1').val().trim().length <= 0 ) {
            //       alert("Please Enter Controller Serial No.");
            //       $('#txtControllerSerialNo1').focus();
            //       return false;
            // }

            if( $('#txtCusName1').val().trim().length <= 0 ) {
                alert("Please Enter Customer Name.");
                $('#txtCusName1').focus();
                return false;
            }

            if( $('#txtProductName1').val().trim().length <= 0 ) {
                alert("Please Enter Product Name.");
                $('#txtProductName1').focus();
                return false;
            }

            if( $('#txtMobileNo1').val().trim().length <= 0 ) {
                alert("Please Enter Mobile No.");
                $('#txtMobileNo1').focus();
                return false;
            } else if($('#txtMobileNo1') .val().trim().length < 10){
                alert("Please Enter 10 digits of Mobile No");
                $('#txtMobileNo1').focus();
                return false;

            }

            if ($('#txtGST1').val().trim().length > 0 && $('#txtGST1').val().trim().length < 15) {
                  alert("Please Enter 15 digits of GSTIN No. or Leave Blank:");
                  $('#txtGST1').focus();
                  return false;
              }

            if( $('#txtAddress1').val().trim().length <= 0 ) {
                  alert("Please Enter Address.");
                  $('#txtAddress1').focus();
                  return false;
              }

              if( $('#txtPassword1').val().trim().length <= 0 ) {
                  alert("Please Enter WiFi-Password.");
                  $('#txtPassword1').focus();
                  return false;
              }

              if( $('#txtCity1').val().trim().length <= 0 ) {
                  alert("Please Enter City.");
                  $('#txtCity1').focus();
                  return false;
              }

              if($('#txtEmailID1').val() != "") {
                  if(!validateEmail($('#txtEmailID1').val())) {
                    alert("Please Enter Valid Email ID or Leave Blank.");
                    $('#txtEmailID1').focus();
                    return false;
                  }
              }
            $("#btn_edit").prop("disabled", true);
            ajaxAction('edit');

          });

          $("#command-add").click(function() {
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.cu_id + "\" data-date=\"" + row.cu_date + "\" data-serialno=\"" + row.cu_controller_serialno + "\" data-cusname=\"" + row.cu_cus_name + "\" data-product=\"" + row.cu_product + "\" data-mobile=\"" + row.cu_mobile_no + "\" data-gst=\"" + row.cu_gst_no + "\" data-pan=\"" + row.cu_pan_no + "\" data-bill=\"" + row.cu_bill_no + "\"  data-address=\"" + row.cu_address + "\"  data-password=\"" + row.cu_password + "\"  data-city=\"" + row.cu_city + "\"  data-email=\"" + row.cu_email_id + "\"  data-website=\"" + row.cu_website + "\" ><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.cu_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {


                 $('#edit_id').val($(this).data("id"));
                 $('#txtDate1').val($(this).data("date"));
                 $('#txtControllerSerialNo1').val($(this).data("serialno"));
                 $('#txtCusName1').val($(this).data("cusname"));
                 $('#txtProductName1').val($(this).data("product"));
                 $('#txtMobileNo1').val($(this).data("mobile"));
                 $('#txtGST1').val($(this).data("gst"));
                 $('#txtPAN1').val($(this).data("pan"));
                 $('#txtBillNo1').val($(this).data("bill"));
                 $('#txtAddress1').val($(this).data("address"));
                 $('#txtPassword1').val($(this).data("password"));
                 $('#txtCity1').val($(this).data("city"));
                 $('#txtEmailID1').val($(this).data("email"));
                 $('#txtWebsite1').val($(this).data("website"));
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

                          $.post('delete/post/customer_master', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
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
               $.ajax({
                  url: "{{ url('/insert/post/customer_master') }}",
                  method: 'post',
                  data: {
                     date: $('#txtDate').val(),
                     serialno: $('#txtControllerSerialNo').val(),
                     cusname: $('#txtCusName').val(),
                     product: $('#txtProductName').val(),
                     mobile: $('#txtMobileNo').val(),
                     gst: $('#txtGST').val(),
                     pan: $('#txtPAN').val(),
                     bill: $('#txtBillNo').val(),
                     address: $("#txtAddress").val(),
                     password: $("#txtPassword").val(),
                     city: $('#txtCity').val(),
                     email: $('#txtEmailID').val(),
                     website: $("#txtWebsite").val(),
                  },

                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        location.reload();
                        $('#add_model').modal('hide');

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
                  url: "{{ url('/update/post/customer_master') }}",
                  method: 'post',
                  data: {
                     txtDate1: $('#txtDate1').val(),
                     txtControllerSerialNo1: $('#txtControllerSerialNo1').val(),
                     txtCusName1: $('#txtCusName1').val(),
                     txtProductName1: $('#txtProductName1').val(),
                     txtMobileNo1: $('#txtMobileNo1').val(),
                     txtGST1: $('#txtGST1').val(),
                     txtPAN1: $('#txtPAN1').val(),
                     txtBillNo1: $('#txtBillNo1').val(),
                     txtAddress1: $("#txtAddress1").val(),
                     txtPassword1: $("#txtPassword1").val(),
                     txtCity1: $('#txtCity1').val(),
                     txtEmailID1: $('#txtEmailID1').val(),
                     txtWebsite1: $("#txtWebsite1").val(),
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                      location.reload();
                     
                  }
              });
             }
            }



</script>
</head>

<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">
@include('layouts.admin_nav')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Customer Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Customer Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Customer Master</h3>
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
                              <th data-column-id="cu_id" data-order="desc" data-type="numeric" data-identifier="true" >Id</th>
                              <th data-column-id="cu_date">Date</th>
                              <th data-column-id="cu_controller_serialno">Controller Serial No</th>
                              <th data-column-id="cu_cus_name">Customer Name</th>
                              <th data-column-id="cu_product">Product</th>
                              <th data-column-id="cu_mobile_no">Mobile No</th>
                              <th data-column-id="cu_gst_no">GST No</th>
                              <th data-column-id="cu_pan_no">PAN No</th>
                              <th data-column-id="cu_bill_no">Bill No</th>
                              <th data-column-id="cu_address">Address</th>
                              <th data-column-id="cu_password">wifi-Password</th>
                              <th data-column-id="cu_city">City</th>
                              <th data-column-id="cu_email_id">Email ID</th>
                              <th data-column-id="cu_website">Website</th>
                             
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                            <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->cu_id}}</td>
                                   <td>{{$details->cu_date}}</td>
                                   <td>{{$details->cu_controller_serialno}}</td>
                                   <td>{{$details->cu_cus_name}}</td>
                                   <td>{{$details->cu_product}}</td>
                                   <td>{{$details->cu_mobile_no}}</td>
                                   <td>{{$details->cu_gst_no}}</td>
                                   <td>{{$details->cu_pan_no}}</td>
                                   <td>{{$details->cu_bill_no}}</td>
                                   <td>{{$details->cu_address}}</td>
                                   <td>{{$details->cu_password}}</td>
                                   <td>{{$details->cu_city}}</td>
                                   <td>{{$details->cu_email_id}}</td>
                                   <td>{{$details->cu_website}}</td>
                                  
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
    <div class="modal-dialog" style="width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Customer Details:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Date: *</label>
                    <input type="date" name="txtDate" id="txtDate" class="form-control" autofocus>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Controller Serial No :</label>
                    <input type="text" name="txtControllerSerialNo" id="txtControllerSerialNo" class="form-control">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Customer Name: *</label>
                    <input type="text" class="form-control" id="txtCusName" name="txtCusName" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Product Name(with size): *</label>
                    <input type="text" class="form-control" id="txtProductName" name="txtProductName">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Mobile No: *</label>
                    <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" maxlength="10" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">GST No:</label>
                    <input type="text" class="form-control" id="txtGST" name="txtGST">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">PAN No:</label>
                    <input type="text" class="form-control" id="txtPAN" name="txtPAN">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Bill No:</label>
                    <input type="text" class="form-control" id="txtBillNo" name="txtBillNo">
                  </div>
                </div>

                <div class="form-group">
                  <label class="control-label">Address: *</label>
                  <textarea class="form-control" name="txtAddress" id="txtAddress" maxlength="300"></textarea>
                </div>

              <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Wifi-Password:</label>
                  <input type="text" class="form-control" name="txtPassword" id="txtPassword">
                </div>

                <div class="form-group col-sm-6">
                  <label class="control-label">City: *</label>
                  <input type="text" class="form-control" name="txtCity" id="txtCity">
                </div>
              </div>

              <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Email-ID:</label>
                  <input type="text" class="form-control" name="txtEmailID" id="txtEmailID">
                </div>

                <div class="form-group col-sm-6">
                  <label class="control-label">Website:</label>
                  <input type="text" class="form-control" name="txtWebsite" id="txtWebsite">
                </div>
              </div>

                <h5 style="color: red;">*  is compulsory</h5>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_add" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Customer Details:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

              <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Date: *</label>
                  <input type="date" name="txtDate1" id="txtDate1" class="form-control" autofocus>
                </div>

                <div class="form-group col-sm-6">
                    <label class="control-label">Controller Serial No: *</label>
                    <input type="text" name="txtControllerSerialNo1" id="txtControllerSerialNo1" class="form-control">
                  </div>
              </div>
                 <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Customer Name: *</label>
                    <input type="text" class="form-control" id="txtCusName1" name="txtCusName1" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Product Name(with size): *</label>
                    <input type="text" class="form-control" id="txtProductName1" name="txtProductName1">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Mobile No: *</label>
                    <input type="text" class="form-control" id="txtMobileNo1" name="txtMobileNo1" maxlength="10" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">GST No:</label>
                    <input type="text" class="form-control" id="txtGST1" name="txtGST1">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">PAN No:</label>
                    <input type="text" class="form-control" id="txtPAN1" name="txtPAN1">
                  </div>

                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Bill No:</label>
                    <input type="text" class="form-control" id="txtBillNo1" name="txtBillNo1">
                  </div>
                </div>

                <div class="form-group">
                  <label class="control-label">Address: *</label>
                  <textarea class="form-control" name="txtAddress1" id="txtAddress1" maxlength="300"></textarea>
                </div>

              <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Wifi-Password:</label>
                  <input type="text" class="form-control" name="txtPassword1" id="txtPassword1">
                </div>

                <div class="form-group col-sm-6">
                  <label class="control-label">City: *</label>
                  <input type="text" class="form-control" name="txtCity1" id="txtCity1">
                </div>
              </div>

              <div class="row">
                <div class="form-group col-sm-6">
                  <label class="control-label">Email-ID:</label>
                  <input type="text" class="form-control" name="txtEmailID1" id="txtEmailID1">
                </div>

                <div class="form-group col-sm-6">
                  <label class="control-label">Website:</label>
                  <input type="text" class="form-control" name="txtWebsite1" id="txtWebsite1">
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
