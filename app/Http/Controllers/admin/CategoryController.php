<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Http\Requests\CategoryRequest;
use App\Model\Category;

class CategoryController extends Controller
{
    public function index()
    {
    	$this->data['categories'] = Category::orderBy('name','asc')->paginate(10);
    	// $data = Category::orderBy('name','asc')->get();
    	//dd($data);
    	return view('admin.categories.index',$this->data);
    }

    public function create()
    {
        $categories = Category::orderBy('name','asc')->get();
        //dd($categories); 
    	$this->data['categories'] =$categories->all();
        //$this->data['category'] = null;
        //$this->data['categories'] =$categories->toArray();//mengubah dalam bentuk array
        //dd($this->data);
        return view('admin.categories.form',$this->data);
    }

    public function store(CategoryRequest $request)
    {
        //dd($request->except('_token'));
    	$request = $request->except('_token');
        //$request = $request->all();
        //dd($request);
        $request['slug'] = Str::slug($request['name']);
        //dump($request);
        //die();
        //$parent_id = $request->parent_id;
        if (!array_key_exists("parent_id", $request)) 
        {
            $request['parent_id'] = null;
        }
        else
        {
            $request['parent_id'] = (int) $request['parent_id'];
        }
        Category::create($request);
        Session::flash('pesan',"Category {$request['name']} has been saved");
        return redirect()->route('categories.index');
    }

    public function edit($category)
    {
        //dd($category->all());
        //$category = Category::where('id',$category->id)->first();//(Harus pakai dependency injection model binding Category)
        $this->data['categories'] = Category::orderBy('name','asc')->get();
        $this->data['category'] = Category::findOrFail($category);
        return view('admin.categories.form',$this->data);
    }

    public function update(CategoryRequest $request, $categorie)
    {
        //dd($request->all());
        $request = $request->only('name','slug','parent_id');
        $request['slug'] = Str::slug($request['name']);

        Category::where('id',$categorie)->update($request);
        return redirect()->route('categories.index')->with('pesan',"Category {$request['name']} berhasil di update");
    }

    public function destroy($categorie)
    {
        //dd($categorie);
        $categorie = Category::findOrFail($categorie);
        //dd($categorie);
        $categorie->delete();
        return redirect()->route('categories.index')->with('pesan',"Category $categorie->name has been delete");
    }
}
