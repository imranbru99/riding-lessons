@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Saddlegate offers assessment rides, group lessons, private coaching, school-horse lease add-ons, show coaching, and adult beginner intensives across Northern Virginia hunt country.</p>
        <div class="grid-3">
            @foreach([
                ['assessment-ride','Assessment Ride','https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80'],
                ['group-lesson','Group Lesson','https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80'],
                ['private-coaching','Private Coaching','https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80'],
                ['school-horse-lease','School Horse Lease Add-On','https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1600&q=80'],
                ['show-coaching','Show Coaching','https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80'],
                ['adult-intensive','Adult Beginner Intensive','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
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
