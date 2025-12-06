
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
  <script src="{{ URL::asset('/js/aes.js') }}"></script>
  <script src="{{ URL::asset('/js/base64.js') }}"></script>
  

  
  </head>
  <style type="text/css">
  input[type="checkbox"] {
    cursor: pointer;
    outline: 0;
    background: white;
    height: 16px;
    width: 16px;
    border: 10px solid orange;

  }

 .comment {
      position: relative;
      font-size: 14px;
      font-family: Merriweather;
      border: 4px solid orange;
      border-radius: 25px;

 }

 #mainTitle {
      font-weight: bold;
      font-family: Monospace;
      text-shadow: 2px 2px;
      color: blue;

 }

</style>

<script type="text/javascript">

  $( document ).ready(function() {

      var j = 0;
    $("#btn_submit").click(function() {
        submit();
    });

    $('#checkbox'+j).click(function() {
      if($(this).not(':checked'))
          alert('unchecked');
      else
          alert('checked');
    });

   
  });



   function submit() {
              $("#txtQuestion").val('');
              $("#txtOption").val('');
              $("#txtComment").val('');

             var count = $("input:checked").length;
             if(count < j) {
                alert("Please check all questions options");
                return false;
             }
             
              for (var x = 1; x <= j; x++) {
            
                var lclQuestion = $("#question"+x).text();
                 // alert(lclQuestion);
                var lclOption = $("input[type=radio][id=checkBox"+x+"]:checked").val();
                 // alert(lclOption);
                var lclComment = $("#comment"+x).val();
                 // alert(lclComment);
                if(lclQuestion == undefined || lclQuestion == ""){

                } else {
                    if($("#txtQuestion").val() != ""){
                      $("#txtQuestion").val($("#txtQuestion").val()+"<>"+lclQuestion);
                    } else{
                      $("#txtQuestion").val(lclQuestion);
                    }
                  
                    if($("#txtOption").val() != ""){
                      $("#txtOption").val($("#txtOption").val()+"<>"+lclOption);
                    } else{
                        $("#txtOption").val(lclOption);
                    }
                  
                  if(lclComment == undefined || lclComment == ""){
                    // alert(lclComment);
                    if($("#txtComment").val() != ""){
                      $("#txtComment").val($("#txtComment").val()+"<>");
                  } else{
                      $("#txtComment").val("<>");
                  }
                } else{
                  if($("#txtComment").val() != ""){
                      $("#txtComment").val($("#txtComment").val()+"<>"+lclComment);
                      // alert(lclComment);
                  } else{
                      $("#txtComment").val(lclComment);
                  }  
                }
                  
                }
              
              }
               var formData = new FormData();
               formData.append("mainTitle", $("#mainTitle").text());
               formData.append("txtReg", $("#txtReg").val());
               formData.append('txtStudentName', $("#txtStudentName").text());
               formData.append('txtStudentEmail', $("#txtStudentEmail").text());
               formData.append('txtMobileNo', $("#txtMobileNo").text());
               formData.append('txtCollegeName', $("#txtCollegeName").text());
               formData.append('txtQuestion', $("#txtQuestion").val());
               formData.append('txtOption', $("#txtOption").val());
               formData.append('txtComment', $("#txtComment").val());
               $.ajax({
                  url: "{{ url('/get_feedback_data/post/feedback_form') }}",
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     // if(response == 1) {
                        alert("Feedback Form Submited successfully");
                        $("#btn_submit").prop("disabled", false);
                        localStorage.clear();
                        location.reload();
                       window.location.href = "thank_you";
                        localStorage.clear();

                        // $("#dataRecord").bootgrid('reload');
                        // $('#add_pro_model').modal('hide');

                     // } 

                  }
              });
            }

    function myFunction(){
      var lclRegType = $("#txtRegType").val();
      var lclReg = $("#txtReg").val();
    }


    function UrlData(){

        if(localStorage.length === 0) {
          alert("You have given feedback already or you are not allowed access this file.");
          window.location.href = "feedback_login";
        }
          var formData = new FormData();
          formData.append("txtRegType", $("#txtRegType").val());
          formData.append("txtReg", $("#txtReg").val());
          if($("#txtRegType").val() == 1){
            $("#mainTitle").text("Course Registration");

          } else if($("#txtRegType").val() == 2){
            $("#mainTitle").val($("#txtRegType").val()).text("Internship Registration");

          } else if($("#txtRegType").val() == 3){
            $("#mainTitle").val($("#txtRegType").val()).text("Project Registration");

          } else if($("#txtRegType").val() == 4){
            $("#mainTitle").val($("#txtRegType").val()).text("Workshop Registration");

          }

          var studentName = JSON.parse(localStorage.getItem("lclName")) || [];
          // alert(studentName);
          $("#txtStudentName").text(studentName);
          var studentEmail = JSON.parse(localStorage.getItem("lclEmail")) || [];
          $("#txtStudentEmail").text(studentEmail);
          var studentMobile = JSON.parse(localStorage.getItem("lclMobile")) || [];
          $("#txtMobileNo").text(studentMobile);
          var collegeName = JSON.parse(localStorage.getItem("lclCollege")) || [];
          $("#txtCollegeName").text(collegeName);

           $.ajaxSetup({
              headers: {
                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                       }
                     });
               $.ajax({
                    url: "{{ url('/get_url_data/post/feedback_form') }}",
                    method: 'post',
                      data: {
                        formData
                        },
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {

                          // alert("");
                           var key = lclAppKey;
                           var iv = 'a1a2a3a4a5a6a7a8b1b2b3b4b5b6b7b8';
                           var encrypted_json = JSON.parse(Base64.decode(response));

                           var decrypted = CryptoJS.AES.decrypt(encrypted_json.value, CryptoJS.enc.Base64.parse(key), {
                                       iv : CryptoJS.enc.Base64.parse(encrypted_json.iv)
                            });
                              // console.log(decrypted);
                            lclDecryptedStr = decrypted.toString(CryptoJS.enc.Utf8);
                              // console.log(lclDecryptedStr);
                            var pos = lclDecryptedStr.indexOf("[");
                              // console.log(pos);
                            var strLen = lclDecryptedStr.length - 2;
                            var strImgSrc = lclDecryptedStr.slice(pos, strLen);
                              // console.log(strImgSrc);
                            var lclObj = JSON.parse(strImgSrc);
                              console.log(lclObj);
                              $("input[type=checkbox]").prop('checked',false);
                              var lclCourse = $('#proId1').val();
                                var array = lclCourse;
                               $.each(array,function(i) {
                                  // alert(array[i]);
                                $("input[type=checkbox][value='"+array[i]+"']").prop('checked',true);
                                });
                            var count = 0;
                             for(var i = 0; i < lclObj.length; i++) {
                               j = i+1;
                               
                                $("#txtRegType").val(lclObj[i].con_reg_type);
                                $("#txtRegType").val(lclObj[i].con_title);

                                $("#divQuestion").append('<div class="form-group col-sm-12"><span id="question'+j+'"><b>Q'+j+'.'+lclObj[i].con_question+'</b></span></div><div class="form-group col-sm-2"><input type="radio" name="check'+j+'" id="checkBox'+j+'" class="chk" value="5"><label>'+lclObj[i].con_option1+'</label></div> <div class="form-group col-sm-2"><input type="radio" name="check'+j+'" id="checkBox'+j+'" class="chk" value="4"><label>'+lclObj[i].con_option2+'</label></div><div class="form-group col-sm-2"><input type="radio" name="check'+j+'" id="checkBox'+j+'" value="3" class="chk"><label>'+lclObj[i].con_option3+'</label></div><div class="form-group col-sm-2"><input type="radio" name="check'+j+'" id="checkBox'+j+'" class="chk" value="2"><label>'+lclObj[i].con_option4+'</label></div><div class="form-group col-sm-2"><input type="radio" id="checkBox'+j+'" name="check'+j+'" value="1" class="chk"><label>'+lclObj[i].con_option5+'</label></div>');
                                // alert(j);
                                if(lclObj[i].con_chk_comment == 1){
                                  $("#divQuestion").append('<div class="form-group col-sm-9"><textarea rows="4" class="comment form-control"  id="comment'+j+'" placeholder=" Comment"></textarea></div>')
                                } 
                                
                             }

                         
                        }
   
                    });
      }
