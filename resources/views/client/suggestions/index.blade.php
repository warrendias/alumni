@extends('layouts.app', ['title' => 'Suggestions'])
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary card-outline">
                    <div class="card-header">
                        List of Suggestions
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped" id="graduates-table">
                            <thead>
                                <tr>
                                    <th style="width: 2%" class="text-center">#</th>
                                    <th style="width: 10%">Student Name</th>
                                    <th style="width: 15%">Course</th>
                                    <th style="width: 30%">Suggestion</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($suggestions as $key => $item)
                                <tr>
                                    <td class="text-center">{{ $key+1 }}</td>
                                    <td>{{ isset($item->user) ? $item->user->fullname : '' }}</td>
                                    <td>{{ (isset($item->user) && isset($item->user->course)) ? $item->user->course->name : '' }}</td>
                                    <td>{{ $item->content }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No data available</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="flex justify-content-end" style="margin: 15px">
                        {!! $suggestions->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection