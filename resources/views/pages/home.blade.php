@extends('layouts.app')

@section('title', 'Sliceform Deli Systems')
@section('meta_description', 'Custom deli counters, refrigerated cases, and Midwest install crews — stainless craft with ERP-tracked BOM, freight, and punch-list closeouts.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sliceform<br>Deli Systems</h1>
        <p>Custom deli counters, refrigerated cases, and Midwest install crews — stainless craft with ERP-tracked BOM, freight, and punch-list closeouts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a counter quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fabrication services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sliceform fabricates custom deli counters, refrigerated display cases, sneeze guards, retrofit kits, and Midwest install packages for grocery and specialty shops.</p>
        <div class="grid-3">
            @foreach([
                ['custom-counter-fab','Custom Counter Fab','Stainless counters to floor plan.','https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80'],
                ['refrigerated-case','Refrigerated Display Case','Temp-controlled cases with glass options.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['field-install','Field Install','Midwest set, level, and connect crews.','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Sliceform</h2>
        <p class="lede">Chicago fabricators who treat case refrigeration, stainless finishes, and store install windows as one project file.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Shop + field teams</h3>
                <p>Fabrication and install share one BOM and punch list.</p>
            </div>
            <div class="panel">
                <h3>Refrigerated case builds</h3>
                <p>Temp specs and glass options documented before cut.</p>
            </div>
            <div class="panel">
                <h3>ERP freight tracking</h3>
                <p>Crates, dock times, and invoices stay visible for GCs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sliceform ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Active builds</div>
                    <div class="metric"><strong>$310k</strong> Pipeline</div>
                    <div class="metric"><strong>7</strong> Install crews</div>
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
