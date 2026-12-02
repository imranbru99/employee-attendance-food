@extends('layouts.app')
@section('title', 'Lumendesk')
@section('meta_description', 'For restaurant in Santiago, Lumendesk uses Employee Attendance Food instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Restaurant</p>
<h1>Employee Attendance Food</h1>
<p>For restaurant in Santiago, Lumendesk uses Employee Attendance Food instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumendesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumendesk keeps</h2>
<p class="lede">These six books are the operating record for Employee Attendance Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Employee Attendance Food</h3><p>Ticket, Table, Covers, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Employee Attendance Food</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumendesk</h3><p>Money record, Due, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Person, Hourly rate, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Employee Attendance Food</h3><p>Supplier, Last cost, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumendesk</h3><p>Entry, Location, Closed, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumendesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@employee-attendance-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@employee-attendance-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
