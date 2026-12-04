<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Fix</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js', 'resources/css/Admin/admin.scss', 'resources/js/admins/admin.js'])
</head>

<body>
    @include('partials.sidebar')

    <div class="backdrop"></div>
    <div class="main">
        <div class="tab-content" id="nav-tabContent">

            <div class="tab-pane fade show active" id="nav-dashboard" role="tabpanel">
                <x-admin.profile />
            </div>

            <div class="tab-pane fade" id="nav-admins" role="tabpanel">
                <x-admin.admins :admins="$data['admins']" />
            </div>

            <div class="tab-pane fade" id="nav-clients" role="tabpanel">
                <x-admin.clients :clients="$data['clients']" />
            </div>

            <div class="tab-pane fade" id="nav-fixers" role="tabpanel">
                <x-admin.fixers :fixers="$data['fixers']" />
            </div>

            <div class="tab-pane fade" id="nav-orders" role="tabpanel">
                <x-admin.orders :orders="$data['orders']" />
            </div>

        </div>
    </div>

    <div class="message system">
        <p class="alert">No change the same information</p>
    </div>

    <script>
        let authUser = @json(Auth::user());
    </script>
</body>

</html>
