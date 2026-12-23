<?php

use App\Helpers\Helper;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HelperController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\UploadFilesController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\TalentaController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\SettingController;
use Faker\Provider\ar_EG\Company;
use GuzzleHttp\Psr7\UploadedFile;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/adi-tes', function() {
    // return session()->get('access_menu');
    // return session()->get('menu_link');
    // return Helper::user_access_path_url_check('http://127.0.0.1:8000/calendar');
    return Helper::global_menu_link();
});

// Login
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'checkLogin']);

// Route::get('/upin', function() {
//     return view('email.example');
// });

//without login (single view)
Route::prefix('guest/job-requisition')->group(function(){
    Route::get('/approval', [JobController::class, 'jobReqFormApproveNoLogin']);
    Route::post('/approve', [JobController::class, 'jobReqSubmitApproveNoLogin']);
});

// candidate information (without login)
Route::prefix('candidate-information')->group(function(){
    // Route::get('/form', [CandidateController::class, 'uploadResumeFormNoLogin']);
    // Route::post('/', [CandidateController::class, 'uploadResumeStoreNoLogin']);
    Route::post('/upload', [CandidateController::class, 'uploadResumeStore']);
    Route::post('/file', [UploadFilesController::class, 'AddFileResume']);
    Route::post('/file/remove', [UploadFilesController::class, 'RemoveFileResume']);
});

// candidate application form (without login)
Route::prefix('candidate-application-form')->group(function(){
    Route::get('/', [CandidateController::class, 'candidateApplicationForm']);

    Route::post('/personal-details/update', [CandidateController::class, 'cafPersonalDetailsUpdate']);
    Route::post('/family-details/update', [CandidateController::class, 'cafFamilyDetailsUpdate']);
    Route::post('/education-background/update', [CandidateController::class, 'cafEducationBackgroundUpdate']);
    Route::post('/training-courses/update', [CandidateController::class, 'cafTrainingCoursesUpdate']);
    Route::post('/skills/update', [CandidateController::class, 'cafSkillsUpdate']);
    Route::post('/employment-history/update', [CandidateController::class, 'cafEmploymentHistoryUpdate']);
    Route::post('/english-test/update', [CandidateController::class, 'cafEnglishTestUpdate']);
    Route::post('/vacancy-details/update', [CandidateController::class, 'cafVacancyDetailsUpdate']);
    Route::post('/social-other-activities/update', [CandidateController::class, 'cafSocialOtherActivitiesUpdate']);
    Route::post('/references/update', [CandidateController::class, 'cafReferencesUpdate']);
    Route::post('/submit', [CandidateController::class, 'cafSign']);

    // Route::post('/file', [UploadFilesController::class, 'AddFileCAF']);
    // Route::post('/file/remove', [UploadFilesController::class, 'RemoveFileCAF']);
});

// Offering Letter (without login)
Route::prefix('offering/letter')->group(function(){
    Route::get('/sign', [ProcessController::class, 'offeringLetterSign']);
    Route::post('/sign', [ProcessController::class, 'offeringLetterSignStore']);
    Route::get('/document', [ProcessController::class, 'offeringLetterUploadDocument']);
    Route::get('/document-alt', [ProcessController::class, 'offeringLetterUploadDocumentAlt']);
    Route::post('/upload-document', [ProcessController::class, 'offeringLetterSubmitUploadDocument']);
    Route::post('/upload-document-sign', [ProcessController::class, 'offeringLetterSubmitUploadDocumentSign']);
    Route::post('/document/remove', [UploadFilesController::class, 'RemoveOLDocument']);
    Route::post('/document/upload', [UploadFilesController::class, 'AddOLDocument']);
    Route::get('/generate-pdf', [ProcessController::class, 'generatePDFNoLogin']);
    Route::get('/delete-pdf', [ProcessController::class, 'deletePDF']);
    Route::get('/approval', [ProcessController::class, 'offeringLetterFormApproval']);
    Route::post('/approval', [ProcessController::class, 'offeringLetterPostFormApproval']);
    Route::post('/return', [ProcessController::class, 'returnOfferingLetter']);
});

