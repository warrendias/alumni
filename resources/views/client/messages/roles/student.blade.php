<div class="row">
    <div class="col-xl-9 col-md-12">
        <div class="card card-primary card-outline direct-chat direct-chat-primary">
            <div class="card-header">
                <h3 class="card-title">Direct Message</h3>
            </div>
            <div class="m-3" style="border-bottom: 1px solid #ccc">
                <p style="font-size: 15px">You can directly message the Campus Coordinator for Statistics Center for your concerns or queries regarding the tracer surveys or any related matters.</p>
            </div>
            <div class="card-body">
                <div class="direct-chat-messages" style="height: auto; max-height: 500px">
                    @foreach ($messages as $item)
                    @if($item->user_id !== auth()->user()->id)
                    <div class="direct-chat-msg">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-left">{{ isset($item->user) ? $item->user->fullname : '' }}</span>
                            <span class="direct-chat-timestamp float-right">{{ $item->message_date }}</span>
                        </div>
                        <img class="direct-chat-img" src="{{ isset($item->user) ? $item->user->display_photo : '' }}" alt="Message User Image" />
                        <div class="direct-chat-text">
                            {{ $item->message }}
                        </div>
                    </div>
                    @else
                    <div class="direct-chat-msg right">
                        <div class="direct-chat-infos clearfix">
                            <span class="direct-chat-name float-right">{{ isset($item->user) ? $item->user->fullname : '' }}</span>
                            <span class="direct-chat-timestamp float-left">{{ $item->message_date }}</span>
                        </div>
                        <img class="direct-chat-img" src="{{ isset($item->user) ? $item->user->display_photo : '' }}" alt="Message User Image" />
                        <div class="direct-chat-text">
                            {{ $item->message }}
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
            <div class="card-footer">
                <form action="{{ url('client/messages') }}" method="post">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="message" placeholder="Type Message ..." class="form-control" />
                        <span class="input-group-append">
                            <button type="submit" class="btn btn-primary">Send</button>
                        </span>
                    </div>
                </form>
            </div>
        </div>                
    </div>
</div>