<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Vacancy;
use App\Models\Registrant;

class GuestController extends Controller
{
    public function index() {
        $vacancies = Vacancy::with('department')->get();
        return view('guest.home', compact('vacancies'));
    }

    public function show($id) {
        $vacancy = Vacancy::with('department')->findOrFail($id);
        return view('guest.apply', compact('vacancy'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'id_lowongan' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'dob' => 'required|date',
            'address' => 'required',
            'no_telp' => 'required',
            'university' => 'required',
            'major' => 'required',
            'ipk' => 'required|numeric',
            'path_cv' => 'required|file|mimes:pdf|max:2048'
        ]);

        if($request->hasFile('path_cv')){
            $path = $request->file('path_cv')->store('cv', 'public');
            $validated['path_cv'] = $path;
        }

        Registrant::create($validated);
    return redirect('/home')->with('success', 'Lamaran Berhasil Dikirim');
    }
}