@extends('layout')
@section('title')
    Update Page | Image
@endsection
@section('content')
<h1 class="text-primary text-center">You can Update here</h1>
<div class="row">
    <form action="{{ route('user.update',$user->id) }}" method="POST" enctype="multipart/form-data">
         @csrf
        @method('PATCH')
        <div class="input-group my-3">
            <input type="file" class="form-control" aria-describedby="inputGroupFileAddon04" aria-label="Upload" name="image" id="image" onchange="document.getElementById('preview-photo').src=window.URL.createObjectURL(this.files[0])">
            <input type="submit" value="Submit" class="btn btn-primary">
        </div>
    </form>
        @if(session('status'))
        <p class="text-success">    
            {{session('status')}}
        </p>
        @endif
</div>
<div class="row d-flex flex-wrap">
    <h2 class="text-secondary text-center">Preview here</h2>
        <div class="col d-flex flex-column mb-2 justify-content-center align-items-center ">
            <p>{{$user->user_file}}</p>
<img src="{{asset('storage/'.$user->user_file)}}" alt="Image_Here" class="img-thumbnail" width="400px" height="400px" style="min-height:400px;min-width:400px" id="preview-photo">
<div class="my-2 d-flex gap-2">
        <button class="btn btn-danger"onclick="location.href='{{route('user.index')}}'">Back</button>
</div>
        </div>
</div>
@endsection