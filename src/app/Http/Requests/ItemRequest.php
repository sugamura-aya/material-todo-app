<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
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
        return [
            'name'=>['required','string','max:20']
        ];
    }

    public function messages(){

        return [
            'name.required'=>'アイテムを入力してください',    
            'name.string'=>'アイテムを文字列で入力してください',
            'name.max'=>'アイテムを20文字以下で入力してください',
        ];
    }
}
