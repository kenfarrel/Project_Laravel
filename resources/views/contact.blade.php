<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Portfolio Muhammad Ken Farrel Wahab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="/dashboard" class="text-xl font-bold text-gray-800">Portfolio</a>
                <div class="space-x-4">
                    <a href="/dashboard" class="text-gray-700 hover:text-blue-600">Home</a>
                    <a href="/projects" class="text-gray-700 hover:text-blue-600">Projects</a>
                    <a href="/skills" class="text-gray-700 hover:text-blue-600">Skills</a>
                    <a href="/contact" class="text-blue-600">Contact</a>
                    <a href="/" class="text-gray-600 hover:text-gray-800">Back to Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contact Content -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold mb-4">Get In Touch</h1>
            <p class="text-lg text-gray-600">I'd love to hear from you. Send me a message!</p>
        </div>

        <div class="grid md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div>
                <h2 class="text-2xl font-semibold mb-6">Contact Information</h2>
                <div class="space-y-4">
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-blue-600 mr-4 text-xl"></i>
                        <div>
                            <p class="font-semibold">Email</p>
                            <p class="text-gray-600">kenfarrel@example.com</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-phone text-blue-600 mr-4 text-xl"></i>
                        <div>
                            <p class="font-semibold">Phone</p>
                            <p class="text-gray-600">+62 823 2069 4651</p>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-blue-600 mr-4 text-xl"></i>
                        <div>
                            <p class="font-semibold">Location</p>
                            <p class="text-gray-600">Jakarta, Indonesia</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <h3 class="text-xl font-semibold mb-4">Follow Me</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-2xl"><i class="fab fa-github"></i></a>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-2xl"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-gray-600 hover:text-blue-600 text-2xl"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/farel_19_04/" class="text-gray-600 hover:text-blue-600 text-2xl"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                        <input type="text" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Your Name" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                        <input type="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="your@email.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Subject</label>
                        <input type="text" name="subject" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Subject" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                        <textarea name="message" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline h-32" placeholder="Your message here..." required></textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; 2024 Muhammad Ken Farrel Wahab. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>