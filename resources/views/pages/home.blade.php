@extends('layouts.app')
@section('title', 'Pebblewest')
@section('meta_description', 'Pebblewest in Riyadh: For local business in Riyadh, Pebblewest uses Business Plus instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Local business</p>
<h1>Business Plus</h1>
<p>Pebblewest in Riyadh: For local business in Riyadh, Pebblewest uses Business Plus instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebblewest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebblewest keeps</h2>
<p class="lede">These six books are the operating record for Business Plus. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Plus</h3><p>Job title, Booked for, Due, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Plus</h3><p>Account, Phone, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebblewest</h3><p>Money record, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Person, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Plus</h3><p>Supplier, Supplier SKU, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebblewest</h3><p>Entry, Time, Follow up, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebblewest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-plus.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-plus.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
