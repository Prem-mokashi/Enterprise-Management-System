
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | LEAVE TYPES MASTER</title>
  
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

                if( $('#txtLeave').val().trim().length <=0 ) {
                    alert("Please Enter Leave type:");
                    $('#txtLeave').focus();
                    return false;
                }

                if( $('#txtLevel').val().trim().length <=0 ) {
                      alert("Please Select Level:");
                      $('#txtLevel').focus();
                      return false;
                  }

                if( $('#txtShort').val().trim().length <=0 ) {
                    alert("Please Enter short name for the Leave:");
                    $('#txtLeave').focus();
                    return false;
                  }

                if( $('#txtDays').val().trim().length <=0 ) {
                    alert("Please Enter No of Leaves in Days:");
                    $('#txtDays').focus();
                    return false;
                }
                $("#btn_add").prop("disabled", true);

              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

            if( $('#txtLeave1').val().trim().length <=0 ){
                alert("Please Enter Leave type.");
                $('#txtLeave1').focus();
                return false;
            }

            if( $('#txtLevel1').val().trim().length <=0 ) {
                alert("Please Select Level:");
                $('#txtLevel1').focus();
                return false;
            }

            if( $('#txtShort1').val().trim().length <=0 ){
                alert("Please Enter short name for the Leave.");
                $('#txtShort1').focus();
                return false;
            }

            if( $('#txtDays1').val().trim().length <=0 ) {
                alert("Please Enter No of Leaves in Days:");
                $('#txtDays1').focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.lm_id + "\" data-lm_leave_type=\"" + row.lm_leave_type + "\" data-lm_short=\"" + row.lm_short + "\" data-lm_level=\"" + row.lm_level + "\" data-lm_no_leaves=\"" + row.lm_no_leaves + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.lm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtLeave1').val($(this).data("lm_leave_type"));
                 $('#txtLevel1').val($(this).data("lm_level"));
                 $('#txtShort1').val($(this).data("lm_short"));
                 $('#txtDays1').val($(this).data("lm_no_leaves"));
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

                          $.post('delete/post/leave_types', {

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
               formData.append('txtLeave', $("#txtLeave").val());
               formData.append('txtLevel', $("#txtLevel").val());
               formData.append('txtShort', $("#txtShort").val());
               formData.append('txtDays', $("#txtDays").val());

               $.ajax({
                  url: "{{ url('/insert/post/leave_types') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Leave Type saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Leave Type already Present, Please try different one");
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
              formData.append('txtLeave1', $("#txtLeave1").val());
              formData.append('txtLevel1', $("#txtLevel1").val());
              formData.append('txtShort1', $("#txtShort1").val());
              formData.append('txtDays1', $("#txtDays1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/leave_types') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Data Updated successfully");
                      $("#btn_edit").prop("disabled", false);
                      location.reload();
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

            function refreshAdd() {
              $("#txtLeave").val('');
              $("#txtLevel").val('');
              $("#txtShort").val('');
              $("#txtDays").val('');
              $("#txtLeave").focus();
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
        Leave Type
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Leave Type</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Leave Type</h3>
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
                              <th data-column-id="lm_id" data-order="desc" data-type="numeric" data-identifier="true">id</th >
                              <th data-column-id="lm_leave_type">Leave Type</th>
                              <th data-column-id="lm_level">Level</th>
                              <th data-column-id="lm_short">Short Name</th>
                              <th data-column-id="lm_no_leaves">Days</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->lm_id}}</td>
                                   <td>{{$details->lm_leave_type}}</td>
                                   <td>{{$details->lm_level}}</td>
                                   <td>{{$details->lm_short}}</td>
                                   <td>{{$details->lm_no_leaves}}</td>
                                  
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
    <strong>Designed by <a href="#">Employee MAnagement.</a></strong>
  </footer>

  <div class="control-sidebar-bg"></div>
  </div>

<!-- ./wrapper -->
<div id="add_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Leave Type:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label for="name" class="control-label">Leave Type:*</label>
                    <input type="text" class="form-control" id="txtLeave" name="txtLeave" onkeypress="return isAlpha(event);" autofocus="autofocus">
                  </div>

                  <div class="form-group">
                        <label class="control-label">Level Of Designation:*</label>
                        <!-- <input type="text" class="form-control" id="txtLevel" name="txtLevel" list="level"> -->
                        <select class="form-control" id="txtLevel" name="txtLevel">
                          <option value="">Select Designation Level</option>
                          @foreach($lclDesignation as $lvlDesg)
                            <option value="{{ $lvlDesg->dl_name }}">{{ $lvlDesg->dl_name }}</option>
                          @endforeach
                        </select>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Short Name:*</label>
                    <input type="text" class="form-control" id="txtShort" name="txtShort">
                  </div>

                
                  <div class="form-group">
                    <label for="name" class="control-label">No of Leaves in Days:*</label>
                    <input type="text" class="form-control" id="txtDays" name="txtDays" onkeypress="return isNumber(event);">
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
                <h4 class="modal-title">Update Leave Type:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                  <div class="form-group">
                    <label for="name" class="control-label">Leave Type:*</label>
                    <input type="text" class="form-control" id="txtLeave1" name="txtLeave1" onkeypress="return isAlpha(event);" autofocus="autofocus">
                  </div>

                  <div class="form-group">
                        <label class="control-label">Level Of Designation:*</label>
                        <!-- <input type="text" class="form-control" id="txtLevel1" name="txtLevel1" list="level"> -->
                        <select class="form-control" id="txtLevel1" name="txtLevel1">
                          <option value="">Select Designation Level</option>
                          @foreach($lclDesignation as $lvlDesg)
                            <option value="{{ $lvlDesg->dl_name }}">{{ $lvlDesg->dl_name }}</option>
                          @endforeach
                        </select>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Short Name:*</label>
                    <input type="text" class="form-control" id="txtShort1" name="txtShort1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">No of Leaves in Days:*</label>
                    <input type="text" class="form-control" id="txtDays1" name="txtDays1" onkeypress="return isNumber(event);">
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
