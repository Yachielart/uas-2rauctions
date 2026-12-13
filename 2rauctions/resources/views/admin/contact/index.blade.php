@extends('admin.layouts.app')

@section('title', 'Pesan Masuk - E-Auction Admin')

@push('styles')
<style>
    .message-unread { background-color: #f7fbf8; }
    .message-unread .table-order-id,
    .message-unread .table-user-name,
    .message-unread .table-product-name { font-weight: 700; }
    .message-subject { font-weight: 600; color: #26352f; }
    .message-preview {
        font-size: 12px; color: #89938e; margin-top: 4px; max-width: 230px;
        overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .badge-table.unread { background: #fff3cd; color: #997404; }
    .badge-table.read { background: #e8f5ec; color: #0aad0a; }
    .message-modal-content { line-height: 1.8; color: #68736e; white-space: pre-line; }
    .message-detail-label { font-size: 12px; color: #89938e; margin-bottom: 3px; }
    .message-detail-value { font-size: 14px; color: #26352f; font-weight: 600; }
    .empty-message { padding: 45px 15px !important; text-align: center; color: #89938e; }
</style>
@endpush

@section('content')
    <div class="table-card-custom">
        <div class="table-header-control">
            <div class="table-search-box">
                <i class="bi bi-search table-search-icon"></i>
                <input type="text" id="searchMessage" class="table-search-input" placeholder="Search sender or subject...">
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge-table unread">
                    <i class="bi bi-envelope-fill me-1"></i>
                    <span id="unreadCount">2</span> Unread
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Message ID</th>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="messageTableBody">
                    <!-- MESSAGE 1 -->
                    <tr class="message-row message-unread"
                        data-sender="Muhammad Ali"
                        data-email="ali@example.com"
                        data-subject="Pertanyaan mengenai proses lelang"
                        data-category="Informasi Lelang"
                        data-date="Dec 13, 2026"
                        data-message="Halo Admin, saya ingin bertanya mengenai proses mengikuti lelang. Apakah pengguna harus melakukan pendaftaran terlebih dahulu sebelum dapat mengikuti lelang? Terima kasih.">
                        <td class="table-order-id">#MSG-0001</td>
                        <td>
                            <div class="table-user-cell">
                                <img src="{{ asset('admin/assets/images/user_1.jpg') }}" alt="Muhammad Ali" class="table-user-avatar"
                                    onerror="this.src='{{ asset('admin/assets/images/avatar.png') }}'">
                                <div>
                                    <div class="table-user-name">Muhammad Ali</div>
                                    <div class="table-user-sub">ali@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="message-subject">Pertanyaan mengenai proses lelang</div>
                            <div class="message-preview">Halo Admin, saya ingin bertanya mengenai...</div>
                        </td>
                        <td>Informasi Lelang</td>
                        <td>Dec 13, 2026</td>
                        <td><span class="badge-table unread">Unread</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="table-btn-action btn-view-message" title="View message"
                                    data-bs-toggle="modal" data-bs-target="#messageDetailModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="table-btn-action delete btn-delete-message" title="Delete message">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- MESSAGE 2 -->
                    <tr class="message-row message-unread"
                        data-sender="Siti Aminah"
                        data-email="siti@example.com"
                        data-subject="Kendala saat mendaftar akun"
                        data-category="Kendala Akun"
                        data-date="Dec 12, 2026"
                        data-message="Selamat siang Admin. Saya mengalami kendala ketika melakukan pendaftaran akun. Setelah mengisi formulir, akun saya belum berhasil dibuat. Mohon bantuannya.">
                        <td class="table-order-id">#MSG-0002</td>
                        <td>
                            <div class="table-user-cell">
                                <img src="{{ asset('admin/assets/images/user_1.jpg') }}" alt="Siti Aminah" class="table-user-avatar"
                                    onerror="this.src='{{ asset('admin/assets/images/avatar.png') }}'">
                                <div>
                                    <div class="table-user-name">Siti Aminah</div>
                                    <div class="table-user-sub">siti@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="message-subject">Kendala saat mendaftar akun</div>
                            <div class="message-preview">Selamat siang Admin. Saya mengalami...</div>
                        </td>
                        <td>Kendala Akun</td>
                        <td>Dec 12, 2026</td>
                        <td><span class="badge-table unread">Unread</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="table-btn-action btn-view-message" title="View message"
                                    data-bs-toggle="modal" data-bs-target="#messageDetailModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="table-btn-action delete btn-delete-message" title="Delete message">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- MESSAGE 3 -->
                    <tr class="message-row"
                        data-sender="Budi Santoso"
                        data-email="budi@example.com"
                        data-subject="Informasi pembayaran jaminan"
                        data-category="Pembayaran"
                        data-date="Dec 10, 2026"
                        data-message="Halo Admin, saya ingin mengetahui bagaimana cara melakukan pembayaran uang jaminan lelang dan apakah terdapat batas waktu pembayaran? Terima kasih.">
                        <td class="table-order-id">#MSG-0003</td>
                        <td>
                            <div class="table-user-cell">
                                <img src="{{ asset('admin/assets/images/user_1.jpg') }}" alt="Budi Santoso" class="table-user-avatar"
                                    onerror="this.src='{{ asset('admin/assets/images/avatar.png') }}'">
                                <div>
                                    <div class="table-user-name">Budi Santoso</div>
                                    <div class="table-user-sub">budi@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="message-subject">Informasi pembayaran jaminan</div>
                            <div class="message-preview">Halo Admin, saya ingin mengetahui...</div>
                        </td>
                        <td>Pembayaran</td>
                        <td>Dec 10, 2026</td>
                        <td><span class="badge-table read">Read</span></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="table-btn-action btn-view-message" title="View message"
                                    data-bs-toggle="modal" data-bs-target="#messageDetailModal">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="table-btn-action delete btn-delete-message" title="Delete message">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer-control">
            <span class="table-pagination-info" id="messageCount">Showing 1 to 3 of 3 entries</span>
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0 gap-1">
                    <li class="page-item disabled"><a class="page-link border-0" href="#"><i class="bi bi-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link border-0" href="#">1</a></li>
                    <li class="page-item disabled"><a class="page-link border-0" href="#"><i class="bi bi-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- MESSAGE DETAIL MODAL -->
    <div class="modal fade" id="messageDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header px-4 py-3">
                    <div>
                        <h5 class="modal-title fw-bold">Message Details</h5>
                        <small class="text-muted">Message information from user</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="message-detail-label">Sender Name</div>
                            <div class="message-detail-value" id="detailSender">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="message-detail-label">Email Address</div>
                            <div class="message-detail-value" id="detailEmail">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="message-detail-label">Category</div>
                            <div class="message-detail-value" id="detailCategory">-</div>
                        </div>
                        <div class="col-md-6">
                            <div class="message-detail-label">Date Received</div>
                            <div class="message-detail-value" id="detailDate">-</div>
                        </div>
                        <div class="col-12">
                            <div class="message-detail-label">Subject</div>
                            <div class="message-detail-value" id="detailSubject">-</div>
                        </div>
                        <div class="col-12">
                            <hr>
                            <div class="message-detail-label mb-2">Message Content</div>
                            <div class="message-modal-content" id="detailMessage">-</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const messageTable = document.getElementById("messageTableBody");
    const searchMessage = document.getElementById("searchMessage");

    function updateUnreadCount() {
        const unreadMessages = messageTable.querySelectorAll(".message-row.message-unread");
        document.getElementById("unreadCount").textContent = unreadMessages.length;
    }

    searchMessage.addEventListener("input", function () {
        const keyword = this.value.toLowerCase();
        messageTable.querySelectorAll(".message-row").forEach(function (row) {
            row.style.display = row.innerText.toLowerCase().includes(keyword) ? "" : "none";
        });
    });

    document.querySelectorAll(".btn-view-message").forEach(function (button) {
        button.addEventListener("click", function () {
            const row = this.closest(".message-row");
            document.getElementById("detailSender").textContent = row.dataset.sender;
            document.getElementById("detailEmail").textContent = row.dataset.email;
            document.getElementById("detailSubject").textContent = row.dataset.subject;
            document.getElementById("detailCategory").textContent = row.dataset.category;
            document.getElementById("detailDate").textContent = row.dataset.date;
            document.getElementById("detailMessage").textContent = row.dataset.message;

            row.classList.remove("message-unread");
            const status = row.querySelector(".badge-table");
            status.classList.remove("unread");
            status.classList.add("read");
            status.textContent = "Read";
            updateUnreadCount();
        });
    });

    document.querySelectorAll(".btn-delete-message").forEach(function (button) {
        button.addEventListener("click", function () {
            const row = this.closest(".message-row");
            if (confirm("Apakah Anda yakin ingin menghapus pesan ini?")) {
                row.remove();
                updateUnreadCount();
                document.getElementById("messageCount").textContent =
                    "Showing " + messageTable.querySelectorAll(".message-row").length + " entries";
            }
        });
    });

    updateUnreadCount();
</script>
@endpush