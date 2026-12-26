<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'org_id' => ['required', 'integer', 'exists:organizations,org_id'],
            'title' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'proposed_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return ['org_id' => 'organization', 'proposed_date' => 'proposed date'];
    }
}
