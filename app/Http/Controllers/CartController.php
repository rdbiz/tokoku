<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Cart;
use App\Model\Product;

class CartController extends Controller
{
    // public function __construct()
    // {
    //     parent::__construct();
    // }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $items = Cart::getContent();
        //return $items;die();
        $this->data['items'] = $items;
        return $this->load_theme('carts.index',$this->data);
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
        $request = $request->except('_token');
        
        $product = Product::findOrFail($request['product_id']);

        //dd($product->type);
        $slug = $product->slug;
        //dd($request);
        $attributes = [];
        //dump($product->id);
        if($product->type == 'configurable')
        {
            $product = Product::from('products as p')
                        ->whereRaw("p.parent_id = :parent_product_id 
                        and (select pav.text_value 
                                from product_attribute_values pav 
                                join attributes a on a.id = pav.attribute_id 
                                where a.code = :size_code 
                                and pav.product_id = p.id 
                                limit 1 
                            ) = :size_value
                        and(select pav.text_value
                            from product_attribute_values pav
                            join attributes a on a.id = pav.attribute_id
                            where a.code = :color_code 
                            and pav.product_id = p.id
                            limit 1) = :color_value",
                        ['parent_product_id'=>$product->id,
                         'size_code'=>'size',
                         'size_value'=>$request['size'],
                         'color_code'=>'color',
                         'color_value'=>$request['color']
                        ])->firstOrFail();
            //dd($product->id);
            $attributes['size'] = $request['size'];
            $attributes['color'] = $request['color'];
        }
        //dd($product);

        $item = [
            'id' => md5($product->id),
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request['qty'],
            'attributes' => $attributes,
            'associatedModel' => $product,
        ];

        Cart::add($item);
        return redirect('/product/'.$slug)->with('pesan','has been added to cart');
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
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $request = $request->except('_token');

        if(isset($request['items']))
        {
            $items = $request['items'];
            foreach ($items as $cartID=>$item) 
            {
               Cart::update($cartID,[
                'quantity'=>[
                    'relative'=>false,
                    'value'=>$item['quantity']
                ],
               ]);
            }
        }

        return redirect('/carts')->with('pesan','cart has been update');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Cart::remove($id);

        return redirect('/carts');
    }
}
