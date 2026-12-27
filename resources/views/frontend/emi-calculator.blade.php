@extends('layouts.frontend')

@section('title', 'Projects')
@section('content')
    <section class="projects">
        <div class="container">
            <main data-testid="site-chrome-main" id="main-content"
                class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">
                <section class="emi" aria-labelledby="emi-title">
    <header class="emi-head">
        <h2 id="emi-title">Home Loan EMI Calculator</h2>
        <p>Find out your monthly EMI before you decide on a property. Enter your loan amount, interest rate, and repayment period — results show up instantly.</p>
    </header>

    <div class="emi-wrap">
        <div>
            <label for="emi-amount">Loan amount (₹)</label>
            <input type="number" id="emi-amount" value="3000000" min="0" step="50000">
            <input type="range" data-for="emi-amount" min="100000" max="50000000" step="50000" value="3000000" aria-label="Loan amount slider">

            <label for="emi-rate">Interest rate (% per year)</label>
            <input type="number" id="emi-rate" value="8.5" min="0" step="0.05">
            <input type="range" data-for="emi-rate" min="5" max="18" step="0.05" value="8.5" aria-label="Interest rate slider">

            <label for="emi-years">Repayment period (years)</label>
            <input type="number" id="emi-years" value="20" min="1" max="40" step="1">
            <input type="range" data-for="emi-years" min="1" max="30" step="1" value="20" aria-label="Repayment period slider">
        </div>

        <div class="emi-result" aria-live="polite">
            <p>Monthly EMI</p>
            <strong id="emi-monthly">—</strong>
            <dl>
                <div><dt>Principal</dt><dd id="emi-principal">—</dd></div>
                <div><dt>Total interest</dt><dd id="emi-interest">—</dd></div>
                <div><dt>Total payment</dt><dd id="emi-total">—</dd></div>
            </dl>
            <small>This is an estimate. Your bank’s rate, fees and terms may change the actual EMI.</small>
        </div>
    </div>
</section>
            </main>
        </div>
    </section>
@endsection