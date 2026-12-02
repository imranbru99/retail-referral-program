@extends('layouts.app')
@section('title', 'Oakworks')
@section('meta_description', 'Oakworks\'s Retail Referral Program is the retail record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Retail</p>
<h1>Retail Referral Program</h1>
<p>Oakworks\'s Retail Referral Program is the retail record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Oakworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Oakworks keeps</h2>
<p class="lede">These six books are the operating record for Retail Referral Program. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Referral Program</h3><p>Counter, SKU, Aisle, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Referral Program</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Oakworks</h3><p>Money record, Issued, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Person, Shift, Hours this week, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Referral Program</h3><p>Supplier, Supplier SKU, Quality ok, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Oakworks</h3><p>Entry, Owner, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Oakworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-referral-program.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-referral-program.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
