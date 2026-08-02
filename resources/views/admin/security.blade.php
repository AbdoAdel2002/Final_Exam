@extends('layouts.app')

@section('title', 'Security Vulnerability Audit')

@section('content')
<div class="main-content">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Security Audit Dashboard</h1>
            <p>Real-time vulnerability detection for Authentication, SQLi, Password Complexity, and XSS. Last scanned: <strong>{{ $scanDate }}</strong></p>
        </div>
        <a href="{{ route('admin.security-check') }}" class="btn btn-primary" style="gap: 0.5rem;">
            <span>🔄</span> Run Audit
        </a>
    </div>

    <!-- Summary Statistics -->
    <div class="stats-grid" style="margin-bottom: 2.5rem;">
        @php
            $authCount = count($authIssues);
            $sqlCount = count($sqlIssues);
            $passCount = count($passwordIssues);
            $xssCount = count($xssIssues);
            $totalCount = $authCount + $sqlCount + $passCount + $xssCount;
        @endphp

        <div class="stat-card" style="border-color: {{ $authCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="stat-value" style="color: {{ $authCount > 0 ? 'var(--danger)' : 'var(--success)' }}; background: none; -webkit-text-fill-color: {{ $authCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
                {{ $authCount }}
            </div>
            <div class="stat-label">Auth Vulnerabilities</div>
        </div>

        <div class="stat-card" style="border-color: {{ $sqlCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="stat-value" style="color: {{ $sqlCount > 0 ? 'var(--danger)' : 'var(--success)' }}; background: none; -webkit-text-fill-color: {{ $sqlCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
                {{ $sqlCount }}
            </div>
            <div class="stat-label">SQL Injection Issues</div>
        </div>

        <div class="stat-card" style="border-color: {{ $passCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="stat-value" style="color: {{ $passCount > 0 ? 'var(--danger)' : 'var(--success)' }}; background: none; -webkit-text-fill-color: {{ $passCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
                {{ $passCount }}
            </div>
            <div class="stat-label">Weak Passwords</div>
        </div>

        <div class="stat-card" style="border-color: {{ $xssCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="stat-value" style="color: {{ $xssCount > 0 ? 'var(--danger)' : 'var(--success)' }}; background: none; -webkit-text-fill-color: {{ $xssCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
                {{ $xssCount }}
            </div>
            <div class="stat-label">XSS & CSRF Issues</div>
        </div>
    </div>

    <!-- Audit Details -->
    <div style="display: grid; grid-template-columns: 1fr; gap: 2rem;">
        
        <!-- Authentication Security -->
        <div class="card" style="border-left: 4px solid {{ $authCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="card-header">
                <h2 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>🛡️</span> Authentication Security
                </h2>
                <span class="badge {{ $authCount > 0 ? 'badge-unavailable' : 'badge-available' }}">
                    {{ $authCount > 0 ? 'Warning' : 'Secure' }}
                </span>
            </div>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">Verifies rate-limiting configuration and secure session options.</p>
            @if($authCount > 0)
                <ul style="list-style: none; padding-left: 0;">
                    @foreach($authIssues as $issue)
                        <li style="padding: 0.75rem; background: var(--danger-bg); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: var(--radius-sm); margin-bottom: 0.5rem; color: var(--danger); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>⚠️</span> {{ $issue }}
                        </li>
                    @endforeach
                </ul>
            @else
                <div style="color: var(--success); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✓</span> Login throttling and session security cookies are correctly configured.
                </div>
            @endif
        </div>

        <!-- SQL Injection Protection -->
        <div class="card" style="border-left: 4px solid {{ $sqlCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="card-header">
                <h2 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>🔌</span> SQL Injection Protection
                </h2>
                <span class="badge {{ $sqlCount > 0 ? 'badge-unavailable' : 'badge-available' }}">
                    {{ $sqlCount > 0 ? 'Vulnerable' : 'Secure' }}
                </span>
            </div>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">Scans PHP controllers for raw or unparameterized queries that concatenate user input.</p>
            @if($sqlCount > 0)
                <ul style="list-style: none; padding-left: 0;">
                    @foreach($sqlIssues as $issue)
                        <li style="padding: 0.75rem; background: var(--danger-bg); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: var(--radius-sm); margin-bottom: 0.5rem; color: var(--danger); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>⚠️</span> {{ $issue }}
                        </li>
                    @endforeach
                </ul>
            @else
                <div style="color: var(--success); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✓</span> No unsafe raw SQL queries detected in controller source code.
                </div>
            @endif
        </div>

        <!-- Weak Password Check -->
        <div class="card" style="border-left: 4px solid {{ $passCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="card-header">
                <h2 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>🔑</span> Password Policy & Hashing
                </h2>
                <span class="badge {{ $passCount > 0 ? 'badge-unavailable' : 'badge-available' }}">
                    {{ $passCount > 0 ? 'Warning' : 'Secure' }}
                </span>
            </div>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">Audits registration form validation rules and flags plain text passwords in DB.</p>
            @if($passCount > 0)
                <ul style="list-style: none; padding-left: 0;">
                    @foreach($passwordIssues as $issue)
                        <li style="padding: 0.75rem; background: var(--danger-bg); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: var(--radius-sm); margin-bottom: 0.5rem; color: var(--danger); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>⚠️</span> {{ $issue }}
                        </li>
                    @endforeach
                </ul>
            @else
                <div style="color: var(--success); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✓</span> Strong registration complexity rules enforced and all database passwords correctly hashed.
                </div>
            @endif
        </div>

        <!-- XSS / CSRF Check -->
        <div class="card" style="border-left: 4px solid {{ $xssCount > 0 ? 'var(--danger)' : 'var(--success)' }};">
            <div class="card-header">
                <h2 class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>🌐</span> XSS & CSRF Protection
                </h2>
                <span class="badge {{ $xssCount > 0 ? 'badge-unavailable' : 'badge-available' }}">
                    {{ $xssCount > 0 ? 'Warning' : 'Secure' }}
                </span>
            </div>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">Scans blade templates for unescaped output echo tags and verifies form CSRF protection.</p>
            @if($xssCount > 0)
                <ul style="list-style: none; padding-left: 0;">
                    @foreach($xssIssues as $issue)
                        <li style="padding: 0.75rem; background: var(--danger-bg); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: var(--radius-sm); margin-bottom: 0.5rem; color: var(--danger); font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span>⚠️</span> {{ $issue }}
                        </li>
                    @endforeach
                </ul>
            @else
                <div style="color: var(--success); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✓</span> No unsafe raw HTML rendering or forms missing CSRF protection detected in Blade templates.
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
