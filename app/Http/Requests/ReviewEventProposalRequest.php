<?php

namespace App\Http\Requests;

use App\Models\EventProposal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewEventProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([EventProposal::APPROVED, EventProposal::REJECTED])],
            'remarks' => ['nullable', 'required_if:status,rejected', 'string', 'max:2000'],
        ];
    }
}
