@extends('admin.layout')
@section('users','active')
@section('content')
<?php $formTitle = empty($user)?'Add':'Update'; ?>
<div class="content-wrapper">
	<div class="content">
		<div class="row">
			<div class="col-lg-6">
				<div class="card card-default">
					<div class="card-header card-header-border-bottom">
						<h2>{{$formTitle}}</h2>
					</div>
					<div class="card-body">
						@if(empty($user))
						<form method="post" action="{{route('users.store')}}">
							@csrf
						@else
						<form method="post" action="{{route('users.update',['user'=>$user->id])}}">
							@method('PATCH')
							@csrf
						@endif
							<div class="form-group">
								<label>Name</label>
								<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')??$user->name??''}}">
								@error('name')
								<p class="help-block">{{$message}}</p>
								@enderror
							</div>
							<div class="form-group">
								<label>Email</label>
								<input type="text" name="email" class="form-control @error('email') is-invalid @enderror" value="{{old('email')??$user->email??''}}">
								@error('email')
								<p class="help-block">{{$message}}</p>
								@enderror
							</div>
							<div class="form-group">
								<label>Password</label>
								<input type="password" name="password" class="form-control @error('password') is-invalid @enderror" value="{{old('password')??''}}">
								@error('password')
								<p class="help-block">{{$message}}</p>
								@enderror
							</div>
							<div class="form-group">
								<label>Role</label>
								<?php //dd($role) ?>
								<select name="role" class="form-control">
									@foreach($roles as $value)
									<option value="{{$value->id}}" {{(old('role')??$role??'')==$value->id?'selected':''}}>{{$value->name}}</option>
									@endforeach
								</select>
							</div>
						<div class="card-footer">
							<button type="submit" class="btn btn-primary">Save</button>
						</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection