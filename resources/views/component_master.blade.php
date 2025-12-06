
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
  <title> COMPONENTS | COMPONENT MASTER </title>
  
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
  <script src="{{ URL::asset('js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>

  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>

  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>


  <script>
     $(document).ready(function() {

          $( "#btn_add" ).click(function() {

              if( $('#selCategory').val().trim().length <=0 ){
                  alert("Please select Category.");
                  $('#selCategory').focus();
                  return false;

              }

              if( $('#txtComponent').val().trim().length <=0 ){
                alert("Please Enter Component.");
                $('#txtComponent').focus();
                return false;

              }

                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#selCategory1').val().trim().length <=0 ){
                alert("Please select Category.");
                $('#selCategory1').focus();
                return false;

            }

            if( $('#txtComponent1').val().trim().length <=0 ){
                alert("Please Enter Component.");
                $('#txtComponent1').focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.cl_id + "\" data-category=\"" + row.cl_category + "\" data-component=\"" + row.cl_component + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.cl_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                // var selectedText1 = $(this).data("role");
                //   $('#selRole1 option').map(function () {
                //     if ($(this).text() == selectedText1) return this;
                //   }).attr('selected', 'selected');

                // var selectedText2 = $(this).data("status");
                //   $('#selStatus1 option').map(function () {
                //     if ($(this).text() == selectedText2) return this;
                //   }).attr('selected', 'selected');

                 $('#edit_id').val($(this).data("id"));
                 $('#selCategory1').val($(this).data("category"));
                 $('#txtComponent1').val($(this).data("component"));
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

                          $.post('delete/post/component_master', {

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
                  url: "{{ url('/insert/post/component_master') }}",
                  method: 'post',
                  data: {
                     category: $('#selCategory').val(),
                     component: $('#txtComponent').val(),
                  },
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response == 10) {
                        alert("Combination of Category and Component already present");
                        $("#selCategory").focus();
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
                  url: "{{ url('/update/post/component_master') }}",
                  method: 'post',
                  data: {
                     selCategory1: $('#selCategory1').val(),
                     txtComponent1: $('#txtComponent1').val(),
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
        Components Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Components Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Components Master</h3>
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
                              <th data-column-id="cl_id" data-order="desc" data-type="numeric" data-identifier="true">Id</th>
                              <th data-column-id="cl_category">Category</th>
                              <th data-column-id="cl_component">Name of the Components</th>
                             
                             <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->cl_id}}</td>
                                   <td>{{$details->cl_category}}</td>
                                   <td>{{$details->cl_component}}</td>
                                   
                                  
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
                <h4 class="modal-title">Add Component:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">
              <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Category:*</label>
                    <input type="text" class="form-control" id="selCategory" name="selCategory" title="Enter Name of the Component" list="component" autofocus="autofocus">
                      <datalist id="component">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cm_category }}">{{ $comp->cm_category }}</option>
                        @endforeach
                      </datalist>
                  </div>
                
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Component Name:*</label>
                    <input type="text" class="form-control" id="txtComponent" name="txtComponent" autofocus="autofocus">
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
                <h4 class="modal-title">Update Components:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                 
                 <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Category:*</label>
                    <input type="text" class="form-control" id="selCategory1" name="selCategory1" title="Enter Name of the Component" list="component" autofocus="autofocus">
                      <datalist id="component">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cm_category }}">{{ $comp->cm_category }}</option>
                        @endforeach
                      </datalist>
                  </div>
                
                  <div class="form-group col-sm-6">
                    <label for="name" class="control-label">Component Name:*</label>
                    <input type="text" class="form-control" id="txtComponent1" name="txtComponent1">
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
