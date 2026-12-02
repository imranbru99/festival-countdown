@extends('layouts.app')

@section('title', 'Tithicount')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Hinduism</p>
        <h1>Tithicount</h1>
        <p>Tithicount watches one coming festival, the tithi it depends on, and the days you still have to prepare the house.</p>
        <p>Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Countdown</a></div>
        <ul><li><strong>Festival</strong> — recorded on each countdown row.</li><li><strong>Expected</strong> — recorded on each countdown row.</li><li><strong>Tithi</strong> — recorded on each countdown row.</li><li><strong>Days left</strong> — recorded on each countdown row.</li><li><strong>House ready</strong> — recorded on each countdown row.</li><li><strong>City</strong> — recorded on each countdown row.</li><li><strong>Preparation</strong> — recorded on each countdown row.</li></ul>
    </div>
</section>
@endsection
