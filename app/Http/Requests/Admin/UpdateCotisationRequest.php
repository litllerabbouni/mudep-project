<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCotisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_id'          => 'required|exists:members,id',
            'annee'              => 'required|integer|min:2000|max:2100',
            'montant'            => 'required|numeric|min:0',
            'date_paiement'      => 'required|date',
            'statut'             => 'nullable|in:en_attente,valide,rejete',
            'commentaire_rejet'  => 'nullable|string|max:1000',
        ];
    }
}
