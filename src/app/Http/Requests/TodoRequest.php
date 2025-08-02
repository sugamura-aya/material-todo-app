<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TodoRequest extends FormRequest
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
            /*入力欄に対するルールを記述*/
            /*inputタグのname属性がkey=>必須項目｜文字型｜20字以内*/ 
            /*'content'=>'required|string|max:20'*/

            /*下記書き方の方が、配列形式になっており、
            ・複数のルールに条件をつけたいときに便利。
            ・配列操作がしやすい。とのことで変更*/ 
            'content' => ['required', 'string', 'max:20']
        ];
    }

    public function messages()
    {
        return[
            'content.required' =>'Todoを入力してください',
            'content.string' =>'Todoを文字列で入力してください',
            'content.max' =>'Todoを20文字以下で入力してください',
        ];
    }
}
