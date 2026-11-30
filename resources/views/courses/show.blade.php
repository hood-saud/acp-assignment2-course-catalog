@extends('layouts.app')

@section('title', $course->title)

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('courses.index') }}">All courses</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $course->code }}</span>
    </nav>
    <section class="detail-hero">
        <p class="eyebrow">{{ $course->category }}</p>
        <h1>{{ $course->title }}</h1>
        <p>{{ $course->summary }}</p>
        <div class="detail-tags">
            <span>{{ $course->code }}</span>
            <span>{{ $course->credits }} credits</span>
            <span>{{ $course->level }}</span>
        </div>
    </section>

    <div class="detail-grid">
        <section class="about-course" aria-labelledby="about-heading">
            <p class="eyebrow">THE BIG PICTURE</p>
            <h2 id="about-heading">About this course</h2>
            <p>{{ $course->description }}</p>
            <h3>What you will learn</h3>
            @if (count($course->learning_outcomes) > 0)
                <ul class="outcomes">
                    @foreach ($course->learning_outcomes as $outcome)
                        <li>{{ $outcome }}</li>
                    @endforeach
                </ul>
            @else
                <p>Learning outcomes will be announced soon.</p>
            @endif
            <a class="back-link" href="{{ route('courses.index') }}">← Back to all courses</a>
        </section>
        <aside class="instructor-panel" aria-labelledby="instructor-heading">
            <p class="eyebrow">MEET YOUR INSTRUCTOR</p>
            <span class="instructor-icon" aria-hidden="true">{{ $course->instructor->initials }}</span>
            <h2 id="instructor-heading">{{ $course->instructor->name }}</h2>
            <p class="specialty">{{ $course->instructor->specialty }}</p>
            <p>{{ $course->instructor->bio }}</p>
            <div class="instructor-meta">
                <span>Department</span><strong>Software Engineering</strong>
                <span>Courses in this catalog</span><strong>{{ $course->instructor->courses_count }}</strong>
            </div>
        </aside>
    </div>
@endsection
