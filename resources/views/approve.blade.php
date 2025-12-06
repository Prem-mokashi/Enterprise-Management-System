<!DOCTYPE html>
<html>
<head>
  <title>HRMS | APPROVE</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>

  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>

  <script src="{{ URL::asset('/js/jquery.bootgrid.min.js') }}"></script>

  <script src="{{ URL::asset('/js/app.min.js') }}"></script>
  <script src="{{ URL::asset('/js/common.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>

<style>
body, html {
  height: 100%;
  margin: 0;
}

.bgimg {
  /*background-image: url('/w3images/forestbridge.jpg');*/
  height: 100%;
  background-position: center;
  background-size: cover;
  position: relative;
  color: white;
  font-family: "Courier New", Courier, monospace;
  font-size: 25px;
}

.topleft {
  position: absolute;
  top: 0;
  left: 16px;
}

.bottomleft {
  position: absolute;
  bottom: 0;
  left: 16px;
}

.middle {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
}

hr {
  margin: auto;
  width: 40%;
}
</style>

<script type="text/javascript">
  // function sendApprove() {

  // }
</script>

</head>
<body>

<div class="bgimg">
  <div class="topleft">
    <!-- <p>Logo</p> -->
  </div>
  <div class="middle">
    <h1 id="msgText" style="color: black;">PLEASE WAIT...</h1>
    <hr>
    <!-- <p>35 days left</p> -->
  </div>
  <div class="bottomleft">
    <!-- <p>Some text</p> -->
    <input type="hidden" id="txtID" value="{{ app('request')->input('id')}}">
    <input type="hidden" id="txtEmailID" value="{{ app('request')->input('approve')}}">
    <input type="hidden" id="txtDays" value="{{ app('request')->input('days')}}">
    <input type="hidden" id="txtLeaveType" value="{{ app('request')->input('leaveType')}}">
  </div>
</div>

</body>

<script type="text/javascript">

  setTimeout(function(){ 
    updateLeave();
  }, 1000);
  


  function updateLeave() {

    // alert("Hi");
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

              var formData = new FormData();
              formData.append('id', $("#txtID").val());
              formData.append('txtEmailID', $("#txtEmailID").val());
              formData.append('txtDays', $("#txtDays").val());
              formData.append('txtLeaveType', $("#txtLeaveType").val());

               $.ajax({
                  url: "{{ url('update/approve') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {
                      // alert(response);
                      if(response == "1") {
                        $("#msgText").text("Leave Approved successfully");
                      } else {
                        $("#msgText").text("Action Already Taken");
                      }

                     
                  }
              });
    }
</script>
</html>
