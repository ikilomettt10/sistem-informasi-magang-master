<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <link href="{{ asset('build/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('build/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('build/css/app.min.css') }}" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden">
                        <div class="card-body">
                            <div class="text-center p-3">
                                <div class="img">
                                    <img src="{{ asset('build/images/error-img.png')}}" class="img-fluid" alt="Coming soon">
                                </div>
                                <h1 class="error-page mt-5" style="font-size: 34px!important"><span>Coming Soon</span></h1>
                                <p class="mb-4 w-75 mx-auto">Mohon maaf, fitur ini masih dalam pengembangan.</p>
                                <a href="{{ route('apps.dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
