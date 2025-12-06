
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | DESIGNATION MASTER</title>
  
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

  <script>
     $(document).ready(function() {

          $("#btn_add").click(function() {

              if( $('#selDepartment').val() == "" ){
                alert("Please Select Department.");
                $('#selDepartment').focus();
                return false;
              }

              if( $('#txtDesignation').val().trim().length <=0 ){
                  alert("Please Enter Designation.");
                  $('#txtDesignation').focus();
                  return false;
              }

              if( $('#selLevel').val() == ""){
                  alert("Please Select Level of the Designation");
                  $('#selLevel').focus();
                  return false;
              }
              $("#btn_add").prop("disabled", true);
              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

            if( $('#selDepartment1').val() == "" ){
              alert("Please Select Department.");
              $('#selDepartment1').focus();
              return false;
            }

            if( $('#txtDesignation1').val().trim().length <=0 ){
                alert("Please Enter Designation.");
                $('#txtDesignation1').focus();
                return false;
            }

            if( $('#selLevel1').val() == ""){
                alert("Please Select Level of the Designation");
                $('#selLevel1').focus();
                return false;
            }
            $("#btn_edit").prop("disabled", true);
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.dm_id + "\" data-dm_department=\"" + row.dm_department + "\" data-dm_designation=\"" + row.dm_designation + "\" data-dm_level=\"" + row.dm_level + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.dm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#selDepartment1').val($(this).data("dm_department"));
                 $('#txtDesignation1').val($(this).data("dm_designation"));
                 $('#selLevel1').val($(this).data("dm_level"));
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

                          $.post('delete/post/designation_master', {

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

               var formData = new FormData();
               formData.append('selDepartment', $("#selDepartment").val());
               formData.append('txtDesignation', $("#txtDesignation").val());
               formData.append('selLevel', $("#selLevel").val());

               $.ajax({
                  url: "{{ url('/insert/post/designation_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Designation saved successfully");
                        location.reload();
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Designation already Present, Please try different one");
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

              var formData = new FormData();
              formData.append('selDepartment1', $("#selDepartment1").val());
              formData.append('txtDesignation1', $("#txtDesignation1").val());
              formData.append('selLevel1', $("#selLevel1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/designation_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Designation Updated successfully");
                      location.reload();
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

      function refreshAdd(){
        $('#selDepartment').val('');
        $('#txtDesignation').val('');
        $('#selLevel').val('');
        $('#selDepartment').focus();
     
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
        Designation Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Designation Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Designation Master</h3>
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
                              <th data-column-id="dm_id" data-order="desc" data-type="numeric" data-identifier="true">id</th >
                              <th data-column-id="dm_department">Department</th>
                              <th data-column-id="dm_designation">Designation</th>
                              <th data-column-id="dm_designation_code">Designation Code</th>
                              <th data-column-id="dm_level">Designation Level</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->dm_id}}</td>
                                   <td>{{$details->dm_department}}</td>
                                   <td>{{$details->dm_designation}}</td>
                                   <td>{{$details->dm_designation_code}}</td>
                                   <td>{{$details-> dm_level}}</td>
                                  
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
    <strong>Designed by <a href="#">Employee Management</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Designation:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label class="control-label">Department:*</label>
                      <select id="selDepartment" name="selDepartment" class="form-control" autofocus="autofocus">
                       <option value="">select Department</option>
                        @foreach($lclDepartment as $dept)
                          <option value="{{ $dept->dp_department }}">{{ $dept->dp_department }}</option>
                        @endforeach
                  
                      </select>
                  </div>               
                  <div class="form-group">
                      <label class="control-label">Designation:*</label>
                      <input type="text" class="form-control" id="txtDesignation" name="txtDesignation" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group">
                      <label class="control-label">Level Of Designation:*</label>
                      <select id="selLevel" name="selLevel" class="form-control" autofocus="autofocus">
                       <option value="">select Designation Level</option>
                        @foreach($lclLevel as $lvlDesg)
                          <option value="{{ $lvlDesg->dl_name }}">{{ $lvlDesg->dl_name }}</option>
                        @endforeach
                      </select>
                  </div>

                  <h5 style="color: red;">* is compulsory</h5>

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
                <h4 class="modal-title">Update Designation:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                   <div class="form-group">
                    <label class="control-label">Department:*</label>
                      <select id="selDepartment1" name="selDepartment1" class="form-control" autofocus="autofocus">
                       <option value="">select Department</option>
                        @foreach($lclDepartment as $dept)
                          <option value="{{ $dept->dp_department }}">{{ $dept->dp_department }}</option>
                        @endforeach
                  
                      </select>
                  </div>               
                  <div class="form-group">
                      <label class="control-label">Designation:*</label>
                      <input type="text" class="form-control" id="txtDesignation1" name="txtDesignation1" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group">
                      <label class="control-label">Level Of Designation:*</label>
                      <select id="selLevel1" name="selLevel1" class="form-control" autofocus="autofocus">
                       <option value="">select Designation Level</option>
                        @foreach($lclLevel as $lvlDesg)
                          <option value="{{ $lvlDesg->dl_name }}">{{ $lvlDesg->dl_name }}</option>
                        @endforeach
                      </select>
                  </div>
                  
                  <h5 style="color: red;">* is compulsory</h5>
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
