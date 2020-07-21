<div class="row">
	@forelse($products as $product)
		@include('themes.ezone.products.grid-sidebar2')
	@empty
		No product found !
	@endforelse
</div>