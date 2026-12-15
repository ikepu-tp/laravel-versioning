@props([
    'title' => null,
])
@if (!empty($title))
  <h3 class="mb-2 mt-6 border-b border-slate-200 pb-1 text-base font-semibold text-slate-700">
    {{ __('versioning::versioning.' . $title) }}
  </h3>
@endif
