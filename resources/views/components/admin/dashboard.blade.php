@extends('layouts.app')
@section('title', 'Dashboard')@section('heading', 'Workshop Overview')@section('crumb', 'Dashboard')
@php
    // DATA SOURCE: a controller-provided $dashboard array wins; otherwise the mock file is used.
    // To go live later: return view('Admin.dashboard', ['dashboard' => [...same shape as Admin/mock/dashboard.php...]]).
    $d = $dashboard ?? null;
    if (!$d) {
        $d = include resource_path('views/Admin/mock/dashboard.php');
    }
    $pipeline = $d['pipeline'];
    $max = max(1, max(array_column($pipeline, 1)));
    $refused = $d['refused_count'];
    $fees = $d['reviewing_fees_refused'];
    $fixerShare = $d['fixer_share'];
    $platform = $d['platform_commission'];
    $split = $fixerShare + $platform; // 70/30 uses ONLY these two values
    $fixerPct = $split > 0 ? round(($fixerShare / $split) * 100, 1) : 0;
    $platPct = $split > 0 ? round(100 - $fixerPct, 1) : 0;
    $ledger = $d['ledger'];
    $orders = $d['recent_orders'];
    $tx = $d['recent_transactions'];
    $queue = $d['approval_queue'];
    $activity = $d['activity'];
