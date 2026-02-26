<div class="field relative">
    <input
        wire:model.live="value"
        id="{{ $this->id }}"
        name="{{ $this->name }}"
        type="{{ $this->type }}"
        placeholder="{{ $this->label ?? $this->placeholder }}"
        autocomplete="{{ $this->autocomplete }}"
        {{ $this->readonly ? 'readonly' : '' }}
        class="w-full px-4 py-4 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
    />
@if ($this->label)
    <label class="absolute top-1 left-4 text-xs text-gray-500">
        {{ $this->label }}
    </label>
@endif
    {{ $slot }}
</div>
