<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Model\Product;
use App\Model\ProductAttributeValue;
use App\Model\Category;
use App\Model\AttributeOption;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->data['categories'] = Category::parentCategories()->orderBy('name','asc')->get();

        $this->data['minPrice'] = Product::min('price');
        $this->data['maxPrice'] = Product::max('price');
        $this->data['colors'] = AttributeOption::whereHas('attribute',function($query){
            $query->where('code','color')->where('is_filterable',1);
        })->orderBy('name','asc')->get();
        $this->data['sizes'] = AttributeOption::whereHas('attribute',function($query){
            $query->where('code','size')->where('is_filterable',1);
        })->orderBy('name','asc')->get();

        $this->data['sorts'] = [
            url('/product')=>'Default',
            url('/product?sort=price-asc')=>'Price - Low to High',
            url('/product?sort=price-desc')=>'Price - High to Low',
            url('/product?sort=created_at-desc')=>'Newest to Oldest',
            url('/product?sort=created_at-asc')=>'Oldest to Newest'
        ];

        $this->data['selectedSort'] = url('/product');
    }

    public function index(Request $request)
    {
        $products = Product::active();
        
        $products = $this->searchProducts($products, $request);

        // $lowPrice = null;
        // $highPrice = null;
        $products = $this->filterProductsByPriceRange($products, $request);
        $products = $this->filterProductsByAttribute($products, $request);
        $products = $this->sortProducts($products, $request);

        $this->data['products'] = $products->paginate(9);

        return $this->load_theme('products.index',$this->data);
    }

    private function searchProducts($products, $request)
    {
        if(!empty($request->q))
        {
            $q = str_replace('-',' ',Str::slug($request->q));
            $products = $products->whereRaw('MATCH(name, slug, short_description, description) AGAINST (? IN NATURAL LANGUAGE MODE)',[$q]);

            $this->data['q'] = $q;
        }

        if($request->get('category'))
        {
            $category = Category::where('slug',$request->get('category'))->firstOrFail();
            $childIds = Category::childIds($category->id);
            //dd($childIds);
            $categoryIds = array_merge([$category->id],$childIds);
            // $products = $products->whereHas('category',function($query) use($category){
            //     $query->where('category_id',$category->id);
            $products = $products->whereHas('category',function($query) use($categoryIds)
            {
                $query->whereIn('categories.id',$categoryIds);
            });
        }

        return $products;
    }

    private function filterProductsByPriceRange($products, $request)
    {
        if($request->get('price'))
        {
            $prices = explode('-',$request->get('price'));

            $lowPrice = !empty($prices[0]) ? (float)$prices[0] : $this->data['minPrice'];
            $highPrice = !empty($prices[1]) ? (float)$prices[1] : $this->data['maxPrice'];

            if($lowPrice && $highPrice)
            {
                $products = $products->where('price','>=',$lowPrice)
                            ->where('price','<=',$highPrice)
                            ->orWhereHas('variants',function($query) use($lowPrice,$highPrice)
                            {
                                $query->where('price','>=',$lowPrice)
                                ->where('price','<=',$highPrice);
                            });


                $this->data['minPrice'] = $lowPrice;
                $this->data['highPrice'] = $highPrice;
            }
        }

        return $products;
    }

    private function filterProductsByAttribute($products,$request)
    {
        if($request->get('option'))
        {
            $attributeOption = AttributeOption::where('id',$request->get('option'))->first();
            $products = $products->whereHas('ProductAttributeValues',function($query) use($attributeOption){
                $query->where('attribute_id',$attributeOption->attribute_id)
                ->where('text_value',$attributeOption->name);
            });
        }

        return $products;
    }

    private function sortProducts($products, $request)
    {
        if ($sort = preg_replace('/\s+/','',$request->get('sort'))) 
        {
            $availableSorts = ['price','created_at'];
            $availableOrder = ['asc','desc'];
            $sortAndOrder = explode('-',$sort);

            $sortBy = strtolower($sortAndOrder[0]);
            $orderBy = strtolower($sortAndOrder[1]);

            if(in_array($sortBy, $availableSorts) && in_array($orderBy, $availableOrder))
            {
                $products = $products->orderBy($sortBy,$orderBy);
            }

            $this->data['selectedSort'] = url('/product?sort='.$sort);
        }

        return $products;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $product = Product::active()->where('slug',$slug)->first();
        if(!$product)
        {
            return redirect('/product');
        }

        if($product->type == "configurable")
        {
           $this->data['colors'] = ProductAttributeValue::getAttributeOptions($product, 'color')->pluck('text_value', 'text_value');
            $this->data['sizes'] = ProductAttributeValue::getAttributeOptions($product, 'size')->pluck('text_value', 'text_value');
        }

        $this->data['product'] = $product;
        //dd($this->data);
        return $this->load_theme('products.show',$this->data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
