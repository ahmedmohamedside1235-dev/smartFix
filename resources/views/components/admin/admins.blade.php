<div class="container py-5">
    <div class="page-head d-flex justify-content-between mb-4">

        <div class="info">
            <span class="eyebrow">People</span>
            <h2 class="display">Admin team</h2>
            <p class="text-2 m-0">
                <span class="eyebrow">{{ $admins->total() }}</span>
                admins. Seniority is decided by account creation date.
            </p>
        </div>

        <a href="{{ route('admin.register') }}" class="btn"><i class="fa-solid fa-user-plus me-2"></i>Create admin</a>
    </div>

    <div class="content">
        <div class="row g-1">

            <div class="col-12 col-md-8">
                <div class="item-search">
                    <input type="search" class="search form-control" name="search" placeholder="Search admin">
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
                        <th>Admin</th>
                        <th class="d-none d-md-table-cell" data-sort>Gender</th>
                        <th data-sort>Created</th>
                        <th>Seniority</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody data-type="admins">
                    @foreach ($admins as $admin)
                        <tr data-bs-toggle="offcanvas" onclick="insertDataOffcanvas('{{ $admin->id }}', 'admin')"
                            href="#detailPanelAdmin" data-id="{{ $admin->id }}">
                            <td class="d-flex gap-2 align-items-center">
                                @if ($admin->photo)
                                    <img src="{{ asset('storage/' . $admin->photo) }}" class="img-fluid avatar me-2"
                                        alt="">
                                @else
                                    <span class="avatar d-flex justify-content-center align-items-center me-2">
                                        {{ mb_substr($admin->name, 0, 1) }}
                                    </span>
                                @endif

                                <div class="info">
                                    <p class="mb-0">{{ $admin->name }}</p>
                                    <div class="text-2 small">
                                        {{ $admin->email }}
                                    </div>
                                </div>
                            </td>

                            <td>{{ $admin->gender }}</td>

                            <td class="mono">{{ $admin->created_at->format('Y-m-d') }}</td>

                            <td>
                                @if (Auth::user()->created_at->gt($admin->created_at))
                                    <span class="stamp priced">
                                        <i class="fa-solid fa-lock"></i>Senior
                                    </span>
                                @else
                                    <span class="text-2">Junior</span>
                                @endif
                            </td>
                            <td>
                                <span class="status me-1 position-relative {{ $admin->online ? 'on' : '' }}"></span>
                                <span class="stamp {{ $admin->is_banned ? 'refused' : 'finished' }}" data-status>
                                    <i
                                        class="fa-solid {{ $admin->is_banned ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                    {{ $admin->is_banned ? 'Banned' : 'Active' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($admins->count() != 0)
            @php
                $current = $admins->currentPage();
                $last = $admins->lastPage();
                $edge = 2;
                $dotsAdded = false;
            @endphp

            <div
                class="paginate mt-4 px-3 pb-3 d-flex justify-content-center justify-content-lg-between align-items-center flex-wrap flex-column-reverse flex-lg-row">

                <div class="paginate-info mt-2 mt-lg-0 text-center text-lg-start">
                    <p class="mb-0 text-2 fs-6">{{ $admins->count() }} of {{ $admins->total() }} admins</p>
                </div>

                <nav aria-label="Page navigation">
                    <ul class="pagination mb-md-0">
                        {{-- Prev --}}
                        <li class="page-item me-1"
                            onclick="getPaginationData('{{ max($current - 1, 1) }}' , 'admins' , this)">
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
                                    onclick="getPaginationData('{{ $i }}' , 'admins' , this)">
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
                            onclick="getPaginationData('{{ min($current + 1, $last) }}' , 'admins' , this)">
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


<div class="offcanvas offcanvas-end" id="detailPanelAdmin" aria-labelledby="detailPanelAdminTitle" aria-modal="true"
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
