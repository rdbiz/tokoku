<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttributeOptionRequest extends FormRequest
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
        $id = (int) $this->get('id');
        $attributeId = (int) $this->get('attribute_id');

        if($this->method() == 'PATCH')
        {
            $name = 'required|unique:attribute_options,name,'.$id.',id,attribute_id,'.$attributeId;
        }
        else
        {
            $name = 'required|unique:attribute_options,name,attribute_id,'.$attributeId;
        }

        return [
            'name'=>$name,
        ];
    }
}
