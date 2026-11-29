@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nightbay provides emergency triage, critical stabilization, overnight ICU, trauma surgery windows, toxicology pathways, and primary-clinic callbacks across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-triage','Emergency Triage','https://images.unsplash.com/photo-1628009368272-701c79ae1a8a?auto=format&fit=crop&w=1600&q=80'],
                ['critical-stabilization','Critical Stabilization','https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80'],
                ['overnight-icu','Overnight ICU','https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1600&q=80'],
                ['trauma-surgery-window','Trauma Surgery Window','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['toxicology-path','Toxicology Path','https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=1600&q=80'],
                ['primary-clinic-callback','Primary Clinic Callback','https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80'],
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
