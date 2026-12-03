@extends('layouts.app')
@section('title', 'Atlasmill')
@section('meta_description', 'Atlasmill keeps Hotel Dashboard on one screen so a hospitality team in Karachi can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Karachi · Hospitality</p>
<h1>Hotel Dashboard</h1>
<p>Atlasmill keeps Hotel Dashboard on one screen so a hospitality team in Karachi can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Atlasmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Atlasmill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Dashboard</h3><p>Folio, Room, Checked in, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Dashboard</h3><p>Guest, Folio, Nights, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlasmill</h3><p>Money record, Issued, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Dashboard</h3><p>Supplier, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlasmill</h3><p>Entry, Owner, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Atlasmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
