

      function validateEmail(paramEmailID) {
        var filter = /^[0-9a-z.]+\@[a-z0-9]+\.[a-zA-z0-9]{2,4}$/;
        
        if (filter.test(paramEmailID)) {
          return true;
        } else {
          return false;
        }
      }

      function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57))
            return false;

        return true;
      }



    function isAlpha(evt) {
      evt = (evt) ? evt : window.event;
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      if (charCode > 31 &&  charCode != 32 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122)) {
          return false;
      }
      return true;
  }
  
  function fileUploadValidate() {
    var validExts = new Array(".xlsx", ".xls");
    if($('#fileUpload')[0].files.length === 0){
        alert("Kindly attach file "+
                 validExts.toString() + " types.")
        $('#fileUpload').focus();

        return false;
    }
  }

function isAlphaNumeric(evt) {
        var evt = (evt) ? evt : window.event;
        var kNumChar = (evt.which) ? evt.which : evt.keyCode;

        if(kNumChar != 46 && kNumChar > 31 && (kNumChar < 48 || kNumChar > 57))
            if(kNumChar > 31 && kNumChar !=32 && (kNumChar < 65 || kNumChar > 90) && (kNumChar < 97 || kNumChar > 122))

            return false;
          
        return true;

      }

  function copy(){

    var lclCheck = document.getElementById('chkSameAsAbove');
    var lclAddress = document.getElementById('txtPermanentAddress');
    var lclAddress1 = document.getElementById('txtCorrespondingAddress');
    if(lclCheck.checked){
        lclAddress1.value = lclAddress.value;
        } else {
          lclAddress1.value = '';
        }                                                             
    }  

      function toUpperCaseLet() {

            var lclStr =  document.getElementById("txtGSTIN").value;
            document.getElementById("txtGSTIN").value = lclStr.toUpperCase();

          }

      function isAlphaNumeric(evt) {
        var evt = (evt) ? evt : window.event;
        var kNumChar = (evt.which) ? evt.which : evt.keyCode;

        if(kNumChar != 46 && kNumChar > 31 && (kNumChar < 48 || kNumChar > 57))
            if(kNumChar > 31 && kNumChar !=32 && (kNumChar < 65 || kNumChar > 90) && (kNumChar < 97 || kNumChar > 122))

            return false;
          
        return true;

      }

      function toUppCaseLet() {

            var lclStr =  document.getElementById("txtPan").value;
            document.getElementById("txtPan").value = lclStr.toUpperCase();
          }

                function openUpload(paramId){
                        $('#'+paramId).click();
                    }

                    function delUploadBioData(paramId, paramType){

                        switch(paramType){
                            case 1:
                                    $('#'+paramId).attr("src", "uploaded-images/img/no_image.png");
                                break;
                            case 2:
                                    $('#'+paramId).attr("src", "uploaded-images/img/no_image.png");
                                break;
                            case 3: 
                                    $('#'+paramId).attr("src", "uploaded-images/img/no_image.png");
                                break;
                            case 4: 
                                    $('#'+paramId).attr("src", "uploaded-images/img/no_image.png");
                                break;

                        }
                        
                    }

                     function readAttachImage(input, paramId) {
                          if (input.files && input.files[0]) {
                              var reader = new FileReader();

                                  reader.onload = function(e) {
                                    binaryString = e.target.result;
                                    $('#'+ paramId).attr('src', binaryString);
                                                   
                                  };

                                     reader.readAsDataURL(input.files[0]);
                                  }
                              }
$(document).ready(function() {
      $("#txtDate").change(function() {

          var a = $("#txtDate").val();
          var weekday = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
          var b = new Date(a);
          var c = weekday[b.getDay()];
          $("#txtDay").val(c);
          $("#txtDate").one('click',function() {
            
          });
      });
});

