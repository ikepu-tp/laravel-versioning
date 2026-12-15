@props([
    'title' => null,
    'items' => null,
    'block' => false,
])
@if (is_array($items))
  @include('LaravelVersioning::title', ['title' => $title])
  <ul class="list-disc space-y-1 pl-6 leading-relaxed">
    @foreach ($items as $item)
      <li class="versioning-markdown">{{ \ikepu_tp\LaravelVersioning\app\Services\MarkdownService::render($item, $block) }}</li>
    @endforeach
  </ul>
@endif
