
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
  <title>COMPONENTS | REQUEST MASTER</title>
  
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

  <script type="text/javascript">

$( document ).ready(function() {
           $( "#btn_add" ).click(function() {

              if( $('#selComponent').val().trim().length <=0 ){
                    alert("Please select Component.");
                    $('#selComponent').focus();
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

                if( $('#txtTo').val().trim().length <=0 ){
                    alert("Please select Whom to Request.");
                    $('#txtTo').focus();
                    return false;
                }
                $("#btn_add").prop("disabled", true);
                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#selComponent1').val().trim().length <=0 ){
                alert("Please Enter Components.");
                $('#selComponent1').focus();
                return false;
            }

            if($('#txtQTY1').val().trim().length <= 0) {
               alert("Please Enter Quantity.");
               $('#txtQTY1').focus();
               return false;
            }

            if( $('#txtTo1').val().trim().length <=0 ){
                    alert("Please select Whom to Request.");
                    $('#txtTo1').focus();
                    return false;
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.rc_id + "\" data-name=\"" + row.rc_name + "\" data-component=\"" + row.rc_list + "\" data-qty=\"" + row.rc_qty + "\" data-fullfill=\"" + row.rc_fullfill + "\" data-remaining=\"" + row.rc_remaining + "\" data-to=\"" + row.rc_to + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.rc_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 $('#txtName1').val($(this).data("name"));
                 $('#selComponent1').val($(this).data("component"));
                 $('#txtQTY1').val($(this).data("qty"));
                 $('#txtTo1').val($(this).data("to"));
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

                          $.post('delete/post/request', {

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


    function ajaxAction(action) {

              if(action == "add") {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });
               $.ajax({
                  url: "{{ url('/insert/post/request') }}",
                  method: 'post',
                  data: {
                     name: $('#txtName').val(),
                     component: $('#selComponent').val(),
                     qty: $('#txtQTY').val(),
                     to: $('#txtTo').val(),
                  },
                  success: function(response) {

                     if(response == "2"){
                        alert("Please select correct user name from the drop down list.");
                        $("#txtTo").val('');

                      } else if(response == "1"){
                        alert("Data Saved Successfully. Thank You!!!");
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');
                        $("#btn_add").prop("disabled", false);
                        location.reload();

                     } else if(response == "3"){
                        alert("Please select component from the Component list Otherwise enter new component in the Component list.");
                        $("#selComponent").val('');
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
               $.ajax({
                  url: "{{ url('/update/post/request') }}",
                  method: 'post',
                  data: {
                     txtName1: $('#txtName1').val(),
                     selComponent1: $('#selComponent1').val(),
                     txtQTY1: $('#txtQTY1').val(),
                     txtTo1: $('#txtTo1').val(),
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
                      $('#edit_model').modal('hide');
                      $("#btn_edit").prop("disabled", false);
                      location.reload();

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
        Request
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Request</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Request Master</h3>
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
                              <th data-column-id="rc_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">id</th>
                              <th data-column-id="rc_name">Name</th>
                              <th data-column-id="rc_list">Components</th>
                              <th data-column-id="rc_qty">Quantity</th>
                              <th data-column-id="rc_to">To</th>
                              <th data-column-id="created_at">Requested Date and Time</th>
                             <th data-column-id="actions" data-formatter="actions" >Action</th>
                             
                            </tr>
                          </thead>
                            <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->rc_id}}</td>
                                   <td>{{$details->rc_name}}</td>
                                   <td>{{$details->rc_list}}</td>
                                   <td>{{$details->rc_qty}}</td>
                                   <td>{{$details->rc_to}}</td>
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
<div id="add_model" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Request:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">
                  <div class="form-group">
                    <label for="name" class="control-label">Name:*</label>
                    <input type="text" class="form-control"  id="txtName" name="txtName" value="{{ Auth::user()->name }}" readonly>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Product:*</label>
                    <input type="text" class="form-control" id="selComponent" name="selComponent" list="product" autofocus="autofocus">
                    <datalist id="product">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cl_component }}">{{ $comp->cl_component }}</option>
                        @endforeach
                    </datalist>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Quantity:*</label>
                    <input type="text" class="form-control" id="txtQTY" name="txtQTY" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">To Whom:*</label>
                    <input type="text" class="form-control" id="txtTo" name="txtTo" list="user">
                    <datalist id="user">
                        @foreach($lclUser as $user)
                          <option value="{{ $user->name }}">{{ $user->name }}</option>
                        @endforeach
                    </datalist>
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

<div id="edit_model" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Request:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit" name="Designation1">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                 
                 
                  <div class="form-group">
                    <label for="name" class="control-label">Name:</label>
                    <input type="text" class="form-control" id="txtName1" name="txtName1" readonly>
                  </div>

                   <div class="form-group">
                    <label for="name" class="control-label">Product:</label>
                    <input type="text" class="form-control" id="selComponent1" name="selComponent1" list="component" autofocus="autofocus">
                    <datalist id="component">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cl_component }}">{{ $comp->cl_component }}</option>
                        @endforeach
                    </datalist>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Quantity:</label>
                    <input type="text" class="form-control" id="txtQTY1" name="txtQTY1" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">To Whom:</label>
                    <input type="text" class="form-control" id="txtTo1" name="txtTo1"/>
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
