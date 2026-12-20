@extends('layouts.app')
@section('title','Animals')
@section('content')
<div class="grid grid-cols-3 lg:grid-cols-6 gap-3">
  @foreach(['milking'=>'Milking','dry'=>'Dry','pregnant'=>'Pregnant','calf'=>'Calf','sold'=>'Sold','dead'=>'Dead'] as $k=>$label)
    <a href="{{ route('animals.index',['status'=>$k]) }}" class="card !py-3 text-center hover:ring-2 ring-blue-300">
      <div class="text-2xl font-extrabold text-slate-800">{{ $counts[$k]??0 }}</div>
      <div class="text-xs font-semibold text-slate-500 uppercase">{{ $label }}</div></a>
  @endforeach
</div>
<div class="card">
  <form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input name="search" value="{{ request('search') }}" placeholder="Search tag, name, breed…" class="input !w-64">
    <select name="status" class="input !w-40"><option value="">All Status</option>
      @foreach(['milking','dry','pregnant','calf','sold','dead'] as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select>
    <select name="type" class="input !w-36"><option value="">Cow + Buffalo</option>
      <option value="cow" @selected(request('type')==='cow')>Cow</option>
      <option value="buffalo" @selected(request('type')==='buffalo')>Buffalo</option></select>
    <select name="section" class="input !w-40"><option value="">All Sections</option>
      @foreach($sections as $sec)<option @selected(request('section')===$sec)>{{ $sec }}</option>@endforeach</select>
    <button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i>Filter</button>
    <span class="flex-1"></span>
    <button type="button" class="btn btn-green" onclick="openModal('addAnimal')"><i class="fa-solid fa-plus"></i>Add Animal</button>
  </form>
  <div class="overflow-x-auto"><table class="tbl">
    <thead><tr><th>Tag</th><th>Name</th><th>Breed</th><th>Type</th><th>Age</th><th>Status</th><th>Section</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse($animals as $a)
      <tr>
        <td class="font-bold text-blue-700"><a href="{{ route('animals.show',$a) }}">{{ $a->tag }}</a></td>
        <td>{{ $a->name??'—' }}</td><td>{{ $a->breed??'—' }}</td>
        <td class="capitalize">{{ $a->type }}</td><td>{{ $a->age??'—' }}</td>
        <td><span class="badge {{ $a->status==='milking'?'b-green':($a->status==='pregnant'?'b-pink':($a->status==='dry'?'b-amber':'b-gray')) }}">{{ ucfirst($a->status) }}</span></td>
        <td>{{ $a->section??'—' }}</td>
        <td class="whitespace-nowrap">
          <a class="btn btn-gray !px-2.5 !py-1" href="{{ route('animals.show',$a) }}" title="View"><i class="fa-solid fa-eye"></i></a>
          <button class="btn btn-primary !px-2.5 !py-1" onclick="openModal('editAnimal{{ $a->id }}')" title="Edit"><i class="fa-solid fa-pen"></i></button>
          @if(auth()->user()->canManage())
          <form method="POST" action="{{ route('animals.destroy',$a) }}" class="inline" onsubmit="return confirmDelete(this)">@csrf @method('DELETE')
            <button class="btn btn-red !px-2.5 !py-1" title="Delete"><i class="fa-solid fa-trash"></i></button></form>
          @endif
        </td>
      </tr>
    @empty <tr><td colspan="8" class="text-center text-slate-400 py-8">No animals found. Click “Add Animal”.</td></tr> @endforelse
    </tbody></table></div>
  <div class="mt-4">{{ $animals->links() }}</div>
</div>

@php $formFields=function($a=null){ return $a; }; @endphp
{{-- Add modal --}}
<div id="addAnimal" class="modal"><div class="modal-box wide">
  <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg">Add Animal</h3>
  <button onclick="closeModal('addAnimal')" class="text-slate-400 text-xl"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST" action="{{ route('animals.store') }}" enctype="multipart/form-data">@csrf
    @include('animals._form',['a'=>null])
    <div class="flex justify-end gap-2 mt-5"><button type="button" class="btn btn-gray" onclick="closeModal('addAnimal')">Cancel</button>
    <button class="btn btn-green"><i class="fa-solid fa-floppy-disk"></i>Save Animal</button></div>
  </form>
</div></div>
@foreach($animals as $a)
<div id="editAnimal{{ $a->id }}" class="modal"><div class="modal-box wide">
  <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg">Edit Animal — {{ $a->tag }}</h3>
  <button onclick="closeModal('editAnimal{{ $a->id }}')" class="text-slate-400 text-xl"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST" action="{{ route('animals.update',$a) }}" enctype="multipart/form-data">@csrf @method('PUT')
    @include('animals._form',['a'=>$a])
    <div class="flex justify-end gap-2 mt-5"><button type="button" class="btn btn-gray" onclick="closeModal('editAnimal{{ $a->id }}')">Cancel</button>
    <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i>Update</button></div>
  </form>
</div></div>
@endforeach
@endsection
