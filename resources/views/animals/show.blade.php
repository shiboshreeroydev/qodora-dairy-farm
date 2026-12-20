@extends('layouts.app')
@section('title','Animal '.$animal->tag)
@section('content')
@php use App\Support\Dairy; @endphp
<div class="card flex flex-wrap gap-5 items-center">
  @if($animal->photo)<img src="{{ asset('storage/'.$animal->photo) }}" class="w-24 h-24 rounded-xl object-cover" alt="">
  @else <span class="kpi-icon !w-24 !h-24 !text-4xl" style="background:#dbeafe;color:#2563eb"><i class="fa-solid fa-cow"></i></span>@endif
  <div class="flex-1 min-w-[220px]">
    <h2 class="text-2xl font-extrabold text-slate-800">{{ $animal->tag }} {{ $animal->name? '· '.$animal->name:'' }}
      <span class="badge {{ $animal->status==='milking'?'b-green':'b-amber' }} align-middle">{{ ucfirst($animal->status) }}</span></h2>
    <p class="text-sm text-slate-500 capitalize">{{ $animal->type }} · {{ $animal->breed??'—' }} · {{ $animal->gender }}
      · Age {{ $animal->age??'—' }} · {{ $animal->section??'No section' }}
      @if($summary['dim']!==null) · {{ $summary['dim'] }} days in milk @endif</p>
    <p class="text-sm text-slate-500">Mother: {{ $animal->mother_tag??'—' }} · Father: {{ $animal->father_tag??'—' }}
      @if($animal->purchase_price) · Purchased {{ Dairy::money($animal->purchase_price) }} @endif</p>
    @if($animal->notes)<p class="text-sm text-slate-600 mt-1">{{ $animal->notes }}</p>@endif
  </div>
  <div class="grid grid-cols-3 gap-3 text-center">
    <div class="bg-slate-50 rounded-xl px-4 py-3"><div class="text-xs text-slate-500 font-semibold">TODAY</div>
      <div class="font-extrabold text-lg">{{ $summary['today']? Dairy::num($summary['today']->total,1).' L':'—' }}</div></div>
    <div class="bg-slate-50 rounded-xl px-4 py-3"><div class="text-xs text-slate-500 font-semibold">30-DAY TOTAL</div>
      <div class="font-extrabold text-lg">{{ Dairy::num($summary['total30'],0) }} L</div></div>
    <div class="bg-slate-50 rounded-xl px-4 py-3"><div class="text-xs text-slate-500 font-semibold">AVG / DAY</div>
      <div class="font-extrabold text-lg">{{ Dairy::num($summary['avg30'],1) }} L</div></div>
  </div>
</div>

<div class="card">
  <div class="flex flex-wrap gap-2 mb-4" id="tabs">
    @foreach(['milk'=>'Milk History','breeding'=>'Breeding','health'=>'Health','weight'=>'Weight & Score'] as $k=>$label)
      <button class="btn {{ $k==='milk'?'btn-primary':'btn-gray' }}" data-tab="{{ $k }}" onclick="showTab('{{ $k }}',this)">{{ $label }}</button>
    @endforeach
  </div>
  <div id="tab-milk">
    {!! Dairy::lineChart($chart) !!}
    <div class="overflow-x-auto mt-3"><table class="tbl">
      <thead><tr><th>Date</th><th>1st (L)</th><th>2nd (L)</th><th>3rd (L)</th><th>Total</th><th>Status</th></tr></thead><tbody>
      @forelse($records as $m)<tr><td>{{ $m->record_date }}</td><td>{{ $m->session1??'—' }}</td><td>{{ $m->session2??'—' }}</td>
        <td>{{ $m->session3??'—' }}</td><td class="font-bold">{{ Dairy::num($m->total,1) }}</td>
        <td><span class="badge {{ $m->status==='complete'?'b-green':'b-amber' }}">{{ ucfirst($m->status) }}</span></td></tr>
      @empty<tr><td colspan="6" class="text-center text-slate-400 py-6">No milk records yet.</td></tr>@endforelse
      </tbody></table></div>
  </div>
  <div id="tab-breeding" class="hidden"><div class="overflow-x-auto"><table class="tbl">
    <thead><tr><th>Date</th><th>Event</th><th>Sire</th><th>Result</th><th>Expected Calving</th><th>Notes</th></tr></thead><tbody>
    @forelse($breeding as $b)<tr><td>{{ $b->event_date }}</td><td class="capitalize">{{ str_replace('_',' ',$b->event_type) }}</td>
      <td>{{ $b->sire??'—' }}</td><td>{{ $b->result??'—' }}</td><td>{{ $b->expected_calving_date??'—' }}</td><td>{{ $b->notes??'' }}</td></tr>
    @empty<tr><td colspan="6" class="text-center text-slate-400 py-6">No breeding records.</td></tr>@endforelse
    </tbody></table></div></div>
  <div id="tab-health" class="hidden"><div class="overflow-x-auto"><table class="tbl">
    <thead><tr><th>Date</th><th>Type</th><th>Title</th><th>Medicine</th><th>Withdrawal</th><th>Next Due</th></tr></thead><tbody>
    @forelse($health as $h)<tr><td>{{ $h->record_date }}</td><td class="capitalize">{{ $h->record_type }}</td><td>{{ $h->title }}</td>
      <td>{{ $h->medicine??'—' }}</td><td>{{ $h->withdrawal_days? $h->withdrawal_days.' days':'—' }}</td><td>{{ $h->next_due_date??'—' }}</td></tr>
    @empty<tr><td colspan="6" class="text-center text-slate-400 py-6">No health records.</td></tr>@endforelse
    </tbody></table></div></div>
  <div id="tab-weight" class="hidden">
    {!! Dairy::barChart($weightChart) !!}
    <div class="grid md:grid-cols-2 gap-5 mt-3">
      <table class="tbl"><thead><tr><th>Weight Date</th><th>kg</th></tr></thead><tbody>
        @forelse($weights->reverse() as $w)<tr><td>{{ $w->record_date }}</td><td class="font-bold">{{ $w->weight_kg }}</td></tr>
        @empty<tr><td colspan="2" class="text-slate-400">No weight records.</td></tr>@endforelse</tbody></table>
      <table class="tbl"><thead><tr><th>BCS Date</th><th>Score</th><th>Scorer</th></tr></thead><tbody>
        @forelse($scores as $s)<tr><td>{{ $s->score_date }}</td><td class="font-bold">{{ $s->score }}</td><td>{{ $s->scorer??'—' }}</td></tr>
        @empty<tr><td colspan="3" class="text-slate-400">No body scores.</td></tr>@endforelse</tbody></table>
    </div>
  </div>
</div>
@push('scripts')<script>
function showTab(k,btn){['milk','breeding','health','weight'].forEach(t=>document.getElementById('tab-'+t).classList.toggle('hidden',t!==k));
 document.querySelectorAll('#tabs button').forEach(b=>{b.classList.remove('btn-primary');b.classList.add('btn-gray');});
 btn.classList.remove('btn-gray');btn.classList.add('btn-primary');}
</script>@endpush
@endsection
