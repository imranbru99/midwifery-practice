@extends('layouts.app')

@section('title', 'Riverbloom Midwifery')
@section('meta_description', 'Continuity prenatal visits, birth attendance, and postpartum checkups for Asheville families — charts, kits, and invoices on one ops stack.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Riverbloom<br>Midwifery</h1>
        <p>Continuity prenatal visits, birth attendance, and postpartum checkups for Asheville families — charts, kits, and invoices on one ops stack.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a midwifery consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View midwifery services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Riverbloom provides new-client midwifery consults, prenatal care visits, birth attendance, postpartum checkups, well-person follow-ups, and collaborative care planning across Buncombe County.</p>
        <div class="grid-3">
            @foreach([
                ['prenatal-care','Prenatal Visits','Continuity prenatal care with education.','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['birth-attendance','Birth Attendance','On-call midwifery for enrolled clients.','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['postpartum-checkup','Postpartum Checkups','Parent and newborn follow-up visits.','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Blue Ridge families choose Riverbloom</h2>
        <p class="lede">Midwives who keep prenatal, birth, and postpartum on one chart — not fragmented handoffs.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Continuity first</h3>
                <p>You see a small team who already know your history before labor starts.</p>
            </div>
            <div class="panel">
                <h3>Clear transfer pathways</h3>
                <p>Hospital collaboration notes live on the chart when escalation is needed.</p>
            </div>
            <div class="panel">
                <h3>ERP-run practice</h3>
                <p>Visit schedules, birth kits, and invoices stay visible for clients and staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Riverbloom ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Active clients</div>
                    <div class="metric"><strong>$168k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Birth kits</div>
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
