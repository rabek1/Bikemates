<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit() { return view("profile"); }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            "name" => ["required", "string", "max:100"],
            "email" => ["required", "email", "max:150", Rule::unique("users")->ignore($user->id)],
            "phone" => ["nullable", "regex:/^(\+?88)?01[3-9]\d{8}$/"],
            "password" => ["nullable", "string", "min:8", "confirmed"],
        ], ["phone.regex" => "Enter a valid Bangladeshi mobile number."]);

        if (empty($data["password"])) unset($data["password"]);
        $user->update($data);
        return back()->with("ok", "Profile updated.");
    }
}
