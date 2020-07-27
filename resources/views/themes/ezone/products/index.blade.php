@extends('themes.ezone.layout')
@section('content')
@include('themes.ezone.component.banner')
<div class="shop-page-wrapper shop-page-padding ptb-100">
            <div class="container-fluid">
                <div class="row">
                    @include('themes.ezone.component.sidebar')
                    <div class="col-lg-9">
                        <div class="shop-product-wrapper res-xl res-xl-btn">
                            <div class="shop-bar-area">
                                <div class="shop-bar pb-60">
                                    <div class="shop-found-selector">
                                        <div class="shop-found">
                                            <p><span>23</span> Product Found of <span>50</span></p>
                                        </div>
                                        <div class="shop-selector">
                                            
                                            <label>Sort By : </label>
                                            {{Form::select('sort',$sorts,$selectedSort,array('onChange'=>'this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);'))}}
                                            {{-- <select name="sort">
                                                 @foreach($sorts as $url=>$sort)
                                                <option value="{{$sort}}" {{$selectedSort}}></option>
                                                @endforeach 
                                                <option value="">Default</option>
                                                <option value="">A to Z</option>
                                                <option value=""> Z to A</option>
                                                <option value="">In stock</option>
                                            </select> --}}
                                            
                                        </div>
                                    </div>
                                    <div class="shop-filter-tab">
                                        <div class="shop-tab nav" role=tablist>
                                            <a class="active" href="#grid-sidebar1" data-toggle="tab" role="tab" aria-selected="false">
                                                <i class="ti-layout-grid4-alt"></i>
                                            </a>
                                            <a href="#grid-sidebar2" data-toggle="tab" role="tab" aria-selected="true">
                                                <i class="ti-menu"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="shop-product-content tab-content">
                                    <div id="grid-sidebar1" class="tab-pane fade active show">
                                        @include('themes.ezone.products.grid1')
                                    </div>
                                    <div id="grid-sidebar2" class="tab-pane fade">
                                        @include('themes.ezone.products.grid2')
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pagination-style mt-30 text-center">
                           {{$products->links()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection