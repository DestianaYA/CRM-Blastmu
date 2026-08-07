<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhatsappDevice;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Auth;

class WhatsappDeviceController extends Controller
{
    protected FonnteService $fonnte;

    public function __construct(FonnteService $fonnte)
    {
        $this->middleware('auth');
        $this->fonnte = $fonnte;
    }

    public function index()
    {
        $devices = WhatsappDevice::where('user_id', Auth::id())->get();
        return response()->json([
            'success' => true,
            'devices' => $devices
        ]);
    }

    public function store(Request $request)
    {
        // Limit 1 user to 1 WhatsApp device
        $deviceCount = WhatsappDevice::where('user_id', Auth::id())->count();
        if ($deviceCount >= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya dapat memiliki satu device WhatsApp.'
            ], 422);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'personal' => 'nullable|string|in:true,false',
            'group' => 'nullable|string|in:true,false',
            'autoread' => 'nullable|string|in:true,false',
        ]);

        $name = $request->name;
        $phone = $request->phone;
        $personal = $request->input('personal', 'false');
        $group = $request->input('group', 'false');
        $autoread = $request->input('autoread', 'false');

        // Call Fonnte Service to add the device
        $result = $this->fonnte->addDevice(
            $name,
            $phone,
            $personal,
            $group,
            $autoread
        );

        if (!isset($result['status']) || $result['status'] !== true || empty($result['token'])) {
            \Log::warning('Fonnte addDevice gagal', ['result' => $result]);
            return response()->json([
                'success' => false,
                'message' => $result['reason'] ?? 'Gagal menambahkan device ke Fonnte.'
            ], 422);
        }
        
        $deviceToken = $result['token'];

        // Check if there are other devices
        $hasDevices = WhatsappDevice::where('user_id', Auth::id())->exists();

        $device = WhatsappDevice::create([
            'user_id' => Auth::id(),
            'name' => $name,
            'phone' => $phone,
            'device_token' => $deviceToken,
            'status' => 'waiting_scan',
            'is_active' => !$hasDevices, // true if it is the first device
        ]);

        return response()->json([
            'success' => true,
            'device' => $device,
            'message' => 'Device successfully added to Fonnte.'
        ]);
    }

    public function getQr($id)
    {
        $device = WhatsappDevice::where('user_id', Auth::id())->findOrFail($id);
    
        if (!$device->device_token) {
            return response()->json(['success' => false, 'message' => 'Device token is missing.'], 422);
        }
    
        // ✅ Cek status dulu
        $statusResult = $this->fonnte->checkStatus($device->device_token);
    
        if (isset($statusResult['device_status']) && $statusResult['device_status'] === 'connect') {
            $device->update(['status' => 'connected']);
            return response()->json([
                'success' => false,
                'message' => 'Device sudah terhubung, tidak perlu scan QR lagi.',
                'already_connected' => true,
            ]);
        }
    
        // Baru minta QR kalau belum connect
        $result = $this->fonnte->getQr($device->device_token, $device->phone);
        \Log::info('Fonnte getQr raw response', ['result' => $result]);

        if (isset($result['status']) && $result['status'] === true) {
            $device->update(['status' => 'waiting_scan']);
            $base64 = $result['url'] ?? null;
            if ($base64 && !str_starts_with($base64, 'data:image')) {
                $base64 = 'data:image/png;base64,' . $base64;
            }
            return response()->json(['success' => true, 'qr' => $base64]);
        }
    
        return response()->json([
            'success' => false,
            'message' => $result['reason'] ?? 'Gagal mengambil QR Code.'
        ], 422);
    }

    public function setActive($id)
    {
        $userId = Auth::id();

        // Deactivate all devices for the user
        WhatsappDevice::where('user_id', $userId)->update(['is_active' => false]);

        // Activate the specified device
        $device = WhatsappDevice::where('user_id', $userId)->findOrFail($id);
        $device->update(['is_active' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Device set as active.'
        ]);
    }

    public function disconnect($id)
    {
        $device = WhatsappDevice::where('user_id', Auth::id())->findOrFail($id);

        // Call Fonnte API to disconnect device if token is present
        if ($device->device_token) {
            $this->fonnte->disconnectDevice($device->device_token);
        }

        $device->update(['status' => 'disconnected']);

        return response()->json([
            'success' => true,
            'message' => 'Device disconnected successfully.'
        ]);
    }

    public function destroy($id)
    {
        $userId = Auth::id();

        $device = WhatsappDevice::where('user_id', $userId)->findOrFail($id);

        $wasActive = $device->is_active;

        // FIX #2: Panggil Fonnte best-effort — jangan blok hapus meski Fonnte gagal
        if ($device->device_token) {
            try {
                $this->fonnte->deleteDevice($device->device_token);
            } catch (\Exception $e) {
                \Log::warning('Fonnte deleteDevice failed for device ' . $id . ': ' . $e->getMessage());
            }
        }

        // Hapus dari DB regardless hasil Fonnte
        $device->delete();

        // Aktifkan device berikutnya jika yang dihapus adalah device aktif
        if ($wasActive) {
            $nextDevice = WhatsappDevice::where('user_id', $userId)->first();
            if ($nextDevice) {
                $nextDevice->update(['is_active' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Device berhasil dihapus.'
        ]);
    }

    public function checkStatus($id)
{
    $device = WhatsappDevice::where('user_id', Auth::id())->findOrFail($id);
    $result = $this->fonnte->checkStatus($device->device_token);

    \Log::info('Fonnte checkStatus raw response', ['result' => $result]);

    // ✅ FIX: cek 'status' dan 'device_status' saja, JANGAN cek 'token' (tidak ada di response /device)
    if (!isset($result['status']) || $result['status'] !== true || !isset($result['device_status'])) {
        return response()->json([
            'success' => true,            // tetap true, supaya JS tidak nganggap fatal error
            'status' => $device->status,  // pakai status lama dari DB
            'note' => 'fonnte_check_failed',
        ]);
    }

    $status = $result['device_status'] === 'connect' ? 'connected' : 'disconnected';
    $device->update(['status' => $status]);

    return response()->json([
        'success' => true,
        'status' => $device->status,
    ]);
}
    public function simulateConnected($id)
    {
        $device = WhatsappDevice::where('user_id', Auth::id())->findOrFail($id);
        $device->update(['status' => 'connected']);

        return response()->json([
            'success' => true,
            'device' => $device
        ]);
    }
}
