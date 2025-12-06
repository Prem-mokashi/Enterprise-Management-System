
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
  <title> BILLING_LARAVEL | PRODUCT TITLE MASTER</title>
  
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

  <script src="{{ URL::asset('/js/appKey.js')}}"></script>
  <script src="{{ URL::asset('/js/base64.js')}}"></script>
  <script src="{{ URL::asset('/js/aes.js')}}"></script>
  

<script>

  function fileCheckType(sender) {
      var validExts = new Array(".xlsx",  ".xls");
      var fileExt = sender.value;
      fileExt = fileExt.substring(fileExt.lastIndexOf('.'));
      if (validExts.indexOf(fileExt) < 0) {
        alert("Invalid file selected, valid files are of " +
                 validExts.toString() + " types.");
        $("#file").val('');
        return false;
      }
      else return true;
    }
    
     $(document).ready(function() {

          $(window).keydown(function(event){
            if(event.keyCode == 13) {
              event.preventDefault();
              return false;
            }
          });

          $("#btn_add").click(function() {

              if($("#txtProductTitle").val() == "") {
                 alert("Please Enter Product Title");
                 $("#txtProductTitle").focus();
                 return false;
              }
  
              $("#btn_add").prop("disabled", true);
              ajaxAction('add');

            });

          $( "#btn_edit" ).click(function() {

              if($("#txtProductTitle1").val() == "") {
                 alert("Please Enter Product Title");
                 $("#txtProductTitle1").focus();
                 return false;
              }

            $("#btn_edit").prop("disabled", true);
            ajaxAction('edit');

          });

          $("#btn_Excel_upload").click(function() {

              if( $('#file').val().trim().length <=0 ){
                alert("Please Select File.");
                $('#file').focus();
                return false;
              }

              if( $('#file').val().trim().length <=0 ){
                alert("Please Select File.");
                $('#file').focus();
                return false;
              }
              

            });

          $("#command-add").click(function() {
            refreshAdd();
            $('#add_model').modal('show');
          });

          $("#txtAdd").click(function() {
            tableAdd();
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.ptm_id + "\" data-ptm_product_title=\"" + row.ptm_product_title + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.ptm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtProductTitle1').val($(this).data("ptm_product_title"));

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

                          $.post('delete/post/product_title_master', {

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
               formData.append('txtProductTitle', $("#txtProductTitle").val());

               $.ajax({
                  url: "{{ url('/insert/post/product_title_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Product Title saved successfully");
                        location.reload();
                        $("#btn_add").prop("disabled", false);
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } else if(response.trim() == "100") {
                        alert("Product Title already Present, Please try different one");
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
              formData.append('txtProductTitle1', $("#txtProductTitle1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/product_title_master') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Product Title Updated successfully");
                      location.reload();
                      $("#btn_edit").prop("disabled", false);
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

  

        function refreshAdd() {
          $("#txtProductTitle").val('');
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
        Product Title Master 
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Product Title Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Product Title Master</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <div class="pull-left" style="display: inline-block;">
                  <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button>

                </div>

                          <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data" onsubmit="return(fileUploadValidate());">
                              {{ csrf_field() }}
                              <br>
                              <div class="row">
                                <div class="col-sm-12">
                                  <div class="col-sm-4">
                                    <br>
                                    <input type="file" name="file" id="file" class="form-control" onchange="fileCheckType(this);">
                                  </div>

                                  <div class="col-sm-4">
                                    <br>
                                    <button type="submit" class="btn btn-success" id="btn_Excel_upload">Upload File</button>
                                  </div>
                                </div>
                              </div>
                          </form>
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="sl_no">sl no</th>
                              <th data-column-id="ptm_id" data-order="desc" data-type="numeric" data-identifier="true" data-visible="false">id</th>
                              <th data-column-id="ptm_product_title">Product Title</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                            </tr>

                          </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{ $sl_no++ }}</td>
                                   <td>{{$details->ptm_id}}</td>
                                   <td>{{$details->ptm_product_title}}</td>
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
    <div class="modal-dialog" style="width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Add Product Tilte:</h4>
            </div>

              <div class="modal-body">
                <form method="post" id="frm_add" value="reset" >
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                  <div class="form-group">
                      <label class="control-label">Product Tilte:*</label>
                      <input type="text" class="form-control" id="txtProductTitle" name="txtProductTitle"  autofocus>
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
                <h4 class="modal-title">Update Product Title</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                  <input type="hidden" value="edit" name="action" id="action">
                  <input type="hidden" value="0" name="edit_id" id="edit_id">

                  <div class="form-group">
                      <label class="control-label">Product Title:*</label>
                      <input type="text" class="form-control" id="txtProductTitle1" name="txtProductTitle1" autofocus>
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
