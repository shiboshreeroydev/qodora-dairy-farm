@extends('layouts.app')
@section('title','Settings')
@section('content')
@php use App\Support\Dairy; @endphp
<div class="card max-w-3xl">
  <h2 class="font-bold text-lg text-slate-800 mb-5"><i class="fa-solid fa-gear text-blue-600 mr-2"></i>Farm Settings</h2>
  <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">@csrf
    <div class="grid md:grid-cols-2 gap-5">
      <div><label class="lbl">Farm Name *</label><input name="farm_name" required value="{{ Dairy::setting('farm_name') }}" class="input"></div>
      <div><label class="lbl">Farm Phone</label><input name="farm_phone" value="{{ Dairy::setting('farm_phone') }}" class="input"></div>
      <div class="md:col-span-2"><label class="lbl">Farm Address</label><input name="farm_address" value="{{ Dairy::setting('farm_address') }}" class="input"></div>
      <div><label class="lbl">Currency Symbol *</label><input name="currency" required value="{{ Dairy::setting('currency') }}" class="input" placeholder="৳"></div>
      <div><label class="lbl">Default Milk Price / Litre *</label>
        <input type="number" step="0.01" min="0" name="default_milk_price" required value="{{ Dairy::setting('default_milk_price') }}" class="input"></div>
      <div><label class="lbl">Milking Sessions Per Day *</label><select name="sessions_per_day" class="input">
        <option value="2" @selected(Dairy::setting('sessions_per_day')=='2')>2 sessions</option>
        <option value="3" @selected(Dairy::setting('sessions_per_day')=='3')>3 sessions</option></select></div>
      <div><label class="lbl">Invoice Prefix *</label><input name="invoice_prefix" required value="{{ Dairy::setting('invoice_prefix') }}" class="input" placeholder="INV"></div>
      <div><label class="lbl">Farm Logo</label><input type="file" name="logo" accept="image/*" class="input">
        @if(Dairy::setting('logo'))<img src="{{ asset('storage/'.Dairy::setting('logo')) }}" class="h-12 mt-2" alt="">@endif</div>
    </div>
    <div class="flex justify-end mt-6"><button class="btn btn-green !px-6"><i class="fa-solid fa-floppy-disk"></i>Save Settings</button></div>
  </form>
</div>
@endsection
