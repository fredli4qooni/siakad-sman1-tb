<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\OrangTua;
use App\Models\Pendaftar;
use App\Models\Pengampu;
use App\Models\PeriodePpdb;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AbsensiMonitoringTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $userGuru;
    protected Guru $guru;
    protected User $userSiswa;
    protected Siswa $siswa;
    protected Kelas $kelas;
    protected Pendaftar $pendaftar;
    protected OrangTua $orangTua;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Admin
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'status_aktif' => true,
        ]);

        // 2. Guru & Wali Kelas
        $this->userGuru = User::factory()->create([
            'role' => 'guru',
            'status_aktif' => true,
        ]);

        $this->guru = Guru::create([
            'user_id' => $this->userGuru->id,
            'nip' => '198205152006041003',
            'nama_lengkap' => 'Budi Santoso, M.Pd.',
            'gelar' => 'M.Pd.',
            'no_hp' => '081234567890',
        ]);

        // 3. Kelas
        $this->kelas = Kelas::create([
            'nama_kelas' => 'Kelas X-1',
            'tingkat' => 'X',
            'kapasitas' => 36,
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => $this->guru->id,
        ]);

        // 4. Periode SPMB
        $periode = PeriodePpdb::create([
            'tahun_ajaran' => '2026/2027',
            'nama_gelombang' => 'Gelombang 1',
            'tanggal_buka' => now()->subMonths(2)->toDateString(),
            'tanggal_tutup' => now()->addMonths(2)->toDateString(),
            'kuota' => 360,
            'is_aktif' => true,
        ]);

        // 5. User Siswa & Data Pendaftaran & Orang Tua
        $this->userSiswa = User::factory()->create([
            'role' => 'siswa',
            'status_aktif' => true,
        ]);

        $this->pendaftar = Pendaftar::create([
            'user_id' => $this->userSiswa->id,
            'periode_id' => $periode->id,
            'no_pendaftaran' => 'SPMB-2026-0001',
            'nisn' => '0081234567',
            'nama_lengkap' => 'Ahmad Dani Pratama',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandar Lampung',
            'tanggal_lahir' => '2010-05-12',
            'agama' => 'Islam',
            'asal_sekolah' => 'SMPN 1 Terbanggi Besar',
            'alamat' => 'Jl. Lintas Sumatera No. 45',
            'no_hp' => '085211223344',
            'status_pendaftaran' => 'terverifikasi',
        ]);

        $this->orangTua = OrangTua::create([
            'pendaftar_id' => $this->pendaftar->id,
            'nama_ayah' => 'Bambang Supeno',
            'pekerjaan_ayah' => 'Wiraswasta',
            'nama_ibu' => 'Sri Wahyuni',
            'pekerjaan_ibu' => 'PNS',
            'no_hp_ortu' => '081399887766',
        ]);

        // 6. Siswa SIAKAD
        $this->siswa = Siswa::create([
            'user_id' => $this->userSiswa->id,
            'pendaftar_id' => $this->pendaftar->id,
            'nis' => '20260001',
            'nisn' => '0081234567',
            'nama' => 'Ahmad Dani Pratama',
            'jenis_kelamin' => 'L',
            'kelas_id' => $this->kelas->id,
            'status_aktif' => true,
            'tahun_masuk' => 2026,
        ]);
    }

    public function test_admin_can_view_absensi_page_and_save_batch_attendance(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.siakad.absensi.index', [
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $response->assertSee('Lembar Presensi');
        $response->assertSee('Ahmad Dani Pratama');

        // Simpan presensi massal oleh Admin
        $postData = [
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
            'presensi' => [
                $this->siswa->id => [
                    'status' => 'HADIR',
                    'keterangan' => 'Hadir tepat waktu',
                ],
            ],
        ];

        $saveResponse = $this->actingAs($this->admin)->post(route('admin.siakad.absensi.simpan'), $postData);
        $saveResponse->assertRedirect();

        $this->assertDatabaseHas('presensi', [
            'siswa_id' => $this->siswa->id,
            'kelas_id' => $this->kelas->id,
            'status' => 'HADIR',
            'keterangan' => 'Hadir tepat waktu',
            'metode' => 'admin',
            'dicatat_oleh' => $this->admin->id,
        ]);

        $recorded = Presensi::where('siswa_id', $this->siswa->id)->first();
        $this->assertNotNull($recorded);
        $this->assertEquals(now()->toDateString(), $recorded->tanggal->toDateString());
    }

    public function test_admin_can_view_monthly_recap(): void
    {
        Presensi::create([
            'siswa_id' => $this->siswa->id,
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
            'status' => 'HADIR',
            'waktu_masuk' => '07:15',
            'metode' => 'admin',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.siakad.absensi.rekap', [
            'kelas_id' => $this->kelas->id,
            'bulan' => now()->format('m'),
            'tahun' => now()->format('Y'),
        ]));

        $response->assertStatus(200);
        $response->assertSee('Laporan Rekapitulasi Bulanan');
        $response->assertSee('Ahmad Dani Pratama');
        $response->assertSee('100%');
    }

    public function test_guru_can_take_attendance_for_class(): void
    {
        $response = $this->actingAs($this->userGuru)->get(route('guru.absensi.index', [
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $response->assertSee('Pencatatan Kehadiran Siswa');
        $response->assertSee('Ahmad Dani Pratama');

        // Guru simpan presensi
        $postData = [
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
            'presensi' => [
                $this->siswa->id => [
                    'status' => 'SAKIT',
                    'keterangan' => 'Demam berdarah, izin surat dokter',
                ],
            ],
        ];

        $saveResponse = $this->actingAs($this->userGuru)->post(route('guru.absensi.simpan'), $postData);
        $saveResponse->assertRedirect();

        $this->assertDatabaseHas('presensi', [
            'siswa_id' => $this->siswa->id,
            'kelas_id' => $this->kelas->id,
            'status' => 'SAKIT',
            'keterangan' => 'Demam berdarah, izin surat dokter',
            'metode' => 'guru',
            'dicatat_oleh' => $this->userGuru->id,
        ]);

        $recorded = Presensi::where('siswa_id', $this->siswa->id)->first();
        $this->assertNotNull($recorded);
        $this->assertEquals(now()->toDateString(), $recorded->tanggal->toDateString());
    }

    public function test_siswa_can_view_own_attendance_and_do_mandiri_checkin(): void
    {
        $response = $this->actingAs($this->userSiswa)->get(route('siakad.siswa.absensi'));
        $response->assertStatus(200);
        $response->assertSee('Presensi Siswa Mandiri');
        $response->assertSee('Presensi Hadir Sekarang');

        // Presensi mandiri hari ini
        $checkinResponse = $this->actingAs($this->userSiswa)->post(route('siakad.siswa.absensi.mandiri'));
        $checkinResponse->assertRedirect(route('siakad.siswa.absensi'));

        $this->assertDatabaseHas('presensi', [
            'siswa_id' => $this->siswa->id,
            'kelas_id' => $this->kelas->id,
            'status' => 'HADIR',
            'metode' => 'mandiri',
        ]);

        $recorded = Presensi::where('siswa_id', $this->siswa->id)->first();
        $this->assertNotNull($recorded);
        $this->assertEquals(now()->toDateString(), $recorded->tanggal->toDateString());

        // Coba presensi mandiri kedua kali di hari yang sama -> dicegah tanpa error/duplikasi
        $secondResponse = $this->actingAs($this->userSiswa)->post(route('siakad.siswa.absensi.mandiri'));
        $secondResponse->assertRedirect(route('siakad.siswa.absensi'));

        $this->assertEquals(1, Presensi::where('siswa_id', $this->siswa->id)->whereDate('tanggal', now()->toDateString())->count());
    }

    public function test_guru_can_override_and_cancel_false_student_mandiri_checkin(): void
    {
        // 1. Siswa melakukan presensi mandiri (status_verifikasi: menunggu)
        $this->actingAs($this->userSiswa)->post(route('siakad.siswa.absensi.mandiri'));

        $this->assertDatabaseHas('presensi', [
            'siswa_id' => $this->siswa->id,
            'status' => 'HADIR',
            'metode' => 'mandiri',
            'status_verifikasi' => 'menunggu',
        ]);

        // 2. Guru membuka lembar kelas dan mendapati siswa tidak ada di kelas
        $sheet = $this->actingAs($this->userGuru)->get(route('guru.absensi.index', [
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
        ]));
        $sheet->assertStatus(200);
        $sheet->assertSee('Menunggu Verifikasi Guru');

        // 3. Guru membatalkan kehadiran mandiri dan mengubahnya menjadi ALPA
        $overrideData = [
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
            'presensi' => [
                $this->siswa->id => [
                    'status' => 'ALPA',
                    'keterangan' => 'Dibatalkan Guru: Siswa tidak berada di ruang kelas saat jam KBM',
                ],
            ],
        ];

        $saveResponse = $this->actingAs($this->userGuru)->post(route('guru.absensi.simpan'), $overrideData);
        $saveResponse->assertRedirect();

        // 4. Catatan presensi berubah menjadi ALPA dengan status_verifikasi dibatalkan
        $this->assertDatabaseHas('presensi', [
            'siswa_id' => $this->siswa->id,
            'status' => 'ALPA',
            'status_verifikasi' => 'dibatalkan',
            'diverifikasi_oleh' => $this->userGuru->id,
        ]);

        // 5. Dashboard orang tua secara transparan menampilkan status pembatalan oleh guru
        $dashboard = $this->withSession(['monitoring_siswa_id' => $this->siswa->id])
            ->get(route('monitoring.ortu.dashboard'));

        $dashboard->assertStatus(200);
        $dashboard->assertSee('Dibatalkan Guru');
    }

    public function test_orang_tua_verification_flow(): void
    {
        // 1. Kunjungi halaman verifikasi monitoring publik
        $page = $this->get(route('monitoring.ortu'));
        $page->assertStatus(200);
        $page->assertSee('Portal Monitoring Kehadiran Siswa');

        // 2. Gagal verifikasi jika NISN / No HP salah
        $failResponse = $this->post(route('monitoring.ortu.verifikasi'), [
            'nisn' => '9999999999',
            'no_hp_ortu' => '0800000000',
        ]);
        $failResponse->assertSessionHasErrors('verifikasi');

        // 3. Berhasil verifikasi dengan NISN dan No HP terdaftar
        $successResponse = $this->post(route('monitoring.ortu.verifikasi'), [
            'nisn' => '0081234567',
            'no_hp_ortu' => '081399887766',
        ]);

        $successResponse->assertRedirect(route('monitoring.ortu.dashboard'));
        $this->assertEquals($this->siswa->id, session('monitoring_siswa_id'));

        // 4. Akses Dashboard Monitoring Orang Tua
        Presensi::create([
            'siswa_id' => $this->siswa->id,
            'kelas_id' => $this->kelas->id,
            'tanggal' => now()->toDateString(),
            'status' => 'HADIR',
            'waktu_masuk' => '07:10',
            'metode' => 'mandiri',
        ]);

        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MAT-X',
            'nama_mapel' => 'Matematika Umum',
            'kkm' => 75,
            'tingkat' => 'X',
        ]);

        $pengampu = Pengampu::create([
            'guru_id' => $this->guru->id,
            'mapel_id' => $mapel->id,
            'kelas_id' => $this->kelas->id,
            'tahun_ajaran' => '2026/2027',
            'semester' => 'ganjil',
        ]);

        Nilai::create([
            'siswa_id' => $this->siswa->id,
            'pengampu_id' => $pengampu->id,
            'nilai_tugas' => 88,
            'nilai_uts' => 90,
            'nilai_uas' => 92,
            'nilai_akhir' => 89.25,
            'capaian_kompetensi' => 'Sangat menguasai materi matematika',
        ]);

        $dashboard = $this->withSession(['monitoring_siswa_id' => $this->siswa->id])
            ->get(route('monitoring.ortu.dashboard'));

        $dashboard->assertStatus(200);
        $dashboard->assertSee('Ahmad Dani Pratama');
        $dashboard->assertSee('Budi Santoso, M.Pd.');
        $dashboard->assertSee('100%');
        $dashboard->assertSee('Matematika Umum');
        $dashboard->assertSee('89.25');

        // 5. Logout dari monitoring orang tua
        $logout = $this->withSession(['monitoring_siswa_id' => $this->siswa->id])
            ->post(route('monitoring.ortu.keluar'));

        $logout->assertRedirect(route('monitoring.ortu'));
        $this->assertNull(session('monitoring_siswa_id'));
    }
}
