<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\LogAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;


class FileAccessController extends Controller
{
    // Redirige vers Azure AD
    public function redirectToProvider()
    {
        return Socialite::driver('microsoft')
            ->redirect();
    }

    // Callback Azure AD → login ou création utilisateur local
    public function handleProviderCallback()
    {
        $microsoftUser = Socialite::driver('microsoft')->user();

        $user = \App\Models\User::updateOrCreate(
            ['email' => $microsoftUser->getEmail()],
            [
                'name' => $microsoftUser->getName(),
                'password' => bcrypt(Str::random(16)), // Pas utile mais champ requis
            ]
        );

        Auth::login($user);

        return redirect(session('url.intended', '/'));
    }

    // Affichage du document après QR (form send)
    public function show(Document $document)
    {
        $user = Auth::user();
        return view('file.send', [
            'document' => $document,
            'user' => $user,
        ]);
    }

    // Envoi du mail avec le lien SharePoint
    public function send(Request $request, Document $document)
    {
        $user = Auth::user();

        // Envoie mail à l'utilisateur authentifié Azure AD
        Mail::to($user->email)->send(new \App\Mail\SharepointLink($user, $document));

        // Log accès
        LogAccess::create([
            'document_id' => $document->id,
            'email' => $user->email,
            'name' => $user->name,
            'ip_address' => $request->ip(),
            'sent_at' => now(),
        ]);

        return back()->with('success', "Un email contenant le lien SharePoint a été envoyé à {$user->email}.");
    }
}
