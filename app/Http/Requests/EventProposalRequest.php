<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null
            && ($user->isAdmin() || $user->org_id !== null);
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'proposed_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],
        ];

        if ($this->user()?->isAdmin()) {
            $rules['org_id'] = [
                'required',
                'integer',
                'exists:organizations,org_id',
            ];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'org_id' => 'organization',
            'proposed_date' => 'proposed date',
        ];
    }
}
