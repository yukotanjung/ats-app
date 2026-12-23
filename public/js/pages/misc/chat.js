"use strict";

var latest_date     = null;
var latest_msg_list = 0;
var cid_active      = null;

socket.on('candidate-connected', (data) => {
    if (data != undefined && $("#croom-cid").val() == data.toString()) $('#croom-online-status').html('Online');
});
socket.on('employer-disconnected', (data) => {
    if (data != undefined && $("#croom-cid").val() == data.toString()) $('#croom-online-status').html('Last seen, ' + formatTimeOnline(new Date()));
});

$(document).ready(function() {
    pageTools(url_media_lokal, [
        [url_media_lokal, 'Dashboard'],
        ['#', 'Chat'],
    ]);

    // $('#detail-chat').css('cssText', 'height:'+ $('#detail-chat').css('height') +' !important;');
    $('.chat-list-msg').css('cssText', 'height:'+ $('.chat-list-msg').css('height') +' !important;');
    emojiPicker();
    sendMessage();
    searchMessage();

    // list chat repeater
    get_list_chat_candidate();
    repeater(get_list_chat_candidate, 60000);

    if (checkParams(['cid', 'name'])){
        let cid     = decryptParameterURL(GetURLParameter('cid'));
        let photo   = decryptParameterURL(checkParams(['photo']) ? GetURLParameter('photo') : '');
        let name    = decryptParameterURL(GetURLParameter('name'));

        // console.log(photo);

        getChat(cid, photo, name);
    }

    hideLoadingRoom()
});

// search message
function searchMessage() {
    $("#search").on('keyup change',function() {
        let val = $(this).val().toLowerCase();
        
        $(".chat-list-wrapper").hide();
        if (val == "") {
            $(".chat-list-wrapper").show();
        } else {
            $('.chat-list-wrapper').each(function() {
                if ($(this).data('name').toLowerCase().includes(val)) 
                    $(this).show();
            });
        }
    });
}

// emoji
function emojiPicker() {
    window.emojiPicker = new EmojiPicker({
        emojiable_selector: '[data-emojiable=true]',
        assetsPath: '/lib/img/',
        popupButtonClasses: 'far fa-smile' // far fa-smile if you're using FontAwesome 5
    });

    window.emojiPicker.discover();
}

// send message
function sendMessage() {
    $('.emoji-wysiwyg-editor').keydown(function (e) {
        if (e.keyCode == 13 && !e.shiftKey) {
            e.preventDefault();

            $(this).trigger('change');
            $("#message").trigger('change');
            $("#form-chat").submit();
        }
    });

    $("#form-chat").validate({
        ignore: [],
        rules: {
            message: {
                required: true,
                normalizer: function(value) { return value.replace(/\n/g, "\r\n") }
            },
        },
        errorPlacement: function(error,element) { return true },
        submitHandler: function(form, event) {
            event.preventDefault();
            
            var msg = encodeURIComponent($('#message').val());
            var cid = $("#croom-cid").val();
            var ctoken = $("#croom-ctoken").val();
            var send_date = new Date();

            if ($.trim(msg).length > 0) {
                socket.emit("send_message_emp_dev", {
                    message: msg,
                    employer_id: eid,
                    candidate_id: cid,
                    sender_type: 'employer'
                    // sender_date: formatDatePHP(send_date)
                })

                $.ajax({
                    url: url_api + "/send-notif-chat",
                    method: "POST",
                    crossDomain: true,
                    beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
                    data: {
                        employer_name: employer_name, 
                        candidate_id : cid,
                        notif_token_mobile : ctoken,
                        logo : employer_logo,
                    }
                });  

                $('#message').val('');
                $('.emoji-wysiwyg-editor').empty();

                get_list_chat_candidate();
                showDetailChat();
                appendMessage('sender', msg, '0', send_date);
            }
        },
    });
}

