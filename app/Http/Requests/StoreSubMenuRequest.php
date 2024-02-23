<?php

namespace App\Http\Requests;

use App\Enums\JenisFiturEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubMenuRequest extends FormRequest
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
        $rules = [
            "type" => "required"
        ]; 
        if ($this->type == JenisFiturEnum::PDF_VIEWER->value) {
            $rules["file"] = "required";
        } elseif ($this->type == JenisFiturEnum::SUB_MENU->value) {
            $rules["name"] = "required";
            $rules["description"] = "required";
            $rules["image"] = "required|file|mimes:png,jpg,jpeg";
        }
        return $rules;
    }
}
