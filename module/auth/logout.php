<?php
// Hapus data session + cookie session, lalu mulai session baru yang bersih untuk flash message.
// (Catatan : di aplikasi produksi logout sebaiknya via POST + token CSRF.)
Auth::logout();
setFlashMessage("success", "Anda telah keluar dari sesi.");
redirect("auth/login");
