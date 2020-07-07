<!--<?php
// $category = 'jancok';
// $array = ['url'=>'/admin/category/'.$category,'opo'=>'cok'];
// dd($array);
// die();
?>-->
<?php
	// foreach ($categories as $value) {
	// 	echo $value->id."<br>";
	// 	echo $value->name."<br>";
	// 	echo $value->slug."<br>";
	// 	echo $value->parent_id."<br>";
	// die();
	// }
?>
@extends('admin.layout')
@section('categories','active')
@section('content')
@php
$formTitle = !empty($category) ? 'Update' : 'New';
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
							@if(!empty($category))
							{{--{{!! Form::model($categories,['url'=>'/admin/categories/'.$categories->id,'method'=>'patch']) !!}}--}}
							<form action="{{route('categories.update',['category'=>$category->id])}}" method="post">@method('patch') @csrf
							{{--{{!! Form::hidden('id') !!}}--}}
							@else
							<form action="{{route('categories.store')}}" method="post">
							@csrf
							@endif
							<div class="form-row">
								<div class="col-md-12 mb-3">
									<label>Nama Category</label>
									<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')??$category->name??''}}">
									@error('name')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>
								{{--<div class="col-md-12 mb-3">
									<label>Slug</label>
									<input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{old('slug')??$category->slug??''}}">
									@error('slug')
									<div class="text-danger">{{$message}}</div>
									@enderror
								</div>--}}
								<div class="col-md-12 mb-3">
									<label>Parent</label>
									{{--<input type="number" name="parent_id" class="form-control @error('parent_id') id-invalid @enderror" value="{{old('parent_id')??$category->parent_id??''}}">--}}
									<select name="parent_id" class="form-control">
										<option value="">--Choose Parent--</option>
										@foreach($categories as $value)
										<option value="{{$value->id}}" {{(old('parent_id')??$category->parent_id??'')==$value->id?'selected':''}}>{{$value->name}}</option>
										@endforeach
									</select>
									{{--@error('parent_id')
									<div class="text-danger">{{$message}}</div>
									@enderror--}}
								</div>
							</div>
							<button class="btn btn-primary" type="submit">Submit</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection