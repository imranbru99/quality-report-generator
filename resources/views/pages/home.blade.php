@extends('layouts.app')
@section('title', 'Summitforge')
@section('meta_description', 'In Riyadh, Summitforge runs Quality Report Generator as the daily book of the plant, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Manufacturing</p>
<h1>Quality Report Generator</h1>
<p>In Riyadh, Summitforge runs Quality Report Generator as the daily book of the plant, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summitforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summitforge keeps</h2>
<p class="lede">These six books are the operating record for Quality Report Generator. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Quality Report Generator</h3><p>Work order, Batch, Good quantity, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Quality Report Generator</h3><p>Account, Contact, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summitforge</h3><p>Payer, Due, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Role title, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Quality Report Generator</h3><p>Item, Pack quantity, Next delivery, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summitforge</h3><p>Owner, Minutes, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summitforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@quality-report-generator.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@quality-report-generator.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
