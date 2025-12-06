
<!DOCTYPE html>
<html>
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
  <title>REGISTRATION |FEEDBACK FORM</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <meta http-equiv="refresh" content="300" >

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>
 
  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>

  <script src="{{ URL::asset('/js/appKey.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/js-base64@2.5.1/base64.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.2/rollups/aes.js"></script>
  

  
  </head>
  <style type="text/css">
   #title {
      font-weight: bold;
      font-family: -webkit-pictograph;
      color: black;
   }

 </style>



<body style="background-color: lightblue; background-image: linear-gradient(to right, white , yellow);">



<div style="padding: 50px;">
  <div class="form-group">
    <h2><center><span id="title">THANK YOU FOR YOUR VALUEABLE FEEDBACK</span></center></h2>  
  </div>

</div>

<script type="text/javascript">
      // Code to disable back button
    history.pushState(null,null,location.href);
    history.back();
    // history.forword();
    window.onpopstate = function(){
      history.go(1);
    }   
</script>
</body>
</html>
