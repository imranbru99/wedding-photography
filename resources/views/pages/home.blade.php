@extends('layouts.app')

@section('title', 'Vowlight Studio')
@section('meta_description', 'Charleston wedding photography with timeline-aware coverage — ceremonies, receptions, and galleries tracked so couples see delivery dates, not mystery folders.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vowlight<br>Studio</h1>
        <p>Charleston wedding photography with timeline-aware coverage — ceremonies, receptions, and galleries tracked so couples see delivery dates, not mystery folders.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Check your wedding date</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View wedding collections</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vowlight Studio offers full-day wedding coverage, engagement sessions, second-shooter teams, heirloom albums, elopement packages, and print collections across the Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['full-day-wedding','Full-Day Wedding','Timeline-mapped ceremony to last dance.','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80'],
                ['engagement-session','Engagement Session','Guided location sessions before the day.','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
                ['heirloom-album','Heirloom Album','Design rounds next to gallery delivery.','https://images.unsplash.com/photo-1606216794074-735e91aa2c92?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Lowcountry couples choose Vowlight</h2>
        <p class="lede">Photographers who publish shot lists against your ceremony timeline — with every deposit and gallery window on one contract card.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Timeline-aware coverage</h3>
                <p>Getting ready through last dance mapped before the weekend.</p>
            </div>
            <div class="panel">
                <h3>Heirloom album paths</h3>
                <p>Album design rounds sit next to gallery delivery on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run weddings</h3>
                <p>Contracts, second shooters, and invoices share one couple record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vowlight ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Booked weekends</div>
                    <div class="metric"><strong>$196k</strong> Season pipeline</div>
                    <div class="metric"><strong>4</strong> Second shooters</div>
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
