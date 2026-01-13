<h1>Account Approved!</h1>
<p>Hello, {{ $user->username }}!</p>
<p>Your registration for the <strong>FK Postgraduate Presentation System</strong> has been approved by the Manager.</p>
<p>You can now log in using your temporary password: <strong>12345678</strong></p>
<a href="{{ url('/login') }}">Go to Login</a>
