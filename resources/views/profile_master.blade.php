
<!DOCTYPE html>
<html>
<head>

  <!--
    ====================================
      Designed By : Infy SKY Team
      Author      : Santosh Yadav
    ====================================
  -->
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>ROBOTICS | PROFILE MASTER </title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">

  <link rel="stylesheet" href="{{ URL::asset('/css/jquery.bootgrid.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css/ionicons.min.css') }}">

  <!-- DataTables -->
  <!-- <link rel="stylesheet" href="{{ URL::asset('/plugins/datatables/dataTables.bootstrap.css') }}"> -->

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

    $("#btn_modal_open1").click(function() {
      $('#update_password').modal('show');
    });

     $("#btn_modal_open").click(function() {
        $('#update_profile').modal('show');
     });

   $("#btn_edit").click(function() {

              $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

      var formData = new FormData();
      if($("#txtProfilePhoto").val() != "") {

          var lclImage1 = document.getElementById("txtProfilePhoto");
          var lclImage2 = lclImage1.files[0];
          formData.append("image1", lclImage2);
          $("#txtImage").val("");

      } else if($("#txtProfilePhoto").val() == "" && $("#txtImage").val() == "") {
        alert("Please Select Profile Photo");
        return false;
      }

              if( $('#txtEmailID').val().trim().length <=0 ) {
                  alert("Please Enter Email ID.");
                  $('#txtEmailID').focus();
                  return false;
              }

              if(!validateEmail($('#txtEmailID').val())) {
                  alert("Please Enter Valid Email ID.");
                  $('#txtEmailID').focus();
                  return false;
              }

              if( $('#txtMobileNo').val() == "" ) {
                  alert("Please Enter Mobile Number.");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtMobileNo').val().length < 10) {
                  alert("Please Enter 10 digits of Mobile Number.");
                  $('#txtMobileNo').focus();
                  return false;
              }

              if( $('#txtAddress').val() == "" ) {
                  alert("Please Enter Address.");
                  $('#txtAddress').focus();
                  return false;
              }

          formData.append("txtMobileNo", $("#txtMobileNo").val());
          formData.append("txtEmailID", $("#txtEmailID").val());
          formData.append("txtAddress", $("#txtAddress").val());
          formData.append("txtImage", $("#txtImage").val());
          formData.append("txtUser", $("#txtUser").val());
      
          $.ajax({
            url: "{{ url('/profile/profile_update') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(response) {

              if(response == 1) {

                alert("Profile Successfully Updated:");
                location.reload();
                
              }
              
          }
    });
  });

    $("#btn_password").click(function() {

        var lclPassword = $("#txtPassword").val();

        // alert("{{ Auth::user()->password }}");

        if($("#txtPrevPassword").val().length < 1) {
            alert("Please Enter Previous Password");
            $("#txtPrevPassword").focus();
            return false;

          }

        if($("#txtPassword").val().length > 0) {
          if($("#txtPrevPassword").val().length < 1) {
            alert("Please Enter Previous Password");
            $("#txtPrevPassword").focus();
            return false;

          }

        }

        if($("#txtPassword").val().length < 8 || $("#txtPassword").val().length > 16) {
          alert("Password Length Should be Minimum 8 and Maximum 16 Characters");
          $("#txtPassword").focus();
          return false;

        }
        // var regex = /^[!\^\\)\(=._-]+$/g;
        // if(lclPassword.regex) {
        //   alert("Password Not in Format");
        // }

        if(!lclPassword.match(/[$%&*+@#]/)) {
          alert("Please Don`t Enter Special Characters Other than Mentioned");
          return false;
        }

        if(lclPassword.match(/[$%&*+@#]/)) {
          
        } else {
          alert("Password should Contain Atleast 1 Special Characters $%&@#*+");
          $("#txtPassword").focus();
          return false;
        }

        if(lclPassword.match(/[a-z]/)) {

        } else {
          alert("Password should Contain Atleast 1 LowerCase Latter");
          $("#txtPassword").focus();
          return false;
        }

        if(lclPassword.match(/[A-Z]/)) {

        } else {
          alert("Password should Contain Atleast 1 UpperCase Latter");
          $("#txtPassword").focus();
          return false;
        }

        if(lclPassword.match(/[0-9]/)) {

        } else {
          alert("Password should Contain Atleast 1 Number");
          $("#txtPassword").focus();
          return false;
        }

        if(($("#txtPassword").val().length != $("#txtConPassword").val().length) || ($("#txtPassword").val() != $("#txtConPassword").val())) {
           alert("Please Enter Same Password as Confirm Password");
           $("#txtConPassword").focus();
           return false;
        }

            $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

          var formData = new FormData();

          formData.append("txtPrevPassword", $("#txtPrevPassword").val());
          formData.append("txtPassword", $("#txtPassword").val());
      
          $.ajax({
            url: "{{ url('/profile/password_update') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {

              if(response == "10") {

                alert("Previous Password is Not Correct");
                $("#txtPrevPassword").focus();

              } else if(response == "1") {

                location.reload(); // then reload the page.(3);
                alert("Password Updated Successfully:");
                
              }
              
          }
    });


    });
});
</script>

</head>
<body class="hold-transition skin-sky sidebar-mini">

<div class="wrapper">

    @include('layouts.nav_url')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        PROFILE
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">PROFILE</li>
      </ol>
    </section>


   <!-- Main content -->
    <section class="content">
     
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Profile</h3>
            </div>
            
            <div class="box-body">

              <div class="profileDiv">
              <form method="post" id="frm_profile">

              <h3>Personal Information</h3>
              <div class="row">
                <div class="form-group col-sm-4">
                  <label class="control-label">Name:</label>
                  <br>
                  {{ Auth::user()->name }}
                </div>
              </div>
           
              <div class="row">
                <div class="form-group col-sm-4">
                  <label>Mobile Number:</label>
                  <br>
                  {{ Auth::user()->mobile_no }}
                  
                </div>
              </div>

              <div class="row">
                <div class="form-group col-sm-4">
                  <label>Email ID:</label>
                  <!-- <input type="text" name="txtEmailID" id="txtEmailID" class="form-control" value=""> -->
                  <br>
                  {{ Auth::user()->email }}
                </div>
              </div>

              <div class="row">
                <div class="form-group col-sm-4">
                  <label>Address:</label>
                  <!-- <textarea name="txtAddress" id="txtAddress" class="form-control"></textarea> -->
                  <br>
                  {{ Auth::user()->postal_address }}
                </div>
              </div>

              <div class="row">
                <div class="form-group col-sm-4">
                     <button type="button" style="width: 50%;" id="btn_modal_open" class="btn btn-primary" value="clear">Update Profile</button>
                </div>
              </div>
              </form>
            </div>


              <div class="row">
                <div class="form-group col-sm-4">
                     <button type="button" style="width: 50%;" id="btn_modal_open1" class="btn btn-primary" value="clear">Update Password</button>
                </div>
              </div>

            </div>
          </div>

    </section>
  </div>

  <div id="update_profile" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Personal Information</h4>
            </div>
            <div class="modal-body">

                    <div class="profileDiv">
                      <form method="post">
                         @csrf
                        <div class="form-group">
                          <label class="control-label">Name:</label>
                          <input type="text" value="{{ Auth::user()->name }}" class="form-control" id="txtUser" name="txtUser" placeholder="User" readonly>
                        </div>

                        <div class="form-group">
                            <label>Profile Photo: *</label>
                            <input type="file" name="txtProfilePhoto" id="txtProfilePhoto" class="form-control">
                        </div>

                        <div class="form-group">
                          <label>Mobile Number:*</label>
                          <input type="text" name="txtMobileNo" id="txtMobileNo" maxlength="10" class="form-control" value="{{ Auth::user()->mobile_no }}" onkeypress="return isNumber(event);">
                        </div>

                        <div class="form-group">
                          <label>Email ID:*</label>
                          <input type="text" name="txtEmailID" id="txtEmailID" class="form-control" value="{{ Auth::user()->email }}">
                        </div>

                        <div class="form-group">
                          <label>Address:*</label>
                          <textarea name="txtAddress" id="txtAddress" class="form-control">{{ Auth::user()->postal_address }}</textarea>
                        </div>

                        <div class="form-group">
                          <input type="hidden" name="txtImage" id="txtImage" value="{{ Auth::user()->photo }}">
                        </div>

                      <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" id="btn_edit" class="btn btn-primary">Update Profile</button>
                  </div>
                </form>
              </div>
        </div>
    </div>
  </div>
</div>

<div id="update_password" class="modal fade" value="reset" class="modal hide" data-backdrop="static" data-keyboard="false"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Update Password</h4>
            </div>
            <div class="modal-body">
                <div class="passwordDiv">
              <form method="POST">
                 @csrf
                   <h3>Change Password</h3>

                <div class="form-group">
                  <label>Previous Password:</label>
                  <input type="password" name="txtPrevPassword" id="txtPrevPassword" class="form-control">
                </div>

                <div class="form-group">
                  <b style="color: red;">Note</b> : <span style="font-size: 13px;">(Atleast 1 UpperCase Latter, 1 LowerCase Latter, 1 Number, 1 Symbol(@#$%&*+), Minimum Length 8 and Maximum Length 16)</span><br>
                  <label>Password :</label>
                  <input type="password" name="txtPassword" id="txtPassword" class="form-control" title="Atleast 1 UpperCase Latter, 1 LowerCase Latter, 1 Number, 1 Symbol(@#$%&*+), Minimum Length 8 and Maximum Length 16">
                </div>

                <div class="form-group">
                  <label>Confirm Password:</label>
                  <input type="password" name="txtConPassword" id="txtConPassword" class="form-control">
                </div>

              <div class="row">
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal" >Close</button>
                    <button type="button" id="btn_password" class="btn btn-primary">Update Password</button>
                  </div>
              </div>
              </form>
            </div>
               
        </div>
    </div>
  </div>
</div>
  
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>


</body>
</html>