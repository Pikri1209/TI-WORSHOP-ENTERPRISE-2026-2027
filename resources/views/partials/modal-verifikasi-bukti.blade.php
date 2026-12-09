<!-- SHARED MODAL VERIFIKASI BUKTI TRANSFER DP / PELUNASAN (PENJUAL & ADMIN) -->
<div class="modal fade" id="modalVerifikasiBukti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 py-3 px-4" style="background: #0b132b; color: #ffffff;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-fill-check text-info fs-5"></i>
                    <div>
                        <h6 class="fw-bold mb-0 text-white">Verifikasi Bukti Transfer &amp; Kirim Barang</h6>
                        <small class="text-white-50 font-monospace" id="verifModalInvoice">INV-XXXXX</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="bg-dark rounded-3 p-2 text-center d-flex align-items-center justify-content-center" style="min-height: 250px;">
                            <img id="verifModalImg" src="" alt="Foto Bukti Transfer" class="d-none" style="max-width: 100%; max-height: 330px; object-fit: contain; border-radius: 6px;">
                            <div id="verifModalNoImg" class="text-white-50 small p-3 d-none">
                                <i class="bi bi-image-alt fs-2 d-block mb-2"></i>
                                Pembeli belum mengunggah foto bukti transfer.
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 d-flex flex-column justify-content-between">
                        <div>
                            <div id="verifModalDoneBanner" class="alert alert-success small py-2 px-3 mb-2 d-none">
                                <i class="bi bi-patch-check-fill me-1"></i>
                                <span id="verifModalDoneText">Pembayaran sudah terverifikasi.</span>
                            </div>

                            <div class="p-3 rounded-3 bg-light border small mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Pembeli / Penerima:</span>
                                    <strong class="text-dark text-end" id="verifModalPembeli">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Metode Bayar:</span>
                                    <strong class="text-dark" id="verifModalMetode">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Nominal Wajib Transfer:</span>
                                    <strong class="text-primary font-monospace fs-6" id="verifModalNominal">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Bank Rekening Tujuan:</span>
                                    <span class="fw-semibold text-dark font-monospace" id="verifModalBank">-</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Waktu Unggah:</span>
                                    <span class="text-dark" id="verifModalWaktu">-</span>
                                </div>
                                <div class="pt-2 mt-2 border-top">
                                    <span class="text-muted d-block" style="font-size: 11px;">Catatan Pengirim / Pembeli:</span>
                                    <span class="text-dark fw-semibold" id="verifModalNote">-</span>
                                </div>
                                <div class="pt-2 mt-2 border-top">
                                    <span class="text-muted d-block" style="font-size: 11px;">Tujuan Pengiriman:</span>
                                    <span class="text-dark" id="verifModalAlamat" style="font-size: 11.5px;">-</span>
                                </div>
                            </div>
                        </div>

                        <div id="verifModalActionBox">
                            <form id="verifShipForm" method="POST" action="" class="d-grid gap-2">
                                @csrf
                                <input type="hidden" name="action" id="verifActionInput" value="verify_and_ship">

                                <button type="submit" class="btn btn-success fw-bold py-2" onclick="document.getElementById('verifActionInput').value='verify_and_ship'">
                                    <i class="bi bi-truck me-1"></i> Verifikasi &amp; Langsung Kirim Barang
                                </button>

                                <button type="submit" class="btn btn-outline-primary btn-sm fw-semibold" onclick="document.getElementById('verifActionInput').value='verify_only'">
                                    <i class="bi bi-check2-circle me-1"></i> Verifikasi Pembayaran Saja (Belum Dikirim)
                                </button>

                                <div class="border-top pt-2 mt-1">
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="catatan_pembayaran" id="verifRejectReason" class="form-control" placeholder="Alasan jika ditolak (misal: foto buram / nominal kurang)">
                                        <button type="submit" class="btn btn-outline-danger fw-semibold" onclick="document.getElementById('verifActionInput').value='reject_proof'">
                                            <i class="bi bi-x-circle me-1"></i> Tolak Bukti
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openVerifikasiBuktiModal(btn) {
        const proofUrl = btn.dataset.proofUrl || '';
        const verifiedText = btn.dataset.verifiedText || '';
        const actionUrl = btn.dataset.actionUrl || '';

        document.getElementById('verifModalInvoice').textContent = btn.dataset.invoice || '-';
        document.getElementById('verifModalPembeli').textContent = btn.dataset.pembeli || '-';
        document.getElementById('verifModalMetode').textContent = btn.dataset.metode || '-';
        document.getElementById('verifModalNominal').textContent = btn.dataset.nominal || '-';
        document.getElementById('verifModalBank').textContent = btn.dataset.bank || '-';
        document.getElementById('verifModalWaktu').textContent = btn.dataset.waktu || '-';
        document.getElementById('verifModalNote').textContent = btn.dataset.note || '-';
        document.getElementById('verifModalAlamat').textContent = btn.dataset.alamat || '-';

        const imgEl = document.getElementById('verifModalImg');
        const noImgEl = document.getElementById('verifModalNoImg');
        if (proofUrl) {
            imgEl.src = proofUrl;
            imgEl.classList.remove('d-none');
            noImgEl.classList.add('d-none');
        } else {
            imgEl.src = '';
            imgEl.classList.add('d-none');
            noImgEl.classList.remove('d-none');
        }

        const doneBanner = document.getElementById('verifModalDoneBanner');
        const doneText = document.getElementById('verifModalDoneText');
        if (verifiedText) {
            doneText.textContent = verifiedText;
            doneBanner.classList.remove('d-none');
        } else {
            doneBanner.classList.add('d-none');
        }

        document.getElementById('verifShipForm').action = actionUrl;
        document.getElementById('verifRejectReason').value = '';
        document.getElementById('verifActionInput').value = 'verify_and_ship';

        new bootstrap.Modal(document.getElementById('modalVerifikasiBukti')).show();
    }
</script>
