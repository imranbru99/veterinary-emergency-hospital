@extends('layouts.app')

@section('title', 'Nightbay Vet Emergency')
@section('meta_description', 'Seattle 24/7 emergency care with triage acuity, oxygen notes, and overnight ICU boards on one chart - not a waiting room that forgets the next vitals check.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nightbay<br>Vet Emergency</h1>
        <p>Seattle 24/7 emergency care with triage acuity, oxygen notes, and overnight ICU boards on one chart - not a waiting room that forgets the next vitals check.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Call emergency triage</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See emergency services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nightbay provides emergency triage, critical stabilization, overnight ICU, trauma surgery windows, toxicology pathways, and primary-clinic callbacks across Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-triage','Emergency Triage','Acuity and oxygen notes at the door.','https://images.unsplash.com/photo-1628009368272-701c79ae1a8a?auto=format&fit=crop&w=1600&q=80'],
                ['critical-stabilization','Critical Stabilization','Fluids and monitoring windows.','https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80'],
                ['overnight-icu','Overnight ICU','Rounds with family update cadence.','https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Puget Sound chooses Nightbay</h2>
        <p class="lede">An emergency hospital that treats triage, oxygen, and overnight rounds as one continuum families can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Triage acuity that sticks</h3>
                <p>Door notes and oxygen needs live with the case.</p>
            </div>
            <div class="panel">
                <h3>Overnight ICU that does not drift</h3>
                <p>Vitals windows sit beside the next recheck.</p>
            </div>
            <div class="panel">
                <h3>ERP-run emergency ops</h3>
                <p>Beds, inventory, invoices, and callbacks stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nightbay ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>51</strong> ER visits tonight</div>
                    <div class="metric"><strong>$168k</strong> Critical pipeline</div>
                    <div class="metric"><strong>9</strong> ICU beds open</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
