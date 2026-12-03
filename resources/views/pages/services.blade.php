@extends('layouts.app')
@section('title', 'Hotel Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Atlasmill keeps Hotel Dashboard on one screen so a hospitality team in Karachi can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Dashboard</h3><p>Folio, Room, Checked in, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Dashboard</h3><p>Guest, Folio, Nights, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlasmill</h3><p>Money record, Issued, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Karachi</h3><p>Person, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Dashboard</h3><p>Supplier, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlasmill</h3><p>Entry, Owner, Closed, File reference</p></div></a></div>
</div></section>
@endsection
