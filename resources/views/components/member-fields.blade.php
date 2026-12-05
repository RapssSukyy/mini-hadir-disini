@props(['member' => null])
<label for="member-code">Kode anggota
    <input id="member-code" name="code" maxlength="30" value="{{ old('code', $member?->code) }}" required @error('code') aria-invalid="true" @enderror>
</label>
<label for="member-name">Nama lengkap
    <input id="member-name" name="name" maxlength="100" value="{{ old('name', $member?->name) }}" required @error('name') aria-invalid="true" @enderror>
</label>
<label for="member-role">Jabatan <span class="optional">(opsional)</span>
    <input id="member-role" name="role" maxlength="100" value="{{ old('role', $member?->role) }}" @error('role') aria-invalid="true" @enderror>
</label>
