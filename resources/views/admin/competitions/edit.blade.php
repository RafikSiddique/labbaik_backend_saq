@extends('layouts.admin')

@section('title', 'Edit Competition')
@section('subtitle', $competition->name)

@section('content')
    <div class="page-head">
        <h1>Edit Competition</h1>
        <a class="btn secondary" href="{{ route('admin.competitions.index') }}">Back</a>
    </div>

    <form class="panel form-grid" method="post" action="{{ route('admin.competitions.update', $competition) }}">
        @include('admin.competitions._form', ['method' => 'put', 'buttonText' => 'Save Competition'])
    </form>
@endsection
