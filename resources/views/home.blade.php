@extends('layout')
@section('title')
    Home | Display all images
@endsection
@section('content')
<h1 class="text-primary text-center">Your all Files shows up here</h1>
<div class="row">
    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="input-group my-3">
            <input type="file" class="form-control" id="inputGroupFile04" aria-describedby="inputGroupFileAddon04" aria-label="Upload" name="image">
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
    <h2 class="text-secondary text-center">Files here</h2>
        @foreach ($data as $item)
        <div class="col d-flex flex-column mb-2 justify-content-center align-items-center border-bottom border-success">
            <p>{{$item->user_file}}</p>
<img src="{{asset('storage/'.$item->user_file)}}" alt="Image_Here" class="img-thumbnail" width="400px" height="400px" style="min-height:400px;min-width:400px">
<div class="my-2 d-flex gap-2">
    <button class="btn btn-primary" onclick="location.href='{{route('user.edit',$item->id)}}'">Update</button>
    <form action="{{route('user.destroy',$item->id)}}" method="POST">
        @csrf
    @method("DELETE")
        <button class="btn btn-danger">Delete</button>
    </form>
</div>
        </div>
        @endforeach
</div>
@endsection