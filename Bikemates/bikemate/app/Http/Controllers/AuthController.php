<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister() { return view("auth.register"); }

    public function register(Request $request)
    {
        $data = $request->validate([
            "name" => ["required", "string", "max:100"],
            "email" => ["required", "email", "max:150", "unique:users,email"],
            "phone" => ["nullable", "regex:/^(\+?88)?01[3-9]\d{8}$/"],
            "password" => ["required", "string", "min:8", "confirmed"],
        ], ["phone.regex" => "Enter a valid Bangladeshi mobile number."]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route("dashboard")->with("ok", "Welcome to BikeMate, {$user->name}!");
    }

    public function showLogin() { return view("auth.login"); }

    public function login(Request $request)
    {
        $cred = $request->validate(["email" => ["required", "email"], "password" => ["required"]]);

        if (! Auth::attempt($cred, $request->boolean("remember"))) {
            return back()->withErrors(["email" => "Email or password is incorrect."])->onlyInput("email");
        }
        if (! Auth::user()->isActive()) {
            Auth::logout();
            return back()->withErrors(["email" => "This account has been suspended."])->onlyInput("email");
        }
        $request->session()->regenerate();
        return redirect()->intended(route("dashboard"));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("home");
    }
}
