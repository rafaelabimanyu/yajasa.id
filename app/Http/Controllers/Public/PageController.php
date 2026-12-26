<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function howItWorks(): View
    {
        return view('public.pages.how-it-works');
    }

    public function about(): View
    {
        return view('public.pages.about');
    }

    public function help(): View
    {
        $faqs = [
            [
                'group' => 'Pelanggan',
                'question' => 'Bagaimana cara memesan jasa melalui YaJasa?',
                'answer' => 'Buka halaman Pesan Jasa, pilih kategori dan area layanan, tuliskan detail pekerjaan serta jadwal pilihan, lalu kirim formulir. Anda akan langsung menerima kode tiket berformat YJ-YYYYMMDD-XXXX untuk dipantau di halaman Lacak.',
            ],
            [
                'group' => 'Pelanggan',
                'question' => 'Apakah saya bisa memantau status pesanan tanpa membuat akun?',
                'answer' => 'Ya. Cukup masukkan kode tiket dan 4 digit terakhir nomor WhatsApp pemesan di halaman Lacak Tiket untuk melihat perkembangan penugasan.',
            ],
            [
                'group' => 'Pembayaran & Estimasi',
                'question' => 'Bagaimana penentuan biaya pekerjaan?',
                'answer' => 'Biaya akhir dikonfirmasi setelah pemeriksaan kondisi di lokasi bersama mitra yang ditugaskan. Tidak ada kewajiban sebelum kedua pihak menyepakati lingkup pekerjaan.',
            ],
            [
                'group' => 'Keamanan Data',
                'question' => 'Mengapa nomor telepon dan alamat saya tidak langsung dibuka ke semua mitra?',
                'answer' => 'Untuk menjaga privasi dan mencegah spam, YaJasa menerapkan sistem rotasi satu mitra tunggal. Nomor telepon dan alamat detail hanya terbuka setelah satu mitra resmi menerima penugasan.',
            ],
            [
                'group' => 'Mitra & Penugasan',
                'question' => 'Bagaimana sistem giliran penugasan mitra bekerja?',
                'answer' => 'Admin Router memilih mitra terverifikasi yang cocok dengan kategori dan area pesanan berdasarkan giliran paling lama menunggu. Jika mitra menolak atau melewati batas respons, penawaran dialihkan ke mitra berikutnya.',
            ],
            [
                'group' => 'Mitra & Penugasan',
                'question' => 'Apakah saya bisa menolak tawaran saat tim sedang penuh?',
                'answer' => 'Bisa. Anda cukup menekan Tolak dengan alasan singkat agar tiket langsung dialihkan ke mitra berikutnya, atau menonaktifkan sakelar Siap Terima Tugas di panel mitra.',
            ],
            [
                'group' => 'Mitra & Penugasan',
                'question' => 'Apakah mitra harus ikut perang harga atau rebutan nomor pelanggan?',
                'answer' => 'Tidak. YaJasa menerapkan rotasi satu mitra per pesanan berdasarkan urutan paling lama menunggu, sehingga kualitas pengerjaan dan ketepatan jadwal menjadi fokus utama.',
            ],
            [
                'group' => 'Mitra & Penugasan',
                'question' => 'Bagaimana cara bergabung menjadi mitra YaJasa?',
                'answer' => 'Lengkapi formulir di halaman Gabung Mitra atau hubungi WhatsApp resmi 0812-9205-9125. Seluruh calon mitra melalui tahap verifikasi admin sebelum tampil di direktori publik.',
            ],
        ];

        return view('public.pages.help', compact('faqs'));
    }

    public function contact(): View
    {
        return view('public.pages.contact');
    }

    public function storeContact(StoreContactRequest $request): RedirectResponse
    {
        ContactMessage::query()->create([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
            'subject' => $request->validated('subject'),
            'message' => $request->validated('message'),
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('pages.contact')
            ->with('success', 'Pesan Anda sudah kami terima. Tim YaJasa akan menindaklanjuti melalui kontak yang Anda cantumkan.');
    }
}
