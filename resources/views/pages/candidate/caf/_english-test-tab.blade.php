{{-- Content Tab English Test --}}
<div class="tab-pane fade m-0 p-0 show" id="english-test" role="tabpanel" aria-labelledby="english-test-tab">
    <form id="form-english-test" autocomplete="off">
        <div class="row m-0 p-0">
            <div class="col-12 d-flex flex-column m-0 pt-0 pb-8 px-0">
                <h5 class="text-color-secondary-blue-600 font-size-heading-1 m-0 pt-0 pb-5 px-0">English Test</h5>
                <span class="text-color-secondary-blue-600 font-size-heading-4 m-0 p-0">Translate to the next paragraph into English !</span>
            </div>

            <div class="col-12 row m-0 px-0">
                {{-- Bahasa Indonesia --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">Bahasa Indonesia</label>
                    <textarea class="form-control font-size-heading-2 text-justify disabled" style="height: 300px;" placeholder="Bahasa Indonesia" readonly disabled>Salah satu perbedaan keputusan yang dibuat oleh orang gagal dengan keputusan yang dibuat orang sukses adalah asal dari keputusan itu sendiri. Orang gagal membuat keputusan hanya dari mulut saja. Mereka hanya mengatakan akan begini dan begitu. Mereka tidak pernah serius dengan apa yang menjadi keputusan mereka. Keputusan seperti itu hanyalah angin yang numpang lewat. Sedangkan orang sukses membuat keputusan dari hati. Mereka membuat keputusan dari sikap dan komitmen. Mereka bukan hanya memutuskan dari mulut saja. Keputusan yang mereka buat diubah menjadi tindakan untuk mewujudkannya. Keputusan seperti itulah yang benar - benar memiliki kekuatan yang dahsyat untuk mengubah hidup mereka.</textarea>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>

                {{-- English --}}
                <div class="col-12 col-lg-6 form-group pl-0 mb-8">
                    <label class="text-color-main-text font-size-paragraphs-caption m-0 pt-0 pb-2 px-0">English</label>
                    <textarea class="form-control font-size-heading-2 text-justify" style="height: 300px;" name="english" id="english" placeholder="English"></textarea>
                    <p class="form-text font-size-content-caption text-color-primary-red mb-0"></p>
                </div>
            </div>

            <div class="col-12 form-group d-flex gap-24 justify-content-end m-0 pt-10 pb-0 px-0">
                <button type="button" class="btn btn-outline-primary btn-300 font-size-content-label-medium back" data-tab="employment-history-tab">Prev</button>
                <button type="submit" form="form-english-test" class="btn btn-primary btn-300 font-size-content-label-medium next">Save & Next</button>
            </div>
        </div>
    </form>
</div>