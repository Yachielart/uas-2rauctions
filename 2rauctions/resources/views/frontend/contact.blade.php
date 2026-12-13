
@extends('frontend.layouts.app')

@section('title', 'Hubungi Admin - E-Auction')

@push('styles')
<style>
    .contact-header {
        background: #e8f5ec;
        border-radius: 12px;
        padding: 45px 35px;
        margin-top: 35px;
    }

    .contact-header h1 {
        font-size: 36px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 12px;
    }

    .contact-header p {
        color: #6b7280;
        font-size: 15px;
        line-height: 1.8;
    }

    .contact-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 30px;
        height: 100%;
    }

    .contact-title {
        font-size: 22px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .contact-subtitle {
        color: #7c8798;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .contact-form label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .contact-form input,
    .contact-form select,
    .contact-form textarea {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 11px 13px;
        font-size: 14px;
        color: #374151;
        outline: none;
        background: #ffffff;
    }

    .contact-form input:focus,
    .contact-form select:focus,
    .contact-form textarea:focus {
        border-color: #0aad0a;
        box-shadow: 0 0 0 3px rgba(10, 173, 10, 0.12);
    }

    .contact-form textarea {
        resize: vertical;
        min-height: 150px;
    }

    .contact-form .form-group {
        margin-bottom: 20px;
    }

    .contact-info-item {
        display: flex;
        gap: 15px;
        align-items: flex-start;
        padding: 18px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .contact-info-item:last-child {
        border-bottom: none;
    }

    .contact-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 10px;
        background: #e8f5ec;
        color: #0aad0a;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .contact-icon svg {
        width: 22px;
        height: 22px;
    }

    .contact-info-item h3 {
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 5px;
    }

    .contact-info-item p {
        font-size: 13px;
        color: #7c8798;
        margin-bottom: 0;
        line-height: 1.7;
    }

    .contact-submit {
        width: 100%;
        justify-content: center;
    }

    .contact-note {
        background: #f9fafb;
        border-radius: 8px;
        padding: 14px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.7;
        margin-top: 20px;
    }

    @media (max-width: 767px) {
        .contact-header {
            padding: 30px 22px;
        }

        .contact-header h1 {
            font-size: 27px;
        }

        .contact-card {
            padding: 22px;
        }
    }
</style>
@endpush

@section('content')

    <!-- HEADER -->
    <section>
        <div class="container">

            <div class="contact-header">

                <span class="inline-block bg-white text-green-600 text-sm font-semibold px-4 py-2 rounded-lg mb-4">
                    Pusat Bantuan E-Auction
                </span>

                <h1>
                    Hubungi Admin
                </h1>

                <p>
                    Memiliki pertanyaan, kendala, atau membutuhkan bantuan?
                    Kirimkan pesan kepada admin kami melalui formulir berikut.
                    Kami akan berusaha membantu menyelesaikan kebutuhan Anda.
                </p>

            </div>

        </div>
    </section>


    <!-- CONTACT FORM -->
    <section class="py-12">

        <div class="container">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- FORM KIRIM PESAN -->
                <div class="lg:col-span-2">

                    <div class="contact-card">

                        <h2 class="contact-title">
                            Kirim Pesan
                        </h2>

                        <p class="contact-subtitle">
                            Lengkapi formulir di bawah ini untuk mengirimkan
                            pesan kepada admin.
                        </p>

                        <form id="contactForm" class="contact-form">

                            <!-- Nama -->
                            <div class="form-group">

                                <label for="contactName">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    id="contactName"
                                    name="name"
                                    placeholder="Masukkan nama lengkap"
                                    required>

                            </div>


                            <!-- Email -->
                            <div class="form-group">

                                <label for="contactEmail">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="contactEmail"
                                    name="email"
                                    placeholder="contoh@email.com"
                                    required>

                            </div>


                            <!-- Kategori -->
                            <div class="form-group">

                                <label for="contactCategory">
                                    Kategori Pesan
                                </label>

                                <select
                                    id="contactCategory"
                                    name="category"
                                    required>

                                    <option value="">
                                        Pilih kategori pesan
                                    </option>

                                    <option value="Pertanyaan">
                                        Pertanyaan
                                    </option>

                                    <option value="Kendala Akun">
                                        Kendala Akun
                                    </option>

                                    <option value="Informasi Lelang">
                                        Informasi Lelang
                                    </option>

                                    <option value="Pembayaran">
                                        Pembayaran dan Jaminan
                                    </option>

                                    <option value="Pengaduan">
                                        Pengaduan
                                    </option>

                                    <option value="Lainnya">
                                        Lainnya
                                    </option>

                                </select>

                            </div>


                            <!-- Subjek -->
                            <div class="form-group">

                                <label for="contactSubject">
                                    Subjek Pesan
                                </label>

                                <input
                                    type="text"
                                    id="contactSubject"
                                    name="subject"
                                    placeholder="Masukkan subjek pesan"
                                    required>

                            </div>


                            <!-- Isi Pesan -->
                            <div class="form-group">

                                <label for="contactMessage">
                                    Isi Pesan
                                </label>

                                <textarea
                                    id="contactMessage"
                                    name="message"
                                    placeholder="Tuliskan pesan atau pertanyaan Anda di sini..."
                                    required></textarea>

                            </div>


                            <!-- Tombol Kirim -->
                            <button
                                type="submit"
                                class="btn contact-submit inline-flex items-center gap-x-2 bg-green-600 text-white border-green-600 hover:bg-green-700 hover:border-green-700 focus:outline-none focus:ring-4 focus:ring-green-300">

                                <span>Kirim Pesan</span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="18" height="18"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <path d="M22 2L11 13"></path>
                                    <path d="M22 2L15 22L11 13L2 9L22 2"></path>

                                </svg>

                            </button>

                            <div id="contactMessageStatus"
                                class="mt-4 text-sm"
                                role="status"
                                aria-live="polite">
                            </div>

                        </form>

                    </div>

                </div>


                <!-- INFORMASI ADMIN -->
                <div>

                    <div class="contact-card">

                        <h2 class="contact-title">
                            Informasi Kontak
                        </h2>

                        <p class="contact-subtitle">
                            Informasi untuk menghubungi pengelola platform.
                        </p>


                        <!-- Email -->
                        <div class="contact-info-item">

                            <div class="contact-icon">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />

                                </svg>

                            </div>

                            <div>
                                <h3>Email Admin</h3>
                                <p>admin@eauction.com</p>
                            </div>

                        </div>


                        <!-- Layanan -->
                        <div class="contact-info-item">

                            <div class="contact-icon">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />

                                </svg>

                            </div>

                            <div>
                                <h3>Jam Layanan</h3>
                                <p>Senin - Jumat</p>
                                <p>08.00 - 16.00 WIB</p>
                            </div>

                        </div>


                        <!-- Bantuan -->
                        <div class="contact-info-item">

                            <div class="contact-icon">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-4l-4 4v-4z" />

                                </svg>

                            </div>

                            <div>
                                <h3>Bantuan Pengguna</h3>
                                <p>
                                    Sampaikan pertanyaan atau kendala
                                    yang Anda alami melalui formulir pesan.
                                </p>
                            </div>

                        </div>


                        <div class="contact-note">

                            <strong class="text-gray-800">
                                Informasi:
                            </strong>

                            <p class="mt-1">
                                Pastikan alamat email yang dimasukkan
                                benar agar admin dapat menghubungi
                                Anda kembali.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection


@push('scripts')
<script>
    document.getElementById("contactForm").addEventListener("submit", function (event) {
        event.preventDefault();

        const name = document.getElementById("contactName").value.trim();
        const email = document.getElementById("contactEmail").value.trim();
        const category = document.getElementById("contactCategory").value;
        const subject = document.getElementById("contactSubject").value.trim();
        const message = document.getElementById("contactMessage").value.trim();
        const status = document.getElementById("contactMessageStatus");

        if (!name || !email || !category || !subject || !message) {
            status.className = "mt-4 text-sm text-red-600";
            status.textContent = "Mohon lengkapi semua kolom terlebih dahulu.";
            return;
        }

        status.className = "mt-4 text-sm text-green-600";
        status.textContent = "Formulir berhasil divalidasi. Fitur pengiriman pesan belum terhubung ke server.";
    });
</script>
@endpush
