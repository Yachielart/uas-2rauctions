@extends('frontend.layouts.app')

@section('title', 'Tata Cara Mengikuti Lelang - 2RAuctions')

@push('styles')
<style>

/* ================================= */
/* AUCTION GUIDE - FRESHCART THEME */
/* ================================= */

.auction-guide {
    padding: 40px 0 70px;
    background: #ffffff;
}

/* JUDUL */
.auction-title {
    text-align: center;
    margin-bottom: 45px;
}

.auction-title h1 {
    color: #1f2937;
    font-family: inherit;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
}

.auction-title p {
    color: #6b7280;
    font-size: 14px;
}

/* GRID LANGKAH */
.auction-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-bottom: 32px;
}

/* CARD */
.auction-card {
    position: relative;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 35px 20px 25px;
    text-align: center;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
    min-height: 175px;
    transition: all 0.3s ease;
}

.auction-card:hover {
    border-color: #0aad0a;
    box-shadow: 0 5px 18px rgba(10, 173, 10, 0.10);
    transform: translateY(-3px);
}

/* NOMOR LANGKAH */
.auction-number {
    position: absolute;
    top: -17px;
    left: 50%;
    transform: translateX(-50%);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #0aad0a;
    color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 17px;
    font-weight: 700;
    border: 3px solid #ffffff;
    box-shadow: 0 3px 8px rgba(10, 173, 10, 0.2);
}

/* IKON */
.auction-icon {
    color: #0aad0a;
    margin-bottom: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.auction-icon svg {
    width: 36px;
    height: 36px;
    fill: currentColor;
    stroke: currentColor;
}

/* TEKS CARD */
.auction-card h3 {
    font-size: 15px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 10px;
}

.auction-card p {
    font-size: 13px;
    color: #7c8798;
    line-height: 1.7;
    margin-bottom: 0;
}

/* ================================= */
/* HASIL LELANG */
/* ================================= */

.auction-result {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 35px 16px 25px;
    background: #ffffff;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.035);
}

.auction-result-title {
    text-align: center;
    margin-bottom: 32px;
}

.auction-result-title .auction-icon svg {
    width: 48px;
    height: 48px;
}

.auction-result-title h2 {
    font-size: 19px;
    font-weight: 700;
    color: #1f2937;
    margin-top: 10px;
}

/* GRID HASIL */
.auction-result-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

/* CARD HASIL */
.result-card {
    position: relative;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
    padding: 35px 20px 20px;
    text-align: center;
}

/* NOMOR HASIL */
.result-number {
    position: absolute;
    top: -17px;
    left: 50%;
    transform: translateX(-50%);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 17px;
    font-weight: 700;
    border: 3px solid white;
}

.result-number.red {
    background: #ef4444;
}

.result-number.green {
    background: #0aad0a;
}

/* STATUS */
.result-label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 15px;
}

