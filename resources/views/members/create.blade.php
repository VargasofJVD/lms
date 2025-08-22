@extends('layouts.app')

@section('content')
	<h2>New Member</h2>
	<form method="POST" action="{{ route('members.store') }}">
		@csrf
		<label>Name<input name="name" value="{{ old('name') }}" required></label>
		<label>Email<input type="email" name="email" value="{{ old('email') }}"></label>
		<label>Phone<input name="phone" value="{{ old('phone') }}"></label>
		<label>Joined At<input type="date" name="joined_at" value="{{ old('joined_at') }}"></label>
		<button type="submit">Save</button>
	</form>
@endsection
