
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
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>REGISTRATION | Admin Dashboard</title>
  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <meta http-equiv="refresh" content="300" >

  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="{{ URL::asset('/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ URL::asset('/css/font-awesome.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ URL::asset('/css//ionicons.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ URL::asset('/css/theme.css') }}">
  <link rel="stylesheet" href="{{ URL::asset('/css/common.css') }}">

  <!-- jQuery 2.2.0 -->
  <script src="{{ URL::asset('/js/jQuery-2.2.0.min.js') }}"></script>
 
  <!-- Bootstrap 3.3.6 -->
  <script src="{{ URL::asset('/js/bootstrap.min.js') }}"></script>
  <!-- DataTables -->
  <!-- <script src="{{ URL::asset('/js/datatables/jquery.dataTables.min.js') }}"></script> -->
  <!-- <script src="{{ URL::asset('/js/datatables/dataTables.bootstrap.min.js') }}"></script> -->
  <!-- SlimScroll -->
  <script src="{{ URL::asset('/js/slimScroll/jquery.slimscroll.min.js') }}"></script>
  <!-- FastClick -->
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.min.js"></script> -->
  <!-- <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script> -->
  <script src="{{ URL::asset('/js/fastclick/fastclick.js') }}"></script>
  <script src="{{ URL::asset('/js/app.min.js') }}"></script>

  <script src="https://code.highcharts.com/highcharts.js"></script>
  <script src="https://code.highcharts.com/modules/data.js"></script>
  <script src="https://code.highcharts.com/modules/exporting.js"></script>
  <script src="https://code.highcharts.com/modules/export-data.js"></script>

  <script type="text/javascript">
    $(document).ready(function(){
      // post views
      $("#container1").show();
      $("#container2").hide();
      $("#container3").hide();
      $("#container4").hide();

      // post cout
      $("#container6").show();
      $("#container7").hide();
      $("#container8").hide();
      $("#container9").hide();

      // ads views
      $("#container11").hide();
      $("#container12").show();
      $("#container13").hide();
      $("#container14").hide();

      // ads count
      $("#container16").show();
      $("#container17").hide();
      $("#container18").hide();
      $("#container19").hide();

      $("#selDays1").change(function() {
        if($("#selDays1").val() == "7postView") {
          $("#container1").show();
          $("#container2").hide();
          $("#container3").hide();
          $("#container4").hide();
        } else if($("#selDays1").val() == "28postView") {
          $("#container1").hide();
          $("#container2").show();
          $("#container3").hide();
          $("#container4").hide();
        } else if($("#selDays1").val() == "90postView"){
          $("#container1").hide();
          $("#container2").hide();
          $("#container3").show();
          $("#container4").hide();
        } else if($("#selDays1").val() == "365postView") {
          $("#container1").hide();
          $("#container2").hide();
          $("#container3").hide();
          $("#container4").show();
        }
      });

      $("#selDays2").change(function() {
        if($("#selDays2").val() == "7postCount") {
          $("#container6").show();
          $("#container7").hide();
          $("#container8").hide();
          $("#container9").hide();
        } else if($("#selDays2").val() == "28postCount") {
          $("#container6").hide();
          $("#container7").show();
          $("#container8").hide();
          $("#container9").hide();
        } else if($("#selDays2").val() == "90postCount") {
          $("#container6").hide();
          $("#container7").hide();
          $("#container8").show();
          $("#container9").hide();
        } else if($("#selDays2").val() == "365postCount") {
          $("#container6").hide();
          $("#container7").hide();
          $("#container8").hide();
          $("#container9").show();
        }
      });

      $("#selDays3").change(function() {

        if($("#selDays3").val() == "7adView") {
          $("#container11").show();
          $("#container12").hide();
          $("#container13").hide();
          $("#container14").hide();
        } else if($("#selDays3").val() == "28adView") {
          // alert("Hello");
          $("#container11").hide();
          $("#container12").show();
          $("#container13").hide();
          $("#container14").hide();
        } else if($("#selDays3").val() == "90adView") {
          // alert("Hello");
          $("#container11").hide();
          $("#container12").hide();
          $("#container13").show();
          $("#container14").hide();
        } else if($("#selDays3").val() == "365adView") {
          $("#container11").hide();
          $("#container12").hide();
          $("#container13").hide();
          $("#container14").show();
        }
      });

      $("#selDays4").change(function() {
        if($("#selDays4").val() == "7adCount") {
          $("#container16").show();
          $("#container17").hide();
          $("#container18").hide();
          $("#container19").hide();
        } else if($("#selDays4").val() == "28adCount") {
          $("#container16").hide();
          $("#container17").show();
          $("#container18").hide();
          $("#container19").hide();
        } else if($("#selDays4").val() == "90adCount") {
          $("#container16").hide();
          $("#container17").hide();
          $("#container18").show();
          $("#container19").hide();
        } else if($("#selDays4").val() == "365adCount") {
          $("#container16").hide();
          $("#container17").hide();
          $("#container18").hide();
          $("#container19").show();
        }
      });
    });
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
        Dashboard
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

   <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>@foreach ($lclTotalCourseReg as $today)
                    {{$today->total1}}
                  @endforeach</h3>

              <p>Total Number of Course Registration</p>
            </div>
            <div class="icon">
              <i class="fa fa-user"></i>
            </div>
           
          </div>
        </div>

        <!-- ./col -->
        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3>@foreach ($lclTotalInternshipReg as $today)
                    {{$today->total2}}
                  @endforeach</h3>

              <p>Total Number of Internship Registration</p>
            </div>
            <div class="icon">
              <i class="ion ion-person-stalker"></i>
            </div>
           
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>@foreach ($lclTotalProjectReg as $today)
                    {{$today->total3}}
                  @endforeach</h3>

              <p>Total Number of Project Registration</p>
            </div>
            <div class="icon">
              <i class="fa fa-user-plus"></i>
            </div>
            
          </div>
        </div>

        <div class="col-lg-4 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-blue">
            <div class="inner">
              <h3>@foreach ($lclTotalWorkshopReg as $today)
                    {{$today->total4}}
                  @endforeach</h3>

              <p>Total Number of Workshop Registration</p>
            </div>
            <div class="icon">
              <i class="fa fa-users"></i>
            </div>
            
          </div>
        </div>
        <!-- ./col -->
      </div>
    </section>
