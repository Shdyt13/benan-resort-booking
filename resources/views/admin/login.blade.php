<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Benan Island Resort</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { resort: { DEFAULT: '#0284c7', dark: '#075985' } } } } }
    </script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-resort-dark">Benan Island Resort</h1>
            <p class="text-gray-500">Admin Control Panel</p>
        </div>

        <!-- Menampilkan pesan error jika login salah -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Address</label>
                <input type="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required value="{{ old('email') }}">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-resort" required>
            </div>

            <button type="submit" class="w-full bg-resort hover:bg-resort-dark text-white font-bold py-3 px-4 rounded transition duration-300">
                Sign In
            </button>
        </form>
        
        <div class="text-center mt-4">
            <a href="/" class="text-sm text-gray-500 hover:text-resort underline">Back to Homepage</a>
        </div>
    </div>

</body>
</html>