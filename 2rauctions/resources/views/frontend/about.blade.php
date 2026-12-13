
@extends('frontend.layouts.app')

@section('title', 'Tentang Kami - E-Auction')

@push('styles')
<style>
    /* ABOUT HERO */
    .about-hero {
        background: #e8f5ec;
        border-radius: 12px;
        padding: 65px 55px;
        margin-top: 35px;
    }

    .about-label {
        display: inline-block;
        background: #d1f4d1;
        color: #0aad0a;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .about-hero h1 {
        font-size: 42px;
        font-weight: 700;
        line-height: 1.2;
        color: #1f2937;
        margin-bottom: 20px;
    }

    .about-hero p {
        color: #6b7280;
        font-size: 16px;
        line-height: 1.8;
        max-width: 550px;
    }

    .about-hero img {
        width: 100%;
        max-width: 430px;
        margin: auto;
    }

    /* ABOUT CONTENT */
    .about-section {
        padding: 65px 0;
    }

    .about-heading {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 15px;
    }

    .about-description {
        color: #6b7280;
        font-size: 15px;
        line-height: 1.9;
    }

    /* FEATURE CARD */
    .about-card {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 28px 22px;
        height: 100%;
        transition: all 0.3s ease;
        background: #ffffff;
    }

    .about-card:hover {
        border-color: #0aad0a;
        transform: translateY(-4px);
        box-shadow: 0 5px 18px rgba(10, 173, 10, 0.08);
    }

    .about-card-icon {
        width: 55px;
        height: 55px;
        border-radius: 12px;
        background: #e8f5ec;
        color: #0aad0a;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }

    .about-card-icon svg {
        width: 28px;
        height: 28px;
    }

    .about-card h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 10px;
    }

    .about-card p {
        font-size: 14px;
        line-height: 1.8;
        color: #7c8798;
        margin-bottom: 0;
    }

    /* VISION MISSION */
    .about-highlight {
        background: #f9fafb;
        border-radius: 12px;
        padding: 35px;
        height: 100%;
    }

    .about-highlight h3 {
        font-size: 20px;
        font-weight: 700;
        color: #0aad0a;
        margin-bottom: 15px;
    }

    .about-highlight p,
    .about-highlight li {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.9;
    }

    .about-highlight ul {
        padding-left: 20px;
        list-style: disc;
    }

    /* CTA */
    .about-cta {
        background: #0aad0a;
        border-radius: 12px;
        padding: 45px 25px;
        text-align: center;
        margin-bottom: 65px;
    }

    .about-cta h2 {
        color: #ffffff;
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .about-cta p {
        color: #e8ffe8;
        font-size: 14px;
        margin-bottom: 22px;
    }

    .about-cta a {
        display: inline-block;
        background: #ffffff;
        color: #0aad0a;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
    }

    .about-cta a:hover {
        background: #f3f4f6;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .about-hero {
            padding: 35px 25px;
        }

        .about-hero h1 {
            font-size: 30px;
        }

        .about-section {
            padding: 40px 0;
        }

        .about-heading {
            font-size: 24px;
        }

        .about-cta h2 {
            font-size: 22px;
        }
    }
</style>
@endpush

