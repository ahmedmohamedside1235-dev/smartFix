<div class="container py-5">
    <div class="page-head d-flex justify-content-between mb-4">

        <div class="info">
            <span class="eyebrow">People</span>
            <h2 class="display">Fixers</h2>
            <p class="text-2 m-0"> Review applications, approve and manage service providers.</p>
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
                    <select name="specialty" id="Specialty" class="form-select">
                        <option value="all" selected>Specialty:all</option>
                        <option value="carpenter">Carpenter</option>
                        <option value="plumber">Plumber</option>
                        <option value="electrician">Electrician</option>
                        <option value="house_cleaner">House Cleaner</option>
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="item-search">
                    <select name="city" id="City" class="form-select">
                        <option value="all" selected>City:all</option>
                        <option value="alexandria">Alexandria</option>
                        <option value="cairo">Cairo</option>
                        <option value="giza">Giza</option>
                        <option value="luxor">Luxor</option>
                        <option value="mansoura">Mansoura</option>
                        <option value="tanta">Tanta</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="status">
            <ul class="nav nav-pills" id="pills-tab">
                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3 active" id="pills-allFixer-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-allFixer" type="button" role="tab" aria-controls="pills-allFixer"
                        aria-selected="true">All</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-approvedFixer-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-approvedFixer" type="button" role="tab"
                        aria-controls="pills-approvedFixer" aria-selected="false">Approved</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link me-3" id="pills-pendingFixer-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-pendingFixer" type="button" role="tab"
                        aria-controls="pills-pendingFixer" aria-selected="false">Pending</button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-bannedFixer-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-bannedFixer" type="button" role="tab"
                        aria-controls="pills-bannedFixer" aria-selected="false">Banned</button>
                </li>

            </ul>
            <div class="tab-content" id="pills-tabContent">

                <div class="tab-pane fade show active" id="pills-allFixer" role="tabpanel"
                    aria-labelledby="pills-allFixer-tab" tabindex="0">
                    <x-admin.fixers.statusFixers :fixers="$fixers['allFixers']" :statusFixer="'all'" />
                </div>

                <div class="tab-pane fade" id="pills-approvedFixer" role="tabpanel"
                    aria-labelledby="pills-approvedFixer-tab" tabindex="0">
                    <x-admin.fixers.statusFixers :fixers="$fixers['approvedFixers']" :statusFixer="'approved'" />
                </div>

                <div class="tab-pane fade" id="pills-pendingFixer" role="tabpanel"
                    aria-labelledby="pills-pendingFixer-tab" tabindex="0">
                    <x-admin.fixers.statusFixers :fixers="$fixers['pendingFixers']" :statusFixer="'pending'" />
                </div>

                <div class="tab-pane fade" id="pills-bannedFixer" role="tabpanel"
                    aria-labelledby="pills-bannedFixer-tab" tabindex="0">
                    <x-admin.fixers.statusFixers :fixers="$fixers['bannedFixers']" :statusFixer="'banned'" />
                </div>

            </div>
        </div>
    </div>
</div>


<div class="offcanvas offcanvas-end" id="detailPanelFixer" aria-labelledby="detailPanelFixerTitle" aria-modal="true"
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
