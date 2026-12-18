@props([
    'versions' => [],
    'type' => 'version-list',
])
@extends('LaravelVersioning::layout')
@if (\ikepu_tp\LaravelVersioning\app\Services\FeedService::enabled())
  @push('head')
    <link rel="alternate" type="application/atom+xml" title="{{ \ikepu_tp\LaravelVersioning\app\Services\FeedService::title() }}" href="{{ \ikepu_tp\LaravelVersioning\app\Services\FeedService::feedUrl() }}">
  @endpush
@endif
@section('content')
  <h1 class="mb-6 text-2xl font-bold">{{ __('versioning::versioning.history') }}</h1>
  @include("LaravelVersioning::{$type}", ['versions' => $versions])
@endsection
