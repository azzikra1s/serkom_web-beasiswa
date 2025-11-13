<div class="container mx-auto p-6">
    

    <h1 class="text-3xl font-bold mb-4 text-center">Pendaftaran Beasiswa</h1>
    <div class="divider"></div>

    <!-- Pilihan Beasiswa -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="card lg:card-side bg-base-100 shadow-xl">
            <figure>
                <img
                src="https://img.daisyui.com/images/stock/photo-1494232410401-ad00d5433cfa.webp"
                alt="Album" />
            </figure>
            <div class="card-body">
                <h2 class="card-title">Beasiswa Akademik</h2>
                <p>Beasiswa untuk mahasiswa berprestasi di bidang akademik.</p>
                <ul class="list-disc list-inside"> Persyaratan:
                    <li>IPK diatas 3.0</li>
                    <li>Semester <= 8</li>
                </ul>
                <div class="card-actions justify-end">
                    <a href="<?= BASE_URL; ?>/daftar" class="text-white bg-blue-500 hover:bg-blue-700 p-2 mt-2 inline-block rounded">Daftar Beasiswa</a>
                </div>
            </div>
        </div>
        <div class="card lg:card-side bg-base-100 shadow-xl">
            <figure>
                <img
                src="https://img.daisyui.com/images/stock/photo-1494232410401-ad00d5433cfa.webp"
                alt="Album" />
            </figure>
            <div class="card-body">
                <h2 class="card-title">Beasiswa Non-Akademik</h2>
                <p>Beasiswa untuk mahasiswa yang berprestasi di bidang non-akademik</p>
                <ul class="list-disc list-inside"> Persyaratan:
                    <li>Tingkat Nasional</li>
                    <li>Tingkat Internasional</li>
                </ul>
                <div class="card-actions justify-end">
                    <a href="<?= BASE_URL; ?>/daftar" class="text-white bg-blue-500 hover:bg-blue-700 p-2 mt-2 inline-block rounded">Daftar Beasiswa</a>
                </div>
            </div>
        </div>
    </div>
</div>
