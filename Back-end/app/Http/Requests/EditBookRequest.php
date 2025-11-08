<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EditBookRequest extends FormRequest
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
            'BookNameA'=>['unique:books,BookNameA'],
            'Summary',
            'Note',
            'IsSeries'=>['in:0,1'],
            'SeriesID'=>['exists:series,id'],
            'BookLang'=>['in:ar,en,fr,sp'],
            'BookPic'=>['image','mimes:jpeg,png,jpg,gif,svg,bmp'],
            'authors'=>['array'],
            'authors.*.id'=>['exists:authors,id'],
            'authors.*.job'=>['in:تأليف,رسوم,تحقيق,تقديم,إشراف,إعداد,ترجمة,إخراج,تحرير,خط,حوار,تعريب,جمع وترتيب,تصنيف,جمع,صنعة,مؤتمر,وضع النشيد,مراجعة,تلاوة,رسم,تخريج الأحاديث,تصميم الزخارف,انتخاب,تدقيق,قصة وسناريو ورسوم,تلوين,المدخلات النفسية,فكرة'],
            'categories' =>['array'],
            'categories.*'=>['exists:categorys,id'],
            ];
    }
}
