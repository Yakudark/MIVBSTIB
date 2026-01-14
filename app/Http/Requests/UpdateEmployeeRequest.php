<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required|string|max:255|unique:employees,matricule,' . $this->employee->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            // Statut interne obligatoire
            'statut_interne' => 'required|in:salarié,PM,EM,DM',

            // Champs envoyés par le formulaire
            'principal_id' => 'nullable|exists:pools,id',
            'sous_pool_id' => 'nullable|exists:pools,id',
            'pool_id' => 'nullable|exists:pools,id',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $statut = $this->statut_interne;

            // DM → seulement principal_id obligatoire
            if ($statut === 'DM') {
                if (!$this->principal_id) {
                    $validator->errors()->add('principal_id', 'Le pool principal est obligatoire pour un DM.');
                }
                if ($this->sous_pool_id) {
                    $validator->errors()->add('sous_pool_id', 'Un DM ne peut pas être assigné à un sous-pool.');
                }
                if ($this->pool_id) {
                    $validator->errors()->add('pool_id', 'Un DM ne peut pas être assigné à une section.');
                }
            }

            // EM → principal_id + sous_pool_id obligatoires
            if ($statut === 'EM') {
                if (!$this->principal_id) {
                    $validator->errors()->add('principal_id', 'Le pool principal est obligatoire pour un EM.');
                }
                if (!$this->sous_pool_id) {
                    $validator->errors()->add('sous_pool_id', 'Le sous-pool est obligatoire pour un EM.');
                }
                if ($this->pool_id) {
                    $validator->errors()->add('pool_id', 'Un EM ne peut pas être assigné à une section.');
                }
            }

            // PM / salarié → les 3 niveaux obligatoires
            if (in_array($statut, ['PM', 'salarié'])) {
                if (!$this->principal_id) {
                    $validator->errors()->add('principal_id', 'Le pool principal est obligatoire.');
                }
                if (!$this->sous_pool_id) {
                    $validator->errors()->add('sous_pool_id', 'Le sous-pool est obligatoire.');
                }
                if (!$this->pool_id) {
                    $validator->errors()->add('pool_id', 'La section est obligatoire.');
                }
            }
        });
    }
}
