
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
  <title>COMPONENTS | PURCHASE MASTER</title>
  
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
  <link rel="stylesheet" href="{{ URL::asset('/css/clr.css') }}">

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

              if($("#selComponent").val() == ''){
                alert("Please Enter Component Name.");
                  $("#selComponent").focus();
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

            if($("#selComponent1").val() == ''){
                alert("Please Enter Component Name.");
                $("#selComponent1").focus();
                return false;
            }

            if($("#txtQTY1").val() == ''){
               alert("Please Enter number of Components.");
               $("#txtQTY1").focus();
               return false;
            }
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.cm_id + "\"  data-barcode=\"" + row.cm_barcode_no + "\" data-qty=\"" + row.cm_qty + "\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.cm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 $('#txtBarCodeNo1').val($(this).data("barcode"));
                 $('#txtQTY1').val($(this).data("qty"));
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

                          $.post('delete/post/led_display', {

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
                  url: "{{ url('/insert/post/led_display') }}",
                  method: 'post',
                  data: {
                     barcode: $('#txtBarCodeNo').val(),
                     qty: $('#txtQTY').val(),
                  },
                  success: function(response) {

                     if( response == "100") {

                          alert("Component Qty Updated Successfully:");
                          
                          $('#'+action+'_model').modal('hide');
                          $("#dataRecord").bootgrid('reload');

                      } else if(response == "1") {
                        alert("Please select component from the Component list Otherwise Enter new component in the Component Master.");
                        $('#selComponent').val('');
                      } else if(response == "3") {

                          alert("The Product is Already Present");
                          $("#txtBarCodeNo").val('');
                          $("#txtBarCodeNo").focus();

                      } else if(response == "4") {

                        alert("The Product is Already Damaged");

                      } else if(response == "5") {

                        alert("The Product is Already Sold");

                      } else if(response == "2") {

                      alert("Data Saved Successfully. Thank You!!!");
                        $("#dataRecord").bootgrid('reload');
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
                  url: "{{ url('/update/post/led_display') }}",
                  method: 'post',
                  data: {
                     txtBarCodeNo1: $('#txtBarCodeNo1').val(),
                     txtQTY1: $('#txtQTY1').val(),
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
                      $('#edit_model').modal('hide');
                     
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
        Purchase
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Purchase</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Purchase Master(LED Display)</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <div class="pull-left" style="display: inline-block;">
                 <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add/ Update</button></div>
                   <br>

                <!-- <form enctype="multipart/form-data" action="pdflib/pdf_files/pdfquotation.php" method="POST">
                    @csrf
                  <input type="submit" style="bottom: 10px; position: relative;" id="pdf" class="btn btn-info pull-right" name="save" value="Download Components Details" title="List Of Components Details">
                   
                </form> -->
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>

                              <!-- <th data-column-id="sl_no" data-type="numeric">Sl No</th> -->
                              <th data-column-id="cm_id" data-order="desc" data-type="numeric" data-identifier="true" >Id</th>
                              <th data-column-id="cm_barcode_no">Barcode No</th>
                              <th data-column-id="cm_qty">Quantity</th>
                             
                            </tr>
                          </thead>
                                <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->cm_id}}</td>
                                   <td>{{$details->cm_barcode_no}}</td>
                                   <td>{{$details->cm_qty}}</td>
                                  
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Purchased Components:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                <input type="hidden" value="add" name="action" id="action">


             <!--      <div class="form-group">
                    <label class="control-label">Name of the Component:*</label>
                    <input type="text" class="form-control" id="selComponent" name="selComponent" title="Enter Name of the Component" list="component" autofocus="autofocus">
                    <datalist id="component">
                      <?php
            
                      //$query = "SELECT * FROM component_master ORDER BY cl_id DESC";
                      //$results = $con->query($query);
                        //foreach ($results as $cl_component) {
                          ?>
                        //<option value="<?php //echo $cl_component["cl_component"];?>";?>
                        //<?php //echo $cl_component["cl_component"];?></option>
                                  <?php
                                  //  }
                                   ?>
                    </datalist>
                  </div> -->

                <div class="form-group">
                  <label>Barcode No.</label>
                  <input type="text" name="txtBarCodeNo" id="txtBarCodeNo" class="form-control">
                </div>

                  <div class="form-group">
                    <label class="control-label">Quantity:*</label>
                    <input type="text" class="form-control" id="txtQTY" name="txtQTY" onkeypress="return isNumber(event);" title="Enter no. of componens">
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

</body>
</html>
