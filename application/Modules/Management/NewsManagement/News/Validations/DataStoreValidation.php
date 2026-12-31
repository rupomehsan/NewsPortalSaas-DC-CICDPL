<?php

namespace Modules\Management\NewsManagement\News\Validations;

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
            'title' => $needed . 'string|max:250',
            'kicker' => 'nullable|string|max:150',
            'news_category_id' => ['nullable', 'integer', Rule::exists('news_categories', 'id')->where('tenant_id', tenant()?->id)],
            'reporter_id' => ['nullable', 'integer', Rule::exists('reporters', 'id')->where('tenant_id', tenant()?->id)],
            'news_status' => ['nullable', Rule::in(['draft', 'review', 'published'])],
            'published_at' => 'nullable|date',
            'location' => 'nullable|string|max:150',
            'source' => 'nullable|string|max:150',
            'cover_image' => 'nullable',
            'image_caption' => 'nullable|string|max:250',
            'gallery' => 'nullable',
            'video_link' => 'nullable|url:http,https|max:255',
            'is_lead' => ['nullable', Rule::in(['yes', 'no'])],
            'is_breaking' => ['nullable', Rule::in(['yes', 'no'])],
            'is_featured' => ['nullable', Rule::in(['yes', 'no'])],
            'allow_comments' => ['nullable', Rule::in(['yes', 'no'])],
            'tags' => 'nullable|string|max:500',
            'short_description' => 'nullable|string|max:5000',
            'description' => 'nullable|string|max:500000',
            'meta_title' => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:300',
            'status' => ['sometimes', Rule::in(['active', 'inactive'])],
        ];
    }
}
