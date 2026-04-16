@csrf

@php
    $categoryStatus = old('status', data_get($category, 'status'));
@endphp

<div class="form-grid">
    <x-form-input label="Tên danh mục" name="name" :value="$category->name" />
    <x-form-input label="Đường dẫn" name="slug" :value="$category->slug" />
    <div class="form-group">
        <label for="status">Trạng thái</label>
        <select id="status" name="status">
            <option value="draft" @selected($categoryStatus === 'draft')>Bản nháp</option>
            <option value="published" @selected($categoryStatus === 'published')>Đang bán</option>
        </select>
        @error('status')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group" style="grid-column:1 / -1;">
        <label for="description">Mô tả</label>
        <textarea id="description" name="description">{{ old('description', data_get($category, 'description')) }}</textarea>
        @error('description')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
</div>

<div style="margin-top:20px;">
    <button class="ghost-btn" type="submit">Lưu danh mục</button>
</div>