<div class="bg-white p-4 rounded shadow">
    <div class="text-sm text-gray-500">{{ $label }}</div>
    <div class="text-2xl font-bold">{{ $value }}</div>
    @if(isset($delta))
        <div class="text-xs text-gray-400">{{ $delta }}</div>
    @endif
</div>