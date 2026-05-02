@extends('layouts.admin')

@section('title', 'Edit User')
@section('subtitle', $user->name)

@section('content')
    <div class="page-head">
        <h1>Edit User</h1>
        <a class="btn secondary" href="{{ route('admin.users.index') }}">Back</a>
    </div>

    <form class="panel form-grid" method="post" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('put')
        <div class="form-row">
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="form-row">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
        </div>
        <div class="form-row">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}">
        </div>
        <div class="form-row">
            <label for="daily_goal">Daily Goal</label>
            <input id="daily_goal" name="daily_goal" type="number" min="1" max="100000" value="{{ old('daily_goal', $user->daily_goal) }}" required>
        </div>
        <div class="form-row">
            <label for="address">Address</label>
            <input id="address" name="address" value="{{ old('address', $user->address) }}">
        </div>
        <div class="form-row">
            <label for="pincode">Pincode</label>
            <input id="pincode" name="pincode" value="{{ old('pincode', $user->pincode) }}">
        </div>
        <label class="check">
            <input name="is_admin" type="checkbox" value="1" @checked(old('is_admin', $user->is_admin))>
            Admin user
        </label>
        <div class="form-actions">
            <a class="btn secondary" href="{{ route('admin.users.index') }}">Cancel</a>
            <button class="btn" type="submit">Save User</button>
        </div>
    </form>
@endsection
