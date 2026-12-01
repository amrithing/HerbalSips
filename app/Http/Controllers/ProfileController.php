<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class ProfileController extends Controller {
    public function show() { return view('profile', ['orders' => auth()->user()->orders()->with('items.product')->latest()->get()]); }
    public function update(Request $r) { auth()->user()->update($r->validate(['name' => 'required', 'phone' => 'nullable', 'address' => 'nullable'])); return back()->with('ok', 'Profile updated.'); }
}
