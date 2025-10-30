@extends('layouts.app')
@section('title') Index @endsection
@section('content')

<div class="text-center">
        <a href="{{route('posts.create')}}" class="btn btn-success">Create Post</a>
    </div>
    <table class="table mt-5">
        <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Title</th>
            <th scope="col">Posted_By</th>
            <th scope="col">Created_At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($posts as $post)
            <tr>
                <th scope="row">{{$post->id}}</th>
                <td>{{$post->title}}</td>
                <td>{{$post->user? $post->user->name : 'not found!'}}</td>
                <td>{{$post->created_at->format('y-m-d')}}</td>
                <td>
                    <a href="{{route('posts.show', $post['id'])}}" class="btn btn-info">View</a>
                    <a href="{{route('posts.edit', $post['id'])}}" class="btn btn-primary">Edit</a>
                    <form style="display: inline" method="POST" action="{{route('posts.destroy',$post['id'])}}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class = 'btn btn-danger'>Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
