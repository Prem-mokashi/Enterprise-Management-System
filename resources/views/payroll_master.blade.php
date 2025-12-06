
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>HRMS | PAYROLL MASTER</title>
  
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
  <script src="{{ URL::asset('/js/print.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>

  <script>
     $(document).ready(function() {

            $("#btnPrint").click(function() {

              $("#txtPrintDate").text("Date : "+$("#txtDate1").val());
              $("#txtPrintName").text("Name : "+$("#txtName1").val());
              $("#txtPrintDesignation").text("Designation : "+$("#txtDesignation1").val());
              $("#txtPrintEmail").text("Email : "+$("#txtEmailID1").val());
              $("#txtPrintBasicSalary").text("Basic Salary : "+$("#txtBasicSalary1").val());
              $("#txtPrintHRA").text("HRA : "+$("#txtHRA1").val());
              $("#txtPrintBonus").text("Bonus : "+$("#txtBonus1").val());
              $("#txtPrintOtherAllowance").text("Other Allowance : "+$("#txtOtherAllow1").val());
              $("#txtPrintIncentives").text("Incentives : "+$("#txtIncentive1").val());
              $("#txtPrintPF").text("PF : "+$("#txtPF1").val());
              $("#txtPrintLoan").text("Loan : "+$("#txtLoan1").val());
              $("#txtPrintProfessionalTax").text("Professional Tax : "+$("#txtTax1").val());
              $("#txtPrintInsurance").text("Insurance : "+$("#txtInsurance1").val());
              $("#txtPrintPaidLeave").text("Paid Leave : "+$("#txtPaidLeave1").val());
              $("#txtPrintGrossSalary").text("Gross Salary : "+$("#txtGrossSalary1").val());


                     
                      $("#tableHeader, #tablePrint1").printThis({
                        debug: false,               // show the iframe for debugging
                        importCSS: true,            // import page CSS
                        importStyle: true,          // import style tags
                        printContainer: true,       // grab outer container as well as the contents of the selector
                        loadCSS:"{{ URL::asset('/css/payslip.css') }}", // path to additional css file - use an array [] for multiple
                        pageTitle: "SALARY SLIP",   // add title to print page
                        removeInline: true,         // remove all inline styles from print elements
                        printDelay: 300,            // variable print delay; depending on complexity a higher value may be necessary
                        base: true,                
                        footer: "",                 // prefix to html
                        formValues: true            // preserve input/form values
                    });
                });

          $( "#btn_edit" ).click(function() {

             if( $('#txtDate1').val().trim().length <= 0 ) {
                alert("Please Enter Date.");
                $('#txtDate1').focus();
                return false;
              }

              if( $('#txtName1').val().trim().length <= 0 ) {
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

                 return "<button type=\"button\" class=\"btn btn-xs btn-default command-edit\" data-id=\"" + row.pm_id + "\" data-pm_date=\"" + row.pm_date + "\" data-pm_em_id=\"" + row.pm_em_id + "\" data-pm_name=\"" + row.pm_name + "\" data-pm_email_id=\"" + row.pm_email_id + "\" data-pm_designation=\"" + row.pm_designation + "\" data-pm_basic_salary=\"" + row.pm_basic_salary + "\" data-pm_hra=\"" + row.pm_hra + "\" data-pm_bonus=\"" + row.pm_bonus + "\" data-pm_other_allowance=\"" + row.pm_other_allowance + "\" data-pm_incentives=\"" + row.pm_incentives + "\" data-pm_pf=\"" + row.pm_pf + "\"  data-pm_loan=\"" + row.pm_loan + "\"  data-pm_tax=\"" + row.pm_tax + "\" data-pm_insurance=\"" + row.pm_insurance + "\" data-pm_leave_amount=\"" + row.pm_leave_amount + "\" data-pm_gross_salary=\"" + row.pm_gross_salary + "\"><span class=\"fa fa-print\"></span></button> ";

               }
             }
           }).on("loaded.rs.jquery.bootgrid", function () {
               /* Executes after data is loaded and rendered */
               $(this).find(".command-edit").click(function (e) {

                 $('#edit_id').val($(this).data("id"));
                 $('#txtDate1').val($(this).data("pm_date"));
                 $('#txtName1').val($(this).data("pm_name"));
                 $('#txtEmailID1').val($(this).data("pm_email_id"));
                 $('#txtDesignation1').val($(this).data("pm_designation"));
                 $('#txtBasicSalary1').val($(this).data("pm_basic_salary"));
                 $('#txtHRA1').val($(this).data("pm_hra"));
                 $('#txtBonus1').val($(this).data("pm_bonus"));
                 $('#txtOtherAllow1').val($(this).data("pm_other_allowance"));
                 $('#txtIncentive1').val($(this).data("pm_incentives"));
                 $('#txtPF1').val($(this).data("pm_pf"));
                 $('#txtLoan1').val($(this).data("pm_loan"));
                 $('#txtTax1').val($(this).data("pm_tax"));
                 $('#txtInsurance1').val($(this).data("pm_insurance"));
                 $('#txtPaidLeave1').val($(this).data("pm_leave_amount"));
                 $('#txtGrossSalary1').val($(this).data("pm_gross_salary"));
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

                          $.post('delete/post/payroll_master', {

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
              formData.append('txtDate1', $("#txtDate1").val());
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
                  url: "{{ url('/update/post/payroll_master') }}",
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
        Payroll
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Payroll</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Payroll</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div class="col-sm-12">
                 <!-- <div class="pull-left" style="display: inline-block;"> -->
                 <!-- <button type="button" class="btn btn-xs btn-primary" id="command-add" data-row-id="0"><span class="glyphicon glyphicon-plus"></span> Add</button></div> -->
               
                    <div class="well clearfix table-responsive" >
                  
                        <table id="dataRecord" class="table table-condensed table-hover table-striped" width="100%" cellspacing="0" data-toggle="bootgrid">
                          <thead>
                            <tr>
                              <th data-column-id="pm_id" data-order="desc" data-type="numeric" data-identifier="true" style="display: none;" data-visible="false">id</th >
                              <th data-column-id="pm_date">Date</th>
                              <th data-column-id="pm_em_id">Employee ID</th>
                              <th data-column-id="pm_name">Name</th>
                              <th data-column-id="pm_email_id">Email</th>
                              <th data-column-id="pm_designation">Designation</th>
                              <th data-column-id="pm_basic_salary">Basic Salary</th>
                              <th data-column-id="pm_hra">HRA</th>
                              <th data-column-id="pm_bonus">Bonus</th>
                              <th data-column-id="pm_other_allowance">Other Allowance</th>
                              <th data-column-id="pm_incentives">Incentives</th>
                              <th data-column-id="pm_pf">PF</th>
                              <th data-column-id="pm_loan">Loan</th>
                              <th data-column-id="pm_tax">Tax</th>
                              <th data-column-id="pm_insurance">Insurance</th>
                              <th data-column-id="pm_leave_amount">Leave Total Amount</th>
                              <th data-column-id="pm_gross_salary">Gross Salary</th>
                              <th data-column-id="actions" data-formatter="actions" data-sortable="false">Action</th>
                             
                        </tr>

                      </thead>
                        <tbody>
                                @foreach(decrypt($data) as $details)

                                <tr>
                                   <td>{{$details->pm_id}}</td>
                                   <td>{{$details->pm_date}}</td>
                                   <td>{{$details->pm_em_id}}</td>
                                   <td>{{$details->pm_name}}</td>
                                   <td>{{$details->pm_email_id}}</td>
                                   <td>{{$details->pm_designation}}</td>
                                   <td>{{$details->pm_basic_salary}}</td>
                                   <td>{{$details->pm_hra}}</td>
                                   <td>{{$details->pm_bonus}}</td>
                                   <td>{{$details->pm_other_allowance}}</td>
                                   <td>{{$details->pm_incentives}}</td>
                                   <td>{{$details->pm_pf}}</td>
                                   <td>{{$details->pm_loan}}</td>
                                   <td>{{$details->pm_tax}}</td>
                                   <td>{{$details->pm_insurance}}</td>
                                   <td>{{$details->pm_leave_amount}}</td>
                                   <td>{{$details->pm_gross_salary}}</td>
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

                <div class="form-group" style="display: none;">
                    <input type="text" class="form-control" id="txtEmailID1" name="txtEmailID1">
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Date:</label>
                    <input type="text" class="form-control" id="txtDate1" name="txtDate1" value="<?php echo date("Y-m-d")?>" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Name:</label>
                    <input type="text" class="form-control" id="txtName1" name="txtName1" onkeypress="return isAlpha(event);" readonly>
                  </div>
                </div>
                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Designation</label>
                    <input type="text" class="form-control" id="txtDesignation1" name="txtDesignation1" onkeypress="return isAlpha(event);" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Basic Salary:</label>
                    <input type="text" class="form-control" id="txtBasicSalary1" name="txtBasicSalary1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">HRA:</label>
                    <input type="text" class="form-control" id="txtHRA1" name="txtHRA1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Bonus:</label>
                    <input type="text" class="form-control" id="txtBonus1" name="txtBonus1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Other Allowance:</label>
                    <input type="text" class="form-control" id="txtOtherAllow1" name="txtOtherAllow1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Incentive:</label>
                    <input type="text" class="form-control" id="txtIncentive1" name="txtIncentive1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>
                </div>

                  <h4 style="font-style: oblique; text-decoration-line: underline"><b>Summary Of Deduction:</b></h4>

                <div class="row">  
                  <div class="form-group col-sm-6">
                    <label class="control-label">PF:</label>
                    <input type="text" class="form-control" id="txtPF1" name="txtPF1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Loan:</label>
                    <input type="text" class="form-control" id="txtLoan1" name="txtLoan1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Professional Tax:</label>
                    <input type="text" class="form-control" id="txtTax1" name="txtTax1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>

                  <div class="form-group col-sm-6">
                    <label class="control-label">Insurance:</label>
                    <input type="text" class="form-control" id="txtInsurance1" name="txtInsurance1" onClick="this.select();" onkeypress="return isNumber(event);" readonly>
                  </div>
                </div>

                <div class="row">
                  <div class="form-group col-sm-6">
                    <label class="control-label">Paid Leave:</label>
                    <input type="text" class="form-control" id="txtPaidLeave1" name="txtPaidLeave1" onkeypress="return isNumber(event);" readonly>
                  </div>
                  <div class="form-group col-sm-6">
                    <label class="control-label">Gross Salary:</label>
                    <input type="text" class="form-control" id="txtGrossSalary1" name="txtGrossSalary1" onkeypress="return isNumber(event);" readonly>
                  </div>
                </div>
                  
                  <h5 style="color: red;">* is compulsory</h5>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      <button type="button" id="btnPrint" class="btn btn-primary">Print</button>
                  </div>
              </form>
          </div>
      </div>
   </div>
</div>

<!-- Print Section Starts -->

<div style="display: none;">

  <table id="tableHeader">
    <td id="header">SALARY SLIP</td>
  </table>

  <table id="tablePrint1">
    <tr>
      <td id="companyLogo"></td>
      <td id="companyName"></td>
    </tr>

    <tr>
      <td id="tagEmpInfo">Employee Information</td>
      <td></td>
    </tr>

    

    <tr>
      <td id="txtPrintDate" class="tdCells"></td>
      <td id="txtPrintName" class="tdCells"></td>
    </tr>

    <tr>
      <td id="txtPrintDesignation" class="tdCells"></td>
      <td id="txtPrintEmail" class="tdCells"></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>

    <tr>
      <td id="tagEmpInfo">Summary Of Payment:</td>
      <td></td>
    </tr>

    <tr>
      <td id="txtPrintBasicSalary" class="tdCells"></td>
      <td id="txtPrintHRA" class="tdCells"></td>
    </tr>

    <tr>
      <td id="txtPrintBonus" class="tdCells"></td>
      <td id="txtPrintOtherAllowance" class="tdCells"></td>
    </tr>

    <tr>
      <td id="txtPrintIncentives" class="tdCells"></td>
      <td></td>
    </tr>

    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>

    <tr>
      <td id="tagEmpInfo">Summary Of Deduction:</td>
      <td></td>
    </tr>

    <tr>
      <td id="txtPrintPF" class="tdCells"></td>
      <td id="txtPrintLoan" class="tdCells"></td>
    </tr>

    <tr>
      <td id="txtPrintProfessionalTax" class="tdCells"></td>
      <td id="txtPrintInsurance" class="tdCells"></td>
    </tr>

    <tr>
      <td id="txtPrintPaidLeave" class="tdCells"></td>
      <td id="txtPrintGrossSalary" class="tdCells"></td>
    </tr>
  </table>
</div>

</body>
</html>
