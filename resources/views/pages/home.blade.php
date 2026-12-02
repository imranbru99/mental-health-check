@extends('layouts.app')

@section('title', 'Mindcheck')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Mindcheck</h1>
        <p>Mindcheck is a short check: a feeling word, a score, and whether you want to talk to someone.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Mind</a>
        </div>
        <ul><li><strong>Date</strong> — stored on each Mental Health Check record.</li><li><strong>Feeling</strong> — stored on each Mental Health Check record.</li><li><strong>Score</strong> — stored on each Mental Health Check record.</li><li><strong>Want to talk</strong> — stored on each Mental Health Check record.</li><li><strong>Note</strong> — stored on each Mental Health Check record.</li></ul>
    </div>
</section>
@endsection
