<?php

namespace App\Console\Commands;

use App\Models\Siswa;
use App\Models\Jurusan;
use Illuminate\Console\Command;

class PopulateSiswaSekolahId extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:populate-siswa-sekolah-id';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate sekolah_id for existing students from their jurusan';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to populate sekolah_id for existing students...');

        // Get all siswas with jurusan_id but null sekolah_id
        $siswas = Siswa::whereNotNull('jurusan_id')
            ->whereNull('sekolah_id')
            ->with('jurusan')
            ->get();

        $count = 0;
        foreach ($siswas as $siswa) {
            if ($siswa->jurusan && $siswa->jurusan->sekolah_id) {
                $siswa->update(['sekolah_id' => $siswa->jurusan->sekolah_id]);
                $count++;
            }
        }

        $this->info("Successfully populated sekolah_id for {$count} students!");
        return Command::SUCCESS;
    }
}
