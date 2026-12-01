@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Dubaicrest offers Gulf Campus Skills Diagnostic, Business Analytics Coaching, Trade Policy Review Block, Academic City Lab Studio, Graduate Gulf Cohort, and Dean Progress Review across Dubai, Sharjah, Abu Dhabi corridor, Jebel Ali & UAE Metro.</p>
        <div class="grid-3">
            @foreach([
                ['gulf-campus-skills-diagnostic','Gulf Campus Skills Diagnostic','https://images.unsplash.com/photo-1512453979678-79ea88e0a8f0?auto=format&fit=crop&w=1600&q=80'],
                ['business-analytics-coaching','Business Analytics Coaching','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['trade-policy-review-block','Trade Policy Review Block','https://images.unsplash.com/photo-1551884170-4ac0a4a63863?auto=format&fit=crop&w=1600&q=80'],
                ['academic-city-lab-studio','Academic City Lab Studio','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-gulf-cohort','Graduate Gulf Cohort','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
