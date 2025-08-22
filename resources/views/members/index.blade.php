@extends('layouts.app')

@section('content')
	<h2>Members</h2>
	<a href="{{ route('members.create') }}">Add Member</a>
	<table>
		<thead>
		<tr><th>Name</th><th>Email</th><th>Phone</th><th></th></tr>
		</thead>
		<tbody>
		@foreach($members as $member)
			<tr>
				<td>{{ $member->name }}</td>
				<td>{{ $member->email }}</td>
				<td>{{ $member->phone }}</td>
				<td>
					<a href="{{ route('members.edit',$member) }}">Edit</a>
					<form action="{{ route('members.destroy',$member) }}" method="POST" style="display:inline">
						@csrf @method('DELETE')
						<button type="submit">Delete</button>
					</form>
				</td>
			</tr>
		@endforeach
		</tbody>
	</table>
	{{ $members->links() }}
@endsection
