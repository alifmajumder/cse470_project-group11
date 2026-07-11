<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Verification - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; padding: 40px; color: #2c3e50; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); max-width: 1000px; margin: 0 auto; }
        h2 { color: #27ae60; margin-top: 0; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f7fafc; color: #4a5568; font-size: 14px; text-transform: uppercase; }
        .status-pending { color: #e53e3e; font-weight: bold; }
        .status-verified { color: #27ae60; font-weight: bold; }
        .btn-verify { background-color: #27ae60; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; transition: 0.2s; }
        .btn-verify:hover { background-color: #219150; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Platform Users Verification</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? 'N/A' }}</td>
                        <td>
                            @if($user->is_verified)
                                <span class="status-verified">Verified</span>
                            @else
                                <span class="status-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if(!$user->is_verified)
                                <form action="/admin/verify/{{ $user->id }}" method="POST" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn-verify">Approve User</button>
                                </form>
                            @else
                                <span style="color: #a0aec0;">Action Complete</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>