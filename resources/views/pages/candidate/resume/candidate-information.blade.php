<div class="row">
    {{-- Header --}}
    <div class="col-12 text-center mb-5">
        <h1 class="text-color-main-text font-size-heading-1 pb-2">Candidate Information</h1>
        <span class="text-color-main-text font-size-heading-4 d-inline-block w-40">Our company requires you to fill out your information inorder to complete the hiring process</span>
    </div>
   

     {{-- Candidate Resume Form --}}
     <div class="col-12 mb-3">
        @include('pages.components.candidate._upload-resume-form', ['page' => 'no login'])
    </div>
    
</div>