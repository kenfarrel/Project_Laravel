<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Details - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="/dashboard" class="text-xl font-bold text-gray-800">Portfolio Admin</a>
                <div class="space-x-4">
                    <a href="/dashboard" class="text-gray-700 hover:text-blue-600">Portfolio</a>
                    <a href="{{ route('admin.messages') }}" class="text-gray-700 hover:text-blue-600">Messages</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-800">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Message Detail Content -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="mb-6">
            <a href="{{ route('admin.messages') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                <i class="fas fa-arrow-left mr-2"></i> Back to Messages
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Message Header -->
            <div class="bg-gray-50 px-6 py-4 border-b">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $message->subject }}</h1>
                        <p class="text-gray-600 mt-1">From: {{ $message->name }} ({{ $message->email }})</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $message->created_at->format('F d, Y \a\t g:i A') }}</p>
                    </div>
                    <div class="flex space-x-2">
                        @if($message->is_read)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i> Read
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-envelope mr-1"></i> New
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Message Content -->
            <div class="px-6 py-6">
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-line">{{ $message->message }}</p>
                </div>
            </div>

            <!-- Message Actions -->
            <div class="bg-gray-50 px-6 py-4 border-t">
                <div class="flex justify-between items-center">
                    <div class="flex space-x-4">
                        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                            <i class="fas fa-reply mr-2"></i> Reply via Email
                        </a>
                        <a href="https://wa.me/?text=Hi {{ $message->name }}, regarding your message: {{ urlencode($message->subject) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                            <i class="fab fa-whatsapp mr-2"></i> Reply via WhatsApp
                        </a>
                    </div>
                    <form method="POST" action="{{ route('admin.message.delete', $message->id) }}" onsubmit="return confirm('Are you sure you want to delete this message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
                            <i class="fas fa-trash mr-2"></i> Delete Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info Summary -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">Contact Information</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $message->name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <p class="mt-1 text-sm text-gray-900">
                        <a href="mailto:{{ $message->email }}" class="text-blue-600 hover:text-blue-800">{{ $message->email }}</a>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subject</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $message->subject }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Received</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $message->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; 2024 Muhammad Ken Farrel Wahab - Admin Panel</p>
        </div>
    </footer>
</body>
</html>