</script>

<body style="background-color: lightblue; background-image: linear-gradient(to right, white , yellow);" onload="UrlData()">

<input type="hidden" id="txtRegType" value="{{ request()->get('regtype') }}">
<input type="hidden" id="txtReg" value="{{ request()->get('reg') }}">
<div class="col-sm-6"><b>
  <span>Dont Refresh Page For Security Purpose</span>
 </div>
 
<div style="padding: 50px;">
  <div class="form-group">
    <h2><center><span id="mainTitle">Registration</span></center></h2>  
  </div>

 

  <div class="col-sm-6"><b>
  Name : </b><span id="txtStudentName"></span>
 </div>

  <div class="form-group col-sm-6">
  <b>Mobile No:</b><span id="txtMobileNo"></span>
 </div>

  <div class="form-group col-sm-6">
  <b>Email: </b><span id="txtStudentEmail"></span>
 </div>

  <div class="form-group col-sm-6">
  <b>College Name: </b><span id="txtCollegeName"></span>
  </div>

  <div class="form-group" id="divQuestion">
   
  </div>

  <div class="form-group" id="divComment">
   
  </div>
    <input type="hidden" id="txtQuestion">
    <input type="hidden" id="txtOption">
    <input type="hidden" id="txtComment">

</div>
 <div class="form-group col-sm-12">
    <center><button type="button" id="btn_submit" class="btn btn-primary" >Submit Form</button></center>
</div>
</body>
</html>
