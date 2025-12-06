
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
  <title>REGISTRATION | QUESTION MASTER </title>
  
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


<script type="text/javascript">


         $( document ).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-qm_id=\"" + row.qm_id + "\" data-qm_question=\"" + row.qm_question + "\" data-qm_option1=\"" + row.qm_option1 + "\" data-qm_option2=\"" + row.qm_option2 + "\" data-qm_option3=\"" + row.qm_option3 + "\" data-qm_option4=\"" + row.qm_option4 + "\" data-qm_option5=\"" + row.qm_option5 + "\" data-qm_chkbox_option=\"" + row.qm_chkbox_option + "\" data-qm_chkbox_comment=\"" + row.qm_chkbox_comment + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-qm_id=\"" + row.qm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               },
               "chkOptions": function(column, row) {
                  if(row.qm_chkbox_option == 1) {
                    return "Yes";
                  } else if(row.qm_chkbox_option == 0) {
                    return "No";
                  }
               },
               "chkComments": function(column, row) {
                  if(row.qm_chkbox_comment == 1) {
                    return "Yes";
                  } else if(row.qm_chkbox_comment == 0) {
                    return "No";
                  }
               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $('#edit_id').val($(this).data("qm_id"));
                 $('#txtQuestion1').val($(this).data("qm_question"));
                 $('#txtOption11').val($(this).data("qm_option1"));
                 $('#txtOption21').val($(this).data("qm_option2"));
                 $('#txtOption31').val($(this).data("qm_option3"));
                 $('#txtOption41').val($(this).data("qm_option4"));
                 $('#txtOption51').val($(this).data("qm_option5"));
                 $('#chkOption1').val($(this).data("qm_chkbox_option"));
                 $('#chkComment1').val($(this).data("qm_chkbox_comment"));
                 // alert($(this).data("qm_chkbox_option"));
                 if($(this).data("qm_chkbox_option") == 1) {
                    $("#chkOption1").prop("checked", true);
                 }
                 
                 if($(this).data("qm_chkbox_comment") == 1) {
                    $("#chkComment1").prop("checked", true);
                 }
                 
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

                          $.post('delete/post/question_master', {

                            id: $(this).data("row-qm_id"),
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
                
                refreshAdd();
                $('#add_model').modal('show');
            });

            $("#chkOption").click(function(){
              if($(this).prop("checked") == true) {
                $("#chkOption").val('1');
              } else if($(this).prop("checked") == false) {
                $("#chkOption").val('0');
              }
            });

            $("#chkComment").click(function(){
              if($(this).prop("checked") == true) {
                $("#chkComment").val('1');
              } else if($(this).prop("checked") == false) {
                $("#chkComment").val('0');
              }
            });

            $("#chkOption1").click(function(){
              if($(this).prop("checked") == true) {
                $("#chkOption1").val('1');
              } else if($(this).prop("checked") == false) {
                $("#chkOption1").val('0');
              }
            });

            $("#chkComment1").click(function(){
              if($(this).prop("checked") == true) {
                $("#chkComment1").val('1');
              } else if($(this).prop("checked") == false) {
                $("#chkComment1").val('0');
              }
            });
            
            $("#btn_add").click(function() {

              if( $('#txtQuestion').val().trim().length <=0 ){
                  alert("Please Enter Question");
                  $('#txtQuestion').focus();
                  return false;
              }

              $("#btn_add").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

              if( $('#txtQuestion1').val().trim().length <=0 ){
                  alert("Please Enter Question");
                  $('#txtQuestion1').focus();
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
               formData.append("txtQuestion", $('#txtQuestion').val());
               formData.append("txtOption1", $('#txtOption1').val());
               formData.append("txtOption2", $('#txtOption2').val());
               formData.append("txtOption3", $('#txtOption3').val());
               formData.append("txtOption4", $('#txtOption4').val());
               formData.append("txtOption5", $('#txtOption5').val());
               formData.append("chkOption", $('#chkOption').val());
               formData.append("chkComment", $('#chkComment').val());

               $.ajax({
                  url: "{{ url('/insert/post/question_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Question saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else{
                        alert("This Question is Already Exits.");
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
               formData.append("txtQuestion1", $('#txtQuestion1').val());
               formData.append("txtOption11", $('#txtOption11').val());
               formData.append("txtOption21", $('#txtOption21').val());
               formData.append("txtOption31", $('#txtOption31').val());
               formData.append("txtOption41", $('#txtOption41').val());
               formData.append("txtOption51", $('#txtOption51').val());
               formData.append("chkOption1", $('#chkOption1').val());
               formData.append("chkComment1", $('#chkComment1').val());
               formData.append("id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/question_master') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      if(response == 10) {
                      alert("Question Updated successfully");
                      $("#btn_edit").prop("disabled", false);

                      location.reload();
                      $('#edit_model').modal('hide');
                    } else{
                        alert("This Question is Already Exits.");
                          location.reload();
                        $('#edit_model').modal('hide');
                     }
                     
                  }
              });
             }
            }

        function refreshAdd() {

          $("#txtQuestion").val(""); 
          $("#txtOption1").val("");     
          $("#chkOption").val("");     
          $("#chkComment").val("");     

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
        Question Master 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Question Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Question Master</h3>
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
                              <th data-column-id="qm_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="qm_question">Question</th>
                              <th data-column-id="qm_option1">Option1</th>
                              <th data-column-id="qm_option2">Option2</th>
                              <th data-column-id="qm_option3">Option3</th>
                              <th data-column-id="qm_option4">Option4</th>
                              <th data-column-id="qm_option5">Option5</th>
                              <th data-column-id="qm_chkbox_option" data-formatter="chkOptions">Options Cheked</th>
                              <th data-column-id="qm_chkbox_comment" data-formatter="chkComments">Comment Checked</th>

                            <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->qm_id}}</td>
                                   <td>{{$details->qm_question}}</td>
                                   <td>{{$details->qm_option1}}</td>
                                   <td>{{$details->qm_option2}}</td>
                                   <td>{{$details->qm_option3}}</td>
                                   <td>{{$details->qm_option4}}</td>
                                   <td>{{$details->qm_option5}}</td>
                                   <td>{{$details->qm_chkbox_option}}</td>
                                   <td>{{$details->qm_chkbox_comment}}</td>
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
                <h4 class="modal-title">Add Question</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label class="control-label">Question:*</label>
                    <input type="text" class="form-control" id="txtQuestion" name="txtQuestion" autofocus>
                  </div>

                  <div class="row">

                    <div class="col-sm-4 form-group">
                      <label class="control-label">Option1:</label>
                      <input type="text" class="form-control" id="txtOption1" name="txtOption1" autofocus>
                   </div>

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option2:</label>
                      <input type="text" class="form-control" id="txtOption2" name="txtOption2" autofocus>
                   </div>

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option3:</label>
                      <input type="text" class="form-control" id="txtOption3" name="txtOption3" autofocus>
                   </div>
               

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option4:</label>
                      <input type="text" class="form-control" id="txtOption4" name="txtOption4" autofocus>
                   </div>

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option5:</label>
                      <input type="text" class="form-control" id="txtOption5" name="txtOption5" autofocus>
                   </div>

                    <div class="col-sm-4 form-group" style="position: relative; top: 27px;">
                      <label class="control-label">Include Options:</label>
                      <input type="checkbox" id="chkOption" name="chkOption" value="0">
                   </div>
                  </div>
                
                  
                    <div class="row">
                     <div class="col-sm-12">
                      <div class="col-sm-6 form-group">
                        <label class="control-label">Include Comment Box</label>
                        <input type="checkbox" id="chkComment" name="chkComment" value="0">
                     </div>
                   </div>
                   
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


