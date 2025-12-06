
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>REGISTRATION | ADMIN REPORT REGISTRATION </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">


  <!-- Theme style -->
  <link rel="stylesheet" href="{{ URL::asset('/css/theme.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/common.css') }}">
  <link rel="stylesheet"  href="{{ URL::asset('/css/bootstrap-datetimepicker.css') }}">
  <link href="https://fonts.googleapis.com/css?family=Merriweather" rel="stylesheet">
  <link href='https://fonts.googleapis.com/css?family=Mate SC' rel='stylesheet'>

  <!-- jQuery 2.2.0 -->
<script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="{{ URL::asset('/js/print.js') }}"></script>
  <script src="{{ URL::asset('/js/jsAdminReportRegistration.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/js-base64@2.5.1/base64.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.2/rollups/aes.js"></script>
  <style type="text/css">
    #remark {
        position: relative;
        margin-left: 240px;
        bottom: 18px;
        font-size: 14px;
        font-family: Merriweather;
    }

    #followremark {
        position: relative;
        margin-left: 240px;
        bottom: 18px;
        font-size: 14px;
        font-family: Merriweather;
    }

    #remarkText {
        position: relative;
        margin-left: 75px;
    }

    label {
      font-family: 'Mate SC' !important;
    }

    #fileShowLink {
      position: relative;
      bottom: 26px;
    }

    #noFile {
      position: relative;
      bottom: 26px;
    }

    p {
      margin: 0 0 0;
    }

    .spanNumber {
      font-size: 20px;
    }

    #tdSchoolDetails {
      color: black !important;
    }

    #trPayment {
      position: relative;
      padding-left: 10px;
    }

    .modal {
      overflow-y: auto;
    }

    #btn_view {
      background-image: linear-gradient(#6f72d0, cyan);
      color: white;
    }

    #downloadBtn {
      font-size: 25px;
      position: relative;
      margin-left: 20px;
      top: 7px;
      color: darkgray;
    }

  </style>

  <script type="text/javascript">

   $(document).ready(function() {
    $("#btnPrint").click(function() {

                      $("#tableEmpDetails, #tableLeaveDetails").printThis({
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

    var startDate = new Date()

    $('#txtFromDate').datepicker({
      format: "dd-mm-yyyy",      
      autoclose: true
    });

    $('#txtToDate').datepicker({
      format: "dd-mm-yyyy",
      autoclose: true
    });


      $("#btn_add").click(function() {

        if($("#txtFromDate").val() == "") {
          alert("Please Select From Date");
          $("#txtFromDate").focus();
          return false;
        }

        if($("#txtToDate").val() == "") {
          alert("Please Select To Date");
          $("#txtToDate").focus();
          return false;
        }

        if($("#selEmailID").val() == "") {
          alert("Please Select Employee Email ID");
          $("#selEmailID").focus();
          return false;
        }

        ajaxMainSearch();

      });


  });

   function ajaxMainSearch() {
            
            var formData = new FormData();
            formData.append("selEmailID", $("#selEmailID").val());
            formData.append("txtFromDate", $("#txtFromDate").val());
            formData.append("txtToDate", $("#txtToDate").val());

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

              $.ajax({
                type: "POST",  
                url: "{{ url('/report_leaves/mainSearch') }}",
                data: formData,
                processData: false,
                contentType: false,
                // dataType: "json",         
                success: function(response) {
                 
                 $("#tableLeaveDetails tr:gt(0)").remove();

                 // if($("#txtRegId").val() != "") {
                        var key = lclAppKey;
                        var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                        var encrypted_json = JSON.parse(Base64.decode(response));

                        var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                     iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                              });
                        lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                        // console.log(strImgSrc);
                        var pos = lclDecryptedStr.indexOf('[');
                        var strLen = lclDecryptedStr.length - 2;
                        var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                        
                        var lclJSON = JSON.parse(strImgSrc);

                        $("#mainDiv").hide();
                        $("#divSchoolList").hide();
                        $("#divSchoolDetails").show();

                        // alert(response);
                       for(var i = 0; i < lclJSON.length; i++) {
                        var j = i + 1;

                        var lclStatus;

                        if(lclJSON[i].al_status  == "2" ) {
                            lclStatus = "Pending";
                        } else  if(lclJSON[i].al_status == "0" ) {
                            lclStatus = "Approved";
                        } else  if(lclJSON[i].al_status  == "3" ) {
                            lclStatus = "Rejected";
                        } else  if(lclJSON[i].al_status  == "4" ) {
                            lclStatus = "Cancelled";
                        }     

                        $("#txtName").text("Name : " + lclJSON[i].al_name);
                        $("#txtEmailID").text("Email ID : " + lclJSON[i].al_email);
                        $("#txtDepartment").text("Department : " + lclJSON[i].al_department);
                        $("#txtDesignation").text("Designation : " + lclJSON[i].al_designation);

                          $("#tableLeaveDetails").append("<tr><td>"+j+"</td><td>"+lclJSON[i].al_leave+"</td><td>"+lclJSON[i].al_manager+"</td><td>"+lclJSON[i].al_date_from+"</td><td>"+lclJSON[i].al_date_to+"</td><td>"+lclJSON[i].al_days+"</td><td>"+lclJSON[i].al_reason+"</td><td>"+lclStatus+"</td></tr>");
                        }


                  

              }
          });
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
        <li class="active">Report</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
               <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i> Leave Report</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <form method="post" id="frm_add">
                <input type="hidden" value="add" name="action" id="action">
                  <div class="row">
                    <div class="col-sm-12">

                      <div class="form-group col-sm-3">
                          <label>Start Date:*</label>
                          <input class="form-control" type="text" id="txtFromDate" name="txtFromDate">
                      </div>

                      <div class="form-group col-sm-3">
                          <label>End Date:*</label>
                          <input class="form-control" type="text" id="txtToDate" name="txtToDate">
                      </div>
                    
                      <div class="form-group col-sm-3">
                          <label>Employee Email:*</label>
                          <select class="form-control" id="selEmailID" name="selEmailID">
                              <option value="">Select Email</option>
                              @foreach($lclEmployee as $employee)
                              <option value="{{ $employee->em_email_id }}">{{ $employee->em_email_id }}</option>
                              @endforeach
                        </select>
                      </div>


                      <div class="form-group col-sm-3">
                        <input type="button" id="btn_add" class="glyphicon-search btn btn-default" placeholder="Search" value="SEARCH" style="width: 100%; position: relative; top: 25px;">
                      </div>
                    </div>
                  </div>
                </form>

                <div id="divUserDetails">

                  <table class="table" id="tableEmpDetails">

                    <tr>
                      <td id="txtHeader" style="font-weight: 600; font-size: 22px; color: red;">Leave History</td>
                    </tr>
                    <tr>
                      <td id="txtName" class="leaveDetails" style="font-weight: 600; font-size: 20px;"></td>
                      <td id="txtEmailID" class="leaveDetails" style="font-weight: 600; font-size: 20px;"></td>
                    </tr>

                    <tr>
                      <td id="txtDepartment" class="leaveDetails" style="font-weight: 600; font-size: 20px;"></td>
                      <td id="txtDesignation" class="leaveDetails" style="font-weight: 600; font-size: 20px;"></td>
                    </tr>
                  </table>

                    <table class="table" id="tableLeaveDetails">
                      <tr>
                        <th>Sl No</th>
                        <th>Leave Type</th>
                        <th>Manager</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Number of Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                      </tr>
                    </table>
                  
                </div>

                <button type="button" id="btnPrint" class="btn btn-danger">Print Leave History</button>

              </div>     
            </div>      
          </div>
         <!-- /.col -->
        </div>
        <!-- /.row -->
      </section>
    <!-- /.content -->
  </div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="#">Employee Management.</a></strong>
  </footer>

</div>

</body>
</html>