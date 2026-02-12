<?php

namespace App\Controllers;

class BeritaController extends BaseController
{
    public function index(): string
    {
        $data['berita'] = [
            [
                'id' => 1,
                'title' => 'Teknologi AI Mengubah Dunia Pendidikan',
                'description' => 'Kecerdasan buatan kini menjadi bagian penting dalam transformasi digital pendidikan modern di Indonesia.',
                'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=400&h=250&fit=crop',
                'date' => '9 Feb 2026'
            ],
            [
                'id' => 2,
                'title' => 'Startup Indonesia Raih Pendanaan Rp 50 Miliar',
                'description' => 'Perusahaan teknologi lokal berhasil mendapatkan investasi besar untuk ekspansi bisnis ke Asia Tenggara.',
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?w=400&h=250&fit=crop',
                'date' => '8 Feb 2026'
            ],
            [
                'id' => 3,
                'title' => 'Cloud Computing Solusi Bisnis Masa Depan',
                'description' => 'Adopsi teknologi cloud meningkat pesat seiring kebutuhan perusahaan akan fleksibilitas dan efisiensi.',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=400&h=250&fit=crop',
                'date' => '7 Feb 2026'
            ],
            [
                'id' => 4,
                'title' => 'Keamanan Siber di Era Digital',
                'description' => 'Meningkatnya ancaman cyber mengharuskan perusahaan memperkuat sistem keamanan data mereka.',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400&h=250&fit=crop',
                'date' => '6 Feb 2026'
            ],
            [
                'id' => 5,
                'title' => 'Revolusi IoT dalam Smart City',
                'description' => 'Internet of Things menghadirkan inovasi baru dalam membangun kota pintar yang lebih efisien dan nyaman.',
                'image' => 'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?w=400&h=250&fit=crop',
                'date' => '5 Feb 2026'
            ],
            [
                'id' => 6,
                'title' => 'Blockchain dan Masa Depan Finansial',
                'description' => 'Teknologi blockchain membuka peluang baru dalam sistem keuangan digital yang lebih transparan dan aman.',
                'image' => 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=400&h=250&fit=crop',
                'date' => '4 Feb 2026'
            ]
        ];

        return view('beritaView', $data);
    }

    public function details($id = null): string
    {
        $data = [
            'id' => $id,
            'title' => 'Detail Berita',
            'content' => 'Ini adalah halaman detail berita dengan ID: ' . $id
        ];
        
        return view('berita_detail', $data);
    }
}
