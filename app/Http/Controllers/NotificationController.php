<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = DB::table('notifications')->latest()->get();
        $customerCount = Customer::count();
        return view('notifications.index', compact('notifications', 'customerCount'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'message' => 'required|string',
            'type' => 'required'
        ]);

        // Ici, on simule l'envoi à tous les clients
        $customerCount = Customer::count();

        DB::table('notifications')->insert([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'recipients_count' => $customerCount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('notifications.index')->with('success', "Campagne envoyée avec succès à {$customerCount} clients !");
    }
}