<div style="font-family: sans-serif; padding: 20px; color: #334155;">
    <h2 style="color: #4f46e5;">Password Reset Successful</h2>
    <p>Hello, <strong>{{ $user->username }}</strong>,</p>
    <p>Your password for the FK Postgraduate Presentation System has been reset by the administrator or via your request.</p>

    <div style="background-color: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; margin: 20px 0; text-align: center;">
        <p style="margin: 0; color: #64748b; font-size: 0.9rem;">Your Temporary Password:</p>
        <h3 style="margin: 5px 0; font-size: 1.5rem; letter-spacing: 2px; color: #1e293b;">{{ $newPassword }}</h3>
    </div>

    <p>Please log in and update your password immediately in your profile settings.</p>
    <a href="{{ url('/login') }}" style="display: inline-block; padding: 10px 20px; background-color: #4f46e5; color: white; text-decoration: none; border-radius: 6px;">Go to Login</a>
</div>
