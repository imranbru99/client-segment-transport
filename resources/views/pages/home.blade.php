@extends('layouts.app')
@section('title', 'Orchardline')
@section('meta_description', 'Orchardline keeps Client Segment Transport on one screen so a transport team in Lagos can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Transport</p>
<h1>Client Segment Transport</h1>
<p>Orchardline keeps Client Segment Transport on one screen so a transport team in Lagos can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardline keeps</h2>
<p class="lede">These six books are the operating record for Client Segment Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Segment Transport</h3><p>Unit, Plate, Delivered, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Segment Transport</h3><p>Account, Contact, Credit ok, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardline</h3><p>Money record, Payer, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Person, Role title, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Segment Transport</h3><p>Supplier, Item, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardline</h3><p>Entry, Happened, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-segment-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-segment-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
