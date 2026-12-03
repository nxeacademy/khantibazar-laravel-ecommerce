<?php
namespace App\Http\Controllers;
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash; use Illuminate\Support\Facades\RateLimiter;
class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }
    public function register(Request $request) {
        $data = $request->validate(['name'=>'required|string|max:120','phone'=>'required|string|max:20|unique:users,phone','email'=>'nullable|email|max:120|unique:users,email','password'=>'required|string|min:8|confirmed','address'=>'nullable|string|max:500','district'=>'nullable|string|max:80']);
        $user = User::create(['name'=>$data['name'],'phone'=>$data['phone'],'email'=>$data['email'] ?? $data['phone'].'@khantibazar.local','password'=>Hash::make($data['password']),'address'=>$data['address'] ?? null,'district'=>$data['district'] ?? null]);
        Auth::login($user); $request->session()->regenerate();
        return redirect()->route('account.index')->with('success','Welcome to Khantibazar!');
    }
    public function login(Request $request) {
        $data = $request->validate(['phone'=>'required|string|max:20','password'=>'required|string']);
        $key = 'login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) return back()->withErrors(['phone'=>'Too many attempts. Try again in a minute.']);
        $user = User::where('phone', $data['phone'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) { RateLimiter::hit($key, 60); return back()->withErrors(['phone'=>'Phone or password is incorrect.'])->onlyInput('phone'); }
        RateLimiter::clear($key); Auth::login($user); $request->session()->regenerate();
        return redirect()->intended(route('account.index'));
    }
    public function logout(Request $request) { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('home'); }
}
