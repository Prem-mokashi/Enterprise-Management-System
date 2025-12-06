
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
<script type="text/javascript">
</script>

  <!--
    ====================================
      Designed By : Infy SKY Team
      Author      : Santosh Yadav
    ====================================
  -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>REGISTRATION | OCCUPATION MASTER </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

  <!-- DataTables -->
  <link rel="stylesheet" href="{{ URL::asset('/plugins/datatables/dataTables.bootstrap.css') }}">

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

<style type="text/css">
       
        #spanOccupation {
          color: red;
          display: none;
        }

        #spanOccupation1 {
          color: red;
          display: none;
        }

    </style>
<script type="text/javascript">


         $( document ).ready(function() {
          $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
          });

           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-oc_id=\"" + row.oc_id + "\" data-oc_occupation=\"" + row.oc_occupation + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-oc_id=\"" + row.oc_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $("#spanOccupation1").css("display","none");
                 $('#edit_id').val($(this).data("oc_id"));
                 $('#txtOccupation1').val($(this).data("oc_occupation"));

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

                          $.post('delete/post/occupation_master', {

                            id: $(this).data("row-oc_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful.');
                        location.reload();

                    }
                });

             });

            $("#command-add").click(function() {
                $("#spanOccupation").css("display","none");
                refreshAdd();
                $('#add_model').modal('show');
            });
            
            $("#btn_add").click(function() {

              if( $('#txtOccupation').val().trim().length <=0 ){
                  alert("Please Enter Occupation");
                  $('#txtOccupation').focus();
                  return false;
              } 
              $("#btn_add").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

               if( $('#txtOccupation1').val().trim().length <=0 ){
                  alert("Please Enter Occupation");
                  $('#txtOccupation1').focus();
                  return false;
              }
              $("#btn_edit").prop("disabled", true);

                ajaxAction("edit");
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
               formData.append("txtOccupation", $('#txtOccupation').val());

               $.ajax({
                  url: "{{ url('/insert/post/occupation_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Occupation saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else{
                        alert("This Occupation is Already Exits.");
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
              formData.append("txtOccupation1", $('#txtOccupation1').val());
              formData.append("id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/occupation_master') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      if(response == 10) {
                      alert("Occupation Updated successfully");
                      $("#btn_edit").prop("disabled", false);

                      location.reload();
                      $('#edit_model').modal('hide');
                    } else{
                        alert("This Occupation is Already Exits.");
                          location.reload();
                        $('#edit_model').modal('hide');
                     }  
                  }
              });
             }
            }

  function refreshAdd() {

      $("#txtOccupation").val("");     
      $("#txtOccupation").focus();     
  }
</script>

</head>
<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">

 @include('layouts.nav_url')
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Occupation Master
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Occupation Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Occupation Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

<div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                  <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              
                              <th data-column-id="sl_no">Sl No</th>
                              <th data-column-id="oc_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="oc_occupation">Occupation</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->oc_id}}</td>
                                   <td>{{$details->oc_occupation}}</td>
                                </tr>
                                @endforeach
                        </tbody>    
                        </table>

                 </div>
               </div>
  
            </div>
            <!-- /.box-body 
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
    </div>
      <!-- /.row -->
  </section>
    <!-- /.content -->
</div>

                <footer class="main-footer">
                    <div class="pull-right hidden-xs">
                        <b>Version</b> 1.0.0
                    </div>
                    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
                </footer>
 <!--  Add the sidebar's background. This div must be placed
       immediately after the control sidebar
  <div class="control-sidebar-bg"></div>
</div>

<!-- ./wrapper -->

<div class="control-sidebar-bg"></div>
            </div>

<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Occupation</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                  <label class="control-label">Occupation:*</label>
                  <input type="text" class="form-control" id="txtOccupation" name="txtOccupation" autofocus onkeypress="return isAlpha(event);">
                  <span id="spanOccupation">Please Fill the Required Field *</span>
                  </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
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
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Occupation</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                  <label class="control-label">Occupation:*</label>
                  <input type="text" class="form-control" id="txtOccupation1" name="txtOccupation1" autofocus>
                  <span id="spanOccupation1">Please Fill the Required Field *</span>
                  </div>

                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btn_edit" class="btn btn-primary" value="clear">Update</button>
                 </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>