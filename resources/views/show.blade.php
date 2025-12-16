<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6">Lead Details</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                    <p class="text-gray-900">{{ $lead->name }}</p>
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <p class="text-gray-900">{{ $lead->email }}</p>
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Business Name</label>
                    <p class="text-gray-900">{{ $lead->business_name ?? 'N/A' }}</p>
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                    <p class="text-gray-900">{{ $lead->phone ?? 'N/A' }}</p>
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Message</label>
                <p class="text-gray-900">{{ $lead->message }}</p>
            </div>
            
            @if($lead->file)
            <div class="mt-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Attachment</label>
                <a href="{{ asset('storage/' . $lead->file) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View Attachment</a>
            </div>
            @endif
            
            <div class="mt-6 flex gap-4">
                <a href="{{ route('leads.edit', $lead) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Edit</a>
                <a href="{{ route('leads.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">Back to List</a>
            </div>
        </div>
    </div>
</body>
</html>