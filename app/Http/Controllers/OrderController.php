<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cart;

class OrderController extends Controller
{
    public function checkout()
    {
    	if(Cart::isEmpty())
    	{
    		return redirect('/carts');
    	}

    	$items = Cart::getContent();
    	$this->data['items'] = $items;
    	$this->data['totalWeight'] = $this->getTotalWeight() / 1000;
        $this->data['provinces'] = $this->getProvinces();
        var_dump($this->data['provinces']);
        die();
    	return $this->load_theme('orders.checkout',$data);
    }

    private function getTotalWeight()
    {
    	if(Cart::isEmpty())
    	{
    		return 0;
    	}

    	$totalWeight = 0;
    	$items = Cart::getContent();
    	dump($items);
    	foreach ($items as $item) {
    		dump($item);
    	}
    	die();
    	foreach($items as $item)
    	{
    		$totalWeight = ($item->quantity * $item->associatedModel->weight);
    	}

    	return $totalWeight;
    }
}
