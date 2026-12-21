<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem RPS') - {{ \App\Models\CampusSetting::get()->nama_kampus ?? 'Sistem RPS' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        preflight: false,
        darkMode: 'class',
        theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] } } }
    }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --app-blue: {{ \App\Models\Theme::current()->primary_color ?? '#1e40af' }};
            --app-orange: {{ \App\Models\Theme::current()->secondary_color ?? '#f97316' }};
        }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,.12); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0,0,0,.2); }
        html.dark ::-webkit-scrollbar-thumb { background: rgba(255,255,255,.08); }
        html.dark ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,.15); }

        .aurora-blob { position: absolute; border-radius: 50%; filter: blur(120px); will-change: transform; }
        .aurora-1 { width: 700px; height: 700px; background: radial-gradient(circle, rgba(59,130,246,.14), transparent 70%); top: -15%; left: -8%; animation: af1 28s ease-in-out infinite; }
        .aurora-2 { width: 600px; height: 600px; background: radial-gradient(circle, rgba(139,92,246,.12), transparent 70%); top: 35%; right: -12%; animation: af2 32s ease-in-out infinite; }
        .aurora-3 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(6,182,212,.1), transparent 70%); bottom: -10%; left: 25%; animation: af3 36s ease-in-out infinite; }
        html.light .aurora-1 { background: radial-gradient(circle, rgba(59,130,246,.06), transparent 70%); }
        html.light .aurora-2 { background: radial-gradient(circle, rgba(139,92,246,.05), transparent 70%); }
        html.light .aurora-3 { background: radial-gradient(circle, rgba(6,182,212,.04), transparent 70%); }
        @keyframes af1 { 0%,100%{transform:translate(0,0) scale(1)} 33%{transform:translate(90px,-60px) scale(1.12)} 66%{transform:translate(-50px,70px) scale(.94)} }
        @keyframes af2 { 0%,100%{transform:translate(0,0) scale(1)} 33%{transform:translate(-70px,50px) scale(1.06)} 66%{transform:translate(60px,-40px) scale(.9)} }
        @keyframes af3 { 0%,100%{transform:translate(0,0) scale(1)} 33%{transform:translate(50px,40px) scale(1.08)} 66%{transform:translate(-60px,-50px) scale(.92)} }

        /* ── DARK MODE ── */
        .dark .glass-sidebar { background: rgba(11,13,18,.72); backdrop-filter: blur(28px) saturate(1.4); border-right: 1px solid rgba(255,255,255,.05); }
        .dark .glass-topbar { background: rgba(11,13,18,.55); backdrop-filter: blur(24px) saturate(1.3); border-bottom: 1px solid rgba(255,255,255,.05); }
        .dark .glass-dropdown { background: rgba(15,17,23,.92); backdrop-filter: blur(28px); border: 1px solid rgba(255,255,255,.07); }
        .dark .glass-toast { background: rgba(15,17,23,.92); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,.07); }
        .dark .sidebar-link { color: rgba(255,255,255,.55); }
        .dark .sidebar-link:hover { color: #fff; background: rgba(255,255,255,.07); }
        .dark .sidebar-link.active { color: #fff; background: rgba(59,130,246,.12); }
        .dark .sidebar-section { color: rgba(255,255,255,.25); }

        /* ── LIGHT MODE ── */
        .light .glass-sidebar { background: rgba(255,255,255,.72); backdrop-filter: blur(28px) saturate(1.4); border-right: 1px solid rgba(0,0,0,.06); }
        .light .glass-topbar { background: rgba(255,255,255,.72); backdrop-filter: blur(24px) saturate(1.3); border-bottom: 1px solid rgba(0,0,0,.06); }
        .light .glass-dropdown { background: rgba(255,255,255,.95); backdrop-filter: blur(28px); border: 1px solid rgba(0,0,0,.08); box-shadow: 0 20px 60px rgba(0,0,0,.12); }
        .light .glass-toast { background: rgba(255,255,255,.95); backdrop-filter: blur(20px); border: 1px solid rgba(0,0,0,.08); box-shadow: 0 8px 32px rgba(0,0,0,.1); }
        .light .sidebar-link { color: #475569; }
        .light .sidebar-link:hover { color: #1e293b; background: rgba(0,0,0,.04); }
        .light .sidebar-link.active { color: var(--app-blue); background: rgba(59,130,246,.08); font-weight: 600; }
        .light .sidebar-link.active::before { background: linear-gradient(180deg, var(--app-blue), #8b5cf6); }
        .light .sidebar-section { color: #94a3b8; }
        .light body { background: #f8fafc; color: #1e293b; }

        .sidebar-link { display: flex; align-items: center; gap: .75rem; padding: .6rem 1rem; border-radius: .75rem; font-size: .85rem; font-weight: 500; transition: all .2s ease; position: relative; }
        .sidebar-link.active::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 3px; height: 55%; border-radius: 0 4px 4px 0; background: linear-gradient(180deg, #3b82f6, #8b5cf6); }
        .sidebar-link i { width: 20px; text-align: center; font-size: 1rem; }
        .sidebar-section { padding: 1.1rem 1rem .35rem; font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .12em; }

        @keyframes pageIn { from{opacity:0;transform:translateY(10px)} to{opacity:1;transform:none} }
        .animate-page-in { animation: pageIn .35s ease-out; }
        @keyframes toastIn { from{opacity:0;transform:translateX(24px) scale(.96)} to{opacity:1;transform:none} }
        @keyframes toastOut { to{opacity:0;transform:translateX(24px) scale(.96)} }
        .animate-toast-in { animation: toastIn .3s ease-out; }

        .skel { background:linear-gradient(90deg,rgba(0,0,0,.04) 25%,rgba(0,0,0,.08) 50%,rgba(0,0,0,.04) 75%); background-size:200% 100%; animation:skShim 1.4s infinite; border-radius:6px; display:inline-block; }
        .dark .skel { background:linear-gradient(90deg,rgba(255,255,255,.04) 25%,rgba(255,255,255,.08) 50%,rgba(255,255,255,.04) 75%); }
        @keyframes skShim { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
        .sk-line{height:12px;width:100%;margin-bottom:8px} .sk-line.w60{width:60%} .sk-line.w40{width:40%} .sk-line.w80{width:80%}
        .sk-badge{height:22px;width:70px;border-radius:50px} .sk-btn{height:28px;width:60px;border-radius:6px} .sk-stat{height:72px;width:100%;border-radius:8px}
        .sk-row td{padding:.75rem 1rem}

        /* Light mode Bootstrap overrides */
        .light .card { background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
        .light .card-header { background: #fff; border-bottom-color: #e2e8f0; color: #1e293b; }
        .light .card-body { color: #334155; }
        .light .table { color: #334155; }
        .light .table th { color: #64748b; background: #f8fafc; }
        .light .table-bordered td, .light .table-bordered th { border-color: #e2e8f0; }
        .light .table-hover tbody tr:hover { background-color: rgba(0,0,0,.02); }
        .light .form-control, .light .form-select { background: #fff; border-color: #d1d5db; color: #1e293b; }
        .light .form-control:focus, .light .form-select:focus { background: #fff; border-color: var(--app-blue); color: #1e293b; box-shadow: 0 0 0 3px rgba(59,130,246,.1); }
        .light .form-check-input { background-color: #fff; border-color: #d1d5db; }
        .light .form-check-input:checked { background-color: var(--app-blue); border-color: var(--app-blue); }
        .light .text-muted { color: #64748b !important; }
        .light .bg-body-secondary, .light .bg-light { background-color: #f1f5f9 !important; }
        .light .list-group-item { background: #fff; border-color: #e2e8f0; color: #334155; }
        .light .dropdown-menu { background: #fff; border-color: #e2e8f0; box-shadow: 0 10px 40px rgba(0,0,0,.1); }
        .light .dropdown-item { color: #334155; }
        .light .dropdown-item:hover { background: #f1f5f9; }
        .light .modal-content { background: #fff; color: #1e293b; }
        .light .modal-header { border-bottom-color: #e2e8f0; }
        .light .modal-footer { border-top-color: #e2e8f0; }
        .light .btn-outline-secondary { color: #475569; border-color: #d1d5db; }
        .light .btn-outline-secondary:hover { background: #f1f5f9; color: #1e293b; }
        .light .alert { background: #f8fafc; border-color: #e2e8f0; color: #334155; }
        .light .badge.bg-secondary { background: #e2e8f0 !important; color: #475569 !important; }
        .light .skeleton { background: linear-gradient(90deg,#e2e8f0 25%,#f1f5f9 50%,#e2e8f0 75%); background-size:200% 100%; }
        .light .table-light th { background: #f8fafc; }

        /* ── COMPREHENSIVE LIGHT MODE: override dark-only Tailwind classes ── */
        .light .text-white { color: #1e293b !important; }
        .light .text-white\/70 { color: #475569 !important; }
        .light .text-white\/60 { color: #475569 !important; }
        .light .text-white\/50 { color: #64748b !important; }
        .light .text-white\/40 { color: #94a3b8 !important; }
        .light .text-white\/30 { color: #cbd5e1 !important; }
        .light .text-slate-200 { color: #1e293b !important; }
        .light .text-slate-300 { color: #334155 !important; }
        .light .text-slate-400 { color: #64748b !important; }
        .light .text-slate-500 { color: #94a3b8 !important; }
        .light .text-indigo-300 { color: #4f46e5 !important; }
        .light .text-indigo-400 { color: #4f46e5 !important; }
        .light .text-purple-400 { color: #7c3aed !important; }
        .light .text-cyan-400 { color: #0891b2 !important; }
        .light .text-emerald-400 { color: #059669 !important; }
        .light .text-amber-400 { color: #d97706 !important; }
        .light .text-red-400 { color: #dc2626 !important; }
        .light .bg-\\[\\#08090d\\] { background-color: #f8fafc !important; }
        .light .bg-\\[\\#0c0e14\\] { background-color: #f1f5f9 !important; }
        .light .bg-\\[\\#111827\\] { background-color: #f1f5f9 !important; }
        .light .bg-\\[\\#14161e\\] { background-color: #fff !important; }
        .light .bg-white\\/\\[\\.03\\] { background-color: rgba(0,0,0,.03) !important; }
        .light .bg-white\\/\\[\\.04\\] { background-color: rgba(0,0,0,.04) !important; }
        .light .bg-white\\/\\[\\.05\\] { background-color: rgba(0,0,0,.04) !important; }
        .light .bg-white\\/\\[\\.06\\] { background-color: rgba(0,0,0,.05) !important; }
        .light .bg-white\\/\\[\\.08\\] { background-color: rgba(0,0,0,.06) !important; }
        .light .bg-white\\/\\[\\.10\\] { background-color: rgba(0,0,0,.08) !important; }
        .light .bg-white\\/\\[\\.15\\] { background-color: rgba(0,0,0,.10) !important; }
        .light .bg-dark-900 { background-color: #f1f5f9 !important; }
        .light .bg-dark-950 { background-color: #f8fafc !important; }
        .light .border-white\\/\\[\\.04\\] { border-color: rgba(0,0,0,.06) !important; }
        .light .border-white\\/\\[\\.05\\] { border-color: rgba(0,0,0,.08) !important; }
        .light .border-white\\/\\[\\.06\\] { border-color: rgba(0,0,0,.08) !important; }
        .light .border-white\\/\\[\\.08\\] { border-color: rgba(0,0,0,.10) !important; }
        .light .border-white\\/\\[\\.10\\] { border-color: rgba(0,0,0,.12) !important; }
        .light .border-white\\/\\[\\.15\\] { border-color: rgba(0,0,0,.15) !important; }
        .light .border-white\\/\\[\\.20\\] { border-color: rgba(0,0,0,.18) !important; }
        .light .hover\\:bg-white\\/\\[\\.03\\]:hover { background-color: rgba(0,0,0,.03) !important; }
        .light .hover\\:bg-white\\/\\[\\.05\\]:hover { background-color: rgba(0,0,0,.04) !important; }
        .light .hover\\:bg-white\\/\\[\\.06\\]:hover { background-color: rgba(0,0,0,.05) !important; }
        .light .hover\\:bg-white\\/\\[\\.07\\]:hover { background-color: rgba(0,0,0,.06) !important; }
        .light .hover\\:bg-white\\/\\[\\.08\\]:hover { background-color: rgba(0,0,0,.06) !important; }
        .light .hover\\:bg-white\\/\\[\\.10\\]:hover { background-color: rgba(0,0,0,.08) !important; }
        .light .hover\\:bg-white\\/\\[\\.15\\]:hover { background-color: rgba(0,0,0,.10) !important; }
        .light .hover\\:text-white:hover { color: #1e293b !important; }
        .light .ring-2.ring-\\[\\#08090d\\] { --tw-ring-color: #f8fafc !important; }
        .light .ring-white { --tw-ring-color: #fff !important; }
        .light .border-b.border-white\\/\\[\\.04\\] { border-bottom-color: rgba(0,0,0,.06) !important; }

        /* Gradient badges/indicators keep color in light mode */
        .light .bg-gradient-to-br.from-indigo-500\\/20.to-purple-500\\/20 { background: linear-gradient(to bottom right, rgba(79,70,229,.08), rgba(124,58,237,.08)); }
        .light .bg-gradient-to-r.from-indigo-500\\/20.to-purple-500\\/20 { background: linear-gradient(to right, rgba(79,70,229,.08), rgba(124,58,237,.08)); }

        /* ── AGGRESSIVE LIGHT MODE: catch-all for remaining dark text/bg ── */
        .light a, .light p, .light span, .light div, .light td, .light th, .light li, .light label, .light h1, .light h2, .light h3, .light h4, .light h5, .light h6, .light small, .light strong, .light em {
            transition: color .2s ease, background-color .2s ease, border-color .2s ease;
        }
        /* Force dark text on light bg for any element still using white/slate */
        .light [class*="text-white"] { color: #1e293b !important; }
        .light [class*="text-slate-2"] { color: #334155 !important; }
        .light [class*="text-slate-3"] { color: #475569 !important; }
        .light [class*="text-gray-"] { color: #374151 !important; }
        .light [class*="text-indigo-3"] { color: #4f46e5 !important; }
        .light [class*="text-indigo-4"] { color: #4f46e5 !important; }
        .light [class*="text-purple-4"] { color: #7c3aed !important; }
        .light [class*="text-cyan-4"] { color: #0891b2 !important; }
        .light [class*="text-emerald-4"] { color: #059669 !important; }
        .light [class*="text-amber-4"] { color: #d97706 !important; }
        .light [class*="text-red-4"] { color: #dc2626 !important; }
        .light [class*="text-yellow-"] { color: #ca8a04 !important; }
        .light [class*="text-green-"] { color: #16a34a !important; }
        .light [class*="text-blue-4"] { color: #2563eb !important; }
        .light [class*="text-orange-"] { color: #ea580c !important; }
        .light [class*="text-pink-"] { color: #db2777 !important; }
        .light [class*="text-rose-"] { color: #e11d48 !important; }
        .light [class*="text-teal-"] { color: #0d9488 !important; }

        /* Fix any remaining dark backgrounds */
        .light [class*="bg-[#0"] { background-color: #f1f5f9 !important; }
        .light [class*="bg-[#1"] { background-color: #fff !important; }
        .light [class*="bg-dark-"] { background-color: #f1f5f9 !important; }
        .light [style*="background:#1"] { background: #f1f5f9 !important; }
        .light [style*="background-color:#1"] { background-color: #f1f5f9 !important; }

        /* Fix glass effects in light mode */
        .light .backdrop-blur-xl, .light .backdrop-blur-lg, .light .backdrop-blur-md {
            background: rgba(255,255,255,.7) !important;
            border-color: rgba(0,0,0,.08) !important;
        }

        /* Fix inline style dark backgrounds */
        .light [style*="background:linear-gradient(180deg,#"] { filter: brightness(1.8); }
        .light [style*="background:linear-gradient(135deg,#"] { filter: brightness(1.8); }
        .light [style*="background:linear-gradient(to right,#"] { filter: brightness(1.8); }
        .light [style*="background:linear-gradient(to bottom,#"] { filter: brightness(1.8); }
        .light [style*="background:rgba(0,0,0"] { background: rgba(0,0,0,.03) !important; }
        .light [style*="background:rgba(255,255,255"] { background: rgba(0,0,0,.03) !important; }

        /* Ensure sidebar text readable */
        .light .sidebar-link { color: #475569 !important; }
        .light .sidebar-link:hover { color: #1e293b !important; background: rgba(0,0,0,.04) !important; }
        .light .sidebar-link.active { color: var(--app-blue) !important; background: rgba(59,130,246,.08) !important; }
        .light .sidebar-section { color: #94a3b8 !important; }

        /* Ensure topbar text readable */
        .light header span, .light header a, .light header button { color: inherit !important; }
        .light header .text-slate-200 { color: #1e293b !important; }
        .light header .text-slate-400 { color: #64748b !important; }
        .light header .text-slate-500 { color: #94a3b8 !important; }

        /* Nuclear option: catch any remaining dark-on-dark text */
        .light .text-white,
        .light .text-gray-100,
        .light .text-gray-200,
        .light .text-gray-300 { color: #1e293b !important; }

        /* Fix dark background inline styles on cards/stat items */
        .light div[style*="background:linear-gradient"],
        .light div[style*="background-color:rgba"] {
            color: #1e293b !important;
        }

        /* Fix notification badge ring */
        .light #notif-badge.ring-2 { --tw-ring-opacity: 1; }

        /* ULTRA AGGRESSIVE: Override Tailwind's generated classes with max specificity */
        html.light body .text-white { color: #1e293b !important; }
        html.light body .text-slate-200 { color: #334155 !important; }
        html.light body .text-slate-300 { color: #475569 !important; }
        html.light body .text-slate-400 { color: #64748b !important; }
        html.light body .text-slate-500 { color: #94a3b8 !important; }
        html.light body [class*="bg-white"] { background-color: rgba(0,0,0,.04) !important; }
        html.light body [class*="border-white"] { border-color: rgba(0,0,0,.1) !important; }

        /* Fix stat cards with inline gradient - keep gradient but fix text */
        html.light body .stat-card,
        html.light body [style*="linear-gradient(135deg"] {
            color: #fff !important;
        }

        /* Fix any remaining dark containers */
        html.light body main > div { color: inherit; }
        html.light body main h1, html.light body main h2, html.light body main h3,
        html.light body main h4, html.light body main h5, html.light body main h6 {
            color: #1e293b !important;
        }
        html.light body main p, html.light body main span, html.light body main td,
        html.light body main th, html.light body main label, html.light body main small {
            color: #475569 !important;
        }
        /* But keep colored text */
        html.light body main .text-blue-500, html.light body main .text-blue-600,
        html.light body main .text-green-500, html.light body main .text-green-600,
        html.light body main .text-red-500, html.light body main .text-red-600,
        html.light body main .text-yellow-500, html.light body main .text-yellow-600,
        html.light body main .text-purple-500, html.light body main .text-purple-600,
        html.light body main .text-indigo-500, html.light body main .text-indigo-600,
        html.light body main .text-emerald-500, html.light body main .text-emerald-600,
        html.light body main .text-orange-500, html.light body main .text-orange-600,
        html.light body main .text-cyan-500, html.light body main .text-cyan-600,
        html.light body main .text-amber-500, html.light body main .text-amber-600,
        html.light body main .text-pink-500, html.light body main .text-pink-600 {
            color: inherit !important;
        }

        @stack('styles')
    </style>
</head>
<body x-data="app()" :class="theme === 'dark' ? 'dark bg-[#08090d] text-slate-200' : 'light bg-[#f8fafc] text-slate-800'" class="font-sans antialiased min-h-screen overflow-x-hidden transition-colors duration-300">

    <div class="fixed inset-0 -z-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="aurora-blob aurora-1"></div>
        <div class="aurora-blob aurora-2"></div>
        <div class="aurora-blob aurora-3"></div>
    </div>

    <div x-show="sidebarOpen" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 lg:hidden" style="display:none;"></div>

    <aside x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed top-0 left-0 h-full w-[272px] z-50 transition-transform duration-300 ease-out">
        <div class="h-full glass-sidebar flex flex-col">
            <div class="flex-shrink-0 px-5 py-5 border-b" :class="theme === 'dark' ? 'border-white/[.04]' : 'border-black/[.06]'">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 flex items-center justify-center shadow-lg shadow-orange-500/20 flex-shrink-0">
                        <i class="bi bi-mortarboard-fill text-white text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-[13px] font-bold leading-tight truncate" :class="theme === 'dark' ? 'text-white' : 'text-slate-900'">{{ \App\Models\CampusSetting::get()->nama_kampus ?? 'Sistem RPS' }}</h1>
                        <p class="text-[10px] font-medium tracking-wide uppercase" :class="theme === 'dark' ? 'text-slate-500' : 'text-slate-400'">Academic System</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto py-2 px-3 space-y-px">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminProdi() || auth()->user()->isDosen())
                <div class="sidebar-section">RPS</div>
                <a href="{{ route('rps.index') }}" class="sidebar-link {{ request()->routeIs('rps.index','rps.show','rps.create','rps.edit') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i><span>Daftar RPS</span></a>
                @if(auth()->user()->isDosen())<a href="{{ route('rps.create') }}" class="sidebar-link"><i class="bi bi-plus-circle"></i><span>Buat RPS Baru</span></a>@endif
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminProdi())<a href="{{ route('rps.archive') }}" class="sidebar-link {{ request()->routeIs('rps.archive') ? 'active' : '' }}"><i class="bi bi-archive"></i><span>Arsip RPS</span></a>@endif
                @endif
                @if(auth()->user()->isMahasiswa())
                <div class="sidebar-section">RPS</div>
                <a href="{{ route('rps.index') }}" class="sidebar-link {{ request()->routeIs('rps.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-text"></i><span>Daftar RPS</span></a>
                @endif
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminProdi())
                <div class="sidebar-section">Akademik</div>
                <a href="{{ route('dosen.index') }}" class="sidebar-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}"><i class="bi bi-person-badge"></i><span>Dosen</span></a>
                <a href="{{ route('mahasiswa.index') }}" class="sidebar-link {{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Mahasiswa</span></a>
                <a href="{{ route('mata-kuliah.index') }}" class="sidebar-link {{ request()->routeIs('mata-kuliah.*') ? 'active' : '' }}"><i class="bi bi-book"></i><span>Mata Kuliah</span></a>
                @endif
                @if(auth()->user()->isSuperAdmin())
                <div class="sidebar-section">Administrasi</div>
                <a href="{{ route('prodi.index') }}" class="sidebar-link {{ request()->routeIs('prodi.*') ? 'active' : '' }}"><i class="bi bi-building"></i><span>Program Studi</span></a>
                <a href="{{ route('kurikulum.index') }}" class="sidebar-link {{ request()->routeIs('kurikulum.*') ? 'active' : '' }}"><i class="bi bi-journal-bookmark"></i><span>Kurikulum</span></a>
                <a href="{{ route('cpl.index') }}" class="sidebar-link {{ request()->routeIs('cpl.*') ? 'active' : '' }}"><i class="bi bi-bullseye"></i><span>CPL / CPMK</span></a>
                <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"><i class="bi bi-person-gear"></i><span>Kelola User</span></a>
                <a href="{{ route('permissions.index') }}" class="sidebar-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}"><i class="bi bi-shield-check"></i><span>Permission</span></a>
                <a href="{{ route('import.index') }}" class="sidebar-link {{ request()->routeIs('import.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-arrow-up"></i><span>Import Data</span></a>
                <a href="{{ route('backup.index') }}" class="sidebar-link {{ request()->routeIs('backup.*') ? 'active' : '' }}"><i class="bi bi-cloud-arrow-up"></i><span>Backup DB</span></a>
                <a href="{{ route('settings.campus') }}" class="sidebar-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"><i class="bi bi-gear"></i><span>Pengaturan Kampus</span></a>
                <div class="sidebar-section">Enterprise</div>
                <a href="{{ route('academic-year.index') }}" class="sidebar-link {{ request()->routeIs('academic-year.*') ? 'active' : '' }}"><i class="bi bi-calendar2-check"></i><span>Tahun Akademik</span></a>
                <a href="{{ route('analytics.index') }}" class="sidebar-link {{ request()->routeIs('analytics.*') ? 'active' : '' }}"><i class="bi bi-graph-up-arrow"></i><span>Analytics</span></a>
                <a href="{{ route('announcements.index') }}" class="sidebar-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}"><i class="bi bi-megaphone"></i><span>Pengumuman</span></a>
                <a href="{{ route('reminders.index') }}" class="sidebar-link {{ request()->routeIs('reminders.*') ? 'active' : '' }}"><i class="bi bi-bell"></i><span>Reminder</span></a>
                <a href="{{ route('approval.steps') }}" class="sidebar-link {{ request()->routeIs('approval.steps*') ? 'active' : '' }}"><i class="bi bi-diagram-3"></i><span>Approval Steps</span></a>
                <a href="{{ route('security-logs.index') }}" class="sidebar-link {{ request()->routeIs('security-logs.*') ? 'active' : '' }}"><i class="bi bi-shield-exclamation"></i><span>Security Log</span></a>
                <a href="{{ route('activity-timeline.index') }}" class="sidebar-link {{ request()->routeIs('activity-timeline.*') ? 'active' : '' }}"><i class="bi bi-clock-history"></i><span>Activity Timeline</span></a>
                <a href="{{ route('maintenance.settings') }}" class="sidebar-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}"><i class="bi bi-tools"></i><span>Maintenance</span></a>
                <a href="{{ route('theme.index') }}" class="sidebar-link {{ request()->routeIs('theme.*') ? 'active' : '' }}"><i class="bi bi-palette"></i><span>Theme</span></a>
                <a href="{{ route('siakad.index') }}" class="sidebar-link {{ request()->routeIs('siakad.*') ? 'active' : '' }}"><i class="bi bi-plug"></i><span>SIAKAD Integrasi</span></a>
                <a href="{{ route('api-tokens.index') }}" class="sidebar-link {{ request()->routeIs('api-tokens.*') ? 'active' : '' }}"><i class="bi bi-key"></i><span>API Token</span></a>
                <a href="{{ route('plagiarism.index') }}" class="sidebar-link {{ request()->routeIs('plagiarism.*') ? 'active' : '' }}"><i class="bi bi-search"></i><span>Plagiarism Checker</span></a>
                @endif
                @if(auth()->user()->isAdminProdi())
                <div class="sidebar-section">Kurikulum</div>
                <a href="{{ route('kurikulum.index') }}" class="sidebar-link {{ request()->routeIs('kurikulum.*') ? 'active' : '' }}"><i class="bi bi-journal-bookmark"></i><span>Kurikulum</span></a>
                <a href="{{ route('cpl.index') }}" class="sidebar-link {{ request()->routeIs('cpl.*') ? 'active' : '' }}"><i class="bi bi-bullseye"></i><span>CPL / CPMK</span></a>
                <a href="{{ route('import.index') }}" class="sidebar-link {{ request()->routeIs('import.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-arrow-up"></i><span>Import Data</span></a>
                @endif
                <div class="sidebar-section">Akun</div>
                <a href="{{ route('signature.index') }}" class="sidebar-link {{ request()->routeIs('signature.*') ? 'active' : '' }}"><i class="bi bi-pen"></i><span>Tanda Tangan Digital</span></a>
                <a href="{{ route('change-password') }}" class="sidebar-link {{ request()->routeIs('change-password') ? 'active' : '' }}"><i class="bi bi-key"></i><span>Ubah Password</span></a>
            </nav>
        </div>
    </aside>

    <div class="lg:ml-[272px] min-h-screen transition-all duration-300">
        <header class="sticky top-0 z-30 glass-topbar">
            <div class="flex items-center justify-between px-4 lg:px-6 h-[60px]">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 -ml-2 rounded-xl transition-colors" :class="theme === 'dark' ? 'hover:bg-white/[.08] text-slate-400 hover:text-white' : 'hover:bg-black/[.05] text-slate-500 hover:text-slate-900'">
                        <i class="bi bi-list text-xl"></i>
                    </button>
                </div>
                <div class="flex items-center gap-1.5">
                    {{-- Theme Toggle --}}
                    <button @click="toggleTheme()" class="p-2.5 rounded-xl transition-all duration-200" :class="theme === 'dark' ? 'hover:bg-white/[.08] text-slate-400 hover:text-amber-400' : 'hover:bg-black/[.05] text-slate-500 hover:text-blue-600'" :title="theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                        <i class="bi text-lg" :class="theme === 'dark' ? 'bi-sun-fill' : 'bi-moon-fill'"></i>
                    </button>

                    <a href="{{ route('notifications.index') }}" class="relative p-2.5 rounded-xl transition-colors" :class="theme === 'dark' ? 'hover:bg-white/[.08] text-slate-400 hover:text-white' : 'hover:bg-black/[.05] text-slate-500 hover:text-slate-900'">
                        <i class="bi bi-bell text-lg"></i>
                        @php $unreadCount = \App\Models\NotificationRps::where('user_id', auth()->id())->where('is_read', false)->count(); @endphp
                        @if($unreadCount > 0)
                        <span id="notif-badge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] flex items-center justify-center text-[10px] font-bold bg-red-500 text-white rounded-full px-1 ring-2" :class="theme === 'dark' ? 'ring-[#08090d]' : 'ring-white'">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                        @else
                        <span id="notif-badge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] flex items-center justify-center text-[10px] font-bold bg-red-500 text-white rounded-full px-1 ring-2" :class="theme === 'dark' ? 'ring-[#08090d]' : 'ring-white'" style="display:none">0</span>
                        @endif
                    </a>

                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold" :class="theme === 'dark' ? 'bg-blue-500/15 text-blue-400 border border-blue-500/20' : 'bg-blue-50 text-blue-600 border border-blue-200'">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</span>

                    <div class="relative ml-1" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="flex items-center gap-2.5 pl-1.5 pr-3 py-1.5 rounded-xl transition-colors" :class="theme === 'dark' ? 'hover:bg-white/[.08]' : 'hover:bg-black/[.05]'">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center text-white text-xs font-bold shadow-lg shadow-blue-500/20 flex-shrink-0">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <span class="hidden sm:block text-[13px] font-medium" :class="theme === 'dark' ? 'text-slate-200' : 'text-slate-700'">{{ auth()->user()->name }}</span>
                            <i class="bi bi-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180' : ''" :class="theme === 'dark' ? 'text-slate-500' : 'text-slate-400'"></i>
                        </button>
                        <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 -translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-60 glass-dropdown rounded-2xl py-1.5 shadow-2xl" style="display:none;">
                            <div class="px-4 py-3 border-b" :class="theme === 'dark' ? 'border-white/[.06]' : 'border-black/[.06]'">
                                <p class="text-sm font-semibold" :class="theme === 'dark' ? 'text-white' : 'text-slate-900'">{{ auth()->user()->name }}</p>
                                <p class="text-xs mt-0.5" :class="theme === 'dark' ? 'text-slate-500' : 'text-slate-400'">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="py-1">
                                <a href="{{ route('change-password') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors" :class="theme === 'dark' ? 'text-slate-300 hover:bg-white/[.06] hover:text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"><i class="bi bi-key w-4 text-center" :class="theme === 'dark' ? 'text-slate-500' : 'text-slate-400'"></i> Ubah Password</a>
                            </div>
                            <div class="border-t mx-2" :class="theme === 'dark' ? 'border-white/[.06]' : 'border-black/[.06]'"></div>
                            <div class="py-1">
                                <form action="{{ route('logout') }}" method="POST">@csrf
                                    <button class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-400 hover:bg-red-500/10 transition-colors w-full"><i class="bi bi-box-arrow-right w-4 text-center"></i> Logout</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div id="toastContainer" class="fixed top-4 right-4 z-[9999] flex flex-col gap-2 pointer-events-none"></div>

        <main class="animate-page-in p-4 lg:p-6">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function app() {
        return {
            sidebarOpen: false,
            theme: localStorage.getItem('theme') || 'dark',
            toggleTheme() {
                this.theme = this.theme === 'dark' ? 'light' : 'dark';
                localStorage.setItem('theme', this.theme);
                document.documentElement.className = this.theme;
            },
            init() {
                document.documentElement.className = this.theme;
            }
        }
    }

    function showToast(msg, type) {
        type = type || 'success';
        var icons = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', warning: 'bi-exclamation-triangle-fill' };
        var colors = { success: '#10b981', error: '#ef4444', warning: '#f59e0b' };
        var isDark = document.documentElement.classList.contains('dark');
        var el = document.createElement('div');
        el.className = 'pointer-events-auto';
        el.innerHTML = '<div class="glass-toast flex items-center gap-3 px-4 py-3 rounded-2xl shadow-2xl animate-toast-in" style="border-left:4px solid ' + colors[type] + ';min-width:320px"><i class="bi ' + icons[type] + ' text-lg" style="color:' + colors[type] + '"></i><span class="text-sm flex-1 ' + (isDark ? 'text-slate-200' : 'text-slate-700') + '">' + msg + '</span><button onclick="this.closest(\'.pointer-events-auto\').remove()" class="transition-colors flex-shrink-0 ' + (isDark ? 'text-slate-500 hover:text-white' : 'text-slate-400 hover:text-slate-900') + '"><i class="bi bi-x text-lg"></i></button></div>';
        document.getElementById('toastContainer').appendChild(el);
        setTimeout(function() { var inner = el.querySelector('.glass-toast'); if (inner) { inner.style.animation = 'toastOut .3s ease forwards'; setTimeout(function(){ el.remove(); }, 300); } }, 4000);
    }
    @if(session('success')) showToast("{{ session('success') }}", 'success'); @endif
    @if(session('error'))   showToast("{{ session('error') }}", 'error'); @endif
    @if(session('warning')) showToast("{{ session('warning') }}", 'warning'); @endif

    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() { var btn = form.querySelector('button[type="submit"]'); if (!btn || btn.dataset.noLoading) return; btn.disabled = true; btn.dataset.orig = btn.innerHTML; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>' + btn.innerText.trim(); });
    });
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('invalid', function() { var btn = form.querySelector('button[type="submit"]'); if (btn && btn.dataset.orig) { btn.disabled = false; btn.innerHTML = btn.dataset.orig; } }, true);
    });

    setTimeout(function() {
        document.querySelectorAll('tbody[data-skeleton]').forEach(function(el) { el.style.display = 'none'; });
        document.querySelectorAll('[data-skeleton-stat]').forEach(function(el) { el.style.display = 'none'; });
        document.querySelectorAll('tbody[data-real]').forEach(function(el) { el.style.removeProperty('display'); });
        document.querySelectorAll('[data-real-stat]').forEach(function(el) { el.style.removeProperty('display'); });
    }, 500);

    function pollNotifications() {
        fetch('/ajax/notifications/count', { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content } })
            .then(function(r) { return r.json(); }).then(function(data) {
                var badge = document.getElementById('notif-badge');
                if (!badge) return;
                if (data.count > 0) { badge.textContent = data.count > 99 ? '99+' : data.count; badge.style.display = ''; }
                else badge.style.display = 'none';
            }).catch(function(){});
    }
    setInterval(pollNotifications, 30000);
    </script>
    @stack('scripts')
</body>
</html>
