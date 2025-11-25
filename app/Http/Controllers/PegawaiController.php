<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function create() : View
    {
        return view('create');
    }
    public function store(Request $request) : RedirectResponse
    {
        Pegawai::create($request->all());
        return redirect('/selamat');
    }
    public function index() : View
    {
        # code...
    }
}
