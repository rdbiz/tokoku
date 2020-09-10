@extends('themes.ezone.layout')

@section('content')
	{{--<div class="breadcrumb-area pt-205 pb-210" style="background-image: url({{ asset('themes/ezone/assets/img/bg/breadcrumb.jpg') }})">
		<div class="container">
			<div class="breadcrumb-content text-center">
				<h2>product details</h2>
				<ul>
					<li><a href="/">home</a></li>
					<li> product details </li>
				</ul>
			</div>
		</div>
	</div>--}}
	<div class="product-details ptb-100 pb-90">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-lg-7 col-12">
					<div class="product-details-img-content">
						<div class="product-details-tab mr-35 product-details-tab2">
							<div class="product-details-small nav mr-10 product-details-2" role=tablist>
									<?php $i=1; ?>
									@forelse($product->productImage as $image)
                                    <a class="{{($i == 1) ? 'active' : '' }} mb-10" href="#pro-details{{$i}}" data-toggle="tab" role="tab" aria-selected="true">
                                        {{-- <img src="{{asset('theme/ezone/assets/img/product-details/s5.jpg')}}" alt=""> --}}
                                        <img src="{{asset('/storage/product/'.$image->path)}}" alt="">
                                    </a>
                                    <?php $i++; ?>
                                    @empty
                                    No image found !
                                    @endforelse  
                            </div>
							<div class="product-details-large tab-content">
								@php
									$i = 1
								@endphp
								@forelse ($product->productImage as $image)
									<div class="tab-pane fade {{ ($i == 1) ? 'active show' : '' }}" id="pro-details{{$i}}" role="tabpanel">
										<img src="{{ asset('storage/product/'.$image->path) }}" alt="{{ $product->name }}" width="500px" height="654px">
									</div>
									@php
										$i++
									@endphp
								@empty
									No image found!
								@endforelse
							</div>
							{{--<div class="product-details-small nav mt-12" role=tablist>
								@php
									$i = 1
								@endphp
								@forelse ($product->productImage as $image)
									<a class="{{ ($i == 1) ? 'active' : '' }} mr-12" href="#pro-details{{$i}}" data-toggle="tab" role="tab" aria-selected="true">
										<img src="{{ asset('theme/ezone/assets/img/product-details/s1.jpg') }}" alt="">
									</a>
									@php
										$i++
									@endphp
								@empty
									No image found!
								@endforelse
							</div>--}}
						</div>
					</div>
				</div>
				<div class="col-md-12 col-lg-5 col-12">
					<div class="product-details-content">
						<h3>{{ $product->name }}</h3>
						<div class="rating-number">
							<div class="quick-view-rating">
								<i class="pe-7s-star red-star"></i>
								<i class="pe-7s-star red-star"></i>
								<i class="pe-7s-star"></i>
								<i class="pe-7s-star"></i>
								<i class="pe-7s-star"></i>
							</div>
							<div class="quick-view-number">
								<span>2 Ratting (S)</span>
							</div>
						</div>
						<div class="details-price">
							<span>{{ number_format($product->price_label()) }}</span>
						</div>
						<p>{{ $product->short_description }}</p>
						{{--<form method="post" action="{{url('/carts')}}">--}}
						{{-- @csrf --}}
						{!! Form::open(['url' => 'carts']) !!}
						{{Form::hidden('product_id',$product->id)}}
							@if ($product->type == 'configurable')
								<div class="quick-view-select">
									<div class="select-option-part">
										<label>Size*</label>
										{{--<select name="size" class="form-control">
											<option></option>
										</select>--}}
										{!! Form::select('size', $sizes , null, ['class' => 'select', 'placeholder' => '- Please Select -']) !!}
									</div>
									<div class="select-option-part">
										<label>Color*</label>
										{!! Form::select('color', $colors , null, ['class' => 'select', 'placeholder' => '- Please Select -']) !!}
									</div>
								</div>
							@endif

							<div class="quickview-plus-minus">
								<div class="cart-plus-minus">
									<input type="number" name="qty" class="cart-plus-minus-box" placeholder="qty" value="1" min="1" style="-moz-appearance:textfield;">
									{{-- {!! Form::number('qty', 1, ['class' => 'cart-plus-minus-box', 'placeholder' => 'qty','min'=>1]) !!} --}}
								</div>
								<div class="quickview-btn-cart">
									<button type="submit" class="submit contact-btn btn-hover">add to cart</button>
								</div>
								<div class="quickview-btn-wishlist">
									<a class="btn-hover" href="#"><i class="pe-7s-like"></i></a>
								</div>
							</div>
						{{--</form>--}}
						{!! Form::close() !!}
						<div class="product-details-cati-tag mt-35">
							<ul>
								<li class="categories-title">Categories :</li>
								@foreach ($product->category as $category)
									<li><a href="{{ url('products/category/'. $category->slug ) }}">{{ $category->name }}</a></li>
								@endforeach
							</ul>
						</div>
						<div class="product-details-cati-tag mtb-10">
							<ul>
								<li class="categories-title">Tags :</li>
								<li><a href="#">fashion</a></li>
								<li><a href="#">electronics</a></li>
								<li><a href="#">toys</a></li>
								<li><a href="#">food</a></li>
								<li><a href="#">jewellery</a></li>
							</ul>
						</div>
						<div class="product-share">
							<ul>
								<li class="categories-title">Share :</li>
								<li>
									<a href="#">
										<i class="icofont icofont-social-facebook"></i>
									</a>
								</li>
								<li>
									<a href="#">
										<i class="icofont icofont-social-twitter"></i>
									</a>
								</li>
								<li>
									<a href="#">
										<i class="icofont icofont-social-pinterest"></i>
									</a>
								</li>
								<li>
									<a href="#">
										<i class="icofont icofont-social-flikr"></i>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="product-description-review-area pb-90">
		<div class="container">
			<div class="product-description-review text-center">
				<div class="description-review-title nav" role=tablist>
					<a class="active" href="#pro-dec" data-toggle="tab" role="tab" aria-selected="true">
						Description
					</a>
					<a href="#pro-review" data-toggle="tab" role="tab" aria-selected="false">
						Reviews (0)
					</a>
				</div>
				<div class="description-review-text tab-content">
					<div class="tab-pane active show fade" id="pro-dec" role="tabpanel">
						<p>{{ $product->description }} </p>
					</div>
					<div class="tab-pane fade" id="pro-review" role="tabpanel">
						<a href="#">Be the first to write your review!</a>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection