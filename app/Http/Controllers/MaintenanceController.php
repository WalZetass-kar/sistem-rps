<?php
namespace App\Http\Controllers;
use App\Models\MaintenanceSetting;
use Illuminate\Http\Request;
class MaintenanceController extends Controller {
    public function index() {
        $setting = MaintenanceSetting::current();
        return view('maintenance.index', compact('setting'));
    }
    public function update(Request $request) {
        $data = $request->validate(['is_active'=>'boolean','pesan'=>'nullable|string','jadwal_mulai'=>'nullable|date','jadwal_selesai'=>'nullable|date']);
        $data['is_active'] = $request->boolean('is_active');
        MaintenanceSetting::current()->update($data);
        return back()->with('success','Pengaturan maintenance disimpan.');
    }
    public function page() {
        $setting = MaintenanceSetting::current();
        return view('maintenance.page', compact('setting'));
    }
}
