
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | MANAGERS MASTER</title>
  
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

             if( $('#selDepartment').val().trim().length <=0 ){
                  alert("Please select Department.");
                  $('#selDepartment').focus();
                  return false;
              }

              if( $('#txtManagers').val().trim().length <=0 ){
                  alert("Please Enter Managers name.");
                  $('#txtManagers').focus();
                  return false;
              }

              if( $('#txtEmailID').val().trim().length <=0 ){
                  alert("Please Enter Email ID.");
                  $('#txtEmailID').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmailID').val())) {
                alert("Please Enter Valid Email ID.");
                $('#txtEmailID').focus();
                return false;
              }

              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

            if($('#selDepartment1').val().trim().length <=0 ){
               alert("Please select Department.");
               $('#selDepartment1').focus();
               return false;
            }

            if( $('#txtManagers1').val().trim().length <=0 ){
                alert("Please Enter Managers name.");
                $('#txtManagers1').focus();
                return false;
            }

            if( $('#txtEmailID1').val().trim().length <=0 ){
                alert("Please Enter Email ID.");
                $('#txtEmailID1').focus();
                return false;
            }

            if(!validateEmail($('#txtEmailID1').val())) {
                alert("Please Enter Valid Email ID.");
                $('#txtEmailID1').focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.mm_id + "\" data-mm_department=\"" + row.mm_department + "\" data-mm_name=\"" + row.mm_name + "\" data-mm_email_id=\"" + row.mm_email_id + "\" data-mm_code=\"" + row.mm_code + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.mm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#selDepartment1').val($(this).data("mm_department"));
                 $('#txtManagers1').val($(this).data("mm_name"));
                 $('#txtEmailID1').val($(this).data("mm_email_id"));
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

                          $.post('delete/post/managers_master', {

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
               formData.append('txtManagers', $("#txtManagers").val());
               formData.append('txtEmailID', $("#txtEmailID").val());

               $.ajax({
                  url: "{{ url('/insert/post/managers_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Manager Details saved successfully");
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Manager details already Present, Please try different one");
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
              formData.append('txtManagers1', $("#txtManagers1").val());
              formData.append('txtEmailID1', $("#txtEmailID1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/managers_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      location.reload();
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
        Manager Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Manager Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Manager Master</h3>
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
                              <th data-column-id="mm_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="mm_department">Department</th>
                              <th data-column-id="mm_name">Name</th>
                              <th data-column-id="mm_email_id">Email Id</th>
                              <!-- <th data-column-id="mm_code">Designation Level Code</th> -->
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->mm_id}}</td>
                                   <td>{{$details->mm_department}}</td>
                                   <td>{{$details->mm_name}}</td>
                                   <td>{{$details->mm_email_id}}</td>
                                   <!-- <td>{{$details->mm_code}}</td> -->
                                  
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
    <strong>Designed by <a href="#">Employee Management.</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Manager:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label class="control-label">Department:*</label>
                      <select id="selDepartment" name="selDepartment" class="form-control" onkeypress="return isAlpha(event);" autofocus>
                            <option value="">Select Department</option>
                          @foreach($lclDepartment as $lvlDept)
                            <option value="{{ $lvlDept->dp_department }}">{{ $lvlDept->dp_department }}</option>
                          @endforeach
                      </select>
                  </div> 

                  <div class="form-group">
                    <label class="control-label">Name:*</label>
                    <input type="text" class="form-control" id="txtManagers" name="txtManagers" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group">
                    <label class="control-label">Email ID:*</label>
                    <input type="text" class="form-control" id="txtEmailID" name="txtEmailID">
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
                <h4 class="modal-title">Update Manager:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                  <div class="form-group">
                    <label class="control-label">Department:*</label>
                      <select id="selDepartment1" name="selDepartment1" class="form-control" onkeypress="return isAlpha(event);" autofocus>
                        <option value="">Select Department</option>
                          @foreach($lclDepartment as $lvlDept)
                            <option value="{{ $lvlDept->dp_department }}">{{ $lvlDept->dp_department }}</option>
                          @endforeach
                      </select>
                  </div> 

                  <div class="form-group">
                    <label class="control-label">Name:*</label>
                    <input type="text" class="form-control" id="txtManagers1" name="txtManagers1" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group">
                    <label class="control-label">Email ID:*</label>
                    <input type="text" class="form-control" id="txtEmailID1" name="txtEmailID1">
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
