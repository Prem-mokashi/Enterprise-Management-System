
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
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>COMPONENTS | ACCOUNT MASTER </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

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
  <script type="text/javascript">

  $( document ).ready(function() {
           
           $( "#btn_add" ).click(function() {

              if( $('#txtAccHolderName').val().trim().length <=0 ){
                  alert("Please Enter Account Holder Name.");
                  $('#txtAccHolderName').focus();
                  return false;
              }

              if( $('#txtBankName').val().trim().length <=0 ){
                  alert("Please Enter Bank Name.");
                  $('#txtBankName').focus();
                  return false;
              }


              if( $('#txtBranchName').val().trim().length <=0 ){
                  alert("Please Enter Branch Name.");
                  $('#txtBranchName').focus();
                  return false;
              }

              if( $('#txtAccType').val().trim().length <=0 ){
                  alert("Please Enter Account Type.");
                  $('#txtAccType').focus();
                  return false;
              }

              if( $('#txtAccNo').val().trim().length <=0 ){
                  alert("Please Enter Account Number.");
                  $('#txtAccNo').focus();
                  return false;
              }

              if( $('#txtIfscCode').val().trim().length <=0 ){
                  alert("Please Enter IFSC Code.");
                  $('#txtIfscCode').focus();
                  return false;
              }

                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#txtAccHolderName1').val().trim().length <=0 ){
                alert("Please Enter Account Holder Name.");
                $('#txtAccHolderName1').focus();
                return false;
            }

            if( $('#txtBankName1').val().trim().length <=0 ){
                alert("Please Enter Bank Name.");
                $('#txtBankName1').focus();
                return false;
            }

            if( $('#txtBranchName1').val().trim().length <=0 ){
                alert("Please Enter Branch Name.");
                $('#txtBranchName1').focus();
                return false;
            }

            if( $('#txtAccType1').val().trim().length <=0 ){
                alert("Please Enter Account Type.");
                $('#txtAccType1').focus();
                return false;
            }

            if( $('#txtAccNo1').val().trim().length <=0 ){
                alert("Please Enter Account Number.");
                $('#txtAccNo1').focus();
                return false;
            }

            if( $('#txtIfscCode1').val().trim().length <=0 ){
                alert("Please Enter IFSC Code.");
                $('#txtIfscCode1').focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.am_id + "\" data-holdername=\"" + row.am_holder_name + "\" data-bankname=\"" + row.am_bank_name + "\" data-branchname=\"" + row.am_branch_name + "\" data-acctype=\"" + row.am_account_type + "\" data-accno=\"" + row.am_account_no + "\" data-ifsc=\"" + row.am_ifsc_code + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.am_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 $('#txtAccHolderName1').val($(this).data("holdername"));
                 $('#txtBankName1').val($(this).data("bankname"));
                 $('#txtBranchName1').val($(this).data("branchname"));
                 $('#txtAccType1').val($(this).data("acctype"));
                 $('#txtAccNo1').val($(this).data("accno"));
                 $('#txtIfscCode1').val($(this).data("ifsc"));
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

                          $.post('delete/post/account_master', {

                            id: $(this).data("row-id"),
                          }
                          ,function() {
                            // when ajax returns (callback), 
                            $("#dataRecord").bootgrid('reload');
                          });
                        alert('Delete Successful:');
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
                  url: "{{ url('/insert/post/account_master') }}",
                  method: 'post',
                  data: {
                     holdername: $('#txtAccHolderName').val(),
                     bankname: $('#txtBankName').val(),
                     branchname: $('#txtBranchName').val(),
                     acctype: $('#txtAccType').val(),
                     accno: $('#txtAccNo').val(),
                     ifsc: $('#txtIfscCode').val(),
                  },
                  success: function(response) {

                     if(response == 1) {
                        alert("Data saved successfully");
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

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
                  url: "{{ url('/update/post/account_master') }}",
                  method: 'post',
                  data: {
                     txtAccHolderName1: $('#txtAccHolderName1').val(),
                     txtBankName1: $('#txtBankName1').val(),
                     txtBranchName1: $('#txtBranchName1').val(),
                     txtAccType1: $('#txtAccType1').val(),
                     txtAccNo1: $('#txtAccNo1').val(),
                     txtIfscCode1: $('#txtIfscCode1').val(),
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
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
        Account
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Account</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Account Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

                  <div class="pull-left" style="display: inline-block; z-index: 999;"><button type="button" class="btn btn-xs btn-primary" style="z-index: 999;" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div>
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">

                          <thead>
                            <tr>
                              <!-- <th data-column-id="sl_no">Sl No</th> -->
                              <th data-column-id="am_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;">Id</th>
                              <th data-column-id="am_holder_name">Account Holder Name</th>
                              <th data-column-id="am_bank_name">Bank Name</th>
                              <th data-column-id="am_branch_name">Branch Name</th>
                              <th data-column-id="am_account_type">Account Type</th>
                              <th data-column-id="am_account_no">Account No</th>
                              <th data-column-id="am_ifsc_code">IFSC Code</th>

                            <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>
                          </thead>
                           <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->am_id}}</td>
                                   <td>{{$details->am_holder_name}}</td>
                                   <td>{{$details->am_bank_name}}</td>
                                   <td>{{$details->am_branch_name}}</td>
                                   <td>{{$details->am_account_type}}</td>
                                   <td>{{$details->am_account_no}}</td>
                                   <td>{{$details->am_ifsc_code}}</td>
                                  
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
                <h4 class="modal-title">Add Account Info</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                    <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                    <label for="name" class="control-label">Account Holder Name:*</label>
                    <input type="text" class="form-control" id="txtAccHolderName" name="txtAccHolderName" autofocus="autofocus">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Bank Name:*</label>
                    <input type="text" class="form-control" id="txtBankName" name="txtBankName">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Branch Name:*</label>
                    <input type="text" class="form-control" id="txtBranchName" name="txtBranchName">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Account Type:*</label>
                    <input type="text" class="form-control" id="txtAccType" name="txtAccType">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Account No:*</label>
                    <input type="text" class="form-control" id="txtAccNo" name="txtAccNo">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">IFSC Code:*</label>
                    <input type="text" class="form-control" id="txtIfscCode" name="txtIfscCode">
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


<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true" value="clear">&times;</button>
                <h4 class="modal-title">Update Account Info</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">

                 <div class="form-group">
                    <label for="name" class="control-label">Account Holder Name:*</label>
                    <input type="text" class="form-control" id="txtAccHolderName1" name="txtAccHolderName1" autofocus="autofocus">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Bank Name:*</label>
                    <input type="text" class="form-control" id="txtBankName1" name="txtBankName1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Branch Name:*</label>
                    <input type="text" class="form-control" id="txtBranchName1" name="txtBranchName1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Account Type:*</label>
                    <input type="text" class="form-control" id="txtAccType1" name="txtAccType1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Account No:*</label>
                    <input type="text" class="form-control" id="txtAccNo1" name="txtAccNo1">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">IFSC Code:*</label>
                    <input type="text" class="form-control" id="txtIfscCode1" name="txtIfscCode1">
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