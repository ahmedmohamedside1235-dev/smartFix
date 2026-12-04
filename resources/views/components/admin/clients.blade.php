<div class="container py-5">
    <div class="page-head d-flex justify-content-between mb-4">

        <div class="info">
            <span class="eyebrow">People</span>
            <h2 class="display">Clients</h2>
            <p class="text-2 m-0">
                <span class="eyebrow">{{ $clients->total() }}</span>
                registered clients
            </p>
        </div>
    </div>

    <div class="content">
        <div class="row g-1">

            <div class="col-12 col-md-8">
                <div class="item-search">
                    <input type="search" class="search form-control" name="search" placeholder="Search client">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="item-search">
                    <select name="gender" id="Gender" class="form-select">
                        <option value="all" selected>Gender:all</option>
                        <option value="male">Male</option>
                        <option value="female">female</option>
                    </select>
                </div>
            </div>

            <div class="col-6 col-md-2">
                <div class="item-search">
                    <select name="status" id="Status" class="form-select">
                        <option value="all" selected>Status:all</option>
                        <option value="active">Active</option>
                        <option value="banned">Banned</option>
                    </select>
                </div>
            </div>

        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Orders</th>
                        <th>age</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody data-type="clients">
                    @foreach ($clients as $client)
                        <tr data-bs-toggle="offcanvas" href="#detailPanelClient"
                            onclick="insertDataOffcanvas('{{ $client->id }}' , 'client')"
                            data-id="{{ $client->id }}">
                            <td class="d-flex gap-2 align-items-center text-start">
                                @if ($client->photo)
                                    <img src="{{ asset('storage/' . $client->photo) }}" class="img-fluid avatar me-2"
                                        alt="">
                                @else
                                    <span class="avatar d-flex justify-content-center align-items-center me-2">
                                        {{ mb_substr($client->name, 0, 1) }}
                                    </span>
                                @endif

                                <div class="info">
                                    <p class="mb-0">{{ $client->name }}</p>
                                    <div class="text-2 small">
                                        {{ $client->email }}
                                    </div>
                                </div>
                            </td>

                            <td>{{ $client->phone }}</td>

                            <td title="{{ $client->address }}">
                                {{ substr($client->address, 0, 20) }}...</td>

                            <td>{{ $client->orders_count }}</td>

                            <td><i class="fa-solid fa-person-cane eyebrow"></i> {{ $client->age }}</td>

                            <td>
                                <span class="status me-1 position-relative {{ $client->online ? 'on' : '' }}"></span>
                                <span class="stamp {{ $client->is_banned ? 'refused' : 'finished' }}" data-status><i
                                        class="fa-solid {{ $client->is_banned ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                    {{ $client->is_banned ? 'Banned' : 'Active' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($clients->count() != 0)
            @php
                $current = $clients->currentPage();
                $last = $clients->lastPage();
                $edge = 2;
                $dotsAdded = false;
            @endphp

            <div
                class="paginate mt-4 px-3 pb-3 d-flex justify-content-center justify-content-lg-between align-items-center flex-wrap flex-column-reverse flex-lg-row">

                <div class="paginate-info mt-2 mt-lg-0 text-center text-lg-start">
                    <p class="mb-0 text-2 fs-6">{{ $clients->count() }} of {{ $clients->total() }} clients</p>
                </div>

                <nav aria-label="Page navigation">
                    <ul class="pagination mb-md-0">
                        {{-- Prev --}}
                        <li class="page-item me-1"
                            onclick="getPaginationData('{{ max($current - 1, 1) }}' , 'clients' , this)">
                            <a class="page-link {{ $current == 1 ? 'disabled hide' : '' }}">
                                <i class="fa-solid fa-angles-left"></i>
                            </a>
                        </li>

                        {{-- Pages --}}
                        @for ($i = 1; $i <= $last; $i++)
                            @php
                                $isFirst = $i <= $edge;
                                $isLast = $i > $last - $edge;
                                $isCurrent = $i == $current;

                                $hideOnMobile = !$isCurrent && ($i == 2 || $i == $last - 1) ? 'd-none d-sm-block' : '';
                            @endphp


                            @if ($isFirst || $isLast || $isCurrent)
                                @php $dotsAdded = false; @endphp

                                <li class="page-item me-1 {{ $hideOnMobile }}"
                                    onclick="getPaginationData('{{ $i }}' , 'clients' , this)">
                                    <a class="page-link {{ $current == $i ? 'active' : '' }}">{{ $i }}</a>
                                </li>
                            @elseif (!$dotsAdded)
                                @php $dotsAdded = true; @endphp

                                <li class="page-item me-1">
                                    <a class="page-link disabled" style="pointer-events:none">...</a>
                                </li>
                            @endif
                        @endfor

                        {{-- Next --}}
                        <li class="page-item"
                            onclick="getPaginationData('{{ min($current + 1, $last) }}' , 'clients' , this)">
                            <a class="page-link {{ $current == $last ? 'disabled hide' : '' }}">
                                <i class="fa-solid fa-angles-right"></i>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        @endif
    </div>
</div>


<div class="offcanvas offcanvas-end" id="detailPanelClient" aria-labelledby="detailPanelClientTitle" aria-modal="true"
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
