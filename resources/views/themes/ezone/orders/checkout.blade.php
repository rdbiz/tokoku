@extends('themes.ezone.layout')
@section('content')
<?php
//dd($totalWeight);
?>
<div class="checkout-area ptb-100">
	<div class="container">
	<form action="{{url('/orders/checkout')}}" method="post">
		<div class="row">
			<div class="col-lg-6 col-md-12 col-12">
					@csrf
					<div class="checkbox-form">
						<h3>Billing Details</h3>
						<div class="row">
                           {{-- <div class="col-md-12">
                                <div class="country-select">
                                    <label>Country <span class="required">*</span></label>
                                    <select>
                                      <option value="volvo">bangladesh</option>
                                      <option value="saab">Algeria</option>
                                      <option value="mercedes">Afghanistan</option>
                                      <option value="audi">Ghana</option>
                                      <option value="audi2">Albania</option>
                                      <option value="audi3">Bahrain</option>
                                      <option value="audi4">Colombia</option>
                                      <option value="audi5">Dominican Republic</option>
                                    </select> 										
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="checkout-form-list">
                                    <label>First Name <span class="required">*</span></label>										
                                    <input type="text" name="first_name" placeholder="" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="checkout-form-list">
                                    <label>Last Name <span class="required">*</span></label>										
                                    <input type="text" name="last_name" placeholder="" />
                                </div>
                            </div>
                            {{--<div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label>Company Name</label>
                                    <input type="text" placeholder="" />
                                </div>
                            </div>--}}
                            <div class="col-md-12">
                                <div class="checkout-form-list">
                                    <label>Address <span class="required">*</span></label>
                                    <input type="text" name="address1" placeholder="Street address" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="checkout-form-list">									
                                    <input type="text" name="address2" placeholder="Apartment, suite, unit etc. (optional)" />
                                </div>
                            </div>
                            <div class="col-md-12">
                            	<div class="checkout-form-list">
                            		<label>Province</label>
                            		<select name="province_id" id="province-id">
                            			<option>-Please Select Province-</option>
                            			@foreach($provinces as $key=>$province)
                            			<option value="{{$key}}" {{old('province_id') == $key ? 'selected' : ''}}>{{$province}}</option>
                            			@endforeach
                            		</select>
                            	</div>
                            </div>
                            <div class="col-md-6">
                                <div class="checkout-form-list">
                                    <label>City <span class="required">*</span></label>										
                                     <select name="city_id" id="city-id">
                                    	<option>-Please Select-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="checkout-form-list">
                                    <label>Postcode / Zip <span class="required">*</span></label>										
                                    <input type="text" name="postcode" placeholder="Postcode" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="checkout-form-list">
                                    <label>Email Address <span class="required">*</span></label>										
                                    <input type="email" name="email" placeholder="Email" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="checkout-form-list">
                                    <label>Phone  <span class="required">*</span></label>										
                                    <input name="phone" type="text" required />
                                </div>
                            </div>
                            {{--<div class="col-md-12">
                                <div class="checkout-form-list create-acc">	
                                    <input id="cbox" type="checkbox" />
                                    <label>Create an account?</label>
                                </div>
                                <div id="cbox_info" class="checkout-form-list create-account">
                                    <p>Create an account by entering the information below. If you are a returning customer please login at the top of the page.</p>
                                    <label>Account password  <span class="required">*</span></label>
                                    <input type="password" placeholder="password" />	
                                </div>
                            </div>--}}								
                        </div>
					</div>
			</div>
			<div class="col-lg-6 col-md-12 col-12">
                <div class="your-order">
                    <h3>Your order</h3>
                    <div class="your-order-table table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th class="product-name">Product</th>
                                    <th class="product-total">Total</th>
                                </tr>							
                            </thead>
                            <tbody>
                            	@forelse($items as $item)
                            	
                            		@php
                            		$product = isset($item->associatedModel->parent) ? $item->associatedModel->parent : $item->associatedModel;
                            		$image = !empty($product->productImage->first()) ? asset('/storage/product/'.$product->productImage->first()->path) : asset('themes/ezone/assets/img/cart/3.jpg') 
                            		@endphp
                                <tr class="cart_item">
                                    <td class="product-name">
                                        {{$item->name}} <strong class="product-quantity"> × {{$item->quantity}}</strong>
                                    </td>
                                    <td class="product-total">
                                        <span class="amount">{{ number_format(\Cart::get($item->id)->getPriceSum()) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                	<td colspan="2">The cart is empty</td>
                                </tr>
                                
                            	@endforelse
                            </tbody>
                            <tfoot>
                                <tr class="cart-subtotal">
                                    <th>Cart Subtotal</th>
                                    <td><span class="amount">{{number_format(\Cart::getSubTotal())}}</span></td>
                                </tr>
                                <tr class="cart-subtotal">
                                	<th>Shipping Cost ({{$totalWeight}} kg)</th>
                                	<td><select id="shipping-cost-option" name="shipping_service" required></select></td>
                                </tr>
                                <tr class="order-total">
                                    <th>Order Total</th>
                                    <td><strong><span class="total-amount">{{number_format(\Cart::getTotal())}}</span></strong>
                                    </td>
                                </tr>								
                            </tfoot>
                        </table>
                    </div>
                    <div class="payment-method">
                        <div class="payment-accordion">
                            <div class="panel-group" id="faq">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h5 class="panel-title"><a data-toggle="collapse" aria-expanded="true" data-parent="#faq" href="#payment-1">Direct Bank Transfer.</a></h5>
                                    </div>
                                    <div id="payment-1" class="panel-collapse collapse show">
                                        <div class="panel-body">
                                            <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h5 class="panel-title"><a class="collapsed" data-toggle="collapse" aria-expanded="false" data-parent="#faq" href="#payment-2">Cheque Payment</a></h5>
                                    </div>
                                    <div id="payment-2" class="panel-collapse collapse">
                                        <div class="panel-body">
                                            <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h5 class="panel-title"><a class="collapsed" data-toggle="collapse" aria-expanded="false" data-parent="#faq" href="#payment-3">PayPal</a></h5>
                                    </div>
                                    <div id="payment-3" class="panel-collapse collapse">
                                        <div class="panel-body">
                                            <p>Make your payment directly into our bank account. Please use your Order ID as the payment reference. Your order won’t be shipped until the funds have cleared in our account.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="order-button-payment">
                                <input type="submit" value="Place order" />
                            </div>
                    </form>								
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>
@endsection