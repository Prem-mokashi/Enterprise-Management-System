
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
  <title>COMPONENTS | CATEGORY MASTER </title>
  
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
  <script type="text/javascript">

  $( document ).ready(function() {
     $( "#btn_add" ).click(function() {

              if( $('#txtProductCategory').val().trim().length <=0 ){
                  alert("Please Enter Product Category.");
                  $('#txtProductCategory').focus();
                  
                  return false;
              }

                ajaxAction('add');

              });

          $( "#btn_edit" ).click(function() {

            if( $('#txtProductCategory1').val().trim().length <=0 ){
                alert("Please Enter Product Category.");
                $('#txtProductCategory1').focus();
                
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.cm_id + "\" data-category=\"" + row.cm_category + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.cm_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

              

                 $('#edit_id').val($(this).data("id"));
                 $('#txtProductCategory1').val($(this).data("category"));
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

                          $.post('delete/post/search', {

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
                  url: "{{ url('/insert/post/search') }}",
                  method: 'post',
                  data: {
                     category: $('#txtProductCategory').val(),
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
                  url: "{{ url('/update/post/search') }}",
                  method: 'post',
                  data: {
                     category: $('#txtProductCategory1').val()
                     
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
        Search
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Search</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Search Components</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">

                 <form method="POST">
                  @csrf
                  <div class="form-group col-sm-6">
                    <label class="control-label">Component:*</label>
                    <input type="text" class="form-control" id="selComponent" name="selComponent" title="Enter Name of the Component" list="component" autofocus="autofocus">
                    <datalist id="component">
                      <?php
            
                      $query = "SELECT * FROM purchase_master ORDER BY cm_id DESC";
                      $results = $con->query($query);
                        foreach ($results as $cm_component) {
                          ?>
                        <option value="<?php echo $cm_component["cm_component"];?>";?>
                        <?php echo $cm_component["cm_component"];?></option>
                                  <?php
                                    }
                                   ?>
                    </datalist>
                  </div>

                  <div class="form-group col-sm-6">
                    <input type="submit" name="txtSearch" class="btn btn-default" value="SEARCH" style="position: relative; top: 25px; width: 100%;">
                    
                  </div>
                </form>

               </div>

              <div class="container col-sm-12">
 
              <?php

              if(isset($_POST["selComponent"])) {
               $lclQuery = "SELECT sum(cm_qty), cm_category, cm_component FROM purchase_master WHERE cm_component = '".$_POST['selComponent']."'";

               echo '<table border="1" class="table-bordered">
                 <tr>
                    <th width="300" height="40" style="text-align: center;">Category</th>
                    <th width="500" style="text-align: center;">Component Name</th>
                    <th width="300" style="text-align: center;">Quantity</th>
                 </tr>';
               $lclResult = $con->query($lclQuery);

               if($lclResult) {
               while($row = $lclResult->fetch(PDO::FETCH_ASSOC)) {

                echo "<tr><td style='text-align: center;' height='30'>".$row['cm_category']."</td><td style='text-align: center;'>".$row['cm_component']."</td><td style='text-align: center;'>".$row['sum(cm_qty)']."</td></tr>";
                echo "<br>";

               }
               echo '</table>';
             } else {

              echo "No Results Found";
             }
           }

              ?>
            </div>

            </div>
            <!-- /.box-body 
          </div>
          .box -->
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


</body>
</html>