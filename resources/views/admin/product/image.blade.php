@extends('admin.layout')
@section('products','active')
@section('content')
<div class="content-wrapper">
	<div class="content">
		<div class="row">
		@include('admin.product.menu')
		<div class="col-lg-8">
			<div class="card card-default">
				<div class="card-header card-header-border-bottom d-flex align-content-center justify-content-between">
					<h2>Image Product</h2>
					<a href="{{route('products.addimage',['product'=>$productID])}}" class="btn btn-primary">Add Image</a>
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
								<th scope="col">Image</th>
								<th scope="col">Upload At</th>
								<th scope="col" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							<!-- <?php
							//dd($product);
							?> -->
							@forelse($product as $product)
							<tr>
								<td scope="row">{{$loop->iteration}}</td>
								<td><img src="{{asset('/storage/product/'.$product->path)}}" width="80px" height="80px"></td>
								<td>{{$product->created_at}}</td>
								<td class="text-center">
									<form action="{{url('/admin/products/'.$product->id.'/delete')}}" method="post" style="display: inline;" onclick="confirm('Are you sure want to delete?');">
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
					{{--@if(!empty($product)){{$product->links()}}@endif--}}
				</div>
			</div>
		</div>
		</div>		
	</div>
</div>
@endsection