@endphp
@section('content')
    <div class="row g-4">
        <div class="col-12 reveal">
            <div class="panel">
                <div class="panel-h">
                    <div><span class="eyebrow">Order pipeline</span>
                        <h2>Where every job stands</h2>
                    </div><span class="mono text-2">Nov 2026</span>
                </div>
                <div class="pipeline">
                    @foreach ($pipeline as [$s, $n, $c])
                        <div class="" style="--c:{{ $c }}"><x-status-stamp :status="$s" />
                            <div class="n mt-3" data-count="{{ $n }}">0</div>
                            <div class="bar"><b data-w="{{ round(($n / $max) * 100) }}"></b></div>
                            <div class="t">orders</div>
                        </div>
                    @endforeach
                </div>
                <div class="branch"><i class="fa-solid fa-code-branch me-2"></i><x-status-stamp status="refused" /> <span
                        class="ms-2"><strong class="mono">{{ $refused }}</strong> orders branched out of the
                        pipeline this month</span></div>
            </div>
        </div>

        <div class="col-lg-7 reveal" style="animation-delay:.08s">
            <div class="panel h-100">
                <div class="panel-h">
                    <div><span class="eyebrow">Platform revenue</span>
                        <h2>The 70 / 30 split</h2>
                    </div>
                </div>
                <div class="panel-b">
                    <div class="display" style="font-size:2.6rem;line-height:1">EGP <span data-count="{{ $platform }}"
                            data-dec="2">0</span></div>
                    <div class="text-2 mb-3">Platform commission (30% of fixer + tools cost)</div>
                    <div class="ribbon" role="img"
                        aria-label="Fixers {{ $fixerPct }}%, platform {{ $platPct }}%">
                        <span style="background:var(--primary)" data-w="{{ $fixerPct }}">{{ $fixerPct }}%
                            Fixers</span>
                        <span style="background:var(--accent)" data-w="{{ $platPct }}">{{ $platPct }}%
                            Platform</span>
                    </div>
                    <div class="legend">
                        <span><i style="background:var(--primary)"></i>Fixer earnings <b
                                class="mono">{{ number_format($fixerShare, 2) }}</b></span>
                        <span><i style="background:var(--accent)"></i>Platform commission <b
                                class="mono">{{ number_format($platform, 2) }}</b></span>
                    </div>
                    <div class="fees-line"><span><i class="fa-solid fa-receipt me-2"></i>Reviewing fees from refused orders
                            <small class="text-2">(separate income, not part of the 70/30)</small></span><b
                            class="mono">EGP {{ number_format($fees, 2) }}</b></div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 reveal" style="animation-delay:.14s">
            <div class="panel h-100">
                <div class="panel-h">
                    <div><span class="eyebrow">The ledger</span>
                        <h2>System at a glance</h2>
                    </div>
                </div>
                <div class="panel-b">
                    <dl class="ledger">
                        @foreach ($ledger as $k => $v)
                            <div>
                                <dt>{{ $k }}</dt>
                                <dd class="mono">{{ number_format($v) }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-6 reveal">
            <div class="panel">
                <div class="panel-h">
                    <h2>Orders statistics</h2><span class="mono text-2">6 months</span>
                </div>
                <div class="panel-b">
                    <div class="chart-box skel"><canvas id="ordersChart" aria-label="Orders by month"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 reveal">
            <div class="panel">
                <div class="panel-h">
                    <h2>Revenue analytics</h2><span class="mono text-2">EGP thousands</span>
                </div>
                <div class="panel-b">
                    <div class="chart-box skel"><canvas id="revenueChart" aria-label="Revenue by month"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 reveal">
            <div class="panel">
                <div class="panel-h">
                    <h2>Recent orders</h2><a class="btn-ghost text-decoration-none"
                        href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : '#' }}">View all</a>
                </div>
                <div class="tbl-wrap">
                    <table class="fx-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Client</th>
                                <th>Fixer</th>
                                <th>Status</th>
                                <th class="text-end">Cost (EGP)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as [$id, $c, $f, $sp, $st, $cost])
                                <tr>
                                    <td class="mono">#{{ $id }}</td>
                                    <td><span class="avatar me-2">{{ mb_substr($c, 0, 1) }}</span>{{ $c }}</td>
                                    <td>{{ $f }}<div class="text-2 small">{{ $sp }}</div>
                                    </td>
                                    <td><x-status-stamp :status="$st" /></td>
                                    <td class="mono text-end">{{ $cost }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4 reveal">
            <div class="panel h-100">
                <div class="panel-h">
                    <div><span class="eyebrow">Approval queue</span>
                        <h2>Fixers awaiting you</h2>
                    </div><span class="demo-tag">Demo</span>
                </div>
                <div class="panel-b tray">
                    @foreach ($queue as [$n, $sp, $city])
                        <div class="tray-i"><span class="avatar">{{ mb_substr($n, 0, 1) }}</span>
                            <div class="flex-grow-1"><strong>{{ $n }}</strong>
                                <div class="text-2 small">{{ $sp }} · {{ $city }}</div>
                            </div>
                            <button class="btn-fx" data-approve="{{ $n }}"
                                aria-label="Demo approve {{ $n }} (does not save)"
                                title="Demo only: does not approve"><i class="fa-solid fa-check"></i></button>
                        </div>
                    @endforeach
                    <div class="demo-note"><i class="fa-solid fa-flask me-2"></i>Demo interaction: approving here does
                        <strong>not</strong> approve the fixer or change the database.</div>
                    <div class="text-2 small mt-2">Approved <strong
                            class="mono">{{ $ledger['Approved fixers'] }}</strong> of <strong
                            class="mono">{{ $ledger['Total fixers'] }}</strong> fixers.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 reveal">
            <div class="panel">
                <div class="panel-h">
                    <h2>Recent transactions</h2>
                </div>
                <div class="panel-b">
                    <ul class="feed">
                        @foreach ($tx as [$t, $who, $amt, $cls, $ic])
                            <li><span class="dot" style="--c:var(--accent)"><i
                                        class="fa-solid {{ $ic }}"></i></span>
                                <div class="flex-grow-1">
                                    <div class="mono small">{{ $t }}</div>
                                    <div class="text-2 small">{{ $who }}</div>
                                </div><strong class="mono {{ $cls }}">{{ $amt }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-6 reveal">
            <div class="panel">
                <div class="panel-h">
                    <h2>System activity</h2>
                </div>
                <div class="panel-b">
                    <ul class="feed">
                        @foreach ($activity as [$ic, $c, $txt, $ago])
                            <li><span class="dot" style="--c:var(--{{ $c }})"><i
                                        class="fa-solid {{ $ic }}"></i></span>
                                <div class="flex-grow-1">{{ $txt }}<div class="text-2 small mono">
                                        {{ $ago }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script type="application/json" id="fx-charts">{!! json_encode($d['charts'], JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
@endsection