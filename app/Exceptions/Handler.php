<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Sunucunun yükleme sınırı aşıldığında admin kütüphane formunda boş 413 sayfası yerine anlaşılır mesaj göster
        $this->renderable(function (PostTooLargeException $e, $request) {
            if ($request->is('admin/libraries-*')) {
                return redirect()->route('admin.libraries', ['hata' => 'dosya-boyutu']);
            }
        });
    }
}
