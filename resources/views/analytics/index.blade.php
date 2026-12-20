@extends('layouts.app')
@section('title','Milk Analytics')
@section('content')
@php use App\Support\Dairy; @endphp
<form method="GET" class="flex gap-2 items-center">
  <label class="lbl !mb-0">Period</label>
  <select name="days" class="input !w-44" onchange="this.form.submit()">
    @foreach([7=>'Last 7 days',30=>'Last 30 days',90=>'Last 90 days',365=>'Last 1 year'] as $d=>$label)
      <option value="{{ $d }}" @selected($days===$d)>{{ $label }}</option>@endforeach
  </select>
</form>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([
    ['Total Production',Dairy::num($kpi['total'],0).' L','fa-bucket','#2563eb','#dbeafe'],
    ['Daily Average',Dairy::num($kpi['daily_avg'],1).' L','fa-chart-simple','#16a34a','#dcfce7'],
    ['Cows Tracked',$kpi['cows'],'fa-cow','#9333ea','#f3e8ff'],
    ['Revenue',Dairy::money($kpi['revenue']),'fa-money-bill-wave','#059669','#d1fae5'],
    ['Litres Sold',Dairy::num($kpi['litres_sold'],0).' L','fa-cart-shopping','#d97706','#fef3c7'],
    ['Avg Price / Litre',Dairy::money($kpi['avg_price']),'fa-tag','#0f766e','#ccfbf1'],
    ['Quality Status',$kpi['quality'],'fa-flask', $kpi['quality']==='Good'?'#16a34a':'#dc2626', $kpi['quality']==='Good'?'#dcfce7':'#fee2e2'],
    ['Dry-off Candidates',$kpi['dry_off'],'fa-bed','#dc2626','#fee2e2'],
  ] as [$label,$value,$icon,$color,$bg])
  <div class="card flex items-center gap-3"><span class="kpi-icon" style="background:{{ $bg }};color:{{ $color }}"><i class="fa-solid {{ $icon }}"></i></span>
    <div class="min-w-0"><div class="text-xs font-semibold text-slate-500 uppercase truncate">{{ $label }}</div>
    <div class="text-lg font-extrabold text-slate-800 truncate">{{ $value }}</div></div></div>
  @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-5">
  <div class="card lg:col-span-2"><h2 class="font-bold text-slate-800 mb-2"><i class="fa-solid fa-chart-line text-blue-600 mr-2"></i>Production Trend</h2>
    {!! Dairy::lineChart($trend) !!}</div>
  <div class="card"><h2 class="font-bold text-slate-800 mb-2"><i class="fa-solid fa-clock text-green-600 mr-2"></i>Session Comparison</h2>
    {!! Dairy::barChart($sessionChart,420,220,'#16a34a') !!}</div>
</div>
<div class="card"><h2 class="font-bold text-slate-800 mb-2"><i class="fa-solid fa-calendar-days text-purple-600 mr-2"></i>Monthly Production (6 months)</h2>
  {!! Dairy::barChart($monthly,900,220,'#9333ea') !!}</div>

