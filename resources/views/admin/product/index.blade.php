@extends('admin.layout')
@section('products','active')
@section('content')
<div class="content-wrapper">
	<div class="content">
		<div class="col-lg-12">
			<div class="card card-default">
				<div class="card-header card-header-border-bottom d-flex align-content-center justify-content-between">
					<h2>Basic Table</h2>
					@can('add_products')
					<a href="{{route('products.create')}}" class="btn btn-primary">Add products</a>
					@endcan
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
								<th scope="col">Name Product</th>
								<th scope="col">SKU</th>
								<th scope="col">Price</th>
								<th scope="col">Status</th>
								<th scope="col" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							@forelse($products as $product)
							<tr>
								<td scope="row">{{$loop->iteration}}</td>
								<td>{{$product->name}}</td>
								<td>{{$product->sku}}</td>
								<td>Rp.{{number_format($product->price,0,',','.')}}</td>
								<td>{{$product->getStatus()}}</td>
								<td class="text-center">
									<a href="{{route('products.edit',['product'=>$product->id])}}" class="btn btn-sm btn-info">Update</a>
									@can('delete_products')
									<form action="{{route('products.destroy',['product'=>$product->id])}}" method="post" style="display: inline;" onclick="confirm('Are you sure want to delete?');">
										@method('DELETE')
										@csrf
										<button type="submit" class="btn btn-sm btn-danger">Delete</button>
									</form>
									@endcan
								</td>
							</tr>
							@empty
							<td colspan="4" class="text-center">Tidak ada data</td>
							@endforelse
						</tbody>
					</table>
					{{$products->links()}}
				</div>
			</div>
		</div>		
	</div>
</div>
@endsection