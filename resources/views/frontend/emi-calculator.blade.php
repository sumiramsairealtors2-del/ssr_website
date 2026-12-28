@extends('layouts.frontend')

@section('title', 'EMI Calculator')

@section('content')
    <section class="projects">
        <div class="container">
            <main data-testid="site-chrome-main" id="main-content"
                class="pt-[var(--em-header-clearance)] has-[.hero-shutter]:pt-0">

                <section class="emi" aria-labelledby="emi-title">
                    <header class="emi-head">
                        <h2 id="emi-title">Home Loan EMI Calculator</h2>
                        <p>Find out your monthly EMI before you decide on a property. Enter your loan amount, interest rate,
                            and repayment period — results show up instantly.</p>
                    </header>

                    <div class="emi-wrap">
                        <div>
                            <label for="emi-amount">Loan amount (₹)</label>
                            <input type="number" id="emi-amount" value="3000000" min="0" step="50000">
                            <input type="range" data-for="emi-amount" min="100000" max="50000000" step="50000"
                                value="3000000" aria-label="Loan amount slider">

                            <label for="emi-rate">Interest rate (% per year)</label>
                            <input type="number" id="emi-rate" value="8.5" min="0" step="0.05">
                            <input type="range" data-for="emi-rate" min="5" max="18" step="0.05" value="8.5"
                                aria-label="Interest rate slider">

                            <label for="emi-years">Repayment period (years)</label>
                            <input type="number" id="emi-years" value="20" min="1" max="40" step="1">
                            <input type="range" data-for="emi-years" min="1" max="30" step="1" value="20"
                                aria-label="Repayment period slider">
                        </div>

                        <div class="emi-chart">
                            <canvas id="emi-pie" aria-label="Principal and interest pie chart" role="img"></canvas>
                        </div>

                        <div class="emi-result" aria-live="polite">
                            <p>Monthly EMI</p>
                            <strong id="emi-monthly">—</strong>
                            <dl>
                                <div>
                                    <dt>Principal</dt>
                                    <dd id="emi-principal">—</dd>
                                </div>
                                <div>
                                    <dt>Total interest</dt>
                                    <dd id="emi-interest">—</dd>
                                </div>
                                <div>
                                    <dt>Total payment</dt>
                                    <dd id="emi-total">—</dd>
                                </div>
                            </dl>
                            <small>This is an estimate. Your bank’s rate, fees and terms may change the actual EMI.</small>
                        </div>
                    </div>

                    <div class="emi-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>EMI</th>
                                    <th>Interest</th>
                                    <th>Principal</th>
                                    <th>Balance</th>
                                </tr>
                            </thead>
                            <tbody id="emiTable"></tbody>
                        </table>
                    </div>
                </section>

                <section class="emi-info">
                    <h2>What Is an EMI?</h2>
                    <p>EMI stands for Equated Monthly Instalment. It is the fixed amount you pay your bank or lender every
                        month until your home loan is fully paid off.</p>
                    <p>Each EMI has two parts:</p>
                    <ul>
                        <li><strong>Principal</strong> — the actual loan amount you borrowed</li>
                        <li><strong>Interest</strong> — the cost the bank charges for lending you the money</li>
                    </ul>
                    <p>In the early months of your loan, a larger share of your EMI goes toward interest. As you keep
                        paying, more of it goes toward the principal. This is how every home loan works — whether it is from
                        SBI, HDFC, ICICI, or any other lender.</p>

                    <h2>How to Use This Calculator</h2>
                    <p>It takes less than a minute.</p>
                    <div class="step-box">
                        <h3>Step 1 — Enter your loan amount</h3>
                        <p>This is the amount you plan to borrow from the bank. If a property costs ₹80 lakhs and you are
                            putting in ₹20 lakhs from your own pocket, your loan amount is ₹60 lakhs.</p>
                    </div>
                    <div class="step-box">
                        <h3>Step 2 — Enter the interest rate</h3>
                        <p>This is the rate your bank is offering. Home loan rates in India currently range between 8.5% and
                            10.5% per year depending on your bank and credit profile.</p>
                    </div>
                    <div class="step-box">
                        <h3>Step 3 — Enter the loan tenure</h3>
                        <p>This is how many years you want to take to repay the loan. Most home loans in India go up to 20
                            or 30 years.</p>
                    </div>
                    <div class="step-box">
                        <h3>Step 4 — See your result</h3>
                        <p>The calculator shows your monthly EMI, total interest payable, and total repayment amount over
                            the full tenure.</p>
                    </div>

                    <h2>EMI Examples for Common Loan Amounts in Noida</h2>
                    <p>Here is a quick reference table to give you an idea of what your EMI might look like. These are
                        calculated at a 9% annual interest rate.</p>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Loan Amount</th>
                                    <th>10 Years</th>
                                    <th>15 Years</th>
                                    <th>20 Years</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>₹ 30 Lakhs</td>
                                    <td>₹ 38,003 / month</td>
                                    <td>₹ 30,428 / month</td>
                                    <td>₹ 26,992 / month</td>
                                </tr>
                                <tr>
                                    <td>₹ 50 Lakhs</td>
                                    <td>₹ 63,338 / month</td>
                                    <td>₹ 50,713 / month</td>
                                    <td>₹ 44,986 / month</td>
                                </tr>
                                <tr>
                                    <td>₹ 75 Lakhs</td>
                                    <td>₹ 95,007 / month</td>
                                    <td>₹ 76,070 / month</td>
                                    <td>₹ 67,479 / month</td>
                                </tr>
                                <tr>
                                    <td>₹ 1 Crore</td>
                                    <td>₹ 1,26,676 / month</td>
                                    <td>₹ 1,01,427 / month</td>
                                    <td>₹ 89,973 / month</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p><strong>Note:</strong> These figures are for reference only. Actual EMI may vary based on your bank's
                        interest rate, processing fees, and loan terms.</p>

                    <h2>Three Things That Decide Your EMI</h2>
                    <div class="info-grid">
                        <div class="info-card">
                            <h3>Loan Amount</h3>
                            <p>The more you borrow, the higher your EMI. A larger down payment reduces your monthly outgo.
                            </p>
                        </div>
                        <div class="info-card">
                            <h3>Interest Rate</h3>
                            <p>Even a 0.5% difference in interest rate can noticeably change your EMI over a long-term loan.
                            </p>
                        </div>
                        <div class="info-card">
                            <h3>Loan Tenure</h3>
                            <p>A longer tenure means a lower EMI, but higher total interest over time.</p>
                        </div>
                    </div>

                    <h2>A Few Things Worth Knowing Before You Apply for a Home Loan</h2>
                    <ul>
                        <li>Check your credit score first. A CIBIL score of 750 or above usually helps you get better loan
                            terms.</li>
                        <li>Factor in registration charges, stamp duty, GST, and maintenance deposits separately from your
                            EMI.</li>
                        <li>Compare rates from at least three banks before finalising your loan.</li>
                        <li>Keep your total EMI obligations under 40–45% of your monthly income.</li>
                        <li>Pre-approved home loans can speed up the buying process if you plan to purchase soon.</li>
                    </ul>

                    <h2>Why Calculate Your EMI Before You Finalise a Property</h2>
                    <p>A lot of buyers in Noida shortlist a property first and check loan feasibility later. That often
                        leads to disappointment — either the bank does not approve the full amount, or the EMI turns out to
                        be higher than expected.</p>
                    <p>If you calculate first, you know your budget before you visit a single site. You can walk into
                        property discussions knowing exactly what you can comfortably afford every month.</p>
                    <p>Our team at Sumiram Sai Realtors helps buyers do this from the very first conversation. If you want
                        to talk through your budget before shortlisting any property, reach out to us.</p>

                    <h2>Frequently Asked Questions About Home Loan EMI</h2>
                    <div class="faq-item"><input type="checkbox" id="faq1" class="faq-toggle"><label for="faq1"
                            class="faq-question">Is this EMI calculator free to use?</label>
                        <div class="faq-answer">
                            <p>Yes, completely. There is no sign-up, no form to fill, and no charge. You can use it as many
                                times as you want.</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq2" class="faq-toggle"><label for="faq2"
                            class="faq-question">How accurate is the EMI shown?</label>
                        <div class="faq-answer">
                            <p>The calculator uses the standard EMI formula used by banks. The result is highly accurate
                                based on the inputs you enter.</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq3" class="faq-toggle"><label for="faq3"
                            class="faq-question">What is the standard EMI formula?</label>
                        <div class="faq-answer">
                            <p>EMI = [P × R × (1 + R)^N] ÷ [(1 + R)^N − 1]<br><br>P = Loan amount<br>R = Monthly interest
                                rate<br>N = Loan tenure in months</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq4" class="faq-toggle"><label for="faq4"
                            class="faq-question">Does a longer loan tenure reduce my EMI?</label>
                        <div class="faq-answer">
                            <p>Yes. A longer tenure lowers your monthly EMI, but it also increases the total interest you
                                pay over the life of the loan.</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq5" class="faq-toggle"><label for="faq5"
                            class="faq-question">Can I use this calculator for commercial property loans?</label>
                        <div class="faq-answer">
                            <p>Yes. The same EMI formula works for commercial property loans as well. Just enter your loan
                                amount, interest rate, and tenure.</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq6" class="faq-toggle"><label for="faq6"
                            class="faq-question">What interest rate should I enter if I am still comparing banks?</label>
                        <div class="faq-answer">
                            <p>Use 9% as a starting point. Once you receive an actual offer from a bank, you can update the
                                calculator with the exact rate.</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq7" class="faq-toggle"><label for="faq7"
                            class="faq-question">Does prepaying the loan change my EMI?</label>
                        <div class="faq-answer">
                            <p>Your EMI usually stays the same after a prepayment, but the extra amount reduces the
                                principal, helping you close the loan earlier.</p>
                        </div>
                    </div>
                    <div class="faq-item"><input type="checkbox" id="faq8" class="faq-toggle"><label for="faq8"
                            class="faq-question">What documents do I need to apply for a home loan in Noida?</label>
                        <div class="faq-answer">
                            <p>Typically, banks ask for identity proof, address proof, salary slips, ITR documents, bank
                                statements, and property papers.</p>
                        </div>
                    </div>

                    <div class="cta-box">
                        <h2>Need Help Planning Your Property Budget?</h2>
                        <p>Our team has been helping buyers in Noida NCR since 2021. If you are trying to decide between
                            properties, understand the real cost of buying, or figure out how much loan you can comfortably
                            take — we are happy to help.</p>
                        <p>No sales pressure. Just a straightforward conversation.</p>
                        <p>📞 Call us: <a href="tel:+917293100100">+91 72931 00100</a><br>
                            📧 Email: <a href="mailto:info@sumiramsairealtors.com">info@sumiramsairealtors.com</a><br>
                            📍 Visit us: G-192, Sector 63, Noida, Uttar Pradesh — 201301</p>
                    </div>
                </section>
            </main>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            var root = document.querySelector('.emi');
            var $ = function (id) { return document.getElementById('emi-' + id); };
            var money = function (n) { return '₹ ' + Math.round(n).toLocaleString('en-IN'); };
            var chart = null;

            function drawChart(principal, interest) {
                if (typeof Chart === 'undefined') return;
                if (chart) {
                    chart.data.datasets[0].data = [principal, interest];
                    chart.update();
                    return;
                }
                chart = new Chart($('pie'), {
                    type: 'pie',
                    data: {
                        labels: ['Principal', 'Interest'],
                        datasets: [{ data: [principal, interest], backgroundColor: ['#12110f', '#d4ad62'] }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { callbacks: { label: function (c) { return c.label + ': ' + money(c.parsed); } } }
                        }
                    }
                });
            }

            function drawTable(p, r, n, emi) {
                var balance = p;
                var rows = '';
                // 40 saal (480 mahine) se lambi table nahi banegi
                for (var i = 1; i <= n && n <= 480; i++) {
                    var interest = balance * r;
                    var principal = i === n ? balance : emi - interest;
                    balance = Math.max(balance - principal, 0);
                    rows += '<tr><td>' + i + '</td><td>' + money(principal + interest) + '</td><td>' + money(interest) +
                        '</td><td>' + money(principal) + '</td><td>' + money(balance) + '</td></tr>';
                }
                document.getElementById('emiTable').innerHTML = rows;
            }

            function calculate() {
                var p = Number($('amount').value);
                var r = Number($('rate').value) / 1200;
                var n = Math.round(Number($('years').value) * 12);

                if (!(p > 0 && r >= 0 && n > 0)) {
                    ['monthly', 'principal', 'interest', 'total'].forEach(function (id) { $(id).textContent = '—'; });
                    drawChart(0, 0);
                    document.getElementById('emiTable').innerHTML = '';
                    return;
                }

                var emi = r === 0 ? p / n : p * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1);
                $('monthly').textContent = money(emi);
                $('principal').textContent = money(p);
                $('interest').textContent = money(emi * n - p);
                $('total').textContent = money(emi * n);
                drawChart(p, Math.max(emi * n - p, 0));
                drawTable(p, r, n, emi);
            }

            root.querySelectorAll('input[type=range]').forEach(function (range) {
                var box = document.getElementById(range.dataset.for);
                range.addEventListener('input', function () { box.value = range.value; calculate(); });
                box.addEventListener('input', function () { range.value = box.value; calculate(); });
            });

            calculate();
        })();
    </script>
@endsection