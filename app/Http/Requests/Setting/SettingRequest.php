<?php

namespace App\Http\Requests\Setting;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $setting = $this->route('setting');

        return [
            'value' => $this->valueRule($setting),
            'file' => $setting && $setting->type === 'file' ? 'nullable|mimes:jpg,jpeg,png,gif,pdf,ico' : 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'value.required' => 'Value harus diisi',
            'value.email' => 'Value harus berupa alamat email',
            'value.in' => 'Encryption harus tls atau ssl',
            'file.mimes' => 'File harus berupa gambar, PDF, atau ICO',
        ];
    }

    private function valueRule(mixed $setting): string
    {
        if (! $setting || $setting->type === 'file') {
            return 'nullable';
        }

        return match ($setting->key) {
            'mail_password' => 'nullable|string|max:255',
            'mail_port' => 'required|integer|min:1|max:65535',
            'mail_encryption' => 'required|in:tls,ssl',
            'app_email', 'mail_username' => 'required|email',
            'mail_host' => 'required|string|max:255',
            default => 'required',
        };
    }
}
