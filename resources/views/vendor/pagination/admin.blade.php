@if ($paginator->hasPages())
    <nav aria-label="صفحه‌بندی" class="mt-4">
        <ul class="pagination justify-content-center custom-admin-pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">
                        <i class="la la-angle-right"></i>
                        <span class="d-none d-sm-inline mr-1">قبلی</span>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        <i class="la la-angle-right"></i>
                        <span class="d-none d-sm-inline mr-1">قبلی</span>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">
                        <span class="d-none d-sm-inline ml-1">بعدی</span>
                        <i class="la la-angle-left"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link">
                        <span class="d-none d-sm-inline ml-1">بعدی</span>
                        <i class="la la-angle-left"></i>
                    </span>
                </li>
            @endif
        </ul>

        {{-- Showing results text --}}
        <div class="text-center mt-2">
            <small class="text-muted">
                نمایش {{ $paginator->firstItem() ?? 0 }} تا {{ $paginator->lastItem() ?? 0 }}
                از {{ $paginator->total() }} نتیجه
            </small>
        </div>
    </nav>

    <style>
        .custom-admin-pagination .page-link {
            border: 1px solid #e4e8ed;
            color: #5f6368;
            padding: 0.5rem 0.75rem;
            margin: 0 2px;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .custom-admin-pagination .page-link:hover {
            background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        .custom-admin-pagination .page-item.active .page-link {
            background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            z-index: 3;
        }

        .custom-admin-pagination .page-item.disabled .page-link {
            background-color: #f8f9fa;
            border-color: #e4e8ed;
            color: #adb5bd;
            cursor: not-allowed;
        }

        .custom-admin-pagination .page-item:first-child .page-link,
        .custom-admin-pagination .page-item:last-child .page-link {
            font-weight: 600;
        }

        /* RTL Support */
        [dir="rtl"] .custom-admin-pagination {
            direction: rtl;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .custom-admin-pagination .page-link {
                padding: 0.375rem 0.5rem;
                font-size: 13px;
            }
        }
    </style>
@endif
