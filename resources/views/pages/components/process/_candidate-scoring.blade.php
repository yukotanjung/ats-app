<div class="col-12 row p-0 m-0 my-8">
    <div class="col-12 h-auto p-0">
        <form id="cor-score" style="display: none;">
            {{-- Candidate Scoring Form Header --}}
            <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header border-0 pt-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1" id="cor-title"></h3>
                    <div class="card-toolbar gap-8">
                        <div class="border-radius-pill score-candidate failed font-size-heading-4 px-4 py-2">Candidate Score : <span id="cor-score-total">0</span>% (<span id="cor-score-status">Strongly Not Recommended</span>)</div>
                    </div>
                </div>
                <div class="card-body border-0 pb-8">
                    <span class="text-color-main-text font-size-heading-2" id="cor-desc"></span>
                </div>

            </div>

            {{-- Candidate Scoring Form --}}
            <div id="cor-items" class="form-group m-0 p-0"></div>

            <input type="hidden" name="cor_result[section_id]">
            <input type="hidden" name="cor_result[section_name]">
            <input type="hidden" name="cor_result[description]">
            <input type="hidden" name="cor_result[total_score]">
            <input type="hidden" name="cor_result[status_score]">
            <input type="hidden" name="cor_result[competency]">

            <div class="d-flex justify-content-end gap-24" id="btn-core">
                <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium btn-300 disabled">Prev</button>
                <button type="button" id="btn-score-next" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium btn-300">Next</button>
            </div>
        </form>
    </div>

    <div class="col-12 h-auto p-0">
        <form id="pos-score" style="display: none;">
            {{-- Candidate Scoring Form Header - Position Competence --}}
            <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header border-0 pt-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1" id="pos-title"></h3>
                    <div class="card-toolbar gap-8">
                        <div class="border-radius-pill score-candidate failed font-size-heading-4 px-4 py-2">Candidate Score : <span id="pos-score-total">0</span>% (<span id="pos-score-status">Strongly Not Recommended</span>)</div>
                    </div>
                </div>
                <div class="card-body border-0 pb-8">
                    <span class="text-color-main-text font-size-heading-2" id="pos-desc"></span>
                </div>

            </div>

            {{-- Candidate Scoring Form - Position Competence --}}
            <div id="pos-items" class="form-group m-0 p-0"></div>

            <input type="hidden" name="pos_result[section_id]">
            <input type="hidden" name="pos_result[section_name]">
            <input type="hidden" name="pos_result[description]">
            <input type="hidden" name="pos_result[total_score]">
            <input type="hidden" name="pos_result[status_score]">
            <input type="hidden" name="pos_result[competency]">

            <div class="d-flex justify-content-end gap-24">
                <button type="button" id="btn-score-prev" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium btn-300">Prev</button>
                <button type="button" class="btn btn-outline-primary border-radius-8 font-size-content-label-medium btn-300 disabled">Next</button>
            </div>
        </form>
    </div>

    <div class="col-12 h-auto p-0">
        <form id="score" style="display: none">
            {{-- Candidate Scoring Form Remark --}}
            <div class="card card-custom card-fit card-border gutter-b border-radius-8">
                <div class="card-header d-flex flex-column border-0 py-8">
                    <h3 class="card-title text-color-high-contrast font-size-heading-1 mb-2 mt-0 mx-0 p-0">Interviewer's Remarks</h3>
                    <span class="text-color-main-text font-size-heading-2 mb-8 mt-0 mx-0 p-0">Please give your remarks about this candidate</span></span>

                    <div class="form-group w-100 m-0 p-0">
                        <textarea class="form-control text-color-main-text font-size-content-label-medium" id="remarks" rows="6" placeholder="Add description here" name="remarks"></textarea>
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>
                </div>
            </div>

            <input type="hidden" name="iid">
            <input type="hidden" name="full_name">
            <input type="hidden" name="email">
            <button type="submit" id="btn-score" form="score" class="btn btn-primary border-radius-8 font-size-content-label-medium float-right btn-300">Submit</button>
        </form>
    </div>
</div>
