@props([
    'versions' => [],
])
<div class="space-y-3">
  @foreach ($versions as $version)
    @php
      if (isset($version['path'])) {
          $version = ikepu_tp\LaravelVersioning\app\Services\VersionFileService::getJson(base_path($version['path']));
      }
    @endphp
    <details class="group rounded-lg border border-slate-200 bg-white shadow-sm" @if ($loop->first) open @endif>
      <summary
        class="flex cursor-pointer list-none items-center justify-between px-4 py-3 font-medium hover:bg-slate-50">
        <span>{{ $version['version'] }}</span>
        <span class="flex items-center gap-3 text-sm font-normal text-slate-500">
          {{ $version['releaseDate'] ?? '' }}
          <svg class="h-4 w-4 transition group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor"
            aria-hidden="true">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
              clip-rule="evenodd" />
          </svg>
        </span>
      </summary>
      <div class="border-t border-slate-200 px-4 pb-4">
        @include('LaravelVersioning::version-detail', ['version' => $version])
      </div>
    </details>
  @endforeach
</div>