<div id="edit_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Question</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                    <label class="control-label">Question:*</label>
                    <input type="text" class="form-control" id="txtQuestion1" name="txtQuestion1" autofocus>
                  </div>

                  <div class="row">
                    <div class="form-group">
                    <div class="col-sm-4">
                      <label class="control-label">Option1:</label>
                      <input type="text" class="form-control" id="txtOption11" name="txtOption11" autofocus>
                   </div>

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option2:</label>
                      <input type="text" class="form-control" id="txtOption21" name="txtOption21" autofocus>
                   </div>

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option3:</label>
                      <input type="text" class="form-control" id="txtOption31" name="txtOption31" autofocus>
                   </div>
               

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option4:</label>
                      <input type="text" class="form-control" id="txtOption41" name="txtOption41" autofocus>
                   </div>

                   <div class="col-sm-4 form-group">
                      <label class="control-label">Option5:</label>
                      <input type="text" class="form-control" id="txtOption51" name="txtOption51" autofocus>
                   </div>

                    <div class="col-sm-4 form-group" style="position: relative; top: 27px;">
                      <label class="control-label">Include Options:</label>
                      <input type="checkbox" id="chkOption1" name="chkOption1" value="0">
                   </div>
                  </div>
                
                  
                    <div class="row">
                     <div class="col-sm-12">
                      <div class="col-sm-6 form-group">
                        <label class="control-label">Include Comment Box</label>
                        <input type="checkbox" id="chkComment1" name="chkComment1" value="0">
                     </div>
                   </div>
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