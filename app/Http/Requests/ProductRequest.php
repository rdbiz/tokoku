<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if ($this->method() == 'PATCH') {
            $type = '';
            $sku = 'required'.$this->get('id');
            $name = 'required'.$this->get('id');
            $qty = '';

            if($this->get('type') == 'simple')
            {
                $qty = '';
                $price = 'required';
            }
        }
        else
        {
            $sku = 'required|unique:products,sku';
            $name = 'required|unique:products,name';
            $qty = '';
            //$category_ids = 'required';
        }
        return [
            'sku'=>$sku,
            'name'=>$name,
            'type'=>'required',
            'weight'=>'numeric',
            'qty'=>$qty,
            'price'=>'',
            'status'=>'required',
            //'category_ids'=>$category_ids,
        ];
    }
}
