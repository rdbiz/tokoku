<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\OrderRequest;
use App\Model\City;
use App\Model\Order;
use App\Model\OrderItem;
use App\Model\Shipment;
use App\Model\ProductInventory;
use Kavist\RajaOngkir\Facades\RajaOngkir;
use Illuminate\Support\Facades\DB;

use Cart;

class OrderController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }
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
        $this->data['cities'] = [];
        // $this->data['cities'] = isset(\Auth::user()->province_id) ? $this->getCities(\Auth::user()->province_id) : [];
        // $this->data['user'] = \Auth::user();
        //var_dump($this->data['provinces']);
        // var_dump('jancok');
        //die();
    	return $this->load_theme('orders.checkout',$this->data);
    }

    public function cities(Request $request)
    {
        // $cities = City::where('province_id',$id)->pluck('title','city_id');
        // return json_encode($cities);
        //dd($request);
        $cities = $this->getCities($request->query('province_id'));
        return response()->json(['cities'=>$cities]);
    }

    public function shippingCost(Request $request)
    {

        $destination = $request->input('city_id');
        //dump($destination);
        return $this->getShippingCost($destination, $this->getTotalWeight());
    }

    public function setShipping(Request $request)
    {
        Cart::removeConditionsByType('shipping');

        $shippingService = $request->get('shipping_service');
        $destination = $request->get('city_id');

        $shippingOptions = $this->getShippingCost($destination, $this->getTotalWeight());

        $selectedShipping = null;
        if ($shippingOptions['results']) {
            foreach ($shippingOptions['results'] as $shippingOption) {
                if (str_replace(' ', '', $shippingOption['service']) == $shippingService) {
                    $selectedShipping = $shippingOption;
                    break;
                }
            }
        }

        $status = null;
        $message = null;
        $data = [];
        if ($selectedShipping) {
            $status = 200;
            $message = 'Success set shipping cost';

            $this->addShippingCostToCart($selectedShipping['service'], $selectedShipping['cost']);

            $data['total'] = number_format(Cart::getTotal());

        } else {
            $status = 400;
            $message = 'Failed to set shipping cost';
        } 

        $response = [
            'status' => $status,
            'message' => $message
        ];

        if ($data) {
            $response['data'] = $data;
        }

        return $response;
    }

    private function getSelectedShipping($destination, $totalWeight, $shippingService)
    {
        $shippingOptions = $this->getShippingCost($destination, $totalWeight);

        $selectedShipping = null;

        if($shippingOptions['results'])
        {
            foreach ($shippingOptions['results'] as $shippingOption) 
            {
                if(str_replace(' ', '', $shippingOption['service']) == $shippingService)
                {
                    $selectedShipping = $shippingOption;
                    break;
                }
            }
        }

        return $selectedShipping;
    }

    private function addShippingCostToCart($serviceName, $cost)
    {
        $condition = new \Darryldecode\Cart\CartCondition(array(
            'name' => $serviceName,
            'type' => 'shipping',
            'target' => 'total',
            'value' => '+'. $cost,
        ));

        \Cart::condition($condition);
    }

    private function getShippingCost($destination, $weight)
    {
        $params = [
            'origin' => env('RAJAONGKIR_ORIGIN'),
            'destination' => $destination,
            'weight' => $weight,
        ];

        $results = [];
        foreach ($this->couriers as $code => $courier) {
            $params['courier'] = $code;
            
            $response = $this->rajaOngkirRequest('cost', $params, 'POST');
            
            if (!empty($response['rajaongkir']['results'])) {
                foreach ($response['rajaongkir']['results'] as $cost) {
                    if (!empty($cost['costs'])) {
                        foreach ($cost['costs'] as $costDetail) {
                            $serviceName = strtoupper($cost['code']) .' - '. $costDetail['service'];
                            $costAmount = $costDetail['cost'][0]['value'];
                            $etd = $costDetail['cost'][0]['etd'];

                            $result = [
                                'service' => $serviceName,
                                'cost' => $costAmount,
                                'etd' => $etd,
                                'courier'=> $code,
                            ];

                            $results[] = $result;
                        }
                    }
                }
            }
        }

        $response = [
            'origin' => $params['origin'],
            'destination' => $destination,
            'weight' => $weight,
            'results' => $results,
        ];
        
        return $response;
    }

    private function getTotalWeight()
    {
    	if(Cart::isEmpty())
    	{
    		return 0;
    	}

    	$totalWeight = 0;
    	$items = Cart::getContent();
    	// dump($items);
    	// foreach ($items as $item) {
    	// 	dump($item);
    	// }
    	// die();
    	foreach($items as $item)
    	{
    		$totalWeight = ($item->quantity * $item->associatedModel->weight);
    	}

    	return $totalWeight;
    }

    public function doCheckout(Request $request)
    {
        //dd($request);
        $params = $request->except('_token');
        $order = DB::transaction(function() use ($params)
        {
            // $destination = isset($params['ship_to']) ? $params['shipping_city_id'] : $params['city_id'];
            $destination = $params['city_id'];
            $selectedShipping = $this->getSelectedShipping($destination, $this->getTotalWeight(), $params['shipping_service']);
            
            $baseTotalPrice = Cart::getSubTotal();
            // $taxAmount = Cart::getCondition('TAX 10%')->getCalculatedValue(Cart::getSubTotal());
            // $taxPercent = Cart::getCondition('TAX 10%')->getValue();
            $shippingCost = $selectedShipping['cost'];
            $discountAmount = 0;
            $discountPercent = 0;
            $grandTotal = ($baseTotalPrice + $shippingCost) - $discountAmount;

            $orderDate = date('Y-m-d H:i:s');
            //$paymentDue = (new \DateTime($orderDate))->modify('+7 day')->format('Y-m-d H:i:s');
            $paymentDue = (new \DateTime($orderDate))->modify('+1 day')->format('Y-m-d H:i:s');

            $orderParams = [
                // 'user_id'=>\Auth::user()->id,
                'code' => Order::generateCode(),
                'status' => Order::CREATED,
                'order_date' => $orderDate,
                'payment_due' => $paymentDue,
                'payment_status' => Order::UNPAID,
                'base_total_price' => $baseTotalPrice,
                // 'tax_amount' => $taxAmount,
                // 'tax_percent' => $taxPercent,
                'discount_amount' => $discountAmount,
                'discount_percent' => $discountPercent,
                'shipping_cost'=> $shippingCost,
                'grand_total' => $grandTotal,
                // 'note' => $params['note'],
                'customer_first_name' => $params['first_name'],
                'customer_last_name' => $params['last_name'],
                // 'customer_company' => $params['company'],
                'customer_address1' => $params['address1'],
                'customer_address2' => $params['address2'],
                'customer_phone' => $params['phone'],
                'customer_email' => $params['email'],
                'customer_city_id' => $params['city_id'],
                'customer_province_id' => $params['province_id'],
                'customer_postcode' => $params['postcode'],
                'shipping_courier' => $selectedShipping['courier'],
                'shipping_service_name' => $selectedShipping['service'],
            ];

            //print_r($orderParams);die();
            $order = Order::create($orderParams);
            $cartItems = Cart::getContent();

            $this->generatePaymentToken($order);

            if($order && $cartItems)
            {
                foreach($cartItems as $item)
                {
                    $itemTaxAmount = 0;
                    $itemTaxPercent = 0;
                    $itemDiscountAmount = 0;
                    $itemDiscountPercent = 0;
                    $itemBaseTotal = $item->quantity * $item->price;
                    $itemSubTotal = $itemBaseTotal + $itemTaxAmount - $itemDiscountAmount;

                    $product = isset($item->associatedModel->parent) ? $item->associatedModel->parent : $item->associatedModel;

                    $orderItemParams = [
                        'order_id' => $order->id,
                        'product_id' => $item->associatedModel->id,
                        'qty' => $item->quantity,
                        'base_price' => $item->price,
                        'base_total' => $itemBaseTotal,
                        'tax_amount' => $itemTaxAmount,
                        'tax_percent' => $itemTaxPercent,
                        'discount_amount' => $itemDiscountAmount,
                        'discount_percent' => $itemDiscountPercent,
                        'sub_total' => $itemSubTotal,
                        'sku' => $item->associatedModel->sku,
                        'type' => $product->type,
                        'name' => $item->name,
                        'weight' => $item->associatedModel->weight,
                        'attributes' => json_encode($item->attributes),
                    ];

                    //print_r($orderItemParams); die();

                    $orderItem = OrderItem::create($orderItemParams);
                    //print_r($orderItem);die();

                    if($orderItem)
                    {
                        ProductInventory::reduceStock($orderItem->product_id, $orderItem->qty);
                    }
                }
            }

            $shippingFirstName = isset($params['ship_to']) ? $params['shipping_first_name'] : $params['first_name'];
            $shippingLastName = isset($params['ship_to']) ? $params['shipping_last_name'] : $params['last_name'];
            //$shippingCompany = isset($params['ship_to']) ? $params['shipping_company'] :$params['company'];
            $shippingAddress1 = isset($params['ship_to']) ? $params['shipping_address1'] : $params['address1'];
            $shippingAddress2 = isset($params['ship_to']) ? $params['shipping_address2'] : $params['address2'];
            $shippingPhone = isset($params['ship_to']) ? $params['shipping_phone'] : $params['phone'];
            $shippingEmail = isset($params['ship_to']) ? $params['shipping_email'] : $params['email'];
            $shippingCityId = isset($params['ship_to']) ? $params['shipping_city_id'] : $params['city_id'];
            $shippingProvinceId = isset($params['ship_to']) ? $params['shipping_province_id'] : $params['province_id'];
            $shippingPostcode = isset($params['ship_to']) ? $params['shipping_postcode'] : $params['postcode'];

            $shipmentParams = [
                //'user_id' => \Auth::user()->id,
                'order_id' => $order->id,
                'status' => Shipment::PENDING,
                'total_qty' => \Cart::getTotalQuantity(),
                'total_weight' => $this->getTotalWeight(),
                'first_name' => $shippingFirstName,
                'last_name' => $shippingLastName,
                'address1' => $shippingAddress1,
                'address2' => $shippingAddress2,
                'phone' => $shippingPhone,
                'email' => $shippingEmail,
                'city_id' => $shippingCityId,
                'province_id' => $shippingProvinceId,
                'postcode' => $shippingPostcode,
            ];
            //print_r($shipmentParams);die();
            Shipment::create($shipmentParams);

            return $order;
            //dd($order->all());
        });
        
        if($order)
        {
            Cart::clear();
            $this->sendEmailOrderReceived($order);
            return redirect('/orders/received/'.$order->id)->with('pesan','Thank you, Your order has been received');
        }

        return redirect('/orders/checkout');
    }

    private function sendEmailOrderReceived($order)
    {
        //dd($order->customer_email);
        $user = $order->customer_email;
        // dd($user);
        // $message = new \App\Mail\OrderReceived($order);
        // \Mail::to($order->customer_email)->send($message);

        \App\Jobs\SendMailOrderReceived::dispatch($order, $user);
    }

    private function generatePaymentToken($order)
    {
        $this->initPaymentGateway();
        $customerDetails = [
            'first_name'=>$order->customer_first_name,
            'last_name'=>$order->customer_last_name,
            'email'=>$order->customer_email,
            'phone'=>$order->customer_phone,
        ];

        $params = [
            'enable_payments'=>\App\Model\Payment::PAYMENT_CHANNELS,
            'transaction_details'=>[
                'order_id'=>$order->code,
                'gross_amount'=>$order->grand_total,
            ],
            'customer_details'=>$customerDetails,
            'expiry'=>[
                'start_time'=>date('Y-m-d H:i:s T'),
                'unit'=>\App\Model\Payment::EXPIRY_UNIT,
                'duration'=>\App\Model\Payment::EXPIRY_DURATION,
            ],
        ];

        $snap = \Midtrans\Snap::createTransaction($params);
        // dd($snap);die();
        if ($snap->token) 
        {
            $order->payment_token = $snap->token;
            $order->payment_url = $snap->redirect_url;
            $order->save();
        }
    }

    public function received($orderId)
    {
        //$this->data['order'] = Order::where('id',$orderId)->where('user_id',Auth::user()->id)->firstOrFail();
        $this->data['order'] = Order::where('id',$orderId)->firstOrFail();
        
        // $this->sendEmailOrderReceived($this->data['order']);
        return $this->load_theme('/orders/received',$this->data);
    }
}
