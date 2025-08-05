<!DOCTYPE html>
<html>
<head>
    <title>My Contacts</title>
</head>
<body>

    <h1>My Contacts</h1>

    <a href="{{ route('google.redirect') }}">
        <button>Import from Google Contacts</button>
    </a>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Name</th><th>Email</th><th>Phone</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $contact)
                <tr>
                    <td>{{ $contact['name'] }}</td>
                    <td>{{ $contact['email'] }}</td>
                    <td>{{ $contact['phone'] }}</td>
                </tr>
            @empty
                <tr><td colspan="3">No contacts found</td></tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
