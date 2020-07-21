@extends('admin.layout')
@section('attributes','active')
@section('content')
	@php
	//dd($attribute->attributeOptions())
	//dd($attribute->attributeOptions);
	@endphp
	<div class="content-wrapper">
		<div class="content">
			<div class="row">
				@include('admin.attribute.form_option')
				<div class="col-lg-7">
					<div class="card card-default d-flex align-content-center justify-content-between">
						<div class="card-header card-header-border-bottom">
							<h2>Options for: {{$attribute->name}}</h2>
						</div>
						@if(session()->has('pesan'))
						<div class="alert alert-success">{{session()->get('pesan')}}</div>
						@endif
						<div class="card-body">
							<table class="table">
								<thead>
									<tr>
										<th scope="col">No</th>
										<th scope="col">Name</th>
										<th scope="col">Action</th>
									</tr>
								</thead>
								<tbody>
								@foreach($attribute->attributeOptions as $option)
									<tr>
										<td>{{$loop->iteration}}</td>
										<td>{{$option->name}}</td>
										<td>
											{{--@can('edit_attributes')--}}
											<a href="{{url('/admin/attributes/'.$option->id.'/editOptions')}}" class="btn btn-sm btn-info">Edit</a>
											{{--@endcan--}}
											{{--@can('delete_attributes')--}}
											<form action="{{url('/admin/attributes/'.$option->id.'/deleteOptions')}}" method="POST" class="d-inline">@method('DELETE') @csrf 
												<button type="submit" class="btn btn-sm btn-danger" onclick="confirm('Are you sure want to delete this data?');">Hapus</button>
											</form>
											{{--@endcan--}}
										</td>
									</tr>
								@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection