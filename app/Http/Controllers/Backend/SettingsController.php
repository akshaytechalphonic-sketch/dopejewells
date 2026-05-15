<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\SocialLogin;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    protected $settings;

    public function __construct(SettingsService $settings)
    {
        $this->settings = $settings;
    }

    /**
     * Display settings tabs
     */
    public function index()
    {
        $paymentGateways = PaymentGateway::all();
        $socialLogins = SocialLogin::all();

        return view('backend.settings.index', compact('paymentGateways', 'socialLogins'));
    }

    /**
     * Update general settings
     */
    public function update(Request $request)
    {
        $group = $request->get('group', 'general');
        $inputs = $request->except(['_token', 'group']);

        foreach ($inputs as $key => $value) {
            // Handle file uploads (logos, favicon)
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $path = $file->store('settings', 'public');
                $value = Storage::url($path);
            }

            $oldValue = get_setting($key);

            if ($oldValue != $value) {
                $this->settings->set($key, $value, $group);

                // Audit log
                AuditLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'update_setting',
                    'model_type' => 'Setting',
                    'model_id' => $key,
                    'changes' => ['old' => $oldValue, 'new' => $value],
                    'ip_address' => $request->ip()
                ]);
            }
        }

        return back()->with('success', ucfirst($group) . ' settings updated successfully.');
    }

    /**
     * Update payment gateway settings
     */
    public function updatePaymentGateway(Request $request, $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        $data = $request->only(['is_enabled', 'mode', 'is_default', 'transaction_fee', 'currency']);
        $credentials = $request->get('credentials', []);

        $gateway->fill($data);
        $gateway->credentials = $credentials;
        $gateway->save();

        // Ensure only one default gateway
        if ($gateway->is_default) {
            PaymentGateway::where('id', '!=', $gateway->id)->update(['is_default' => false]);
        }

        return back()->with('success', $gateway->name . ' configuration updated.');
    }

    /**
     * Update social login settings
     */
    public function updateSocialLogin(Request $request, $id)
    {
        $social = SocialLogin::findOrFail($id);
        $social->update($request->only(['is_enabled', 'client_id', 'client_secret', 'role_after_login']));

        return back()->with('success', $social->provider . ' configuration updated.');
    }

    /**
     * Clear system cache
     */
    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        $this->settings->forgetCache();

        return back()->with('success', 'System cache cleared successfully.');
    }
      public function toggleMaintenance()
    {
        if (app()->isDownForMaintenance()) {
            Artisan::call('up');
            return back()->with('success', 'Application is now LIVE.');
        } else {
            // Put app in maintenance mode
            // We use --render to specify a view if needed, but default is fine
            Artisan::call('down');
            return back()->with('warning', 'Application is now in MAINTENANCE mode.');
        }
    }
}
