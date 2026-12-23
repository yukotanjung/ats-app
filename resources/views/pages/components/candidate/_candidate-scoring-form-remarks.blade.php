{{-- Candidate Scoring Form Remark --}}
<div class="card card-custom card-fit card-border gutter-b border-radius-8">
    <div class="card-header d-flex flex-column border-0 py-5">
        <h3 class="card-title font-weight-bolder font-size-heading-1 text-dark mb-2 mt-0 mx-0 p-0">Interviewer's Remarks</h3>
        <span class="font-size-heading-2 text-muted mb-8 mt-0 mx-0 p-0">Please give your remarks about this candidate</span></span>
        <div class="form-group w-100 m-0 p-0">
            @if ($sample == 'scoring-result')
                <textarea class="form-control text-color-main-text font-size-content-label-medium" id="exampleTextarea" rows="6" placeholder="Add description here" name="remarks" disabled>3 years of experience in total as Associate Project Manager, suitable for Project Manager position (have prior experience as individual contributor & leading junior QA), experienced with a full cycle of production both manual & automation (API, Web, & Mobile)</textarea>
            @elseif ($sample == 'scoring-form-create')
                <textarea class="form-control text-color-main-text font-size-content-label-medium" id="exampleTextarea" rows="6" placeholder="Add description here" readonly disabled></textarea>
            @else
                <textarea class="form-control text-color-main-text font-size-content-label-medium" id="exampleTextarea" rows="6" placeholder="Add description here" name="remarks"></textarea>
            @endif
        </div>
    </div>
</div>