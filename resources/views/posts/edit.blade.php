@extends('layouts.app')
@section('title') Edit @endsection
@section('content')
    <form method="POST" action="{{route('posts.update', $post->id)}}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="formGroupExampleInput" class="form-label">Title</label>
            <input name = "title" type="text" value="{{$post->title}}" class="form-control" id="formGroupExampleInput" placeholder="EX. C++ quick revision">
        </div>
        <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Description</label>
            <textarea name = "description" type="text" class="form-control" rows="4">{{$post->description}}</textarea>
        </div>
        <div class="mb-3">
            <label for="formGroupExampleInput2" class="form-label">Post Creator</label>
            <select name = "post_creator" class="form-control">
                @foreach($users as $user)
                    <option @selected($post->user_id == $user->id) value="{{$user->id}}">
                        {{$user->name}}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
@endsection
