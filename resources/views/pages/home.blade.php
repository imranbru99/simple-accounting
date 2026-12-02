@extends('layouts.app')

@section('title', 'Ledgerline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Ledgerline</h1>
        <p>Ledgerline is one line in a simple ledger: debit or credit, the account, and the amount.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Ledger</a>
        </div>
        <ul><li><strong>Side</strong> — stored on each Simple Accounting record.</li><li><strong>Account</strong> — stored on each Simple Accounting record.</li><li><strong>Amount</strong> — stored on each Simple Accounting record.</li><li><strong>Date</strong> — stored on each Simple Accounting record.</li></ul>
    </div>
</section>
@endsection
