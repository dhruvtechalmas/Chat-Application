console.log('Chat script loaded');

import $ from 'jquery';

window.$ = window.jQuery = $;

$(document).ready(function () {

    // Select User

    $('.user-item').click(function () {

        $('.user-item').removeClass('active');

        $(this).addClass('active');

        let userId = $(this).data('id');

        let userName = $(this).data('name');

        let userImage = $(this).data('image');

        // Save Selected User

        localStorage.setItem(
            'selectedUser',
            userId
        );

        $('#receiver_id').val(userId);

        $('#chat-user-name').text(userName);

        $('#chat-user-image').attr('src', userImage);

        loadMessages(userId);

    });

    // Auto Select User After Refresh

    let selectedUser =
        localStorage.getItem('selectedUser');

    if (selectedUser)
    {
        let userItem = $(
            `.user-item[data-id="${selectedUser}"]`
        );

        if(userItem.length)
        {
            userItem.trigger('click');
        }
    }

    // Send Message

    $('#send-btn').click(function () {

        let receiverId = $('#receiver_id').val();

        let message = $('#message').val();

        if (message == '')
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

// Auto Scroll

function scrollToBottom()
{
    let chatBox =
        document.getElementById('chat-messages');

    chatBox.scrollTop =
        chatBox.scrollHeight;
}

// Realtime Listen

window.Echo.private(
    'chat.' + $('meta[name="user-id"]').attr('content')
)

.listen('MessageSent', (e) => {

    console.log(e);

    $('#chat-messages').append(`

        <div class="message message-receive">

            ${e.message.message}

        </div>

    `);

    scrollToBottom();

});