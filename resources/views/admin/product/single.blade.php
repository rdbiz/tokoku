<div class="row">
	<div class="col-md-4">
		<div class="form-group">
			<label>Price</label>
			<input type="text" name="price" class="form-control" value="{{old('price')??$product->price??''}}">
		</div>
	</div>
	<div class="col-md-4">
		<label>Weight</label>
		<input type="text" name="weight" class="form-control" value="{{old('weight')??$product->weight??''}}">
	</div>
	<div class="col-md-4">
		<label>Quantity</label>
		<input type="text" name="qty" class="form-control" value="{{old('qty')??$product->productInventory->qty??''}}">
	</div>
</div>
<div class="row">
	<div class="col-md-4">
		<div class="form-group">
			<label>Length</label>
			<input type="text" name="length" class="form-control" value="{{old('length')??$product->length??''}}">
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label>Width</label>
			<input type="text" name="width" class="form-control" value="{{old('width')??$product->width??''}}">
		</div>
	</div>
	<div class="col-md-4">
		<div class="form-group">
			<label>Height</label>
			<input type="text" name="height" class="form-control" value="{{old('height')??$product->height??''}}">
		</div>
	</div>
</div>