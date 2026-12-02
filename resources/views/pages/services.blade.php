@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Culinarcrest offers Culinary Aptitude Diagnostic, Recipe Scaling Coaching, Service Literacy Block, Bellecour Kitchen Lab, Line Cook Cohort, and Executive Chef Progress Review across Lyon, Presqu\'île, Vieux Lyon, Croix-Rousse & Auvergne-Rhône-Alpes.</p>
        <div class="grid-3">
            @foreach([
                ['culinary-aptitude-diagnostic','Culinary Aptitude Diagnostic','https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1600&q=80'],
                ['recipe-scaling-coaching','Recipe Scaling Coaching','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80'],
                ['service-literacy-block','Service Literacy Block','https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80'],
                ['bellecour-kitchen-lab','Bellecour Kitchen Lab','https://images.unsplash.com/photo-15552473536-c75bd4e43a5a?auto=format&fit=crop&w=1600&q=80'],
                ['line-cook-cohort','Line Cook Cohort','https://images.unsplash.com/photo-1544025162-6ff04c83131e?auto=format&fit=crop&w=1600&q=80'],
                ['executive-chef-progress-review','Executive Chef Progress Review','https://images.unsplash.com/photo-1506086679657-8a4a6f6c53eb?auto=format&fit=crop&w=1600&q=80'],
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
