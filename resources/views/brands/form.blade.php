@csrf

@php
    $brandStatus = old('status', data_get($brand, 'status'));
    $brandImageUrl = data_get($brand, 'image_url', '');
@endphp

<div class="form-grid">
    <x-form-input label="Tên thương hiệu" name="name" :value="$brand->name" />
    <x-form-input label="Đường dẫn" name="slug" :value="$brand->slug" />
    <x-form-input label="Quốc gia" name="country" :value="$brand->country" />
    <x-form-input label="Dòng chính" name="line" :value="$brand->line" />

    <div class="form-group">
        <label for="image">Ảnh thương hiệu</label>
        <input id="image" name="image" type="file" accept="image/*">
        <p class="muted-note" style="margin-top:6px;">Chọn ảnh logo/thương hiệu (jpg, png, webp...).</p>
        @error('image')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>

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

    @if ($brandImageUrl !== '')
        <div class="form-group" style="grid-column:1 / -1;">
            <label>Ảnh hiện tại</label>
            <div style="display:flex;align-items:center;gap:12px;padding:10px 12px;border:1px solid var(--line);border-radius:12px;background:rgba(255,255,255,.75);">
                <img src="{{ $brandImageUrl }}" alt="{{ $brand->name }}" style="width:64px;height:64px;border-radius:10px;object-fit:cover;border:1px solid rgba(36,87,245,.2);background:#fff;">
                <p class="muted-note" style="margin:0;">Tải ảnh mới nếu bạn muốn thay thế ảnh hiện tại.</p>
            </div>
        </div>
    @endif
</div>

<div style="margin-top:20px;">
    <button class="ghost-btn" type="submit">Lưu thương hiệu</button>
</div>
