<div class="grid md:grid-cols-3 gap-4">
  <div><label class="lbl">Tag / ID *</label><input name="tag" required value="{{ old('tag',$a->tag??'') }}" class="input" placeholder="e.g. QDF-001"></div>
  <div><label class="lbl">Name</label><input name="name" value="{{ old('name',$a->name??'') }}" class="input" placeholder="e.g. Lalita"></div>
  <div><label class="lbl">Breed</label><input name="breed" value="{{ old('breed',$a->breed??'') }}" class="input" placeholder="Holstein Friesian / Sahiwal / Local"></div>
  <div><label class="lbl">Type *</label><select name="type" class="input">
    <option value="cow" @selected(($a->type??'cow')==='cow')>Cow</option>
    <option value="buffalo" @selected(($a->type??'')==='buffalo')>Buffalo</option></select></div>
  <div><label class="lbl">Gender *</label><select name="gender" class="input">
    <option value="female" @selected(($a->gender??'female')==='female')>Female</option>
    <option value="male" @selected(($a->gender??'')==='male')>Male</option></select></div>
  <div><label class="lbl">Status *</label><select name="status" class="input">
    @foreach(['milking','dry','pregnant','calf','sold','dead'] as $s)
      <option value="{{ $s }}" @selected(($a->status??'milking')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
  <div><label class="lbl">Date of Birth</label><input type="date" name="dob" value="{{ old('dob',$a->dob??'') }}" class="input"></div>
  <div><label class="lbl">Section / Shed</label><input name="section" value="{{ old('section',$a->section??'') }}" class="input" placeholder="Shed A"></div>
  <div><label class="lbl">Last Calving Date</label><input type="date" name="last_calving_date" value="{{ old('last_calving_date',$a->last_calving_date??'') }}" class="input"></div>
  <div><label class="lbl">Purchase Date</label><input type="date" name="purchase_date" value="{{ old('purchase_date',$a->purchase_date??'') }}" class="input"></div>
  <div><label class="lbl">Purchase Price ({{ \App\Support\Dairy::setting('currency') }})</label><input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price',$a->purchase_price??'') }}" class="input"></div>
  <div><label class="lbl">Photo</label><input type="file" name="photo" accept="image/*" class="input"></div>
  <div><label class="lbl">Mother Tag</label><input name="mother_tag" value="{{ old('mother_tag',$a->mother_tag??'') }}" class="input"></div>
  <div><label class="lbl">Father Tag</label><input name="father_tag" value="{{ old('father_tag',$a->father_tag??'') }}" class="input"></div>
  <div class="md:col-span-3"><label class="lbl">Notes</label><textarea name="notes" rows="2" class="input">{{ old('notes',$a->notes??'') }}</textarea></div>
</div>
