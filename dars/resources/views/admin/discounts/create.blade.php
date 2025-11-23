@extends('admin.index')

@section('title', 'Chegirmali mahsulotlar yaratish')

@section('content_header')
    <h4>Chegirmali Mahsulotlar Yaratish</h4>
@stop

@section('content')

<form action="{{ route('discounts.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="card card-primary card-outline card-outline-tabs">
        <div class="card-body">
            <div class="tab-content" id="custom-tabs-three-tabContent">
                <div class="tab-pane fade show active" id="custom-tabs-three-home" role="tabpanel" aria-labelledby="custom-tabs-three-home-tab">
                    <div class="form-group">
                        <input class="form-control" name="icon" type="file">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="title" placeholder="title">
                    </div>
                    <div class="form-group">
                        <input class="form-control" name="discount" placeholder="discount">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm float-right">Saqlash</button>
        </div>
    </div>
</form>
    
@endsection