   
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
  <!-- <link rel="stylesheet" href="{{ URL::asset('utility/css/clr.css') }}"> -->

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

              if($("#txtQTY").val() == ''){
                 alert("Please Enter number of Components.");
                 $("#txtQTY").focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.cm_id + "\" data-category=\"" + row.cm_category + "\" data-component=\"" + row.cm_component + "\" data-qty=\"" + row.cm_qty + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.cm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 $('#selComponent1').val($(this).data("component"));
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

                          $.post('delete/post/purchase_master', {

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
                  url: "{{ url('/insert/post/purchase_master') }}",
                  method: 'post',
                  data: {
                     Component: $('#selComponent').val(),
                     qty: $('#txtQTY').val(),
                  },
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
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
                  url: "{{ url('/update/post/purchase_master') }}",
                  method: 'post',
                  data: {
                     Component: $('#selComponent1').val(),
                     qty: $('#txtQTY1').val(),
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

    @include('layouts.nav_url')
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
              <h3 class="box-title">Purchase Master(Electronics Embedded)</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <!-- <div class="pull-left" style="display: inline-block;"> -->
                 <!-- <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add/ Update</button></div> -->
                  <br>

                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="pq_id" data-order="desc" data-type="numeric" data-identifier="true" >Id</th>
                              <th data-column-id="pq_category">Category</th>
                              <th data-column-id="pq_component">Name of the Components</th>
                              <th data-column-id="pq_qty">Quantity</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->pq_id}}</td>
                                   <td>{{$details->pq_category}}</td>
                                   <td>{{$details->pq_component}}</td>
                                   <td>{{$details->pq_qty}}</td>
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


                  <div class="form-group">
                    <label class="control-label">Name of the Component:*</label>
                    <input type="text" class="form-control" id="selComponent" name="selComponent" title="Enter Name of the Component" list="component" autofocus="autofocus">
                    <datalist id="product">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cl_component }}">{{ $comp->cl_component }}</option>
                        @endforeach
                    </datalist>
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

<!-- <div id="edit_model" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Component:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label">Component:</label>
                    <input type="text" class="form-control" id="selComponent1" name="selComponent1" autofocus="autofocus" title="Enter Name of the Component">
                </div>
              </div>

              <div class="col-sm-6">
                <div class="form-group">
                    <label class="control-label">Quantity:</label>
                    <input type="text" class="form-control" id="txtQTY1" name="txtQTY1" onkeypress="return isNumber(event);" title="Enter no. of components">
                  </div>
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
</div> -->

</body>
</html>
