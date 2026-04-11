@csrf

@php
    $brandStatus = old('status', data_get($brand, 'status'));
@endphp

<div class="form-grid">
    <x-form-input label="Name" name="name" :value="$brand->name" />
    <x-form-input label="Slug" name="slug" :value="$brand->slug" />
    <x-form-input label="Quốc gia" name="country" :value="$brand->country" />
    <x-form-input label="Dòng chính" name="line" :value="$brand->line" />

    <div class="form-group">
        <label for="status">Trạng thái</label>
        <select id="status" name="status">
            <option value="draft" @selected($brandStatus === 'draft')>Bản nháp</option>
            <option value="published" @selected($brandStatus === 'published')>Đang hiển thị</option>
        </select>
        @error('status')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group" style="grid-column:1 / -1;">
        <label for="note">Mô tả ngắn</label>
        <textarea id="note" name="note">{{ old('note', data_get($brand, 'note')) }}</textarea>
        @error('note')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
</div>

<div style="margin-top:20px;">
    <button class="ghost-btn" type="submit">Lưu thương hiệu</button>
</div>
