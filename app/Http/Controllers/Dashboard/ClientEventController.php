<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Domains\Admin\Services\ClientMutationService;
use App\Models\Client;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * Handles client event workflows (OTP, STC, Nafaz).
 *
 * Split from ClientController to keep each controller under 150 lines.
 */
class ClientEventController extends Controller
{
    public function __construct(private ClientMutationService $clientService) {}

    /**
     * Display the event form for a client (based on their endpoint step).
     */
    public function event(Client $client)
    {
        $client->load('mobile_company:id,name');
        $view = $this->clientService->resolveEventView($client);

        return $view
            ? view($view, compact('client'))
            : redirect()->route('clients.activeClients');
    }

    /**
     * Process the event form submission.
     */
    public function doEvent(Request $request, Client $client)
    {
        $inputs = $request->only([
            'is_stc',
            'otp_number',
            'second_otp',
            'confirmed',
            'nafed_otp',
            'in_active',
        ]);

        $this->clientService->processEndpointEvent($client, $inputs);

        Alert::success(' تم الارسال', 'تم الحفظ بنجاح');
        return redirect()->route('clients.activeClients');
    }

    /**
     * Reject a visa/card number.
     */
    public function confirmVisaNumber(Request $request)
    {
        $this->clientService->rejectVisa($request->id);
        Alert::success(' تم الارسال', 'تم الحفظ بنجاح');
        return redirect()->route('clients.activeClients');
    }
}
