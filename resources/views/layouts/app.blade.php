<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Browse a sample software engineering course catalog and meet its instructors.">
    <title>@yield('title', 'Course Catalog') | SENG 494</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('courses.index') }}" aria-label="Course Catalog home">
                <span class="brand-mark" aria-hidden="true">C<span>.</span></span>
                <span>Course Catalog<small>SOFTWARE ENGINEERING</small></span>
            </a>
            <nav aria-label="Main navigation">
                <a class="nav-link" href="{{ route('courses.index') }}">Browse courses <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>
    <main id="main-content" class="container">@yield('content')</main>
    <footer class="site-footer container">
        <span>SENG 494 · Assignment 2</span>
        <span>Sample catalog · Not an official university course listing</span>
    </footer>
</body>
</html>
