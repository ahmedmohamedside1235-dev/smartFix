<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') SmartFix</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js', 'resources/css/Auth/auth.scss'])
</head>

<body>
    <div class="auth">
        <div class="row vh-100 g-0 gx-lg-2">
            <div class="col-md-6 col-lg-7">
                <div class="item h-100">
                    <div class="auth-art p-3 p-sm-4 p-lg-5  h-100 d-flex justify-content-between flex-column">
                        <div class="brand mb-4 mb-lg-0 d-flex align-items-center gap-3">
                            <span class="brand-mark d-flex justify-content-center align-items-center">F</span>
                            <span>
                                <p class="mb-1 head">Smart Fix</p>
                                <p class="mb-0">Admin Workshop</p>
                            </span>
                        </div>
                        <div class="auth-copy position-relative z-3 d-flex justify-content-center flex-column h-100">
                            <p class="eyebrow mb-2">Workshop Ledger</p>
                            <h1 class="head">Every job, <span>measured twice.</span></h1>
                            <p class="order">Orders, fixers, wallets and payouts, kept in one honest ledger.</p>
                            <div class="auth-stamps mt-3 d-flex align-items-center gap-3">
                                <span class="stamp finished"><i class="fa-solid me-1 fa-circle-check"></i>
                                    finished</span>
                                <span class="stamp priced"><i class="fa-solid me-1 fa-tag"></i> priced</span>
                                <span class="stamp reviewing">
                                    <i class="fa-solid me-1 fa-magnifying-glass"></i> reviewing
                                </span>
                            </div>
                        </div>
                        <p class="position-relative z-3 date mt-3 mt-lg-0">© {{ date('Y') }} Smart Fix</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-5 part2 justify-content-center align-items-center d-flex">
                <div class="item">
                    <div class="auth-form content">
                        <button
                            class="btn icon-btn theme-toggle auth-theme justify-content-center align-items-center d-flex"
                            data-theme-toggle aria-label="Toggle theme">
                            {{-- <i class="fa-solid fa-sun sun"></i> --}}
                            <i class="fa-solid fa-moon moon"></i>
                        </button>
                        <div class="auth-data py-5">@yield('content')</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
