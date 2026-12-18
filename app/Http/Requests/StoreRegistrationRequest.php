<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $raw = (string) $this->input('telephone');
        $digits = preg_replace('/\D+/', '', $raw);

        if (strlen($digits) === 10) {
            $phone = '+225' . $digits;
        } elseif (strlen($digits) === 13 && str_starts_with($digits, '225')) {
            $phone = '+' . $digits;
        } elseif (strlen($digits) === 15 && str_starts_with($digits, '00225')) {
            $phone = '+' . substr($digits, 2);
        } else {
            $phone = $raw;
        }

        $this->merge([
            'nom' => mb_strtoupper(trim((string) $this->input('nom'))),
            'prenom' => trim((string) $this->input('prenom')),
            'maladie_allergie' => trim((string) $this->input('maladie_allergie')),
            'telephone' => $phone,
        ]);
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'date_naissance' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'telephone' => ['required', 'regex:/^\+225\d{10}$/'],
            'doyenne_id' => ['required', Rule::exists('doyennes', 'id')],
            'paroisse_id' => [
                'required',
                Rule::exists('paroisses', 'id')->where('doyenne_id', $this->input('doyenne_id')),
            ],
            'maladie_allergie' => ['required', 'string', 'max:255'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'payment_method' => ['required', Rule::in(array_keys(config('jdj.payment_methods')))],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Ce champ est obligatoire.',
            'max' => 'Texte trop long.',
            'date_naissance.date' => 'Date de naissance invalide.',
            'date_naissance.before' => 'La date de naissance doit être dans le passé.',
            'date_naissance.after' => 'Date de naissance invalide.',
            'telephone.regex' => 'Numéro invalide. Exemple : +225 07 00 00 00 00',
            'doyenne_id.exists' => 'Doyenné invalide.',
            'paroisse_id.exists' => 'Cette paroisse ne correspond pas au doyenné choisi.',
            'photo.required' => 'Merci d\'ajouter votre photo pour la carte.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'Formats acceptés : JPG, PNG ou WEBP.',
            'photo.max' => 'La photo est trop lourde (5 Mo maximum).',
            'payment_method.in' => 'Moyen de paiement invalide.',
        ];
    }
}