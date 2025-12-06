
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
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
  <!-- <meta http-equiv="refresh" content="10" >  -->
  <title>BILLING-LARVEL | BARCODE GENERATOR </title>
  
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
  <script src="{{ URL::asset('/js/jsAdminReportRegistration.js') }}"></script>
  <script src="{{ URL::asset('/js/bootstrap-datepicker.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/js-base64@2.5.1/base64.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.2/rollups/aes.js"></script>
  <script src="{{ URL::asset('/js/JsBarcode.all.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.4/jspdf.min.js"></script>
  <script src="{{ URL::asset('/js/JsBarcodeGenerator.js') }}"></script>

 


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
        <li class="active">Barcode Generator</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
               <h3 class="box-title">Admin Dashboard <i class="fa fa-angle-right"></i><i class="fa fa-angle-right" style="position: relative; right: 3px;"></i> Barcode Generator</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <form method="post" id="frm_add">
                <input type="hidden" value="add" name="action" id="action">
                  <div class="row">
   

                      <div class="col-sm-12">
	                    <div class="form-group col-sm-3">
	                        <label for="symbology">Symbology</label>
	                        <div class="radio UPC_A">
	                            <label>
	                                <input type="radio" name="symbology" id="symbology" value="UPC_A" checked="">
	                                UPC-A
	                            </label>
	                        </div>
	                        <div class="radio EAN_13">
	                            <label data-original-title="" title="">
	                                <input type="radio" name="symbology" id="symbology" value="EAN_13">
	                                EAN-13
	                            </label>
	                        </div>
	                        <div class="radio EAN_8">
	                            <label data-original-title="" title="">
	                                <input type="radio" name="symbology" id="symbology" value="EAN_8">
	                                EAN-8
	                            </label>
	                        </div>
	                        <div class="radio QR_CODE">
	                            <label data-original-title="" title="">
	                                <input type="radio" name="symbology" id="symbology" value="QR_CODE">
	                                QR
	                            </label>
	                        </div>
	                        <div class="radio ITF">
	                            <label data-original-title="" title="">
	                                <input type="radio" name="symbology" id="symbology" value="ITF">
	                                ITF
	                            </label>
	                        </div>
	                        <div class="radio CODE_39">
	                            <label data-original-title="" title="">
	                                <input type="radio" name="symbology" id="symbology" value="CODE_39">
	                                Code 39
	                            </label>
	                        </div>
	                        <div class="radio CODE_128">
	                            <label data-original-title="" title="">
	                                <input type="radio" name="symbology" id="symbology" value="CODE_128">
	                                Code 128
	                            </label>
	                        </div>
	                    </div>
                    <div class="form-group col-sm-3">
                        <label for="format">Include Text</label>
                        <select id="text" class="form-control">
                            <option value="true">Yes</option>
                            <option value="false">No</option>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="size">Image Size</label>
                        <select id="size" class="form-control">
                            <option value="50">Small</option>
                            <option value="100" selected="">Medium</option>
                            <option value="200">Large</option>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="format">Image Format</label>
                        <select id="format" class="form-control">
                            <option value="png">PNG</option>
                            <option value="jpg">JPG</option>
                            <option value="gif">GIF</option>
                        </select>
                    </div>
                    <div class="form-group col-sm-3">
                        <label for="value">Barcode Value</label>
                        <input type="text" class="form-control" id="content" placeholder="enter barcode content" value="1">
                    </div>

                    <div class="form-group col-sm-6">
		                <label for="value">Barcode Values (one per line)</label>
		                <input type="text" class="form-control" id="sheet_contents" placeholder="enter values or copy/paste from spreadsheet" value="1">
		            </div>
                    <div id="content-error" class="alert alert-danger" style="display:none;"></div>
                    <button type="button" id="generate_image_button" class="btn btn-primary">Generate Barcode Image</button>
                    <button type="button" id="generate_sheet_button" class="btn btn-primary">Generate Barcode Sheet</button>

                </div>

<img id="barcode1"/>
                <div class="col-sm-6">
                    <div class="well">
                        <h3>Barcode Image</h3>
                        <div id="barcode-image-initial">Select options and click generate button to display barcode image.</div>
                        <div id="barcode-image-results" style="display: none;">
                            <img id="barcode-image">
                            <div>
                                <a id="barcode-download" target="_blank" href="" class="btn btn-primary btn-sm"><i class="fa fa-download"></i> Download</a>
                            </div>
                        </div>
                    </div>
                    </div>

                    <div style="display: none;">
                        <input type="text" id="insertPost" url="{{ url('/insert/post/barcode_generator') }}">
                      
                    </div>
                </form>


              
                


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
    <strong>Designed by <a href="http://infysky.com">Infy SKY.</a></strong>
  </footer>

</div>

</body>
</html>

