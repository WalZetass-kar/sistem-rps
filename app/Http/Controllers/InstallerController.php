<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InstallerController extends Controller
{
    private string $lockFile;

    public function __construct()
    {
        $this->lockFile = storage_path('installed.lock');
    }

    public function index()
    {
        if ($this->isInstalled()) {
            return redirect('/')->with('info', 'Sistem sudah terinstall.');
        }
        $checks = $this->runChecks();
        return view('installer.index', compact('checks'));
    }

    public function install(Request $request)
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        if (app()->environment('production')) {
            abort(403, 'Installer tidak tersedia di production.');
        }

        $request->validate([
            'db_host'     => ['required'],
            'db_name'     => ['required'],
            'db_user'     => ['required'],
            'admin_name'  => ['required'],
            'admin_email' => ['required', 'email'],
            'admin_pass'  => ['required', 'min:8'],
        ]);

        // Test DB connection
        try {
            $port = $request->db_port ?: 3306;
            $pass = $request->db_password ?: '';
            $pdo = new \PDO(
                "mysql:host={$request->db_host};port={$port};dbname={$request->db_name}",
                $request->db_user,
                $pass,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
        } catch (\PDOException $e) {
            return back()->withErrors(['db' => 'Koneksi database gagal. Pastikan kredensial database benar.'])->withInput();
        }

        // Write .env
        $envContent = $this->buildEnv($request);
        file_put_contents(base_path('.env'), $envContent);

        // Clear config cache
        Artisan::call('config:clear');
        Artisan::call('key:generate', ['--force' => true]);

        // Migrate & seed
        try {
            Artisan::call('migrate', ['--force' => true, '--seed' => true]);
        } catch (\Exception $e) {
            return back()->withErrors(['migrate' => 'Migrasi gagal: ' . $e->getMessage()])->withInput();
        }

        // Create admin user
        \App\Models\User::updateOrCreate(['email' => $request->admin_email], [
            'name'     => $request->admin_name,
            'password' => bcrypt($request->admin_pass),
            'role'     => 'super_admin',
            'status'   => 'aktif',
        ]);

        // Storage link
        try { Artisan::call('storage:link'); } catch (\Exception $e) {}

        // Write lock file
        file_put_contents($this->lockFile, date('Y-m-d H:i:s'));

        return redirect()->route('login')->with('success', 'Instalasi berhasil! Silakan login.');
    }

    private function runChecks(): array
    {
        return [
            ['label' => 'PHP 8.2+',          'ok' => version_compare(PHP_VERSION, '8.2.0', '>='), 'value' => PHP_VERSION],
            ['label' => 'ext-pdo_mysql',      'ok' => extension_loaded('pdo_mysql'),               'value' => extension_loaded('pdo_mysql') ? 'Aktif' : 'Tidak ada'],
            ['label' => 'ext-mbstring',       'ok' => extension_loaded('mbstring'),                'value' => extension_loaded('mbstring') ? 'Aktif' : 'Tidak ada'],
            ['label' => 'ext-openssl',        'ok' => extension_loaded('openssl'),                 'value' => extension_loaded('openssl') ? 'Aktif' : 'Tidak ada'],
            ['label' => 'ext-gd',             'ok' => extension_loaded('gd'),                      'value' => extension_loaded('gd') ? 'Aktif' : 'Tidak ada'],
            ['label' => 'ext-xml',            'ok' => extension_loaded('xml'),                     'value' => extension_loaded('xml') ? 'Aktif' : 'Tidak ada'],
            ['label' => 'ext-zip',            'ok' => extension_loaded('zip'),                     'value' => extension_loaded('zip') ? 'Aktif' : 'Tidak ada'],
            ['label' => 'storage/ writable',  'ok' => is_writable(storage_path()),                 'value' => is_writable(storage_path()) ? 'Writable' : 'Tidak writable'],
            ['label' => 'bootstrap/ writable','ok' => is_writable(base_path('bootstrap/cache')),   'value' => is_writable(base_path('bootstrap/cache')) ? 'Writable' : 'Tidak writable'],
        ];
    }

    private function buildEnv(Request $r): string
    {
        $sanitize = fn($v) => str_replace(["\n", "\r"], '', $v);
        $appUrl  = $sanitize(rtrim($r->app_url ?: url('/'), '/'));
        $dbPort  = $sanitize($r->db_port ?: 3306);
        $dbPass  = $sanitize($r->db_password ?: '');
        $dbHost  = $sanitize($r->db_host);
        $dbName  = $sanitize($r->db_name);
        $dbUser  = $sanitize($r->db_user);
        return <<<ENV
APP_NAME="Sistem RPS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL={$appUrl}

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST={$dbHost}
DB_PORT={$dbPort}
DB_DATABASE={$dbName}
DB_USERNAME={$dbUser}
DB_PASSWORD={$dbPass}

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
ENV;
    }

    private function isInstalled(): bool
    {
        if (file_exists($this->lockFile)) {
            return true;
        }

        try {
            DB::connection()->getPdo();
            return Schema::hasTable('users') && Schema::hasTable('migrations');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
