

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
  <title>COMPONENTS | DAMAGE MASTER</title>
  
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

<script>

 $( document ).ready(function() {
           $( "#btn_add" ).click(function() {

             if( ($('#selComponent').val().trim().length <=0) && ($("#txtBarcode").val() == "" )){
                alert("Please Select Component or Scan Barcode.");
                // $('#selComponent').focus();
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

                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.dm_id + "\" data-component=\"" + row.dm_component + "\" data-barcode=\"" + row.dm_barcode_no + "\" data-qty=\"" + row.dm_qty + "\" data-remarks=\"" + row.dm_remarks + "\" data-username=\"" + row.dm_user_name + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.dm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 // $('#txtAccHolderName1').val($(this).data("holdername"));
                 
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

                          $.post('delete/post/damage', {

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
                  url: "{{ url('/insert/post/damage') }}",
                  method: 'post',
                  data: {
                     component: $('#selComponent').val(),
                     barcode: $('#txtBarcode').val(),
                     qty: $('#txtQTY').val(),
                     remarks: $('#txtRemarks').val(),
                     username: $('#txtUser').val(),
                  },
                  success: function(response) {

                     if(response == "1"){
                        alert("Please select component from the Component list Otherwise enter new component in the Component list.");
                        $("#selComponent").val('');
                      }else if(response == "3"){
                            alert("You have Entered the Quantity Greater than the Available Quantity");
                            $("#txtQTY").focus();

                        } else if(response == "5") {
                          alert("The Product Already Sold");

                        } else if(response == "6") {
                          alert("The Product Already Damaged");

                        } else if(response == "2"){

                    alert("Damaged Component Saved Successfully. Thank You!!!");
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     }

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
        Damaged Components
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Damaged Components</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Damaged Components Master</h3>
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
                              <th data-column-id="dm_id" data-order="desc" data-type="numeric" data-identifier="true" >Id</th>
                              <th data-column-id="dm_component">Name of the Components</th>
                              <th data-column-id="dm_barcode_no">BarCode No</th>
                              <th data-column-id="dm_qty">Quantity</th>
                              <th data-column-id="dm_remarks">Remarks</th>
                              <th data-column-id="dm_user_name">User</th>
                              <th data-column-id="created_at">Date and Time</th>
                             
                             <!-- <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th> -->
                             
                        </tr>

                      </thead>
                            <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->dm_id}}</td>
                                   <td>{{$details->dm_component}}</td>
                                   <td>{{$details->dm_barcode_no}}</td>
                                   <td>{{$details->dm_qty}}</td>
                                   <td>{{$details->dm_remarks}}</td>
                                   <td>{{$details->dm_user_name}}</td>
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

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Damaged Component:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                   <div class="form-group">
                    <label for="name" class="control-label">Damaged Component Name:*</label>
                    <input type="text" class="form-control" id="selComponent" name="selComponent" list="component">
                      <datalist id="component">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cl_component }}">{{ $comp->cl_component }}</option>
                        @endforeach
                      </datalist>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Barcode No:</label>
                    <input type="text" class="form-control" id="txtBarcode" name="txtBarcode">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Quantity:*</label>
                    <input type="text" class="form-control" id="txtQTY" name="txtQTY" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Remarks:</label>
                    <textarea class="form-control" id="txtRemarks" name="txtRemarks"></textarea>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">User Name:*</label>
                    <input type="text" class="form-control" id="txtUser" name="txtUser">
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
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Components:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit" name="Designation1">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                 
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
