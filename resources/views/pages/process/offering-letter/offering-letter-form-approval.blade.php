<div class="row">
    {{-- Candidate Profile --}}
    <div class="col-12 mb-5">
        @include('pages.components.candidate._candidate-profile', ['page' => 'offering-letter-approval'])
    </div>

    {{-- Offering Letter Form --}}
    <div class="col-12 mb-5">
        @include('pages.components.process._form-offering-letter', ['page' => 'approval'])
    </div>

</div>
