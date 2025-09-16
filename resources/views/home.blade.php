@extends('layouts.app', ['title' => 'Dashboard'])
@section('content')
<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        @if (auth()->user()->role == 'Student')
        @include('client.dashboard.student')
        @endif
        
        @if (auth()->user()->role == 'Coordinator')
        @include('client.dashboard.coordinator')
        @endif

        @if (auth()->user()->role == 'Admin')
        @include('client.dashboard.admin')
        @endif
    </div>
</div>
@endsection

@if (auth()->user()->role != 'Student')
@section('page-js')
<script src="{{ url('assets/plugins/highcharts/highcharts.js') }}"></script>
<script src="{{ url('assets/plugins/highcharts/exporting.js') }}"></script>
<script src="{{ url('assets/plugins/highcharts/export-data.js') }}"></script>
<script src="{{ url('assets/plugins/highcharts/accessibility.js') }}"></script>
<script>
Highcharts.chart('container-status-employment', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Status of Employment of Graduates',
        align: 'left'
    },
    xAxis: {
        categories: <?php echo $seg_categories; ?>,
        title: {
            text: null
        }
    },
    yAxis: {
        min: 0,
        tickInterval: 1,
        title: {
            text: 'Number of users',
            align: 'middle'
        },
        labels: {
            overflow: 'justify'
        }
    },
    tooltip: {
        valueSuffix: ' user(s)'
    },
    plotOptions: {
        bar: {
            dataLabels: {
                enabled: true
            }
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'top',
        x: -40,
        y: 80,
        floating: true,
        allowDecimals: false,
        borderWidth: 1,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
        shadow: true
    },
    credits: {
        enabled: false
    },
    series: <?php echo json_encode($seg_series); ?>
});

Highcharts.chart('container-program-employment', {
    chart: {
        type: 'bar'
    },
    title: {
        text: 'Status of Employment per Program',
        align: 'left'
    },
    xAxis: {
        categories: <?php echo $sep_categories; ?>,
        title: {
            text: null
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Total Percentage',
            align: 'high'
        },
        labels: {
            overflow: 'justify'
        }
    },
    tooltip: {
        valueSuffix: ' %'
    },
    plotOptions: {
        bar: {
            dataLabels: {
                enabled: true
            }
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'top',
        x: -40,
        y: 80,
        floating: true,
        borderWidth: 1,
        backgroundColor:
            Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF',
        shadow: true
    },
    credits: {
        enabled: false
    },
    series: [<?php echo json_encode($sep_series); ?>]
});

Highcharts.chart('container-percentage-graduates', {
    title: {
        text: 'Percentage of Employment of Graduates',
        align: 'left'
    },
    yAxis: {
        title: {
            text: 'Number of Employees'
        }
    },
    xAxis: {
        accessibility: {
            rangeDescription: 'Range: 2010 to 2020'
        }
    },
    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'middle'
    },
    plotOptions: {
        series: {
            label: {
                connectorAllowed: false
            },
            pointStart: <?php echo $peg_year; ?>
        }
    },
    series: [<?php echo json_encode($peg_series); ?>],
    responsive: {
        rules: [{
            condition: {
                maxWidth: 500
            },
            chartOptions: {
                legend: {
                    layout: 'horizontal',
                    align: 'center',
                    verticalAlign: 'bottom'
                }
            }
        }]
    }
});

Highcharts.chart('container-curriculum', {
    chart: {
        plotBackgroundColor: null,
        plotBorderWidth: null,
        plotShadow: false,
        type: 'pie'
    },
    title: {
        text: 'Relevance of the Curriculum to Present Job',
        align: 'left'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
    },
    accessibility: {
        point: {
            valueSuffix: '%'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: {point.percentage:.1f} %'
            }
        }
    },
    series: [<?php echo json_encode($cpj_series); ?>]
});

