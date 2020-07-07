<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AttributesRequest;
use App\Model\Attribute;

class AttributeController extends Controller
{
    public function __construct()
    {
    	$this->data['type'] = Attribute::types();
    	$this->data['validation'] = Attribute::validation();
    	$this->data['booleanOptions'] = Attribute::booleanOptions();
    }

    public function index()
    {
    	$this->data['attributes'] = Attribute::orderBy('name','asc')->paginate(10);
    	//dd($this->data);
    	return view('admin.attribute.index',$this->data);
    }

    public function create()
    {
    	return view('admin.attribute.form',$this->data);
    }

    public function store(AttributesRequest $request)
    {
    	$request = $request->except('_token');
    	$request['is_required'] = (bool) $request['is_required'];
    	$request['is_unique'] = (bool) $request['is_unique'];
    	$request['is_configurable'] = (bool) $request['is_configurable'];
    	$request['is_filterable'] = (bool) $request['is_filterable'];

    	Attribute::create($request);

    	return redirect('/admin/attributes')->with('pesan','Data baru ditambahkan');
    }

    public function edit($id)
    {
    	$this->data['attribute'] = Attribute::findOrFail($id);
    	return view('admin.attribute.form',$this->data);
    }

    public function update(AttributesRequest $request, $id)
    {
    	 // dd($request);

    	//dd($request->except('_token'));
    	$request = $request->except('_token');
    	$request['is_required'] = (bool) $request['is_required'];
    	$request['is_unique'] = (bool) $request['is_unique'];
    	$request['is_configurable'] = (bool) $request['is_configurable'];
    	$request['is_filterable'] = (bool) $request['is_filterable'];


    	// $validateData = $request->validate([
    	// 	'code'=>'required|unique:attributes,code,'.$this->get('id'),
    	// 	'name'=>'required|unique:attributes,name,'.$this->get('id'),
    	// 	'type'=>'required',
    	// 	'is_required'=>'',
    	// 	'is_unique'=>'',
    	// 	'is_configurable'=>'',
    	// 	'is_filterable'=>'',
    	// ]);
    	unset($request['code']);
    	unset($request['type']);

    	$attribute = Attribute::findOrFail($id);
    	$attribute->update($request);

    	return redirect('/admin/attributes')->with('pesan',"Attribut $attribute->name berhasil di update");
    }

    public function destroy($id)
    {
    	$attribute = Attribute::findOrFail($id);
    	$attribute->delete();
    	return redirect('/admin/attributes')->with('pesan',"Attribut $attribute->name telah di hapus");
    }
}
