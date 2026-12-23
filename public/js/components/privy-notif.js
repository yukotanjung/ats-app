"use strict";

$(document).ready(function() {
    //
})

// Lock Candidate
function sendPrivyNotif(coid, cemail) {
    closeDropdown();

    Swal.fire({
        title: "Are you sure?",
        text: "you want to send privy notification to this candidate",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes"
    }).then(function(result) {
        if (result.isConfirmed) showLoadingSwal();
        if (result.value) {
            $.ajax({
                type: "POST",
                url: url_media_lokal + '/process/offering-letter/send-privy',
                data: {
                    coid: coid,
                    email: cemail,
                },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(meta) {
                    if (meta.code == 200) {
                        getToast('', 'Privy Notification has been Sent!', 'Privy Notification has been sent', 'info');
                        refreshData();
                    } else {
                        errorSwal(meta);
                    }
                },
                error: function(xhr) {
                    errorSwal();
                }
            }).always(function() {
                closeModal();
                swal.close();
            });
        } else {
            swal.close();
        }
    });
}