@extends('layouts.app')

@section('title', 'Fracturehaus Rage Room')
@section('meta_description', 'Fracturehaus Rage Room is a Pittsburgh smash room with session bookings, protective gear, themed rooms, and private group packages.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fracturehaus<br>Rage Room</h1>
        <p>Timed smash sessions, full PPE, and themed rooms - Pittsburgh stress relief with clean resets and bookings that stay documented.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a smash session</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View room packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fracturehaus offers solo sessions, duo rooms, group packages, themed smash kits, private buyouts, and corporate stress-relief nights across Western PA.</p>
        <div class="grid-3">
            @foreach([
                ['solo-smash-session','Solo Smash Session','Timed room with full PPE.','https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1600&q=80'],
                ['group-smash-package','Group Smash Package','Friends, birthdays, and crews.','https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=1600&q=80'],
                ['themed-smash-kit','Themed Smash Kit','Electronics, glass, or office kits.','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Pittsburgh smashes at Fracturehaus</h2>
        <p class="lede">Gear that fits, rooms that reset clean, and hosts who keep the energy safe without killing the fun.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>PPE that actually fits</h3>
                <p>Helmets, gloves, and coveralls sized before every session.</p>
            </div>
            <div class="panel">
                <h3>Themed smash kits</h3>
                <p>Electronics, glass, and office kits tracked in inventory.</p>
            </div>
            <div class="panel">
                <h3>ERP-run venue desk</h3>
                <p>Sessions, inventory, invoices, and appointments sync in Filament.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fracturehaus ERP used to manage cases, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Open sessions</div>
                    <div class="metric"><strong>$14k</strong> Packages</div>
                    <div class="metric"><strong>5</strong> Active rooms</div>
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
        <p class="lede">Practical notes for customers and staff.</p>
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