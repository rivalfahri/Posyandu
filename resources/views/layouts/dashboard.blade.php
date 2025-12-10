<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>E-POSYANDU | @yield('title')</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('img/logo.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('img/logo.png') }}">

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('modules/fontawesome/css/all.min.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    <style>
        .dropdown-toggle-custom:after {
            display: none !important;
        }

        .text-wrap-overflow {
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            width: 100%;
            min-width: 200px;
            max-width: 400px;
            max-height: 100px;
            overflow-y: auto;
            box-sizing: border-box;
        }

        .chat-bubble {
         display: inline-block;
         max-width: 70%;         /* 🙌 batasi lebar bubble */
         white-space: normal;    /* biar teks turun ke bawah */
        word-wrap: break-word;
        padding: 8px 12px;
        border-radius: 12px;
        }

.chat-user {
    background: #007bff;
    color: white;
}

.chat-ai {
    background: #e0e0e0;
    color: #333;
}

    </style>

    @stack('styles')
</head>

<body>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- Navbar -->
            @include('components.dashboard-navbar')

            <!-- Sidebar -->
            @include('components.dashboard-sidebar')

            <!-- Main Content -->
            @yield('main')

            <!-- Footer -->
            @include('components.dashboard-footer')
        </div>

        @include('components.help-center-modal')
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('modules/jquery.min.js') }}"></script>
    <script src="{{ asset('modules/popper.js') }}"></script>
    <script src="{{ asset('modules/tooltip.js') }}"></script>
    <script src="{{ asset('modules/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('modules/moment.min.js') }}"></script>
    <script src="{{ asset('js/stisla.js') }}"></script>

    <!-- JS Libraies -->
    <script src="{{ asset('modules/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Template JS File -->
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>

    @stack('scripts')

    <script>
        // Handle logout
        function handleLogout(event) {
            event.preventDefault();

            swal({
                title: 'Konfirmasi Keluar',
                text: 'Apakah Anda ingin mengakhiri sesi ini?',
                icon: 'warning',
                buttons: {
                    cancel: 'Batal',
                    confirm: {
                        text: 'Ya, keluar!',
                        value: true,
                    }
                }
            }).then((result) => {
                if (result) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        // Handle messages
        document.addEventListener('DOMContentLoaded', function() {
            let title = '';
            let htmlContent = '';
            let icon = '';

            @if (session('success'))
                title = 'Berhasil!';
                htmlContent = `{!! session('success') !!}`;
                icon = 'success';
            @elseif (session('error'))
                title = 'Gagal!';
                htmlContent = `{!! session('error') !!}`;
                icon = 'error';
            @elseif (session('warning'))
                title = 'Peringatan!';
                htmlContent = `{!! session('warning') !!}`;
                icon = 'warning';
            @endif

            if (title && htmlContent && icon) {
                const content = document.createElement('div');
                content.innerHTML = htmlContent;

                swal({
                    title: title,
                    content: content,
                    icon: icon,
                    button: "OK",
                    timer: 5000
                });
            }
        });
    </script>

    @if (Auth::user() && Auth::user()->role === 'admin')
        <script>
            let pollingInterval;

            function updateNotifUI(response) {
                let total = response.count;
                let displayCount = total > 3 ? '3+' : total;

                $('#notif-count').text(displayCount);

                let html = '';
                if (total === 0) {
                    $('.notification-toggle').removeClass('beep');
                    html += `
                    <div class="dropdown-item text-center text-muted">
                        Tidak ada notifikasi.
                    </div>`;
                } else {
                    $('.notification-toggle').addClass('beep');
                    response.data.forEach(function(item) {
                        html += `
                        <a href="{{ url('/parent-data?status=not-active') }}" class="dropdown-item">
                            <div class="dropdown-item-icon bg-warning text-white">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="dropdown-item-desc">
                                ${item.name}
                                <div class="time">${item.time} <span class="bullet"></span> Belum Diverifikasi</div>
                            </div>
                        </a>`;
                    });
                }

                $('#notif-list').html(html);
            }

            function getNotification() {
                $.ajax({
                    url: '{{ route('get.unverified.parents') }}',
                    method: 'GET',
                    success: function(response) {
                        const lastCount = localStorage.getItem('lastNotifCount');

                        // Update only if the count has changed
                        if (lastCount != response.count) {
                            localStorage.setItem('lastNotifCount', response.count);
                            updateNotifUI(response);
                        }
                    },
                    error: function() {
                        console.error('Gagal mengambil notifikasi.');
                    }
                });
            }

            function startPolling() {
                pollingInterval = setInterval(() => {
                    if (!document.hidden) {
                        getNotification();
                    }
                }, 60000); // 60 detik
            }

            document.addEventListener('visibilitychange', function() {
                if (document.hidden) {
                    clearInterval(pollingInterval); // Hentikan polling saat tab tidak aktif
                } else {
                    startPolling(); // Mulai ulang polling saat tab aktif
                }
            });

            $(document).ready(function() {
                getNotification(); // Panggil pertama kali saat halaman dimuat
                startPolling(); // Mulai polling jika tab aktif
            });
        </script>
        
    @endif
    <!-- Modal ChatGPT Bot -->
<div class="modal fade" id="chatBotModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-robot"></i> Asisten AI Posyandu</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body" style="height: 400px; overflow-y:auto;">
                <div id="chatContainer" class="border rounded p-3" 
                     style="height: 300px; overflow-y: auto; background: #f7f7f7;">
                    <p class="text-muted">AI siap membantu Anda...</p>
                </div>

                <div class="input-group mt-3">
                    <input type="text" id="chatInput" class="form-control" placeholder="Ketik pertanyaan...">
                    <div class="input-group-append">
                        <button class="btn btn-primary" id="sendChat">Kirim</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('sendChat').addEventListener('click', function () {
        sendChatMessage();
    });

    document.getElementById('chatInput').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            sendChatMessage();
        }
    });

    function sendChatMessage() {
        let input = document.getElementById('chatInput');
        let message = input.value.trim();

        if (message === "") return;

        let chatBox = document.getElementById('chatContainer');

        // Tampilkan pesan user
        chatBox.innerHTML += `
    <div class="text-right mb-2">
        <div class="chat-bubble chat-user">${message}</div>
    </div>
`;


        input.value = ""; // kosongkan input
        chatBox.scrollTop = chatBox.scrollHeight;

        // Kirim ke server Laravel route "/chatbot"
        $.ajax({
            url: "/chatbot",
            method: "POST",
            data: {
                message: message,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
               chatBox.innerHTML += `
             <div class="text-left mb-2">
            <div class="chat-bubble chat-ai">${response.reply}</div>
             </div>
                `;

                chatBox.scrollTop = chatBox.scrollHeight;
            },
            error: function() {
                chatBox.innerHTML += `
                    <div class="text-left text-danger mb-2">
                        <span class="badge badge-danger p-2">Terjadi kesalahan!</span>
                    </div>
                `;
            }
        });
    }
</script>

</body>

</html>
