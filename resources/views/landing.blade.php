<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShipX – Logistics Platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind Config --}}
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
                extend: {
                    colors: {
                        primary: '#6C63FF',
                        dark: '#0B1023',
                        darkCard: '#121836',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-dark text-white font-sans">

<!-- NAVBAR -->
<header class="bg-[rgba(40,71,99)] max-w-7xl mx-auto px-6 py-6 flex items-center justify-between ">
    <div class="flex items-center gap-2 text-xl font-bold">
        <span class="text-primary">⬢</span> ShipX
    </div>

    <nav class="hidden md:flex gap-8 text-sm text-gray-300">
        <a href="{{ url('/') }}" class="hover:text-white">Home</a>
        <a href="#" class="hover:text-white">About</a>
        <a href="#" class="hover:text-white">Services</a>
        <a href="#" class="hover:text-white">Blog</a>
    </nav>

    <a href="#contact" class="bg-primary px-5 py-2 rounded-full text-sm font-medium">
        Get Started
    </a>
</header>

<!-- HERO -->
<section class="relative">
    <div class="absolute inset-0">
        <img
            src="background.png"
            class="w-full h-full object-cover opacity-30"
        />
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-28 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold leading-tight">
            Stay Ahead <br>
            <span class="text-primary">In Shipping And Logistics</span>
        </h1>

        <p class="mt-6 text-gray-300 max-w-2xl mx-auto">
            Smart logistics solutions to move your business forward with speed,
            security, and full visibility.
        </p>

        <div class="mt-10 flex justify-center gap-4">
            <a href="#contact" class="bg-primary px-8 py-3 rounded-full font-medium">
                Get Started
            </a>
            <a href="#" class="border border-white/30 px-8 py-3 rounded-full">
                Learn More
            </a>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid md:grid-cols-3 gap-8">
        <div>
            <h2 class="text-3xl font-bold">What Do Our Clients Say</h2>
            <p class="text-gray-400 mt-4">
                Trusted by global companies for seamless logistics.
            </p>
        </div>

        <div class="bg-darkCard p-6 rounded-2xl">
            <p class="text-gray-300">
                “ShipX completely transformed our supply chain.”
            </p>
            <div class="mt-4 text-sm text-gray-400">
                — Alex Morgan
            </div>
        </div>

        <div class="bg-darkCard p-6 rounded-2xl">
            <p class="text-gray-300">
                “The fastest and most reliable logistics platform.”
            </p>
            <div class="mt-4 text-sm text-gray-400">
                — Sarah Lee
            </div>
        </div>
        
    </div>
</section>

<!-- FEATURE -->
<section class="bg-white text-gray-900">
    <div class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-4xl font-extrabold">
                Unlock The Full Power of ShipX
            </h2>
            <p class="mt-6 text-gray-600">
                End-to-end logistics with real-time tracking.
            </p>

            <div class="mt-8 flex gap-4">
                <a href="#contact" class="bg-primary text-white px-6 py-3 rounded-full">
                    Get Started
                </a>
                <a href="#" class="border border-gray-300 px-6 py-3 rounded-full">
                    Learn More
                </a>
            </div>
        </div>

        <div class="relative">
            <img
                src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d"
                class="rounded-3xl shadow-xl"
            >
            <div class="absolute bottom-6 left-6 bg-white rounded-2xl p-4 shadow-lg">
                <div class="text-sm text-gray-500">Monthly Users</div>
                <div class="text-2xl font-bold">25K+</div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid md:grid-cols-2 gap-12">
        <iframe
            class="rounded-2xl w-full h-96"
            src="https://maps.google.com/maps?q=India&t=&z=4&ie=UTF8&iwloc=&output=embed">
        </iframe>

        <form method="POST" action="{{ route('leads.store') }}" enctype="multipart/form-data" class="bg-darkCard p-8 rounded-2xl">
            @csrf

            <h3 class="text-2xl font-bold mb-6">Send Us A Message</h3>

            @if(session('success'))
                <div class="bg-green-500 text-white px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4">
                <input name="name" class="p-3 rounded bg-dark text-white" placeholder="Name">
                <input name="email" type="email" class="p-3 rounded bg-dark text-white" placeholder="Email">
            </div>
            <input name="business_name" class="mt-4 w-full p-3 rounded bg-dark text-white" placeholder="Business Name">

            <input name="phone" type ="number" class="mt-4 w-full p-3 rounded bg-dark text-white" placeholder="phone">

            <input type="file" name="attachment" class="mt-4 w-full p-3 rounded bg-dark text-white file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-primary file:text-white">

            <textarea name="message" rows="4"
                class="mt-4 w-full p-3 rounded bg-dark text-white"
                placeholder="Message"></textarea>


            <button class="mt-6 bg-primary px-6 py-3 rounded-full">
                Submit
            </button>
        </form>
    </div>
</section>

<!-- FOOTER -->
<footer class="border-t border-white/10">
    <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-4 gap-8 text-sm text-gray-400">
        <div>
            <div class="text-white font-bold mb-4">ShipX</div>
            Smart logistics worldwide.
        </div>
        <div>
            <div class="text-white mb-3">Explore</div>
            <ul class="space-y-2">
                <li>About</li>
                <li>Services</li>
                <li>Blog</li>
            </ul>
        </div>
        <div>
            <div class="text-white mb-3">Industries</div>
            <ul class="space-y-2">
                <li>E-commerce</li>
                <li>Manufacturing</li>
            </ul>
        </div>
        <div>
            <div class="text-white mb-3">Resources</div>
            <ul class="space-y-2">
                <li>Help Center</li>
                <li>Privacy Policy</li>
            </ul>
        </div>
    </div>

    <div class="text-center text-gray-500 text-xs pb-6">
        © {{ date('Y') }} ShipX. All rights reserved.
    </div>
</footer>

</body>
</html>