//Candidate No Login
Route::get('/candidate-scoring', [ProcessController::class, 'candidateScoringFormNoLogin']);
Route::post('/candidate-scoring-submit', [ProcessController::class, 'candidateScoringSubmitNoLogin']);
Route::get('/candidate-profile', [CandidateController::class, 'candidateProfileNoLogin']);
Route::get('/generate-caf', [CandidateController::class, 'CAFGeneratePDF']);

// Forgot Password
Route::get('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/forgot-password', [AuthController::class, 'checkAccount']);
Route::get('/new-password', [AuthController::class, 'newPassword']);
Route::post('/new-password', [AuthController::class, 'newPasswordStore']);

Route::middleware('session')->group(function() {
    Route::post('/check-file', [PagesController::class, 'checkFileExists']);

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->middleware('user_access');
    Route::post('/', [DashboardController::class, 'getInterview'])->name('getInterview');

    // Candidate C
    Route::prefix('candidate')->group(function () {
        // C Management
        Route::prefix('management')->group(function () {
            Route::get('/', [CandidateController::class, 'candidateManagement'])->middleware('user_access');

            Route::prefix('vacancy')->group(function () {
                // Route::get('/edit', [CandidateController::class, 'vacancyEdit']);

                Route::get('/detail', [CandidateController::class, 'vacancyDetail']);
                Route::post('/add-test-case', [CandidateController::class, 'addTestCase']);
                Route::get('/applicant', [CandidateController::class, 'applyForApplicant']);
            });
        });

        // C Blacklisted
        Route::prefix('blacklisted')->group(function () {
            Route::get('/', [CandidateController::class, 'candidateBlacklisted'])->middleware('user_access');
            Route::post('/request', [CandidateController::class, 'candidateBlacklistedRequest']);
            Route::post('/remove', [CandidateController::class, 'candidateBlacklistedRemove']);
            Route::post('/add-blacklist', [CandidateController::class, 'addCandidateBlacklist']);
        });

        // C Locked
        Route::prefix('locked')->group(function () {
            Route::get('/', [CandidateController::class, 'candidateLocked'])->middleware('user_access');
            Route::post('/remove-lock', [CandidateController::class, 'candidateUnlock']);
            Route::post('/request-remove-lock', [CandidateController::class, 'candidateReqUnlock']);
        });

        // C Shortlisted
        Route::prefix('shortlisted')->group(function () {
            Route::get('/', [CandidateController::class, 'candidateShortlisted'])->middleware('user_access');
            Route::post('/remove', [CandidateController::class, 'candidateUnshortlist']);
        });

        // C Rejected/Failed
        Route::prefix('failed')->group(function () {
            Route::get('/', [CandidateController::class, 'candidateRejected'])->middleware('user_access');
        });

        // C Pool
        Route::prefix('pool')->group(function () {
            Route::get('/', [CandidateController::class, 'candidatePool'])->middleware('user_access');
        });

        // C Terminated
        Route::prefix('terminated')->group(function () {
            Route::get('/', [CandidateController::class, 'candidateTerminated'])->middleware('user_access');
        });

        // C Profile
        Route::get('/profile', [CandidateController::class, 'candidateProfile']);
        Route::post('/request-complete-profile', [CandidateController::class, 'requestCompleteProfile']);
        Route::get('/biodataPDF', [CandidateController::class, 'biodataPDF']);
        Route::prefix('/candidate/profile')->group(function () {
            // Route::get('/biodata-preview', function() {
            //     return view('pdf.job.biodata');
            // });
        });

        // C Explore
        Route::get('/explore', [CandidateController::class, 'candidateExplore']);
        Route::post('/explore/filter', [CandidateController::class, 'candidateExploreFilter']);

        Route::post('/reject-candidate-apply', [CandidateController::class, 'rejectCandidateApply']);
        Route::post('/shortlist-candidate', [CandidateController::class, 'shortlistCandidate']);
        Route::post('/lock-candidate', [CandidateController::class, 'lockCandidate']); // ../candidate/locked
        Route::post('/blacklist-candidate', [CandidateController::class, 'blacklistCandidate']);

        // C Resume
        Route::get('/resume/upload', [CandidateController::class, 'uploadResume']);
        Route::post('/resume/create', [CandidateController::class, 'uploadResumeStore']);
        Route::post('/resume/send-link', [CandidateController::class, 'uploadResumeSendLink']);
        Route::post('/check-email', [CandidateController::class, 'checkEmail']);
        Route::post('/check-phone', [CandidateController::class, 'checkPhone']);

        // Offer
        Route::get('/offered', [CandidateController::class, 'candidateOffered']);
        Route::post('/offer-job', [CandidateController::class, 'offerJob']);
        Route::post('/reoffer-job', [CandidateController::class, 'reofferJob']);

        // Like
        Route::post('/like-candidate', [CandidateController::class, 'likeCandidate']);
        Route::post('/unlike-candidate', [CandidateController::class, 'unlikeCandidate']);

        //Candidate application form
        Route::prefix('application')->group(function()
        {
            Route::post('/generate-caf', [CandidateController::class, 'CAFGeneratePDF']);
            Route::get('/preview-caf-pdf', [CandidateController::class, 'previewCAFPDF']);
            Route::get('/delete-pdf', [CandidateController::class, 'deletePDF']);
            Route::post('/send-email-caf', [CandidateController::class, 'sendEmailCAF']);
        });
    });

    // Job J
    Route::prefix('job')->group(function () {
        // J Management
        Route::prefix('management')->group(function () {
            Route::get('/', [JobController::class, 'jobManagement'])->middleware('user_access');
            Route::get('/list', [JobController::class, 'jobList']);
            Route::get('/list-department', [JobController::class, 'departmentList']);
            Route::get('/edit', [CandidateController::class, 'vacancyEdit']);

            // Route::prefix('vacancy')->group(function () {
            // });
        });

        // J Posting
        Route::prefix('posting')->group(function () {
            Route::get('/', [JobController::class, 'jobPosting']);
            Route::post('/controller', [JobController::class, 'posting']);
        });

        // J Requisition
        Route::prefix('requisition')->group(function () {
            Route::get('/', [JobController::class, 'jobRequisitionList'])->middleware('user_access');
            Route::get('/form', [JobController::class, 'jobRequisitionForm']);
            Route::get('/evaluation/form', [JobController::class, 'jobRequisitionEvaluationForm']);
            Route::post('/evaluation/submit', [JobController::class, 'jobRequisitionEvaluationSubmit']);
            Route::post('/submit', [JobController::class, 'jobRequisitionSubmit']);
            Route::get('/approve', [JobController::class, 'jobReqFormApprove']);
            Route::post('/approve/submit', [JobController::class, 'jobReqSubmitApprove']);
            Route::get('/detail', [JobController::class, 'jobRequisitionDetail']);
            Route::post('/', [JobController::class, 'jobRequisitionUpdate']);
            Route::post('/send-requisition', [JobController::class, 'sendRequisition']);
            Route::post('/activate', [JobController::class, 'jobRequisitionActivate']);
            Route::post('/trf/view', [JobController::class, 'generatePDFTRF']);
            Route::post('/trf/delete', [JobController::class, 'deletePDFTRF']);
            Route::post('/update-status', [JobController::class, 'updateStatusReq']);
            Route::post('/resend-approval', [JobController::class, 'resendApproval']);
            Route::get('/edit', [CandidateController::class, 'vacancyEdit']);
        });

        // J Internship
        Route::prefix('internship')->group(function () {
            Route::get('/', [JobController::class, 'jobInternship'])->middleware('user_access');
            Route::get('/form', [JobController::class, 'jobInternshipForm']);
        });

        Route::post('/deactivate', [JobController::class, 'deactivateVacancy']);
        Route::post('/activate', [JobController::class, 'activateVacancy']);
        Route::post('/update', [JobController::class, 'updateVacancy']);
        Route::post('/extend-expiration', [JobController::class, 'extendExpiration']);
        Route::post('/assign-to-fptk', [JobController::class, 'assignToFPTK']);

        Route::prefix('master')->group(function () {
            Route::get('/', [JobController::class, 'jobMaster'])->middleware('user_access');
            Route::get('/form', [JobController::class, 'jobMasterForm']);
            Route::get('/edit', [JobController::class, 'jobMasterEdit']);
            Route::post('/submit', [JobController::class, 'jobMasterSubmit']);
            Route::post('/update', [JobController::class, 'jobMasterUpdate']);
            Route::post('/flag', [JobController::class, 'jobMasterFlag']);
        });
    });

    // Proccess P
    Route::prefix('process')->group(function () {
        Route::post('/hire', [ProcessController::class, 'hireCandidateProcess']);

        Route::prefix('psikotest')->group(function () {
            Route::get('/', [ProcessController::class, 'psikotest'])->middleware('user_access');
            Route::post('/result/update', [ProcessController::class, 'psikotestUpdateResult']);
        });

        Route::prefix('test-bidang-kerja')->group(function () {
            Route::get('/', [ProcessController::class, 'testBidangKerja'])->middleware('user_access');
            Route::post('/result/update', [ProcessController::class, 'testBidangKerjaUpdateResult']);
        });

        Route::prefix('interview')->group(function () {
            Route::get('/', [ProcessController::class, 'interview'])->middleware('user_access');
            Route::post('/result/update', [ProcessController::class, 'interviewUpdateResult']);
            Route::post('/add', [ProcessController::class, 'addInterview']);
            Route::post('/update', [ProcessController::class, 'rescheduleInterview']);
            Route::get('/scoring', [ProcessController::class, 'candidateScoring']);
            Route::post('/scoring', [ProcessController::class, 'candidateScoringSubmit']);
            Route::get('/scoring/form', [ProcessController::class, 'candidateScoringForm']);
            Route::post('/scoring/form', [ProcessController::class, 'candidateScoringFormStore']);
            Route::get('/scoring/form/create', [ProcessController::class, 'candidateScoringFormCreate']);
            Route::get('/scoring/form/edit', [ProcessController::class, 'candidateScoringFormEdit']);
            Route::post('/scoring/form/update', [ProcessController::class, 'candidateScoringFormUpdate']);
            Route::get('/scoring/result', [ProcessController::class, 'candidateScoringFormResult']);
            Route::post('/send-assessment', [ProcessController::class, 'setAssessment']);
            Route::post('/reschedule/accept', [ProcessController::class, 'acceptReqReschedule']);
            Route::post('/reschedule/reject', [ProcessController::class, 'rejectReqReschedule']);
        });

        Route::prefix('background-check')->group(function () {
            Route::get('/', [ProcessController::class, 'backgroundCheck'])->middleware('user_access');
            Route::post('/result/update', [ProcessController::class, 'backgroundCheckUpdateResult']);
        });

        Route::prefix('nego-gaji')->group(function () {
            Route::get('/', [ProcessController::class, 'negoGaji'])->middleware('user_access');
            Route::post('/result/update', [ProcessController::class, 'negoGajiUpdateResult']);
        });

        Route::prefix('mcu')->group(function () {
            Route::get('/', [ProcessController::class, 'mcu'])->middleware('user_access');
            Route::post('/result/update', [ProcessController::class, 'mcuUpdateResult']);
        });

        Route::prefix('onboarding')->group(function () {
            Route::get('/', [ProcessController::class, 'onboarding'])->middleware('user_access');
        });

        // Modul Talenta Integration
        Route::prefix('talenta')->group(function() {
            Route::get('/complete-data', [TalentaController::class, 'completeData']);
            Route::get('/send-data', [TalentaController::class, 'sendData']);
            Route::post('/save-employee-data', [TalentaController::class, 'saveEmployeeData']);
            Route::post('/submit-data', [TalentaController::class, 'submitData']);
        });

        // Route::prefix('rejected')->group(function () {
        //     Route::post('/', [ProcessController::class, 'rejectCandidate']);
        // });
    });

    // analytics
    Route::prefix('analytics')->group(function () {
        Route::get('/summary', [AnalyticsController::class, 'summary'])->middleware('user_access');
        // Route::get('/job', [AnalyticsController::class, 'jobReport'])->middleware('user_access');
        // Route::get('/vacancy', [AnalyticsController::class, 'vacancyReport'])->middleware('user_access');
        // Route::get('/candidate', [AnalyticsController::class, 'candidateReport'])->middleware('user_access');
        // Route::get('/recruitment', [AnalyticsController::class, 'recruitmentReport'])->middleware('user_access');
        // Route::get('/process', [AnalyticsController::class, 'processReport'])->middleware('user_access');

        Route::get('/data-kandidat', [AnalyticsController::class, 'dataCandidateReport'])->middleware('user_access');
        Route::get('/man-power', [AnalyticsController::class, 'manPowerReport'])->middleware('user_access');
        Route::post('/man-power-data', [AnalyticsController::class, 'manPowerReportData']);
        Route::get('/statistik-kandidat', [AnalyticsController::class, 'statistikCandidateReport'])->middleware('user_access');
        Route::get('/sourcing-channel', [AnalyticsController::class, 'sourcingChannelReport'])->middleware('user_access');
        Route::get('/hasil-seleksi-keseluruhan', [AnalyticsController::class, 'hasilSeleksiKeseluruhanReport'])->middleware('user_access');
        Route::get('/hasil-test-bidang-kerja', [AnalyticsController::class, 'hasilTestBidangKerjaReport'])->middleware('user_access');
        Route::get('/hasil-psikotest', [AnalyticsController::class, 'hasilPsikotestReport'])->middleware('user_access');
        Route::get('/hasil-interview', [AnalyticsController::class, 'hasilInterviewReport'])->middleware('user_access');
        Route::get('/hasil-negosiasi-gaji', [AnalyticsController::class, 'hasilNegosiasiGajiReport'])->middleware('user_access');
        Route::get('/hasil-background-check', [AnalyticsController::class, 'hasilBackgroundCheckReport'])->middleware('user_access');
        Route::get('/hasil-mcu', [AnalyticsController::class, 'hasilMCUReport'])->middleware('user_access');
        Route::get('/penerimaan-karyawan', [AnalyticsController::class, 'penerimaanKaryawanReport'])->middleware('user_access');
        Route::get('/sla-karyawan', [AnalyticsController::class, 'slaEmployee']);
        Route::get('/sla-pemenuhan-karyawan', [AnalyticsController::class, 'pemenuhanKaryawanReport'])->middleware('user_access');
        Route::get('/rekap-sla-pemenuhan-karyawan', [AnalyticsController::class, 'pemenuhanKaryawanRekap'])->middleware('user_access');
        Route::post('/rekap-sla-pemenuhan-karyawan-data', [AnalyticsController::class, 'pemenuhanKaryawanRekapData']);
        Route::get('/evaluasi-proses-rekrutmen', [AnalyticsController::class, 'evaluasiProsesRekrutmenRekap'])->middleware('user_access');

        // Route::get('/standar-aktual-mpp', [AnalyticsController::class, 'standarAktualMPPReport'])->middleware('user_access');
        // Route::get('/ratio-konversi-rate', [AnalyticsController::class, 'ratioKonversiRateReport'])->middleware('user_access');
    });

    // Export
    Route::prefix('export')->group(function () {
        Route::prefix('analytics')->group(function () {
            Route::get('/job/excel', [ExportController::class, 'excelJobPostingReport']);
            Route::get('/job/pdf', [ExportController::class, 'pdfJobPostingReport']);
            Route::post('/man-power', [ExportController::class, 'excelManPowerReport']);
            Route::post('/sourcing', [ExportController::class, 'excelSourcingReport']);
            Route::post('/candidate-management', [ExportController::class, 'excelCandidateReport']);
            Route::post('/evaluasi-proses', [ExportController::class, 'excelEvaluasiReport']);
        });

        Route::prefix('job')->group(function () {
            Route::get('/fptk', [ExportController::class, 'fptkReport']);
            Route::get('/fptk-preview', function() {
                return view('pdf.job.fptk');
            });
        });
    });

    // Upload Files
    Route::post('/upload-attachment', [UploadFilesController::class, 'UploadAttachment']);
    Route::post('/delete-attachment', [UploadFilesController::class, 'DeleteAttachment']);
    Route::prefix('upload-file')->group(function () {
        Route::post('/test-case', [UploadFilesController::class, 'AddTestCase']);
        Route::post('/test-case/remove', [UploadFilesController::class, 'RemoveTestCase']);
        Route::post('/bod', [UploadFilesController::class, 'AddPhotoBod']);
        Route::post('/bod/remove', [UploadFilesController::class, 'RemovePhotoBod']);
        Route::post('/comment', [UploadFilesController::class, 'AddPhotoComment']);
        Route::post('/comment/remove', [UploadFilesController::class, 'RemovePhotoComment']);
        Route::post('/attachment', [UploadFilesController::class, 'AddAttachment']);
        Route::post('/attachment/remove', [UploadFilesController::class, 'RemoveAttachment']);
        Route::post('/carousel', [UploadFilesController::class, 'AddImageCarousel']);
        Route::post('/carousel/remove', [UploadFilesController::class, 'RemoveImageCarousel']);
        Route::post('/global', [UploadFilesController::class, 'AddFileGlobal']);
        Route::post('/global/remove', [UploadFilesController::class, 'RemoveFileGlobal']);
    });

    // About - Company Profile
    Route::prefix('about')->group(function () {
        Route::get('/', [CompanyController::class, 'about'])->middleware('user_access');
        Route::post('/update-company', [CompanyController::class, 'updateCompany']);
        Route::post('/update-profile', [CompanyController::class, 'updateProfile']);
        Route::post('/add-location', [CompanyController::class, 'addLocation']);
        Route::post('/update-location', [CompanyController::class, 'updateLocation']);
        Route::post('/delete-location', [CompanyController::class, 'deleteLocation']);
        Route::post('/add-user', [CompanyController::class, 'addUser']);
        Route::post('/update-user', [CompanyController::class, 'updateUser']);
        Route::post('/change-user', [CompanyController::class, 'changeUser']);
        Route::post('/approve-user', [CompanyController::class, 'approveUser']);
        Route::post('/add-bod', [CompanyController::class, 'addBod']);
        Route::post('/update-bod', [CompanyController::class, 'updateBod']);
        Route::post('/upload-bod-local', [CompanyController::class, 'uploadPhotoLocalBod']);
        Route::post('/delete-bod', [CompanyController::class, 'deleteBod']);
        Route::post('/add-comment', [CompanyController::class, 'addComment']);
        Route::post('/update-comment', [CompanyController::class, 'updateComment']);
        Route::post('/upload-comment-local', [CompanyController::class, 'uploadPhotoLocalComment']);
        Route::post('/delete-comment', [CompanyController::class, 'deleteComment']);
        Route::post('/add-department', [CompanyController::class, 'addDepartment']);
        Route::post('/update-department', [CompanyController::class, 'updateDepartment']);
        Route::post('/change-department', [CompanyController::class, 'changeDepartment']);
        Route::post('/add-whatsapp-template', [CompanyController::class, 'addWhatsappTemplate']);
        Route::post('/update-whatsapp-template', [CompanyController::class, 'updateWhatsappTemplate']);
        Route::post('/delete-whatsapp-template', [CompanyController::class, 'deleteWhatsappTemplate']);
        Route::post('/generate-link', [CompanyController::class, 'generateLink']);
        Route::post('/add-master-remunerations-main', [CompanyController::class, 'addMasterRemunerationsMain']);
        Route::post('/add-master-remunerations-additional', [CompanyController::class, 'addMasterRemunerationsAdditional']);
        Route::post('/delete-master-remuneration', [CompanyController::class, 'deleteMasterRemuneration']);
        Route::post('/update-master-remuneration', [CompanyController::class, 'updateMasterRemuneration']);
        Route::post('/update-careerside-content', [CompanyController::class, 'updateCareersideContent']);
        Route::post('/add-carousel', [CompanyController::class, 'addCarousel']);
        Route::post('/delete-carousel', [CompanyController::class, 'deleteCarousel']);
        Route::post('/add-candidate-scoring', [CompanyController::class, 'addCandidateScoring']);
        Route::post('/update-candidate-scoring', [CompanyController::class, 'updateCandidateScoring']);
        Route::post('/update-user-access', [CompanyController::class, 'updateUserAccess']);
    });

    // Master
    Route::prefix('master')->group(function () {
        // department
        Route::get('/department', [MasterController::class, 'department'])->middleware('user_access');
        Route::post('/add-department', [MasterController::class, 'addDepartment']);
        Route::post('/update-department', [MasterController::class, 'updateDepartment']);
        Route::post('/change-department', [MasterController::class, 'changeDepartment']);

        // level
        Route::get('/level', [MasterController::class, 'level'])->middleware('user_access');
        Route::get('/show-level/{id}', [MasterController::class, 'detailLevel']);
        Route::post('/add-level', [MasterController::class, 'addLevel']);
        Route::post('/update-level', [MasterController::class, 'updateLevel']);
        Route::post('/change-level', [MasterController::class, 'changeLevel']);

        // status
        Route::get('/status', [MasterController::class, 'status'])->middleware('user_access');
        Route::post('/add-status', [MasterController::class, 'addStatus']);
        Route::post('/update-status', [MasterController::class, 'updateStatus']);
        Route::post('/change-status', [MasterController::class, 'changeStatus']);

        // major
        Route::get('/major', [MasterController::class, 'major'])->middleware('user_access');
        Route::post('/add-major', [MasterController::class, 'addMajor']);
        Route::post('/update-major', [MasterController::class, 'updateMajor']);
        Route::post('/change-major', [MasterController::class, 'changeMajor']);

        // hospital
        Route::get('/hospital', [MasterController::class, 'hospital'])->middleware('user_access');
        Route::post('/add-hospital', [MasterController::class, 'addHospital']);
        Route::post('/update-hospital', [MasterController::class, 'updateHospital']);
        Route::post('/change-hospital', [MasterController::class, 'changeHospital']);

        // branch
        Route::get('/branch', [MasterController::class, 'branch'])->middleware('user_access');
        Route::post('/add-branch', [MasterController::class, 'addBranch']);
        Route::post('/update-branch', [MasterController::class, 'updateBranch']);
        Route::post('/change-branch', [MasterController::class, 'changeBranch']);

        // city
        Route::get('/city', [MasterController::class, 'city'])->middleware('user_access');
        Route::post('/add-city', [MasterController::class, 'addCity']);
        Route::post('/update-city', [MasterController::class, 'updateCity']);
        Route::post('/change-city', [MasterController::class, 'changeCity']);

        // holiday
        Route::get('/holiday', [MasterController::class, 'holiday']);
        Route::post('/add-holiday', [MasterController::class, 'addHoliday']);
        Route::post('/update-holiday', [MasterController::class, 'updateHoliday']);
        Route::post('/delete-holiday', [MasterController::class, 'deleteHoliday']);

        // assessment
        Route::get('/assessment', [MasterController::class, 'assessment'])->middleware('user_access');
        Route::post('/add-assessment', [MasterController::class, 'addAssessment']);
        Route::post('/update-assessment', [MasterController::class, 'updateAssessment']);
        Route::post('/change-assessment', [MasterController::class, 'changeAssessment']);

        Route::get('/table-master', [MasterController::class, 'tableMaster']);
    });

     //  Setting
    Route::prefix('setting')->group(function () {
        // Route::post('/add-user', [CompanyController::class, 'addUser']);
        // Route::post('/update-user', [CompanyController::class, 'updateUser']);
        // Route::post('/change-user', [CompanyController::class, 'changeUser']);
        // Route::post('/approve-user', [CompanyController::class, 'approveUser']);
        Route::get('/user/', [SettingController::class, 'userAccess'])->middleware('user_access');
        Route::post('/user/update-user-access', [SettingController::class, 'updateUserAccess']);
        Route::get('/mpp', [SettingController::class, 'standarMPP'])->middleware('user_access');
        Route::post('/mpp/update', [SettingController::class, 'updateStandarMPP']);
    });

    // Calendar
    Route::prefix('calendar')->group(function () {
        Route::get('/', [CalendarController::class, 'calendar'])->middleware('user_access');
        Route::get('/data', [CalendarController::class, 'listSchedule']);
        Route::get('/delete-event', [CalendarController::class, 'deleteEvent']);
    });

    // Master Data
    Route::get('/master', [MasterDataController::class, 'masterData'])->middleware('user_access');

    // Quick search dummy route to display html elements in search dropdown (header search)
    Route::get('/quick-search', [CompanyController::class, 'quickSearch'])->name('quick-search');

    // Logout
    Route::get('/logout', [AuthController::class, 'logout']);

    //change password
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    //chat
    Route::get('/chat', [ChatController::class, 'chat'])->middleware('user_access');
});
