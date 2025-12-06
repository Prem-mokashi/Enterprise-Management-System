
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
  <title>COMPONENTS | SALE MASTER</title>
  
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
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>

<script>

$( document ).ready(function() {
           $( "#btn_add" ).click(function() {

              if( ($('#selComponent').val().trim().length <=0)) {
                alert("Please Select Component.");
                $('#selComponent').focus();
                return false;
              }

              if( $('#txtQTY').val().trim().length <=0 ) {
                  alert("Please Enter Quantity.");
                  $('#txtQTY').focus();
                  return false;
              }else if( $('#txtQTY').val() == "0"){
                        alert("Invalid Quantity");
                        $('#txtQTY').focus();
                        return false;
              }

                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#selComponent1').val().trim().length <=0 ){
                alert("Please Enter Component.");
                $('#selComponent1').focus();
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.sc_id + "\" data-component=\"" + row.sc_component + "\" data-barcode=\"" + row.sc_barcode + "\" data-qty=\"" + row.sc_qty + "\" data-remarks=\"" + row.sc_remarks + "\" data-username=\"" + row.sc_user_name + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.sc_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                
                 $('#edit_id').val($(this).data("id"));
                 $('#selComponent1').val($(this).data("component"));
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

                          $.post('delete/post/sale_component', {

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

           var lclCount = 0;
           $("#txtBarcode").keydown(function(e) {
            // alert("Hi");
              if(e.keyCode == 13) {
                if ($('#txtCategory').val() == "") {
                  alert("Please Select Category.");
                  $('#txtCategory').focus();
                  $("#txtCategory").val('');
                  $("#txtBarcode").val('');
                  $("#selComponentMul1").val('');
                  return false;
                }

                if ($('#selComponentMul').val() == "") {
                    alert("Please Select Component Name.");
                    $('#selComponentMul').focus();;
                    $("#txtBarcode").val('');
                    $("#selComponentMul").val('');
                    return false;
                }
                // $("#txtBarcode").val('');

                var lclCategory = $("#txtCategory").val();
                var lclComponent = $("#selComponentMul").val();
                var lclBarcode = $("#txtBarcode").val();

                var sl_no = ($('#tableComponent tr').length) - 1;
                sl_no++;
                lclCount++;
               
                var markup = "<tr><td><input type='checkbox' name='record' id='" + lclCount + "'></td><td id = 'slno-" + sl_no + "'>" +
                    sl_no + "</td><td style='width: 10em; word-wrap: break-word;'>" +
                    lclCategory + "</td><td>" +
                    lclComponent + "</td><td>" +
                    lclBarcode + "</td></tr>";

                $("#tableComponent").append(markup);

                $("#txtCategory").val('');
                $("#selComponentMul").val('');
                $("#txtBarcode").val('');
              }
            });

           $("#txtCategory").change( function() {
                    $.ajaxSetup({
                          headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                // alert("Hi");

               var formData = new FormData();
               formData.append('txtCategory', $("#txtCategory").val());

               $.ajax({
                  url: "{{ url('/select/post/component') }}",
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
                    var pos = lclDecryptedStr.indexOf("[");
                    var strLen = lclDecryptedStr.length - 2;
                    var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                    var lclJSON = JSON.parse(strImgSrc);
                    // console.log(lclJSON);
                    $("#component").empty();
                      for(var i = 0; i < lclJSON.length; i++) {
                        $('#component').append($('<option />').val(lclJSON[i].cl_component).html(lclJSON[i].cl_component));

                      }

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
               formData.append("component", $("#selComponent").val());
               formData.append("qty", $("#txtQTY").val());
               formData.append("remarks", $("#txtRemarks").val());
               formData.append("username", $("#txtUser").val());
               formData.append("txtCategory1", $("#txtCategory1").val());
               formData.append("selComponentMul1", $("#selComponentMul1").val());
               formData.append("txtBarcode1", $("#txtBarcode1").val());

               $.ajax({
                  url: "{{ url('/insert/post/sale_component') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     var a = response.toString();
                     var sub = a.substr(0,1);
              
                    if(response == "1"){
                       alert("Please select component from the Component list Otherwise Enter a new component in the Component Master.");
                       $("#selComponent").val('');
                     } else if(sub == "3"){
                        alert("You have Entered the Quantity Greater than the Available Quantity");
                        $("#txtQTY").focus();

                        } else if(response == "5") {
                          alert("Product Already Sold.");
                        } else if(response == "6") {
                          alert("Product Already Damaged");

                        } else if(response == "2") {

                          alert("Component Saved Successfully. Thank You!!!");
                          location.reload();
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
                  url: "{{ url('/update/post/sale_component') }}",
                  method: 'post',
                  data: {
                     selComponent1: $('#selComponent1').val(),
                     id: $('#edit_id').val()
                     
                  },
                  success: function(response) {
                      alert("Data Updated successfully");
                      location.reload();
                      $('#edit_model').modal('hide');
                     
                  }
              });
             }
            }

  function save() {
    
      $('#txtCategory1').val('');
      $('#selComponentMul1').val('');
      $('#txtBarcode1').val('');

        $("#tableComponent").children("tbody").children("tr").children("td:nth-child(3)").each(function () {
             // console.log("Vegetable Column Value: " + $(this).html());

            var lclCategory = $(this).html();

             if($('#txtCategory1').val() != "") {
                $('#txtCategory1').val($('#txtCategory1').val()+"<>"+lclCategory);
              } else {
                $('#txtCategory1').val(lclCategory);
              }
        });


        $("#tableComponent").children("tbody").children("tr").children("td:nth-child(4)").each(function () {
             // console.log("Vegetable Column Value: " + $(this).html());

            var lclComponent = $(this).html();

             if($('#selComponentMul1').val() != "") {
                $('#selComponentMul1').val($('#selComponentMul1').val()+"<>"+lclComponent);
              } else {
                $('#selComponentMul1').val(lclComponent);
              }
        });

        $("#tableComponent").children("tbody").children("tr").children("td:nth-child(5)").each(function () {
             // console.log("Vegetable Column Value: " + $(this).html());

            var lclBarcode = $(this).html();

             if($('#txtBarcode1').val() != "") {
                $('#txtBarcode1').val($('#txtBarcode1').val()+"<>"+lclBarcode);
              } else {
                $('#txtBarcode1').val(lclBarcode);
              }
        });
    }

    function refreshAdd() {

      $("#tableComponent tr:gt(0)").remove();
      $("#selComponent").val('');
      $("#txtQTY").val('');
      $("#txtRemarks").val('');
      $("#txtBarcode").val('');
      $("#selComponent").focus();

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
        Sale
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Sale Master</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Sale Master</h3>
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
                              <!-- <th data-column-id="sl_no" data-type="numeric">Sl No</th> -->
                              <th data-column-id="sc_id" data-order="desc" data-type="numeric" data-identifier="true" >Id</th>
                              <th data-column-id="sc_component">Name of the Components</th>
                              <!-- <th data-column-id="sc_barcode">BarCode No</th> -->
                              <th data-column-id="sc_qty">Quantity</th>
                              <th data-column-id="sc_remarks">Remarks</th>
                              <th data-column-id="sc_user_name">User</th>
                              <th data-column-id="created_at">Date and Time</th>
                             
                             <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                          <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->sc_id}}</td>
                                   <td>{{$details->sc_component}}</td>
                                   <!-- <td>{{$details->sc_barcode}}</td> -->
                                   <td>{{$details->sc_qty}}</td>
                                   <td>{{$details->sc_remarks}}</td>
                                   <td>{{$details->sc_user_name}}</td>
                                   <td>{{$details->created_at}}</td>
                                  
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
    <div class="modal-dialog" style="width: 60%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Sale Component:</h4>
            </div>

            <div class="modal-body">
                <form method="post" id="frm_add">
                  @csrf
                  <input type="hidden" value="add" name="action" id="action">

                    <input type="hidden" id="txtCategory1">
                    <input type="hidden" id="selComponentMul1">
                    <input type="hidden" id="txtBarcode1">

                   <div class="form-group">
                    <label for="name" class="control-label">Component Name:</label>
                    <input type="text" class="form-control" id="selComponent" name="selComponent" list="product" autofocus>
                    <datalist id="product">
                        @foreach($lclComponent as $comp)
                          <option value="{{ $comp->cl_component }}">{{ $comp->cl_component }}</option>
                        @endforeach
                    </datalist>
                  </div>

                 <!--  <div class="form-group">
                    <label for="name" class="control-label">Barcode No:</label>
                    <input type="text" class="form-control" id="txtBarcode" name="txtBarcode">
                  </div> -->

                  <div class="form-group">
                    <label for="name" class="control-label">Quantity:*</label>
                    <input type="text" class="form-control" id="txtQTY" name="txtQTY" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">Remarks:</label>
                    <textarea class="form-control" id="txtRemarks" name="txtRemarks"></textarea>
                  </div>

                  <div class="form-group">
                    <label for="name" class="control-label">User Name:*</label>
                    <input type="text" class="form-control" id="txtUser" name="txtUser" value="{{ Auth::user()->name }}" readonly>
                  </div>

                <div class="row">
                  <div class="col-sm-12">
                    <div class="form-group col-sm-4">
                      <label class="control-label">Category:*</label>
                      <input type="text" class="form-control" id="txtCategory" name="txtCategory" list="category">
                      <datalist id="category">
                          @foreach($lclCategory as $category)
                            <option value="{{ $category->cm_category }}">{{ $category->cm_category }}</option>
                          @endforeach
                      </datalist>
                    </div>

                    <div class="form-group col-sm-4">
                      <label class="control-label">Component:*</label>
                      <input type="text" class="form-control" id="selComponentMul" list="component">
                      <datalist id="component">
                          
                      </datalist>
                    </div>

                    <div class="form-group col-sm-4">
                      <label class="control-label">Barcode:*</label>
                      <input type="text" class="form-control" id="txtBarcode" name="txtBarcode">
                      
                    </div>
                  </div>
                </div>

                <table class="table" id="tableComponent">
                  <tr>
                    <th>Select</th>
                    <th>SlNo</th>
                    <th>Category</th>
                    <th>Component</th>
                    <th>Barcode</th>
                  </tr>
                </table>
                  <h5 style="color: red;">*  is compulsory</h5>

                  <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_add" class="btn btn-primary" onclick="save();">Save</button>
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
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Components:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit" name="Designation1">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                 
                  <div class="form-group">
                    <label for="name" class="control-label">Component Name:</label>
                    <input type="text" class="form-control" id="selComponent1" name="selComponent1" list="product" autofocus>
                    <datalist id="product">
                     <option value="abc">abc</option>
                    </datalist>
                  </div>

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
