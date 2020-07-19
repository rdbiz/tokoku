@extends('admin.layout')
@section('users','active')
@section('content')
<div class="content-wrapper">
	<div class="content">
		<div class="row">
			<div class="col-lg-12">
				<div class="card card-default">
					<div class="card-header card-border-bottom d-flex align-content-center justify-content-between">
						<h2>Users</h2>
						@can('add_users')
						<a href="{{route('users.create')}}" class="btn btn-primary">Add</a>
						@endcan
					</div>
					@if(session()->has('pesan'))
						<div class="alert alert-success">{{session()->get('pesan')}}</div>
					@endif
					<div class="card-body">
						<table class="table">
							<thead>
								<tr>
									<th scope="col">#</th>
									<th scope="col">Name</th>
									<th scope="col">Email</th>
									<th scope="col">Role</th>
									<th scope="col">Created</th>
									<th scope="col">Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach($users as $user)
								<tr>
									<td>{{$loop->iteration}}</td>
									<td>{{$user->name}}</td>
									<td>{{$user->email}}</td>
									@foreach($user->roles as $role)
									<td>{{$role->name}}</td>
									@endforeach
									<td>{{$user->created_at}}</td>
									<td>
										@if(!$user->hasRole('Admin'))
										@can('edit_categories')
										{{-- @can('update',$user) --}}
										<a href="{{route('users.edit',['user'=>$user->id])}}" class="btn btn-sm btn-warning">update</a>
										@endcan
										@can('delete_categories') 
										{{-- @can('delete',$user) --}}
										<form action="{{route('users.destroy',['user'=>$user->id])}}" method="post" class="d-inline" onclick="confirm('Are you sure want to delete ?');">
											@method('DELETE')
											@csrf
											<button type="submit" class="btn btn-sm btn-danger">Delete</button>
										</form>
										@endcan
										@endif
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
						{{$users->links()}}
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection