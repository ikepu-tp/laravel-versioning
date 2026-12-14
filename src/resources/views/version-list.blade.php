@props([
    'versions' => [],
])
<ul class="divide-y divide-slate-200 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
  @foreach ($versions as $version)
    @php
      if (isset($version['path'])) {
          $version = ikepu_tp\LaravelVersioning\app\Services\VersionFileService::getJson(base_path($version['path']));
      }
    @endphp
    <li>
      <a href="{{ route('version.show', ['version' => $version['version']]) }}"
        class="flex items-center justify-between px-4 py-3 transition hover:bg-slate-50 focus:bg-slate-50 focus:outline-none">
        <span class="font-medium text-indigo-700">{{ $version['version'] }}</span>
        <span class="text-sm text-slate-500">{{ $version['releaseDate'] ?? '' }}</span>
      </a>
    </li>
  @endforeach
</ul>
