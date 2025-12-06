    (function (i, s, o, g, r, a, m) {
                i['GoogleAnalyticsObject'] = r; i[r] = i[r] || function () {
                    (i[r].q = i[r].q || []).push(arguments)
                }, i[r].l = 1 * new Date(); a = s.createElement(o),
                    m = s.getElementsByTagName(o)[0]; a.async = 1; a.src = g; m.parentNode.insertBefore(a, m)
            })(window, document, 'script', '//www.google-analytics.com/analytics.js', 'ga');

            ga('create', 'UA-480416-6', 'auto');
            ga('require', 'GTM-MHTXNKF');
            ga('require', 'linkid');
            ga('send', 'pageview');
        
	JsBarcode(".barcode").init();
  $( document ).ready(function() {



     // Auto select share text
            $(".share input:text").focus(function () { $(this).select(); });

            // Adjust layout columns (assumes barcode part is in aside zone)
            if ($('.barcode-generator').parents('.zone-aside').length) {
                $('.zone-aside').parents('.col-md-4').addClass('col-md-6').removeClass('col-md-4');
                $('.zone-content').parents('.col-md-8').addClass('col-md-6').removeClass('col-md-8');
            }

            var generateImageUrl = 'https://mobiledemand-barcode.azurewebsites.net/barcode/image',
                generateSheetUrl = 'https://mobiledemand-barcode.azurewebsites.net/barcode/sheet',
                validationRules = {
                    UPC_A: { regex: /^[0-9]{11}$/, message: 'UPC-A code values must contain 11 digits (without checksum digit)' },
                    EAN_13: { regex: /^[0-9]{12}$/, message: 'EAN-13 code values must contain 12 digits (without checksum digit)' },
                    EAN_8: { regex: /^[0-9]{8}$/, message: 'EAN-8 codes must contain 8 numeric digits' },
                    ITF: { regex: /^(\d\d)+$/, message: 'ITF codes must contain an even number of only numeric digits' },
                    CODE_39: { regex: /^[0-9A-Z\-.$/\+%\*\s]*$/, message: 'Code 39 must contain only upper case letters, numeric digits and allowable special characters' },
                    CODE_128: { regex: /^[\000-\177]*$/, message: 'Code 128 must contain only ASCII characters' }
                };


	$('#generate_image_button').click(function () {

                var size = $('#size').val(),
                    symbology = $('input[name=symbology]:checked').val(),
                    content = $('#content').val(),
                    format = $('#format').val(),
                    text = $('#text').val(),
                    barcodeImageSrc = generateImageUrl + '?content=' + content + '&size=' + size + '&symbology=' + symbology + '&format=' + format + '&text=' + text;

                // Validate content for selected symbology
                var rule = validationRules[symbology];
                if (rule && !rule.regex.test(content)) {
                    $('#content-error').text(rule.message).fadeIn();
                } else {
                    // Hide initial message
                    $('#barcode-image-initial').hide();
                    $('#content-error').hide();
                    // Display generated barcode
                    $('#barcode-image').attr('src', barcodeImageSrc);
                    $('#barcode-download').attr('href', barcodeImageSrc);
                    $('#barcode-image-results').show();
                    // Track GA event
                    ga('send', 'event', 'barcode', 'generate single', symbology, 1);
                ajaxAction('add');

                }

            });

	            $('#generate_sheet_button').click(function () {
                
                // alert("sheet");
                var lines = $('#sheet_contents').val().split(/\n/),
                    contents = [],
                    symbology = $('input[name=symbology]:checked').val(),
                    text = $('#text').val(),
                    rule = validationRules[symbology];
                    // alert(lines);

          
                $('#content-error').hide();


                for (var i = 0; i < lines.length; i++) {
                    // only push this line if it contains a non whitespace character
                    if (/\S/.test(lines[i])) {
                        var trimmedContent = $.trim(lines[i]);
                        // alert(trimmedContent);
                        if (rule && !rule.regex.test(trimmedContent)) {
                            $('#content-error').text('Error on line ' + (i + 1) + ": " + rule.message).fadeIn();
                            return;
                        }
                        contents.push('c=' + trimmedContent);
                    }


                }
                ajaxAction('add');
                

                  // If we're running inside a UWP app, use windows integration
                if (typeof Windows !== 'undefined') {
                    var httpClient = new Windows.Web.Http.HttpClient();
                    var params = 'symbology=' + symbology + '&text=' + text + '&' + contents.join('&') + '&__RequestVerificationToken=rLQC5WiRF2GLgBlrWayRlipJ_rtvUv08kIj4TIwBqGPb-aCoRitfdxSb51KDV60Lrjh3BN1PgjG7hUDi37OR_UtHqzydEDuWd__86oLxTSw1';
                    var stringContent = new Windows.Web.Http.HttpStringContent(params, Windows.Storage.Streams.UnicodeEncoding.utf8, 'application/x-www-form-urlencoded');
                    var uri = new Windows.Foundation.Uri(generateSheetUrl);
                    httpClient.postAsync(uri, stringContent).then(function (result) {
                        return result.content.readAsBufferAsync();
                    }).then(function (responseStream) {
                        var downloadsFolder = Windows.Storage.DownloadsFolder;
                        downloadsFolder.createFileAsync("barcode-sheet.pdf", Windows.Storage.CreationCollisionOption.generateUniqueName)
                          .then(function (file) {
                              Windows.Storage.FileIO.writeBufferAsync(file, responseStream);
                              Windows.System.Launcher.launchFileAsync(file);

                              showWindowsToast('Barcode sheet generated and saved in downloads folder.');
                          });
                    });
                }
               else {
                    $.download(generateSheetUrl, 'symbology=' + symbology + '&text=' + text + '&' + contents.join('&') + '&__RequestVerificationToken=QonQD7JeNIu-IOdz6hzVhRM9Ajh1OKxAkbPf_M3ki94H1XFJU-DXREMgvV5kOd2YFM-IGmCJyCmGcKdk29QFu4t4Jw6_3CSZhxEKCgPnZO01');
                }

                // Track GA event
                ga('send', 'event', 'barcode', 'generate sheet', symbology, Math.min(contents.length, 150));
            });
 
        });

        
        jQuery.download = function (url, data, method) {
            if (url && data) {
                data = typeof data == 'string' ? data : jQuery.param(data);
                var inputs = '';
                jQuery.each(data.split('&'), function () {
                    var pair = this.split('=');
                    inputs += '<input type="hidden" name="' + pair[0] + '" value="' + pair[1] + '" />';
                });
                jQuery('<form action="' + url + '" method="' + (method || 'post') + '">' + inputs + '</form>')
                .appendTo('body').submit().remove();
            };
        };

  function ajaxAction(action) {

              if(action == "add") {

               $.ajaxSetup({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  }
               });

               var formData = new FormData();
               if($("#content").val() != ""){

                   formData.append("symbology", $("#symbology").val());
                   formData.append("text", $("#text").val());
                   formData.append("size", $("#size").val());
                   formData.append("format", $("#format").val());
                   formData.append("content", $("#content").val());
               } else if($("#sheet_contents").val() != "") {
                   formData.append("symbology", $("#symbology").val());
                   formData.append("text", $("#text").val());
                   formData.append("size", $("#size").val());
                   formData.append("format", $("#format").val());
                   formData.append("sheet_contents", $("#sheet_contents").val());
               }
               
               var lclInsertPost = $("#insertPost").attr('url');

               $.ajax({
                  url: lclInsertPost,
                  method: 'post',
                  data: formData,
                  processData: false,
                  contentType: false,
                  success: function(response) {

                     if(response == 1) {
                        alert("Details saved successfully, Thank you!!!");
                        $("#btn_add").prop("disabled", false);
                        // location.reload();
                        $("#dataRecord").bootgrid('reload');
                        $('#add_model').modal('hide');

                     } 
                  }
              });

             } 
            }