.result-status {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.status-no {
    background: #fee2e2;
    color: #dc2626;
}

.status-yes {
    background: #dcfce7;
    color: #15803d;
}

/* IKON HASIL */
.result-icon {
    color: #64748b;
    display: flex;
    align-items: center;
}

.result-icon svg {
    width: 36px;
    height: 36px;
    fill: currentColor;
    stroke: currentColor;
}

.result-icon.green-icon {
    color: #0aad0a;
}

/* TEKS HASIL */
.result-card h3 {
    font-size: 15px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 10px;
}

.result-card p {
    font-size: 13px;
    color: #7c8798;
    line-height: 1.7;
}

/* ================================= */
/* RESPONSIVE */
/* ================================= */

@media (max-width: 991px) {
    .auction-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .auction-guide {
        padding: 30px 0 45px;
    }

    .auction-title h1 {
        font-size: 24px;
    }

    .auction-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .auction-result-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .auction-card {
        min-height: auto;
    }

    .auction-result {
        padding: 30px 12px 20px;
    }
}

</style>
@endpush


@section('content')

<!-- ================================= -->
<!-- JUDUL PANDUAN -->
<!-- ================================= -->

<section class="auction-guide">

    <div class="container">

        <div class="auction-title">
            <h1>Tata Cara Mengikuti Lelang</h1>
            <p>
                Panduan lengkap mengikuti lelang di platform 2RAuctions
            </p>
        </div>


        <!-- ================================= -->
        <!-- LANGKAH 1 - 4 -->
        <!-- ================================= -->

        <div class="auction-grid">

            <!-- LANGKAH 1 -->
            <div class="auction-card">

                <div class="auction-number">1</div>

                <div class="auction-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm0 3v13h10V5H7zm4 14h2v1h-2z"/>
                    </svg>
                </div>

                <h3>Sign In / Sign Up</h3>

                <p>
                    Masuk ke akun yang sudah ada atau
                    <br>
                    daftar akun baru di 2RAuctions
                </p>

            </div>


            <!-- LANGKAH 2 -->
            <div class="auction-card">

                <div class="auction-number">2</div>

                <div class="auction-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 1 3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 13.41-3.29-3.3 1.41-1.41L11 11.59l4.88-4.88 1.41 1.41L11 14.41z"/>
                    </svg>
                </div>

                <h3>Verifikasi Akun</h3>

                <p>
                    Lengkapi profil dan pastikan status
                    <br>
                    akun aktif sebelum menawar
                </p>

            </div>


            <!-- LANGKAH 3 -->
            <div class="auction-card">

                <div class="auction-number">3</div>

                <div class="auction-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 3 2 12h3v9h6v-6h2v6h6v-9h3L12 3z"/>
                    </svg>
                </div>

                <h3>Pilih Barang Lelang</h3>

                <p>
                    Pilih barang lelang aktif dan cek
                    <br>
                    detail harga serta batas waktu
                </p>

            </div>


            <!-- LANGKAH 4 -->
            <div class="auction-card">

                <div class="auction-number">4</div>

                <div class="auction-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M3 3h18v18H3z" opacity=".15"/>
                        <path d="M4 7h11V4l5 4-5 4V9H4v-2zm16 10H9v3l-5-4 5-4v3h11v2z"/>
                        <path d="M8 10h8v4H8z"/>
                    </svg>
                </div>

                <h3>Ajukan Bid</h3>

                <p>
                    Masukkan nominal bid minimal sesuai
                    <br>
                    ketentuan dan tunggu giliran bid
                </p>

            </div>

        </div>


        <!-- ================================= -->
        <!-- HASIL LELANG -->
        <!-- ================================= -->

        <div class="auction-result">

            <!-- MENANG LELANG -->
            <div class="auction-result-title">

                <div class="auction-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M2 5h3l4 4-3 3-4-4V5zm20 0h-3l-4 4 3 3 4-4V5zM7 13l3-3 4 4-3 3-4-4zm5-5 3-3 4 4-3 3-4-4zM2 19l5-5 3 3-5 5H2v-3zm20 0-5-5-3 3 5 5h3v-3z"/>
                    </svg>
                </div>

                <h2>Menang Lelang? (Deal !!!)</h2>

            </div>


            <div class="auction-result-grid">

                <!-- TIDAK MENANG -->
                <div class="result-card">

                    <div class="result-number red">5</div>

                    <div class="result-label">

                        <span class="result-status status-no">
                            TIDAK
                        </span>

                        <div class="result-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm3.54 12.12-1.41 1.41L12 13.41l-2.12 2.12-1.41-1.41L10.59 12 8.47 9.88l1.41-1.41L12 10.59l2.12-2.12 1.41 1.41L13.41 12z"/>
                            </svg>
                        </div>

                    </div>

                    <h3>Belum Berhasil</h3>

                    <p>
                        Jika penawaran kalah atau waktu lelang berakhir,
                        kamu bisa mengikuti lelang barang lainnya.
                    </p>

                </div>


                <!-- MENANG -->
                <div class="result-card">

                    <div class="result-number green">5</div>

                    <div class="result-label">

                        <span class="result-status status-yes">
                            IYA
                        </span>

                    </div>

                    <h3>Pembayaran &amp; Koordinasi</h3>

                    <p>
                        Selesaikan pembayaran di menu Won Auctions dan hubungi
                        penjual melalui fitur chat untuk proses transaksi.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection