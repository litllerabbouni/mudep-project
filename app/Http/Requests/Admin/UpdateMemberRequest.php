<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lastname'             => 'required|string|max:255',
            'firstname'            => 'required|string|max:255',
            'gender'               => 'nullable|in:M,F',
            'birth_date'           => 'nullable|date',
            'birth_place'          => 'nullable|string|max:255',
            'father_name'          => 'nullable|string|max:255',
            'mother_name'          => 'nullable|string|max:255',
            'grandfather_full_name'=> 'nullable|string|max:255',
            'national_id_type'     => 'nullable|string|max:80|in:attestation_identite,cni,passeport,permis_conduire',
            'national_id_number'   => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('members', 'national_id_number')->ignore($this->route('member')),
            ],
            'marital_status'       => 'nullable|string|max:50',
            'profession'           => 'nullable|string|max:255',
            'phone'                => 'required|string|max:50',
            'phone_secondary'      => 'nullable|string|max:50',
            'email'                => 'nullable|email|max:255',
            'postal_box'           => 'nullable|string|max:255',
            'address'              => 'nullable|string',
            'country'              => 'nullable|string|max:255',
            'state'                => 'nullable|string|max:255',
            'city'                 => 'nullable|string|max:255',
            'postal_code'          => 'nullable|string|max:20',
            'residence'            => 'nullable|string|max:255',
            'neighborhood'         => 'nullable|string|max:255',
            'ville_id'             => 'required|exists:villes,id',
            'famille_id'           => 'required|exists:familles,id',
            'category_id'          => 'required|exists:member_categories,id',
            'contribution_start_year' => 'nullable|integer|min:2000|max:2100',
            'status'               => 'required|in:pending,approved,rejected,suspended',
            'rejection_reason'     => 'nullable|string',
            'photo'                => 'nullable|image|max:2048',
        ];
    }
}
