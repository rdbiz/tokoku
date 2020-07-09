<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Model\Product;
use App\Model\Category;
use App\Model\ProductImage;
use App\Model\Attribute;
use App\Http\Requests\ProductImageRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->data['status'] = Product::status();
        //menambakan type pada array data dan meletakkan pada function construct untuk ditampilkan pada inputan type dan akan otomatis dijalankan pada saat instansiasi objek
        $this->data['types'] = Product::types();
    }

    public function index()
    {
        $this->data['products'] = Product::orderBy('name','asc')->paginate(10);
        return view('admin.product.index',$this->data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::orderBy('name','asc')->get();
        $configurableAttributes = $this->getConfigurableAttributes();
        $this->data['productID'] = 0;
        $this->data['categories'] = $categories;
        $this->data['product'] = null;
        $this->data['category_ids'] = [];
        $this->data['configurableAttributes'] = $configurableAttributes;
        return view('admin.product.form',$this->data);
    }

    private function getConfigurableAttributes()
    {
        return Attribute::where('is_configurable',true)->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        dd($request);
        // $request = $request->toArray();
        // $request['user_id'] = 1;
        // dump($request);
        // die();
        $request = $request->except('_token');
        //dd($request);
        $data = [];
        $data['user_id'] = Auth::user()->id;
        $data['name'] = $request['name'];
        $data['sku'] = $request['sku'];
        $data['name'] = $request['name'];
        $data['price'] = $request['price'];
        //$data['weight'] = $request['weight'];
        //$data['height'] = $request['height'];
        //$data['length'] = $request['length'];
        $data['short_description'] = $request['short_description'];
        $data['description'] = $request['description'];
        $data['status'] = $request['status'];

        $data2 = [];
        //$data2['slug'] = Str::slug($request['name']);
        $data2['category_id'] = $request['category_ids'];
        //$request['user_id'] =  Auth::user()->id;
        // $request['category_id'] = $request['category_ids'];
        //dd($data);
        $product = Product::create($data);
        $product->category()->sync($data2);
        //die();
        

        return redirect()->route('products.index')->with('pesan',"Berhasil"); 
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $this->data['categories'] = Category::orderBy('name','asc')->get();
        $data = Product::findOrFail($id);
         $this->data['productID'] = $data->id;
        $this->data['product'] = $data;
        //dd($data);
        $this->data['category'] = $data->category()->where('product_id',$id)->first();
        // $this->data['category1'] = $data->category()->where('product_id',$id)->get();
        // $this->data['category2'] = $data->category()->where('product_id',$id)->first();
        // dump($this->data['product']);
        //dump($this->data['category']);
        // dump($this->data['category1']);
        // dump($this->data['category2']);
        // dd($this->data['category']['id']);
        return view('admin.product.form',$this->data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, $id)
    {
        $request = $request->except('_token');
        //dd($request);
        $data = [];
        $data['user_id'] = Auth::user()->id;
        $data['name'] = $request['name'];
        $data['sku'] = $request['sku'];
        $data['name'] = $request['name'];
        $data['price'] = (double) $request['price'];

        $data2 = [];
        $data2['category_id'] = (int) $request['category_ids'];
        // dump($data2);
        // die();
        //$product = Product::where('id',$id)->update($data);
        //$product->category()->sync($data2);

        $product = Product::findOrFail($id);
        $product->update($data);
        $product->category()->sync($data2);

        return redirect()->route('products.index')->with('pesan',"Berhasil");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('pesan',"Berhasil");
    }

    public function image($id)
    {
        //dd($id);
        //dump($id);
        if ($id == "0") {
            return redirect("/admin/products/create");
        }
        $data = Product::findOrFail($id);
        $this->data['productID'] = $data->id;
        $this->data['product'] = $data->productImage;
        // dump($this->data['product']);
        // die();
        return view('admin.product.image',$this->data);
    }

    public function addImage($id)
    {
        // if ($id == "0") {
        //     return redirect("/admin/products/create");
        // }
        //$data = Product::findOrFail($id);
        $data = DB::table('products')->where('id',$id)->select('id')->first();
        $this->data['productID'] = $data->id;
       // $this->data['product'] = $data;
        return view('admin.product.image_form',$this->data);
    }

    public function uploadImage(ProductImageRequest $request, $id)
    {
        //dd($request->path);
        //$request = $request->except('_token');
        //dd($request['path']);
        if($request->hasFile('path'))
        {
            $extFile = $request->path->getClientOriginalExtension();
            $namaFile = "product".time().".".$extFile;
            $request->path->storeAs('/public/product',$namaFile); 
        }
        else
        {
            $namaFile = "";
        }
        $data['path'] = $namaFile;
        $product = Product::findOrFail($id);
        $product->productImage()->create($data);
        return "berhasil";
        //dump($request);
        die();
    }

    public function imageDelete($id)
    {
        $productImage = ProductImage::findOrFail($id);
        $path = "storage/product/".$productImage->path;
        //dump($path);
        if(file_exists($path))
        {
            unlink($path);
        }
        //die();
        $productImage->delete();
        return redirect('/admin/products/'.$productImage->product_id.'/image')->with('pesan',"hapus berhasil");
    }
}
