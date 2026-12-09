<?php

namespace App\Support;

use App\Models\Transaksi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PaymentProofService
{
    /**
     * Simpan file foto bukti transfer ke storage privat dan reset status verifikasi lama.
     */
    public static function storeUploadedProof(UploadedFile $file, Transaksi $transaksi, ?string $note = null): void
    {
        $disk = Storage::disk('local');
        $oldPath = $transaksi->bukti_transfer;

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }

        $filename = 'trx_' . $transaksi->id . '_' . time() . '.' . $ext;
        $storedPath = $file->storeAs('bukti_transfer', $filename, 'local');

        $transaksi->update([
            'bukti_transfer'      => $storedPath,
            'bukti_uploaded_at'   => now(),
            'payment_verified_at' => null,
            'verified_by_role'    => null,
            'verified_by_name'    => null,
            'catatan_pembayaran'  => $note ? trim($note) : null,
        ]);

        if ($oldPath && $oldPath !== $storedPath && $disk->exists($oldPath)) {
            $disk->delete($oldPath);
        }
    }

    /**
     * Kirim gambar bukti transfer secara privat tanpa cache browser.
     */
    public static function servePrivateProof(Transaksi $transaksi)
    {
        $path = $transaksi->bukti_transfer;
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Foto bukti transfer tidak ditemukan.');
        }

        return response()->file(Storage::disk('local')->path($path), [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    /**
     * Verifikasi atau tolak bukti transfer oleh Admin / Penjual, dengan opsi langsung kirim barang.
     */
    public static function processVerification(
        Transaksi $transaksi,
        string $action,
        string $actorRole,
        string $actorName,
        ?string $reason = null
    ): string {
        $invoice = 'INV-2TAK-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT);
        $actorLabel = $actorRole === 'admin' ? 'Admin' : 'Penjual';

        if ($action === 'reject_proof') {
            $fallbackStatus = $transaksi->metode_pembayaran === 'cod_dp'
                ? 'menunggu_dp'
                : 'menunggu_pembayaran';

            if ($transaksi->bukti_transfer && Storage::disk('local')->exists($transaksi->bukti_transfer)) {
                Storage::disk('local')->delete($transaksi->bukti_transfer);
            }

            $cleanReason = trim((string) $reason);
            $note = $cleanReason !== ''
                ? $cleanReason
                : 'Bukti transfer kurang jelas atau nominal tidak sesuai. Silakan unggah ulang bukti transfer.';

            $transaksi->update([
                'bukti_transfer'      => null,
                'bukti_uploaded_at'   => null,
                'payment_verified_at' => null,
                'verified_by_role'    => null,
                'verified_by_name'    => null,
                'status_pembayaran'   => $fallbackStatus,
                'catatan_pembayaran'  => $note,
            ]);

            return "Bukti transfer untuk {$invoice} ditolak oleh {$actorLabel}. Pembeli diminta mengunggah ulang bukti yang valid.";
        }

        if ($action === 'verify_only') {
            $nextStatus = $transaksi->metode_pembayaran === 'cod_dp' ? 'dp_dibayar' : 'lunas';
            $transaksi->update([
                'payment_verified_at' => now(),
                'verified_by_role'    => $actorRole,
                'verified_by_name'    => $actorName,
                'status_pembayaran'   => $nextStatus,
                'catatan_pembayaran'  => null,
            ]);

            return "Pembayaran {$invoice} berhasil diverifikasi oleh {$actorLabel} ({$transaksi->status_label}).";
        }

        // Default: verify_and_ship -> verifikasi pembayaran sekaligus langsung ubah status menjadi dikirim
        $transaksi->update([
            'payment_verified_at' => now(),
            'verified_by_role'    => $actorRole,
            'verified_by_name'    => $actorName,
            'status_pembayaran'   => 'dikirim',
            'catatan_pembayaran'  => null,
        ]);

        return "Bukti transfer {$invoice} terverifikasi oleh {$actorLabel} dan barang langsung diproses dikirim (Sedang Dikirim)!";
    }
}
