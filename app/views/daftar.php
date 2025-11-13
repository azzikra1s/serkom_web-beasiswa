<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-4 text-center">Form Pendaftaran Beasiswa</h1>
    <div class="divider"></div>

    <form action="<?= BASE_URL ?>/daftar/tambah" method="POST" enctype="multipart/form-data" class="space-y-4 mb-4">
        <div>
            <label for="nama">Nama</label>
            <input type="text" name="nama" required class="border p-2 w-full">
        </div>
    
        <div>
            <label for="nim">NIM</label>
            <select name="nim" id="nim" class="border p-2 w-full" required>
                <option value="" disabled selected>Pilih NIM</option>
                <?php for ($i = 2110; $i <= 2119; $i++) : ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" name="email" required class="border p-2 w-full">
        </div>

        <div>
            <label for="no_hp">Nomor HP</label>
            <input type="number" name="no_hp" required class="border p-2 w-full">
        </div>

        <div>
            <label for="semester">Semester saat ini</label>
            <select name="semester" class="border p-2 w-full" required>
                <?php for ($semester = 1; $semester <= 8; $semester++) : ?>
                    <option value="<?= $semester ?>"><?= $semester ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div>
            <label>IPK terakhir</label>
            <input type="text" id="ipk" name="ipk" readonly class="border p-2 w-full">
        </div>

        <div id="beasiswa-section" style="display: none;">
            <label for="beasiswa">Pilihan Beasiswa</label>
            <select name="beasiswa" class="border p-2 w-full">
                <option value="Akademik">Akademik</option>
                <option value="Non Akademik">Non Akademik</option>
            </select>

            <div class="my-4">
                <label for="berkas">Upload Berkas Syarat</label>
                <input type="file" name="berkas" class="border p-2 w-full bg-white" required>
            </div>

            <button type="submit" class="bg-blue-500 text-white p-2 rounded mb-8">Daftar</button>
            <a href="<?= BASE_URL ?>/home" class="btn btn-ghost p-2 rounded mb-8">Batal</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('nim').addEventListener('change', function () {
        var nim = this.value;
        var ipkList = {
            '2110': 2.5, '2111': 2.6, '2112': 2.7, '2113': 2.8, '2114': 2.9,
            '2115': 3.0, '2116': 3.1, '2117': 3.2, '2118': 3.3, '2119': 3.5
        };

        var ipk = ipkList[nim] || 0;
        document.getElementById('ipk').value = ipk;

        document.getElementById('beasiswa-section').style.display = (ipk >= 3) ? 'block' : 'none';
    });
</script>
