<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | {{ config('app.name') }}</title>
    <!-- CoreUI CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/coreui.min.css" rel="stylesheet" integrity="sha384-oMIIhJL1T5s+PxJr6+Qb0pO1IRFB6OGMM+J57UBT3UQKxSVsb++MkXpu9cLqaJxu" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            margin-top: 100px;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card p-4">
                    <div class="card-body">
                        <h1 class="text-center mb-4">Login</h1>
                        <p class="text-medium-emphasis text-center">Sign In to your account</p>
                        
                        @if ($errors->any())
                            {{-- Handled by custom JS popup --}}
                        @endif

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="input-group mb-3">
                                <span class="input-group-text">
                                    <svg class="icon" width="16" height="16">
                                        <use xlink:href="https://cdn.jsdelivr.net/npm/@coreui/icons/sprites/free.svg#cil-user"></use>
                                    </svg>
                                </span>
                                <input class="form-control" type="email" name="email" placeholder="Email" required autofocus value="{{ old('email') }}">
                            </div>
                            <div class="input-group mb-4">
                                <span class="input-group-text">
                                    <svg class="icon" width="16" height="16">
                                        <use xlink:href="https://cdn.jsdelivr.net/npm/@coreui/icons/sprites/free.svg#cil-lock-locked"></use>
                                    </svg>
                                </span>
                                <input class="form-control" type="password" name="password" placeholder="Password" required>
                            </div>
                            <div class="row">
                                <div class="col-12 text-center">
                                    <button class="btn btn-primary px-4 w-100 mb-3" type="submit">Login</button>
                                </div>
                                <div class="col-12 text-center">
                                    <div class="form-check d-inline-block">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CoreUI Script -->
    <script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/js/coreui.bundle.min.js" integrity="sha384-SWhFOmxmv1pfTLKVBW7q8uossvuaWNeQFdmaWi6xdldiUjyqG9F6V2R2BOC8gkxx" crossorigin="anonymous"></script>
    
    <script>
        function showInvalidPopup(message) {
            const modalHtml = `
                <div class="modal fade" id="invalidLoginModal" tabindex="-1" aria-labelledby="invalidLoginModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="invalidLoginModalLabel">Login Error</h5>
                                <button type="button" class="btn-close btn-close-white" data-coreui-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <p class="fs-5">${message}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', modalHtml);

            const modalElement = document.getElementById('invalidLoginModal');
            const modal = new coreui.Modal(modalElement);
            modal.show();

            modalElement.addEventListener('hidden.coreui.modal', function () {
                modalElement.remove();
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if ($errors->has('email'))
                showInvalidPopup("{{ $errors->first('email') }}");
            @elseif ($errors->has('password'))
                showInvalidPopup("{{ $errors->first('password') }}");
            @endif
        });
    </script>
</body>
</html>
