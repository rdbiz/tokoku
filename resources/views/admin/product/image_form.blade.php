@extends('admin.layout')
@section('products','active')
@section('content')
	<div class="content-wrapper">
		<div class="content">
			<div class="row">
				@if(!empty($productID))
					@include('admin.product.menu')
				@endif
				<div class="col-lg-8">
					<div class="card card-default">
						<div class="card-header card-header-border-bottom">
							<h2>Add Image</h2>
						</div>
						<div class="card-body">
							<form action="{{url('/admin/products/'.$productID.'/add-image')}}" method="post" enctype="multipart/form-data">
							@csrf
							<div class="form-group row">
								<!-- <div class="col-md-3">
									<label>Image Product</label>
								</div> -->
								<label>Image Product</label>
								<input type="file" name="path" class="form-control-file @error('path') is-invalid @enderror" placeholder="path">
								{{--<div class="col-md-6">
								<input type="file" name="path" class="form-control-file @error('path') is-invalid @enderror" placeholder="path">
								</div>--}}
								@error('path')
								<div class="text-danger">{{$message}}</div>
								@enderror
							</div>
							<button class="btn btn-primary" type="submit">Submit</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection