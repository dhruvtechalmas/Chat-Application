console.log('Chat script loaded');

import $ from 'jquery';

window.$ = window.jQuery = $;

// Select User

$('.user-item').click(function () {

    let userId = $(this).data('id');

    let userName = $(this).data('name');

    let userImage = $(this).data('image');

    $('#receiver_id').val(userId);

    $('#chat-user-name').text(userName);

    $('#chat-user-image').attr('src', userImage);

    loadMessages(userId);

});

// Load Messages

function loadMessages(userId)
{
    $.ajax({

        url: '/messages/' + userId,

        method: 'GET',

        success: function (messages)
        {
            $('#chat-messages').html('');

            messages.forEach(message => {

                let messageClass =
                    message.sender_id ==
                    $('meta[name="user-id"]').attr('content')

                    ? 'message-send'
                    : 'message-receive';

                $('#chat-messages').append(`

                    <div class="message ${messageClass}">

                        ${message.message}

                    </div>

                `);

            });

            scrollToBottom();
        }

    });
}

// Send Message

$('#send-btn').click(function () {

    let receiverId = $('#receiver_id').val();

    let message = $('#message').val();

    if(message == '')
    {
        return;
    }

    $.ajax({

        url: '/send-message',

        method: 'POST',

        data: {

            _token:
            $('meta[name="csrf-token"]').attr('content'),

            receiver_id: receiverId,

            message: message

        },

        success: function (response)
        {
            $('#chat-messages').append(`

                <div class="message message-send">

                    ${response.message}

                </div>

            `);

            $('#message').val('');

            scrollToBottom();
        }

    });

});

// Auto Scroll

function scrollToBottom()
{
    let chatBox =
        document.getElementById('chat-messages');

    chatBox.scrollTop =
        chatBox.scrollHeight;
}


