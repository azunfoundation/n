<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Required</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-xl max-w-md w-full text-center">
        <div class="mb-4">
            <svg class="w-16 h-16 text-red-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Your plan has expired and access is currently locked.</h1>
        <p class="text-gray-600 mb-6">{{ $message }}</p>
        
        <div class="bg-blue-50 p-4 rounded-lg mb-6">
            <p class="text-sm text-blue-800 font-semibold mb-2">Scan to Pay</p>
            
            @if($qr_code)
                <img src="{{ asset('storage/' . $qr_code) }}" alt="Payment QR Code" class="w-48 h-48 mx-auto mb-2 object-contain">
            @else
                <div class="w-32 h-32 bg-gray-200 mx-auto flex items-center justify-center text-gray-400 mb-2">
                    [No QR Code Uploaded]
                </div>
            @endif

            @if($upi_id)
                <p class="text-sm font-mono text-gray-700 select-all">{{ $upi_id }}</p>
            @endif
        </div>

        <p class="text-sm text-gray-700 font-bold mt-4">
            Contact <a href="tel:+919573142847" class="text-blue-600">+91 9573142847</a> / <a href="tel:+919701633754" class="text-blue-600">+91 9701633754</a> to restore access.
        </p>
        
        <form method="POST" action="{{ route('filament.auth.logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="text-red-500 hover:underline">Logout</button>
        </form>
    </div>
</body>
</html>
