<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ville;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Hash;


class logs extends Controller
{
 public function loginAdmin(Request $request)
    {   
    $credentials = $request->validate(['email'=>'required|email','password'=>'required']);

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'Connexion',
            'description' => 'Connexion réussie pour ' . Auth::user()->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->intended('/adminView');
    }
    return back()->withErrors(['email' => 'Identifiants incorrects'])->withInput();
}

public function showloginAdmin(){
    return view('loginAdmin');
}

public function register(Request $request)
{
 $validated = $request->validate([
        'name' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'ville' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
        'roles' => 'required|array|min:1',
        'roles.*' => 'required|string|in:admin,dfc,rgs,dg,cc,user',
        'password' => 'required|confirmed|min:4',
    ]);

    $validated['password'] = Hash::make($validated['password']);
    
    User::create([
    'name' => $validated['name'],
    'prenom' => $validated['prenom'],
    'email' => $validated['email'],
    'ville' => $validated['ville'],
    'telephone' => $validated['telephone'],
    'password' => $validated['password'],
    'roles' => $validated['roles'],
]);

    return redirect()->route('allUsersView')->with('success', 'Utilisateur créé avec succès!');

}

public function showregister(){
    $villes = ville::all();
    return view('register', ['villes' => $villes]);
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    if (auth()->user()->role !== 'Admin') {
        abort(403, 'Accès interdit');
    }

    if ($user->id === auth()->id()) {
        return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    }

    $user->delete();

    return redirect()->route('allUsersView')->with('success', 'Utilisateur supprimé avec succès.');
}

public function logout(){
    ActivityLog::create([
        'user_id' => Auth::id(),
        'action' => 'Déconnexion',
        'description' => 'Déconnexion de ' . Auth::user()?->email,
        'ip_address' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);

    Auth::logout();
    return redirect('/');
}

}