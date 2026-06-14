<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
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

        $postId = $this->route('post');

        return [
            'user_id' => 'required|exists:users,id',

            // 2. Tell the unique rule to ignore this post ID row during the check
            'title' => [
                'required',
                'string',
                'min:3',
                Rule::unique('posts', 'title')->ignore($postId),
            ],
            'content' => 'required|min:10',
        ];
    }
}
