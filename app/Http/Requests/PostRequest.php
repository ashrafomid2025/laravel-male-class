<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title"=> "required|string|min:6",
            "body"=> "required|string|min:15",
            "image1"=> "required|image|mimes:jpg,png,jpeg,gif,svg",
            "image2"=> "required|image|mimes:jpg,png,jpeg,gif,svg"
        ];
    }

    public function messages(){
        return [
            "title.required"=> "لطفا عنوان پست را اضافه نمایید",
            "title.min"=> "عنوان پست حداقل از 6 حرف باید ساخته شده باشد",
            "body.required"=> "لطفا معلومات در مورد پست را اضافه نمایید"
        ];
    }
}
