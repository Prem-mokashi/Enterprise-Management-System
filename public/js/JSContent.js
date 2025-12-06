

 $( document ).ready(function() {

  var _URL = window.URL || window.webkitURL;

  // Title Image

$("#txtImage").change(function(e) {
    var file, img;

    if ((file = this.files[0])) {
        img = new Image();
        img.onload = function() {

        if($("#selImageSize").val() == "1") {

          if(this.width == 468 && this.height == 60) {
            
          } else {
             alert("Please Select Image with Width 468px and Height 60px.");
             $("#txtImage").val('');
             
          }
        } else if($("#selImageSize").val() == "2") {

        if(this.width == 336 && this.height == 280) {
            
          } else {
             alert("Please Select Image with Width 336px and Height 280px.");
             $("#txtImage").val(''); 
          }

        } else if($("#selImageSize").val() == "3") {

          if(this.width == 728 && this.height == 90) {
            
          } else {
             alert("Please Select Image with Width 728px and Height 90px.");
             $("#txtImage").val('');
          }

        } else if($("#selImageSize").val() == "5") {

          if(this.width == 236 && this.height == 280) {
            
          } else {
             alert("Please Select Image with Width 236px and Height 280px.");
             $("#txtImage").val('');
          }

        } else if($("#selImageSize").val() == "6") {

          if(this.width == 236 && this.height == 480) {
            
          } else {
             alert("Please Select Image with Width 236px and Height 480px.");
             $("#txtImage").val('');
          }
        }

      };
        img.onerror = function() {
            // alert( "not a valid file: " + file.type);
        };
        img.src = _URL.createObjectURL(file);

    }
  });

$("#txtImage1").change(function(e) {
    var file, img;

    if ((file = this.files[0])) {
        img = new Image();
        img.onload = function() {
           if($("#selImageSize1").val() == "1") {

          if(this.width == 468 && this.height == 60) {
            
          } else {
            alert("Please Select Image with Width 468px and Height 60px.");
             $("#txtImage1").val(''); 
             $('#imgBioData1').attr("src", "utility/img/no_image.png");
          }
        } else if($("#selImageSize1").val() == "2") {

        if(this.width == 336 && this.height == 280) {
            
          } else {
            alert("Please Select Image with Width 336px and Height 280px.");
             $("#txtImage1").val(''); 
             $('#imgBioData1').attr("src", "utility/img/no_image.png");
          }

        } else if($("#selImageSize1").val() == "3") {

          if(this.width == 728 && this.height == 90) {
            
          } else {
            alert("Please Select Image with Width 728px and Height 90px.");
             $("#txtImage1").val(''); 
             $('#imgBioData1').attr("src", "utility/img/no_image.png");
          }

        } else if($("#selImageSize").val() == "5") {

          if(this.width == 236 && this.height == 280) {
            
          } else {
             alert("Please Select Image with Width 236px and Height 280px.");
             $("#txtImage").val('');
          }

        } else if($("#selImageSize").val() == "6") {

          if(this.width == 236 && this.height == 480) {
            
          } else {
             alert("Please Select Image with Width 236px and Height 480px.");
             $("#txtImage").val('');
          }
        }

      };
        img.onerror = function() {
            // alert( "not a valid file: " + file.type);
        };
        img.src = _URL.createObjectURL(file);


    }
  });



    $(function () {
    $("#txtImage").change(function () {
        if (typeof (FileReader) != "undefined") {
          
            var regex = /^([a-zA-Z0-9\s_\\.\-:()])+(.jpg|.png)$/;
            $($(this)[0].files).each(function () {
                var file = $(this);
                if (regex.test(file[0].name.toLowerCase())) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = $("<img />");
                        var a = " ";
                      
                    }
                    reader.readAsDataURL(file[0]);
                } else {
                    alert(file[0].name + " is not a valid image file.");
                    $("#txtImage1").val(''); 
                    // dvPreview.html("");
                    return false;
                }
            });
        } else {
            // alert("This browser does not support HTML5 FileReader.");
        }
    });
});


$(function () {
    $("#txtImage1").change(function () {
        if (typeof (FileReader) != "undefined") {
            // var dvPreview = $(".gallery");
            // dvPreview.html("");
            var regex = /^([a-zA-Z0-9\s_\\.\-:()])+(.jpg|.png)$/;
            $($(this)[0].files).each(function () {
                var file = $(this);
                if (regex.test(file[0].name.toLowerCase())) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = $("<img />");
                        var a = " ";
                      
                    }
                    reader.readAsDataURL(file[0]);
                } else {
                    alert(file[0].name + " is not a valid image file.");
                    $("#txtImage2").val(''); 
                    // dvPreview.html("");
                    return false;
                }
            });
        } else {
            // alert("This browser does not support HTML5 FileReader.");
        }
        });
      });



         $(document).on('keydown', 'input,select,button', function (ee) {
            if (ee.which == 13) {
                // ee.preventDefault();
                // Get all focusable elements on the page
                var $canfocus = $("#txtFullName, #txtEmailID, #txtPhoneNo, #txtURL, #txtStartDate, #txtEndDate");

                var index = $canfocus.index(this) + 1;
                if (index >= $canfocus.length) index = 0;
                $canfocus.eq(index).focus();

               }
            });

       });

 $(function () {
    $("#txtUploadDetails").change(function () {
        if (typeof (FileReader) != "undefined") {
          
            var regex = /^([a-zA-Z0-9\s_\\.\-:()])+(.xls|.xlsx)$/;
            $($(this)[0].files).each(function () {
                var file = $(this);
                if (regex.test(file[0].name.toLowerCase())) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var img = $("<img />");
                        var a = " ";
                      
                    }
                    reader.readAsDataURL(file[0]);
                } else {
                    alert(file[0].name + " is not a valid image file select excel file.");
                    $("#txtUploadDetails").val(''); 
                    // dvPreview.html("");
                    return false;
                }
            });
        } else {
            // alert("This browser does not support HTML5 FileReader.");
        }
    });
});