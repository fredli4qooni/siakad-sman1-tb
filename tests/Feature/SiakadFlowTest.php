<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Pengampu;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiakadFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Guru $guruA;
    protected User $userGuruA;
    protected Guru $guruB;
    protected User $userGuruB;
    protected Kelas $kelas;
    protected MataPelajaran $mapel;
    protected Pengampu $pengampuA;
    protected Siswa $siswa;
    protected User $userSiswa;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Admin
        $this->admin = User::factory()->create(['role' => 'admin', 'status_aktif' => true]);

        // 2. Guru A
        $this->userGuruA = User::factory()->create(['role' => 'guru', 'status_aktif' => true]);
        $this->guruA = Guru::create([
            'user_id' => $this->userGuruA->id,
            'nip' => '198001012005011001',
            'nama_lengkap' => 'Drs. Ahmad Fauzi',
            'gelar' => 'M.Pd.',
            'no_hp' => '081234567890',
        ]);

        // 3. Guru B
        $this->userGuruB = User::factory()->create(['role' => 'guru', 'status_aktif' => true]);
        $this->guruB = Guru::create([
            'user_id' => $this->userGuruB->id,
            'nip' => '198502022008012002',
            'nama_lengkap' => 'Siti Rahmawati',
            'gelar' => 'S.Pd.',
            'no_hp' => '081298765432',
        ]);

        // 4. Kelas
        $this->kelas = Kelas::create([
            'nama_kelas' => 'Kelas X-1',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => $this->guruA->id,
            'kapasitas' => 36,
        ]);

        // 5. Mapel
        $this->mapel = MataPelajaran::create([
            'kode_mapel' => 'MAT-X',
            'nama_mapel' => 'Matematika Wajib',
            'kkm' => 75,
            'kelompok' => 'umum',
        ]);

        // 6. Pengampu A (Guru A teaches Matematika in Kelas X-1)
        $this->pengampuA = Pengampu::create([
            'guru_id' => $this->guruA->id,
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $this->mapel->id,
            'tahun_ajaran' => '2026/2027',
        ]);

        // 7. Siswa
        $this->userSiswa = User::factory()->create(['role' => 'siswa', 'status_aktif' => true]);
        $this->siswa = Siswa::create([
            'user_id' => $this->userSiswa->id,
            'nisn' => '0098765432',
            'nis' => '20260001',
            'nama' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Lintas Sumatera No. 45',
            'kelas_id' => $this->kelas->id,
            'tahun_masuk' => '2026',
            'status_aktif' => true,
        ]);
    }

    public function test_admin_can_manage_classes_and_plot_students(): void
    {
        // 1. Admin accesses kelas management
        $response = $this->actingAs($this->admin)->get('/admin/siakad/kelas');
        $response->assertStatus(200)->assertSee('Kelas X-1');

        // 2. Admin creates a new class
        $this->actingAs($this->admin)->post('/admin/siakad/kelas', [
            'nama_kelas' => 'Kelas X-2',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'kapasitas' => 36,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('kelas', ['nama_kelas' => 'Kelas X-2']);

        // 3. Admin plots unassigned student to class
        $siswaBaru = Siswa::create([
            'user_id' => User::factory()->create(['role' => 'siswa'])->id,
            'nisn' => '0011223399',
            'nis' => '20260002',
            'nama' => 'Siswa Baru Tersinkron',
            'jenis_kelamin' => 'P',
            'tahun_masuk' => '2026',
            'status_aktif' => true,
        ]);

        $this->actingAs($this->admin)->post("/admin/siakad/siswa/{$siswaBaru->id}/ploting", [
            'kelas_id' => $this->kelas->id,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('siswa', [
            'id' => $siswaBaru->id,
            'kelas_id' => $this->kelas->id,
        ]);
    }

    public function test_admin_can_manage_guru_mapel_and_pengampu(): void
    {
        // 1. Admin adds new subject
        $this->actingAs($this->admin)->post('/admin/siakad/mapel', [
            'kode_mapel' => 'BIO-X',
            'nama_mapel' => 'Biologi',
            'kkm' => 75,
            'kelompok' => 'peminatan',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('mata_pelajaran', ['kode_mapel' => 'BIO-X']);

        // 2. Admin assigns Guru B to Biologi in X MIPA 1
        $mapelBio = MataPelajaran::where('kode_mapel', 'BIO-X')->first();

        $this->actingAs($this->admin)->post('/admin/siakad/pengampu', [
            'guru_id' => $this->guruB->id,
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $mapelBio->id,
            'tahun_ajaran' => '2026/2027',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('pengampu', [
            'guru_id' => $this->guruB->id,
            'kelas_id' => $this->kelas->id,
            'mapel_id' => $mapelBio->id,
        ]);
    }

    public function test_guru_can_view_assigned_classes_and_input_grades_with_auto_calculation(): void
    {
        // 1. Guru A views dashboard
        $response = $this->actingAs($this->userGuruA)->get('/guru/dashboard');
        $response->assertStatus(200)
            ->assertSee('Matematika Wajib')
            ->assertSee('Kelas X-1');

        // 2. Guru A opens grade sheet
        $responseSheet = $this->actingAs($this->userGuruA)->get("/guru/nilai/{$this->pengampuA->id}");
        $responseSheet->assertStatus(200)
            ->assertSee('Budi Santoso');

        // 3. Guru A inputs grades: Tugas: 80, UTS: 85, UAS: 90
        // Formula: 80*0.3 + 85*0.3 + 90*0.4 = 24 + 25.5 + 36 = 85.5
        $responseSave = $this->actingAs($this->userGuruA)->post("/guru/nilai/{$this->pengampuA->id}", [
            'nilai' => [
                $this->siswa->id => [
                    'tugas' => 80,
                    'uts' => 85,
                    'uas' => 90,
                    'capaian_kompetensi' => 'Sangat menguasai konsep aljabar linear',
                ],
            ],
        ]);

        $responseSave->assertSessionHas('success');

        $this->assertDatabaseHas('nilai', [
            'siswa_id' => $this->siswa->id,
            'pengampu_id' => $this->pengampuA->id,
            'nilai_tugas' => 80,
            'nilai_uts' => 85,
            'nilai_uas' => 90,
            'nilai_akhir' => 85.5,
            'capaian_kompetensi' => 'Sangat menguasai konsep aljabar linear',
        ]);
    }

    public function test_guru_cannot_input_grades_for_unassigned_classes(): void
    {
        // Guru B tries to access or post to Pengampu A (which is taught by Guru A)
        $response = $this->actingAs($this->userGuruB)->get("/guru/nilai/{$this->pengampuA->id}");
        $response->assertStatus(403);

        $responsePost = $this->actingAs($this->userGuruB)->post("/guru/nilai/{$this->pengampuA->id}", [
            'nilai' => [
                $this->siswa->id => ['tugas' => 90, 'uts' => 90, 'uas' => 90],
            ],
        ]);
        $responsePost->assertStatus(403);
    }

    public function test_student_can_view_class_info_and_academic_report(): void
    {
        // Pre-create a grade for this student
        Nilai::create([
            'siswa_id' => $this->siswa->id,
            'pengampu_id' => $this->pengampuA->id,
            'nilai_tugas' => 80,
            'nilai_uts' => 85,
            'nilai_uas' => 90,
            'nilai_akhir' => 85.5,
            'capaian_kompetensi' => 'Kompetensi tercapai dengan baik',
        ]);

        // 1. Student views class
        $responseKelas = $this->actingAs($this->userSiswa)->get('/siakad/siswa/kelas');
        $responseKelas->assertStatus(200)
            ->assertSee('Kelas X-1')
            ->assertSee('Drs. Ahmad Fauzi')
            ->assertSee('Budi Santoso');

        // 2. Student views report card
        $responseNilai = $this->actingAs($this->userSiswa)->get('/siakad/siswa/nilai');
        $responseNilai->assertStatus(200)
            ->assertSee('Matematika Wajib')
            ->assertSee('85.5')
            ->assertSee('Tuntas');
    }

    public function test_admin_can_view_walikelas_index(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/siakad/wali-kelas');
        $response->assertStatus(200)
            ->assertSee('Penugasan Wali Kelas')
            ->assertSee('Kelas X-1')
            ->assertSee('Drs. Ahmad Fauzi');
    }

    public function test_admin_can_assign_walikelas(): void
    {
        $kelasBaru = Kelas::create([
            'nama_kelas' => 'Kelas X-2',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => null,
            'kapasitas' => 36,
        ]);

        $response = $this->actingAs($this->admin)->post('/admin/siakad/wali-kelas', [
            'kelas_id' => $kelasBaru->id,
            'wali_kelas_id' => $this->guruB->id,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals($this->guruB->id, $kelasBaru->fresh()->wali_kelas_id);
    }

    public function test_admin_cannot_assign_same_teacher_to_multiple_classes_in_same_year(): void
    {
        // Guru A is already wali kelas for Kelas X-1 in setUp
        $kelasBaru = Kelas::create([
            'nama_kelas' => 'Kelas X-3',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => null,
            'kapasitas' => 36,
        ]);

        $response = $this->actingAs($this->admin)->post('/admin/siakad/wali-kelas', [
            'kelas_id' => $kelasBaru->id,
            'wali_kelas_id' => $this->guruA->id,
        ]);

        $response->assertSessionHas('error');
        $this->assertNull($kelasBaru->fresh()->wali_kelas_id);
    }

    public function test_admin_can_update_walikelas(): void
    {
        $response = $this->actingAs($this->admin)->put("/admin/siakad/wali-kelas/{$this->kelas->id}", [
            'wali_kelas_id' => $this->guruB->id,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals($this->guruB->id, $this->kelas->fresh()->wali_kelas_id);
    }

    public function test_admin_can_remove_walikelas(): void
    {
        $this->assertNotNull($this->kelas->wali_kelas_id);

        $response = $this->actingAs($this->admin)->delete("/admin/siakad/wali-kelas/{$this->kelas->id}");
        $response->assertSessionHas('success');
        $this->assertNull($this->kelas->fresh()->wali_kelas_id);
    }

    public function test_admin_can_update_and_delete_kelas(): void
    {
        $kelas = Kelas::create([
            'nama_kelas' => 'Kelas X-4',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => null,
            'kapasitas' => 32,
        ]);

        // Update
        $responseUpdate = $this->actingAs($this->admin)->put("/admin/siakad/kelas/{$kelas->id}", [
            'nama_kelas' => 'Kelas X-4 Unggulan',
            'tingkat' => 'X',
            'tahun_ajaran' => '2026/2027',
            'wali_kelas_id' => null,
            'kapasitas' => 35,
        ]);
        $responseUpdate->assertSessionHas('success');
        $this->assertEquals('Kelas X-4 Unggulan', $kelas->fresh()->nama_kelas);
        $this->assertEquals(35, $kelas->fresh()->kapasitas);

        // Delete
        $responseDelete = $this->actingAs($this->admin)->delete("/admin/siakad/kelas/{$kelas->id}");
        $responseDelete->assertSessionHas('success');
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }

    public function test_siswa_nilai_page_uses_siakad_layout_not_spmb(): void
    {
        $response = $this->actingAs($this->userSiswa)->get(route('siakad.siswa.nilai'));

        $response->assertStatus(200);
        // Pastikan menggunakan sidebar Portal SIAKAD, bukan Portal SPMB
        $response->assertSee('Data Induk Siswa');
        $response->assertSee('Presensi Kehadiran');
        $response->assertSee('Rapor &amp; Nilai', false);
        $response->assertDontSee('Formulir Pendaftaran');
    }

    public function test_admin_can_crud_guru_and_reset_password(): void
    {
        // 0. Pastikan halaman daftar guru dapat dirender tanpa error Blade
        $indexResponse = $this->actingAs($this->admin)->get(route('admin.siakad.guru.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Drs. Ahmad Fauzi');
        $indexResponse->assertSee('Reset Sandi');

        // 1. Create Guru baru dengan password kustom
        $createResponse = $this->actingAs($this->admin)->post(route('admin.siakad.guru.simpan'), [
            'nama_lengkap' => 'Dewi Sartika',
            'gelar' => 'S.Pd.',
            'nip' => '199001012015012005',
            'email' => 'dewi.sartika@sman1tb.sch.id',
            'no_hp' => '081234560000',
            'password' => 'rahasia123',
        ]);

        $createResponse->assertSessionHas('success');
        $guru = Guru::where('nip', '199001012015012005')->first();
        $this->assertNotNull($guru);
        $this->assertNotNull($guru->user);
        $this->assertEquals('guru', $guru->user->role);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('rahasia123', $guru->user->password));

        // 2. Update Guru & Email akun SSO
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.siakad.guru.update', $guru->id), [
            'nama_lengkap' => 'Dewi Sartika Putri',
            'gelar' => 'M.Pd.',
            'nip' => '199001012015012005',
            'email' => 'dewi.putri@sman1tb.sch.id',
            'no_hp' => '081234569999',
        ]);

        $updateResponse->assertSessionHas('success');
        $guru->refresh();
        $this->assertEquals('Dewi Sartika Putri', $guru->nama_lengkap);
        $this->assertEquals('dewi.putri@sman1tb.sch.id', $guru->user->email);

        // 3. Reset Password Guru
        $resetResponse = $this->actingAs($this->admin)->post(route('admin.siakad.guru.reset_password', $guru->id), [
            'password' => 'sandibaru456',
        ]);

        $resetResponse->assertSessionHas('success');
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('sandibaru456', $guru->user->fresh()->password));

        // 4. Delete Guru beserta akun SSO
        $userId = $guru->user_id;
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.siakad.guru.hapus', $guru->id));

        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('guru', ['id' => $guru->id]);
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
