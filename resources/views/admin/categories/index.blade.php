@extends('admin.layout')
@section('categories','active')
@section('content')
<div class="content-wrapper">
	<div class="content">
		<div class="col-lg-12">
			<div class="card card-default">
				<div class="card-header card-header-border-bottom d-flex align-content-center justify-content-between">
					<h2>Basic Table</h2>
					<a href="{{route('categories.create')}}" class="btn btn-primary">Add categories</a>
				</div>
				<div class="card-body">
					@if(session()->has('pesan'))
					<div class="alert alert-success">
						{{session()->get('pesan')}}
					</div>
					@endif
					<table class="table">
						<thead>
							<tr>
								<th scope="col">No</th>
								<th scope="col">Name Category</th>
								<th scope="col">Slug</th>
								<th scope="col">Parent</th>
								<th scope="col" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							@forelse($categories as $category)
							<tr>
								<td scope="row">{{$loop->iteration}}</td>
								<td>{{$category->name}}</td>
								<td>{{$category->slug}}</td>
								<td>{{$category->parent_id?$category->parent->name:''}}</td>
								<td class="text-center">
									<a href="{{route('categories.edit',['category'=>$category->id])}}" class="btn btn-sm btn-info">Update</a>
									<form action="{{route('categories.destroy',['category'=>$category->id])}}" method="post" style="display: inline;" onclick="confirm('Are you sure want to delete?');">
										@method('DELETE')
										@csrf
										<button type="submit" class="btn btn-sm btn-danger">Delete</button>
									</form>
								</td>
							</tr>
							@empty
							<td colspan="4" class="text-center">Tidak ada data</td>
							@endforelse
						</tbody>
					</table>
					{{$categories->links()}}
				</div>
			</div>
		</div>		
	</div>
</div>
@endsection