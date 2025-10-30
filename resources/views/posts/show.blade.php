@extends('layouts.app')
@section('title') Show @endsection
@section('content')
    <div class="card mt-4">
        <div class="card-header">
            Post Info
        </div>
        <div class="card-body">
            <h5 class="card-title">Title: {{$post['title']}}</h5>
            <p class="card-text">Description: {{$post['description']}}</p>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-header">
            Creator Info
        </div>
        <div class="card-body">
            <h5 class="card-title">Name: {{$post->user? $post->user->name : 'not found!'}}</h5>
            <h8 class="card-title">Email: {{$post->user->email}}</h8>
            <br>
            <h8 class="card-title">Created at: {{$post->created_at}}</h8>
            <a href="#" class="btn btn-primary">Go somewhere</a>
        </div>
    </div>
@endsection
