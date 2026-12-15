@props([
    'name' => '',
    'value' => '',
])
<div data-row class="flex items-start gap-2">
  <textarea name="{{ $name }}[]" rows="2"
    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ $value }}</textarea>
  <button type="button" data-remove-row title="{{ __('versioning::versioning.remove_row') }}"
    aria-label="{{ __('versioning::versioning.remove_row') }}"
    class="mt-1 rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-400">&times;</button>
</div>
