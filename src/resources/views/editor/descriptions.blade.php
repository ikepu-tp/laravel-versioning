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
<div class="mt-2">
  @include('LaravelVersioning::editor.addButton', ['name' => $name])
</div>
