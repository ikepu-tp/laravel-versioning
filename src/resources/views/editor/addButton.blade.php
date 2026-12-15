@props([
    'name' => '',
    'count' => 0,
])
<button type="button" data-add-row="{{ $name }}"
  class="inline-flex items-center gap-1 rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500">
  <span aria-hidden="true">+</span> {{ __('versioning::versioning.add_row') }}
</button>
