<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddBookRequest extends FormRequest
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
        'BookNameA'=>['required'],
        'Summary'=>['required'],
        'Note',
        'IsSeries'=>['required','in:0,1'],
        'SeriesID'=>['exists:series,id'],
        'BookLang'=>['required','in:ar,en,fr,sp'],
        'BookPic'=>['required','image','mimes:jpeg,png,jpg,gif,svg,bmp'],
        'authors'=>['required','array'],
        'authors.*.id'=>['required','exists:authors,id'],
        'authors.*.job'=>['required','in:تأليف,رسوم,تحقيق,تقديم,إشراف,إعداد,ترجمة,إخراج,تحرير,خط,حوار,تعريب,جمع وترتيب,تصنيف,جمع,صنعة,مؤتمر,وضع النشيد,مراجعة,تلاوة,رسم,تخريج الأحاديث,تصميم الزخارف,انتخاب,تدقيق,قصة وسناريو ورسوم,تلوين,المدخلات النفسية,فكرة'],
        'categories' =>['required','array'],
        'categories.*'=>['exists:categorys,id'],
        ];
    }
}
