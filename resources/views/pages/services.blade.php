@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vowlight Studio offers full-day wedding coverage, engagement sessions, second-shooter teams, heirloom albums, elopement packages, and print collections across the Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['full-day-wedding','Full-Day Wedding','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80'],
                ['engagement-session','Engagement Session','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
                ['second-shooter-team','Second Shooter Team','https://images.unsplash.com/photo-1606216794074-735e91aa2c92?auto=format&fit=crop&w=1600&q=80'],
                ['heirloom-album','Heirloom Album','https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1600&q=80'],
                ['elopement-package','Elopement Package','https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=1600&q=80'],
                ['print-collection','Print Collection','https://images.unsplash.com/photo-1511285560929-80b456fd12aa?auto=format&fit=crop&w=1600&q=80'],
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
