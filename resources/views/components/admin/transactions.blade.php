@extends('layouts.app')
@section('title', 'Money Transactions')@section('heading', 'Money Transactions')@section('crumb', 'Operations /
Transactions')
@php
    $dir = isset($transactions) && isset($orders) ? null : include resource_path('views/Admin/mock/directory.php');
    $list = $transactions ?? $dir['transactions'];
    $ords = $orders ?? $dir['orders'];
    $sum = fn($t) => collect($list)->where('type', $t)->sum('amount');
    $fees = collect($ords)->where('status', 'refused')->sum('reviewing_cost');
    $tone = ['charge_wallet' => 'reviewing', 'fixer_earning' => 'finished', 'platform_commission' => 'accepted'];
    $months = collect($list)->groupBy(fn($t) => substr($t['date'], 0, 7))->sortKeys();
    $names = [
        'charge_wallet' => 'Wallet charges',
        'fixer_earning' => 'Fixer earnings',
        'platform_commission' => 'Platform commission',
    ];
    $chart = [
        'labels' => $months->keys()->map(fn($m) => date('M Y', strtotime($m . '-01')))->all(),
        'names' => $names,
        'amount' => [],
        'count' => [],
    ];
    foreach (array_keys($tone) as $k) {
        $chart['amount'][$k] = $months->map(fn($g) => round($g->where('type', $k)->sum('amount'), 2))->values()->all();
        $chart['count'][$k] = $months->map(fn($g) => $g->where('type', $k)->count())->values()->all();
    }
@endphp
@section('content')
    <div class="page-head">
        <div><span class="eyebrow">Operations</span>
            <h2 class="display">The ledger</h2>
            <p class="text-2 m-0">Fixers receive 70% and the platform 30% of fixer + tools cost.</p>
        </div>
    </div>
    <div class="sum reveal">
        <div style="--c:var(--accent)"><b class="mono">EGP
                {{ number_format($sum('platform_commission'), 2) }}</b><small>Platform revenue (30%)</small></div>
        <div style="--c:var(--primary)"><b class="mono">EGP {{ number_format($sum('fixer_earning'), 2) }}</b><small>Fixer
                earnings (70%)</small></div>
        <div style="--c:var(--info)"><b class="mono">EGP {{ number_format($sum('charge_wallet'), 2) }}</b><small>Wallet
                charges</small></div>
        <div style="--c:var(--danger)"><b class="mono">EGP {{ number_format($fees, 2) }}</b><small>Reviewing fees, refused
                orders (separate)</small></div>
    </div>
    <div class="panel reveal mb-4">
        <div class="panel-h">
            <div><span class="eyebrow">Monthly breakdown</span>
                <h2>Money by transaction type</h2>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <div class="seg" role="group" aria-label="Metric"><button type="button" data-metric="amount"
                        aria-pressed="true">EGP</button><button type="button" data-metric="count"
                        aria-pressed="false">Count</button></div>
                <div class="seg" role="group" aria-label="Layout"><button type="button" data-layout="grouped"
                        aria-pressed="true">Grouped</button><button type="button" data-layout="stacked"
                        aria-pressed="false">Stacked</button></div>
            </div>
        </div>
        <div class="panel-b">
            <div class="chart-box skel"><canvas id="txChart" role="img"
                    aria-label="Monthly money by transaction type"></canvas></div>
            <p class="small text-2 mt-3 mb-0">Hover a month for its total. Fixer earnings and platform commission always
                split 70 / 30.</p>
        </div>
    </div>
    <x-table-shell search="Search by id, order, name…" label="transactions" :per="10" :dates="true"
        :chips="['type', array_keys($tone)]">
        <thead>
            <tr>
                <th data-sort="num">ID</th>
                <th data-sort="num">Order</th>
                <th class="d-none d-md-table-cell" data-sort>Sender</th>
                <th data-sort>Receiver</th>
                <th>Type</th>
                <th data-sort="num">Amount (EGP)</th>
                <th data-sort>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($list as $t)
                @php $detail = ['t' => 'Transaction #' . $t['id'], 's' => str_replace('_', ' ', $t['type']), 'sec' => [['h' => 'Transfer', 'kv' => [['Type', str_replace('_', ' ', $t['type'])], ['Amount', 'EGP ' . number_format($t['amount'], 2)], ['Order', $t['order_id'] ? '#' . $t['order_id'] : 'None (wallet top-up)'], ['Sender (client)', $t['sender'] ?? 'None'], ['Receiver', $t['receiver'] . ($t['receiver_type'] ? ' (' . $t['receiver_type'] . ')' : '')], ['Date', $t['date']]]], ['h' => 'How it works', 'kv' => [['Rule', ['charge_wallet' => 'Client tops up own wallet.', 'fixer_earning' => '70% of fixer + tools cost paid to the fixer.', 'platform_commission' => '30% of fixer + tools cost kept by the platform.'][$t['type']]]]]]]; @endphp
                <tr tabindex="0" data-type="{{ $t['type'] }}" data-date="{{ $t['date'] }}"
                    data-detail="{{ json_encode($detail) }}">
                    <td class="mono" data-v="{{ $t['id'] }}">#{{ $t['id'] }}</td>
                    <td class="mono" data-v="{{ $t['order_id'] ?? 0 }}">{{ $t['order_id'] ? '#' . $t['order_id'] : '—' }}</td>
                    <td class="d-none d-md-table-cell">{{ $t['sender'] ?? '—' }}</td>
                    <td>{{ $t['receiver'] }}</td>
                    <td><span class="stamp s-{{ $tone[$t['type']] }}">{{ str_replace('_', ' ', $t['type']) }}</span></td>
                    <td class="mono pos" data-v="{{ $t['amount'] }}">+ {{ number_format($t['amount'], 2) }}</td>
                    <td class="mono">{{ $t['date'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </x-table-shell>
    <script type="application/json" id="fx-tx">{!! json_encode($chart, JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
@endsection
@push('vendor')
    <script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
@endpush
@push('scripts')
    <script>
        (function() {
            const box = document.querySelector('.chart-box'),
                el = document.getElementById('fx-tx');
            if (!box) return;
            if (!window.Chart) {
                box.classList.remove('skel');
                box.innerHTML =
                    '<div class="chart-err">Chart unavailable.<br>Check vendor/chartjs/chart.umd.min.js.</div>';
                return
            }
            const D = JSON.parse(el.textContent),
                css = v => getComputedStyle(document.documentElement).getPropertyValue(v).trim(),
                keys = Object.keys(D.names),
                st = {
                    metric: 'amount',
                    layout: 'grouped'
                };
            const nf = new Intl.NumberFormat('en', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }),
                cf = new Intl.NumberFormat('en', {
                    notation: 'compact'
                });
            let c;
            const build = anim => {
                c && c.destroy();
                const t = css('--text-2'),
                    b = css('--border'),
                    col = [css('--info'), css('--primary'), css('--accent')],
                    stk = st.layout === 'stacked';
                Chart.defaults.font.family = "'JetBrains Mono',monospace";
                Chart.defaults.font.size = 11;
                c = new Chart(document.getElementById('txChart'), {
                    type: 'bar',
                    data: {
                        labels: D.labels,
                        datasets: keys.map((k, i) => ({
                            label: D.names[k],
                            data: D[st.metric][k],
                            backgroundColor: col[i]
                        }))
                    },
                    options: {
                        maintainAspectRatio: false,
                        animation: anim ? {} : false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    color: t
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: x => ' ' + x.dataset.label + ': ' + (st.metric === 'amount' ?
                                        'EGP ' + nf.format(x.parsed.y) : x.parsed.y + ' transactions'),
                                    footer: i => {
                                        const s = i.reduce((a, x) => a + x.parsed.y, 0);
                                        return 'Month total: ' + (st.metric === 'amount' ? 'EGP ' + nf
                                            .format(s) : s)
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: stk,
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: t
                                }
                            },
                            y: {
                                stacked: stk,
                                beginAtZero: true,
                                grid: {
                                    color: b
                                },
                                ticks: {
                                    color: t,
                                    callback: v => cf.format(v)
                                }
                            }
                        }
                    }
                })
            };
            document.querySelectorAll('[data-metric],[data-layout]').forEach(b => b.addEventListener('click', () => {
                const k = b.dataset.metric ? 'metric' : 'layout';
                st[k] = b.dataset.metric || b.dataset.layout;
                b.parentElement.querySelectorAll('button').forEach(x => x.setAttribute('aria-pressed', x ===
                    b));
                build(true)
            }));
            box.classList.remove('skel');
            build(true);
            document.addEventListener('fx:theme', () => build(false))
        })();
    </script>
@endpush


