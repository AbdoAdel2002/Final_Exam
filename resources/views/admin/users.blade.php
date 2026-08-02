@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="main-content">
    <div class="page-header">
        <h1>User Management</h1>
        <p>Manage user roles and permissions.</p>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Current Roles</th>
                        <th>Assign Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>
                                <div style="display: flex; gap: 0.25rem; flex-wrap: wrap;">
                                    @foreach($u->roles as $role)
                                        <div style="display: flex; align-items: center; gap: 0.25rem;">
                                            <span class="role-tag role-{{ $role->name }}">{{ $role->display_name }}</span>
                                            @if($role->name !== 'admin' && $u->id !== auth()->id())
                                                <form action="{{ route('admin.remove-role', $u) }}" method="POST" class="inline-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="role" value="{{ $role->name }}">
                                                    <button type="submit" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 0.75rem; line-height: 1;" title="Remove Role">&times;</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.assign-role', $u) }}" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                        @csrf
                                        <select name="role" class="form-control" style="padding: 0.25rem; font-size: 0.8rem; width: auto;" required>
                                            <option value="" disabled selected>Select Role...</option>
                                            @foreach($roles as $role)
                                                @if($role->name !== 'admin' && !$u->hasRole($role->name))
                                                    <option value="{{ $role->name }}">{{ $role->display_name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">Add</button>
                                    </form>
                                @else
                                    <span style="color: var(--text-muted); font-size: 0.8rem; font-style: italic;">Self-management disabled</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 1rem;">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
