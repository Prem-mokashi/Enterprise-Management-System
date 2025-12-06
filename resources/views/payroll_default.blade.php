
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | PAYROLL </title>
  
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

          $( "#btn_edit" ).click(function() {

            if( $('#txtName1').val().trim().length <= 0 ){
              alert("Please Enter Name.");
              $('#txtName1').focus();
              return false;
            }

            if( $('#txtBasicSalary1').val().trim().length <= 0 ) {
                alert("Please Enter Basic Salary");
                $('#txtBasicSalary1').focus();
                return false;
            }

            if( $('#txtHRA1').val().trim().length <= 0) {
                alert("Please Enter HRA");
                $('#txtHRA1').focus();
                return false;
            }

            if( $('#txtBonus1').val().trim().length <= 0) {
                alert("Please Enter Bonus");
                $('#txtBonus1').focus();
                return false;
            }

            if( $('#txtOtherAllow1').val().trim().length <= 0) {
                alert("Please Enter Other Allowance");
                $('#txtOtherAllow1').focus();
                return false;
            }

            if( $('#txtIncentive1').val().trim().length <= 0) {
                alert("Please Enter Incentive");
                $('#txtOtherAllow1').focus();
                return false;
            }

            if( $('#txtLoan1').val().trim().length <= 0) {
                alert("Please Enter Loan");
                $('#txtLoan1').focus();
                return false;
            }

            if( $('#txtTax1').val().trim().length <= 0) {
                alert("Please Enter Tax");
                $('#txtTax1').focus();
                return false;
            }

            if( $('#txtInsurance1').val().trim().length <= 0) {
                alert("Please Enter Insurance");
                $('#txtInsurance1').focus();
                return false;
            }

            if( $('#txtGrossSalary1').val().trim().length <= 0) {
                alert("Please Enter Gross Salary");
                $('#txtGrossSalary1').focus();
                return false;
            }

            ajaxAction('edit');

          });

          $("#command-add").click(function() {
            $("#txtDepartment").val('');
            $('#add_model').modal('show');
          });

          $("#dataRecord").bootgrid({
            // var grid = $("#dataRecord").bootgrid({
            
            caseSensitive: false,
             formatters: {
               "actions": function(column, row) {

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.pd_id + "\" data-pd_em_id=\"" + row.pd_em_id + "\" data-pd_name=\"" + row.pd_name + "\" data-pd_email_id=\"" + row.pd_email_id + "\" data-pd_designation=\"" + row.pd_designation + "\" data-pd_basic_salary=\"" + row.pd_basic_salary + "\" data-pd_hra=\"" + row.pd_hra + "\" data-pd_bonus=\"" + row.pd_bonus + "\" data-pd_other_allowance=\"" + row.pd_other_allowance + "\" data-pd_incentives=\"" + row.pd_incentives + "\" data-pd_pf=\"" + row.pd_pf + "\"  data-pd_loan=\"" + row.pd_loan + "\"  data-pd_tax=\"" + row.pd_tax + "\" data-pd_insurance=\"" + row.pd_insurance + "\" data-pd_gross_salary=\"" + row.pd_gross_salary + "\"><span class=\"fa fa-pencil\"></span></button> " + 
                "<button type=\"button\" class=\"btn btn-xs btn-default command-delete\" data-row-id=\"" + row.pd_id + "\"><span class=\"fa fa-trash-o\"></span></button>";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtEmpID1').val($(this).data("pd_em_id"));
                 $('#txtEmailID1').val($(this).data("pd_email_id"));
                 $('#txtName1').val($(this).data("pd_name"));
                 $('#txtDesignation1').val($(this).data("pd_designation"));
                 $('#txtBasicSalary1').val($(this).data("pd_basic_salary"));
                 $('#txtHRA1').val($(this).data("pd_hra"));
                 $('#txtBonus1').val($(this).data("pd_bonus"));
                 $('#txtOtherAllow1').val($(this).data("pd_other_allowance"));
                 $('#txtIncentive1').val($(this).data("pd_incentives"));
                 $('#txtPF1').val($(this).data("pd_pf"));
                 $('#txtLoan1').val($(this).data("pd_loan"));
                 $('#txtTax1').val($(this).data("pd_tax"));
                 $('#txtInsurance1').val($(this).data("pd_insurance"));
                 $('#txtGrossSalary1').val($(this).data("pd_gross_salary"));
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

                          $.post('delete/post/payroll_default', {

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

                $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
                });

              var formData = new FormData();
              formData.append('txtEmpID1', $("#txtEmpID1").val());
              formData.append('txtName1', $("#txtName1").val());
              formData.append('txtEmailID1', $("#txtEmailID1").val());
              formData.append('txtDesignation1', $("#txtDesignation1").val());
              formData.append('txtBasicSalary1', $("#txtBasicSalary1").val());
              formData.append('txtHRA1', $("#txtHRA1").val());
              formData.append('txtBonus1', $("#txtBonus1").val());
              formData.append('txtOtherAllow1', $("#txtOtherAllow1").val());
              formData.append('txtIncentive1', $("#txtIncentive1").val());
              formData.append('txtPF1', $("#txtPF1").val());
              formData.append('txtLoan1', $("#txtLoan1").val());
              formData.append('txtTax1', $("#txtTax1").val());
              formData.append('txtInsurance1', $("#txtInsurance1").val());
              formData.append('txtGrossSalary1', $("#txtGrossSalary1").val());
              formData.append('id', $("#edit_id").val());

               $.ajax({
                  url: "{{ url('/update/post/payroll_default') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      alert("Payroll Updated successfully");
                      location.reload();
                      $('#edit_model').modal('hide');
                     
                  }
              });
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
        Payroll Default
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Payroll Default</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Payroll Default</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <!-- <div class="pull-left" style="display: inline-block;">
                 <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div> -->
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="pd_id" data-order="desc" data-type="numeric" data-identifier="true">id</th>
                              <th data-column-id="pd_em_id">Employee ID</th>
                              <th data-column-id="pd_name">Name</th>
                              <th data-column-id="pd_email_id">Email</th>
                              <th data-column-id="pd_designation">Designation</th>
                              <th data-column-id="pd_basic_salary">Basic Salary</th>
                              <th data-column-id="pd_hra">HRA</th>
                              <th data-column-id="pd_bonus">Bonus</th>
                              <th data-column-id="pd_other_allowance">Other Allowance</th>
                              <th data-column-id="pd_incentives">Incentives</th>
                              <th data-column-id="pd_pf">PF</th>
                              <th data-column-id="pd_loan">Loan</th>
                              <th data-column-id="pd_tax">Tax</th>
                              <th data-column-id="pd_insurance">Insurance</th>
                              <th data-column-id="pd_gross_salary">Gross Salary</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->pd_id}}</td>
                                   <td>{{$details->pd_em_id}}</td>
                                   <td>{{$details->pd_name}}</td>
                                   <td>{{$details->pd_email_id}}</td>
                                   <td>{{$details->pd_designation}}</td>
                                   <td>{{$details->pd_basic_salary}}</td>
                                   <td>{{$details->pd_hra}}</td>
                                   <td>{{$details->pd_bonus}}</td>
                                   <td>{{$details->pd_other_allowance}}</td>
                                   <td>{{$details->pd_incentives}}</td>
                                   <td>{{$details->pd_pf}}</td>
                                   <td>{{$details->pd_loan}}</td>
                                   <td>{{$details->pd_tax}}</td>
                                   <td>{{$details->pd_insurance}}</td>
                                   <td>{{$details->pd_gross_salary}}</td>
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

<div id="edit_model" class="modal fade" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width: 60%;">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" id="cls" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Payroll:</h4>
            </div>
            <div class="modal-body">
                <form method="post" id="frm_edit">
                  @csrf
                    <input type="hidden" value="edit" name="action" id="action">
                    <input type="hidden" value="0" name="edit_id" id="edit_id">
                  
                <h4 style="font-style: oblique; text-decoration-line: underline"><b>Summary Of Payment:</b></h4>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Employee ID:</label>
                    <input type="text" class="form-control" id="txtEmpID1" name="txtEmpID1">
                    <input type="hidden" class="form-control" id="txtEmailID1" name="txtEmailID1">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Name:</label>
                    <input type="text" class="form-control" id="txtName1" name="txtName1" onkeypress="return isAlpha(event);">
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Designation</label>
                    <input type="text" class="form-control" id="txtDesignation1" name="txtDesignation1" onkeypress="return isAlpha(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Basic Salary:</label>
                    <input type="text" class="form-control" id="txtBasicSalary1" name="txtBasicSalary1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">HRA:</label>
                    <input type="text" class="form-control" id="txtHRA1" name="txtHRA1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Bonus:</label>
                    <input type="text" class="form-control" id="txtBonus1" name="txtBonus1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Other Allowance:</label>
                    <input type="text" class="form-control" id="txtOtherAllow1" name="txtOtherAllow1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Incentive:</label>
                    <input type="text" class="form-control" id="txtIncentive1" name="txtIncentive1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>
                </div>

                  <h4 style="font-style: oblique; text-decoration-line: underline"><b>Summary Of Deduction:</b></h4>

                <div class="row">  
                  <div class="form-group col-sm-6">
                    <label class="control-label">PF:</label>
                    <input type="text" class="form-control" id="txtPF1" name="txtPF1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Loan:</label>
                    <input type="text" class="form-control" id="txtLoan1" name="txtLoan1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Professional Tax:</label>
                    <input type="text" class="form-control" id="txtTax1" name="txtTax1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Insurance:</label>
                    <input type="text" class="form-control" id="txtInsurance1" name="txtInsurance1" onClick="this.select();" onkeypress="return isNumber(event);">
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    
                  </div>
                  <div class="form-group col-sm-6">
                    <label class="control-label">Gross Salary:</label>
                    <input type="text" class="form-control" id="txtGrossSalary1" name="txtGrossSalary1" onkeypress="return isNumber(event);" readonly>
                  </div>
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
