@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
    <section class="not-found">
        <p class="eyebrow">404 · PAGE NOT FOUND</p>
        <h1>A little off course.</h1>
        <p>The page or course you requested could not be found.</p>
        <a class="button" href="{{ route('courses.index') }}">Browse all courses →</a>
    </section>
@endsection