$( document ).ready(function() {

$(document).on("keyup", function() {
    var sum = 0;
    $("#txtCasualLeave,#txtSickLeave,#txtPrivilegeLeave,#txtMaternityLeave,#txtStudyLeave,#txtPaternityLeave,#txtAnnualLeave,#txtPaidLeave").each(function(){
        sum += +$(this).val();
    });
    $("#txtTotalLeave").val(sum);
});

$(document).on("keyup", function() {
    var sum = 0;
    $("#txtCasualLeave1,#txtSickLeave1,#txtPrivilegeLeave1,#txtMaternityLeave1,#txtStudyLeave1,#txtPaternityLeave1,#txtAnnualLeave1,#txtPaidLeave1").each(function(){
        sum += +$(this).val();
    });
    $("#txtTotalLeave1").val(sum);
});

//Payroll calculation
$(document).on("keyup", function() {
    var sum = 0;

    $("#txtBasicSalary1,#txtHRA1,#txtBonus1,#txtOtherAllow1,#txtIncentive1").each(function(){
        sum += +$(this).val();
    });
    $("#txtGrossSalary1").val(sum);
});

$(document).on("keyup", function() {
    var sum = 0;

    $("#txtBasicSalary, #txtHRA, #txtBonus, #txtOtherAllow, #txtIncentive").each(function(){
        sum += +$(this).val();
    });
    $("#txtGrossSalary").val(sum);
});

$(document).on("keyup", function() {
    var min = 0;
    $("#txtPF1,#txtLoan1,#txtTax1,#txtInsurance1").each(function(){
        min -= -$(this).val();
    });
    var lclGross = $("#txtGrossSalary1").val();
    var lclGrossSalary = parseFloat(lclGross) - parseFloat(min);
    $("#txtGrossSalary1").val(lclGrossSalary);
// }
});

$(document).on("keyup", function() {
    var min = 0;
    $("#txtPF, #txtLoan, #txtTax, #txtInsurance").each(function(){
        min -= -$(this).val();
    });
    var lclGross = $("#txtGrossSalary").val();
    var lclGrossSalary = (parseFloat(lclGross) - parseFloat(min)).toFixed(2);
    $("#txtGrossSalary").val(lclGrossSalary);
// }
  });

$("#txtDateTo").change(function() {

        var date1 = new Date($('#txtDateFrom').val());
        var date2 = new Date($('#txtDateTo').val());
        var dayDiff = Math.abs(date2.getTime() - date1.getTime());
        var diffDays = Math.ceil(dayDiff / (1000 * 3600 * 24)); 
        var diffDay = diffDays + 1;

        if(isNaN(diffDay)){

        } else {
                  
        $("#txtDays").val(diffDay);
        }
        $("#txtDateTo").one('click',function() {
            
        });
    });

});


//Address
function copyadd()
  {
    if(chkSameAsAbove.checked == true) 
     {
      $('#txtPerArea').val($('#txtArea').val());
      $('#txtPerPinCode').val($('#txtPinCode').val());
      $('#txtPerCity').val($('#txtCity').val());
      $('#txtPerState').val($('#txtState').val());
      $('#txtPerCountry').val($('#txtCountry').val());
      
     }
     else if(chkSameAsAbove.checked == false)
   {
     $('#txtPerArea').val('');
    $('#txtPerPinCode').val('');
    $('#txtPerCity').val('');
    $('#txtPerState').val('');
    $('#txtPerCountry').val(''); 
   } 
  }

  function copyadd1()
  {
    if(chkSameAsAbove1.checked == true) 
     {

      $('#txtPerArea1').val($('#txtArea1').val());
      $('#txtPerPinCode1').val($('#txtPinCode1').val());
      $('#txtPerCity1').val($('#txtCity1').val());
      $('#txtPerState1').val($('#txtState1').val());
      $('#txtPerCountry1').val($('#txtCountry1').val());
     }
     else if(chkSameAsAbove1.checked == false)
   {

    $('#txtPerArea1').val('');
    $('#txtPerPinCode1').val('');
    $('#txtPerCity1').val('');
    $('#txtPerState1').val('');
    $('#txtPerCountry1').val(''); 
   } 
  }
