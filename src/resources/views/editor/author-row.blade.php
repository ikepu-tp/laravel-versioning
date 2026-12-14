@props([
    'key' => '__INDEX__',
    'author' => [],
])
@php
  $input = 'block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500';
@endphp
<div data-row class="relative rounded-md border border-slate-200 bg-slate-50 p-3">
  <button type="button" data-remove-row title="{{ __('versioning::versioning.remove_row') }}"
    aria-label="{{ __('versioning::versioning.remove_row') }}"
    class="absolute right-2 top-2 rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600 focus:outline-none focus:ring-2 focus:ring-red-400">&times;</button>
  <div class="grid gap-3 pr-8 sm:grid-cols-3">
    <label class="block text-xs text-slate-600">{{ __('versioning::versioning.author_name') }}
      <input type="text" name="authors[{{ $key }}][name]" class="{{ $input }} mt-1"
        value="{{ is_string($author) ? $author : $author['name'] ?? '' }}">
    </label>
    <label class="block text-xs text-slate-600">{{ __('versioning::versioning.homepage') }}
      <input type="url" name="authors[{{ $key }}][homepage]" class="{{ $input }} mt-1"
        value="{{ is_array($author) ? $author['homepage'] ?? '' : '' }}">
    </label>
    <label class="block text-xs text-slate-600">{{ __('versioning::versioning.email') }}
      <input type="email" name="authors[{{ $key }}][email]" class="{{ $input }} mt-1"
        value="{{ is_array($author) ? $author['email'] ?? '' : '' }}">
    </label>
  </div>
</div>