<br>
<br>
<br>
<br>
<section class="content" style="position: relative; bottom: 100px;">

  <div class="row">
    <div class="col-sm-12">
    
      

<div class="row">
  <form id="form-post-views" method="POST">
    <input type="hidden" name="action" value="postViews">
    <div class="form-group col-sm-6">
      <label>Select Registration Type:</label>
      <select class="form-control" name="selDays1" id="selDays1">
        <option value="7postView">Course Registration</option>
        <option value="28postView">Internship Registration</option>
        <option value="90postView">Project Registration</option>
        <option value="365postView">Workshop Registration</option>
        <!-- <option value="1000">Life Time</option> -->
      </select>
    </div>

  </form>
  
</div>

               
<div id="container1" style="min-width: 310px; height: 400px; margin: 0 auto;"></div>
<div id="last7Days1">
<script type="text/javascript">

  $(function () {
    var chart;
    // alert(lclData7A);

    $(document).ready(function() {

        chart = new Highcharts.Chart({
            chart: {
              renderTo: 'container1',
                zoomType: 'x'
            },
            title: {
                text: 'Course Registration 12 Months Count'
            },
            // subtitle: {
            //     text: 'Source: WorldClimate.com'
            // },
            xAxis: {
                categories: ['<?php echo date("M", strtotime('0 month')); ?>', '<?php echo date("M", strtotime('-1 month')); ?>', '<?php echo date("M", strtotime('-2 month')); ?>', '<?php echo date("M", strtotime('-3 month')); ?>', '<?php echo date("M", strtotime('-4 month')); ?>', '<?php echo date("M", strtotime('-5 month')); ?>' , '<?php echo date("M", strtotime('-6 month')); ?>' , '<?php echo date("M", strtotime('-7 month')); ?>' , '<?php echo date("M", strtotime('-8 month')); ?>' , '<?php echo date("M", strtotime('-9 month')); ?>' , '<?php echo date("M", strtotime('-10 month')); ?>' , '<?php echo date("M", strtotime('-11 month')); ?>'
                ]
            },
            yAxis: {
              min:0,
                title: {
                    text: 'Views'
                }
            },
            legend: {
                enabled: true
            },
            plotOptions: {
                area: {
                    fillColor: {
                        linearGradient: {
                            x1: 0,
                            y1: 0,
                            x2: 0,
                            y2: 1
                        },
                        stops: [
                            [0, Highcharts.getOptions().colors[0]],
                            [1, Highcharts.Color(Highcharts.getOptions().colors[0]).setOpacity(0).get('rgba')]
                        ]
                    },
                    marker: {
                        radius: 2
                    },
                    lineWidth: 1,
                    states: {
                        hover: {
                            lineWidth: 1
                        }
                    },
                    threshold: null
                }
            },

            series: [{
                type: 'area',
                name: 'Count',
                data: [<?php echo $lclTotalCourseRegCount1 ?>, <?php echo $lclTotalCourseRegCount2 ?>, <?php echo $lclTotalCourseRegCount3 ?>, <?php echo $lclTotalCourseRegCount4 ?>, <?php echo $lclTotalCourseRegCount5 ?>, <?php echo $lclTotalCourseRegCount6 ?>, <?php echo $lclTotalCourseRegCount7 ?>, <?php echo $lclTotalCourseRegCount8 ?>, <?php echo $lclTotalCourseRegCount9 ?>, <?php echo $lclTotalCourseRegCount10 ?>, <?php echo $lclTotalCourseRegCount11 ?>, <?php echo $lclTotalCourseRegCount12 ?>]
            }]
        });

      });

  });

    </script>
