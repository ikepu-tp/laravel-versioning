@props([
    'title' => null,
    'items' => [],
    'name' => '',
])
@include('LaravelVersioning::title', ['title' => $title])
<div data-list="{{ $name }}" class="space-y-2">
  @foreach ($items as $item)
    @include('LaravelVersioning::editor.row', ['name' => $name, 'value' => $item])
  @endforeach
</div>
<template data-template="{{ $name }}">
  @include('LaravelVersioning::editor.row', ['name' => $name, 'value' => ''])
</template>
@if (config('versioning.markdown', true))
  <p class="mt-1 text-xs text-slate-500">{{ __('versioning::versioning.markdown_hint') }}</p>
@endif
<div class="mt-2">
  @include('LaravelVersioning::editor.addButton', ['name' => $name])
</div>
