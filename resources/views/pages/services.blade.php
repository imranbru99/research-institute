@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Insightforge offers Research Fellow Intake, Research Degree Tracks, Lab Collaboration Sessions, Grant Review Desk, Institute Registrar, and Continuing Research Education pathways across Cambridge, Boston, Somerville, Brookline & Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['research-fellow-intake','Research Fellow Intake','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
                ['research-degree-tracks','Research Degree Tracks','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['lab-collaboration-sessions','Lab Collaboration Sessions','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['grant-review-desk','Grant Review Desk','https://images.unsplash.com/photo-1579684385127-15ef0fd1977a?auto=format&fit=crop&w=1600&q=80'],
                ['institute-registrar','Institute Registrar','https://images.unsplash.com/photo-1516543808431-19046a0695d6?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-research-education','Continuing Research Education','https://images.unsplash.com/photo-1582750433364-75dc0f053c33?auto=format&fit=crop&w=1600&q=80'],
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
