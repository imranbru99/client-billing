@extends('layouts.app')

@section('title', 'Billclient')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Billclient</h1>
        <p>Billclient groups work for one client in a period, with hours and a total.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Billing</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Client Billing record.</li><li><strong>Period</strong> — stored on each Client Billing record.</li><li><strong>Hours</strong> — stored on each Client Billing record.</li><li><strong>Total</strong> — stored on each Client Billing record.</li></ul>
    </div>
</section>
@endsection
