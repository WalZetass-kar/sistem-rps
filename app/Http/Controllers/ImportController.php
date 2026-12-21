<?php

namespace App\Http\Controllers;

use App\Imports\DosenImport;
use App\Imports\MahasiswaImport;
use App\Imports\MataKuliahImport;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ImportController extends Controller
{
    public function index()
    {
        return view('import.index');
    }

    public function importMahasiswa(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        try {
            $import = new MahasiswaImport(auth()->user()->isAdminProdi() ? auth()->user()->prodi_id : null);
            Excel::import($import, $request->file('file'));
            ActivityLog::log('Import Mahasiswa', "Import {$import->getRowCount()} mahasiswa");
            return back()->with('success', "Berhasil import {$import->getRowCount()} mahasiswa.");
        } catch (ValidationException $e) {
            $errors = collect($e->failures())->map(fn($f) => "Baris {$f->row()}: " . implode(', ', $f->errors()));
            return back()->with('import_errors', $errors)->with('error', 'Import gagal, ada data tidak valid.');
        }
    }

    public function importDosen(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        try {
            $import = new DosenImport(auth()->user()->isAdminProdi() ? auth()->user()->prodi_id : null);
            Excel::import($import, $request->file('file'));
            ActivityLog::log('Import Dosen', "Import {$import->getRowCount()} dosen");
            return back()->with('success', "Berhasil import {$import->getRowCount()} dosen.");
        } catch (ValidationException $e) {
            $errors = collect($e->failures())->map(fn($f) => "Baris {$f->row()}: " . implode(', ', $f->errors()));
            return back()->with('import_errors', $errors)->with('error', 'Import gagal.');
        }
    }

    public function importMataKuliah(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        try {
            $import = new MataKuliahImport(auth()->user()->isAdminProdi() ? auth()->user()->prodi_id : null);
            Excel::import($import, $request->file('file'));
            ActivityLog::log('Import Mata Kuliah', "Import {$import->getRowCount()} mata kuliah");
            return back()->with('success', "Berhasil import {$import->getRowCount()} mata kuliah.");
        } catch (ValidationException $e) {
            $errors = collect($e->failures())->map(fn($f) => "Baris {$f->row()}: " . implode(', ', $f->errors()));
            return back()->with('import_errors', $errors)->with('error', 'Import gagal.');
        }
    }

    public function downloadTemplate(string $type)
    {
        $templates = [
            'mahasiswa'   => ['NIM', 'Nama Mahasiswa', 'Email', 'Password', 'Kode Prodi', 'Angkatan'],
            'dosen'       => ['NIDN', 'Nama Dosen', 'Gelar', 'Email', 'Password', 'Kode Prodi'],
            'mata_kuliah' => ['Kode MK', 'Nama MK', 'SKS', 'Semester', 'Kode Prodi'],
        ];

        abort_unless(isset($templates[$type]), 404);

        $filename = "template_import_{$type}.csv";
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename={$filename}"];
        $callback = function () use ($templates, $type) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $templates[$type]);
            // Sample row
            $samples = [
                'mahasiswa'   => ['2024001', 'Nama Mahasiswa', 'email@example.com', 'password123', 'TI', '2024'],
                'dosen'       => ['1234567890', 'Nama Dosen', 'M.Kom.', 'dosen@example.com', 'password123', 'TI'],
                'mata_kuliah' => ['TI101', 'Nama Mata Kuliah', '3', '1', 'TI'],
            ];
            fputcsv($file, $samples[$type]);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}
