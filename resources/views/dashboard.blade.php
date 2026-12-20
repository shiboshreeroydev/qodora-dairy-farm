@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@php use App\Support\Dairy; @endphp
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  @foreach([
    ['Today\'s Milk',Dairy::num($stats['today_milk'],1).' L','fa-glass-water','#2563eb','#dbeafe'],
    ['Animals Recorded',$stats['recorded'].' / '.$stats['milking'],'fa-clipboard-check','#16a34a','#dcfce7'],
    ['Avg / Animal',Dairy::num($stats['avg_animal'],1).' L','fa-chart-simple','#9333ea','#f3e8ff'],
    ['Missing Records',$stats['missing'],'fa-triangle-exclamation','#dc2626','#fee2e2'],
    ['Month Revenue',Dairy::money($stats['month_revenue']),'fa-money-bill-wave','#059669','#d1fae5'],
    ['Outstanding',Dairy::money($stats['outstanding']),'fa-hand-holding-dollar','#d97706','#fef3c7'],
    ['Total Animals',$stats['total_animals'],'fa-cow','#0f766e','#ccfbf1'],
    ['Month Milk',Dairy::num($stats['month_milk'],0).' L','fa-bucket','#1d4ed8','#dbeafe'],
  ] as [$label,$value,$icon,$color,$bg])
  <div class="card flex items-center gap-3">
    <span class="kpi-icon" style="background:{{ $bg }};color:{{ $color }}"><i class="fa-solid {{ $icon }}"></i></span>
    <div class="min-w-0"><div class="text-xs font-semibold text-slate-500 uppercase tracking-wide truncate">{{ $label }}</div>
    <div class="text-xl font-extrabold text-slate-800 truncate">{{ $value }}</div></div>
  </div>
  @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-5">
  <div class="card lg:col-span-2">
    <div class="flex items-center justify-between mb-2">
      <h2 class="font-bold text-slate-800"><i class="fa-solid fa-chart-line text-blue-600 mr-2"></i>Milk Production — Last 14 Days</h2>
      <a href="{{ route('milk.bulk') }}" class="btn btn-green !py-1.5"><i class="fa-solid fa-plus"></i>Bulk Entry</a>
    </div>
    {!! Dairy::lineChart($trend) !!}
  </div>
  <div class="card">
    <h2 class="font-bold text-slate-800 mb-3"><i class="fa-solid fa-bell text-amber-500 mr-2"></i>Alerts</h2>
    @forelse($alerts as $a)
      <a href="{{ $a['url'] }}" class="flex gap-3 items-start p-3 rounded-lg mb-2 hover:opacity-80"
         style="background:{{ $a['type']==='danger'?'#fef2f2':($a['type']==='warning'?'#fffbeb':'#eff6ff') }}">
        <i class="fa-solid {{ $a['icon'] }} mt-0.5" style="color:{{ $a['type']==='danger'?'#dc2626':($a['type']==='warning'?'#d97706':'#2563eb') }}"></i>
        <span class="text-sm font-medium text-slate-700">{{ $a['text'] }}</span>
      </a>
    @empty
      <p class="text-sm text-green-700 bg-green-50 rounded-lg p-3"><i class="fa-solid fa-circle-check mr-2"></i>All good — no alerts today.</p>
    @endforelse
    <h2 class="font-bold text-slate-800 mt-5 mb-3"><i class="fa-solid fa-trophy text-yellow-500 mr-2"></i>Top Producers (30d)</h2>
    @forelse($top as $t)
      <div class="flex justify-between text-sm py-1.5 border-b border-slate-100">
        <span class="font-semibold text-slate-700">{{ $t->tag }} {{ $t->name? '· '.$t->name:'' }}</span>
        <span class="text-slate-500">{{ Dairy::num($t->total,0) }} L · avg {{ Dairy::num($t->avg_daily,1) }}/day</span>
      </div>
    @empty <p class="text-sm text-slate-400">No milk records yet.</p> @endforelse
  </div>
</div>
@endsection
