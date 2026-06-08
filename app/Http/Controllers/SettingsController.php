<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Log;
use App\Mail\EmailChangeConfirmation;
use App\Models\User;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('settings.index');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = $request->user();

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Parolă curentă incorectă.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return back()->with('success', 'Parola a fost actualizată.');
    }

    public function sendEmailChange(Request $request)
    {
        $request->validate([
            'new_email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        $user = $request->user();
        $newEmail = $request->input('new_email');

        // Create a signed temporary URL that the user will click in their email
        $url = URL::temporarySignedRoute(
            'settings.email.confirm', now()->addMinutes(60), ['user' => $user->id, 'new_email' => $newEmail]
        );

        // Send a confirmation email to the new address (guard against transport errors)
        try {
            Mail::to($newEmail)->send(new EmailChangeConfirmation($user, $url));
        } catch (\Exception $e) {
            Log::error('Email send failed for email change: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Nu am putut trimite e-mailul. Verifică configurația SMTP (MAIL_HOST/MAIL_PORT) sau folosește `MAIL_MAILER=log` pentru dezvoltare.']);
        }

        return back()->with('success', 'Am trimis un e-mail la adresa nouă. Verifică inbox-ul pentru a confirma schimbarea.');
    }

    public function confirmEmailChange(Request $request)
    {
        // Validate the signed URL
        if (!$request->hasValidSignature()) {
            return redirect()->route('settings')->withErrors(['email' => 'Link invalid sau expirat.']);
        }

        $user = User::find($request->query('user'));
        $newEmail = $request->query('new_email');

        if (!$user) {
            return redirect()->route('settings')->withErrors(['email' => 'Utilizator invalid.']);
        }

        // Double-check uniqueness
        if (User::where('email', $newEmail)->where('id', '!=', $user->id)->exists()) {
            return redirect()->route('settings')->withErrors(['email' => 'Adresa este deja folosită de alt cont.']);
        }

        $user->email = $newEmail;
        $user->email_verified_at = now();
        $user->save();

        return redirect()->route('settings')->with('success', 'Adresa de e-mail a fost actualizată.');
    }
}
