<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Fixer</th>
                <th>Specialty</th>
                <th class="d-none d-md-table-cell">City</th>
                <th>Rating</th>
                <th class="d-none d-lg-table-cell">Review Cost</th>
                <th>Status</th>
                <th>Account</th>
            </tr>
        </thead>
        <tbody data-type="fixers" data-status="{{ $statusFixer }}">
            @forelse ($fixers as $fixer)
                <tr data-bs-toggle="offcanvas" onclick="insertDataOffcanvas('{{ $fixer->id }}', 'fixer')"
                    href="#detailPanelFixer" data-id="{{ $fixer->id }}">
                    <td class="d-flex gap-2 align-items-center">
                        @if ($fixer->photo)
                            <img src="{{ asset('storage/' . $fixer->photo) }}" class="img-fluid avatar me-2"
                                alt="">
                        @else
                            <span class="avatar d-flex justify-content-center align-items-center me-2">
                                {{ mb_substr($fixer->name, 0, 1) }}
                            </span>
                        @endif

                        <div class="info">
                            <p class="mb-0">{{ $fixer->name }}</p>
                            <div class="text-2 small">
                                {{ $fixer->email }}
                            </div>
                        </div>

                    </td>

                    <td class="d-none d-md-table-cell">{{ $fixer->specialty }}</td>

                    <td class="d-none d-md-table-cell"> {{ $fixer->city }}</td>

                    <td class="d-none d-md-table-cell">
                        @if ($fixer->rate)
                            @for ($i = 1; $i <= $fixer->rate; $i++)
                                <span class="eyebrow"><i class="fa-solid fa-star icon"></i></span>
                            @endfor

                            @for ($i = 1; $i <= 5 - $fixer->rate; $i++)
                                <span class="eyebrow"><i class="fa-regular fa-star icon"></i></span>
                            @endfor
                        @else
                            <p class="text-2 mb-0">Not Rated</p>
                        @endif
                    </td>

                    <td>{{ $fixer->reviewing_cost }}</td>

                    <td>
                        <span class="status me-1 position-relative {{ $fixer->online ? 'on' : '' }}"></span>

                        <span class="stamp {{ $fixer->is_banned ? 'refused' : 'finished' }}" data-status><i
                                class="fa-solid {{ $fixer->is_banned ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                            {{ $fixer->is_banned ? 'Banned' : 'Active' }}</span>
                    </td>

                    <td>
                        <span class="stamp {{ !$fixer->approved ? 'priced' : 'finished' }}" data-status-approve><i
                                class="fa-solid {{ !$fixer->approved ? 'fa-hourglass-half' : 'fa-person-circle-check' }}"></i>
                            {{ !$fixer->approved ? 'Pending' : 'Approved' }}</span>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="fa-solid fa-folder-open fa-2x text-muted mb-3"></i>
                        <h6 class="mb-1">No Records Found</h6>
                        <p class="text-muted mb-0">
                            There are no {{ $statusFixer }} fixers to display yet.
                        </p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($fixers->count() != 0)
    @php
        $current = $fixers->currentPage();
        $last = $fixers->lastPage();
        $edge = 2;
        $dotsAdded = false;
    @endphp

    <div
        class="paginate mt-4 px-3 pb-3 d-flex justify-content-center justify-content-lg-between align-items-center flex-wrap flex-column-reverse flex-lg-row">

        <div class="paginate-info mt-2 mt-lg-0 text-center text-lg-start">
            <p class="mb-0 text-2 fs-6">{{ $fixers->count() }} of {{ $fixers->total() }} fixers</p>
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination mb-md-0">
                {{-- Prev --}}
                <li class="page-item me-1"
                    onclick="getPaginationData('{{ max($current - 1, 1) }}' , 'fixers' , this , '{{ $statusFixer }}')">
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
                            onclick="getPaginationData('{{ $i }}' , 'fixers' , this , '{{ $statusFixer }}')">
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
                    onclick="getPaginationData('{{ min($current + 1, $last) }}' , 'fixers' , this , '{{ $statusFixer }}')">
                    <a class="page-link {{ $current == $last ? 'disabled hide' : '' }}">
                        <i class="fa-solid fa-angles-right"></i>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
@endif
