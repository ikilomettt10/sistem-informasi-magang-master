<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof ValidationException || $e instanceof AuthenticationException) {
            return parent::render($request, $e);
        }

        if ($this->shouldShowFriendlyErrorPage($request)) {
            if ($e instanceof HttpExceptionInterface) {
                $status = $e->getStatusCode();
                if (view()->exists("errors.{$status}")) {
                    return response()->view("errors.{$status}", [
                        'exception' => $e,
                        'message' => $this->friendlyHttpMessage($e),
                    ], $status);
                }
            }

            if (view()->exists('errors.500')) {
                return response()->view('errors.500', [
                    'exception' => $e,
                    'message' => null,
                ], 500);
            }
        }

        return parent::render($request, $e);
    }

    protected function shouldShowFriendlyErrorPage(Request $request): bool
    {
        if ($request->expectsJson()) {
            return false;
        }

        // Production: selalu halaman ramah (meski APP_DEBUG=true tidak sengaja)
        if (config('app.env') === 'production') {
            return true;
        }

        return ! (bool) config('app.debug');
    }

    protected function friendlyHttpMessage(HttpExceptionInterface $e): ?string
    {
        $message = trim((string) $e->getMessage());

        if ($message === '' || str_starts_with($message, 'HTTP request returned')) {
            return null;
        }

        return $message;
    }
}
