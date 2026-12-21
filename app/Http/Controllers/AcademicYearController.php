<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::latest()->paginate(15);
        return view('academic-year.index', compact('years'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_tahun' => 'required|string|max:20',
            'semester' => 'required|in:ganjil,genap',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);
        AcademicYear::create($data);
        return back()->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function setAktif(AcademicYear $academicYear)
    {
        AcademicYear::query()->update(['status_aktif' => false]);
        $academicYear->update(['status_aktif' => true]);
        return back()->with('success', 'Tahun akademik ' . $academicYear->label . ' diaktifkan.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();
        return back()->with('success', 'Tahun akademik dihapus.');
    }
}
