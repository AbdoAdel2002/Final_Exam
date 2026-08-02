<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class SecurityCheckCommand extends Command
{
    protected $signature = 'security:check';
    protected $description = 'Scan the application for common web security vulnerabilities (Authentication, SQL Injection, Weak Passwords, XSS)';

    public function handle()
    {
        $this->info('=============================================');
        $this->info('   SECURE STUDY - SECURITY AUDIT SCANNER     ');
        $this->info('=============================================');

        $hasVulnerabilities = false;

        // ─── 1. AUTHENTICATION CHECKS ──────────────────────────
        $this->warn("\n[1/4] Checking Authentication Security...");
        $authIssues = [];

        // Check login throttling in routes
        $webRoutes = file_get_contents(base_path('routes/web.php'));
        if (!str_contains($webRoutes, 'throttle')) {
            $authIssues[] = 'Brute force protection: No login throttling middleware (throttle:x,y) detected in routes/web.php.';
        }

        // Check session secure cookie config
        $env = file_exists(base_path('.env')) ? file_get_contents(base_path('.env')) : '';
        if (!str_contains($env, 'SESSION_SECURE_COOKIE=true')) {
            $authIssues[] = 'Session security: SESSION_SECURE_COOKIE is not set to true in .env.';
        }

        if (empty($authIssues)) {
            $this->info('✓ Authentication security check passed.');
        } else {
            $hasVulnerabilities = true;
            foreach ($authIssues as $issue) {
                $this->error('✗ ' . $issue);
            }
        }

        // ─── 2. SQL INJECTION CHECKS ─────────────────────────────
        $this->warn("\n[2/4] Checking SQL Injection Vulnerabilities...");
        $sqlIssues = [];
        $controllersPath = app_path('Http/Controllers');
        
        if (is_dir($controllersPath)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($controllersPath));
            foreach ($files as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $content = file_get_contents($file->getPathname());
                    // Check for raw SQL query builders with concatenation or variable interpolation
                    // Match: DB::raw(..., whereRaw(..., selectRaw(..., etc.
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

        if (empty($sqlIssues)) {
            $this->info('✓ SQL Injection check passed (no insecure raw DB query patterns found).');
        } else {
            $hasVulnerabilities = true;
            foreach ($sqlIssues as $issue) {
                $this->error('✗ ' . $issue);
            }
        }

        // ─── 3. WEAK PASSWORD CHECKS ──────────────────────────────
        $this->warn("\n[3/4] Checking Password Policies & Hashes...");
        $passwordIssues = [];

        // Check validation rules in AuthController
        $authControllerFile = app_path('Http/Controllers/AuthController.php');
        if (file_exists($authControllerFile)) {
            $authController = file_get_contents($authControllerFile);
            if (!str_contains($authController, 'Password::min') || !str_contains($authController, 'mixedCase') || !str_contains($authController, 'numbers')) {
                $passwordIssues[] = 'Weak registration validation: AuthController.php does not enforce strong passwords (min 8 chars, mixed case, numbers, symbols, uncompromised).';
            }
        }

        // Scan database for weak passwords (unhashed or less than 8 chars)
        if (Schema::hasTable('users')) {
            $users = User::all();
            foreach ($users as $user) {
                // Check if password looks like bcrypt or argon hash
                // bcrypt starts with $2y$ or $2a$, argon2 starts with $argon2id$ or $argon2i$
                $hash = $user->password;
                $isHashed = (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2a$') || str_starts_with($hash, '$argon2'));
                if (!$isHashed) {
                    $passwordIssues[] = "User '{$user->email}' has an unhashed plain text password in the database!";
                } elseif (strlen($hash) < 8) {
                    $passwordIssues[] = "User '{$user->email}' has a password hash of suspicious/short length.";
                }
            }
        }

        if (empty($passwordIssues)) {
            $this->info('✓ Password security check passed.');
        } else {
            $hasVulnerabilities = true;
            foreach ($passwordIssues as $issue) {
                $this->error('✗ ' . $issue);
            }
        }

        // ─── 4. XSS CHECKS ────────────────────────────────────────
        $this->warn("\n[4/4] Checking Cross-Site Scripting (XSS) Vulnerabilities...");
        $xssIssues = [];
        $viewsPath = resource_path('views');

        if (is_dir($viewsPath)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($viewsPath));
            foreach ($files as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $content = file_get_contents($file->getPathname());
                    
                    // Look for unescaped echo {!! $var !!}
                    if (preg_match_all('/\{\!\!(.*?)\!\!\}/', $content, $matches)) {
                        foreach ($matches[0] as $match) {
                            // Exclude safe cases (like pagination links)
                            if (!str_contains($match, 'links(') && !str_contains($match, 'render(')) {
                                $xssIssues[] = "Unescaped output {!! !!} found in " . str_replace(resource_path(), '', $file->getPathname()) . ": " . trim($match);
                            }
                        }
                    }

                    // Check for missing CSRF in forms
                    if (str_contains($content, '<form') && !str_contains($content, '@csrf') && !str_contains($content, 'method="GET"') && !str_contains($content, 'method=\'GET\'')) {
                        $xssIssues[] = "Form missing CSRF token protection in " . str_replace(resource_path(), '', $file->getPathname());
                    }
                }
            }
        }

        if (empty($xssIssues)) {
            $this->info('✓ XSS and CSRF check passed (no insecure raw templates detected).');
        } else {
            $hasVulnerabilities = true;
            foreach ($xssIssues as $issue) {
                $this->error('✗ ' . $issue);
            }
        }

        $this->info("\n=============================================");
        if ($hasVulnerabilities) {
            $this->error('   AUDIT COMPLETE: VULNERABILITIES DETECTED  ');
        } else {
            $this->info('   AUDIT COMPLETE: ALL SECURITY CHECKS PASSED  ');
        }
        $this->info('=============================================');

        return $hasVulnerabilities ? Command::FAILURE : Command::SUCCESS;
    }
}
