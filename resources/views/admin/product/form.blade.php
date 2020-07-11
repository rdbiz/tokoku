@extends('admin.layout')
@section('products','active')
@section('content')
@php
$formTitle = !empty($product) ? 'Update' : 'New';
//dd($configurableAttributes[0]->attributeOptions);
//dump(old());
//dd($product->productInventory);
@endphp
	<div class="content-wrapper">
		<div class="content">
			<div class="row">
				
					@include('admin.product.menu')
				
				<div class="col-lg-8">
					<div class="card card-default">
						<div class="card-header card-header-border-bottom">
							<h2>{{$formTitle}}</h2>
						</div>
						<div class="card-body">
							@if(!empty($product))
							<form action="{{route('products.update',['product'=>$product->id])}}" method="post" enctype="multipart/form-data">@method('patch') @csrf
							@else
							<form action="{{route('products.store')}}" method="post">
							@csrf 
							@endif
							<div class="form-row">
								<div class="col-md-12 mb-3">
									<label>SKU</label>
									<input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror" value="{{old('sku')??$product->sku??''}}" placeholder="Sku">
									@error('sku')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>
								<div class="col-md-12 mb-3">
									<label>Type</label>
									<select name="type" class="form-control product-type">
										@foreach($types as $key=>$type)
											<option value="{{$key}}">{{$type}}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-12 mb-3">
									<label>Name Product</label>
									<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')??$product->name??''}}" placeholder="Name Product">
									@error('name')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>
								{{-- <div class="col-md-12 mb-3">
									<?php
									//$price = (old('price'))??$product->price??'';
									?>
									<label>Price</label>
									 <input type="number" name="price" class="form-control @error('price') id-invalid @enderror" value="{{$price !== '' ? number_format($price,0,',','.')$price : ''}}" style="-moz-appearance: textfield;" placeholder="Price"> 
									@error('price')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div> --}}
								<div class="col-md-12 mb-3">
									<label>Category</label>
									<select name="category_ids" class="form-control">
										<option value="">--Choose Chategory--</option>
										@foreach($categories as $value)
										<option value="{{$value->id}}" {{(old('category_ids')??$category->id??'')==$value->id?'selected':''}}>{{$value->name}}</option>
										@endforeach
									</select>
									@error('category_ids')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>
								<div class="col-md-12 mb-3 configurable-attributes">
									@if(!empty($configurableAttributes) && empty($product))
									<p class="col-form-label">Configurable Attributes</p>
										@foreach($configurableAttributes as $key=> $configurableAttribute)
									<label>{{$configurableAttribute->name}} <br><span>*Use CTRL+click for chose multiple choice</span></label>
									<select name="{{$configurableAttribute->code.'[]'}}" class="form-control" multiple>
											@foreach($configurableAttribute->attributeOptions as $attributeOption)
											<option value="{{--$configurableAttribute->code--}}{{$attributeOption->id}}">{{$attributeOption->name}}</option>
											@endforeach}}
									</select>
										@endforeach
									@endif
								</div>
								@if(!empty($product))
									@if($product->type == 'configurable')
										@include('admin.product.configurable')
									@else
										@include('admin.product.single')
									@endif
								@endif
								<div class="col-md-12 mb-3">
									<label>Short Description</label>
									<input type="text" name="short_description" placeholder="Short Description" class="form-control @error('short_description') is-invalid @enderror" value="{{old('short_description')??$product->short_description??''}}">
									@error('short_description')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>
								<div class="col-md-12 mb-3">
									<label>Description</label>
									<textarea name="description" class="form-control @error('description')is-invalid @enderror">{{old('description')??$product->description??''}}</textarea>
									@error('description')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>
								<div class="col-md-12 md-3">
									<label>Status</label>
									<select name="status" class="form-control">
										
										@foreach($status as $key=>$status)
										<option value="{{$key}}" {{(old('status')??$product->status??'') == $key ? 'selected' : ''}}>{{$status}}</option>
										@endforeach
									</select>
								</div>
							</div>
							<button class="btn btn-primary mt-3" type="submit">Submit</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection