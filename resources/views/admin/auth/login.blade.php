<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">

<div class="bg-white w-full max-w-md rounded-xl shadow-lg p-8">

    <h1 class="text-2xl font-bold text-center mb-6">
        Login Admin
    </h1>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="mb-4 text-red-600 text-sm text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.process') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email"
                   class="w-full border rounded-lg px-4 py-2"
                   required autofocus>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password"
                   class="w-full border rounded-lg px-4 py-2"
                   required>
        </div>

        <button
            class="w-full py-3 bg-[#008189] text-white rounded-lg font-semibold hover:opacity-90">
            Login
        </button>
    </form>

</div>

</body>
</html>
