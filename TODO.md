# TODO: Tambahkan Histogram "Waiting Time Distribution" dan Chart "Queue Length Over Time"

## Tugas Utama

-   [x] Modifikasi QueueSimulationService untuk mengumpulkan array waiting_times dan queueLengthOverTime
-   [x] Update SimulationController untuk mengirim waiting_times dan queueLengthOverTime ke view
-   [x] Tambahkan canvas histogram di results.blade.php
-   [x] Tambahkan canvas chart queue length over time di results.blade.php
-   [x] Tambahkan JavaScript untuk memproses data menjadi bins histogram
-   [x] Tambahkan JavaScript untuk render chart queue length over time
-   [x] Tambahkan Chart.js untuk render histogram dengan mean annotation dan chart line
-   [x] Update routes untuk halaman results

## File yang Akan Diedit

-   [x] app/Services/QueueSimulationService.php: Tambahkan koleksi waiting_times dan queueLengthOverTime
-   [x] app/Http/Controllers/SimulationController.php: Kirim waiting_times dan queueLengthOverTime ke view
-   [x] resources/views/results.blade.php: Tambahkan canvas histogram dan chart queue length over time, serta script Chart.js
-   [x] routes/web.php: Tambahkan route untuk halaman results

## Langkah-langkah

1. Edit QueueSimulationService.php: Tambahkan array waiting_times dan queueLengthOverTime, kumpulkan setiap waiting time individual dan queue length per event
2. Edit SimulationController.php: Sertakan waiting_times dan queueLengthOverTime dalam response JSON
3. Edit results.blade.php: Tambahkan canvas histogram dan chart queue length over time, serta script Chart.js
4. Edit routes/web.php: Tambahkan route untuk halaman results
5. Test histogram dan chart dengan data simulasi
6. Selesai implementasi