<div class="grid lg:grid-cols-3 gap-5">
  <div class="card">
    <h2 class="font-bold text-slate-800 mb-3"><i class="fa-solid fa-trophy text-yellow-500 mr-2"></i>Top Producers</h2>
    @php $maxTop=$top->max('total')?:1; @endphp
    @forelse($top as $i=>$t)
      <div class="mb-3"><div class="flex justify-between text-sm">
        <span class="font-bold text-slate-700">{{ $i+1 }}. {{ $t->tag }} {{ $t->name?'· '.$t->name:'' }}</span>
        <span class="text-slate-500">{{ Dairy::num($t->total,0) }} L · {{ Dairy::num($t->avg_daily,1) }}/day</span></div>
        <div class="h-2.5 bg-slate-100 rounded-full mt-1"><div class="h-2.5 rounded-full" style="width:{{ round($t->total/$maxTop*100) }}%;background:#16a34a"></div></div></div>
    @empty<p class="text-slate-400 text-sm">No data.</p>@endforelse
  </div>
  <div class="card">
    <h2 class="font-bold text-slate-800 mb-3"><i class="fa-solid fa-triangle-exclamation text-red-500 mr-2"></i>Needs Attention</h2>
    <p class="text-xs font-bold text-slate-400 uppercase mb-1">Low producers</p>
    @forelse($low as $t)<div class="flex justify-between text-sm py-1 border-b border-slate-100">
      <span class="font-semibold">{{ $t->tag }} {{ $t->name?'· '.$t->name:'' }}</span>
      <span class="text-red-600 font-semibold">{{ Dairy::num($t->avg_daily,1) }} L/day</span></div>
    @empty<p class="text-slate-400 text-sm">No data.</p>@endforelse
    <p class="text-xs font-bold text-slate-400 uppercase mt-4 mb-1">Dropped &gt;20% vs previous day</p>
    @forelse($dropped as $t)<div class="flex justify-between text-sm py-1 border-b border-slate-100">
      <span class="font-semibold">{{ $t->tag }} {{ $t->name?'· '.$t->name:'' }}</span>
      <span class="text-red-600">{{ Dairy::num($t->previous,1) }} → {{ Dairy::num($t->latest,1) }} L</span></div>
    @empty<p class="text-green-700 text-sm"><i class="fa-solid fa-circle-check mr-1"></i>No sudden drops.</p>@endforelse
    @if($dryOff->count())<p class="text-xs font-bold text-slate-400 uppercase mt-4 mb-1">Dry-off candidates (&lt;5 L/day, 7d avg)</p>
    @foreach($dryOff as $t)<div class="flex justify-between text-sm py-1 border-b border-slate-100">
      <span class="font-semibold">{{ $t->tag }} {{ $t->name?'· '.$t->name:'' }}</span>
      <span class="text-amber-600">{{ Dairy::num($t->avg7,1) }} L/day</span></div>@endforeach @endif
  </div>
  <div class="card">
    <h2 class="font-bold text-slate-800 mb-3"><i class="fa-solid fa-baby text-pink-500 mr-2"></i>Fresh Cows (calved ≤60d)</h2>
    @forelse($fresh as $a)<div class="flex justify-between text-sm py-1.5 border-b border-slate-100">
      <span class="font-semibold">{{ $a->tag }} {{ $a->name?'· '.$a->name:'' }}</span>
      <span class="badge b-pink">{{ $a->dim }} days in milk</span></div>
    @empty<p class="text-slate-400 text-sm">No recent calvings.</p>@endforelse
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-5">
  <div class="card">
    <div class="flex justify-between items-center mb-3"><h2 class="font-bold text-slate-800"><i class="fa-solid fa-bullseye text-blue-600 mr-2"></i>Monthly Production Targets</h2>
    @if(auth()->user()->canManage())<button class="btn btn-green !py-1.5" onclick="openModal('addTarget')"><i class="fa-solid fa-plus"></i>Set Target</button>@endif</div>
    <div class="overflow-x-auto"><table class="tbl">
      <thead><tr><th>Month</th><th>Target</th><th>Actual</th><th>Progress</th><th>Variance</th><th></th></tr></thead><tbody>
      @forelse($targets as $t)<tr><td class="font-semibold">{{ date('M Y',strtotime($t->month.'-01')) }}</td>
        <td>{{ Dairy::num($t->target_litres,0) }} L</td><td>{{ Dairy::num($t->actual,0) }} L</td>
        <td class="min-w-[130px]"><div class="flex items-center gap-2"><div class="flex-1 h-2.5 bg-slate-100 rounded-full">
          <div class="h-2.5 rounded-full" style="width:{{ min(100,$t->progress) }}%;background:{{ $t->progress>=100?'#16a34a':($t->progress>=70?'#2563eb':'#d97706') }}"></div></div>
          <span class="text-xs font-bold">{{ $t->progress }}%</span></div></td>
        <td class="{{ $t->variance>=0?'text-green-600':'text-red-600' }} font-semibold">{{ $t->variance>=0?'+':'' }}{{ Dairy::num($t->variance,0) }} L</td>
        <td>@if(auth()->user()->canManage())<form method="POST" action="{{ route('analytics.target.destroy',$t) }}" onsubmit="return confirmDelete(this)">@csrf @method('DELETE')
          <button class="btn btn-red !px-2 !py-1"><i class="fa-solid fa-trash"></i></button></form>@endif</td></tr>
      @empty<tr><td colspan="6" class="text-center text-slate-400 py-6">No targets set yet.</td></tr>@endforelse
      </tbody></table></div>
  </div>
  <div class="card">
    <div class="flex justify-between items-center mb-3"><h2 class="font-bold text-slate-800"><i class="fa-solid fa-flask text-teal-600 mr-2"></i>Milk Quality Records</h2>
    <button class="btn btn-green !py-1.5" onclick="openModal('addQuality')"><i class="fa-solid fa-plus"></i>Add Quality</button></div>
    @foreach($qAlerts as $qa)<p class="text-sm bg-red-50 text-red-700 rounded-lg px-3 py-2 mb-2"><i class="fa-solid fa-triangle-exclamation mr-2"></i>{{ $qa }}</p>@endforeach
    <div class="overflow-x-auto"><table class="tbl">
      <thead><tr><th>Date</th><th>Fat%</th><th>Protein%</th><th>SNF%</th><th>SCC</th><th>Tank °C</th><th></th></tr></thead><tbody>
      @forelse($quality as $q)<tr><td>{{ $q->record_date }}</td><td>{{ $q->fat_percent??'—' }}</td><td>{{ $q->protein_percent??'—' }}</td>
        <td>{{ $q->snf_percent??'—' }}</td><td>{{ $q->scc? number_format($q->scc):'—' }}</td><td>{{ $q->bulk_tank_temp??'—' }}</td>
        <td>@if(auth()->user()->canManage())<form method="POST" action="{{ route('analytics.quality.destroy',$q) }}" onsubmit="return confirmDelete(this)">@csrf @method('DELETE')
          <button class="btn btn-red !px-2 !py-1"><i class="fa-solid fa-trash"></i></button></form>@endif</td></tr>
      @empty<tr><td colspan="7" class="text-center text-slate-400 py-6">No quality records yet.</td></tr>@endforelse
      </tbody></table></div>
  </div>
