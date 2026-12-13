<?php

namespace App\Controllers;

use App\Models\BlogModel;
use App\Models\GalleryModel;
use App\Models\KategoriArtikelModel;
use App\Models\ProdukModel;
use App\Models\ProfilPerusahaanModel;
use App\Models\TentangKamiModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index()
    {
        $profilModel  = new ProfilPerusahaanModel();
        $produkModel  = new ProdukModel();
        $blogModel    = new BlogModel();
        $galleryModel = new GalleryModel();

        $data = [
            'title'   => 'Beranda',
            'profil'  => $profilModel->first(),
            'produk'  => $produkModel->findAll(),
            'artikel' => $blogModel->findAll(),
            'galeri'  => $galleryModel->findAll(),
        ];

        return view('index', $data);
    }

    public function about()
    {
        $tentangModel = new TentangKamiModel();
        $profilModel  = new ProfilPerusahaanModel();

        $data = [
            'title'        => 'Tentang Kami',
            'tentang_kami' => $tentangModel->first(),
            'profil'       => $profilModel->first(),
        ];

        return view('tentang-kami', $data);
    }

    public function products()
    {
        $produkModel = new ProdukModel();

        $data = [
            'title'  => 'Produk & Layanan',
            'produk' => $produkModel->findAll(),
        ];

        return view('produk-layanan', $data);
    }

    public function gallery()
    {
        $galleryModel = new GalleryModel();

        $data = [
            'title'  => 'Galeri',
            'galeri' => $galleryModel->findAll(),
        ];

        return view('gallery', $data);
    }

    public function blog()
    {
        $kategoriModel = new KategoriArtikelModel();
        $db            = db_connect();

        $q            = trim((string) $this->request->getGet('q'));
        $kategoriSlug = trim((string) $this->request->getGet('kategori'));
        $page         = max(1, (int) ($this->request->getGet('page') ?? 1));

        $kategoriList = $kategoriModel->orderBy('nama', 'ASC')->findAll();

        $kategoriAktif = null;
        foreach ($kategoriList as $kategori) {
            if ($kategoriSlug !== '' && $kategori['slug'] === $kategoriSlug) {
                $kategoriAktif = $kategori;
                break;
            }
        }

        // Artikel unggulan hanya tampil di halaman pertama tanpa filter,
        // tetapi tetap dikecualikan dari daftar di semua halaman agar paginasi konsisten.
        $featured   = null;
        $featuredId = null;
        if ($q === '' && $kategoriAktif === null) {
            $featuredPost = (new BlogModel())
                ->where('status', 'published')
                ->orderBy('published_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->first();

            if ($featuredPost !== null) {
                $featuredId = (int) $featuredPost['id'];

                if ($page === 1) {
                    $featured = $featuredPost;
                }
            }
        }

        $listModel = new BlogModel();
        $listModel->where('status', 'published');

        if ($kategoriAktif !== null) {
            $listModel->where('kategori_id', (int) $kategoriAktif['id']);
        }

        if ($q !== '') {
            $listModel->groupStart()
                ->like('judul', $q)
                ->orLike('ringkasan', $q)
                ->orLike('isi', $q)
                ->groupEnd();
        }

        if ($featuredId !== null) {
            $listModel->where('id !=', $featuredId);
        }

        $artikel = $listModel
            ->orderBy('published_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(6);

        $recent = (new BlogModel())
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll(3);

        // Hitung jumlah artikel published per kategori untuk widget sidebar
        $countRows = $db->table('artikel')
            ->select('kategori_id, COUNT(*) AS total')
            ->where('status', 'published')
            ->groupBy('kategori_id')
            ->get()
            ->getResultArray();

        $kategoriCounts = [];
        foreach ($countRows as $row) {
            $kategoriCounts[(int) $row['kategori_id']] = (int) $row['total'];
        }

        $kategoriNama = [];
        foreach ($kategoriList as $kategori) {
            $kategoriNama[(int) $kategori['id']] = $kategori['nama'];
        }

        $queryParams = [];
        if ($q !== '') {
            $queryParams['q'] = $q;
        }
        if ($kategoriAktif !== null) {
            $queryParams['kategori'] = $kategoriAktif['slug'];
        }

        $data = [
            'title'          => 'Blog',
            'artikel'        => $artikel,
            'featured'       => $featured,
            'recent'         => $recent,
            'kategoriList'   => $kategoriList,
            'kategoriNama'   => $kategoriNama,
            'kategoriCounts' => $kategoriCounts,
            'kategoriAktif'  => $kategoriAktif,
            'pager'          => $listModel->pager,
            'q'              => $q,
            'queryParams'    => $queryParams,
        ];

        return view('blog', $data);
    }

    public function blogDetail($slug = null)
    {
        $blogModel = new BlogModel();
        $id        = $this->request->getGet('id');

        $query = $blogModel->where('status', 'published');

        if (is_string($slug) && $slug !== '') {
            $artikel = $query->where('slug', $slug)->first();
        } elseif ($id !== null && $id !== '') {
            $artikel = $query->where('id', (int) $id)->first();
        } else {
            $artikel = $query->orderBy('published_at', 'DESC')->first();
        }

        if (! $artikel) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        $kategoriModel = new KategoriArtikelModel();
        $kategori      = $artikel['kategori_id'] ? $kategoriModel->find((int) $artikel['kategori_id']) : null;
        $kategoriList  = $kategoriModel->orderBy('nama', 'ASC')->findAll();

        $recent = (new BlogModel())
            ->where('status', 'published')
            ->where('id !=', (int) $artikel['id'])
            ->orderBy('published_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll(3);

        $data = [
            'title'        => $artikel['judul'] ?? 'Detail Blog',
            'artikel'      => $artikel,
            'kategori'     => $kategori,
            'kategoriList' => $kategoriList,
            'recent'       => $recent,
        ];

        return view('blog-detail', $data);
    }

    public function contact()
    {
        $profilModel = new ProfilPerusahaanModel();
        $rows = $profilModel->findAll();
        $profil = [];
        foreach ($rows as $row) {
            $profil[$row['kunci']] = $row['nilai'];
        }

        $data = [
            'title'  => 'Kontak',
            'profil' => $profil,
        ];

        return view('kontak', $data);
    }
}
