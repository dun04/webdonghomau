@csrf

@php
    $selectedCategoryId = old('category_id', data_get($product, 'category_id'));
    $selectedBrandId = old('brand_id', data_get($product, 'brand_id'));
    $productStatus = old('status', data_get($product, 'status'));
@endphp

<div class="form-grid">
    <x-form-input label="Tên sản phẩm" name="name" :value="$product->name" />
    <x-form-input label="Đường dẫn" name="slug" :value="$product->slug" />
    <x-form-input label="Mã SKU" name="sku" :value="$product->sku" />
    <x-form-input label="Giá" name="price" type="number" :value="$product->price" />
    <x-form-input label="Tồn kho" name="stock" type="number" :value="$product->stock" />
    <div class="form-group">
        <label for="category_id">Danh mục</label>
        <select id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($selectedCategoryId == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="brand_id">Thương hiệu</label>
        <select id="brand_id" name="brand_id" required>
            <option value="">-- Chọn thương hiệu --</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected((string) $selectedBrandId === (string) $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
        @error('brand_id')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="status">Trạng thái</label>
        <select id="status" name="status">
            <option value="draft" @selected($productStatus === 'draft')>Bản nháp</option>
            <option value="published" @selected($productStatus === 'published')>Đang bán</option>
        </select>
        @error('status')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="image">Hình ảnh</label>
        <input id="image" name="image" type="file">
        @error('image')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group" style="grid-column:1 / -1;">
        <label for="description">Mô tả</label>
        <textarea id="description" name="description">{{ old('description', data_get($product, 'description')) }}</textarea>
        @error('description')
            <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
        @enderror
    </div>
</div>

<div style="margin-top:20px;">
    <button class="ghost-btn" type="submit">Lưu sản phẩm</button>
</div>