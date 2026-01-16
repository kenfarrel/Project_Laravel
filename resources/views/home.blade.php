<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">
                Login
            </h2>
            <p class="text-center text-gray-500 mb-8">
                Please login to continue
            </p>

            <!-- Simple login form that redirects to dashboard -->
            <form action="/dashboard" method="get" class="space-y-6">
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full px-4 py-3 rounded-xl bg-gray-100 border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="you@example.com"
                    >
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700">
                        Password
                    </label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 rounded-xl bg-gray-100 border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="••••••••"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold transition"
                >
                    Login (Demo)
                </button>
            </form>

            <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-blue-800">
                    <strong>Demo Login:</strong><br>
                    Email: test@example.com<br>
                    Password: password<br>
                    (Klik login akan redirect ke dashboard)
                </p>
            </div>
        </div>
    </div>
</body>
</html>
