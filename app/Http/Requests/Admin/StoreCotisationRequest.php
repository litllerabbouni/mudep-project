<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCotisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id'      => 'required|exists:members,id',
            'montant'        => 'required|numeric|min:0',
            'date_paiement'  => 'required|date',
        ];
    }
}
