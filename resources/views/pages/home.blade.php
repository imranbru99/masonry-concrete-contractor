@extends('layouts.app')

@section('title', 'Keystonepour Masonry')
@section('meta_description', 'East Valley masonry and flatwork with pour tickets, mix notes, and cure windows — brick, block, and stamped concrete tracked so Phoenix heat does not erase the schedule.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Keystonepour<br>Masonry</h1>
        <p>East Valley masonry and flatwork with pour tickets, mix notes, and cure windows — brick, block, and stamped concrete tracked so Phoenix heat does not erase the schedule.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a site visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See masonry services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Keystonepour delivers brick and block masonry, concrete flatwork, stamped decorative pours, retaining walls, CMU repairs, and patio overlays across Phoenix and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['brick-masonry','Brick Masonry','Veneers and structural brick with joint notes.','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80'],
                ['concrete-flatwork','Concrete Flatwork','Slabs and drives with pour tickets.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['stamped-concrete','Stamped Concrete','Decorative pours with pattern photos.','https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Phoenix builds with Keystonepour</h2>
        <p class="lede">Masons who publish mix designs, expansion joints, and cure holds before the truck leaves the plant.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pour tickets logged</h3>
                <p>Mix, slump, and weather notes sit on the job card.</p>
            </div>
            <div class="panel">
                <h3>Heat-aware cures</h3>
                <p>Summer pour windows and wet cures are scheduled, not hoped for.</p>
            </div>
            <div class="panel">
                <h3>ERP-run yards</h3>
                <p>Block counts, tool days, and invoices live with the wall plan.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Keystonepour ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Active pours</div>
                    <div class="metric"><strong>$214k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Walls curing</div>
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
