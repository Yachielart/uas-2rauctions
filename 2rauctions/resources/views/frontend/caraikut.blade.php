
@extends('frontend.layouts.app')

@section('title', 'Tata Cara Mengikuti Lelang E-Auction')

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

.auction-card a {
    color: #0aad0a;
    font-weight: 700;
    text-decoration: underline;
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
/* BANK JOGJA */
/* ================================= */

.auction-arrow {
    text-align: center;
    color: #9ca3af;
    font-size: 30px;
    margin: 10px 0;
}

.bank-card {
    position: relative;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 30px 15px 15px;
    margin-top: 30px;
}

.bank-card .auction-number {
    top: -16px;
}

.bank-card .auction-icon {
    color: #0aad0a;
}

.bank-card h3 {
    margin-top: 10px;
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
            <h1>Tata Cara Mengikuti Lelang E-Auction</h1>
            <p>
                Panduan lengkap mengikuti lelang melalui portal Lelang.go.id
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
                    Peminat melakukan Sign In / Sign Up di
                    <br>
                    <a href="https://lelang.go.id" target="_blank" rel="noopener noreferrer">
                        Lelang.go.id
                    </a>
                </p>

            </div>


            <!-- LANGKAH 2 -->
            <div class="auction-card">

                <div class="auction-number">2</div>

                <div class="auction-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M21 2a7 7 0 0 0-11.9 5L2 14v5h5l7-7a7 7 0 0 0 7-10zm-5 6a2 2 0 1 1 0-4 2 2 0 0 1 0 4z"/>
                    </svg>
                </div>

                <h3>Kode Aktivasi</h3>

                <p>
                    Peserta mendapatkan kode
                    <br>
                    aktivasi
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

                <h3>Pilih Obyek</h3>

                <p>
                    Peserta memilih obyek agunan
                    <br>
                    lelang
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

                <h3>Setor Jaminan</h3>

                <p>
                    Setor uang jaminan lelang
                    <br>
                    sebesar 10%-50% dari nilai limit
                </p>

            </div>

        </div>


        <!-- ================================= -->
        <!-- LANGKAH 5 - 7 -->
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

                <!-- LANGKAH 6 - TIDAK MENANG -->
                <div class="result-card">

                    <div class="result-number red">6</div>

                    <div class="result-label">

                        <span class="result-status status-no">
                            TIDAK
                        </span>

                        <div class="result-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M3 21h18v-2H3v2zm2-4h14l-1-2H6l-1 2zm2-4h10V5H7v8zm-3-9h16V2H4v2zm7 0h2v9h-2V4z"/>
                            </svg>
                        </div>

                    </div>

                    <h3>KPKNL</h3>

                    <p>
                        Peserta datang ke KPKNL untuk mengambil uang jaminan
                        tanpa dikenakan potongan.
                    </p>

                </div>


                <!-- LANGKAH 6 - MENANG -->
                <div class="result-card">

                    <div class="result-number green">6</div>

                    <div class="result-label">

                        <span class="result-status status-yes">
                            IYA
                        </span>

                    </div>

                    <h3>Pelunasan</h3>

                    <p>
                        Pelunasan maksimal H+5 untuk mendapatkan risalah lelang.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
