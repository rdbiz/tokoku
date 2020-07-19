@extends('admin.layout')
@section('roles','active')
@section('content')
<div class="modal fade" id="roleModal" tabindex="-1" role="dialog" arialabelledby="roleModalLabel">
	<div class="modal-dialog" role="document">
		<form method="post" action="/admin/roles">
			@csrf
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
					<h4 class="modal-title" id="roleModalLabel">Role</h4>
				</div>
				<div class="modal-body">
					<div class="form-group @error('name') has-error @enderror">
						<label>Name</label>
						<input type="text" name="name" class="form-control" placeholder="Role Name">
						@error('name')
						<p class="help-block">{{$message}}</p>
						@enderror
					</div>
				</div>
				<div class="modal-footer">
					<input type="submit" class="btn btn-primary mr-auto" value="Save">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
		</form>
	</div>
</div>
<div class="content">
	<div class="row">
		<div class="col-lg-12">
			<div class="card card-default">
				<div class="card-header card-header-border-bottom">
					<h2>Role Permission</h2>
				</div>
				<div class="card-body">
					@if(session()->has('pesan'))
					<div class="alert alert-success">
						{{session()->get('pesan')}}
					</div>
					@endif
					<div id="accordion-role-permission" class="accordion accordion-bordered">
						@forelse($roles as $role)
							<form method="post" action="{{route('roles.update',['role'=>$role->id])}}">
								@method('PATCH')
								@csrf
								@if($role->name === 'Admin')
                                    @include('admin.roles.permissions', ['title' => $role->name .' Permissions', 'options' => ['disabled'], 'showButton' => true])
                                @else
                                    @include('admin.roles.permissions', ['title' => $role->name .' Permissions', 'model' => $role, 'showButton' => true])
                                @endif
							</form>
						@empty
							<p>No Roles defined, please run <code>php artisan db:seed</code> to seed some dummy data</p>
						@endforelse 
					</div>
				</div>
				@can('add_roles')
				<div class="card-footer text-right">
					<a href="#" class="btn btn-success pull-right" data-toggle="modal" data-target="#roleModal"><i class="glyphicon glyphicon-plus"></i>New Role</a>
				</div>
				@endcan
			</div>
		</div>
	</div>
	
</div>
@endsection