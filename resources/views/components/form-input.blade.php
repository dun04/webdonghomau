@props(['label', 'name', 'type' => 'text', 'value' => null])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" {{ $attributes }}>
    @error($name)
        <div class="alert alert-danger" style="margin-top:10px;">{{ $message }}</div>
    @enderror
</div>