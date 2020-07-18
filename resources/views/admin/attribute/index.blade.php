@extends('admin.layout')
@section('attributes','active')
@section('content')
	<div class="content-wrapper">
		<div class="content">
			<div class="row">
				<div class="col-lg-12">
					<div class="card card-default">
						<div class="card-header card-header-border-bottom d-flex align-content-center justify-content-between">
							<h2>Attribute</h2>
							@can('add_attributes')
							<a href="{{route('attributes.create')}}" class="btn btn-primary">Add Attribute</a>
							@endcan
						</div>
						@if(session()->has('pesan'))
							<div class="alert alert-success">
								{{session()->get('pesan')}}
							</div>
						@endif
						<div class="card-body">
							<table class="table">
								<thead>
									<tr>
										<th>No</th>
										<th>Code</th>
										<th>Name</th>
										<th>Type</th>
										<th scope="col" class="text-center">Action</th>
									</tr>
								</thead>
								<tbody>
									@forelse($attributes as $attribute)
									<tr>
										<td>{{$loop->iteration}}</td>
										<td>{{$attribute->code}}</td>
										<td>{{$attribute->name}}</td>
										<td>{{$attribute->type}}</td>
										<td class="text-center">
											@can('edit_attributes')
											<a href="{{route('attributes.edit',['attribute'=>$attribute->id])}}" class="btn btn-sm btn-info">Update</a>
											@endcan
											@can('add_attributes')
											<a href="{{url('/admin/attributes/'.$attribute->id.'/options')}}" class="btn  btn-sm btn-warning">Option</a>
											@endcan
											@can('delete_attributes')
											<form action="{{route('attributes.destroy',['attribute'=>$attribute->id])}}" method="POST" class="d-inline" onclick="confirm('Are you sure want to delete this data?');">
												@method('DELETE')
												@csrf
												<button class="btn btn-sm btn-danger" type="submit">Delete</button>
											</form>
											@endcan
										</td>
									</tr>
									@empty
									<td colspan="5" class="text-center">Tidak ada data</td>
									@endforelse
								</tbody>
								{{$attributes->links()}}
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection