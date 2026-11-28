@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Timberlane handles sofa & sectional sales, dining sets, bedroom suites, in-home design consults, white-glove delivery, and special-order fabrics for Charlotte homes.</p>
        <div class="grid-3">
            @foreach([
                ['sofa-sectional','Sofa / Sectional','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1600&q=80'],
                ['dining-set','Dining Set','https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1600&q=80'],
                ['bedroom-suite','Bedroom Suite','https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1600&q=80'],
                ['design-consult','Design Consult','https://images.unsplash.com/photo-1567538096630-e0c55ce624b0?auto=format&fit=crop&w=1600&q=80'],
                ['white-glove-delivery','White-Glove Delivery','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80'],
                ['special-order-fabric','Special-Order Fabric','https://images.unsplash.com/photo-1631679706909-1844bbd07221?auto=format&fit=crop&w=1600&q=80'],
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
