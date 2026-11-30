@extends('layouts.app')

@section('title', 'Browse Courses')

@section('content')
    <section class="hero" aria-labelledby="page-title">
        <div>
            <p class="eyebrow"><span class="dot" aria-hidden="true"></span> EXPLORE. LEARN. BUILD.</p>
            <h1 id="page-title">Your next chapter<br>starts with a <em>course.</em></h1>
            <p class="hero-description">Explore software engineering, discover new ideas,<br class="desktop-break"> and get to know the people who teach them.</p>
        </div>
        <div class="hero-note">
            <span class="note-symbol" aria-hidden="true">✳</span>
            <p>Small steps.<br><strong>Big possibilities.</strong></p>
            <span class="note-rule"></span>
            <span>{{ $courses->count() }} courses · {{ $instructorCount }} instructors</span>
        </div>
    </section>

    <section class="catalog-section" aria-labelledby="catalog-heading">
        <div class="section-heading">
            <h2 id="catalog-heading">Explore the catalog <span>{{ $courses->count() }}</span></h2>
            <p>Find something that moves you forward.</p>
        </div>
        @if ($courses->isEmpty())
            <div class="empty-state">
                <h3>No courses available yet</h3>
                <p>Check back soon for new courses.</p>
            </div>
        @else
            <div class="course-grid">
                @foreach ($courses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
