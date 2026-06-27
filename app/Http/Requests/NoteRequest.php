<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // L'autorisation fine est gérée par les Policies, mais on autorise globalement ici
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'eleve_id' => 'required|exists:eleves,id',
            'matiere_id' => 'required|exists:matieres,id',
            'valeur' => 'required|numeric|min:0|max:20',
            'type' => 'required|in:devoir,composition,examen',
            'trimestre' => 'required|in:1,2,3',
            'commentaire' => 'nullable|string|max:1000',
            'date_evaluation' => 'required|date',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'valeur.required' => 'La note est obligatoire.',
            'valeur.numeric' => 'La note doit être un nombre.',
            'valeur.min' => 'La note minimale est de 0.',
            'valeur.max' => 'La note maximale est de 20.',
            'type.required' => 'Le type d\'évaluation est obligatoire.',
            'type.in' => 'Le type doit être : devoir, composition ou examen.',
            'trimestre.required' => 'Le trimestre est obligatoire.',
            'trimestre.in' => 'Le trimestre doit être 1, 2 ou 3.',
            'date_evaluation.required' => 'La date d\'évaluation est obligatoire.',
        ];
    }
}
