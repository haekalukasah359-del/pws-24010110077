<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProvinceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        // POST dan PUT wajib lengkap, PATCH boleh sebagian
        $wajib = $this->isMethod('patch') ? "Sometimes" : "required"; 
        return [
            "code"=> [$wajib, 'string', 'max:10', Rule::unique('provinces')->ignore($this->route('province'))],
            "name"=> [$wajib, 'string', 'max:100']
        ];
    }
}
