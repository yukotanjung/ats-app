<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Edit Offering Letter', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])

    {{-- Candidate Profile --}}
    <div class="col-12 mb-5">
        @include('pages.components.candidate._candidate-profile', ['page' => 'offering-letter-form'])
    </div>

    {{-- Offering Letter Form --}}
    <div class="col-12 mb-5">
        @include('pages.components.process._form-offering-letter', ['page' => 'edit'])
    </div>

</div>
