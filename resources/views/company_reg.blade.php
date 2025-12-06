<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport">

    <title> BILL LARAVEL | COMPANY REGISTRATION</title>
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ URL::asset('css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('css/jquery.bootgrid.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ URL::asset('css/font-awesome.min.css') }}">
    
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ URL::asset('css/ionicons.min.css') }}">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ URL::asset('css/theme.css') }}">

    <link rel="stylesheet" href="{{ URL::asset('css/common.css') }}">

    <!-- jQuery 2.2.0 -->
    <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

    <!-- Bootstrap 3.3.6 -->
    <script src="{{ URL::asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ URL::asset('js/jquery.bootgrid.min.js') }}"></script>
    <script src="{{ URL::asset('js/app.min.js') }}"></script>
    <script src="{{ URL::asset('js/common.js') }}"></script>
    <script src="{{ URL::asset('/js/base64.js') }}"></script>
    <script src="{{ URL::asset('/js/aes.js') }}"></script>

        <script>
         $( document ).ready(function() {
           $("#dataRecord").bootgrid({
             caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.cr_id + "\" data-cr_owner_name=\"" + row.cr_owner_name + "\" data-cr_mobile_no=\"" + row.cr_mobile_no + "\" data-cr_company_name=\"" + row.cr_company_name + "\" data-cr_place=\"" + row.cr_place + "\" data-cr_address_line1=\"" + row.cr_address_line1 + "\" data-cr_address_line2=\"" + row.cr_address_line2 + "\" data-cr_contact_no=\"" + row.cr_contact_no + "\" data-cr_email_id=\"" + row.cr_email_id + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.cr_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {
                 $('#edit_id').val($(this).data("id"));
                 $('#txtOwnerName1').val($(this).data("cr_owner_name"));
                 $('#txtMobileNo1').val($(this).data("cr_mobile_no"));
                 $('#txtCompanyName1').val($(this).data("cr_company_name"));
                 $('#txtPlace1').val($(this).data("cr_place"));
                 $('#txtAddressLine2').val($(this).data("cr_address_line1"));
                 $('#txtAddressLine22').val($(this).data("cr_address_line2"));
                 $('#txtContactNo1').val($(this).data("cr_contact_no"));
                 $('#txtEmailID1').val($(this).data("cr_email_id"));

                 // var lclMainDate = new Date();
                 // var lclYear = lclMainDate.getFullYear();
                 // var lclMonth1 = lclMainDate.getMonth();
                 // var lclDate1 = lclMainDate.getDate();
                 // var lclHours1 = lclMainDate.getHours();
                 // var lclMinutes1 = lclMainDate.getMinutes();
                 // var lclSeconds1 = lclMainDate.getSeconds();
                 // // 2020-03-29 13:49:32

                 // var lclMonth = lclMonth1 < 10 ? "0"+lclMonth1 : lclMonth1;
                 // var lclDate = lclDate1 < 10 ? "0"+lclDate1 : lclDate1;
                 // var lclHours = lclHours1 < 10 ? "0"+lclHours1 : lclHours1;
                 // var lclMinutes = lclMinutes1 < 10 ? "0"+lclMinutes1 : lclMinutes1;
                 // var lclSeconds = lclSeconds1 < 10 ? "0"+lclSeconds1 : lclSeconds1;

                 // var lclFinalDate = lclYear+"-"+lclMonth+"-"+lclDate+" "+lclHours+":"+lclMinutes+":"+lclSeconds;
                 // alert(lclFinalDate);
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

                          $.post('delete/post/company_reg', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback),
                            // $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
                        location.reload();
                    }
                });

             });

            $("#command-add").click(function() {
                // $("#spanCourseName").css("display","none");
                $('#add_model').modal('show');
                $("#txtOwnerName").focus();
            });
            
            $("#btn_add").click(function() {

              if( $('#txtOwnerName').val().trim().length <=0 ){
                  alert("Please Enter Owner Name");
                  $('#txtOwnerName').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().trim().length <=0 ){
                  alert("Please Enter Mobile Number");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().length < 10 ){
                  alert("Please Enter 10 Digits of Mobile Number");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtCompanyName').val().trim().length <=0 ){
                  alert("Please Enter Company Name");
                  $('#txtCompanyName').focus();
                  return false;
              }

              if( $('#txtPlace').val().trim().length <=0 ){
                  alert("Please Enter Place Name");
                  $('#txtPlace').focus();
                  return false;
              }

              if( $('#txtAddressLine1').val().trim().length <=0 ){
                  alert("Please Enter Address Line 1");
                  $('#txtAddressLine1').focus();
                  return false;
              }

              if( $('#txtAddressLine11').val().trim().length <=0 ){
                  alert("Please Enter Address Line 2");
                  $('#txtAddressLine11').focus();
                  return false;
              }

              if( $('#txtContactNo').val().trim().length <=0 ){
                  alert("Please Enter Contact Number");
                  $('#txtContactNo').focus();
                  return false;
              }

              if( $('#txtEmailID').val().trim().length <=0 ){
                  alert("Please Enter Email ID");
                  $('#txtEmailID').focus();
                  return false;
              }
              
              $("#btn_add").prop("disabled", true);
                ajaxAction("add");
            });

            $("#btn_edit").click(function() {

              if( $('#txtOwnerName1').val().trim().length <=0 ){
                  alert("Please Enter Owner Name");
                  $('#txtOwnerName1').focus();
                  return false;
              }

              if( $('#txtMobileNo1').val().trim().length <=0 ){
                  alert("Please Enter Mobile Number");
                  $('#txtMobileNo1').focus();
                  return false;
              }

              if( $('#txtCompanyName1').val().trim().length <=0 ){
                  alert("Please Enter Company Name");
                  $('#txtCompanyName1').focus();
                  return false;
              }

              if( $('#txtPlace1').val().trim().length <=0 ){
                  alert("Please Enter Place Name");
                  $('#txtPlace1').focus();
                  return false;
              }

              if( $('#txtAddressLine2').val().trim().length <=0 ){
                  alert("Please Enter Address Line 1");
                  $('#txtAddressLine2').focus();
                  return false;
              }

              if( $('#txtAddressLine22').val().trim().length <=0 ){
                  alert("Please Enter Address Line 2");
                  $('#txtAddressLine22').focus();
                  return false;
              }

              if( $('#txtContactNo1').val().trim().length <=0 ){
                  alert("Please Enter Contact Number");
                  $('#txtContactNo1').focus();
                  return false;
              }

              if( $('#txtEmailID1').val().trim().length <=0 ){
                  alert("Please Enter Email ID");
                  $('#txtEmailID1').focus();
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
               formData.append("txtOwnerName", $("#txtOwnerName").val());
               formData.append("txtMobileNo", $("#txtMobileNo").val());
               formData.append("txtCompanyName", $("#txtCompanyName").val());
               formData.append("txtPlace", $("#txtPlace").val());
               formData.append("txtAddressLine1", $("#txtAddressLine1").val());
               formData.append("txtAddressLine11", $("#txtAddressLine11").val());
               formData.append("txtContactNo", $("#txtContactNo").val());
               formData.append("txtEmailID", $("#txtEmailID").val());

               $.ajax({
                  url: "{{ url('/insert/post/company_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Company Details saved successfully, Thank you!!!");
                        $("#btn_add").prop("disabled", false);
                        location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else {
                        alert("Service already Present, Please try Different Service");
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
                formData.append("txtOwnerName1", $("#txtOwnerName1").val());
                formData.append("txtMobileNo1", $("#txtMobileNo1").val());
                formData.append("txtCompanyName1", $("#txtCompanyName1").val());
                formData.append("txtPlace1", $("#txtPlace1").val());
                formData.append("txtAddressLine2", $("#txtAddressLine2").val());
                formData.append("txtAddressLine22", $("#txtAddressLine22").val());
                formData.append("txtContactNo1", $("#txtContactNo1").val());
                formData.append("txtEmailID1", $("#txtEmailID1").val());
                formData.append("id", $("#edit_id").val());
                
               $.ajax({
                  url: "{{ url('/update/post/company_reg') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Company Details Updated successfully, Thank You!!!");
                      $("#btn_edit").prop("disabled", false);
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
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Admin Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Company Registration</li>
      </ol>
    </section>
    <!-- <a href="https://web.whatsapp.com/send?text=www.google.com" target="_blank" data-action="share/whatsapp/share">Share via Whatsapp web</a> -->

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i>Company Registration</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">

                      <div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style=" z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                        <!-- <div id="tag_container"> -->
                        <div class="well clearfix table-responsive">
                          <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" data-toggle="bootgrid">
                             <thead>
                                <tr>
                                   <th data-column-id="sl_no">sl no</th>
                                   <th data-column-id="cr_id" data-type="numeric" data-order="desc" data-visible="false">Id</th>
                                   <th data-column-id="cr_owner_name">Owner Name</th>
                                   <th data-column-id="cr_mobile_no">Mobile No</th>
                                   <th data-column-id="cr_company_name">Company Name</th>
                                   <th data-column-id="cr_place">Place</th>
                                   <th data-column-id="cr_address_line1">Address1</th>
                                   <th data-column-id="cr_address_line2">Address2</th>
                                   <th data-column-id="cr_contact_no">Contact No</th>
                                   <th data-column-id="cr_email_id">Email ID</th>
                                   <th data-column-id="actions" data-formatter="actions" data-sortable="false">Actions</th>
                                </tr>
                             </thead>
                             <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->cr_id}}</td>
                                   <td>{{$details->cr_owner_name}}</td>
                                   <td>{{$details->cr_mobile_no}}</td>
                                   <td>{{$details->cr_company_name}}</td>
                                   <td>{{$details->cr_place}}</td>
                                   <td>{{$details->cr_address_line1}}</td>
                                   <td>{{$details->cr_address_line2}}</td>
                                   <td>{{$details->cr_contact_no}}</td>
                                   <td>{{$details->cr_email_id}}</td>
                                  
                                </tr>
                                @endforeach
                             </tbody>
                            </table>
                            
                        <!-- </div> -->

                    <!-- </div> -->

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

<div id="add_model" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog" style="width: 60%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Company</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset">
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label for="name" class="control-label">Owner Name:*</label>
                    <input type="text" class="form-control" id="txtOwnerName" name="txtOwnerName" autofocus="autofocus">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Mobile Number:*</label>
                    <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Company Name:*</label>
                    <input type="text" class="form-control" id="txtCompanyName" name="txtCompanyName">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Place:*</label>
                    <input type="text" class="form-control" id="txtPlace" name="txtPlace">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Address Line1:*</label>
                    <input type="text" class="form-control" id="txtAddressLine1" name="txtAddressLine1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Address Line2:*</label>
                    <input type="text" class="form-control" id="txtAddressLine11" name="txtAddressLine11">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Contact Number:*</label>
                    <input type="text" class="form-control" id="txtContactNo" name="txtContactNo" onkeypress="return isNumber(event);" maxlength="11">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Email ID:*</label>
                    <input type="text" class="form-control" id="txtEmailID" name="txtEmailID">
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
    <div class="modal-dialog" style="width: 60%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Company Details</h4>
            </div>
            <div class="modal-body">
                 <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                    <label for="name" class="control-label">Owner Name:*</label>
                    <input type="text" class="form-control" id="txtOwnerName1" name="txtOwnerName1" autofocus="autofocus">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Mobile Number:*</label>
                    <input type="text" class="form-control" id="txtMobileNo1" name="txtMobileNo1" onkeypress="return isNumber(event);" maxlength="10">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Company Name:*</label>
                    <input type="text" class="form-control" id="txtCompanyName1" name="txtCompanyName1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Place:*</label>
                    <input type="text" class="form-control" id="txtPlace1" name="txtPlace1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Address Line1:*</label>
                    <input type="text" class="form-control" id="txtAddressLine2" name="txtAddressLine2">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Address Line2:*</label>
                    <input type="text" class="form-control" id="txtAddressLine22" name="txtAddressLine22">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Contact Number:*</label>
                    <input type="text" class="form-control" id="txtContactNo1" name="txtContactNo1" onkeypress="return isNumber(event);" maxlength="11">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Email ID:*</label>
                    <input type="text" class="form-control" id="txtEmailID1" name="txtEmailID1">
                  </div>
                  
                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_edit" class="btn btn-primary">Update</button>
                  </div>
            </form>
          </div>
        </div>
      </div>
    </div>

</body>

</html>