@section('content')

    <!-- ================================= -->
    <!-- HERO ABOUT -->
    <!-- ================================= -->

    <section>
        <div class="container">

            <div class="about-hero">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">

                    <div>

                        <span class="about-label">
                            Mengenal E-Auction
                        </span>

                        <h1>
                            Solusi Lelang Digital yang Mudah dan Transparan
                        </h1>

                        <p>
                            E-Auction merupakan platform yang dirancang untuk
                            memudahkan masyarakat dalam mencari informasi,
                            mengikuti, dan berpartisipasi dalam kegiatan lelang
                            secara online.
                        </p>

                    </div>

                    <div class="flex justify-center">

                        <img
                            src="{{ asset('frontend/assets/images/about/about-illustration.png') }}"
                            alt="Ilustrasi E-Auction"
                            onerror="this.style.display='none'"
                        >

                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- ================================= -->
    <!-- TENTANG KAMI -->
    <!-- ================================= -->

    <section class="about-section">

        <div class="container">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

                <div>

                    <span class="text-green-600 font-semibold text-sm">
                        TENTANG KAMI
                    </span>

                    <h2 class="about-heading mt-3">
                        Mengenal Lebih Dekat Platform Kami
                    </h2>

                    <p class="about-description">
                        E-Auction hadir sebagai sarana informasi dan
                        partisipasi lelang berbasis digital. Melalui platform
                        ini, pengguna dapat memperoleh informasi mengenai
                        objek lelang, memahami prosedur pendaftaran, serta
                        mengetahui tahapan yang perlu dilakukan untuk
                        mengikuti proses lelang.
                    </p>

                    <p class="about-description mt-4">
                        Kami ingin menghadirkan pengalaman penggunaan
                        platform yang sederhana, mudah dipahami, dan dapat
                        diakses oleh berbagai kalangan masyarakat.
                    </p>

                </div>

                <div class="grid grid-cols-2 gap-4">

                    <div class="about-card">
                        <div class="about-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4z" />
                            </svg>
                        </div>

                        <h3>Kepercayaan</h3>

                        <p>
                            Mengutamakan informasi yang jelas dan mudah
                            dipahami oleh pengguna.
                        </p>
                    </div>

                    <div class="about-card">
                        <div class="about-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <h3>Kemudahan</h3>

                        <p>
                            Membantu pengguna memahami proses lelang
                            secara lebih praktis.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ================================= -->
    <!-- LAYANAN KAMI -->
    <!-- ================================= -->

    <section class="pb-12">

        <div class="container">

            <div class="text-center mb-10">

                <span class="text-green-600 font-semibold text-sm">
                    LAYANAN KAMI
                </span>

                <h2 class="about-heading mt-2">
                    Apa yang Bisa Anda Temukan?
                </h2>

                <p class="about-description">
                    Berbagai informasi untuk membantu Anda mengenal
                    dan mengikuti proses lelang.
                </p>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <!-- CARD 1 -->
                <div class="about-card">

                    <div class="about-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>

                    <h3>Informasi Objek Lelang</h3>

                    <p>
                        Menyediakan informasi mengenai objek lelang
                        sehingga pengguna dapat mengetahui objek
                        yang tersedia.
                    </p>

                </div>

                <!-- CARD 2 -->
                <div class="about-card">

                    <div class="about-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <h3>Panduan Lelang</h3>

                    <p>
                        Memberikan panduan tahapan mengikuti lelang,
                        mulai dari pendaftaran hingga proses
                        penyelesaian lelang.
                    </p>

                </div>

                <!-- CARD 3 -->
                <div class="about-card">

                    <div class="about-card-icon">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M17 8h2a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8a2 2 0 012-2h2m10 0V6a5 5 0 00-10 0v2m10 0H7" />
                        </svg>
                    </div>

                    <h3>Informasi Layanan</h3>

                    <p>
                        Membantu pengguna memperoleh informasi
                        mengenai layanan dan hal-hal yang perlu
                        dipersiapkan sebelum mengikuti lelang.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- ================================= -->
    <!-- VISI DAN MISI -->
    <!-- ================================= -->

    <section class="pb-12">

        <div class="container">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <!-- VISI -->
                <div class="about-highlight">

                    <h3>Visi Kami</h3>

                    <p>
                        Menjadi platform informasi lelang digital
                        yang mudah diakses, informatif, dan membantu
                        masyarakat memahami proses lelang dengan baik.
                    </p>

                </div>

                <!-- MISI -->
                <div class="about-highlight">

                    <h3>Misi Kami</h3>

                    <ul>
                        <li>Menyediakan informasi lelang yang mudah dipahami.</li>
                        <li>Membantu pengguna memahami tahapan lelang.</li>
                        <li>Menghadirkan tampilan platform yang sederhana.</li>
                        <li>Meningkatkan kemudahan akses informasi digital.</li>
                    </ul>

                </div>

            </div>

        </div>

    </section>


    <!-- ================================= -->
    <!-- CALL TO ACTION -->
    <!-- ================================= -->

    <section>

        <div class="container">

            <div class="about-cta">

                <h2>Siap Mengenal Proses Lelang?</h2>

                <p>
                    Pelajari tahapan dan persiapan yang diperlukan
                    sebelum mengikuti kegiatan lelang.
                </p>

                <a href="{{ url('/caraikut') }}">
                    Lihat Panduan Lelang
                </a>

            </div>

        </div>

    </section>

@endsection
