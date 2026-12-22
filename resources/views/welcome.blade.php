<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Market Intelligence') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

    <main class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-md-8 col-lg-6">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-5 text-center">

                        <h1 class="h3 fw-bold mb-3">
                            سامانه هوشمندی بازار
                        </h1>

                        <p class="text-secondary mb-4">
                            Market Intelligence Engine
                        </p>

                        <div class="alert alert-success mb-0">
                            زیرساخت اولیه سامانه با موفقیت راه‌اندازی شده است.
                        </div>

                        <div class="mt-4 text-secondary small">
                            نسخه {{ app()->version() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>