</div>

<div id="addTarget" class="modal"><div class="modal-box">
  <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg">Set Monthly Target</h3>
  <button onclick="closeModal('addTarget')" class="text-slate-400 text-xl"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST" action="{{ route('analytics.target.store') }}">@csrf
    <div class="space-y-4">
      <div><label class="lbl">Month *</label><input type="month" name="month" value="{{ now()->format('Y-m') }}" required class="input"></div>
      <div><label class="lbl">Target (litres) *</label><input type="number" step="1" min="1" name="target_litres" required class="input" placeholder="e.g. 4500"></div>
      <div><label class="lbl">Notes</label><input name="notes" class="input"></div>
    </div>
    <div class="flex justify-end gap-2 mt-5"><button type="button" class="btn btn-gray" onclick="closeModal('addTarget')">Cancel</button>
    <button class="btn btn-green">Save Target</button></div>
  </form></div></div>
<div id="addQuality" class="modal"><div class="modal-box">
  <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg">Add Quality Record</h3>
  <button onclick="closeModal('addQuality')" class="text-slate-400 text-xl"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST" action="{{ route('analytics.quality.store') }}">@csrf
    <div class="grid grid-cols-2 gap-4">
      <div><label class="lbl">Date *</label><input type="date" name="record_date" value="{{ now()->toDateString() }}" required class="input"></div>
      <div><label class="lbl">Fat %</label><input type="number" step="0.01" name="fat_percent" class="input" placeholder="3.8"></div>
      <div><label class="lbl">Protein %</label><input type="number" step="0.01" name="protein_percent" class="input" placeholder="3.2"></div>
      <div><label class="lbl">SNF %</label><input type="number" step="0.01" name="snf_percent" class="input" placeholder="8.5"></div>
      <div><label class="lbl">SCC (cells/ml)</label><input type="number" name="scc" class="input" placeholder="200000"></div>
      <div><label class="lbl">Bulk Tank Temp °C</label><input type="number" step="0.1" name="bulk_tank_temp" class="input" placeholder="4.0"></div>
      <div class="col-span-2"><label class="lbl">Notes</label><input name="notes" class="input"></div>
    </div>
    <div class="flex justify-end gap-2 mt-5"><button type="button" class="btn btn-gray" onclick="closeModal('addQuality')">Cancel</button>
    <button class="btn btn-green">Save Quality</button></div>
  </form></div></div>
@endsection
