@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">BrightAiCore centers on AI Unit Test Generator: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['ai-unit-test-generator-workspace','AI Unit Test Generator Workspace','https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?auto=format&fit=crop&w=1200&q=80'],
                ['ai-unit-test-generator-batch','Batch Queue','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80'],
                ['ai-unit-test-generator-presets','Presets Library','https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80'],
                ['ai-unit-test-generator-export','Export Center','https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?auto=format&fit=crop&w=1600&q=80'],
                ['ai-unit-test-generator-analytics','Usage Analytics','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1400&q=80'],
                ['ai-unit-test-generator-support','Guided Support','https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1400&q=80'],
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