Highcharts.chart('container-competencies', {
    chart: {
        polar: true,
        type: 'line'
    },
    title: {
        text: 'Competencies Learned',
        x: -80
    },
    pane: {
        size: '80%'
    },
    xAxis: {
        categories: <?php echo $com_categories; ?>,
        tickmarkPlacement: 'on',
        lineWidth: 0
    },
    yAxis: {
        gridLineInterpolation: 'polygon',
        lineWidth: 0,
        min: 0
    },
    tooltip: {
        shared: true,
        pointFormat: '<span style="color:{series.color}">{series.name}: <b>{point.y}%</b><br/>'
    },
    legend: {
        align: 'right',
        verticalAlign: 'middle',
        layout: 'vertical'
    },
    series: [<?php echo json_encode($com_series); ?>],
    responsive: {
        rules: [{
            condition: {
                maxWidth: 500
            },
            chartOptions: {
                legend: {
                    align: 'center',
                    verticalAlign: 'bottom',
                    layout: 'horizontal'
                },
                pane: {
                    size: '70%'
                }
            }
        }]
    }
});

<?php if(auth()->user()->role == 'Coordinator'): ?>
Highcharts.chart('container-respondents', {
    chart: {
        type: 'pie',
        options3d: {
            enabled: true,
            alpha: 45
        }
    },
    title: {
        text: 'Survey Respondents',
        align: 'left'
    },
    tooltip: {
        pointFormat: 'Respondents: {point.y}<br>Percentage: {point.percentage:.1f}%'
    },
    plotOptions: {
        pie: {
            innerSize: 80,
            depth: 45,
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>:<br>Respondents: {point.y}<br>Percentage: {point.percentage:.1f}%',
            }
        }
    },
    series: [
        {
            name: ['Program'],
            data: <?php echo json_encode($res_series); ?>
        }
    ]
});
<?php endif; ?>

$(document).ready(function () {
    $('#year_from, #year_to').change(function (e) { 
        e.preventDefault();
        var year_from = $('#year_from').val();
        var year_to = $('#year_to').val();
        $('#submit-btn').prop('disabled', false);

        if(year_from > year_to) {
            $('#submit-btn').prop('disabled', true);
        }
    });

    $('#second-tab').click(function (e) { 
        e.preventDefault();
        if($('#campus').val() == '') {
            $('#campus').val(1);
        }
    });
});
</script>
@endsection
@endif

@section('page-js')
<script src="{{ url('assets/plugins/moment/moment.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script>
$(document).ready(function () {
    $(".datepicker").datepicker({
        prevText: '<i class="fa fa-fw fa-angle-left"></i>',
        nextText: '<i class="fa fa-fw fa-angle-right"></i>'
    });
});
</script>
@endsection

@section('page-css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker3.min.css">
<style>
.datepicker {
	 width: 400px;
	 background: #fff;
	 box-shadow: 0 0 50px 0 rgba(0, 0, 0, 0.2);
	 overflow: hidden;
}
 .datepicker .datepicker-header {
	 height: 250px;
	 background-image: url('/assets/dist/img/life-guard.png');
	 background-position: center center;
	 background-size: 100%;
}
 .datepicker .ui-datepicker-inline {
	 padding: 30px;
}
 .datepicker .ui-datepicker-header {
	 text-align: center;
	 padding-bottom: 1em;
	 text-transform: uppercase;
	 letter-spacing: 0.1em;
}
 .datepicker .ui-datepicker-header .ui-datepicker-prev, .datepicker .ui-datepicker-header .ui-datepicker-next {
	 display: inline;
	 float: left;
	 cursor: pointer;
	 font-size: 1.4em;
	 padding: 0 10px;
	 margin-top: -10px;
	 color: #ccc;
}
 .datepicker .ui-datepicker-header .ui-datepicker-next {
	 float: right;
}
 .datepicker .datepicker-inline {
	 width: 100%;
	 text-align: center;
}
 .datepicker .datepicker-inline thead {
	 color: #ccc;
}
 .datepicker .datepicker-inline tr th, .datepicker .datepicker-inline tr td {
	 padding-bottom: 0.5em;
}
 .datepicker .datepicker-inline a {
	 color: #444;
	 text-decoration: none;
	 display: block;
	 margin: 0 auto;
	 width: 35px;
	 height: 35px;
	 line-height: 35px;
	 border-radius: 50%;
	 border: 1px solid transparent;
	 cursor: pointer;
}
.datepicker .datepicker-inline .ui-state-highlight {
	 border-color: #d24d57;
	 color: #d24d57;
}

.table-condensed {
    width: 100%;
}
.datepicker-switch {
    font-size: 25px;
    color: #333;
}
</style>
@endsection