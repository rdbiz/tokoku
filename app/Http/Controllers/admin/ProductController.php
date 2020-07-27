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
use App\Model\AttributeOption;
use App\Model\ProductAttributeValue;
use App\Model\ProductInventory;
use App\Http\Requests\ProductImageRequest;
use App\Authorizable;

class ProductController extends Controller
{
    use Authorizable;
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

    private function generateAttributeCombinations($variantAttribute)
    {
        $results = array(array());

        foreach($variantAttribute as $property=>$property_values)
        {
            $tmp = array();

            foreach($results as $result_item)
            {
                foreach ($property_values as $property_value) {
                    $tmp[] = array_merge($result_item,array($property=>$property_value));
                }
            }
            $results = $tmp;   
        }

        return $results;
    }

    private function convertVariantNameAsName($variant)
    {
        $variantName = "";

        foreach(array_keys($variant) as $key => $code)
        {
            $attributeOptionID = $variant[$code];
            $attributeOption = AttributeOption::find($attributeOptionID);
            
            if($attributeOption)
            {
                $variantName .= '-'.$attributeOption->name;
            }
        }

        return $variantName;
    }

    private function generateProductVariant($product, $request)
    {
        //dd($data);
        $configurableAttributes = $this->getConfigurableAttributes();

        $variantAttributes = array();

        foreach ($configurableAttributes as $attribute) {
            $variantAttributes[$attribute->code] = $request[$attribute->code];
        }
        //dd($variantAttributes);

        $variants = $this->generateAttributeCombinations($variantAttributes);
        //dd($variants);
        //dd($product->id);

        if($variants)
        {
            foreach ($variants as $variant) 
            {
                $variantParams = [
                    'parent_id'=>$product->id,
                    'user_id'=>Auth::user()->id,
                    'sku'=>$product->sku.'-'.implode('-',array_values($variant)),
                    'type'=>'simple',
                    'name'=>$product->name.$this->convertVariantNameAsName($variant)
                ];
                //dd($variantParams);

                $variantParams['slug'] = Str::slug($variantParams['name']);
                //$variantParams['price'] = !empty($request['price']) ? $request['price'] : [];
                
                $newProductVariant = Product::create($variantParams);

                $categoryIds = !empty($request['category_ids']) ? $request['category_ids'] : [];
                $newProductVariant->category()->sync($categoryIds);

                $this->saveProductAttributeValues($newProductVariant, $variant);
            }
        }
    }

    private function saveProductAttributeValues($product, $variant)
    {
        foreach (array_values($variant) as $attributeOptionID) 
        {
            $attributeOption = AttributeOption::find($attributeOptionID);

            $attributeValueParams = [
                'parent_product_id'=>$product->parent_id,
                'product_id'=>$product->id,
                'attribute_id'=>$attributeOption->attribute_id,
                'text_value'=>$attributeOption->name,
            ];
        ProductAttributeValue::create($attributeValueParams);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        //dd($request);
        // $request = $request->toArray();
        // $request['user_id'] = 1;
        // dump($request);
        // die();
        $request = $request->except('_token');
        //dd($request);
        // return empty($request['category_ids']) ? 0 : $request['category_ids'];
        // die();
        $data = [];
        $data['user_id'] = Auth::user()->id;
        $data['name'] = $request['name'];
        $data['slug'] = Str::slug($request['name']);
        $data['sku'] = $request['sku'];
        $data['name'] = $request['name'];
        //$data['price'] = $request['price'];
        //$data['weight'] = $request['weight'];
        //$data['height'] = $request['height'];
        //$data['length'] = $request['length'];
        $data['short_description'] = $request['short_description'];
        $data['description'] = $request['description'];
        $data['status'] = $request['status'];
        $data['type'] = $request['type'];
        //$data['']
        //dd($data);
        $data2['category_id'] = !empty($request['category_ids']) ? $request['category_ids'] : [];
        // return empty($data2['category_id']) ? 1 : $data2['category_id'];
        // die();

        // $data2['product_id'] = !empty($request['id']) ? $request['id'] : [];
        //$data2['slug'] = Str::slug($request['name']);
        //$data2['category_id'] = $request['category_ids'];
        //$request['user_id'] =  Auth::user()->id;
        // $request['category_id'] = $request['category_ids'];
        //dd($data);
        //dd($data3);
        $product = Product::create($data);
        if(!empty($data2['category_id'])){
        $product->category()->sync($data2);
        }
        //die();
        if($data['type'] == 'configurable')
        {
            $this->generateProductVariant($product,$request);
        }

        //return redirect()->route('products.edit',['product'=>$product->id]);
         return redirect('/admin/products/'. $product->id .'/edit/'); 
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
        // $data->qty = "coba";
        // dd($data);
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
        //dd($this->data);
        return view('admin.product.form',$this->data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //dd($request);
        //$data = $request->except('_token','category_ids','qty','width');
        $request = $request->except('_token');
        //dd($request['category_ids']);
        //dd($request);
        $data = [];
        $data['user_id'] = Auth::user()->id;
        $data['name'] = $request['name'];
        $data['sku'] = $request['sku'];
        $data['name'] = $request['name'];
        $data['slug'] = Str::slug($request['name']);
        $data['price'] = !empty($request['price'])? (double) $request['price']: null;
        $data['weight'] = !empty($request['weight']) ? $request['weight'] : null;
        $data['height'] = !empty($request['height']) ? $request['height'] : null;
        $data['length'] = !empty($request['length']) ? $request['length'] : null;
        $data['width'] = !empty($request['width']) ? $request['width'] : null;
        $data['description'] = $request['description'];
        $data['short_description'] = $request['short_description'];
        $data['status'] = $request['status'];
        
        //dd($data['price']);
        $data2 = [];
        $data2['category_id'] = !empty($request['category_ids']) ? $request['category_ids'] : [];
        // dump($data2);
        // die();
        //$product = Product::where('id',$id)->update($data);
        //$product->category()->sync($data2);
        //dd($request);
        $product = Product::findOrFail($id);
        //dd($request['variants']);
        $product->update($data);
        if(!empty($data2['category_id'])){
        $product->category()->sync($data2);}

        if($product->type == 'configurable')
        {
            //dd('masuk config');
            $this->updateProductVariants($request);
        }
        else
        {
             //ProductInventory::updateOrCreate(['product_id' => $product->id], ['qty' => $request['qty']]);
            ProductInventory::updateOrCreate(['product_id' => $product->id], ['qty'=>$request['qty']]);
        }
        return redirect()->route('products.index')->with('pesan',"Berhasil");
    }

    private function updateProductVariants($request)
    {
        //dd($request);
        if($request['variants'])
        {
            foreach($request['variants'] as $productRequest)
            {
                $product = Product::find($productRequest['id']);
                //dd($productRequest);
                $dataRequest['id'] = $productRequest['id'];
                $dataRequest['sku'] = $productRequest['sku'];
                $dataRequest['name'] = $productRequest['name'];
                $dataRequest['slug'] = $productRequest['name'];
                $dataRequest['price'] = $productRequest['price'];
                $dataRequest['weight'] = $productRequest['weight'];
                //$dataRequest['status'] = $productRequest['status'];
                $product->update($dataRequest);

                $product->status = $product['status'];
                $product->save();

                 ProductInventory::updateOrCreate(['product_id' => $product->id], ['qty'=>$productRequest['qty']]);        
            }
        }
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
        // return "berhasil";
        // dump($request);
        // die();
        return redirect('/admin/products/'.$product->id.'/image')->with('pesan',"Image added");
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
