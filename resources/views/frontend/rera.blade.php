@extends('layouts.frontend')

@section('title', 'Rera')


@section('content')

@php
    $features = [
        ['📋', 'Mandatory Project Registration', 'Every UP project with more than 8 units or land above 500 sq.m. must be registered on UP RERA before any advertising, booking, or sale. No registration = no legal sale.'],
        ['📂', 'Full Public Disclosure', 'Approved plans, land title, government approvals, delivery timelines, and units sold — all visible publicly on up-rera.in before you pay a rupee.'],
        ['🏦', '70% Escrow Protection', 'Builders must deposit 70% of buyer funds in a separate UP RERA escrow account used only for that specific project’s land and construction. No fund diversion allowed.'],
        ['📐', 'Carpet Area Standard', 'All transactions in UP are now based on actual carpet area — the usable floor space inside your flat — not inflated super built-up area figures.'],
        ['⏱️', 'Delay Interest', 'If a UP builder misses the possession date, you can claim a full refund with interest, or continue and receive monthly interest (SBI highest MCLR + 1%) for every delayed month.'],
        ['🔧', '5-Year Defect Liability', 'After possession, the builder is legally required to fix structural defects and poor workmanship free of cost for 5 years. This is enforceable under UP RERA.'],
    ];
    $steps = [
        ['Go to the UP RERA Portal', 'Open up-rera.in — the official Uttar Pradesh RERA website. Do not rely on builder-provided screenshots.'],
        ['Click “Registered Projects”', 'Select the “Registered Projects” or “Search Project” section from the navigation menu.'],
        ['Search by Project Name or RERA Number', 'Enter the project name or the UP RERA registration number provided by the builder. Both options work.'],
        ['Review the Project Details', 'Check: builder name, approved layouts, number of units sold, expected completion date, and project status (ongoing / completed / delayed).'],
        ['Verify the Agent Too', 'Under the “Registered Agents” section, confirm the agent or broker you are dealing with also holds a valid UP RERA agent registration number.'],
    ];
    $table = [
        'Project Transparency' => 'All approvals, layouts and project status visible on up-rera.in before you invest',
        'Carpet Area Standard' => 'You pay only for actual usable floor space — not inflated super built-up figures',
        '70% Escrow Protection' => 'Your money stays locked for your project and cannot be diverted by the builder',
        'Delay Interest' => 'Full refund with interest, or monthly interest at SBI highest MCLR + 1% if possession is late',
        '5-Year Defect Cover' => 'Structural defects fixed free of cost by the builder for 5 years after possession',
        'Dispute Resolution' => 'The law aims for complaints to be decided within 60 days, though actual cases can take longer',
        'Registered Agents Only' => 'Only UP RERA-registered agents can legally facilitate your transaction in Uttar Pradesh',
    ];
    $faqs = [
        'Is UP RERA applicable to projects in Noida and Greater Noida?' => 'Yes. All residential and commercial real estate projects in Noida, Greater Noida, Ghaziabad, and every district of Uttar Pradesh fall under the jurisdiction of UP RERA. Any project with more than 8 units or land area above 500 sq.m. must be registered on up-rera.in before it can be advertised or sold.',
        'What happens if a builder in Noida sells without UP RERA registration?' => 'It is illegal. The builder can be fined up to 10% of the estimated project cost. Continued violation can lead to imprisonment of up to 3 years, a further fine, or both. As a buyer, never pay any amount for a project that is not registered on up-rera.in.',
        'Can I get a refund if my Noida project is delayed?' => 'Yes. Under UP RERA, if the builder fails to deliver possession by the agreed date, you have two options: demand a full refund with interest, or continue with the project and receive monthly interest at SBI highest MCLR + 1% for every month of delay. You can enforce this through a complaint on up-rera.in.',
        'Does UP RERA cover commercial properties in Noida?' => 'Yes. UP RERA covers both residential and commercial real estate — office spaces, retail shops, SCO plots, commercial floors in mixed-use buildings, and business parks. Any commercial project in Noida Sector 62, 63, or any other UP sector must have a valid UP RERA registration before you sign any agreement.',
        'Does UP RERA apply to resale properties?' => 'UP RERA primarily governs new projects under construction or recently completed projects being sold for the first time. Resale of older properties between two private parties is not covered. However, the agent facilitating the resale in Uttar Pradesh must hold a valid UP RERA agent registration.',
        'Can NRIs use UP RERA to protect their investments in Noida?' => 'Yes. UP RERA protects all buyers equally regardless of where they reside. NRIs investing in Noida or Greater Noida have the same rights as resident Indians. Complaints can be filed online through up-rera.in without physically being present in India.',
        'What is the difference between UP RERA registration and Occupancy Certificate (OC)?' => 'UP RERA registration is done at the beginning of a project — it is the legal permission to sell. An Occupancy Certificate (OC) is issued at the end by the Noida Authority or relevant local body, certifying that the building is constructed as per approved plans and is safe to occupy. Both documents are essential before you take possession.',
    ];
