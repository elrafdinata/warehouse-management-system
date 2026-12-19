<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;

class LogActivity
{
    public function handle(Request $request, Closure $next, ?string $action = null)
    {
        $response = $next($request);

        // Hanya catat untuk request POST/PUT/PATCH/DELETE yang berhasil
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE']) && $response->getStatusCode() < 400) {
            try {
                $route = $request->route();
                $controller = $route ? $route->getAction('controller') : null;

                ActivityLog::create([
                    'user_id' => $request->user()?->id,
                    'user_name' => $request->user()?->name ?? 'System',
                    'action' => $action ?? $this->guessAction($request->method()),
                    'description' => $this->describe($request, $action),
                    'ip_address' => $request->ip(),
                    'user_agent' => substr($request->userAgent() ?? '', 0, 255),
                ]);
            } catch (\Throwable $e) {
                // jangan sampai logging merusak request
            }
        }

        return $response;
    }

    private function guessAction(string $method): string
    {
        return match ($method) {
            'POST' => 'create',
            'PUT', 'PATCH' => 'update',
            'DELETE' => 'delete',
            default => 'access',
        };
    }

    private function describe(Request $request, ?string $action): string
    {
        $user = $request->user()?->name ?? 'System';
        $routeName = $request->route()?->getName() ?? $request->path();
        $verb = match ($action ?? $this->guessAction($request->method())) {
            'create' => 'menambahkan data via',
            'update' => 'memperbarui data via',
            'delete' => 'menghapus data via',
            'approve' => 'menyetujui via',
            'reject' => 'menolak via',
            default => 'mengakses',
        };
        return "{$user} {$verb} {$routeName}";
    }
}
