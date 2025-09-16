<div class="row">
    <div class="col-lg-12">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="m-0">Announcement</h5>
            </div>
            <div class="card-body">
                <div>
                    @foreach ($announcements as $item)
                    <div class="mb-3" style="padding: 10px 15px !important; border-radius: 5px !important; border: 1px solid #007bff">   
                        <div class="d-flex justify-content-start">
                            <div>
                                <h4>{{ $item->title }}</h4>
                                <small>Date Pulished: {{ $item->created_at_display }} {!! isset($item->user) ? '&bull; '.$item->user->fullname : '' !!}</small>
                            </div>
                        </div>
                        <div class="mt-3">
                            {!! $item->content !!}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h5 class="m-0">Alumni Grand Reunion Gallery</h5>
            </div>
            <div class="card-body">
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        @foreach ($galleries as $key => $item)
                        @if ($key == 0)
                        <li data-target="#carouselExampleIndicators" data-slide-to="{{ $key }}" class="active"></li>
                        @else
                        <li data-target="#carouselExampleIndicators" data-slide-to="{{ $key }}"></li>
                        @endif
                        @endforeach
                    </ol>
                    <div class="carousel-inner">
                        @foreach ($galleries as $key => $item)
                        <div class="carousel-item {{ ($key == 0) ? 'active' : '' }}">
                            <img class="d-block w-100" src="{{ url($item->filename) }}" alt="First slide" />
                        </div>
                        @endforeach
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                        <span class="carousel-control-custom-icon" aria-hidden="true">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                        <span class="carousel-control-custom-icon" aria-hidden="true">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>                        
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="d-flex justify-content-center">
            <div class='datepicker'>
                <div class="datepicker-header"></div>
            </div>
        </div>
    </div>
</div>