<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FJ Lubricants — Distribution &amp; Inventory Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #0f2922 100%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .fj-nav {
            padding: 18px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .fj-brand {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #fff;
            text-decoration: none;
        }
        .fj-brand span { color: #10b981; }
        .fj-hero {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 60px 0;
        }
        .fj-badge {
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .fj-title {
            font-size: clamp(2rem, 4vw, 3.2rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 18px;
        }
        .fj-subtitle {
            color: #94a3b8;
            font-size: 17px;
            max-width: 560px;
            margin-bottom: 30px;
        }
        .fj-btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            color: #fff;
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .fj-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.3);
        }
        .fj-feature-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 24px;
            height: 100%;
            transition: border-color 0.2s, transform 0.2s;
        }
        .fj-feature-card:hover {
            border-color: rgba(16, 185, 129, 0.45);
            transform: translateY(-3px);
        }
        .fj-feature-card h5 { font-weight: 700; margin-bottom: 8px; color: #fff; }
        .fj-feature-card p { color: #94a3b8; font-size: 14px; margin: 0; }
        .fj-footer {
            padding: 18px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            color: #64748b;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="fj-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="fj-brand">FJ <span>Lubricants</span></a>
            <div>
                @auth
                    <a href="{{ route('home') }}" class="fj-btn-primary py-2 px-4">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="fj-btn-primary py-2 px-4">Sign In</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="fj-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="fj-badge">Distribution &amp; Inventory Management</span>
                    <h1 class="fj-title">Smart Control for Your Lubricants Business</h1>
                    <p class="fj-subtitle">
                        Manage local sales, distributor billing, customer &amp; vendor ledgers, recoveries, and real-time stock — all in one fast, unified portal.
                    </p>
                    @auth
                        <a href="{{ route('home') }}" class="fj-btn-primary">Go to Dashboard &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="fj-btn-primary">Sign In to Portal &rarr;</a>
                    @endauth
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="fj-feature-card">
                                <h5>Sales &amp; Billing</h5>
                                <p>Fast local &amp; distributor invoicing with scheme, discount, and return tracking.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="fj-feature-card">
                                <h5>Live Ledgers</h5>
                                <p>Instant customer and vendor ledgers with opening, debit, credit, and closing balances.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="fj-feature-card">
                                <h5>Recoveries</h5>
                                <p>Track salesman-wise daily recoveries, adjustments, and payment history.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="fj-feature-card">
                                <h5>Analytics</h5>
                                <p>Monthly sales vs. purchase insights, top products, and top customers at a glance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="fj-footer">
        <div class="container">
            &copy; {{ date('Y') }} FJ Lubricants. All rights reserved.
        </div>
    </footer>
</body>
</html>
