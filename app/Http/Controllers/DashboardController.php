<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil role pengguna yang sedang login
        $role = Auth::user()->role;

        // Logika "Penjaga Pintu"
        if ($role == 'admin') {
            return view('admin.dashboard'); // Arahkan ke view admin
        } 
        elseif ($role == 'kaprodi') {
            return view('kaprodi.dashboard'); // Arahkan ke view kaprodi
        } 
        elseif ($role == 'dosen_wali') {
            return view('dosen_wali.dashboard'); // Arahkan ke view dosen wali
        } 
        else {
            // Jika ada role aneh, tendang balik ke login
            Auth::logout();
            return redirect('/login')->with('error', 'Role tidak valid');
        }
    }
}