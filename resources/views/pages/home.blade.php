@extends('layouts.app')

@section('title', 'Saddlegate Riding Academy')
@section('meta_description', 'English riding lessons for juniors and adults in Virginia hunt country — school horses, private coaching, and show prep scheduled from assessment to ribbon.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Saddlegate<br>Riding Academy</h1>
        <p>English riding lessons for juniors and adults in Virginia hunt country — school horses, private coaching, and show prep scheduled from assessment to ribbon.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an assessment ride</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View lesson programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Saddlegate offers assessment rides, group lessons, private coaching, school-horse lease add-ons, show coaching, and adult beginner intensives across Northern Virginia hunt country.</p>
        <div class="grid-3">
            @foreach([
                ['assessment-ride','Assessment Ride','Honest placement before you buy a package.','https://images.unsplash.com/photo-1511886929837-354d827aa814?auto=format&fit=crop&w=1600&q=80'],
                ['group-lesson','Group Lesson','Small groups with real coaching time.','https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1600&q=80'],
                ['private-coaching','Private Coaching','One-on-one plans that carry week to week.','https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why riders choose Saddlegate</h2>
        <p class="lede">Instructors who match horse and rider honestly — and an office that keeps packages, cancellations, and show entries in one place.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Assessment-first</h3>
                <p>We place riders by seat and confidence, not by which package is on sale.</p>
            </div>
            <div class="panel">
                <h3>School-horse care</h3>
                <p>Lesson mounts get workload caps so schooling stays fair.</p>
            </div>
            <div class="panel">
                <h3>ERP-run packages</h3>
                <p>Lessons, shows, and invoices stay visible for families.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Saddlegate ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>46</strong> Active riders</div>
                    <div class="metric"><strong>$97k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> School horses</div>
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
