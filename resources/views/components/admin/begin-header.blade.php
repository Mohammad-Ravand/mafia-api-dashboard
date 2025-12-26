@props(['title'])

<!-- Begin Page Header-->
<div class="row">
    <div class="page-header">
        <div class="d-flex align-items-center">
            <h2 class="page-header-title">{{ $title }}</h2>
            @isset($tools)
                <div>
                    <div class="page-header-tools">
                        {{ $tools }}
                    </div>
                </div>
            @endisset
        </div>
    </div>
</div>
<!-- End Page Header -->