</div>

<div id="container2" style="min-width: 310px; height: 400px; margin: 0 auto;"></div>
<div id="last7Days1">
<script type="text/javascript">

  $(function () {
    var chart;
    // alert(lclData7A);

    $(document).ready(function() {


        chart = new Highcharts.Chart({
            chart: {
              renderTo: 'container2',
                zoomType: 'x'
            },
            title: {
                text: 'Internship Registration 12 Months Count'
            },
            // subtitle: {
            //     text: 'Source: WorldClimate.com'
            // },
            xAxis: {
                categories: ['<?php echo date("M", strtotime('0 month')); ?>', '<?php echo date("M", strtotime('-1 month')); ?>', '<?php echo date("M", strtotime('-2 month')); ?>', '<?php echo date("M", strtotime('-3 month')); ?>', '<?php echo date("M", strtotime('-4 month')); ?>', '<?php echo date("M", strtotime('-5 month')); ?>' , '<?php echo date("M", strtotime('-6 month')); ?>' , '<?php echo date("M", strtotime('-7 month')); ?>' , '<?php echo date("M", strtotime('-8 month')); ?>' , '<?php echo date("M", strtotime('-9 month')); ?>' , '<?php echo date("M", strtotime('-10 month')); ?>' , '<?php echo date("M", strtotime('-11 month')); ?>'
                ]
            },
            yAxis: {
              min:0,
                title: {
                    text: 'Views'
                }
            },
            legend: {
                enabled: true
            },
            plotOptions: {
                area: {
                    fillColor: {
                        linearGradient: {
                            x1: 0,
                            y1: 0,
                            x2: 0,
                            y2: 1
                        },
                        stops: [
                            [0, Highcharts.getOptions().colors[0]],
                            [1, Highcharts.Color(Highcharts.getOptions().colors[0]).setOpacity(0).get('rgba')]
                        ]
                    },
                    marker: {
                        radius: 2
                    },
                    lineWidth: 1,
                    states: {
                        hover: {
                            lineWidth: 1
                        }
                    },
                    threshold: null
                }
            },

            series: [{
                type: 'area',
                name: 'Count',
                data: [<?php echo $lclTotalInternshipRegCount1 ?>, <?php echo $lclTotalInternshipRegCount2 ?>, <?php echo $lclTotalInternshipRegCount3 ?>, <?php echo $lclTotalInternshipRegCount4 ?>, <?php echo $lclTotalInternshipRegCount5 ?>, <?php echo $lclTotalInternshipRegCount6 ?>, <?php echo $lclTotalInternshipRegCount7 ?>, <?php echo $lclTotalInternshipRegCount8 ?>, <?php echo $lclTotalInternshipRegCount9 ?>, <?php echo $lclTotalInternshipRegCount10 ?>, <?php echo $lclTotalInternshipRegCount11 ?>, <?php echo $lclTotalInternshipRegCount12 ?>]
            }]
        });
      });
  });

</script>
</div>

 
<div id="container3" style="min-width: 310px; height: 400px; margin: 0 auto;"></div>
<div id="last7Days1">
<script type="text/javascript">

  $(function () {
    var chart;
    // alert(lclData7A);

    $(document).ready(function() {


        chart = new Highcharts.Chart({
            chart: {
              renderTo: 'container3',
                zoomType: 'x'
            },
            title: {
                text: 'Project Registration 12 Months Count'
            },
            // subtitle: {
            //     text: 'Source: WorldClimate.com'
            // },
            xAxis: {
                categories: ['<?php echo date("M", strtotime('0 month')); ?>', '<?php echo date("M", strtotime('-1 month')); ?>', '<?php echo date("M", strtotime('-2 month')); ?>', '<?php echo date("M", strtotime('-3 month')); ?>', '<?php echo date("M", strtotime('-4 month')); ?>', '<?php echo date("M", strtotime('-5 month')); ?>' , '<?php echo date("M", strtotime('-6 month')); ?>' , '<?php echo date("M", strtotime('-7 month')); ?>' , '<?php echo date("M", strtotime('-8 month')); ?>' , '<?php echo date("M", strtotime('-9 month')); ?>' , '<?php echo date("M", strtotime('-10 month')); ?>' , '<?php echo date("M", strtotime('-11 month')); ?>'
                ]
            },
            yAxis: {
              min:0,
                title: {
                    text: 'Views'
                }
            },
            legend: {
                enabled: true
            },
            plotOptions: {
                area: {
                    fillColor: {
                        linearGradient: {
                            x1: 0,
                            y1: 0,
                            x2: 0,
                            y2: 1
                        },
                        stops: [
                            [0, Highcharts.getOptions().colors[0]],
                            [1, Highcharts.Color(Highcharts.getOptions().colors[0]).setOpacity(0).get('rgba')]
                        ]
                    },
                    marker: {
                        radius: 2
                    },
                    lineWidth: 1,
                    states: {
                        hover: {
                            lineWidth: 1
                        }
                    },
                    threshold: null
                }
            },

            series: [{
                type: 'area',
                name: 'Count',
                data: [<?php echo $lclTotalProjectRegCount1 ?>, <?php echo $lclTotalProjectRegCount2 ?>, <?php echo $lclTotalProjectRegCount3 ?>, <?php echo $lclTotalProjectRegCount4 ?>, <?php echo $lclTotalProjectRegCount5 ?>, <?php echo $lclTotalProjectRegCount6 ?>, <?php echo $lclTotalProjectRegCount7 ?>, <?php echo $lclTotalProjectRegCount8 ?>, <?php echo $lclTotalProjectRegCount9 ?>, <?php echo $lclTotalProjectRegCount10 ?>, <?php echo $lclTotalProjectRegCount11 ?>, <?php echo $lclTotalProjectRegCount12 ?>]
            }]
        });
      });
  });

