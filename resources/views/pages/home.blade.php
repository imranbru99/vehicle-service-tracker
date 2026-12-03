@extends('layouts.app')
@section('title', 'Fableloft')
@section('meta_description', 'Vehicle Service Tracker at Fableloft is how a Bangkok garage opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Automotive</p>
<h1>Vehicle Service Tracker</h1>
<p>Vehicle Service Tracker at Fableloft is how a Bangkok garage opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fableloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fableloft keeps</h2>
<p class="lede">These six books are the operating record for Vehicle Service Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Vehicle Service Tracker</h3><p>Job card, Plate, Bay note, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Vehicle Service Tracker</h3><p>Account, Contact, Opened, Approved</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fableloft</h3><p>Payer, Tax, Method, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Role title, Hours this week, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Vehicle Service Tracker</h3><p>Item, Preferred, Contract until, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fableloft</h3><p>Owner, Location, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fableloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@vehicle-service-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@vehicle-service-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
