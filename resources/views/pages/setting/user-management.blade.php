<div class="row">
    <div class="col-6">
        @include('pages.components.title._title-user', [
        'title' => 'User',
        'title_sub' => null,
        'back' => true,
        'breadcrumb' => true
        ])
    </div>
    <div class="col-6 text-right">
        <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-user">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.60039 10.8006C10.5552 10.8006 11.4708 10.4213 12.146 9.74617C12.8211 9.07104 13.2004 8.15537 13.2004 7.20059C13.2004 6.24581 12.8211 5.33013 12.146 4.655C11.4708 3.97987 10.5552 3.60059 9.60039 3.60059C8.64561 3.60059 7.72994 3.97987 7.05481 4.655C6.37968 5.33013 6.00039 6.24581 6.00039 7.20059C6.00039 8.15537 6.37968 9.07104 7.05481 9.74617C7.72994 10.4213 8.64561 10.8006 9.60039 10.8006ZM9.60039 13.2006C11.5099 13.2006 13.3413 13.9592 14.6916 15.3094C16.0418 16.6597 16.8004 18.491 16.8004 20.4006H2.40039C2.40039 18.491 3.15896 16.6597 4.50922 15.3094C5.85948 13.9592 7.69083 13.2006 9.60039 13.2006ZM19.2004 8.40059C19.2004 8.08233 19.074 7.7771 18.8489 7.55206C18.6239 7.32701 18.3187 7.20059 18.0004 7.20059C17.6821 7.20059 17.3769 7.32701 17.1519 7.55206C16.9268 7.7771 16.8004 8.08233 16.8004 8.40059V9.60059H15.6004C15.2821 9.60059 14.9769 9.72701 14.7519 9.95206C14.5268 10.1771 14.4004 10.4823 14.4004 10.8006C14.4004 11.1188 14.5268 11.4241 14.7519 11.6491C14.9769 11.8742 15.2821 12.0006 15.6004 12.0006H16.8004V13.2006C16.8004 13.5188 16.9268 13.8241 17.1519 14.0491C17.3769 14.2742 17.6821 14.4006 18.0004 14.4006C18.3187 14.4006 18.6239 14.2742 18.8489 14.0491C19.074 13.8241 19.2004 13.5188 19.2004 13.2006V12.0006H20.4004C20.7187 12.0006 21.0239 11.8742 21.2489 11.6491C21.474 11.4241 21.6004 11.1188 21.6004 10.8006C21.6004 10.4823 21.474 10.1771 21.2489 9.95206C21.0239 9.72701 20.7187 9.60059 20.4004 9.60059H19.2004V8.40059Z" fill="white"/>
            </svg>
            Add New User
        </button>
    </div>

    <div class="col-12 mb-3">
        <div class="card card-custom card-border border-radius-8 overflow-x-hidden">
            <div class="card-body p-8 m-0">
                <div class="float-right d-flex gap-8">
                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
                <table id="table-users" class="table border-0">
                    <thead>
                        <tr>
                            <th class="w-5">No</th>
                            <th class="w-30">Full Name</th>
                            {{-- <th class="w-20">Email</th> --}}
                            {{-- <th class="w-15">Department</th> --}}
                            <th class="w-30">Department</th>
                            <th class="w-15 text-center">Status</th>
                            <th class="w-15 text-center">Last Login</th>
                            <th class="w-5"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
    {{-- <div class="tab-pane fade" id="tab_users" role="tabpanel" aria-labelledby="tab_users">
        <div class="card card-custom card-border m-0 p-8">
            <div class="card-header border-0 m-0 p-0">
                <div class="d-flex">
                    <span class="col-12 font-size-heading-1 font-weight-boldest text-color-main-text m-0 p-0">User List</span>
                </div>

                <div class="card-toolbar m-0" style="height: fit-content;">
                    <button type="button" class="btn btn-primary btn-sm font-size-content-label-medium px-15" data-toggle="modal" data-target="#modal-user">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.60039 10.8006C10.5552 10.8006 11.4708 10.4213 12.146 9.74617C12.8211 9.07104 13.2004 8.15537 13.2004 7.20059C13.2004 6.24581 12.8211 5.33013 12.146 4.655C11.4708 3.97987 10.5552 3.60059 9.60039 3.60059C8.64561 3.60059 7.72994 3.97987 7.05481 4.655C6.37968 5.33013 6.00039 6.24581 6.00039 7.20059C6.00039 8.15537 6.37968 9.07104 7.05481 9.74617C7.72994 10.4213 8.64561 10.8006 9.60039 10.8006ZM9.60039 13.2006C11.5099 13.2006 13.3413 13.9592 14.6916 15.3094C16.0418 16.6597 16.8004 18.491 16.8004 20.4006H2.40039C2.40039 18.491 3.15896 16.6597 4.50922 15.3094C5.85948 13.9592 7.69083 13.2006 9.60039 13.2006ZM19.2004 8.40059C19.2004 8.08233 19.074 7.7771 18.8489 7.55206C18.6239 7.32701 18.3187 7.20059 18.0004 7.20059C17.6821 7.20059 17.3769 7.32701 17.1519 7.55206C16.9268 7.7771 16.8004 8.08233 16.8004 8.40059V9.60059H15.6004C15.2821 9.60059 14.9769 9.72701 14.7519 9.95206C14.5268 10.1771 14.4004 10.4823 14.4004 10.8006C14.4004 11.1188 14.5268 11.4241 14.7519 11.6491C14.9769 11.8742 15.2821 12.0006 15.6004 12.0006H16.8004V13.2006C16.8004 13.5188 16.9268 13.8241 17.1519 14.0491C17.3769 14.2742 17.6821 14.4006 18.0004 14.4006C18.3187 14.4006 18.6239 14.2742 18.8489 14.0491C19.074 13.8241 19.2004 13.5188 19.2004 13.2006V12.0006H20.4004C20.7187 12.0006 21.0239 11.8742 21.2489 11.6491C21.474 11.4241 21.6004 11.1188 21.6004 10.8006C21.6004 10.4823 21.474 10.1771 21.2489 9.95206C21.0239 9.72701 20.7187 9.60059 20.4004 9.60059H19.2004V8.40059Z" fill="white" />
                        </svg>
                        Add New User
                    </button>
                </div>
            </div>

            <div class="card-body m-0 p-0">
                <table id="table-users" class="table border-0">
                    <thead>
                        <tr>
                            <th class="font-size-content-label-strong text-color-miscellanous w-5">No</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-15">Full Name</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-20">Email</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-15">Mobile Phone</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-10">Position</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-10">Status</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-10">Last Login</th>
                            <th class="font-size-content-label-strong text-color-miscellanous w-15"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div> --}}
</div>

{{-- Model Add/Edit User --}}
@include('pages.components.about._user')

{{-- modal user access --}}
@include('pages.components.about._user-access')

{{-- Model Add/Edit User --}}
@include('pages.components.about._user')
