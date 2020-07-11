<p class="text-primary mt-4">Product Variants</p>
@foreach($product->variants as $variant)
<input type="hidden" name="{{'variants['.$variant->id.'][id]'}}" value="{{$variant->id}}">
<div class="row">
	<div class="col-md-2">
		<div class="form-group">
			<label>SKU</label>
			<input type="text" name="{{'variants['.$variant->id.'][sku]'}}" value="{{old('sku')??$variant->sku??''}}" class="form-control">
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label>Name</label>
			<input type="text" name="{{'variants['.$variant->id.'][name]'}}" value="{{old('name')??$variant->name??''}}" class="form-control">
		</div>
	</div>
	<div class="col-md-2">
		<div class="form-group">
			<label>price</label>
			<input type="text" name="{{'variants['.$variant->id.'][price]'}}" value="{{old('price')??$variant->price??''}}" class="form-control">
		</div>
	</div>
	<div class="col-md-2">
		<div class="form-group">
			<label>Quantity</label>
			<input type="text" name="{{'variants['.$variant->id.'][qty]'}}" value="{{old('qty')??$product->productInventory->qty??''}}" class="form-control">
		</div>
	</div>
	<div class="col-md-2">
		<div class="form-group">
			<label>Weight</label>
			<input type="text" name="{{'variants['.$variant->id.'][weight]'}}" value="{{old('weight')??$variant->weight??''}}" class="form-control">
		</div>
	</div>
</div>
@endforeach