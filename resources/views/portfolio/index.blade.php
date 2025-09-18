@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->
<section class="hero-section">

    <div class="container">
        <a href="https://google.com" target="_blank">
        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">
        </a>
        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>

</section>

<section>
    <div class="flex-container">
        <nav>
            <div><a href="/projects" class="nav-link">Projects</a></div>
            <div><a href="/contact" class="nav-link">Contact</a></div>
        </nav>
    </div>
</section>

<!-- About Section -->

<section id="about" class="section">

    <div class="container">

        <h2 class="section-title">Information</h2>

        <!-- About content -->

        <p class="lead mb-4">{{ $portfolio['location'] }}</p>

        <h2 class="section-title">Skills</h2>
        @foreach ($portfolio['skills'] as $skill)
            <p class="lead mb-4">{{ $skill }}</p>
        @endforeach

        <h2 class="section-title">Education</h2>
        @foreach ($portfolio['education'] as $school => $edu)
            <p class="lead mb-4">{{ $edu }} : {{ $school }}</p>
        @endforeach


    </div>

</section>


@endsection