<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ISBN' => 'sometimes|required|string|unique:books,ISBN,' . $this->book->id . '|max:20',
            'title' => 'sometimes|required|string|min:3|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'mortgage' => 'sometimes|required|numeric|min:0',
            'category_id' => 'sometimes|required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'ISBN.required' => 'رقم ISBN مطلوب',
            'ISBN.unique' => 'رقم ISBN موجود بالفعل',
            'ISBN.string' => 'رقم ISBN يجب أن يكون نصاً',
            'title.required' => 'عنوان الكتاب مطلوب',
            'title.min' => 'عنوان الكتاب يجب أن يكون 3 أحرف على الأقل',
            'price.required' => 'السعر مطلوب',
            'price.numeric' => 'السعر يجب أن يكون رقماً',
            'price.min' => 'السعر يجب أن يكون أكبر من 0',
            'mortgage.required' => 'الرهن مطلوب',
            'mortgage.numeric' => 'الرهن يجب أن يكون رقماً',
            'mortgage.min' => 'الرهن يجب أن يكون أكبر من 0',
            'category_id.required' => 'فئة الكتاب مطلوبة',
            'category_id.exists' => 'فئة الكتاب غير صحيحة',
            'cover.image' => 'الصورة يجب أن تكون صورة',
            'cover.mimes' => 'صيغ الصور المسموحة: jpeg, png, jpg, gif',
            'cover.max' => 'حجم الصورة يجب أن لا يتجاوز 2 ميجابايت',
        ];
    }
}
