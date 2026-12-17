<x-app-layout>
    <x-slot name="title">Staff access</x-slot>
    <div class="erp-title"><div><h2>Staff access</h2><p>Create department logins and choose who sees a dashboard.</p></div></div>
    @if (session('credentials'))
        <div class="erp-ai" role="status"><h3>Login created. Copy it now; it is shown only once.</h3>
            <p id="cred">Email: {{ session('credentials')[0] }}
Password: {{ session('credentials')[1] }}</p>
            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('cred').textContent).then(() => this.textContent = 'Copied')">Copy login</button></div>
    @endif
    @if ($errors->any())<p role="alert" class="erp-ai">{{ $errors->first() }}</p>@endif
    <form method="POST" action="{{ route('admin.access.store') }}" class="erp-pay">
        @csrf
        <h3>New staff login</h3>
        <label>Name<input name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Department<select name="department">@foreach ($names as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></label>
        <label><span>Dashboard access</span><input type="checkbox" name="dashboard" value="1"></label>
        <label><span>Allow Edit / Delete Corrections</span><input type="checkbox" name="can_correct" value="1"></label>
        <button type="submit">Create and generate password</button>
    </form>
    @foreach ($users->reject->isSuperAdmin() as $u)
        <form method="POST" action="{{ route('admin.access.update', $u) }}" class="erp-pay">
            @csrf
            <h3>{{ $u->name }} ({{ $u->email }})</h3>
            <label>Dashboard<select name="department">@foreach ($names as $key => $label)<option value="{{ $key }}">{{ $label }}{{ $u->hasPermissionTo("$key.dashboard") ? ' (allowed)' : '' }}</option>@endforeach</select></label>
            <label><span>Allow this dashboard</span><input type="checkbox" name="dashboard" value="1"></label>
            <label><span>Allow Edit / Delete Corrections</span><input type="checkbox" name="can_correct" value="1" @checked($u->hasPermissionTo('system.correct_records'))></label>
            <button name="action" value="access">Save access</button>
            <button name="action" value="password" onclick="return confirm('Generate a new password?')">New password</button>
        </form>
    @endforeach
</x-app-layout>
