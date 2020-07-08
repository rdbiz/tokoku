@extends('admin.layout')
@section('attributes','active')
@section('content')
	@php
	$formTitle = !empty($attribute) ? 'Update' : 'Add';
	@endphp
	<div class="content-wrapper">
		<div class="content">
			<div class="row">
				<div class="col-lg-6">
					<div class="card card-default">
						<div class="card-header card-header-border-bottom">
							<h2>{{$formTitle}}</h2>
						</div>
						<div class="card-body">
							@if(!empty($attribute))
							<form action="{{route('attributes.update',['attribute'=>$attribute->id])}}" method="POST">@method('PUT') @csrf
							@else
							<form action="{{route('attributes.store')}}" method="POST">@csrf
							@endif
							<fieldset class="form-group">
								<div class="row">
									<div class="col-lg-12">
										<legend class="col-form-label pt-0">General</legend>
										<div class="form-group">
											<label>Code</label>
											<input type="text" name="code" class="form-control @error('code') is-invalid @enderror" {{!empty($attribute)?'disabled':''}} value="{{old('code')??$attribute->code??''}}" <?php if(!empty($attribute)) : echo ''; else : echo ''; endif?>>
											@error('code')
											<div class="text-danger">{{$message}}</div>
											@enderror
										</div>
										<div class="form-group">
											<label>Name</label>
											<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')??$attribute->name??''}}">
											@error('name')
											<div class="text-danger">{{$message}}</div>
											@enderror
										</div>
										<div class="form-group">
											<label>Type</label>
											<select name="type" class="form-control @error('type') is-invalid @enderror" {{!empty($attribute)?'readonly=""':''}}>
											@foreach($type as $key=>$type)
											<option value="{{$key}}" {{(old('type')??$attribute->type??'') == $key ? 'selected' : ''}}>{{$type}}</option>
											@endforeach
											@error('type')
											<div class="text-danger">{{$message}}</div>
											@enderror
											</select>
										</div>
									</div>
							</fieldset>
							<fieldset class="form-group">
								<div class="row">
									<div class="col-lg-12">
										<legend class="col-form-label pt-0">Validation</legend>
										<div class="form-group">
											<label>Validation</label>
											<select name="validation" class="form-control @error('validation') is-invalid @enderror">
													<option value=""></option>
												@foreach($validation as $key=>$validation)
													<option value="{{$key}}" {{(old('validation')??$attribute->validation??'') == $key?'selected':''}}>{{$validation}}</option>
												@endforeach
											</select>
											@error('validation')
											<div class="text-danger">{{$message}}</div>
											@enderror
										</div>
										<div class="form-group">
											<label>Is required?</label>
											<select name="is_required" class="form-control @error('is_required') is-invalid @enderror">
												@foreach($booleanOptions as $key=>$value)
													<option value="{{$key}}" {{(old('is_required')??$attribute->is_required??'') == $key?'selected':''}}>{{$value}}</option>
												@endforeach
											</select>
											@error('is_required') <div class="text-danger">{{$message}}</div> @enderror
										</div>
										<div class="form-group">
											<label>Is unique?</label>
											<select name="is_unique" class="form-control @error('is_unique') is-invalid @enderror">
												@foreach($booleanOptions as $key=>$value)
													<option value="{{$key}}" {{(old('is_unique')??$attribute->is_unique??'')==$key?'selected':''}}>{{$value}}</option>
												@endforeach
											</select>
											@error('is_unique')
											<div class="text-danger">{{$message}}</div>
											@enderror
										</div>
									</div>
								</div>
							</fieldset>
							<fieldset class="form-group">
								<div class="row">
									<div class="col-lg-12">
										<legend class="col-form-label pt-0">Configuration</legend>
										<div class="form-group">
											<label>Use in configurable product?</label>
											<select name="is_configurable" class="form-control @error('is_configurable') is-invalid @enderror">
											@foreach($booleanOptions as $key=>$value)
												<option value="{{$key}}" {{(old('is_configurable')??$attribute->is_configurable??'')==$key?'selected':''}}>{{$value}}</option>
											@endforeach
											</select>
											@error('is_configurable')
											<div class="text-danger">{{$message}}</div>
											@enderror
										</div>
										<div class="form-group">
											<label>Use in filtering product?</label>
											<select name="is_filterable" class="form-control @error('is_filterable') is-invalid @enderror">
											@foreach($booleanOptions as $key=>$value)
												<option value="{{$key}}" {{(old('is_filterable')??$attribute->is_filterable??'')==$key?'selected':''}}>{{$value}}</option>
											@endforeach
											</select>
											@error('is_filterable')
											<div class="text-danger">{{$message}}</div>
											@enderror
										</div>
									</div>
								</div>
							</fieldset>
							
							<button type="submit" class="btn btn-primary">Submit</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection