<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            
            // --- E-POSTA ve DNS KONTROLÜ (GÜNCELLENMİŞ HALİ) ---
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255', 
                'unique:users',
                
                // ÖZEL FONKSİYON: MANUEL DNS KONTROLÜ 🛡️
                function ($attribute, $value, $fail) {
                    // 1. @ işaretinden sonraki domaini al
                    $domain = substr(strrchr($value, "@"), 1);
                    
                    // 2. Bu domainin MX (Mail Sunucusu) kaydı var mı diye sor
                    // (checkdnsrr PHP'nin yerleşik fonksiyonudur, kütüphane gerektirmez)
                    if (!checkdnsrr($domain, 'MX')) {
                        $fail('Girdiğiniz e-posta adresi geçerli bir e-posta sunucusuna sahip değil.');
                    }
                },
            ],

            'password' => $this->passwordRules(),

            // --- SÖZLEŞME KISMI (DÜZELTİLDİ) ---
            // Eğer formunda "name='terms'" olan bir checkbox varsa bu satır kalsın.
            // Eğer yoksa bu satırı komple silebilirsin.
            // 'terms' => ['required', 'accepted'], 
            
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}