@extends('merch.layout')
@section('title', 'Merchandising Dashboard')
@section('main-content')



   @push('css')
  
  <style>
    .avatar-130 {
      border-radius: 10% !important;
      object-fit: contain !important;
    }
    .future-services { margin-bottom: 45px; }
    .iq-fancy-box { box-shadow: 0 0px 90px 0 rgba(0, 0, 0, .04); position: relative; top: 0; -webkit-transition: all 0.5s ease-out 0s; -moz-transition: all 0.5s ease-out 0s; -ms-transition: all 0.5s ease-out 0s; -o-transition: all 0.5s ease-out 0s; transition: all 0.5s ease-out 0s; padding: 50px 30px; overflow: hidden; position: relative; margin-bottom: 30px; -webkit-border-radius: 0; -moz-border-radius: 0; border-radius: 0; }
    .iq-fancy-box .iq-icon { font-size: 36px; border-radius: 90px; display: inline-block; height: 86px; width: 86px; margin-bottom: 15px; line-height: 86px; text-align: center; color: #ffffff; background: #089bab; -webkit-transition: all .5s ease-out 0s; -moz-transition: all .5s ease-out 0s; -ms-transition: all .5s ease-out 0s; -o-transition: all .5s ease-out 0s; transition: all .5s ease-out 0s; }
    .iq-fancy-box:hover { box-shadow: 0 44px 98px 0 rgba(0, 0, 0, .12); top: -8px; }
    .iq-fancy-box .fancy-content h4 { z-index: 9; position: relative; padding-bottom: 5px }
    .iq-fancy-box .fancy-content p { margin-bottom: 0 }
    .iq-fancy-box .future-img i { font-size: 45px; color: #089bab; }
    .feature-effect-box { box-shadow: 0px 7px 22px 0px rgba(0, 0, 0, 0.06); padding: 10px 15px; margin-bottom: 30px; position: relative; top: 0; -webkit-transition: all 0.3s ease-in-out; -o-transition: all 0.3s ease-in-out; -ms-transition: all 0.3s ease-in-out; -webkit-transition: all 0.3s ease-in-out; }
    .feature-effect-box:hover { top: -10px }
    .feature-effect-box .feature-i { margin-right: 10px; width: 60px; padding: 18px 18px; padding-bottom: 12px;border-radius: 50%;  display: inline-block;}
    .feature-effect-box .feature-i i{ font-size: 25px;}
    .feature-effect-box .feature-icon { display: inline-block; }
    .title-box { margin-bottom: 30px;}
    .position-bottom{
          inset: auto 0px 0px !important;
    }
  </style>
@endpush
@php $user = auth()->user(); @endphp
<div class="row">

      <div class="col-lg-6 pl-0">
       <div class="col-lg-12">
         <div class="iq-card">
          <!-- <div class="iq-card-header d-flex justify-content-between p-0 bg-white"> -->
            <div class="panel-heading d-flex justify-content-between">
          <!-- <h6>Attendance: {{date('F')}}</h6> -->
            <h4 class="card-title text-primary border-left-heading"> Merchandising Quick Info </h4>

            </div>
        <!-- </div> -->
        <div class="iq-card-body p-0">
          <div class="hr-section">
            <section id="features">
              <div class="container-fluid p-0">
                <div class="row">

                <div class="col-md-6"> 

                  @if($user->can('Load Vs Capacity'))
                  <div class="col-md-12 pr-0">
                    <a href="{{ url('merch/report/loadvscapacity') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.8s">
                        <div class="feature-i iq-bg-danger">
                          <!-- <i class="las la-project-diagram"></i> -->
                          <i class="fa fa-battery-half" aria-hidden="true"></i>

                         <!-- <i class="fas fa-warehouse"></i> -->
                        </div>
                        <div class="feature-icon">
                          <h5> Load vs Capacity </h5>
                        </div>
                      </div>
                    </a>
                  </div>
                  @endif

                  @if($user->can('Capacity Utilization'))
                  <div class="col-md-12 pr-0">
                    <a href="{{ url('merch/report/buyerwisereservation') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.8s">
                        <div class="feature-i iq-bg-danger">
                          <!-- <i class="las la-project-diagram"></i> -->
                          <i class="fa fa-line-chart" aria-hidden="true"></i>

                         <!-- <i class="fas fa-warehouse"></i> -->
                        </div>
                        <div class="feature-icon">
                          <h5> Capacity Utilization </h5>
                        </div>
                      </div>
                    </a>
                  </div>
                  @endif

                  @if($user->can('Order Details'))
                  <div class="col-md-12 pr-0">
                    <a href="{{ url('merch/report/order_details') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.8s">
                        <div class="feature-i iq-bg-danger">
                          <!-- <i class="las la-project-diagram"></i> -->
                          <i class="fa fa-battery-full" aria-hidden="true"></i>

                         <!-- <i class="fas fa-warehouse"></i> -->
                        </div>
                        <div class="feature-icon">
                          <h5> Order Details </h5>
                        </div>
                      </div>
                    </a>
                  </div>
                  @endif
                 
                 @if($user->can('Order & Po Details'))
                  <div class="col-md-12 pr-0">
                    <a href="{{ url('merch/report/order_po_details') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.8s">
                        <div class="feature-i iq-bg-danger">
                          <!-- <i class="las la-project-diagram"></i> -->
                          <i class="lab la-buffer" aria-hidden="true"></i>

                         <!-- <i class="fas fa-warehouse"></i> -->
                        </div>
                        <div class="feature-icon">
                          <h5> Order & Po Details </h5>
                        </div>
                      </div>
                    </a>
                  </div>
                  @endif

                </div> 
                <div class="col-md-6">  
                  
                  @if($user->can('Style Details'))
                   

                  <div class="col-md-12 pr-0">
                    <a href="{{ url('merch/report/style_report') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.4s">
                        <div class="feature-i iq-bg-success">
                          <!-- <i class="lar la-chart-bar"></i> -->
                          <i class="fa fa-random" aria-hidden="true"></i>
                        </div>
                        <div class="feature-icon">
                          <h5>Style Details</h5>
                        </div>
                      </div>
                    </a>
                  </div>
                  @endif
                  @if($user->can('Production Status'))
                   <div class="col-md-12 pr-0">
                    <a href="{{ url('merch/report/production_status') }}">
                      <div class="feature-effect-box wow fadeInUp" data-wow-duration="0.8s">
                        <div class="feature-i iq-bg-success">
                          <!-- <i class="las la-project-diagram"></i> -->
                          <!-- <i class="lab la-buffer" aria-hidden="true"></i> -->
                          <i class="fa fa-industry" aria-hidden="true"></i>

                         <!-- <i class="fas fa-warehouse"></i> -->
                        </div>
                        <div class="feature-icon">
                          <h5> Production Status </h5>
                        </div>
                      </div>
                    </a>
                  </div>
                  
                  @endif
                </div>  
                  
                 
                </div>
              </div>
            </section>
          </div>
        </div>
      </div>
    </div>
  </div>

@if($user->can('View Dashboard'))
<div class="col-lg-6">
  <div class="panel iq-card-block iq-card-stretch iq-card-height">
    <div class="panel-heading d-flex justify-content-between">
      <!-- <h6>Attendance: {{date('F')}}</h6> -->
      <h4 class="card-title text-primary border-left-heading">Order Information </h4>

    </div>
    <div class="panel-body">
      
      <div id="order-chart" style="width: 600px; height: 400px;"></div>
      
    </div>
  </div>
  
</div>

  <div class="col-lg-4">
     <div class="panel iq-card-block iq-card-stretch iq-card-height">
        <div class="panel-heading d-flex justify-content-between">
              <h6> MBM Monthly Capacity</h6>
        </div>
        <div class="iq-card-body">
           <div id="mbm-monthly-capacity"></div>
        </div>
     </div>
  </div>
  <div class="col-lg-4">
     <div class="panel iq-card-block iq-card-stretch iq-card-height">
        <div class="panel-heading d-flex justify-content-between">
              <h6> CEIL Monthly Capacity</h6>
        </div>
        <div class="iq-card-body">
           <div id="ceil-monthly-capacity"></div>
        </div>
     </div>
  </div>
  <div class="col-lg-4">
     <div class="panel iq-card-block iq-card-stretch iq-card-height">
        <div class="panel-heading d-flex justify-content-between">
              <h6> AQL Monthly Capacity</h6>
        </div>
        <div class="iq-card-body">
           <div id="aql-monthly-capacity"></div>
        </div>
     </div>
  </div>
@endif


  <!--   <div class="col-lg-4 row m-0 p-0">
         
    </div> -->
    @push('js')

    <!-- <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->
    <script src="{{ asset('assets/js/apexcharts.js') }}"></script>
      <script src="{{ asset('assets/js/lottie.js') }}"></script>
      <!-- am core JavaScript -->
      <script src="{{ asset('assets/js/core.js') }}"></script>
      <!-- am charts JavaScript -->
      <script src="{{ asset('assets/js/charts.js') }}"></script>
      
      <script src="{{ asset('assets/js/animated.js') }}"></script>
      <script src="{{ asset('assets/js/highcharts.js')}}"></script>
    <!-- <script type="text/javascript"> -->

      <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {

        var data = google.visualization.arrayToDataTable([
          ['Task', 'Hours per Day'],
          <?php echo $chartData?>
        ]);

        var options = {
          title: 'Monthly order status',
          is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('order-chart'));

        chart.draw(data, options);
      }

      jQuery("#mbm-monthly-capacity").length && am4core.ready(function() {
        var options = {
              series: [{
                name: 'Orders (k)',
                data: @php echo json_encode(array_values($unitWiseOrder[1])); @endphp
              },{
                name: 'Reservation (k) ',
                data: @php echo json_encode(array_values($unitWiseReservation[1])); @endphp
              }, {
                name: 'Capacity (k) ',
                data: @php echo json_encode(array_values($unitWiseCapacity[1])); @endphp
              }],
            colors: ['#089bab','#43cc0b','#FC9F5B'],
              chart: {
              type: 'bar',
              height: 350,
              stacked: true,
              toolbar: {
                show: true
              },
              zoom: {
                enabled: true
              }
            },
            responsive: [{
              breakpoint: 480,
              options: {
                legend: {
                  position: 'bottom',
                  offsetX: -10,
                  offsetY: 0
                }
              }
            }],
            plotOptions: {
              bar: {
                horizontal: false,
              },
            },
            xaxis: {
              categories: @php echo json_encode(array_values($unitWiseMonth[1])); @endphp,
            },
            /*yaxis:{
                labels: {
                    formatter: function() {
                        return this.value / 1000 + 'K'; // clean, unformatted number for year
                    }
                },
            },*/
            legend: {
              position: 'bottom', 
              offsetY: 40
            },
            fill: {
              opacity: 1
            }
            };

            var chart = new ApexCharts(document.querySelector("#mbm-monthly-capacity"), options);
            chart.render();
      })

       jQuery("#ceil-monthly-capacity").length && am4core.ready(function() {
        var options = {
              series: [{
                name: 'Orders ',
                data: @php echo json_encode(array_values($unitWiseOrder[3]??[])); @endphp
              },{
                name: 'Reservation (k) ',
                data: @php echo json_encode(array_values($unitWiseReservation[3]??[])); @endphp
              }, {
                name: 'Capacity ',
                data: @php echo json_encode(array_values($unitWiseCapacity[3]??[])); @endphp
              }],
            colors: ['#089bab','#43cc0b','#FC9F5B'],
              chart: {
              type: 'bar',
              height: 350,
              stacked: true,
              toolbar: {
                show: true
              },
              zoom: {
                enabled: true
              }
            },
            responsive: [{
              breakpoint: 480,
              options: {
                legend: {
                  position: 'bottom',
                  offsetX: -10,
                  offsetY: 0
                }
              }
            }],
            plotOptions: {
              bar: {
                horizontal: false,
              },
            },
            xaxis: {
              categories: @php echo json_encode(array_values($unitWiseMonth[3]??[])); @endphp,
            },
            /*yaxis:{
                labels: {
                    formatter: function() {
                        return this.value / 1000 + 'K'; // clean, unformatted number for year
                    }
                },
            },*/
            legend: {
              position: 'bottom', 
              offsetY: 40
            },
            fill: {
              opacity: 1
            }
            };

            var chart = new ApexCharts(document.querySelector("#ceil-monthly-capacity"), options);
            chart.render();
      })  

       
     
      jQuery("#aql-monthly-capacity").length && am4core.ready(function() {
        var options = {
              series: [{
                name: 'Orders ',
                data: @php echo json_encode(array_values($unitWiseOrder[3]??[])); @endphp
              },{
                name: 'Reservation (k) ',
                data: @php echo json_encode(array_values($unitWiseReservation[3]??[])); @endphp
              }, {
                name: 'Capacity ',
                data: @php echo json_encode(array_values($unitWiseCapacity[3]??[])); @endphp
              }],
            colors: ['#089bab','#43cc0b','#FC9F5B'],
              chart: {
              type: 'bar',
              height: 350,
              stacked: true,
              toolbar: {
                show: true
              },
              zoom: {
                enabled: true
              }
            },
            responsive: [{
              breakpoint: 480,
              options: {
                legend: {
                  position: 'bottom',
                  offsetX: -10,
                  offsetY: 0
                }
              }
            }],
            plotOptions: {
              bar: {
                horizontal: false,
              },
            },
            xaxis: {
              categories: @php echo json_encode(array_values($unitWiseMonth[3]??[])); @endphp,
            },
            /*yaxis:{
                labels: {
                    formatter: function() {
                        return this.value / 1000 + 'K'; // clean, unformatted number for year
                    }
                },
            },*/
            legend: {
              position: 'bottom', 
              offsetY: 40
            },
            fill: {
              opacity: 1
            }
            };

            var chart = new ApexCharts(document.querySelector("#aql-monthly-capacity"), options);
            chart.render();
      })   

      // google.charts.load('current', {'packages':['corechart']});
      // google.charts.setOnLoadCallback(drawChart);

      // function drawChart() {

      //   var data = google.visualization.arrayToDataTable([
      //     ['buyer', 'order_qty'],
      //     <?php echo $chartData?>
          
      //   ]);

      //   var options = {
      //     title: 'Monthly order status'
      //   };

      //   var chart = new google.visualization.PieChart(document.getElementById('order-chart'));

      //   chart.draw(data, options);
      // }
     //  am4core.ready(function() {

     //     // Themes begin
     //     am4core.useTheme(am4themes_animated);
     //     // Themes end

     //     var chart = am4core.create("order-chart", am4charts.PieChart3D);
     //     chart.hiddenState.properties.opacity = 0; // this creates initial fade-in

     //     chart.legend = new am4charts.Legend();



     //     chart.data = [ {
     //         buyer: "H&M",
     //         order: 800
     //     }, {
     //         buyer: "LEVIE's",
     //         order: 200
     //     }];

     //     var series = chart.series.push(new am4charts.PieSeries3D());
     //     series.colors.list = [am4core.color("#f45b5b"), am4core.color("blue")
     //     ];
     //     series.dataFields.value = "order";
     //     series.dataFields.category = "buyer";

     // }); // end am4core.ready()
    </script>
    @endpush
</div>
@endsection