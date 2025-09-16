<?php
$page_title = (auth()->user()->role == 'Coordinator') ? ' '.auth()->user()->campus->name : '';
?>
@extends('layouts.app', ['title' => 'Tracer Survey Results'.$page_title])
@section('content')
<div class="content hidePrint">
    <form action="{{ url('client/grad-profile') }}" method="post" id="survey-form">
        @csrf
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h4>Profile of the UdD Graduates</h4>
                            <div class="row">
                                <div class="col-xl-5 col-lg-12 col-md-12">
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <label for="year_from">Year</label>
                                                <select name="year_from" id="year_from" class="custom-select">
                                                    @foreach ($years as $year)
                                                    <option value="{{ $year }}" {{ ($year_from == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <label for="year_to">To</label>
                                                <select name="year_to" id="year_to" class="custom-select">
                                                    @foreach ($years as $year)
                                                    <option value="{{ $year }}" {{ ($year_to == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <div class="chart-btn">
                                                    <button class="btn btn-outline-primary" type="submit" id="grad-btn">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <div class="chart-btn">
                                                    <button class="btn btn-outline-primary" id="printOne"><i class="fas fa-print fa-fw"></i> Print</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 20%">Profile</th>
                                        <th style="width: 15%">Category</th>
                                        <th style="width: 10%" class="text-center">Frequency</th>
                                        <th style="width: 10%" class="text-center">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($graduate_content as $key => $category)
                                    <tr>
                                        <td>{{ $key }}</td>
                                        <td>
                                            @foreach ($category as $key => $item)
                                            {{ $key }}<br>
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @foreach ($category as $key => $item)
                                            {{ $item['frequency'] }}<br>
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @foreach ($category as $key => $item)
                                            {{ $item['percentage'] }}<br>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <hr>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h4>Employment Profile of the Graduates</h4>
                            <div class="row">
                                <div class="col-xl-5 col-lg-12 col-md-12">
                                    <div class="row">
                                        <div class="col-xl-3 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <label for="emp_year_from">Year</label>
                                                <select name="emp_year_from" id="emp_year_from" class="custom-select">
                                                    @foreach ($years as $year)
                                                    <option value="{{ $year }}" {{ ($emp_year_from == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <label for="emp_year_to">To</label>
                                                <select name="emp_year_to" id="emp_year_to" class="custom-select">
                                                    @foreach ($years as $year)
                                                    <option value="{{ $year }}" {{ ($emp_year_to == $year) ? 'selected' : '' }}>{{ $year }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xl-2 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <div class="chart-btn">
                                                    <button class="btn btn-outline-primary" id="emp-btn" type="submit">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <div class="chart-btn">
                                                    <button class="btn btn-outline-primary" id="printTwo"><i class="fas fa-print fa-fw"></i> Print</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 25%">Employment Profile</th>
                                        <th style="width: 50%">Category</th>
                                        <th style="width: 5%" class="text-center">Frequency</th>
                                        <th style="width: 5%" class="text-center">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($employment_content as $key => $category)
                                    <tr>
                                        <td>{{ $key }}</td>
                                        <td>
                                            @foreach ($category as $key => $item)
                                            {{ $key }}<br>
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @foreach ($category as $key => $item)
                                            {{ $item['frequency'] }}<br>
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @foreach ($category as $key => $item)
                                            {{ $item['percentage'] }}<br>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<div class="toPrint" id="print-table-one">
    <table style="width: 100%" border="1" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 20%; height: 25px">Profile</th>
                <th style="width: 15%; height: 25px">Category</th>
                <th style="width: 10%; height: 25px" class="text-center">Frequency</th>
                <th style="width: 10%; height: 25px" class="text-center">Percentage</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($graduate_content as $key => $category)
            <tr>
                <td style="padding: 10px">{{ $key }}</td>
                <td style="padding: 10px">
                    @foreach ($category as $key => $item)
                    {{ $key }}<br>
                    @endforeach
                </td>
                <td style="padding: 10px; text-align: center">
                    @foreach ($category as $key => $item)
                    {{ $item['frequency'] }}<br>
                    @endforeach
                </td>
                <td style="padding: 10px; text-align: center">
                    @foreach ($category as $key => $item)
                    {{ $item['percentage'] }}<br>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="toPrint" id="print-table-two">
    <table style="width: 100%" border="1" cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th style="width: 20%; height: 25px">Employment Profile</th>
                <th style="width: 15%; height: 25px">Category</th>
                <th style="width: 10%; height: 25px" class="text-center">Frequency</th>
                <th style="width: 10%; height: 25px" class="text-center">Percentage</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employment_content as $key => $category)
            <tr style="page-break: always">
                <td style="padding: 10px">{{ $key }}</td>
                <td style="padding: 10px">
                    @foreach ($category as $key => $item)
                    {{ $key }}<br>
                    @endforeach
                </td>
                <td style="padding: 10px; text-align: center">
                    @foreach ($category as $key => $item)
                    {{ $item['frequency'] }}<br>
                    @endforeach
                </td>
                <td style="padding: 10px; text-align: center">
                    @foreach ($category as $key => $item)
                    {{ $item['percentage'] }}<br>
                    @endforeach
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('page-js')
<script>
$(document).ready(function () {
    $('#campus_id, #year_from, #year_to, #emp_campus_id, #emp_year_from, #emp_year_to').change(function (e) { 
        e.preventDefault();
        var year_from = $('#year_from').val();
        var year_to = $('#year_to').val();
        var emp_year_from = $('#emp_year_from').val();
        var emp_year_to = $('#emp_year_to').val();
        $('#grad-btn').prop('disabled', false);
        $('#emp-btn').prop('disabled', false);

        if(year_from > year_to || emp_year_from > emp_year_to) {
            $('#grad-btn').prop('disabled', true);
            $('#emp-btn').prop('disabled', true);
        }
    });

    $('#printOne').click(function (e) { 
        e.preventDefault();
        printDataOne();
    });

    $('#printTwo').click(function (e) { 
        e.preventDefault();
        printDataTwo();
    });
});

function printDataOne() {
    var divToPrint = document.getElementById("print-table-one");
    newWin = window.open("");
    newWin.document.write(divToPrint.outerHTML);
    newWin.print();
    newWin.close();
}

function printDataTwo() {
    var divToPrint = document.getElementById("print-table-two");
    newWin = window.open("");
    newWin.document.write(divToPrint.outerHTML);
    newWin.print();
    newWin.close();
}
</script>
@endsection

@section('page-css')
<style>
@media print {
    .toPrint {
        display: block;
    }
    .hidePrint {
        display: none;
    }
    .body-white {
        background: #fff !important;
    }
}
@media screen {
    .hidePrint {
        display: block;
    }
    .toPrint {
        display: none;
    }
    .body-white {
        background: #e9ecef !important;
    }
}
</style>
@endsection