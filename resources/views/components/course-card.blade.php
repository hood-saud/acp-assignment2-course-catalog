@props(['course'])

<article class="course-card">
    <div class="card-top">
        <span class="course-code">{{ $course->code }}</span>
        <span class="credits">{{ $course->credits }} credits</span>
    </div>
    <div class="card-body">
        <p class="eyebrow">{{ $course->category }}</p>
        <h3><a href="{{ route('courses.show', ['id' => $course->id]) }}">{{ $course->title }}</a></h3>
        <p class="description">{{ $course->summary }}</p>
    </div>
    <div class="card-bottom">
        <span><small>INSTRUCTOR</small>{{ $course->instructor->name }}</span>
        <a class="card-link" href="{{ route('courses.show', ['id' => $course->id]) }}" aria-label="View {{ $course->title }}"><span aria-hidden="true">↗</span></a>
    </div>
</article>
