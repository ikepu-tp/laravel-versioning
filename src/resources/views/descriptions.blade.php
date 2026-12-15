@props([
    'title' => null,
    'items' => null,
])
@if (is_array($items))
  @include('LaravelVersioning::title', ['title' => $title])
  <ul class="list-disc space-y-1 pl-6 leading-relaxed">
    @foreach ($items as $item)
      <li>{{ $item }}</li>
    @endforeach
  </ul>
@endif
