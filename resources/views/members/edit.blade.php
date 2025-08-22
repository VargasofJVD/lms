@extends('layouts.app')

@section('content')
	<h2>Edit Member</h2>
	<form method="POST" action="{{ route('members.update',$member) }}">
		@csrf @method('PUT')
		<label>Name<input name="name" value="{{ old('name',$member->name) }}" required></label>
		<label>Email<input type="email" name="email" value="{{ old('email',$member->email) }}"></label>
		<label>Phone<input name="phone" value="{{ old('phone',$member->phone) }}"></label>
		<label>Joined At<input type="date" name="joined_at" value="{{ old('joined_at',$member->joined_at) }}"></label>
		<button type="submit">Update</button>
	</form>
@endsection