function appendMessage(type, msg, read_status, date) {
    let time = formatTimeAllMsg(date);
    date = formatDateAllMsg(new Date(date));
    msg = decodeURIComponent(msg);
    msg = msg.split("\n").join("<br>");

    if (latest_date != date) {
        $('#detail-chat').append(`
            <div class="d-flex flex-column my-3 w-100" style="max-width: 100%;">
                <span class="text-center text-color-miscellanous font-size-paragraphs-caption msg-status-sender">`+ date +`</span>
            </div>
        `);
        latest_date = date;
    }

    if (type == 'sender') {        
        $('#detail-chat').append(`
            <div class="sender d-flex flex-column ml-auto mt-2 pl-8 w-auto" style="max-width: 100%;">
                <div class="bg-secondary-blue-600 border-radius-24 ml-auto py-2 px-4 w-auto" style="max-width: 100%;">
                    <p class="text-right text-white font-size-heading-5 m-0 p-0">`+ msg +`</p>
                </div>

                <span class="text-right text-color-miscellanous font-size-paragraphs-caption msg-status-sender">
                    <span class="chat-time-sender">`+ time +`</span> 
                    <i class="la la-check-double `+ ((read_status == '1') ? 'text-color-secondary-blue-600' : '') +` read-status"></i>
                </span>
            </div>
        `);

        var el_read_status = $("#detail-chat > div .read-status").eq(-2).hasClass('text-color-secondary-blue-600');
        var el_time = $("#detail-chat > div .chat-time-sender").eq(-2);
        if (el_time.html() == time 
            && $("#detail-chat > div").last().hasClass('sender')
            && (read_status == '0' && !el_read_status || (read_status == '1' && el_read_status))) {
                el_time.closest('.msg-status-sender').hide();
        }
    } else {
        $('#detail-chat').append(`
            <div class="receiver d-flex flex-column mr-auto mt-2 pr-8 w-auto" style="max-width: 100%;">
                <div class="bg-grey-E7E7E7 border-radius-24 mr-auto py-2 px-4 w-auto" style="max-width: 100%;">
                    <p class="text-left text-color-main-text font-size-heading-5 m-0 p-0">`+ msg +`</p>
                </div>

                <span class="text-left text-color-miscellanous font-size-paragraphs-caption chat-time-receiver">`+ time +`</span>
            </div>
        `);

        var el_time = $("#detail-chat > div .chat-time-receiver").eq(-2);
        if (el_time.html() == time && $("#detail-chat > div").last().hasClass('receiver')) {
            el_time.closest('.chat-time-receiver').hide();
        }
    }

    scrollDownChat();
}

// Datetime formatter
function formatDateAllMsgList(date) {
    var date_now    = new Date();
    date_now        = new Date(date_now.setHours(date_now.getHours()+timezone_offset));
    date            = new Date(date.setHours(date.getHours()+timezone_offset));
    var day         = date.getDate();
    var hours       = date.getHours();
    var minutes     = date.getMinutes();
    var ampm        = hours >= 12 ? 'pm' : 'am';
    hours           = hours % 12;
    hours           = hours ? hours : 12; // the hour '0' should be '12'
    minutes         = minutes < 10 ? '0' + minutes : minutes;

    if (day == date_now.getDate()) var strTime = hours + ':' + minutes + ' ' + ampm;
    else if (day == new Date(date_now.setDate(date_now.getDate()-1)).getDate()) var strTime = 'Yesterday';
    else var strTime = dateFormat3(date);

    return strTime;
}

function formatDateAllMsg(date) {
    var date_now    = new Date();
    date_now        = new Date(date_now.setHours(date_now.getHours()+timezone_offset));
    date            = new Date(date.setHours(date.getHours()+timezone_offset));
    var day         = date.getDate();

    if (day == date_now.getDate()) var strTime = 'Today';
    else if (day == new Date(date_now.setDate(date_now.getDate()-1)).getDate()) var strTime = 'Yesterday';
    else var strTime = dateFormat3(date);

    return strTime;
}

