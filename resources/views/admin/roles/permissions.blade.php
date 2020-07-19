<div class="card">
	<div class="card-header" id="heading-{{isset($title) ? Str::slug($title) : 'permission-heading'}}">
		<a href="" class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse-{{isset($title)?Str::slug($title):'permission-heading'}}">{{$title}}</a>
	</div>
</div>
<div id="collapse-{{isset($title)?Str::slug($title):'permission-heading'}}" class="collapse" arialabelledby="heading-{{isset($title)?Str::slug($title):'permission-heading'}}" data-parent="#accordion-role-permission">
	<div class="card-body">
		<div class="row">
			@foreach($permissions as $permission)
				<?php
					$per_found = null;
					if(isset($role))
					{
						$per_found = $role->hasPermissionTo($permission->name);
					}
					if(isset($user))
					{
						$per_found = $user->hasDirectPermission($permission->name);
					}
					//dd($per_found)
				?>
				{{--<div class="col-md-3">
					<div class="checkbox">
						<label class="{{ Str::contains($permission->name, 'delete') ? 'text-danger' : '' }}">
							<input type="checkbox" name="permissions[]" value="{{$permission->name}}" class="{{ isset($options) ? $options : [] }}" checked="{{$per_found}}">
							{{$permission->name}}
						</label>
					</div>
				</div>--}}
				<div class="col-md-3">
                    <div class="checkbox">
                        <label class="{{ Str::contains($permission->name, 'delete') ? 'text-danger' : '' }}">
                            {!! Form::checkbox("permissions[]", $permission->name, $per_found, isset($options) ? $options : []) !!} {{ $permission->name }}
                        </label>
                    </div>
                </div>
			@endforeach
		</div>
	</div>
	@can('edit_roles')
	<div class="card-footer">
		<input type="submit" value="Save" class="btn btn-primary">
	</div>
	@endcan
</div>