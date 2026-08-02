<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * List all users with their roles.
     */
    public function users(Request $request)
    {
        $users = User::with('roles')->orderBy('name')->paginate(20);
        $roles = Role::all();

        return view('admin.users', compact('users', 'roles'));
    }

    /**
     * Assign a role to a user (admin only).
     * Only admin can assign instructor and course_admin roles.
     * Prevents privilege escalation — admin role cannot be assigned via this form.
     */
    public function assignRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'in:instructor,course_admin,student'],
        ]);

        $roleName = $validated['role'];

        // SECURITY: Prevent assigning admin role through this endpoint
        if ($roleName === 'admin') {
            abort(403, 'Cannot assign admin role.');
        }

        // Prevent self-modification of critical roles
        if ($user->id === $request->user()->id) {
            abort(403, 'You cannot modify your own roles.');
        }

        $user->assignRole($roleName);

        return back()->with('success', 'Role "' . e($roleName) . '" assigned to ' . e($user->name) . '.');
    }

    /**
     * Remove a role from a user.
     */
    public function removeRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'in:instructor,course_admin,student'],
        ]);

        $roleName = $validated['role'];

        // Prevent admin role removal via this endpoint
        if ($roleName === 'admin') {
            abort(403, 'Cannot remove admin role through this interface.');
        }

        // Prevent self-modification
        if ($user->id === $request->user()->id) {
            abort(403, 'You cannot modify your own roles.');
        }

        $user->removeRole($roleName);

        return back()->with('success', 'Role "' . e($roleName) . '" removed from ' . e($user->name) . '.');
    }

    /**
     * Run security audit check on the application config and codebase.
     */
    public function securityCheck(Request $request)
    {
        $authIssues = [];
        $sqlIssues = [];
        $passwordIssues = [];
        $xssIssues = [];

        // 1. Auth check
        $webRoutes = file_get_contents(base_path('routes/web.php'));
        if (!str_contains($webRoutes, 'throttle')) {
            $authIssues[] = 'No login throttling middleware (throttle:x,y) detected in routes/web.php.';
        }
        $env = file_exists(base_path('.env')) ? file_get_contents(base_path('.env')) : '';
        if (!str_contains($env, 'SESSION_SECURE_COOKIE=true')) {
            $authIssues[] = 'SESSION_SECURE_COOKIE is not set to true in .env.';
        }

        // 2. SQLi check
        $controllersPath = app_path('Http/Controllers');
        if (is_dir($controllersPath)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($controllersPath));
            foreach ($files as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $content = file_get_contents($file->getPathname());
                    $patterns = [
                        '/DB::raw\s*\(\s*["\'].*?\$[a-zA-Z0-9_]+.*?["\']\s*\)/i',
                        '/whereRaw\s*\(\s*["\'].*?\$[a-zA-Z0-9_]+.*?["\']\s*\)/i',
                        '/DB::raw\s*\(\s*["\'].*?["\']\s*\.\s*\$[a-zA-Z0-9_]+/i',
                        '/whereRaw\s*\(\s*["\'].*?["\']\s*\.\s*\$[a-zA-Z0-9_]+/i',
                    ];
                    foreach ($patterns as $pattern) {
                        if (preg_match($pattern, $content, $matches)) {
                            $sqlIssues[] = "Unsafe raw query construction in " . basename($file->getPathname()) . ": " . trim($matches[0]);
                        }
                    }
                }
            }
        }

        // 3. Password check
        $authControllerFile = app_path('Http/Controllers/AuthController.php');
        if (file_exists($authControllerFile)) {
            $authController = file_get_contents($authControllerFile);
            if (!str_contains($authController, 'Password::min') || !str_contains($authController, 'mixedCase') || !str_contains($authController, 'numbers')) {
                $passwordIssues[] = 'AuthController.php does not enforce strong passwords (min 8 chars, mixed case, numbers, symbols, uncompromised).';
            }
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('users')) {
            $users = User::all();
            foreach ($users as $user) {
                $hash = $user->password;
                $isHashed = (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2a$') || str_starts_with($hash, '$argon2'));
                if (!$isHashed) {
                    $passwordIssues[] = "User '{$user->email}' has plain text password in database.";
                } elseif (strlen($hash) < 8) {
                    $passwordIssues[] = "User '{$user->email}' has a suspicious short password hash.";
                }
            }
        }

        // 4. XSS check
        $viewsPath = resource_path('views');
        if (is_dir($viewsPath)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewsPath));
            foreach ($files as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $content = file_get_contents($file->getPathname());
                    if (preg_match_all('/\{\!\!(.*?)\!\!\}/', $content, $matches)) {
                        foreach ($matches[0] as $match) {
                            if (!str_contains($match, 'links(') && !str_contains($match, 'render(')) {
                                $xssIssues[] = "Unescaped output {!! !!} found in " . str_replace(resource_path(), '', $file->getPathname()) . ": " . trim($match);
                            }
                        }
                    }
                    if (str_contains($content, '<form') && !str_contains($content, '@csrf') && !str_contains($content, 'method="GET"') && !str_contains($content, 'method=\'GET\'')) {
                        $xssIssues[] = "Form missing CSRF token in " . str_replace(resource_path(), '', $file->getPathname());
                    }
                }
            }
        }

        $scanDate = now()->format('Y-m-d H:i:s');

        return view('admin.security', compact('authIssues', 'sqlIssues', 'passwordIssues', 'xssIssues', 'scanDate'));
    }
}
