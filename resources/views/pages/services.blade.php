@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Gamedescrest offers Game Design Skills Diagnostic, Systems & Balance Coaching, Player Experience Block, Ferry Building Proto Lab, Indie Game Cohort, and Design Lead Progress Review across San Francisco, SoMa, Mission, Embarcadero & Bay Area.</p>
        <div class="grid-3">
            @foreach([
                ['game-design-skills-diagnostic','Game Design Skills Diagnostic','https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80'],
                ['systems-balance-coaching','Systems & Balance Coaching','https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1600&q=80'],
                ['player-experience-block','Player Experience Block','https://images.unsplash.com/photo-1493711669070-0899854f596e?auto=format&fit=crop&w=1600&q=80'],
                ['ferry-building-proto-lab','Ferry Building Proto Lab','https://images.unsplash.com/photo-1552827430-91723c86c11e?auto=format&fit=crop&w=1600&q=80'],
                ['indie-game-cohort','Indie Game Cohort','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['design-lead-progress-review','Design Lead Progress Review','https://images.unsplash.com/photo-1538484670789-964e69cb07e3?auto=format&fit=crop&w=1600&q=80'],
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
