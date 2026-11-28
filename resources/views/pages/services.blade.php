@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Riverbloom provides new-client midwifery consults, prenatal care visits, birth attendance, postpartum checkups, well-person follow-ups, and collaborative care planning across Buncombe County.</p>
        <div class="grid-3">
            @foreach([
                ['new-client-consult','New Client Consult','https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80'],
                ['prenatal-care','Prenatal Care Visits','https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80'],
                ['birth-attendance','Birth Attendance','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['postpartum-checkup','Postpartum Checkups','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
                ['well-person-visit','Well-Person Follow-Up','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['collaborative-care-plan','Collaborative Care Plan','https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1600&q=80'],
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
