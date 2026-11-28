@extends('layouts.app')

@section('title', 'Timberlane Home Co')
@section('meta_description', 'Charlotte sofas, dining, and bedroom pieces with delivery notes on every order — so showroom promises match the warehouse calendar.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Timberlane<br>Home Co</h1>
        <p>Charlotte sofas, dining, and bedroom pieces with delivery notes on every order — so showroom promises match the warehouse calendar.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a floor consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse furniture services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Timberlane handles sofa & sectional sales, dining sets, bedroom suites, in-home design consults, white-glove delivery, and special-order fabrics for Charlotte homes.</p>
        <div class="grid-3">
            @foreach([
                ['sofa-sectional','Sofa / Sectional','Fabric notes saved for delivery match.','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80'],
                ['design-consult','Design Consult','Layout briefs that become orders.','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80'],
                ['white-glove-delivery','White-Glove Delivery','Windows paced to crew capacity.','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charlotte chooses Timberlane</h2>
        <p class="lede">Showroom teams who treat fabric samples, delivery windows, and special orders as systems — tracked in one ERP.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Sample memory</h3>
                <p>Fabric and finish notes stay on the customer ticket.</p>
            </div>
            <div class="panel">
                <h3>Delivery discipline</h3>
                <p>Windows are paced against real warehouse capacity.</p>
            </div>
            <div class="panel">
                <h3>Special-order clarity</h3>
                <p>Lead times and deposits live in Filament, not sticky notes.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Timberlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Floor SKUs</div>
                    <div class="metric"><strong>$180k</strong> Month book</div>
                    <div class="metric"><strong>22</strong> Deliveries</div>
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
