@extends('layouts.app')

@section('title', 'Canopywright Tree Co')
@section('meta_description', 'Structural pruning, careful removals, stump grinding, and storm response with clear drop zones — Portland properties get arborist-minded crews, not mystery chainsaw days.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Canopywright<br>Tree Co</h1>
        <p>Structural pruning, careful removals, stump grinding, and storm response with clear drop zones — Portland properties get arborist-minded crews, not mystery chainsaw days.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a tree estimate</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore tree services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Canopywright provides structural pruning, tree removals, stump grinding, storm damage response, cabling consultations, and lot clearing for Portland and East Multnomah properties.</p>
        <div class="grid-3">
            @foreach([
                ['structural-pruning','Structural Pruning','Crown work with target protection.','https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1600&q=80'],
                ['tree-removal','Tree Removal','Sectional removals with drop plans.','https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1600&q=80'],
                ['storm-damage','Storm Damage Response','Hazard limbs after wind events.','https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland trusts Canopywright</h2>
        <p class="lede">Climbers who protect targets, chip clean, and document each canopy decision on the job.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Drop-zone plans</h3>
                <p>Targets and rope plans are set before saws start.</p>
            </div>
            <div class="panel">
                <h3>Storm triage</h3>
                <p>Hazard limbs get priority slots after wind events.</p>
            </div>
            <div class="panel">
                <h3>ERP jobs</h3>
                <p>Chipper days, stump grind, and invoices share one record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Canopywright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Active tree jobs</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>6</strong> Storm tickets</div>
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
