<?php

namespace App\Http\Controllers\Web;

use App\Enums\ProfileVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended('/beranda');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $user = User::create([
                'name' => $data['name'],
                'username' => $this->uniqueUsername($data['name'], $data['email']),
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $user->profile()->create([
                'display_name' => $data['name'],
                'visibility' => ProfileVisibility::Public,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/beranda')->with('status', 'Akun berhasil dibuat. Lengkapi profilmu untuk mulai berkolaborasi.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function uniqueUsername(string $name, string $email): string
    {
        $base = Str::slug($name) ?: Str::slug(Str::before($email, '@')) ?: 'pengguna';
        $base = Str::limit($base, 24, '');
        $username = $base;
        $suffix = 2;

        while (User::where('username', $username)->exists()) {
            $username = $base.'-'.$suffix;
            $suffix++;
        }

        return $username;
    }
}
