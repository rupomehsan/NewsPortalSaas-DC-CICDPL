<?php

namespace Modules\Management\NewsManagement\NewsCategory\Validations;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DataStoreValidation extends FormRequest
{
    /**
     * Determine if the  is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * validateError to make this request.
     */
    public function validateError($data)
    {
        $errorPayload =  $data->getMessages();
        return response(['status' => 'validation_error', 'errors' => $errorPayload], 422);
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->validateError($validator->errors()));
        if ($this->wantsJson() || $this->ajax()) {
            throw new HttpResponseException($this->validateError($validator->errors()));
        }
        parent::failedValidation($validator);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        // An edit may send only some fields; a new row needs these
        $needed = $this->route('slug') ? 'sometimes|required|' : 'required|';

        return [
            'name' => $needed . 'string|max:100',
            'parent_id' => ['nullable', 'integer', Rule::exists('news_categories', 'id')->where('tenant_id', tenant()?->id)->whereNull('parent_id')->whereNot('slug', $this->route('slug'))],
            'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'show_in_menu' => ['nullable', Rule::in(['yes', 'no'])],
            'show_on_home' => ['nullable', Rule::in(['yes', 'no'])],
            'display_order' => 'nullable|integer|min:0|max:100000',
            'image' => 'nullable',
            'description' => 'nullable|string|max:5000',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}
