
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | HOLIDAYS MASTER</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap-datetimepicker.css') }}">

  <!-- Theme style -->
  <link rel="stylesheet" href="{{ URL::asset('/css/theme.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/common.css') }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>

  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>

  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>

  <script>
     $(document).ready(function() {

      $('#txtDate').datepicker({
              format: "yyyy-mm-dd",
              autoclose : true
        });

          $("#btn_add").click(function() {

             if( $('#txtOccasion').val().trim().length <= 0 ){
                alert("Please Enter Occasion.");
                $('#txtOccasion').focus();
                return false;
              }

              if( $('#txtDate').val().trim().length <= 0 ){
                  alert("Please select Date.");
                  $('#txtDate').focus(); 
                  return false;
              }

              if( $('#txtDay').val().trim().length <= 0 ){
                  alert("Please Enter Day.");
                  $('#txtDay').focus(); 
                  return false;
              }

              $("#btn_add").prop("disabled", true);

              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

            if( $('#txtOccasion1').val().trim().length <=0 ){
              alert("Please Enter Occasion.");
              $('#txtOccasion1').focus();
              return false;
            }

            if( $('#txtDate1').val().trim().length <=0 ) {
                alert("Please select Date.");
                $('#txtDate1').focus(); 
                return false;
            }

            if( $('#txtDay1').val().trim().length <=0 ) {
                alert("Please Enter Day.");
                $('#txtDay1').focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.lh_id + "\" data-lh_occasion=\"" + row.lh_occasion + "\" data-lh_date=\"" + row.lh_date + "\" data-lh_day=\"" + row.lh_day + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.lh_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtOccasion1').val($(this).data("lh_occasion"));
                 $('#txtDate1').val($(this).data("lh_date"));
                 $('#txtDay1').val($(this).data("lh_day"));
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

                          $.post('delete/post/holidays_master', {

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
               formData.append('txtOccasion', $("#txtOccasion").val());
               formData.append('txtDate', $("#txtDate").val());
               formData.append('txtDay', $("#txtDay").val());

               $.ajax({
                  url: "{{ url('/insert/post/holidays_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Holiday saved successfully");
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "10") {
                        alert("Holiday already Present, Please try different one");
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
              formData.append('txtOccasion1', $("#txtOccasion1").val());
              formData.append('txtDate1', $("#txtDate1").val());
              formData.append('txtDay1', $("#txtDay1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/holidays_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Holiday Updated successfully");
                      location.reload();
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

          function refreshAdd(){
            $('#txtOccasion').val('');
            $('#txtDate').val('');
            $('#txtDay').val('');
            $('#txtOccasion').focus('');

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
        Holidays Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Holidays Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Holidays Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <div class="pull-left" style="display: inline-block;">
                  @if(Auth::user()->role === 3)
                    <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button>
                  @endif
                 </div>
               
                    <div class="well clearfix table-responsive" >
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="lh_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="lh_occasion">Occasion</th>
                              <th data-column-id="lh_date">Date</th>
                              <th data-column-id="lh_day">Day</th>
                              @if(Auth::user()->role === 3)
                                <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                              @endif
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->lh_id}}</td>
                                   <td>{{$details->lh_occasion}}</td>
                                   <td>{{$details->lh_date}}</td>
                                   <td>{{$details->lh_day}}</td>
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
                <h4 class="modal-title">Add Occasion:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                 <div class="form-group">
                    <label for="name" class="control-label">Occasion:*</label>
                    <input type="text" class="form-control" id="txtOccasion" name="txtOccasion" autofocus>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Date:*</label>
                    <input type="text" class="form-control" id="txtDate" name="txtDate">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Day:*</label>
                    <input type="text" class="form-control" id="txtDay" name="txtDay" onkeypress="return isAlpha(event);">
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
                <h4 class="modal-title">Update Occasion:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                  <div class="form-group">
                    <label for="name" class="control-label">Occasion:*</label>
                    <input type="text" class="form-control" id="txtOccasion1" name="txtOccasion1" autofocus>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Date:*</label>
                    <input type="text" class="form-control" id="txtDate1" name="txtDate1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Day:*</label>
                    <input type="text" class="form-control" id="txtDay1" name="txtDay1" onkeypress="return isAlpha(event);">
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