function formatDatePHP(date) {
    date = new Date(date.setHours(date.getHours()+timezone_offset));

    return date.getFullYear() + '-' + (date.getMonth()+1) + '-' + date.getDate() + ' ' + date.getHours() + ':' + date.getMinutes() + ':' + date.getSeconds() 
}

function formatTimeAllMsg(date) {
    date        = new Date(date.setHours(date.getHours()+timezone_offset));
    var hours   = date.getHours();
    var minutes = date.getMinutes();
    var ampm    = hours >= 12 ? 'pm' : 'am';
    hours       = hours % 12;
    hours       = hours ? hours : 12; // the hour '0' should be '12'
    minutes     = minutes < 10 ? '0' + minutes : minutes;
    var strTime = hours + ':' + minutes + ' ' + ampm;

    return strTime;
}

function formatTimeOnline(date) {
    date            = new Date(date.setHours(date.getHours()+timezone_offset));
    var date_now    = new Date().getMinutes();
    var min_diff    = new Date(date - date_now).getMinutes();

    if (min_diff <= 60) return strTime = min_diff + ' minutes ago';
    
    var hours   = date.getHours();
    var minutes = date.getMinutes();
    var ampm    = hours >= 12 ? 'pm' : 'am';
    hours       = hours % 12;
    hours       = hours ? hours : 12; // the hour '0' should be '12'
    minutes     = minutes < 10 ? '0' + minutes : minutes;
    var strTime = hours + ':' + minutes + ' ' + ampm;

    return strTime;
}

// chat list
function get_list_chat_candidate() {
    $.ajax({
        type: "POST",
        url: url_api + '/list-chat',
        crossDomain: true,
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function (data) {
            let tmp_data = [];
            $.each(data.data.chat_list, function(i, obj) {
                $.each(data.data.chat_list[i], function(key, obj2) {
                    tmp_data.push(key + ":" + obj2);
                })                
            });

            let msg_list = tmp_data.join('');
            if (msg_list != latest_msg_list) {
                var list = document.getElementById('chat-list-content');
                var cl_list = [];
    
                $.each(data.data.chat_list, function(i, obj) {
                    cl_list.push(`
                        <div class="chat-list-wrapper col-12 m-0 px-4" data-name="`+ obj.full_name +`" data-id="`+ obj.candidate_id +`" data-type="`+ obj.candidate +`">
                            <div class="border-radius-8 bg-hover-secondary d-flex flex-row m-0 px-4 py-2 h-auto `+ ((obj.candidate_id == cid_active) ? 'bg-secondary' : '') +`" onclick="getChat(`+ obj.candidate_id +`, '`+ obj.photo +`', '`+ obj.full_name +`')">
                                <img class="chat-list-img rounded-circle fit-image" src="`+ url_photo +`/`+ obj.photo +`" onerror="this.src=window.location.origin+'/media/candidate.png'" width="45" height="45" alt="">
                                <div class="chat-list-wrapper-1 d-flex flex-column flex-root overflow-hidden ml-4">
                                    <span class="chat-list-name text-color-main-text font-weight-bold font-size-heading-3 w-100">`+ obj.full_name +`</span>
                                    <span class="chat-list-msg text-color-main-text font-size-heading-5 w-100">`+ decodeURIComponent(obj.messages) +`</span>
                                </div>
                                <div class="chat-list-wrapper-2 d-flex flex-column ml-auto">
                                    <span class="chat-list-last-send text-right text-color-miscellanous font-size-paragraph-caption mb-1 w-auto">`+ formatDateAllMsgList(new Date(obj.send_date)) +`</span>
                                    <span class="chat-list-unread bg-danger rounded-circle text-white font-size-0-87-rem ml-auto px-2 py-0" style="width: fit-content; display: none;"></span>
                                </div>
                            </div>
    
                            <hr class="my-2">
                        </div>
                    `);
                })

    
                if (cl_list == '') {
                    list.innerHTML = `
                        <span class="col-12 text-center text-color-miscellanous font-size-heading-5 font-italic py-8 w-100">
                            You have no chats in this section
                        </span>`;
                } else {
                    list.innerHTML = cl_list.join('');
                }

                $(list).find('.chat-list-wrapper').last().find('hr').remove();
    
                $('#loading-chat-list').hide();

                checkUnreadChat(data.data.total_chat);
                
                $(list).fadeIn(250);

                latest_msg_list = msg_list;
            }
        }, 
        error: function() {
            $('#chat-list .card-body').html(`
                <span class="col-12 text-center text-color-miscellanous font-size-heading-5 font-italic py-8 w-100">
                    You have no chats in this section
                </span>`);
        }
    });
}

