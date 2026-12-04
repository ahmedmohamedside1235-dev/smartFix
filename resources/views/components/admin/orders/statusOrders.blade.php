@php
    $status = [
        'pending' => 'fa-hourglass-half',
        'reviewing' => 'fa-magnifying-glass',
        'priced' => 'fa-tag',
        'accepted' => 'fa-handshake',
        'refused' => 'fa-ban',
        'finished' => 'fa-circle-check',
    ];
@endphp

<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Client</th>
                <th>Fixer</th>
                <th>Status</th>
                <th>Scheduled</th>
                <th>Total</th>
                <th>Rating</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody data-type="orders" data-status="{{ $statusOrder }}">
            @forelse ($orders as $order)
                <tr data-bs-toggle="offcanvas" onclick="insertDataOffcanvas( '{{ $order->id }}', 'order')"
                    href="#detailPanelOrder" >
                    <td class="d-flex gap-2 align-items-center eyebrow"> #{{ strtoupper(substr($order->id, -8)) }} </td>

                    <td>{{ $order->client->name }}</td>

                    <td> {{ $order->fixer->name }}</td>

                    <td>
                        <span class="stamp {{ $order->status }}">
                            <i class="fa-solid {{ $status["$order->status"] }}"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    <td> {{ $order->scheduled_at ?? '---' }}</td>

                    <td>
                        {{ is_null($order->total_cost) ? '---' : number_format($order->total_cost, 2) }}
                    </td>

                    <td>
                        @if ($order->rate)
                            @for ($i = 1; $i <= $order->rate; $i++)
                                <span class="eyebrow"><i class="fa-solid fa-star icon"></i></span>
                            @endfor

                            @for ($i = 1; $i <= 5 - $order->rate; $i++)
                                <span class="eyebrow"><i class="fa-regular fa-star icon"></i></span>
                            @endfor
                        @else
                            <p class="text-2 mb-0">Not Rated</p>
                        @endif
                    </td>

                    <td>{{ $order->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class=" py-5">
                        <i class="fa-solid fa-folder-open fa-2x text-muted mb-3"></i>
                        <h6 class="mb-1">No Records Found</h6>
                        <p class="text-muted mb-0">
                            There are no {{ $statusOrder }} orders to display yet.
                        </p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($orders->count() != 0)
    @php
        $current = $orders->currentPage();
        $last = $orders->lastPage();
        $edge = 2;
        $dotsAdded = false;
    @endphp

    <div
        class="paginate mt-4 d-flex justify-content-lg-between justify-content-center align-items-center px-3 pb-3 flex-wrap flex-column-reverse flex-lg-row">

        <div class="paginate-info mt-2 mt-lg-0 text-center text-lg-start">
            <p class="mb-0 text-2 fs-6">{{ $orders->count() }} of {{ $orders->total() }} orders</p>
        </div>

        <nav aria-label="Page navigation">
            <ul class="pagination mb-lg-0">

                {{-- Prev --}}
                <li class="page-item me-1"
                    onclick="getPaginationData('{{ max($current - 1, 1) }}' , 'orders' , this , '{{ $statusOrder }}')">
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
                            onclick="getPaginationData('{{ $i }}' , 'orders' , this , '{{ $statusOrder }}')">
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
                    onclick="getPaginationData('{{ min($current + 1, $last) }}' , 'orders' , this , '{{ $statusOrder }}')">
                    <a class="page-link {{ $current == $last ? 'disabled hide' : '' }}">
                        <i class="fa-solid fa-angles-right"></i>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
@endif
