<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Affiche l'historique des paiements
     */
    public function index()
    {
        // On récupère les paiements triés par date
        $payments = Payment::latest()->paginate(10);
        
        // IMPORTANT : Le dossier doit être 'resources/views/payments/index.blade.php'
        return view('payments.index', compact('payments'));
    }

    /**
     * Initialise le paiement Mobile Money
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:9',
            'amount' => 'required|numeric|min:100',
        ]);

        $orderRef = 'GM-' . strtoupper(Str::random(8));
        $apiKey = env('CAMPAY_API_KEY');

        // Création de l'enregistrement initial
        $payment = Payment::create([
            'order_reference' => $orderRef,
            'amount' => $request->amount,
            'phone_number' => $request->phone,
            'status' => 'PENDING',
        ]);

        // --- MODE SIMULATION (Si .env n'est pas rempli) ---
        if (empty($apiKey)) {
            $payment->update([
                'status' => 'SUCCESSFUL',
                'transaction_id' => 'SIM-' . time(),
                'api_response' => 'Simulation activée'
            ]);

            return back()->with('success', '💸 [SIMU] Paiement de ' . $request->amount . ' FCFA réussi !');
        }

        // --- MODE RÉEL (API Campay) ---
        try {
            $response = Http::withToken(env('CAMPAY_API_TOKEN'))
                ->post('https://www.campay.net/api/collect/', [
                    'amount' => $request->amount,
                    'currency' => 'XAF',
                    'from' => '237' . $request->phone,
                    'description' => 'Commande Green Market',
                    'external_reference' => $orderRef,
                ]);

            if ($response->successful()) {
                $payment->update(['transaction_id' => $response->json()['reference']]);
                return back()->with('success', 'Vérifiez votre téléphone pour confirmer le retrait.');
            }
        } catch (\Exception $e) {
            Log::error("Erreur Paiement : " . $e->getMessage());
            return back()->with('error', 'Erreur de communication avec l\'opérateur.');
        }

        return back()->with('error', 'Le service de paiement a rejeté la demande.');
    }

    /**
     * Webhook/Callback : L'opérateur nous parle ici
     */
    public function callback(Request $request)
    {
        // On cherche le paiement via la référence externe
        $payment = Payment::where('order_reference', $request->external_reference)->first();

        if ($payment) {
            // Mise à jour automatique selon le retour de l'API
            $status = ($request->status == 'SUCCESSFUL') ? 'SUCCESSFUL' : 'FAILED';
            
            $payment->update([
                'status' => $status,
                'api_response' => json_encode($request->all())
            ]);
            
            Log::info("Paiement mis à jour via Callback : " . $payment->order_reference);
        }
        
        return response()->json(['status' => 'ok']);
    }

    /**
     * Vérifier manuellement le statut (Bouton Sync)
     */
    public function checkStatus($id)
    {
        $payment = Payment::findOrFail($id);
        
        if (empty(env('CAMPAY_API_KEY'))) {
            $payment->update(['status' => 'SUCCESSFUL']);
            return back()->with('success', 'Statut forcé sur SUCCESSFUL (Mode Démo).');
        }

        try {
            $response = Http::withToken(env('CAMPAY_API_TOKEN'))
                ->get('https://www.campay.net/api/transaction/' . $payment->transaction_id . '/');

            if ($response->successful()) {
                $newStatus = $response->json()['status']; 
                $payment->update(['status' => $newStatus]);
                return back()->with('success', 'Statut mis à jour : ' . $newStatus);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Impossible de vérifier le statut.');
        }

        return back()->with('error', 'Aucun changement détecté.');
    }

    /**
     * Annuler/Rembourser
     */
    public function refund($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status' => 'FAILED',
            'api_response' => 'Annulation manuelle par l\'admin'
        ]);

        return back()->with('success', 'La transaction a été annulée.');
    }
}