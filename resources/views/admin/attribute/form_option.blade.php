<div class="col-lg-5">
	<div class="card card-default">
		<div class="card-header card-header-border-bottom">
			<h2>Config Attribut Option</h2>
		</div>
		<div class="card-body">
			@if(!empty($attributeOption))
			<form method="POST" action="{{url('/admin/attributes/'.$attributeOption->id.'/updateOptions')}}">
				@method('PATCH')
				@csrf
			@else
			<form method="POST" action="{{url('/admin/attributes/'.$attribute->id.'/storeOptions')}}">
				@csrf
			@endif	
				<div class="form-group mb-3">
					<label>Name</label>
					<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')??$attributeOption->name??''}}">
					@error('name')
						<div class="text-danger">{{$message}}</div>
					@enderror
				</div>
				<button type="submit" class="btn btn-primary">Submit</button>
			</form>
		</div>
	</div>
</div>