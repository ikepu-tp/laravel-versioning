@props([
    'version' => [
        'version' => null,
        'releaseDate' => now()->format('Y-m-d'),
        'createdDate' => now()->format('Y-m-d'),
        'authors' => [],
        'url' => [],
        'description' => [],
        'newFeatures' => [],
        'changedFeatures' => [],
        'deletedFeatures' => [],
        'notice' => [],
        'security' => [],
        'futurePlans' => [],
        'note' => [],
        'draft' => false,
        'publishAt' => null,
    ],
])
@extends('LaravelVersioning::layout')
@section('content')
  @php
    $input = 'block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500';
    $isNew = is_null($version['version']);
  @endphp
  <a href="{{ route('version.editor.index') }}" class="text-sm text-indigo-600 hover:underline">&larr;
    {{ __('versioning::versioning.back') }}</a>
  <h1 class="mb-6 mt-3 text-2xl font-bold">{{ $version['version'] ?: __('versioning::versioning.add_new') }}</h1>
  @if (session('status'))
    <div role="status" class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
      {{ session('status') }}
    </div>
  @endif
  @if ($errors->any())
    <div role="alert" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  <form id="versioning-form"
    action="{{ $isNew ? route('version.editor.store') : route('version.editor.update', ['editor' => $version['version']]) }}"
    method="post" class="space-y-6 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    @csrf
    @if ($isNew)
      @method('POST')
      <fieldset>
        <legend class="mb-2 text-sm font-medium text-slate-700">{{ __('versioning::versioning.version_type') }}</legend>
        <div class="grid grid-cols-3 gap-2">
          @foreach (['major' => 'メジャー', 'minor' => 'マイナー', 'patch' => 'パッチ'] as $type => $label)
            <label
              class="flex cursor-pointer items-center justify-center rounded-md border border-slate-300 px-3 py-2 text-sm has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50 has-[:checked]:text-indigo-700">
              <input type="radio" name="version_type" value="{{ $type }}" class="sr-only"
                @checked($type === 'major')>
              {{ $label }}
            </label>
          @endforeach
        </div>
      </fieldset>
    @else
      @method('PUT')
    @endif
    <div class="grid gap-4 sm:grid-cols-2">
      <label class="block text-sm font-medium text-slate-700">{{ __('versioning::versioning.created at') }}
        <input type="date" name="createdDate" class="{{ $input }} mt-1" value="{{ $version['createdDate'] }}"
          required>
      </label>
      <label class="block text-sm font-medium text-slate-700">{{ __('versioning::versioning.released at') }}
        <input type="date" name="releaseDate" class="{{ $input }} mt-1" value="{{ $version['releaseDate'] }}"
          required>
      </label>
    </div>
    @unless (in_array('draft', config('versioning.except', [])) && in_array('publishAt', config('versioning.except', [])))
      <fieldset class="grid gap-4 rounded-md border border-slate-200 p-4 sm:grid-cols-2">
        <legend class="px-2 text-sm font-medium text-slate-700">{{ __('versioning::versioning.publication') }}</legend>
        @unless (in_array('draft', config('versioning.except', [])))
          <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
            <input type="checkbox" name="draft" value="1" @checked($version['draft'] ?? false)>
            {{ __('versioning::versioning.draft') }}
          </label>
        @endunless
        @unless (in_array('publishAt', config('versioning.except', [])))
          <label class="block text-sm font-medium text-slate-700">{{ __('versioning::versioning.publish at') }}
            <input type="datetime-local" name="publishAt" class="{{ $input }} mt-1"
              value="{{ $version['publishAt'] ?? '' }}">
          </label>
        @endunless
      </fieldset>
    @endunless
    <div>
      @include('LaravelVersioning::title', ['title' => 'authors'])
      <div data-list="authors" class="space-y-2">
        @foreach ($version['authors'] as $key => $author)
          @include('LaravelVersioning::editor.author-row', ['key' => $key, 'author' => $author])
        @endforeach
      </div>
      <template data-template="authors">
        @include('LaravelVersioning::editor.author-row', ['key' => '__INDEX__', 'author' => []])
      </template>
      <div class="mt-2">
        @include('LaravelVersioning::editor.addButton', ['name' => 'authors'])
      </div>
    </div>
    <div>
      @include('LaravelVersioning::title', ['title' => 'URL'])
      <div data-list="url" class="space-y-2">
        @foreach ($version['url'] as $url)
          <div data-row class="flex items-center gap-2">
            <input type="url" name="url[]" class="{{ $input }}" value="{{ $url }}">
            <button type="button" data-remove-row aria-label="{{ __('versioning::versioning.remove_row') }}"
              class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600">&times;</button>
          </div>
        @endforeach
      </div>
      <template data-template="url">
        <div data-row class="flex items-center gap-2">
          <input type="url" name="url[]" class="{{ $input }}" value="">
          <button type="button" data-remove-row aria-label="{{ __('versioning::versioning.remove_row') }}"
            class="rounded-md p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-600">&times;</button>
        </div>
      </template>
      <div class="mt-2">
        @include('LaravelVersioning::editor.addButton', ['name' => 'url'])
      </div>
    </div>
    <div>
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'description',
          'items' => $version['description'],
          'name' => 'description',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'newFeatures',
          'items' => $version['newFeatures'],
          'name' => 'newFeatures',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'changedFeatures',
          'items' => $version['changedFeatures'],
          'name' => 'changedFeatures',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'deletedFeatures',
          'items' => $version['deletedFeatures'],
          'name' => 'deletedFeatures',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'notice',
          'items' => $version['notice'],
          'name' => 'notice',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'security',
          'items' => $version['security'],
          'name' => 'security',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'futurePlans',
          'items' => $version['futurePlans'],
          'name' => 'futurePlans',
      ])
      @include('LaravelVersioning::editor.descriptions', [
          'title' => 'note',
          'items' => $version['note'],
          'name' => 'note',
      ])
    </div>
    <div class="flex justify-end border-t border-slate-200 pt-4">
      <button type="submit"
        class="rounded-md bg-indigo-600 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        {{ __('versioning::versioning.save') }}
      </button>
    </div>
  </form>
@endsection
@push('scripts')
  <script>
    (function() {
      var form = document.getElementById('versioning-form');
      if (!form) return;
      var counter = Date.now();
      form.addEventListener('click', function(e) {
        var add = e.target.closest('[data-add-row]');
        if (add) {
          var name = add.getAttribute('data-add-row');
          var tpl = form.querySelector('template[data-template="' + name + '"]');
          var list = form.querySelector('[data-list="' + name + '"]');
          var html = tpl.innerHTML.replace(/__INDEX__/g, String(counter++));
          list.insertAdjacentHTML('beforeend', html);
          var field = list.lastElementChild.querySelector('textarea, input');
          if (field) field.focus();
          return;
        }
        var rm = e.target.closest('[data-remove-row]');
        if (rm) rm.closest('[data-row]').remove();
      });
    })();
  </script>
@endpush
