@extends('layouts.app')
@section('title', 'Quarrydock')
@section('meta_description', 'Quarrydock keeps Photography Booking on one screen so a local business team in Berlin can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Local business</p>
<h1>Photography Booking</h1>
<p>Quarrydock keeps Photography Booking on one screen so a local business team in Berlin can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarrydock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarrydock keeps</h2>
<p class="lede">These six books are the operating record for Photography Booking. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Photography Booking</h3><p>Job title, Booked for, Quantity, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Photography Booking</h3><p>Account, Contact, Quantity, External reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrydock</h3><p>Reference, Chase on, Receipt sent, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Emergency contact, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Photography Booking</h3><p>Tax number, Currency, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrydock</h3><p>Owner, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarrydock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@photography-booking.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@photography-booking.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
