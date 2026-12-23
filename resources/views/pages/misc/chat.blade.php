{{-- Chat --}}
<div class="row">
    @include('pages.components.title._title', [
        'title' => 'Chat', 
        'title_sub' => null, 
        'back' => true,
        'breadcrumb' => true
    ])
</div>

<div class="row" style="overflow: hidden; height: 75vh;">
    <div class="col-4 m-0 h-100">
        <div class="row h-100">
            <div class="col-12 pr-3">
                <div class="card-toolbar gap-8">
                    <div class="input-icon">
                        <input id="search" value="" type="text" class="form-control border-radius-8 py-6" placeholder="Search...">
                        <span>
                            <i class="flaticon2-search-1 icon-md"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-12 pr-1 h-100">
                <div class="overflow-auto mt-5 pb-16 pr-1 h-100">
                    <div>
                        <div class="card card-border bg-white border border-top border-bottom border-radius-8 mb-3">
                            <div id="chat-list" class="py-4">
                                <div class="card-body row m-0 p-0">
    
                                    <div class="px-4 w-100" id="loading-chat-list">
                                        <div class="col-12 m-0 px-4">
                                            <div class="border-radius-8 d-flex flex-row m-0 py-2 h-auto">
                                                <div class="ssc-circle mr-4" style="width:40px;height:40px"></div>
                                                <div class="d-flex flex-column flex-root">
                                                    <div class="ssc-line w-100 mb-4"></div>
                                                    <div class="ssc-line w-100"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div id="chat-list-content" class="row m-0 p-0 w-100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-8 d-flex flex-column m-0 h-100">
        <div class="card card-border border-radius-8 flex-root overflow-hidden h-100" id="loading-croom">
            <div class="card-header border-0 bg-white p-0">
                <div class="d-flex flex-row m-0 p-4">
                    <div class="ssc-circle mr-4" style="width:60px;height:60px"></div>
                    <div class="d-flex flex-column pl-4 flex-root">
                        <div class="ssc-head-line w-50 mb-4 mt-1"></div>
                        <div class="ssc-line w-25"></div>
                    </div>
                </div>

                <hr class="m-0">
            </div>

            <div class="card-body h-100 m-0 p-0">
                <div class="position-absolute bg-white bottom-0 w-100 p-4">
                    <div class="ssc-head-line border-radius-8 w-100" style="height: 50px;"></div>
                </div>
                
            </div>
        </div>

        <div class="card card-border border-radius-8 flex-root overflow-hidden h-100" id="croom" style="display: none;">
            <div class="card-header border-0 bg-white p-0" id="croom-header" style="display: none;">
                <div class="d-flex flex-row m-0 p-4">
                    <img class="croom-photo rounded-circle fit-image cursor-pointer" id="croom-photo" src="/media/candidate.png" onerror="this.src=window.location.origin+'/media/candidate.png'" width="60" height="60" alt="">
                    <div class="d-flex flex-column pl-4">
                        <a href="#" class="text-color-main-text font-weight-boldest font-size-1-8-rem" id="croom-name"></a>
                        <span class="text-color-main-text font-size-heading-4" id="croom-online-status"></span>
                    </div>
                </div>

                <hr class="m-0">
            </div>

            <div class="card-body d-flex flex-column overflow-auto h-100 m-0 p-0" style="height: inherit;">
                <div class="py-2 px-4 h-100" id="chat-box">
                    <div class="h-100 w-100" id="loading-detail-chat" style="display: none;">
                        <div class="d-flex flex-column align-items-center w-100">
                            <div class="spinner spinner-track spinner-primary spinner-center mt-8"></div>
                        </div>
                    </div>

                    <div class="h-100 w-100" id="no-detail-chat" style="display: none;">
                        <div class="d-flex flex-column align-items-center w-100">
                            <span class="text-left text-color-miscellanous font-size-paragraphs-caption font-italic text-center mt-4 w-100">You have no chat history whit this candidate</span>
                        </div>
                    </div>

                    <div class="h-100 w-100" id="no-selected-detail-chat">
                        <div class="d-flex flex-column align-items-center w-100">
                            <span class="text-left text-color-miscellanous font-size-paragraphs-caption font-italic text-center mt-4 w-100">Select candidate from list to show detail chat here</span>
                        </div>
                    </div>

                    <div class="h-100 w-100" id="detail-chat" style="display: none;">
                        {{-- <div class="receiver d-flex flex-column mr-auto mt-5 pr-8 w-auto" style="max-width: 100%;">
                                <div class="bg-grey-E7E7E7 border-radius-24 mr-auto py-2 px-4 w-auto" style="max-width: 100%;">
                                    <p class="text-left text-color-main-text font-size-heading-5 m-0 p-0">Hi!</p>
                                </div>

                                <span class="text-left text-color-miscellanous font-size-paragraphs-caption chat-time-receiver">Today, 8.30pm</span>
                            </div>

                            <div class="receiver d-flex flex-column mr-auto mt-2 pr-8 w-auto" style="max-width: 100%;">
                                <div class="bg-grey-E7E7E7 border-radius-24 mr-auto py-2 px-4 w-auto" style="max-width: 100%;">
                                    <p class="text-left text-color-main-text font-size-heading-5 m-0 p-0">How are you?</p>
                                </div>

                                <span class="text-left text-color-miscellanous font-size-paragraphs-caption chat-time-receiver">Today, 8.30pm</span>
                            </div>

                            <div class="sender d-flex flex-column ml-auto mt-5 pl-8 w-auto" style="max-width: 100%;">
                                <div class="bg-secondary-blue-600 border-radius-24 ml-auto py-2 px-4 w-auto" style="max-width: 100%;">
                                    <p class="text-right text-white font-size-heading-5 m-0 p-0">Good, how about you?</p>
                                </div>

                                <span class="text-right text-color-miscellanous font-size-paragraphs-caption"><span class="chat-time-sender">Today, 8.33pm</span> <i class="la la-check-double read-status text-color-secondary-blue-600"></i></span>
                            </div>

                            <div class="receiver d-flex flex-column mr-auto mt-5 pr-8 w-auto" style="max-width: 100%;">
                                <div class="bg-grey-E7E7E7 border-radius-24 mr-auto py-2 px-4 w-auto" style="max-width: 100%;">
                                    <p class="text-left text-color-main-text font-size-heading-5 m-0 p-0">Good, thanks for asking me back!</p>
                                </div>

                                <span class="text-left text-color-miscellanous font-size-paragraphs-caption chat-time-receiver">Today, 8.35pm</span>
                            </div> --}}
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 m-0 p-4 w-100">
                <form id="form-chat" class="m-0 p-0" style="display: none">
                    <input type="hidden" name="message_id" id="croom-msg-id">
                    <input type="hidden" name="candidate_id" id="croom-cid">
                    <input type="hidden" name="token" id="croom-ctoken">
                    <div class="form-control form-control-solid position-relative border-radius-8 m-0 py-2 px-0 h-auto" onclick="$('.emoji-wysiwyg-editor').focus()" style="cursor: text;">
                        <div class="input-icon input-icon-right">
                            <textarea class="form-control bg-transparent border-0 position-relative emoji-picker-container text-color-main-text pr-18 w-100" id="message" name="message" rows="1" placeholder="Type your message here..." data-emojiable="true" data-emoji-input="unicode"></textarea>
                            {{-- <input type="text" class="form-control form-control-solid border-radius-8 py-6 w-100" placeholder="Type your message here..." aria-label="Type your message here..." aria-describedby="basic-addon1" /> --}}
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>