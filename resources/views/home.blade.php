@extends('layouts.app')

@section('title', 'ASHR Group - Driving Innovation Across Industries')
@section('description', 'ASHR Group is a diversified company with businesses in automotive, interior design, ceramics, and industrial manufacturing. Delivering trusted solutions that improve lifestyles and strengthen communities.')

@section('content')
    <x-hero heading="Welcome to ASHR Group - Driving Innovation in Cars, Interior & Industry"
        desc="From automotive to interiors and industrial manufacturing, we deliver trusted solutions that elevate lifestyles and strengthen communities."
        cta="/contact-us" ctaAlt="Explore" tag="# Automotive • Interiors • Industrial Solutions" :isHome="true" :hasBackground="true" />


            <x-services-section title="Our Businesses" subtitle="From car sales to interior design and FRP infrastructure products, ASHR Group delivers dependable solutions across key industries." :services="[
        [
            'title' => 'ASHR Run and Drive',
            'description' => 'Trusted car sales and automotive solutions tailored to your lifestyle and budget.',
            'icon' => 'ri-car-line'
        ],
        [
            'title' => 'ASHR Designs',
            'description' => 'Modern interior designs and lifestyle solutions that transform residential and commercial spaces.',
            'icon' => 'ri-palette-line'
        ],
        [
            'title' => 'High Taste Ceramics',
            'description' => 'Premium ceramics, tiles, and bathroom fittings for every space.',
            'icon' => 'ri-home-4-line'
        ],
        [
            'title' => 'Simtex Manhole Cover',
            'description' => 'Durable FRP manhole and gully covers engineered for safety, strength, and longevity.',
            'icon' => 'ri-tools-line'
        ]
    ]" />

<x-who-we-are />

<x-news-updates />

<x-blog-section />

<x-contact-section />

@endsection
