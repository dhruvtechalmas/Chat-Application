<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- add for ajax requests --}}

    <meta name="user-id" content="{{ auth()->id() }}"> {{-- add for pusher --}}

    <title>Chat Application</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>

<body>

    <div class="container-fluid p-0">

        <div class="row g-0 chat-container">

            <!-- SIDEBAR -->

            <div class="col-md-4 col-lg-3 sidebar">

                <div class="d-flex
                        align-items-center
                        justify-content-between
                        p-3
                        border-bottom">

                    <div class="d-flex align-items-center">

                        <img src="https://i.pravatar.cc/150?img=3" class="profile-img">

                        <h6 class="ms-2 mb-0">
                            {{ auth()->user()->name }}
                        </h6>

                    </div>

                    <div>

                        <i class="bi bi-three-dots-vertical fs-5"></i>

                    </div>

                </div>

                <!-- Search -->

                <div class="p-3">

                    <input type="text" class="form-control search-box" placeholder="Search User">

                </div>

                <!-- User List -->

                <div class="user-list">

                    @foreach($users as $user)

                        <div class="d-flex
                                                align-items-center
                                                p-3
                                                border-bottom
                                                user-item" data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                            data-image="https://i.pravatar.cc/150?img={{ $user->id }}">

                            <img src="https://i.pravatar.cc/150?img={{ $user->id }}" class="profile-img">

                            <div class="ms-3">

                                <h6 class="mb-0">
                                    {{ $user->name }}
                                </h6>

                                <small class="text-success">
                                    Online
                                </small>

                            </div>

                        </div>

                    @endforeach

                </div>


            </div>

            <!-- CHAT AREA -->

            <div class="col-md-8 col-lg-9 chat-area">

                <!-- Header -->

                <div class="chat-header
                            d-flex
                            align-items-center
                            justify-content-between
                            px-4">

                    <div class="d-flex align-items-center">

                        <img src="https://i.pravatar.cc/150?img=1" class="profile-img" id="chat-user-image">

                        <div class="ms-3">

                            <h6 class="mb-0" id="chat-user-name">

                                Select User

                            </h6>

                            <small class="text-success">

                                Online

                            </small>

                        </div>

                    </div>

                </div>

                <!-- Messages -->
                <div class="chat-messages" id="chat-messages">

                </div>
                <!-- Footer -->

                <div class="chat-footer
                            d-flex
                            align-items-center
                            px-3">

                    <input type="hidden" id="receiver_id">

                    <i class="bi bi-emoji-smile fs-4 me-3"></i>

                    <i class="bi bi-paperclip fs-4 me-3"></i>

                    <input type="text" class="form-control" placeholder="Type a message" id="message">

                    <button class="btn btn-success ms-3" id="send-btn">

                        <i class="bi bi-send-fill"></i>

                    </button>

                </div>
                <!-- Bootstrap JS -->

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

                <!-- Custom JS -->

                <script src="bootstrap"></script>

                @vite([
                    'resources/css/chat.css',
                    'resources/js/app.js'
                ])


</body>

</html>