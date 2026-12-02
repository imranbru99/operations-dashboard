@extends('layouts.app')

@section('title', 'Opspulse')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Opspulse</h1>
        <p>Opspulse is a day\'s operations: orders open, late, and the blocker on the floor.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Ops</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Operations Dashboard record.</li><li><strong>Open</strong> — stored on each Operations Dashboard record.</li><li><strong>Late</strong> — stored on each Operations Dashboard record.</li><li><strong>Blocker</strong> — stored on each Operations Dashboard record.</li></ul>
    </div>
</section>
@endsection
