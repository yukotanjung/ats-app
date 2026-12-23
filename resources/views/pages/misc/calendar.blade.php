<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Calendar', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Calendar --}}
    <div class="col-12 mb-3">
        <div id="kt_calendar"></div>
    </div>
</div>

{{-- modal re-schedule --}}
@include('pages.components.global._reschedule')