<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leads;
use Illuminate\Support\Facades\Storage;

class LeadController extends Controller
{
    public function create(){
        return view('landing');
    }

    public function index()
    {
        $leads = Leads::latest()->get();
        return view('dashboard', compact('leads'));
    }

    public function store(Request $request)
    {
      //  dd($request->all());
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

        Leads::create($data);

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    public function show(Leads $lead)
    {
        return view('show', compact('lead'));
    }

    public function edit(Leads $lead)
    {
        return view('edit', compact('lead'));
    }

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

        return redirect()->route('leads.index')->with('success', 'Lead updated successfully!');
    }

    public function destroy(Leads $lead)
    {
        if ($lead->file) {
            Storage::disk('public')->delete($lead->file);
        }
        
        $lead->delete();

        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully!');
    }
}
