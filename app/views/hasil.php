<?php
$akademik = 0;
$nonAkademik = 0;

foreach ($data['pendaftaran'] as $pendaftaran) {
    if ($pendaftaran['beasiswa'] == 'Akademik') {
        $akademik++;
    } else {
        $nonAkademik++;
    }
}
?>
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mt-6 mb-4 text-center">Statistik Pendaftaran Beasiswa</h2>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-12 mx-auto">
            <canvas id="beasiswaChart" width="400" height="400"></canvas>
        </div>
    </div>
</div>

<div class="container mx-auto p-6 mb-8">
    <h1 class="text-3xl font-bold mb-4 text-center">Hasil Pendaftaran Beasiswa</h1>
    <div class="divider"></div>

    <table class="min-w-full bg-white mb-8">
        <thead>
            <tr>
                <th class="px-4 py-2">NIM</th>
                <th class="px-4 py-2">Nama</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">No HP</th>
                <th class="px-4 py-2">Semester</th>
                <th class="px-4 py-2">IPK</th>
                <th class="px-4 py-2">Beasiswa</th>
                <th class="px-4 py-2">Berkas</th>
                <th class="px-4 py-2">Status Ajuan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['pendaftaran'] as $pendaftaran) : ?>
                <tr>
                    <td class="border px-4 py-2"><?= $pendaftaran['nim']; ?></td>
                    <td class="border px-4 py-2"><?= $pendaftaran['nama']; ?></td>
                    <td class="border px-4 py-2"><?= $pendaftaran['email']; ?></td>
                    <td class="border px-4 py-2"><?= $pendaftaran['no_hp']; ?></td>
                    <td class="border px-4 py-2"><?= $pendaftaran['semester']; ?></td>
                    <td class="border px-4 py-2"><?= $pendaftaran['ipk']; ?></td>
                    <td class="border px-4 py-2"><?= $pendaftaran['beasiswa']; ?></td>
                    <td class="border px-4 py-2">
                        <?php if ($pendaftaran['berkas']) : ?>
                            <a class="link link-primary" href="<?= BASE_URL ?>/uploads/<?= $pendaftaran['berkas']; ?>" download>Download</a>
                        <?php else : ?>
                            Tidak Ada Berkas
                        <?php endif; ?>
                    </td>
                    <td class="border px-4 py-2"><?= $pendaftaran['status_ajuan']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    var ctx = document.getElementById('beasiswaChart').getContext('2d');
    var beasiswaChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Akademik', 'Non-Akademik'],
            datasets: [{
                label: 'Pendaftar Beasiswa',
                data: [<?= $akademik; ?>, <?= $nonAkademik; ?>],
                backgroundColor: [
                    '#36A2EB', // Warna untuk Akademik
                    '#FF6384'  // Warna untuk Non-Akademik
                ],
                borderColor: [
                    '#36A2EB',
                    '#FF6384'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

