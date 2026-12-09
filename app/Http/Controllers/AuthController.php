<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CekRole;
use App\Models\Toko;
use App\Models\User;
use App\Support\KtpVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        $isLocalOwner = CekRole::canAccessInternalRoles($request);
        $activeUser = Auth::user();

        // Jika session admin/supplier terbawa saat akses dari luar localhost, paksa logout
        if ($activeUser && ! $isLocalOwner && ! in_array($activeUser->role_aktor, ['pembeli', 'penjual'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $activeUser = null;
        }

        return view('login', compact('isLocalOwner', 'activeUser'));
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::once($cred)) {
            $user = Auth::user();
            if (! CekRole::canAccessInternalRoles($request) && ! in_array($user->role_aktor, ['pembeli', 'penjual'], true)) {
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akses dari perangkat lain hanya diperbolehkan untuk akun Pembeli dan Penjual.'])
                    ->onlyInput('email');
            }

            $remember = $request->boolean('remember');
            if (! $remember && $user->remember_token) {
                $user->setRememberToken(null);
                $user->save();
            }

            Auth::login($user, $remember);
            $request->session()->regenerate();
            return redirect('/' . $user->role_aktor);
        }

        return redirect()->route('login')
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $rules = [
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'password'   => 'required|string|min:6|confirmed',
            'role_aktor' => 'required|in:pembeli,penjual',
            'nama_toko'  => 'required_if:role_aktor,penjual|nullable|string|max:255',
        ];

        if ($request->input('role_aktor') === 'penjual') {
            $rules['foto_wajah'] = 'required|string';
            $rules['foto_ktp'] = 'required|string';
        }

        $v = $request->validate($rules, [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Email ini sudah terdaftar. Silakan gunakan email lain atau langsung login.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi tidak cocok.',
            'role_aktor.in'         => 'Peran pendaftaran hanya tersedia untuk Pembeli atau Penjual.',
            'nama_toko.required_if' => 'Nama Toko / Bengkel wajib diisi jika mendaftar sebagai Penjual.',
            'foto_wajah.required'   => 'Foto wajah wajib diambil sebelum mendaftar sebagai Penjual.',
            'foto_ktp.required'     => 'Foto KTP asli wajib diambil atau diunggah sebelum mendaftar sebagai Penjual.',
        ]);

        // Decode & validasi foto wajah + KTP asli sebelum transaksi database
        $wajahImg = null;
        $ktpImg = null;
        $ktpCheck = null;
        if ($v['role_aktor'] === 'penjual') {
            $wajahImg = $this->decodeBase64Image($v['foto_wajah'] ?? '', 'foto wajah');
            if (isset($wajahImg['error'])) {
                return back()->withErrors(['foto_wajah' => $wajahImg['error']])->withInput();
            }

            $ktpImg = $this->decodeBase64Image($v['foto_ktp'] ?? '', 'foto KTP');
            if (isset($ktpImg['error'])) {
                return back()->withErrors(['foto_ktp' => $ktpImg['error']])->withInput();
            }

            $ktpCheck = KtpVerifier::verify($ktpImg['bytes']);
            if (! $ktpCheck['valid']) {
                return back()->withErrors(['foto_ktp' => $ktpCheck['reason']])->withInput();
            }
        }

        $savedWajahPath = null;
        $savedKtpPath = null;
        try {
            $user = DB::transaction(function () use ($v, $wajahImg, $ktpImg, $ktpCheck, &$savedWajahPath, &$savedKtpPath) {
                $created = User::create([
                    'name'       => $v['name'],
                    'email'      => $v['email'],
                    'password'   => $v['password'],
                    'role_aktor' => $v['role_aktor'],
                ]);

                if ($v['role_aktor'] === 'penjual' && $wajahImg && $ktpImg) {
                    $savedWajahPath = 'wajah_penjual/penjual_' . $created->id . '.' . $wajahImg['ext'];
                    Storage::disk('local')->put($savedWajahPath, $wajahImg['bytes']);

                    $savedKtpPath = 'ktp_penjual/penjual_' . $created->id . '.' . $ktpImg['ext'];
                    Storage::disk('local')->put($savedKtpPath, $ktpImg['bytes']);

                    Toko::create([
                        'user_id'      => $created->id,
                        'nama_toko'    => trim((string) $v['nama_toko']),
                        'foto_wajah'   => $savedWajahPath,
                        'foto_ktp'     => $savedKtpPath,
                        'ktp_status'   => 'asli_terverifikasi',
                        'ktp_metadata' => $ktpCheck['metrics'] ?? null,
                        'status_verif' => true,
                    ]);
                }

                return $created;
            });
        } catch (\Throwable $e) {
            foreach ([$savedWajahPath, $savedKtpPath] as $orphanPath) {
                if ($orphanPath && Storage::disk('local')->exists($orphanPath)) {
                    Storage::disk('local')->delete($orphanPath);
                }
            }
            throw $e;
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/' . $user->role_aktor);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    /**
     * Decode dan validasi string gambar base64 (maks 5 MB, JPG/PNG/WEBP).
     *
     * @return array{bytes?:string, ext?:string, error?:string}
     */
    private function decodeBase64Image(string $rawBase64, string $label): array
    {
        $base64 = trim($rawBase64);
        if (str_contains($base64, ',')) {
            $base64 = explode(',', $base64, 2)[1];
        }

        $imageData = base64_decode($base64, true);
        if ($imageData === false || $imageData === '' || strlen($imageData) > 5 * 1024 * 1024) {
            return ['error' => "Format atau ukuran {$label} tidak valid (maksimal 5 MB)."];
        }

        $imgInfo = @getimagesizefromstring($imageData);
        if ($imgInfo === false || empty($imgInfo[0]) || empty($imgInfo[1])) {
            return ['error' => "File {$label} bukan gambar yang valid. Silakan ambil ulang foto."];
        }

        $mimeMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        $mime = $imgInfo['mime'] ?? '';
        if (! isset($mimeMap[$mime])) {
            return ['error' => ucfirst($label) . ' harus berformat JPG, PNG, atau WEBP.'];
        }

        return [
            'bytes' => $imageData,
            'ext'   => $mimeMap[$mime],
        ];
    }
}
