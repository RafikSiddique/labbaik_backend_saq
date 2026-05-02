@extends('layouts.admin')

@section('title', 'Add Competition')
@section('subtitle', 'Create a zikar competition')

@section('content')
    <div class="page-head">
        <h1>Add Competition</h1>
        <a class="btn secondary" href="{{ route('admin.competitions.index') }}">Back</a>
    </div>

    <form class="panel form-grid" method="post" action="{{ route('admin.competitions.store') }}">
        @include('admin.competitions._form', ['buttonText' => 'Create Competition'])
    </form>
@endsection
