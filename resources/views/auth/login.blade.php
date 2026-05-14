@include('admin.layouts.admin_partials.head')

<body class="bg-light">
<div class="wrapper">
    <div class="section-authentication-cover">
        <div class="container">
            <div class="row align-items-center justify-content-center min-vh-100">
                <div class="col-md-5">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="mb-1">@t('admin.login_title')</h3>
                            <p class="text-muted">@lang('admin.app_name')</p>

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label class="form-label">@lang('admin.email')</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">@lang('admin.remember_me')</label>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">@lang('admin.sign_in')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('admin.layouts.admin_partials.scripts')
@flasher_render
</body>
</html>
