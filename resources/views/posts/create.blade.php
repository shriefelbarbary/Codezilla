@extends('layouts.app')
@section('title') Create @endsection
@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{route('posts.store')}}">
        @csrf
        <div class="mb-3">
            <label for="formGroupExampleInput" class="form-label">Title</label>
            <input name = "title" type="text" class="form-control" id="formGroupExampleInput" placeholder="EX. C++ quick revision">
        </div>
        <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Description</label>
            <textarea name = "description" type="text" class="form-control" rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Post Creator</label>
            <select name = "post_creator" class="form-control">
                @foreach($users as $user)
                <option value="{{$user->id}}">
                    {{$user->name}}
                </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">Submit</button>
    </form>
@endsection
