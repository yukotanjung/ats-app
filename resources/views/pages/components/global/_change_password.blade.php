{{-- modal change password --}}
<div class="modal fade" id="modalChangePassword" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="width:500px">
        <div class="modal-content border-radius-24 pt-5 pb-15 px-0">
            <div class="modal-header border-bottom-0 m-0 pt-0 pb-10 px-8">
                <div class="d-flex flex-column text-center m-0 pt-7 pb-0 px-0 w-100">
                    <h5 class="modal-title text-color-main-text font-size-heading-1 w-100 pt-0 pb-2">Change Password</h5>
                    <p class="text-color-main-text font-size-heading-4 m-0 p-0">Change your previous password into a new one</p>
                </div>
                <button id="btn-close-change-password" type="button" class="close mb-auto ml-auto" data-dismiss="modal" aria-label="Close">
                    <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.25 17.25L9.75 9.75M17.25 9.75L9.75 17.25" stroke="#ABABAB" stroke-width="2" stroke-linecap="round"/>
                        <path d="M13.5 26C20.4036 26 26 20.4036 26 13.5C26 6.59644 20.4036 1 13.5 1C6.59644 1 1 6.59644 1 13.5C1 20.4036 6.59644 26 13.5 26Z" stroke="#ABABAB" stroke-width="2"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body m-0 py-0 px-15">
                <form class="form-change-password row w-100 m-0 p-0" id="form-change-password" autocomplete="off">
                    <div class="col-12 form-group d-flex flex-column mb-8 p-0">
                        <label class="text-color-main-text font-size-paragraphs-h4 m-0 pb-2">Current Password</label>
                        <input type="text" class="form-control text-color-main-text font-size-paragraphs-h4 m-0" id="old_password" name="old_password" placeholder="Please enter your current password">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 form-group d-flex flex-column mb-8 p-0">
                        <label class="text-color-main-text font-size-paragraphs-h4 m-0 pb-2">New Password</label>
                        <input type="text" class="form-control text-color-main-text font-size-paragraphs-h4 m-0" id="password" name="password" placeholder="Add your new password">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 form-group d-flex flex-column mb-8 p-0">
                        <label class="text-color-main-text font-size-paragraphs-h4 m-0 pb-2">Confirm New Password</label>
                        <input type="text" class="form-control text-color-main-text font-size-paragraphs-h4 m-0" id="password_confirmation" name="password_confirmation" placeholder="Confirm your new password">
                        <span class="form-text font-size-content-caption text-color-primary-red mb-0"></span>
                    </div>

                    <div class="col-12 form-group p-0 m-0">
                        <button type="submit" class="btn btn-primary btn-block border-radius-8 font-size-content-label-medium" id="btn-change-password">Change Password</button>
                    </div>
                </form>

                <div class="success-change-password row m-0 p0">
                    <div class="col-12 text-center m-0 p-10">
                        <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M66.7251 19.875C54.8199 23.156 42.9957 26.7237 31.2626 30.575C30.1912 30.9221 29.2388 31.563 28.5139 32.4249C27.7891 33.2868 27.3208 34.335 27.1626 35.45C20.2376 87.4125 36.2376 125.325 55.3251 150.3C63.4065 160.98 73.0427 170.389 83.9126 178.212C88.2376 181.262 92.0626 183.462 95.0751 184.875C96.5751 185.587 97.8001 186.062 98.7376 186.35C99.1476 186.494 99.5703 186.598 100 186.662C100.425 186.593 100.843 186.489 101.25 186.35C102.2 186.062 103.425 185.587 104.925 184.875C107.925 183.462 111.763 181.25 116.088 178.212C126.957 170.388 136.593 160.98 144.675 150.3C163.763 125.338 179.763 87.4125 172.838 35.45C172.681 34.3345 172.213 33.2856 171.488 32.4235C170.763 31.5614 169.81 30.9208 168.738 30.575C160.6 27.9125 146.863 23.575 133.275 19.8875C119.4 16.125 106.638 13.3375 100 13.3375C93.3751 13.3375 80.6001 16.125 66.7251 19.8875V19.875ZM63.4001 7C76.9626 3.3125 91.3751 0 100 0C108.625 0 123.038 3.3125 136.6 7C150.475 10.75 164.463 15.1875 172.688 17.875C176.126 19.0106 179.175 21.0933 181.484 23.8838C183.792 26.6742 185.266 30.0592 185.738 33.65C193.188 89.6125 175.9 131.088 154.925 158.525C146.031 170.262 135.425 180.598 123.463 189.188C119.326 192.16 114.944 194.773 110.363 197C106.863 198.65 103.1 200 100 200C96.9001 200 93.1501 198.65 89.6376 197C85.0565 194.773 80.6739 192.16 76.5376 189.188C64.5754 180.598 53.9698 170.262 45.0751 158.525C24.1001 131.088 6.81257 89.6125 14.2626 33.65C14.7337 30.0592 16.2081 26.6742 18.5165 23.8838C20.825 21.0933 23.8737 19.0106 27.3126 17.875C39.2525 13.9601 51.2851 10.3341 63.4001 7Z" fill="#0A84FF"/>
                            <path d="M118.75 81.2501C118.752 85.1291 117.551 88.9134 115.312 92.0812C113.073 95.249 109.907 97.6445 106.25 98.9376L111.063 123.813C111.238 124.717 111.21 125.65 110.983 126.543C110.756 127.436 110.333 128.267 109.747 128.978C109.16 129.689 108.424 130.261 107.59 130.654C106.757 131.047 105.847 131.25 104.925 131.25H95.075C94.1545 131.248 93.2458 131.043 92.4137 130.65C91.5816 130.256 90.8467 129.684 90.2616 128.973C89.6764 128.263 89.2555 127.432 89.0287 126.54C88.802 125.647 88.7751 124.716 88.95 123.813L93.75 98.9376C90.5095 97.7919 87.6463 95.7775 85.4732 93.1146C83.3001 90.4517 81.9008 87.2427 81.4281 83.8383C80.9555 80.4339 81.4277 76.9651 82.7932 73.8109C84.1587 70.6567 86.3648 67.9385 89.1707 65.9534C91.9765 63.9683 95.274 62.7926 98.7028 62.5548C102.132 62.317 105.56 63.0263 108.613 64.6051C111.666 66.1839 114.226 68.5716 116.014 71.5071C117.802 74.4426 118.748 77.813 118.75 81.2501Z" fill="#0A84FF"/>
                        </svg>
                    </div>
                    <div class="col-12 m-0 p-0">
                        <button type="button" class="btn btn-primary btn-block border-radius-8 font-size-content-label-medium" data-dismiss="modal" aria-label="Close">Back to Main Page</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
