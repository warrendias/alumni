<div class="card" style="border: 1px solid #7abaff;">
    <div class="card-body">
        <form action="{{ url('client/suggestion') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-12">
                    <h6>List down suggestions to further improve your course curriculum</h6>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="form-group">
                        <textarea name="suggestion" id="suggestion" class="form-control" style="width: 100%; resize: none" rows="10"></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>