<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Leads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeadApiController extends Controller
{
    // GET - List all records
    public function index()
    {
        $leads = Leads::latest()->get();
        return response()->json([
            'success' => true,
            'data' => $leads
        ]);
    }

    // POST - Add new record
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'business_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:2048'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('attachment')) {
            $data['file'] = $request->file('attachment')->store('attachments', 'public');
        }

        $lead = Leads::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Lead created successfully',
            'data' => $lead
        ], 201);
    }

    // GET - Show single record
    public function show(Leads $lead)
    {
        return response()->json([
            'success' => true,
            'data' => $lead
        ]);
    }

    // PUT - Update existing record
    public function update(Request $request, Leads $lead)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'business_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:2048'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('attachment')) {
            if ($lead->file) {
                Storage::disk('public')->delete($lead->file);
            }
            $data['file'] = $request->file('attachment')->store('attachments', 'public');
        }

        $lead->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Lead updated successfully',
            'data' => $lead
        ]);
    }

    // DELETE - Delete record
    public function destroy(Leads $lead)
    {
        if ($lead->file) {
            Storage::disk('public')->delete($lead->file);
        }
        
        $lead->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lead deleted successfully'
        ]);
    }
}