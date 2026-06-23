<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ],

        [

            'name.required' => 'Ugomba kuba ufite izina',
            'name.string' => 'Izina rigomba kuba riri mu nyuguti',
            'name.max' => 'Izina rigomba kuba riri munsi y\'inyuguti 255',
            'email.required' => 'Ugomba kuba ufite email',
            'email.string' => 'Email igomba kuba iri mu nyuguti',
            'email.lowercase' => 'Email igomba kuba mu nyuguti nto',
            'email.email' => 'Email igomba kuba ifite isura nyayo',
            'email.max' => 'Email igomba kuba riri munsi y\'inyuguti 255',
            'email.unique' => 'Email irakoreshwa n\'undi muntu',
            'password.required' => 'Ugomba kuba ufite ijambo ry\'ibanga',
            'password.confirmed' => 'Ijambo ry\'ibanga ntirihura',
            'password.confirmation' => 'Ijambo ry\'ibanga ntirihura',
            'password.string' => 'Ijambo ry\'ibanga rigomba kuba riri mu nyuguti',
            'password.min' => 'Ijambo ry\'ibanga rigomba kuba riri hejuru y\'inyuguti 8',


        ]

    );

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
