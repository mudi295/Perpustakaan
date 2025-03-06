<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\buku;
use App\Models\User;
use App\Models\kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        User::create([
            'nama'=>'Admin',
            'username'=>'admin',
            'password'=>bcrypt('admin'),
            'kontak'=>822637362,
            'role'=>'admin'
        ]);

        kategori::create([
            'nama'=>'Fiksi'
        ]);

        kategori::create([
            'nama'=>'NonFiksi'
        ]);

        kategori::create([
            'nama'=>'Komik'
        ]);

        kategori::create([
            'nama'=>'Ilmiah'
        ]);


        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Andrea Hirata',
            'penulis'=>'a',
            'penerbit'=>'a',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku1.jpg'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Untuk NegeriKu',
            'penulis'=>'Mohammad Hatta',
            'penerbit'=>'b',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku2.jpg'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Politik Islam',
            'penulis'=>'c',
            'penerbit'=>'c',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku3.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Persepektif Pendidikan',
            'penulis'=>'d',
            'penerbit'=>'d',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku4.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Sejarah Tuhan',
            'penulis'=>'e',
            'penerbit'=>'e',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku5.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Mari Sekolah',
            'penulis'=>'f',
            'penerbit'=>'f',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku6.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Andrea Hirata',
            'penulis'=>'a',
            'penerbit'=>'a',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku1.jpg'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Untuk NegeriKu',
            'penulis'=>'Mohammad Hatta',
            'penerbit'=>'b',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku2.jpg'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Politik Islam',
            'penulis'=>'c',
            'penerbit'=>'c',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku3.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Persepektif Pendidikan',
            'penulis'=>'d',
            'penerbit'=>'d',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku4.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Sejarah Tuhan',
            'penulis'=>'e',
            'penerbit'=>'e',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku5.jfif'
        ]);

        buku::create([
            'kategori_id'=>'1',
            'judul'=>'Mari Sekolah',
            'penulis'=>'f',
            'penerbit'=>'f',
            'tahun_terbit'=>2012,
            'keterangan'=>'ajsdnhkajshdkjasdkjasdkjanbskjdnaskjdbahsbf',
            'foto'=>'img/buku6.jfif'
        ]);

    }
}