</script>
</div>   

<div id="container4" style="min-width: 310px; height: 400px; margin: 0 auto;"></div>
<div id="last7Days1">
<script type="text/javascript">

  $(function () {
    var chart;
    // alert(lclData7A);

    $(document).ready(function() {


        chart = new Highcharts.Chart({
            chart: {
              renderTo: 'container4',
                zoomType: 'x'
            },
            title: {
                text: 'Workshop Registration 12 Months Count'
            },
            // subtitle: {
            //     text: 'Source: WorldClimate.com'
            // },
            xAxis: {
                categories: ['<?php echo date("M", strtotime('0 month')); ?>', '<?php echo date("M", strtotime('-1 month')); ?>', '<?php echo date("M", strtotime('-2 month')); ?>', '<?php echo date("M", strtotime('-3 month')); ?>', '<?php echo date("M", strtotime('-4 month')); ?>', '<?php echo date("M", strtotime('-5 month')); ?>' , '<?php echo date("M", strtotime('-6 month')); ?>' , '<?php echo date("M", strtotime('-7 month')); ?>' , '<?php echo date("M", strtotime('-8 month')); ?>' , '<?php echo date("M", strtotime('-9 month')); ?>' , '<?php echo date("M", strtotime('-10 month')); ?>' , '<?php echo date("M", strtotime('-11 month')); ?>'
                ]
            },
            yAxis: {
              min:0,
                title: {
                    text: 'Views'
                }
            },
            legend: {
                enabled: true
            },
            plotOptions: {
                area: {
                    fillColor: {
                        linearGradient: {
                            x1: 0,
                            y1: 0,
                            x2: 0,
                            y2: 1
                        },
                        stops: [
                            [0, Highcharts.getOptions().colors[0]],
                            [1, Highcharts.Color(Highcharts.getOptions().colors[0]).setOpacity(0).get('rgba')]
                        ]
                    },
                    marker: {
                        radius: 2
                    },
                    lineWidth: 1,
                    states: {
                        hover: {
                            lineWidth: 1
                        }
                    },
                    threshold: null
                }
            },

            series: [{
                type: 'area',
                name: 'Count',
                data: [<?php echo $lclTotalWorkshopRegCount1 ?>, <?php echo $lclTotalWorkshopRegCount2 ?>, <?php echo $lclTotalWorkshopRegCount3 ?>, <?php echo $lclTotalWorkshopRegCount4 ?>, <?php echo $lclTotalWorkshopRegCount5 ?>, <?php echo $lclTotalWorkshopRegCount6 ?>, <?php echo $lclTotalWorkshopRegCount7 ?>, <?php echo $lclTotalWorkshopRegCount8 ?>, <?php echo $lclTotalWorkshopRegCount9 ?>, <?php echo $lclTotalWorkshopRegCount10 ?>, <?php echo $lclTotalWorkshopRegCount11 ?>, <?php echo $lclTotalWorkshopRegCount12 ?>]
            }]
        });
      });
  });

</script>
</div>              
        
    </div>
  </div>

  </section>
    <!-- /.content -->
</div> 

  <!-- /.content-wrapper -->

  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0.0
    </div>
    <strong>Designed by <a href="http://infysky.com" target="_blank">Infy SKY.</strong>
  </footer>

  </div>
  <script type="text/javascript">
  
    
  </script>

  <style type="text/css">
    #container12 {
      display: none !important;
    }
  </style>


</body>
</html>
