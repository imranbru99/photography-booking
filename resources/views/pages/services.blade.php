@extends('layouts.app')
@section('title', 'Photography Booking')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Quarrydock keeps Photography Booking on one screen so a local business team in Berlin can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Photography Booking</h3><p>Job title, Booked for, Quantity, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Photography Booking</h3><p>Account, Contact, Quantity, External reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrydock</h3><p>Reference, Chase on, Receipt sent, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Emergency contact, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Photography Booking</h3><p>Tax number, Currency, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrydock</h3><p>Owner, What happened, Severity, Witness</p></div></a></div>
</div></section>
@endsection
