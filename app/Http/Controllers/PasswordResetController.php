<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class PasswordResetController extends Controller
{
    // Muestra el formulario para solicitar reseteo
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Envía el correo con el link de reseteo
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $token = Str::random(64);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        // Enviar correo
        Mail::send('emails.password-reset', ['token' => $token, 'email' => $request->email], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Recuperación de Contraseña - HealthNexus');
        });

        // Registrar en auditoría
        DB::table('audit_logs')->insert([
            'user_id' => null,
            'ip_address' => $request->ip(),
            'navegador' => substr($request->userAgent(), 0, 255),
            'action' => 'PASSWORD_RESET_REQUEST',
            'tipo' => 'seguridad',
            'descripcion' => 'Solicitud de recuperación para: ' . $request->email,
            'exitoso' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Te hemos enviado un correo con las instrucciones para recuperar tu contraseña.');
    }

    // Muestra el formulario para nueva contraseña
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Actualiza la contraseña
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
            'token' => 'required'
        ]);

        $resetRecord = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetRecord) {
            return back()->withErrors(['email' => 'Token inválido o expirado.']);
        }

        // Verificar si el token expiró (1 hora)
        if (now()->diffInHours($resetRecord->created_at) > 1) {
            DB::table('password_resets')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'El enlace ha expirado. Solicita uno nuevo.']);
        }

        // Actualizar contraseña
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Eliminar token usado
        DB::table('password_resets')->where('email', $request->email)->delete();

        // Registrar cambio en auditoría
        DB::table('audit_logs')->insert([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'navegador' => substr($request->userAgent(), 0, 255),
            'action' => 'PASSWORD_CHANGED',
            'tipo' => 'seguridad',
            'descripcion' => 'Contraseña cambiada vía recuperación',
            'exitoso' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/login')->with('success', '¡Contraseña actualizada! Ahora puedes iniciar sesión.');
    }
}