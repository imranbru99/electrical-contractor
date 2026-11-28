@extends('layouts.app')

@section('title', 'Arcbound Electric')
@section('meta_description', 'Licensed Triangle electricians for panel upgrades, rewires, lighting, and EV chargers — every circuit labeled, every job tracked from estimate to final inspection.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Arcbound<br>Electric</h1>
        <p>Licensed Triangle electricians for panel upgrades, rewires, lighting, and EV chargers — every circuit labeled, every job tracked from estimate to final inspection.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an electrical consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View electrical services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Arcbound handles service calls, panel upgrades, whole-home rewires, lighting design installs, EV charger circuits, and generator transfer switches across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['panel-upgrade','Panel Upgrade','Load-reviewed service upgrades with labeled schedules.','https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80'],
                ['ev-charger-circuit','EV Charger Circuit','Dedicated Level 2 circuits after capacity checks.','https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80'],
                ['electrical-service-call','Electrical Service Call','Diagnostics with written findings before the fix.','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why homeowners call Arcbound</h2>
        <p class="lede">Raleigh crews who treat load calculations, permit notes, and clean panel schedules as part of the craft — not paperwork afterthoughts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Code-aware installs</h3>
                <p>We size circuits and panels for what you will actually run — not a guess from the driveway.</p>
            </div>
            <div class="panel">
                <h3>EV-ready homes</h3>
                <p>Charger installs include load review so you are not surprised at inspection.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Estimates, materials, and inspection dates live on one ops record for clients and crews.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Arcbound ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Open jobs</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>64</strong> Breaker kits</div>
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
