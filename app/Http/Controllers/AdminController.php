<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vacancy;
use App\Models\Department;
use App\Models\Registrant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // --- 1. CRUD LOWONGAN (READ & CREATE) ---
    public function indexVacancy() {
        $vacancies = Vacancy::with('department')->get();
        $departments = Department::all();
        // View ini menampilkan Tabel + Form Tambah
        return view('admin.vacancy.index', compact('vacancies', 'departments'));
    }

    public function storeVacancy(Request $request) {
        $request->validate([
            'dept_id' => 'required', 'posisi' => 'required',
            'quota' => 'required|integer', 'deskripsi' => 'required'
        ]);
        
        Vacancy::create([
            'dept_id' => $request->dept_id,
            'posisi' => $request->posisi,
            'quota' => $request->quota,
            'deskripsi' => $request->deskripsi,
            'user_create' => Auth::user()->name
        ]);
        return back()->with('success', 'Lowongan berhasil ditambahkan');
    }

    // --- 1. CRUD LOWONGAN (EDIT & UPDATE) ---
    public function editVacancy($id) {
        $vacancy = Vacancy::findOrFail($id);
        $departments = Department::all();
        return view('admin.vacancy.edit', compact('vacancy', 'departments'));
    }

    public function updateVacancy(Request $request, $id) {
        $vacancy = Vacancy::findOrFail($id);
        $vacancy->update([
            'dept_id' => $request->dept_id,
            'posisi' => $request->posisi,
            'quota' => $request->quota,
            'deskripsi' => $request->deskripsi,
            'user_update' => Auth::user()->name
        ]);
        return redirect()->route('admin.vacancies')->with('success', 'Lowongan diperbarui');
    }

    // --- 1. CRUD LOWONGAN (DELETE) ---
    public function destroyVacancy($id) {
        Vacancy::destroy($id);
        return back()->with('success', 'Lowongan dihapus');
    }

    // --- 2. APPROVAL / SELEKSI ---
    public function indexRegistrants() {
        // Ambil yang statusnya Pending (P)
        $registrants = Registrant::with('vacancy')->where('status', 'P')->get();
        return view('admin.approval', compact('registrants'));
    }

    public function updateStatus(Request $request, $id) {
        // Admin memilih Approve (A) atau Reject (R)
        $reg = Registrant::findOrFail($id);
        $reg->update(['status' => $request->status]);
        return back()->with('success', 'Status pelamar diperbarui');
    }

    // --- 3. REPORT ---
    public function report() {
    // 1. Logika Report Per Departemen
    $reportDept = Department::withCount([
        // Menghitung Total Kuota dari semua Lowongan di Departemen tersebut
        'vacancies as total_quota' => function($q) { $q->select(DB::raw('SUM(quota)')); }
    ])->get()->map(function($dept) {
        
        // Menghitung Pendaftar Diterima (Status 'A')
        $accepted = DB::table('registrants')
            ->join('vacancies', 'registrants.id_lowongan', '=', 'vacancies.id')
            ->where('vacancies.dept_id', $dept->id)->where('registrants.status', 'A')->count();
        
        // Menghitung Pendaftar Ditolak (Status 'R')
        $rejected = DB::table('registrants')
            ->join('vacancies', 'registrants.id_lowongan', '=', 'vacancies.id')
            ->where('vacancies.dept_id', $dept->id)->where('registrants.status', 'R')->count();
        
        $quota = $dept->total_quota ?? 0;
        
        return [
            'name' => $dept->name,
            'quota' => $quota,
            'accepted' => $accepted,
            'rejected' => $rejected,
            // Rumus: Sisa Kuota = Total Kuota - Diterima
            'sisa' => $quota - $accepted 
        ];
    });

    $reportDept = collect($reportDept); // Convert ke Collection agar bisa diolah di View

    // 2. Logika Report Status Pendaftar
    $statusSummary = [
        'accepted' => Registrant::where('status', 'A')->count(),
        'rejected' => Registrant::where('status', 'R')->count(),
        'total' => Registrant::whereIn('status', ['A', 'R'])->count()
    ];

    return view('admin.report', compact('reportDept', 'statusSummary'));
    }   
}