<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:150',
                'regex:/^[А-ЯЁ][а-яё]+(\s+[А-ЯЁ][а-яё]+){1,2}$/u',
            ],
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Za-zА-Яа-яЁё])(?=.*\d).+$/u',
            ],
        ], [
            'full_name.regex' => 'Введите корректное ФИО кириллицей с заглавной буквы (например: Иванов Иван Иванович).',
            'email.unique' => 'Пользователь с таким email уже зарегистрирован.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'password.regex' => 'Пароль должен содержать хотя бы одну букву и одну цифру.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        $user = User::create([
            'name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'client',
        ]);

        DB::table('user_profiles')->insert([
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('order_logs')->insert([
            'user_id' => $user->id,
            'event' => 'Регистрация нового пользователя: ' . $user->email,
            'ip_address' => $request->ip(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Auth::login($user);
        

        return redirect()->route('profile')->with('success', 'Регистрация прошла успешно!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->locked_until && now()->lessThan($user->locked_until)) {
            $minutes = now()->diffInMinutes($user->locked_until) + 1;
            return back()->with('error', "Аккаунт временно заблокирован из-за неудачных попыток. Повторите через {$minutes} мин.");
        }

        if ($user && Hash::check($credentials['password'], $user->password)) {
            $user->update([
                'failed_attempts' => 0,
                'locked_until' => null,
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            DB::table('order_logs')->insert([
                'user_id' => $user->id,
                'event' => 'Успешный вход в систему: ' . $user->email,
                'ip_address' => $request->ip(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $user->role === 'admin'
                ? redirect()->route('admin.index')->with('success', 'Добро пожаловать в панель администратора!')
                : redirect()->route('profile')->with('success', 'Вы успешно вошли в аккаунт!');
        }

        if ($user) {
            $attempts = $user->failed_attempts + 1;
            $lockedUntil = $attempts >= 5 ? now()->addMinutes(5) : null;

            $user->update([
                'failed_attempts' => $attempts,
                'locked_until' => $lockedUntil,
            ]);

            $logMsg = $lockedUntil
                ? "Блокировка аккаунта (5 неудачных попыток): {$user->email}"
                : "Неудачная попытка входа ({$attempts}/5): {$user->email}";

            DB::table('order_logs')->insert([
                'user_id' => $user->id,
                'event' => $logMsg,
                'ip_address' => $request->ip(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('error', 'Неверный email или пароль.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Вы вышли из аккаунта.');
    }
}
