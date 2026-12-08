<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom'          => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email:rfc', 'max:150'],
            'telephone'    => ['required', 'regex:/^[0-9+\s().-]{6,30}$/'],
            'hotel_id'     => ['nullable', 'integer', Rule::exists('hotels', 'id')],
            'date_arrivee' => ['required', 'date', 'after_or_equal:today'],
            'date_depart'  => ['required', 'date', 'after:date_arrivee'],
            'nb_personnes' => ['required', 'integer', 'min:1', 'max:20'],
            'message'      => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'               => 'Le nom est obligatoire.',
            'email.required'             => 'L\'email est obligatoire.',
            'email.email'                => 'Adresse email invalide.',
            'telephone.required'         => 'Le téléphone est obligatoire.',
            'telephone.regex'            => 'Numéro de téléphone invalide.',
            'hotel_id.exists'            => 'Hôtel inconnu.',
            'date_arrivee.required'      => 'La date d\'arrivée est obligatoire.',
            'date_arrivee.after_or_equal'=> 'La date d\'arrivée ne peut pas être dans le passé.',
            'date_depart.required'       => 'La date de départ est obligatoire.',
            'date_depart.after'          => 'La date de départ doit être après la date d\'arrivée.',
            'nb_personnes.required'      => 'Le nombre de personnes est obligatoire.',
            'nb_personnes.min'           => 'Au moins 1 personne.',
            'nb_personnes.max'           => 'Maximum 20 personnes.',
        ];
    }
}
