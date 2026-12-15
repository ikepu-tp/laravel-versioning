@props([
    'version' => [
        'version' => null,
        'releaseDate' => null,
        'createdDate' => null,
        'authors' => null,
        'url' => null,
        'description' => null,
        'newFeatures' => null,
        'changedFeatures' => null,
        'deletedFeatures' => null,
        'notice' => null,
        'security' => null,
        'futurePlans' => null,
        'note' => null,
    ],
])
@extends('LaravelVersioning::layout')
@section('content')
  <a href="{{ route('version.index') }}" class="text-sm text-indigo-600 hover:underline">&larr;
    {{ __('versioning::versioning.back') }}</a>
  <article class="mt-3 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
    <h1 class="text-2xl font-bold">{{ $version['version'] }}</h1>
    @include('LaravelVersioning::version-detail', ['version' => $version])
  </article>
@endsection
