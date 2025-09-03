<?php

namespace App\Http\Requests\Employee\Employee;

use Illuminate\Foundation\Http\FormRequest;

class ValidateBasicInfoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
{
    if ($this->action === 'update') {
        $pictureRule = 'nullable|file|max:3072|mimes:jpg,jpeg,png';
        $phoneNumberRule = 'required|string|unique:employees,phone_number,' . $this->id;
        $emailRule = 'required|email|unique:users,email,' . $this->user_id;
        $password = ''; // Tidak perlu ubah password saat update kecuali ada field khusus
        $role = ''; // Tidak perlu ubah role saat update
    } else {
        $pictureRule = 'required|file|max:3072|mimes:jpg,jpeg,png';
        $phoneNumberRule = 'required|string|unique:employees,phone_number';
        $emailRule = 'required|email|unique:users,email';
        $password = 'required|confirmed|min:6';
        $role = 'required|exists:roles,id';
    }

    return [
        'picture' => $pictureRule,
        'employee_name' => 'required|string',
        'email' => $emailRule,
        'phone_number' => $phoneNumberRule,
        'employee_external_id' => 'nullable|string',
        'password' => $password,
        'designation_id' => 'required|exists:designations,id',
        'role_id' => $role,
        'address' => 'required|string',
        'user_device' => 'nullable|string',
        'project_ids' => 'nullable|array', // jika kamu kirim project_ids dari form
        'project_ids.*' => 'integer|exists:projects,id',
    ];
}

}
