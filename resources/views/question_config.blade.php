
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
  <title>REGISTRATION | QUESTION CONFIGURATION </title>
  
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
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>


  <script type="text/javascript">

         $( document ).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return  "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-con_id=\"" + row.con_id + "\"><span class=\"fa fa-trash-o\"></span></button>";     
               },
               "regType": function(column, row) {
                  if(row.con_reg_type == 1) {
                    return "Course Registration";
                  } else if(row.con_reg_type == 2) {
                    return "Internship Registration";
                  } else if(row.con_reg_type == 3) {
                    return "Project Registration";
                  } else if(row.con_reg_type == 4) {
                    return "Workshop Registration";
                  }
               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $('#edit_id').val($(this).data("con_id"));
                 $('#selRegType1').val($(this).data("con_reg_type"));
                 $('#selTitle1').val($(this).data("con_title"));
                 $('#txtQuestion1').val($(this).data("con_question"));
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

                          $.post('delete/post/question_config', {

                            id: $(this).data("row-con_id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful.');
                        location.reload();

                    }
                });

              $("#selRegType").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selRegType', $("#selRegType").val());

               $.ajax({
                  url: "{{ url('/select/post/question_config') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    var key = lclAppKey;
                    var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                    var encrypted_json = JSON.parse(Base64.decode(response));

                    var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                 iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                          });
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    var pos = lclDecryptedStr.indexOf("{");
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    var lclJSON = JSON.parse(strImgSrc);
                    // console.log(lclJSON.data);
                    $("#selTitle").empty();
                    $("#tableTitle tr:gt(0)").remove();
                    $('#selTitle').append($('<option />').val("").html("Select Title"));

                    //appending question to table
                      for(var i = 0; i < lclJSON.data.length; i++) {
                        var j = i+1;
                        $('#selTitle').append($('<option />').val(lclJSON.data[i].title).html(lclJSON.data[i].title));

                      }

                      for(var i = 0; i < lclJSON.questions.length; i++) {
                        var j = i+1;                       
                        $("#tableTitle").append("<tr><td>"+j+"</td><td>"+"<input type ='checkbox' id='checkbox"+j+"' value='"+lclJSON.questions[i].qm_question+"'"+"</td><td>"+lclJSON.questions[i].qm_question+"</td></tr>");
                      }
                  }
                });
               });

          $("#selRegType1").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

               var formData = new FormData();
               formData.append('selRegType1', $("#selRegType1").val());

               $.ajax({
                  url: "{{ url('/select/post/question_config') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                    var key = lclAppKey;
                    var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                    var encrypted_json = JSON.parse(Base64.decode(response));

                    var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                 iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                          });
                    lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                    var pos = lclDecryptedStr.indexOf("{");
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    var lclJSON = JSON.parse(strImgSrc);
                    $("#selTitle1").empty();
                    $("#tableTitle1 tr:gt(0)").remove();
                    $('#selTitle1').append($('<option />').val("").html("Select Title"));
                      for(var i = 0; i < lclJSON.data.length; i++) {
                        var j = i+1;
                        var lclQuestion = $('#txtQuestion1').val();
                                var array = lclQuestion.split(",");

                                $.each(array,function(i) {
                                  // alert(array[i]);
                                $("input[type=checkbox][value='"+array[i]+"']").prop('checked',true);
                                 $('#selTitle1').append($('<option />').val(lclJSON.data[i].title).html(lclJSON.data[i].title));

                                });
                      }

                      for(var i = 0; i < lclJSON.questions.length; i++) {
                        var j = i+1;
                        
                        $("#tableTitle1").append("<tr><td>"+j+"</td><td>"+"<input type ='checkbox' id='checkbox1"+j+"' value='"+lclJSON.questions[i].qm_question+"'"+"</td><td>"+lclJSON.questions[i].qm_question+"</td></tr>");
                      }
                  }
                });
               });

             });

            $("#command-add").click(function() {
                $("#spanCollageName").css("display","none");
                $("#spanCollageAddress").css("display","none");
                $("#spanEmail").css("display","none");
                $("#spanPhone").css("display","none");  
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

              $("#tableTitle input:checked").each(function() {
                if($("#txtQuestions").val() != "") {
                  $("#txtQuestions").val($("#txtQuestions").val() + "[]" +$(this).attr('value'));
                } else {
                  $("#txtQuestions").val($(this).attr('value'));
                }
              });
            
            $("#btn_add").prop("disabled", true);

                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

               $("#tableTitle1 input:checked").each(function() {

                  if($("#txtQuestions1").val() != "") {
                    $("#txtQuestions1").val($("#txtQuestions1").val() + "[]" +$(this).attr('value'));
                  } else {
                    $("#txtQuestions1").val($(this).attr('value'));
                  }
                
                });

              if( $('#txtQuestion1').val().trim().length <= 0 ) {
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
               formData.append("selRegType", $('#selRegType').val());
               formData.append("selTitle", $('#selTitle').val());

               formData.append("txtQuestions", $('#txtQuestions').val());
               formData.append("txtOption1", $('#txtOption1').val());
               formData.append("txtOption2", $('#txtOption2').val());
               formData.append("txtOption3", $('#txtOption3').val());
               formData.append("txtOption4", $('#txtOption4').val());
               formData.append("txtOption5", $('#txtOption5').val());
               formData.append("chkOption", $('#chkOption').val());

               $.ajax({
                  url: "{{ url('/insert/post/question_config') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#btn_add").prop("disabled", false);

                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     }
                     //  else{
                     //    alert("This Question is Already Exits.");
                     //    $("#dataRecord").bootgrid('reload');
                     //    $('#add_model').modal('hide');
                     // }

                  }
              });

             } else {

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });
                
               var formData = new FormData();
               formData.append("selRegType1", $('#selRegType1').val());
               formData.append("selTitle1", $('#selTitle1').val());
               formData.append("txtQuestion1", $('#txtQuestion1').val());
               formData.append("txtOption11", $('#txtOption11').val());
               formData.append("txtOption21", $('#txtOption21').val());
               formData.append("txtOption31", $('#txtOption31').val());
               formData.append("txtOption41", $('#txtOption41').val());
               formData.append("txtOption51", $('#txtOption51').val());
               formData.append("chkOption1", $('#chkOption1').val());
               formData.append("id", $("#edit_id").val());
               $.ajax({
                  url: "{{ url('/update/post/question_config') }}",
                  method: 'post',
                  data: {
                      formData
                  },
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      if(response == 10) {
                      alert("Data Updated successfully");
                      $("#btn_edit").prop("disabled", false);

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
        QUESTION CONFIGURATION
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">QUESTION CONFIGURATION</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Question Configuration</h3>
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
                              <th data-column-id="con_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">Id</th>
                              <th data-column-id="con_reg_type" data-formatter="regType">Registration Type</th>
                              <th data-column-id="con_title">Title</th>
                              <th data-column-id="con_question">Question</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$sl_no++}}</td>
                                   <td>{{$details->con_id}}</td>
                                   <td>{{$details->con_reg_type}}</td>
                                   <td>{{$details->con_title}}</td>
                                   <td>{{$details->con_question}}</td>   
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

<div class="control-sidebar-bg"></div>
</div>

<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog" style="width: 80%">
        <div class="modal-content" >
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Question Configuration</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                <input type="hidden" value="add" name="action" id="action">

              <div class="row col-sm-12">
                <div class="form-group col-sm-6">
                  <label class="control-label">Registration Type:*</label>
                  <select class="form-control" name="selRegType" id="selRegType">
                    <option value="">Select Registration Type</option>
                    <option value="1">Course Registration</option>
                    <option value="2">Internship Registration</option>
                    <option value="3">Project Registration</option>
                    <option value="4">Workshop Registration</option>
                  </select>
                </div>

                <div class="form-group col-sm-6">
                  <label class="control-label">Select Title:*</label>
                  <select class="form-control" name="selTitle" id="selTitle">
                    <option value="">Select Title</option>
                  </select>
                </div>
              </div>

                <input type="hidden" id="txtQuestions">

                <div class="form-group">
                  <table id="tableTitle" class="table">
                    <th>Sl.No</th>
                    <th>Select</th>
                    <th>Questions</th>
                    </table>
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
                    <label class="control-label">Registration Type:*</label>
                    <select class="form-control" name="selRegType1" id="selRegType1">
                        <option value="">Select Registration Type</option>
                        <option value="1">Course Registration</option>
                        <option value="2">Internship Registration</option>
                        <option value="3">Project Registration</option>
                        <option value="4">Workshop Registration</option>
                    </select>
                  </div>

                  <input type="hidden" id="txtQuestions1">

                  <div class="form-group">
                    <label class="control-label">Select Title:*</label>
                      <select class="form-control" name="selTitle1" id="selTitle1">
                        <option value="">Select Title</option>
                      </select>
                  </div>

                  <div class="form-group">
                    <table id="tableTitle1" class="table">
                      <th>Sl.No</th>
                      <th>Select</th>
                      <th>Questions</th>
                    </table>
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