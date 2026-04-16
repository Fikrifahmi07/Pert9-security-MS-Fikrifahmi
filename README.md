# 🔒 Pert 9 Security Maintenance

## 📌 Identitas Mahasiswa
- **Nama:** [Fikri Fahmi N]
- **NIM:** [2405117]
- **Kelas:** [Informatika 4]

## 🎯 Judul Kasus
Autentikasi Lokal dengan Celah SQL Injection & Patch Prepared Statements

## 🕳️ Jenis Vulnerability
- **Kategori:** OWASP Top 10: A03:2021 – Injection (SQL Injection)
- **Severity:** Critical (CVSS Score: 9.8)
- **CWE:** CWE-89: Improper Neutralization of Special Elements in SQL Command

## ⚠️ Analisis Dampak
[Tulis analisis dampak berdasarkan Task 3. Contoh:]
Payload `' OR 1=1 --` memanipulasi klausa WHERE menjadi selalu TRUE, 
sehingga bypass autentikasi terjadi tanpa perlu kredensial valid. 
Pada sistem produksi seperti SIAKAD, ini dapat menyebabkan:
1. Kebocoran data pribadi mahasiswa dan dosen
2. Manipulasi nilai akademik secara ilegal
3. Privilege escalation ke level administrator
4. Kerugian reputasi institusi dan sanksi hukum

## 🛡️ Solusi Secure Code
1. **Prepared Statements:** Menggunakan `prepare()` & `bind_param()` untuk memisahkan struktur query dari data input.
2. **Input Validation:** Validasi non-empty sebelum proses autentikasi.
3. **Prinsip Least Privilege:** Akun database hanya memiliki akses yang diperlukan.
4. **Hasil Verifikasi:** Alert SQLi pada OWASP ZAP hilang setelah patch diterapkan.

## 📊 Perbandingan Hasil Scan
| Metrik | Versi Rentan | Versi Aman |
|--------|-------------|------------|
| Alert SQL Injection | ✅ Terdeteksi (High) | ❌ Tidak Terdeteksi |
| Bypass dengan `' OR 1=1 --` | ✅ Berhasil | ❌ Gagal |
| Keamanan Kredensial | ❌ Plain comparison | ✅ Prepared Statement |

## 🔗 Link Repositori
https://github.com/Fikrifahmi07/Pert9-security-MS-Fikrifahmi

## 📎 Lampiran
- `zap_report_vulnerable.pdf`
- `zap_report_secure.pdf`
- `analysis_notes.txt`
- Screenshot pengujian manual (before/after)

## 📚 Referensi
1. OWASP Testing Guide v4.2 – Injection Testing
2. NIST SP 800-40 Rev.3 – Enterprise Patch Management
3. IEEE Security & Privacy – Parameterized Queries Eliminate Traditional SQLi
4. **Simulasi Tambahan:** http://cyberlabs.page.gd/
5. Materi Pert 9 Maintenance Software UNIPI
6. Timeline Perkuliahan Maintenance Software UNIPI



