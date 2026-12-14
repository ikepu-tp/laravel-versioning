@props([
    'versions' => [],
    'type' => 'version-list',
])
@extends('LaravelVersioning::layout')
@section('content')
  <h1 class="mb-6 text-2xl font-bold">{{ __('versioning::versioning.history') }}</h1>
  @include("LaravelVersioning::{$type}", ['versions' => $versions])
@endsection
