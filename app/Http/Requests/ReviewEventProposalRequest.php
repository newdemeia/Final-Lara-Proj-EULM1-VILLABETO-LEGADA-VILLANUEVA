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
            'start_time' => ['nullable', 'required_with:end_time', 'date_format:H:i'],
            'end_time' => ['nullable', 'required_with:start_time', 'date_format:H:i', 'after:start_time'],
        ];
    }
}
