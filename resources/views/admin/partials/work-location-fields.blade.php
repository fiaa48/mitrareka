@php($location = $location ?? null)
<div class="field"><label>Nama kantor</label><input name="name" required value="{{ old('name',$location?->name) }}" placeholder="Contoh: Kantor Pusat"></div>
<div class="field"><label>Provinsi</label><input name="province" required value="{{ old('province',$location?->province) }}"></div>
<div class="field"><label>Kota/Kabupaten</label><input name="city" required value="{{ old('city',$location?->city) }}"></div>
<div class="field wide"><label>Alamat lengkap</label><input name="address" required value="{{ old('address',$location?->address) }}"></div>
<div class="field"><label>Latitude</label><input name="latitude" type="number" step="0.0000001" required value="{{ old('latitude',$location?->latitude) }}"></div>
<div class="field"><label>Longitude</label><input name="longitude" type="number" step="0.0000001" required value="{{ old('longitude',$location?->longitude) }}"></div>
<div class="field"><label>Radius absensi (meter)</label><input name="radius_meters" type="number" min="10" required value="{{ old('radius_meters',$location?->radius_meters ?? 100) }}"></div>
<input type="hidden" name="is_active" value="0"><label style="grid-column:span 3;font-weight:700"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$location?->is_active ?? true))> Lokasi aktif</label>
