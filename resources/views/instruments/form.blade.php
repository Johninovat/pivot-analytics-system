<div class="form-grid two">
    <div class="form-group"><label>Symbol / Kode</label><input type="text" name="symbol" value="{{ old('symbol',$instrument->symbol ?? '') }}" placeholder="XAUUSD" required></div>
    <div class="form-group"><label>Nama Instrumen</label><input type="text" name="name" value="{{ old('name',$instrument->name ?? '') }}" placeholder="Gold / US Dollar" required></div>
</div>
<div class="form-grid two">
    <div class="form-group"><label>Jenis Market</label><select name="market_type" required>@foreach(['Forex','Commodity','Index','Crypto','Stock'] as $type)<option value="{{ $type }}" @selected(old('market_type',$instrument->market_type ?? '')===$type)>{{ $type }}</option>@endforeach</select></div>
    <div class="form-group"><label>Mata Uang</label><input type="text" name="currency" value="{{ old('currency',$instrument->currency ?? 'USD') }}" maxlength="10" required></div>
</div>
<div class="form-group"><label>Deskripsi</label><textarea name="description" rows="4" placeholder="Keterangan instrumen...">{{ old('description',$instrument->description ?? '') }}</textarea></div>
<label class="checkbox-row"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$instrument->is_active ?? true))> Instrumen aktif dan dapat dipilih pada kalkulator</label>
