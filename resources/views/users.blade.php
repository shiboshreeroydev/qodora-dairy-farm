@extends('layouts.app')
@section('title','Users & Roles')
@section('content')
<div class="card">
  <div class="flex items-center mb-4"><h2 class="font-bold text-slate-800 flex-1">System Users</h2>
    <button class="btn btn-green" onclick="openModal('addUser')"><i class="fa-solid fa-user-plus"></i>Add User</button></div>
  <p class="text-sm text-slate-500 mb-4"><strong>Admin</strong> — full access incl. users/settings ·
    <strong>Manager</strong> — all farm operations incl. delete/invoice ·
    <strong>Staff</strong> — daily entry (milk, sales, records), no delete.</p>
  <div class="overflow-x-auto"><table class="tbl">
    <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead><tbody>
    @foreach($users as $u)<tr><td class="font-bold">{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->phone??'—' }}</td>
      <td><span class="badge {{ $u->role==='admin'?'b-red':($u->role==='manager'?'b-blue':'b-gray') }}">{{ ucfirst($u->role) }}</span></td>
      <td><span class="badge {{ $u->is_active?'b-green':'b-red' }}">{{ $u->is_active?'Active':'Inactive' }}</span></td>
      <td class="whitespace-nowrap">
        <button class="btn btn-primary !px-2.5 !py-1" onclick="openModal('editUser{{ $u->id }}')"><i class="fa-solid fa-pen"></i></button>
        @if($u->id!==auth()->id())
        <form method="POST" action="{{ route('users.destroy',$u) }}" class="inline" onsubmit="return confirmDelete(this)">@csrf @method('DELETE')
          <button class="btn btn-red !px-2.5 !py-1"><i class="fa-solid fa-trash"></i></button></form>@endif
      </td></tr>@endforeach
    </tbody></table></div>
</div>
<div id="addUser" class="modal"><div class="modal-box">
  <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg">Add User</h3>
  <button onclick="closeModal('addUser')" class="text-slate-400 text-xl"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST" action="{{ route('users.store') }}">@csrf @include('users_form',['u'=>null])
    <div class="flex justify-end gap-2 mt-5"><button type="button" class="btn btn-gray" onclick="closeModal('addUser')">Cancel</button>
    <button class="btn btn-green">Create User</button></div></form></div></div>
@foreach($users as $u)
<div id="editUser{{ $u->id }}" class="modal"><div class="modal-box">
  <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg">Edit — {{ $u->name }}</h3>
  <button onclick="closeModal('editUser{{ $u->id }}')" class="text-slate-400 text-xl"><i class="fa-solid fa-xmark"></i></button></div>
  <form method="POST" action="{{ route('users.update',$u) }}">@csrf @method('PUT') @include('users_form',['u'=>$u])
    <div class="flex justify-end gap-2 mt-5"><button type="button" class="btn btn-gray" onclick="closeModal('editUser{{ $u->id }}')">Cancel</button>
    <button class="btn btn-primary">Update User</button></div></form></div></div>
@endforeach
@endsection
