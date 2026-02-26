<div class="field relative">
    <label class="flex items-center gap-2 mt-3 text-sm text-gray-600">
        <input
            wire:model.live="value"
            id="{{ $this->id }}"
            name="{{ $this->name }}"
            value="{{ $this->value }}"
            {{ $this->readonly ? 'readonly' : '' }}
            type="checkbox"
            class="w-4 h-4 rounded border-gray-300"
        />
        <span>{{ $this->label }}</span>
    </label>
    {{ $slot }}
</div>
