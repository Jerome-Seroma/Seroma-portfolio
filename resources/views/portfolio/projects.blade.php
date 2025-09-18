@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - project')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <h1 class="display-4 mb-3">{{ 'Projects' }}</h1>

    </div>

</section>


<!-- Projects Section -->

<section id="projects" class="section bg-light">

    <div class="container">

        <h2 class="section-title">My Projects</h2>

        <!-- Projects content -->
        @foreach ($portfolio['projects'] as $key => $titles)
            @foreach ($titles as $desc)
                <p class="lead mb-4">{{ $desc}}</p>
            @endforeach
        @endforeach

    </div>

</section>


</section>
<section class="section">

    <nav>
        <div><a href="/portfolio" class="nav-link">Home</a></div>
        <div><a href="/about" class="nav-link">About</a></div>
        <div><a href="/contact" class="nav-link">Contact</a></div>
    </nav>

</section>
@endsection
