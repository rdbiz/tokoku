<div class="header-cart">
    <a class="icon-cart-furniture" href="{{url('/carts')}}">
        <i class="ti-shopping-cart"></i>
        <span class="shop-count-furniture green">{{\Cart::getTotalQuantity()}}</span>
    </a>
    @if(!\Cart::isEmpty())
    <ul class="cart-dropdown">
        @foreach(\Cart::getContent() as $item)
        @php
            $product = isset($item->associatedModel->parent) ? $item->associatedModel->parent : $item->associatedModel;
            $image = !empty($product->productImage->first()->path) ? asset('storage/product/'.$product->productImage->first()->path) : asset('/theme/ezone/assets/img/cart/3.jpg');
        @endphp
        <li class="single-product-cart">
            <div class="cart-img">
                <a href="{{url('/product/'.$product->slug)}}"><img src="{{$image}}" style="width: 100px;"></a>
            </div>
            <div class="cart-title">
                <h5><a href="{{url('/product/'.$product->slug)}}">{{$item->name}}</a></h5>
                <span>{{number_format($item->price)}} x {{$item->quantity}}</span>
            </div>
            <div class="cart-delete">
                <a href="{{url('carts/remove/'.$item->id)}}"><i class="ti-trash"></i></a>
            </div>
        </li>
        @endforeach
        <li class="cart-space">
            <div class="cart-sub">
                <h4>Subtotal</h4>
            </div>
            <div class="cart-price">
                <h4>{{number_format(\Cart::getSubTotal())}}</h4>
            </div>
        </li>
        <li class="cart-btn-wrapper">
            <a class="cart-btn btn-hover" href="{{url('/carts')}}">view cart</a>
            <a class="cart-btn btn-hover" href="#">checkout</a>
        </li>
    </ul>
    @endif
    {{-- <ul class="cart-dropdown">
        <li class="single-product-cart">
            <div class="cart-img">
                <a href="#"><img src="{{asset('/theme/ezone/assets/img/cart/1.jpg')}}" alt=""></a>
            </div>
            <div class="cart-title">
                <h5><a href="#"> Bits Headphone</a></h5>
                <h6><a href="#">Black</a></h6>
                <span>$80.00 x 1</span>
            </div>
            <div class="cart-delete">
                <a href="#"><i class="ti-trash"></i></a>
            </div>
        </li>
        <li class="single-product-cart">
            <div class="cart-img">
                <a href="#"><img src="{{asset('/theme/ezone/assets/img/cart/2.jpg')}}" alt=""></a>
            </div>
            <div class="cart-title">
                <h5><a href="#"> Bits Headphone</a></h5>
                <h6><a href="#">Black</a></h6>
                <span>$80.00 x 1</span>
            </div>
            <div class="cart-delete">
                <a href="#"><i class="ti-trash"></i></a>
            </div>
        </li>
        <li class="single-product-cart">
            <div class="cart-img">
                <a href="#"><img src="{{asset('/theme/ezone/assets/img/cart/3.jpg')}}" alt=""></a>
            </div>
            <div class="cart-title">
                <h5><a href="#"> Bits Headphone</a></h5>
                <h6><a href="#">Black</a></h6>
                <span>$80.00 x 1</span>
            </div>
            <div class="cart-delete">
                <a href="#"><i class="ti-trash"></i></a>
            </div>
        </li>
        <li class="cart-space">
            <div class="cart-sub">
                <h4>Subtotal</h4>
            </div>
            <div class="cart-price">
                <h4>$240.00</h4>
            </div>
        </li>
        <li class="cart-btn-wrapper">
            <a class="cart-btn btn-hover" href="#">view cart</a>
            <a class="cart-btn btn-hover" href="#">checkout</a>
        </li>
    </ul> --}}
</div>