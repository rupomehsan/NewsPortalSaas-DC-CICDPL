<?php

namespace Modules\Management\NewsManagement\Advertisement\Validations;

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
            'title' => $needed . 'string|max:150',
            'placement' => ['nullable', Rule::in(['header', 'home', 'sidebar', 'article', 'footer'])],
            'image' => 'nullable',
            'link' => 'nullable|url:http,https|max:255',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'display_order' => 'nullable|integer|min:0|max:100000',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}