function getChat(cid, photo, name) {
    if (cid_active != cid) {
        cid_active = cid;
        
        showLoadingRoom();
        $('.chat-list-wrapper .bg-secondary').removeClass('bg-secondary');
        $('[data-id="'+ cid +'"] .bg-hover-secondary').addClass('bg-secondary');
        $('#message').val('');
        $('#croom-photo').attr('src', url_photo + '/' + photo);
        $("#croom-cid").val(cid);
        $('#croom-name').html(name).attr('href', '/candidate/profile?id=' + encryptParameterURL(cid));
        readChat(cid);
    
        $.ajax({
            url: url_api + "/detail-chat",
            method: "POST",
            crossDomain: true,
            beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
            data: { candidate_id: cid },
            success: function (response) {
                $("#croom-ctoken").val((response.data.notif_token_mobile[0]) || '');
                $('#croom-online-status').html('Last seen' + ((response.data.latest_online[0] != null) ? ', ' + formatTimeAllMsg(new Date(response.data.latest_online[0])) : ' recently' ));

                response.data.chat.forEach(function(value, index) {
                    let type = (value.sender_type == 'employer') ? 'sender' : 'receiver';

                    appendMessage(type, value.messages, value.read_status, new Date(value.send_date));
                });
                
                if (response.data.chat.length > 0) showDetailChat();
                else showNoDetailChat();
            },
            error: function() {
                $('#croom-online-status').html('Last seen recently');
                showNoDetailChat();
            }
        });  
    }
}

// read status
async function checkUnreadChat(total_chat) {
    $.each(total_chat, function(i, obj) {
        $('[data-id="' + obj.candidate_id + '"] .chat-list-unread').html(obj.total_chat).show();
    })
}

async function readChat(cid){
    $.ajax({
        method: "POST",
        url: url_api + '/read-chat',
        crossDomain: true,
        data: { "candidate_id" : cid },
        beforeSend: function(xhr) { xhr.setRequestHeader('Authorization', 'Bearer ' + token) },
        success: function (response) {
            $('[data-id="' + cid + '"] .chat-list-unread').empty().hide();
            getBubbleUnread();
        }
    });
}

// utils
function showLoadingRoom() {
    $('#detail-chat').empty().hide();
    $('#croom').hide();
    $('#loading-croom').show();
}

function hideLoadingRoom() {
    $('#loading-croom').hide();
    $('#croom').fadeIn('250');
}

function showDetailChat() {
    $('#no-detail-chat, #no-selected-detail-chat').hide();
    $('#form-chat, #croom-header, #detail-chat').show();
    hideLoadingRoom();
    scrollDownChat();
}

function showNoDetailChat() {
    $('#detail-chat, #no-selected-detail-chat').hide();
    $('#croom-header, #form-chat, #no-detail-chat').show();
    hideLoadingRoom();
}

function scrollDownChat() {
    var objDiv = document.getElementById("chat-box");
    objDiv.scrollTop = objDiv.scrollHeight;
}