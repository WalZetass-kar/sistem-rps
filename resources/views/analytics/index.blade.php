@extends('layouts.app')
@section('title','Analytics Dashboard')
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-7xl mx-auto">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white tracking-tight">Analytics Dashboard</h2>
        <p class="text-sm text-slate-400 mt-1">Visualisasi data dan statistik sistem RPS</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                    <i class="bi bi-file-earmark-text text-blue-400"></i>
                </div>
                <span class="text-xs font-medium text-blue-400 bg-blue-500/10 px-2 py-0.5 rounded-md">Total</span>
            </div>
            <h3 class="text-3xl font-bold text-white tracking-tight">{{ $rpsPerStatus->sum() }}</h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">Total RPS</p>
        </div>
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/20 flex items-center justify-center">
                    <i class="bi bi-check-circle text-emerald-400"></i>
                </div>
                <span class="text-xs font-medium text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-md">Approved</span>
            </div>
            <h3 class="text-3xl font-bold text-white tracking-tight">{{ $rpsPerStatus->get('disetujui',0) }}</h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">Disetujui</p>
        </div>
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/20 flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-amber-400"></i>
                </div>
                <span class="text-xs font-medium text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded-md">Pending</span>
            </div>
            <h3 class="text-3xl font-bold text-white tracking-tight">{{ $rpsPerStatus->get('diajukan',0) }}</h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">Diajukan</p>
        </div>
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all group">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/20 flex items-center justify-center">
                    <i class="bi bi-person-badge text-cyan-400"></i>
                </div>
                <span class="text-xs font-medium text-cyan-400 bg-cyan-500/10 px-2 py-0.5 rounded-md">Dosen</span>
            </div>
            <h3 class="text-3xl font-bold text-white tracking-tight">{{ $dosenAktif->count() }}</h3>
            <p class="text-xs text-slate-500 mt-1 font-medium">Dosen Aktif</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8">
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
            <h6 class="text-sm font-semibold text-white mb-4">RPS per Status</h6>
            <canvas id="chartStatus"></canvas>
        </div>
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
            <h6 class="text-sm font-semibold text-white mb-4">RPS per Program Studi</h6>
            <canvas id="chartProdi"></canvas>
        </div>
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
            <h6 class="text-sm font-semibold text-white mb-4">RPS per Bulan ({{ date('Y') }})</h6>
            <canvas id="chartBulan"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
            <h6 class="text-sm font-semibold text-white mb-4">Dosen Paling Aktif</h6>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/[.06]">
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">#</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Total RPS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[.04]">
                        @foreach($dosenAktif as $i=>$d)
                        <tr class="hover:bg-white/[.03] transition-colors">
                            <td class="px-4 py-3 text-slate-500">{{ $i+1 }}</td>
                            <td class="px-4 py-3 text-white font-medium">{{ $d->nama_dosen }}</td>
                            <td class="px-4 py-3"><span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-blue-500/15 text-blue-400 border border-blue-500/20">{{ $d->rps_count }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="p-5 rounded-2xl bg-red-500/[.04] border border-red-500/10 backdrop-blur-sm flex flex-col items-center justify-center text-center">
            <div class="w-14 h-14 rounded-2xl bg-red-500/15 border border-red-500/20 flex items-center justify-center mb-3">
                <i class="bi bi-exclamation-triangle text-2xl text-red-400"></i>
            </div>
            <h3 class="text-4xl font-bold text-red-400 tracking-tight">{{ $mkTanpaRps }}</h3>
            <p class="text-sm text-slate-400 mt-2">Mata Kuliah Tanpa RPS</p>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#94a3b8';
Chart.defaults.borderColor = 'rgba(255,255,255,0.04)';
const statusData = @json($rpsPerStatus);
new Chart(document.getElementById('chartStatus'),{type:'doughnut',data:{labels:Object.keys(statusData),datasets:[{data:Object.values(statusData),backgroundColor:['#334155','#3b82f6','#f59e0b','#10b981'],borderWidth:0,hoverOffset:8}]},options:{cutout:'68%',plugins:{legend:{position:'bottom',labels:{padding:16,usePointStyle:true,pointStyleWidth:8}}}}});
const prodiLabels = @json($rpsPerProdi->pluck('nama_prodi'));
const prodiData = @json($rpsPerProdi->pluck('total_rps'));
new Chart(document.getElementById('chartProdi'),{type:'bar',data:{labels:prodiLabels,datasets:[{label:'Total RPS',data:prodiData,backgroundColor:'rgba(59,130,246,0.3)',borderColor:'#3b82f6',borderWidth:1,borderRadius:8,borderSkipped:false}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'rgba(255,255,255,0.03)'}},x:{grid:{display:false}}}}});
const bulanData = @json($rpsPerBulan);
const bulanLabels = Array.from({length:12},(_,i)=>['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][i]);
const bulanValues = Array.from({length:12},(_,i)=>bulanData[i+1]||0);
new Chart(document.getElementById('chartBulan'),{type:'line',data:{labels:bulanLabels,datasets:[{label:'RPS',data:bulanValues,borderColor:'#10b981',backgroundColor:'rgba(16,185,129,0.08)',tension:0.4,fill:true,pointBackgroundColor:'#10b981',pointBorderColor:'#08090d',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'rgba(255,255,255,0.03)'}},x:{grid:{display:false}}}}});
</script>
@endpush
