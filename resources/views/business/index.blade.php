@extends('layouts.app')
@section('title','Our Business | HRI')
@section('content')
<section class="hero hero-business"><div class="container hero-inner"><div class="hero-copy"><div class="eyebrow">OUR BUSINESS</div><h1>More Than Just Services,<br>We Create Opportunities</h1><p>HRI develops various business units to support individuals and companies in achieving their goals.</p></div></div></section>
<section class="section"><div class="container"><div class="business-large-grid">
@foreach([
['Background Check','Verification services for individuals and companies.','business-background.svg'],['HRI-JOB','A job portal connecting talent and opportunity.','business-job.svg'],['Bartander','Bar & beverage services for your special moments.','business-bar.svg'],['Korean Resto','Authentic Korean food. Coming soon.','business-resto.svg'],['Real Estate','Property solutions for a better future.','business-realestate.svg'],['Nail Art','Beauty and self-care through nail art.','business-nail.svg']
] as [$name,$desc,$image])
<div class="business-large-card"><img src="{{ asset('images/business/'.$image) }}" alt="{{ $name }}"><div><h3>{{ $name }}</h3><p>{{ $desc }}</p><span>→</span></div></div>
@endforeach
</div></div></section>
@endsection
