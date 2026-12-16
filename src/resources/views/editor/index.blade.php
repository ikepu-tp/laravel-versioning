@props([
    'versions' => [],
    'type' => 'version-list',
])
@extends('LaravelVersioning::layout')
@section('content')
  @if (config('versioning.storage') === 'database')
    <div class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ __('versioning::versioning.db_mode_notice') }}</div>
  @endif
  <div class="mb-6 flex items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">{{ __('versioning::versioning.editor') }}</h1>
    <a href="{{ route('version.editor.create') }}"
      class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
      + {{ __('versioning::versioning.add_new') }}
    </a>
  </div>
  <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
      <thead class="bg-slate-50 text-left text-slate-600">
        <tr>
          <th class="px-4 py-3 font-medium">{{ __('versioning::versioning.version') }}</th>
          <th class="px-4 py-3 font-medium">{{ __('versioning::versioning.released at') }}</th>
          <th class="px-4 py-3 font-medium">{{ __('versioning::versioning.status') }}</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @foreach ($versions as $version)
          @php
            if (isset($version['path'])) {
                $version = ikepu_tp\LaravelVersioning\app\Services\VersionFileService::getJson(base_path($version['path']));
            }
          @endphp
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 font-medium">{{ $version['version'] }}</td>
            <td class="px-4 py-3 text-slate-500">{{ $version['releaseDate'] ?? '' }}</td>
            @php
              $state = ikepu_tp\LaravelVersioning\app\Services\VersionFileService::publishState($version);
            @endphp
            <td class="px-4 py-3">
              <span
                class="rounded-full px-2 py-0.5 text-xs {{ $state === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ __('versioning::versioning.state_' . $state) }}
                @if ($state === 'scheduled')
                  ({{ $version['publishAt'] }})
                @endif
              </span>
            </td>
            <td class="space-x-3 px-4 py-3 text-right">
              <a class="text-indigo-600 hover:underline"
                href="{{ route('version.editor.show', ['editor' => $version['version']]) }}">{{ __('versioning::versioning.detail') }}</a>
              <a class="text-indigo-600 hover:underline"
                href="{{ route('version.editor.edit', ['editor' => $version['version']]) }}">{{ __('versioning::versioning.edit') }}</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <p class="mt-4 text-sm">
    <a href="{{ route('version.index') }}" class="text-indigo-600 hover:underline">{{ __('versioning::versioning.history') }}</a>
  </p>
@endsection