@endphp

<div class="rr">
    <section class="rr-hero">
        <nav aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> / UP RERA</nav>
        <h1>UP RERA — <span>Know Your Rights</span><br>Before You Buy</h1>
        <p>Everything you need to understand UP RERA, verify registered projects in Noida &amp; Greater Noida, and protect your investment.</p>
        <ul><li>🏢 Noida &amp; Greater Noida</li><li>✅ RERA-Compliant Projects Only</li><li>🔍 Verify Before You Invest</li></ul>
    </section>

    <section class="rr-sec">
        <p class="rr-kicker">Overview</p>
        <h2>What is UP RERA?</h2>
        <p>UP RERA — Uttar Pradesh Real Estate Regulatory Authority — is the state-level regulatory body established under the Real Estate (Regulation and Development) Act, 2016. It came into effect on <strong>1 May 2017</strong> and governs all real estate projects in Uttar Pradesh, including Noida, Greater Noida, Ghaziabad, Lucknow, and every other district.</p>
        <p>Before UP RERA, buyers in UP faced rampant project delays, hidden charges, misleading carpet area calculations, and zero accountability from builders. UP RERA changed all of that. It created a single, transparent authority where every project must be registered, all details are publicly visible, and buyers have a fast legal route to complain if something goes wrong.</p>
        <p><strong>Official Portal:</strong> <a href="https://up-rera.in" target="_blank" rel="noopener noreferrer">up-rera.in</a></p>
    </section>

    <section class="rr-sec">
        <p class="rr-kicker">Key Provisions</p>
        <h2>What UP RERA Mandates for Builders</h2>
        <div class="rr-grid">
            @foreach ($features as [$icon, $title, $text])
                <article class="rr-card"><span aria-hidden="true">{{ $icon }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></article>
            @endforeach
        </div>
    </section>

    <section class="rr-sec">
        <p class="rr-kicker">Verification</p>
        <h2>How to Verify a Project on UP RERA Portal</h2>
        <p class="rr-center">Takes less than 2 minutes. Do this before signing any agreement or paying any amount.</p>
        <ol class="rr-steps">
            @foreach ($steps as [$title, $text])
                <li><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
        <div class="rr-band">
            <div><h3>UP RERA Official Portal</h3><p>All projects in Noida, Greater Noida, Ghaziabad, Lucknow and across Uttar Pradesh must be registered here. Verify any project or agent instantly — for free.</p></div>
            <a class="rr-btn" href="https://up-rera.in" target="_blank" rel="noopener noreferrer">🔗 Visit UP RERA</a>
        </div>
    </section>

    <section class="rr-sec">
        <h2>UP RERA Protections at a Glance</h2>
        <div class="rr-table">
            <table>
                <thead><tr><th>Protection</th><th>What It Means for You as a UP Buyer</th></tr></thead>
                <tbody>
                    @foreach ($table as $name => $meaning)
                        <tr><td><strong>{{ $name }}</strong></td><td>{{ $meaning }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="rr-sec">
        <p class="rr-kicker">FAQs</p>
        <h2>Frequently Asked Questions About UP RERA</h2>
        @foreach ($faqs as $q => $a)
            <details name="rera"><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
        @endforeach
    </section>

    <section class="rr-sec">
        <div class="rr-band">
            <div><h3>Looking for UP RERA-Verified Projects in Noida?</h3><p>We only deal in fully registered and compliant projects. Every project we recommend comes with a verifiable UP RERA number and complete disclosure.</p></div>
            <a class="rr-btn" href="{{ url('/connect_with_us') }}">Talk to Our Team →</a>
        </div>
    </section>
</div>
@endsection