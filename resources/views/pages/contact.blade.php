@extends('layouts.app')
@section('title', 'Contact Nightbay')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (206) 555-0962, WhatsApp, or send a note — Seattle, WA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (206) 555-0962</p>
                <p><strong>Email:</strong> hello@nightbayvet.example</p>
                <p><strong>Address:</strong> 1410 East Pike Street, Suite 110, Seattle, WA 98122</p>
                <p><strong>Hours:</strong> Open 24/7 · Critical triage always staffed · Overnight ICU rounds every 4 hours</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
