<div class="grid md:grid-cols-2 gap-4">
  <div><label class="lbl">Name *</label><input name="name" required value="{{ $u->name??'' }}" class="input"></div>
  <div><label class="lbl">Email *</label><input type="email" name="email" required value="{{ $u->email??'' }}" class="input"></div>
  <div><label class="lbl">Phone</label><input name="phone" value="{{ $u->phone??'' }}" class="input"></div>
  <div><label class="lbl">Role *</label><select name="role" class="input">
    @foreach(['admin','manager','staff'] as $r)<option value="{{ $r }}" @selected(($u->role??'staff')===$r)>{{ ucfirst($r) }}</option>@endforeach</select></div>
  <div><label class="lbl">Password {{ $u?'(leave blank to keep)':'*' }}</label>
    <input type="password" name="password" @if(!$u) required @endif class="input"></div>
  @if($u)<div class="flex items-end pb-2"><label class="flex items-center gap-2 text-sm font-semibold">
    <input type="checkbox" name="is_active" value="1" @checked($u->is_active)> Active account</label></div>@endif
</div>
