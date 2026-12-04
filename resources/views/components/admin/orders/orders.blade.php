<div class="container py-5">
    <div class="page-head d-flex justify-content-between mb-4">

        <div class="info">
            <span class="eyebrow">Operations</span>
            <h2 class="display">Orders</h2>
            <p class="text-2 m-0">Click any order for its timeline and financial breakdown.</p>
        </div>
    </div>

    <div class="content">
        <div class="row g-1">

            <div class="col-12 col-md-8">
                <div class="item-search">
                    <input type="search" class="search form-control" name="search" placeholder="Search fixer">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="item-search">
                    <input type="date" class="form-control" name="from_date">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="item-search">
                    <input type="date" class="form-control" name="to_date">
                </div>
            </div>
        </div>

        <div class="status">
            <ul class="nav nav-pills" id="pills-tab">
                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3 active" id="pills-allOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-allOrders" type="button" role="tab" aria-controls="pills-allOrders"
                        aria-selected="true">All</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-pendingOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-pendingOrders" type="button" role="tab"
                        aria-controls="pills-pending" aria-selected="false">Pending</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-reviewingOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-reviewingOrders" type="button" role="tab"
                        aria-controls="pills-reviewing" aria-selected="false">Reviewing</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-pricedOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-pricedOrders" type="button" role="tab" aria-controls="pills-priced"
                        aria-selected="false">Priced</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-acceptedOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-acceptedOrders" type="button" role="tab"
                        aria-controls="pills-accepted" aria-selected="false">Accepted</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-refusedOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-refusedOrders" type="button" role="tab"
                        aria-controls="pills-refused" aria-selected="false">Refused</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-finishedOrders-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-finishedOrders" type="button" role="tab"
                        aria-controls="pills-finished" aria-selected="false">Finished</button>
                </li>

            </ul>
            <div class="tab-content" id="pills-tabContent">

                <div class="tab-pane fade show active" id="pills-allOrders" role="tabpanel"
                    aria-labelledby="pills-allOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['allOrders']" :statusOrder="'all'" />
                </div>

                <div class="tab-pane fade" id="pills-pendingOrders" role="tabpanel"
                    aria-labelledby="pills-pendingOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['pendingOrders']" :statusOrder="'pending'" />
                </div>

                <div class="tab-pane fade" id="pills-reviewingOrders" role="tabpanel"
                    aria-labelledby="pills-reviewingOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['reviewingOrders']" :statusOrder="'reviewing'" />
                </div>

                <div class="tab-pane fade" id="pills-pricedOrders" role="tabpanel"
                    aria-labelledby="pills-pricedOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['pricedOrders']" :statusOrder="'priced'" />
                </div>

                <div class="tab-pane fade" id="pills-acceptedOrders" role="tabpanel"
                    aria-labelledby="pills-acceptedOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['acceptedOrders']" :statusOrder="'accepted'" />
                </div>

                <div class="tab-pane fade" id="pills-refusedOrders" role="tabpanel"
                    aria-labelledby="pills-refusedOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['refusedOrders']" :statusOrder="'refused'" />
                </div>

                <div class="tab-pane fade" id="pills-finishedOrders" role="tabpanel"
                    aria-labelledby="pills-finishedOrders-tab" tabindex="0">
                    <x-admin.orders.statusOrders :orders="$orders['finishedOrders']" :statusOrder="'finished'" />
                </div>

            </div>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-end" id="detailPanelOrder" aria-labelledby="detailPanelOrderTitle" aria-modal="true"
    role="dialog">

    <div class="loading w-100 h-100 d-flex justify-content-center align-items-center">
        <div class="loading-content">
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

</div>
