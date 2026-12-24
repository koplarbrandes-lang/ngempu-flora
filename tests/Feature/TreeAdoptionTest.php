<?php

namespace Tests\Feature;

use App\Models\Species;
use App\Models\Tree;
use App\Models\TreeMeasurement;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TreeAdoptionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk untuk mengakses dashboard Anda');
        $response->assertSee('Masuk ke Akun');
    }

    public function test_admin_can_login_and_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@adopsi.test',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_adopter_can_login_and_redirects_to_user_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'ayuwati@example.com',
            'password' => 'user123',
        ]);

        $response->assertRedirect('/user/dashboard');
        $this->assertAuthenticated();
    }

    public function test_adopter_cannot_access_admin_panel(): void
    {
        $user = User::where('email', 'ayuwati@example.com')->first();

        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(403);
    }

    public function test_adopter_user_dashboard_shows_their_trees(): void
    {
        $user = User::where('email', 'ayuwati@example.com')->first();

        $response = $this->actingAs($user)->get('/user/dashboard');
        $response->assertStatus(200);
        $response->assertSee('AYU WATI');
        $response->assertSee('TR-0142');
        $response->assertSee('Perkembangan Bulanan Pohon');
    }

    public function test_user_can_logout(): void
    {
        $user = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_landing_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Ngempu Flora');
        $response->assertSee('Moringa');
        $response->assertSee('Kacang Inka');
        $response->assertSee('Yayasan Kedai Masyarakat');
    }

    public function test_tracker_explorer_page_requires_auth_and_loads_for_adopter(): void
    {
        $guestResponse = $this->get('/trees/track');
        $guestResponse->assertRedirect('/login');

        $user = User::where('email', 'ayuwati@example.com')->first();
        $authResponse = $this->actingAs($user)->get('/trees/track');
        $authResponse->assertStatus(200);
        $authResponse->assertSee('Ngempu Flora');
        $authResponse->assertSee('TR-0142');
    }

    public function test_adopter_can_only_access_their_own_tree(): void
    {
        // Guest redirected to login
        $guestResponse = $this->get('/tree/TR-0142-k7f2q9');
        $guestResponse->assertRedirect('/login');

        // Owner can access
        $owner = User::where('email', 'ayuwati@example.com')->first();
        $response = $this->actingAs($owner)->get('/tree/TR-0142-k7f2q9');
        $response->assertStatus(200);
        $response->assertSee('AYU WATI');
        $response->assertSee('Moringa oleifera');

        // Non-owner is forbidden (403)
        $otherUser = User::factory()->create([
            'role' => 'user',
            'name' => 'Bambang Sudrajat',
        ]);
        $forbiddenResponse = $this->actingAs($otherUser)->get('/tree/TR-0142-k7f2q9');
        $forbiddenResponse->assertStatus(403);
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Perkembangan Bulan Ini');
        $response->assertSee('Pohon Aktif');
    }

    public function test_authenticated_admin_can_access_trees_list(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->get('/admin/trees');
        $response->assertStatus(200);
        $response->assertSee('Daftar Pohon');
        $response->assertSee('TR-0142');
        $response->assertSee('Tambah Pohon Baru');
    }

    public function test_admin_create_tree_page_loads(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->get('/admin/trees/create');
        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Pohon Baru');
        $response->assertSee('Kode Pohon');
        $response->assertSee('Token Keamanan QR');
    }

    public function test_admin_can_store_new_tree_with_initial_measurement(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = User::where('email', 'admin@adopsi.test')->first();
        $species = Species::where('key', 'moringa')->first();
        $fakePhoto = \Illuminate\Http\UploadedFile::fake()->image('pohon_awal.jpg', 600, 600);

        $response = $this->actingAs($admin)->post('/admin/trees', [
            'tree_code' => 'TR-0200',
            'token' => 'z9x8y7',
            'species_id' => $species->id,
            'adopter_name' => 'BUDI SANTOSO, Surabaya',
            'planted_date' => '2026-10-20',
            'plot' => 'Semaya, Lajur 5 - 10 Pohon',
            'initial_measurement_cm' => 25.5,
            'initial_leaf_count' => 12,
            'initial_note' => 'Pohon baru ditanam dan disiram dengan pupuk organik.',
            'initial_photo' => $fakePhoto,
        ]);

        $response->assertRedirect('/admin/trees');
        $this->assertDatabaseHas('trees', [
            'tree_code' => 'TR-0200',
            'adopter_name' => 'BUDI SANTOSO, Surabaya',
            'current_week' => 1,
        ]);

        $newTree = Tree::where('tree_code', 'TR-0200')->first();
        $measurement = $newTree->measurements()->where('week_number', 1)->first();
        $this->assertNotNull($measurement);
        $this->assertNotNull($measurement->photo_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($measurement->photo_path);
    }

    public function test_admin_can_update_tree(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $tree = Tree::where('tree_code', 'TR-0142')->first();

        $response = $this->actingAs($admin)->put("/admin/trees/{$tree->id}", [
            'tree_code' => 'TR-0142',
            'token' => 'k7f2q9',
            'species_id' => $tree->species_id,
            'adopter_name' => 'AYU WATI KUSUMA, Jakarta Barat',
            'planted_date' => '2026-06-22',
            'plot' => 'Semaya, Lajur 3 - Blok A',
        ]);

        $response->assertRedirect('/admin/trees');
        $this->assertDatabaseHas('trees', [
            'id' => $tree->id,
            'adopter_name' => 'AYU WATI KUSUMA, Jakarta Barat',
        ]);
    }

    public function test_admin_can_save_monthly_measurement(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $tree = Tree::where('tree_code', 'TR-0142')->first();

        $response = $this->actingAs($admin)->post('/admin/update', [
            'tree_id' => $tree->id,
            'week_number' => 12,
            'measurement_cm' => 158.0,
            'leaf_count' => 70,
            'pruned_weight_g' => 0,
            'health' => 'good',
            'note' => 'Pertumbuhan prima bulan ke-12.',
            'action' => 'publish',
        ]);

        $response->assertRedirect('/admin/update?tree_id=' . $tree->id . '&month=12');
        $this->assertDatabaseHas('tree_measurements', [
            'tree_id' => $tree->id,
            'week_number' => 12,
            'leaf_count' => 70,
        ]);
    }

    public function test_admin_can_view_adopters_list(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->get('/admin/adopters');
        $response->assertStatus(200);
        $response->assertSee('Daftar Adopter (Penanam)');
        $response->assertSee('AYU WATI');
    }

    public function test_admin_can_view_create_adopter_page(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->get('/admin/adopters/create');
        $response->assertStatus(200);
        $response->assertSee('Tambah Adopter Baru');
    }

    public function test_admin_can_store_new_adopter(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->post('/admin/adopters', [
            'name' => 'DEWA ANOM',
            'email' => 'dewaanom@example.com',
            'phone' => '081987654321',
            'city' => 'Ubud',
            'password' => 'user123',
        ]);

        $response->assertRedirect('/admin/adopters');
        $this->assertDatabaseHas('users', [
            'email' => 'dewaanom@example.com',
            'city' => 'Ubud',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_store_adopter_and_redirect_to_trees_create(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        $response = $this->actingAs($admin)->post('/admin/adopters', [
            'name' => 'SITI AMINAH',
            'email' => 'sitiaminah@example.com',
            'phone' => '081233445566',
            'city' => 'Bandung',
            'password' => 'user123',
            'redirect_to' => 'trees_create',
        ]);

        $user = User::where('email', 'sitiaminah@example.com')->first();
        $response->assertRedirect("/admin/trees/create?user_id={$user->id}");
    }

    public function test_admin_can_update_adopter(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $adopter = User::where('email', 'ayuwati@example.com')->first();

        $response = $this->actingAs($admin)->put("/admin/adopters/{$adopter->id}", [
            'name' => 'AYU WATI KUSUMA',
            'email' => 'ayuwati@example.com',
            'phone' => '081299998888',
            'city' => 'Jakarta Selatan',
        ]);

        $response->assertRedirect('/admin/adopters');
        $this->assertDatabaseHas('users', [
            'id' => $adopter->id,
            'name' => 'AYU WATI KUSUMA',
            'city' => 'Jakarta Selatan',
        ]);
    }

    public function test_admin_can_delete_adopter_safely(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $adopter = User::where('email', 'madedalam@example.com')->first();

        $response = $this->actingAs($admin)->delete("/admin/adopters/{$adopter->id}");
        $response->assertRedirect('/admin/adopters');

        $this->assertDatabaseMissing('users', [
            'id' => $adopter->id,
        ]);
        // Trees previously linked must remain intact with user_id set to null
        $this->assertDatabaseHas('trees', [
            'tree_code' => 'TR-0150',
            'user_id' => null,
        ]);
    }

    public function test_admin_can_store_tree_with_selected_adopter_user(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $adopter = User::where('email', 'ayuwati@example.com')->first();
        $species = Species::where('key', 'moringa')->first();

        $response = $this->actingAs($admin)->post('/admin/trees', [
            'tree_code' => 'TR-0300',
            'token' => 't9y8u7',
            'species_id' => $species->id,
            'user_id' => $adopter->id,
            'adopter_name' => $adopter->formatted_adopter_name,
            'planted_date' => '2026-10-20',
            'plot' => 'Semaya, Lajur 6',
        ]);

        $response->assertRedirect('/admin/trees');
        $this->assertDatabaseHas('trees', [
            'tree_code' => 'TR-0300',
            'user_id' => $adopter->id,
            'adopter_name' => 'AYU WATI, Jakarta',
        ]);
    }

    public function test_admin_can_bulk_delete_trees(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $tree1 = Tree::where('tree_code', 'TR-0142')->first();
        $tree2 = Tree::where('tree_code', 'TR-0143')->first();

        $response = $this->actingAs($admin)->post('/admin/trees/bulk-destroy', [
            'ids' => "{$tree1->id},{$tree2->id}",
        ]);

        $response->assertRedirect('/admin/trees');
        $this->assertDatabaseMissing('trees', ['id' => $tree1->id]);
        $this->assertDatabaseMissing('trees', ['id' => $tree2->id]);
    }

    public function test_admin_can_bulk_delete_adopters_safely(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $user1 = User::where('email', 'ayuwati@example.com')->first();
        $user2 = User::where('email', 'danielwong@example.com')->first();

        $response = $this->actingAs($admin)->post('/admin/adopters/bulk-destroy', [
            'ids' => "{$user1->id},{$user2->id}",
        ]);

        $response->assertRedirect('/admin/adopters');
        $this->assertDatabaseMissing('users', ['id' => $user1->id]);
        $this->assertDatabaseMissing('users', ['id' => $user2->id]);
        // Admin must never be deleted
        $this->assertDatabaseHas('users', ['email' => 'admin@adopsi.test']);
    }

    public function test_admin_update_form_loads_gracefully_when_trees_table_is_empty(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        // Kosongkan semua data pohon
        Tree::query()->delete();

        $response = $this->actingAs($admin)->get('/admin/update');
        $response->assertStatus(200);
        $response->assertSee('Belum Ada Pohon Terdaftar');
        $response->assertSee('Daftarkan Pohon Baru');
    }

    public function test_admin_can_edit_previous_month_measurement_data_and_photo(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = User::where('email', 'admin@adopsi.test')->first();
        $tree = Tree::where('tree_code', 'TR-0142')->first();

        // Pohon saat ini sudah di bulan 14 (atau bulan ke-6 ke atas)
        $this->assertGreaterThanOrEqual(6, $tree->current_week);

        // Update / Koreksi data bulan ke-1 yang sudah lampau
        $newPhoto = \Illuminate\Http\UploadedFile::fake()->image('revisi_bulan1.jpg', 600, 600);
        $response = $this->actingAs($admin)->post('/admin/update', [
            'tree_id' => $tree->id,
            'week_number' => 1,
            'measurement_cm' => 38.5,
            'leaf_count' => 14,
            'pruned_weight_g' => 0,
            'health' => 'good',
            'note' => 'Koreksi data pengukuran dan foto bibit bulan pertama.',
            'photo' => $newPhoto,
            'action' => 'publish',
        ]);

        $response->assertRedirect('/admin/update?tree_id=' . $tree->id . '&month=1');

        // Pastikan record bulan 1 telah terupdate
        $this->assertDatabaseHas('tree_measurements', [
            'tree_id' => $tree->id,
            'week_number' => 1,
            'measurement_cm' => 38.5,
            'leaf_count' => 14,
            'note' => 'Koreksi data pengukuran dan foto bibit bulan pertama.',
        ]);

        // Pastikan progress current_week pohon tidak turun (tetap memegang bulan tertinggi)
        $tree->refresh();
        $this->assertGreaterThanOrEqual(14, $tree->current_week);
    }

    public function test_admin_update_form_loads_successfully_with_specific_tree_id(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();
        $tree = Tree::where('tree_code', 'TR-0142')->first();

        $response = $this->actingAs($admin)->get('/admin/update?tree_id=' . $tree->id);
        $response->assertStatus(200);
        $response->assertSee('TR-0142');
        $response->assertSee('Input & Edit Perkembangan Bulanan');
    }

    public function test_user_can_switch_language_between_indonesian_and_english(): void
    {
        // Default is Indonesian
        $landingId = $this->get('/');
        $landingId->assertStatus(200);
        $landingId->assertSee('Krisis Iklim');
        $landingId->assertSee('Mengapa Memilih Pohon Kelor (Moringa) & Kacang Inka?');

        // Switch to English
        $switchEn = $this->from('/')->get('/lang/en');
        $switchEn->assertRedirect('/');
        $switchEn->assertCookie('ngempu_locale', 'en');

        $landingEn = $this->withSession(['locale' => 'en'])->get('/');
        $landingEn->assertStatus(200);
        $landingEn->assertSee('Climate Crisis');
        $landingEn->assertSee('Why Moringa & Inca Nut?');

        // Login & Admin pages also respect English locale
        $loginEn = $this->withSession(['locale' => 'en'])->get('/login');
        $loginEn->assertStatus(200);
        $loginEn->assertSee('Sign in to access your dashboard');

        $admin = User::where('email', 'admin@adopsi.test')->first();
        $adminEn = $this->actingAs($admin)->withSession(['locale' => 'en'])->get('/admin');
        $adminEn->assertStatus(200);
        $adminEn->assertSee('This Month’s Progress');
        $adminEn->assertSee('Active Trees');

        // Adopter dashboard respects English locale
        $adopter = User::where('email', 'ayuwati@example.com')->first();
        $dashEn = $this->actingAs($adopter)->withSession(['locale' => 'en'])->get('/user/dashboard');
        $dashEn->assertStatus(200);
        $dashEn->assertSee('Monthly Tree Growth');
        $dashEn->assertSee('Adopted Trees');

        // Switch back to Indonesian
        $switchId = $this->from('/')->get('/lang/id');
        $switchId->assertRedirect('/');
        $switchId->assertCookie('ngempu_locale', 'id');
    }

    public function test_admin_can_manage_species_and_use_new_species_when_registering_tree(): void
    {
        $admin = User::where('email', 'admin@adopsi.test')->first();

        // Navbar contains Jenis Pohon and species index loads
        $indexRes = $this->actingAs($admin)->get('/admin/species');
        $indexRes->assertStatus(200);
        $indexRes->assertSee('Jenis Pohon');
        $indexRes->assertSee('Moringa oleifera');

        // Create a new species without manually supplying key
        $storeRes = $this->actingAs($admin)->post('/admin/species', [
            'name' => 'Trembesi',
            'display_name' => 'Samanea saman',
            'label' => 'Tinggi',
            'start' => 30,
            'gain' => 250,
            'tau' => 14,
            'param_a' => 0.00005,
            'param_b' => 2.0,
            'root_share' => 0.25,
            'has_pruning' => 1,
        ]);

        $storeRes->assertRedirect('/admin/species');
        $this->assertDatabaseHas('species', [
            'key' => 'trembesi',
            'name' => 'Trembesi',
            'display_name' => 'Samanea saman',
            'has_pruning' => 1,
        ]);

        $newSpecies = Species::where('key', 'trembesi')->first();

        // Newly added species appears in tree creation dropdown
        $createTreeRes = $this->actingAs($admin)->get('/admin/trees/create');
        $createTreeRes->assertStatus(200);
        $createTreeRes->assertSee('Trembesi (Samanea saman)');

        // Register a new adopted tree using the newly created species
        $treeRes = $this->actingAs($admin)->post('/admin/trees', [
            'tree_code' => 'TR-0999',
            'token' => 'tr999x',
            'species_id' => $newSpecies->id,
            'adopter_name' => 'SINTA DEWI, Bali',
            'planted_date' => '2026-12-20',
            'plot' => 'Teba, Blok B',
        ]);
        $treeRes->assertRedirect('/admin/trees');
        $this->assertDatabaseHas('trees', [
            'tree_code' => 'TR-0999',
            'species_id' => $newSpecies->id,
        ]);

        // Cannot delete species while a tree references it
        $blockedDel = $this->actingAs($admin)->delete("/admin/species/{$newSpecies->id}");
        $blockedDel->assertRedirect('/admin/species');
        $blockedDel->assertSessionHas('error');
        $this->assertDatabaseHas('species', ['id' => $newSpecies->id]);

        // Admin can update species and delete an unused species
        $unused = Species::create([
            'key' => 'mahoni_test',
            'name' => 'Mahoni',
            'display_name' => 'Swietenia mahagoni',
            'label' => 'Tinggi',
            'start' => 25,
            'gain' => 200,
            'tau' => 12,
            'param_a' => 0.00004,
            'param_b' => 1.9,
            'root_share' => 0.20,
            'has_pruning' => false,
        ]);

        $updateRes = $this->actingAs($admin)->put("/admin/species/{$unused->id}", [
            'name' => 'Mahoni Jawa',
            'display_name' => 'Swietenia macrophylla',
            'key' => 'mahoni_test',
            'label' => 'Tinggi',
            'start' => 25,
            'gain' => 210,
            'tau' => 12,
            'param_a' => 0.00004,
            'param_b' => 1.9,
            'root_share' => 0.20,
        ]);
        $updateRes->assertRedirect('/admin/species');
        $this->assertDatabaseHas('species', ['id' => $unused->id, 'name' => 'Mahoni Jawa']);

        $deleteRes = $this->actingAs($admin)->delete("/admin/species/{$unused->id}");
        $deleteRes->assertRedirect('/admin/species');
        $this->assertDatabaseMissing('species', ['id' => $unused->id]);
    }

    public function test_adopter_profile_banner_and_profile_panel_work_with_photo_upload(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $adopter = User::where('email', 'ayuwati@example.com')->first();

        // Dashboard displays profile banner with adopter info and edit link above welcome message
        $dashRes = $this->actingAs($adopter)
            ->withSession(['success' => "Selamat datang, {$adopter->name}!"])
            ->get('/user/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSeeInOrder([
            'adopter-profile-banner',
            $adopter->email,
            'Edit Profil &amp; Foto',
            "Selamat datang, {$adopter->name}!",
        ], false);

        // Profile panel loads
        $profileRes = $this->actingAs($adopter)->get('/user/profile');
        $profileRes->assertStatus(200);
        $profileRes->assertSee('Profil Penanam (Adopter)');
        $profileRes->assertSee($adopter->email);

        // Adopter updates personal info & uploads profile photo
        $avatar = \Illuminate\Http\UploadedFile::fake()->image('avatar_adopter.jpg', 400, 400);
        $updateRes = $this->actingAs($adopter)->put('/user/profile', [
            'name' => 'AYU WATI PRATAMA',
            'email' => 'ayuwati@example.com',
            'phone' => '081277776666',
            'city' => 'Gianyar',
            'bio' => 'Peduli penghijauan Bali bersama Ngempu Flora.',
            'photo' => $avatar,
        ]);

        $updateRes->assertRedirect('/user/profile');
        $adopter->refresh();

        $this->assertSame('AYU WATI PRATAMA', $adopter->name);
        $this->assertSame('Gianyar', $adopter->city);
        $this->assertSame('Peduli penghijauan Bali bersama Ngempu Flora.', $adopter->bio);
        $this->assertNotNull($adopter->photo_path);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($adopter->photo_path);

        // Dashboard banner now renders updated photo & bio
        $dashAfter = $this->actingAs($adopter)->get('/user/dashboard');
        $dashAfter->assertStatus(200);
        $dashAfter->assertSee($adopter->photo_url);
        $dashAfter->assertSee('Peduli penghijauan Bali bersama Ngempu Flora.');
        $dashAfter->assertSee('Gianyar');
    }

    public function test_public_adopter_profiles_page_loads_and_filters_correctly(): void
    {
        // Landing page shows navigation link to public adopter profiles
        $landing = $this->get('/');
        $landing->assertStatus(200);
        $landing->assertSee('/adopters');
        $landing->assertSee('Profil Adopter');

        // Public adopters page loads without login
        $publicPage = $this->get('/adopters');
        $publicPage->assertStatus(200);
        $publicPage->assertSee('Daftar Profil Adopter Pohon');
        $publicPage->assertSee('AYU WATI');
        $publicPage->assertSee('DANIEL WONG');
        $publicPage->assertSee('TR-0142');
        // Sensitive contact info (email) should NOT be exposed publicly
        $publicPage->assertDontSee('ayuwati@example.com');

        // Search filter works
        $filtered = $this->get('/adopters?q=Daniel');
        $filtered->assertStatus(200);
        $filtered->assertSee('DANIEL WONG');
        $filtered->assertDontSee('AYU WATI');
    }

    public function test_certificate_page_renders_a4_design_without_barcodes_and_with_director_signature(): void
    {
        $adopter = User::where('email', 'ayuwati@example.com')->first();
        $tree = Tree::where('tree_code', 'TR-0142')->first();

        $res = $this->actingAs($adopter)->get("/user/certificate/{$tree->id}");
        $res->assertStatus(200);

        // Title and certificate number positioned directly beneath title
        $res->assertSeeInOrder([
            'Sertifikat Adopsi Pohon',
            $tree->certificate_number,
        ]);

        // Single Director signature for Leonardo F. Sahuburua
        $res->assertSee('Leonardo F. Sahuburua');
        $res->assertSee('Direktur — Yayasan Kedai Masyarakat');
        $res->assertDontSee('Koordinator Lapangan');

        // Updated subtitle without "Moringga & Inka", no region after adopter name, and no "has absorbed ... CO₂" in body text
        $res->assertSee('Program Adopsi Pohon — Indonesia (Yayasan Kedai Masyarakat)');
        $res->assertDontSee('Moringga &amp; Inka', false);
        $res->assertSee('AYU WATI');
        $res->assertDontSee('AYU WATI, DENPASAR');
        $res->assertDontSee('telah berhasil menyerap');

        // Adoption count pill, 4 detail boxes (no CO2 box), and issue date/location
        $res->assertSee('JUMLAH ADOPSI: 1 POHON (1 TREE)');
        $res->assertSee('1 POHON');
        $res->assertSee('Gianyar, Bali,');
        $res->assertDontSee('CO₂ Diserap');

        // Download certificate button present (PDF) & uploaded director signature image used
        $res->assertSee('btn-download-cert');
        $res->assertSee('Download Sertifikat (PDF)');
        $res->assertSee('ttd-direktur.png');
        $res->assertSee('.pdf');

        // All barcodes and QR codes removed from certificate paper
        $res->assertDontSee('qr-img');
        $res->assertDontSee('qr-canvas');
        $res->assertDontSee('barcode-area');
    }

    public function test_multiple_trees_for_same_adopter_consolidate_into_single_certificate(): void
    {
        $species = Species::where('key', 'moringa')->first();
        $adopter = User::create([
            'name' => 'ANGGA CANDRA',
            'email' => 'anggacandra@example.com',
            'city' => 'Gianyar',
            'password' => bcrypt('password'),
            'role' => 'adopter',
        ]);

        $createdTrees = collect();
        for ($i = 1; $i <= 5; $i++) {
            $createdTrees->push(Tree::create([
                'tree_code' => sprintf('MR-%02d', $i),
                'token' => 'sqxp5' . $i,
                'species_id' => $species->id,
                'adopter_name' => 'ANGGA CANDRA, Gianyar',
                'user_id' => $adopter->id,
                'planted_date' => '2026-11-11',
                'plot' => 'Semaya',
                'current_week' => 1,
                'total_weeks' => 12,
                'last_updated_at' => now(),
            ]));
        }

        // Opening certificate via any of the adopter's trees consolidates all 5 into 1 certificate
        $firstTree = $createdTrees->first();
        $lastTree = $createdTrees->last();
        $certRes = $this->actingAs($adopter)->get("/user/certificate/{$firstTree->id}");
        $certRes->assertStatus(200);
        $certRes->assertSee('JUMLAH ADOPSI: 5 POHON (5 TREES)');
        $certRes->assertSee('5 POHON');
        $certRes->assertSee('MR-01 s.d MR-05');
        $certRes->assertSee($lastTree->certificate_number);
        $certRes->assertSee('ANGGA CANDRA');
        $certRes->assertDontSee('ANGGA CANDRA, GIANYAR');
        $certRes->assertSee('Gianyar, Bali, 11 November 2026');
        $certRes->assertSee('Leonardo F. Sahuburua');

        // Dashboard banner also reflects consolidated 5-tree range
        $dashRes = $this->actingAs($adopter)->get('/user/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('5 pohon');
        $dashRes->assertSee('MR-01 s.d MR-05');

        // Admin certificates directory groups all 5 trees into 1 certificate card
        $admin = User::where('role', 'admin')->first();
        $adminCerts = $this->actingAs($admin)->get('/admin/certificates?q=Angga');
        $adminCerts->assertStatus(200);
        $adminCerts->assertSee('📜 Sertifikat');
        $adminCerts->assertDontSee('Sertifikat Barcode');
        $adminCerts->assertSee('Total: 1 sertifikat');
        $adminCerts->assertSee('MR-01 s.d MR-05');
        $adminCerts->assertSee('5 Pohon');

        // Switching language to English translates the adoption pill & certificate texts completely
        $certEn = $this->actingAs($adopter)
            ->withSession(['locale' => 'en'])
            ->get("/user/certificate/{$firstTree->id}");
        $certEn->assertStatus(200);
        $certEn->assertSee('TOTAL ADOPTION: 5 TREES');
        $certEn->assertDontSee('JUMLAH ADOPSI:');
        $certEn->assertSee('5 TREES');
        $certEn->assertSee('MR-01 to MR-05');
    }

    public function test_public_footer_renders_ngempu_flora_logo_and_instagram_facebook_youtube_links(): void
    {
        $landing = $this->get('/');
        $landing->assertStatus(200);
        $landing->assertSee('nf-footer');
        $landing->assertSee('logo-ngempu-flora.jpg');
        $landing->assertSee('aria-label="Instagram"', false);
        $landing->assertSee('aria-label="Facebook"', false);
        $landing->assertSee('aria-label="YouTube"', false);
        $landing->assertDontSee('aria-label="LinkedIn"', false);
        $landing->assertDontSee('aria-label="Twitter"', false);
        $landing->assertSee('Masuk ke Dashboard');
        $landing->assertSee('Navigasi Cepat');
        $landing->assertSee('Akses Portal');

        $adopters = $this->get('/adopters');
        $adopters->assertStatus(200);
        $adopters->assertSee('nf-footer');
        $adopters->assertSee('logo-ngempu-flora.jpg');
        $adopters->assertSee('aria-label="Instagram"', false);
        $adopters->assertSee('aria-label="Facebook"', false);
        $adopters->assertSee('aria-label="YouTube"', false);

        // Authenticated adopter & admin landing views show icon dropdown with Dashboard, Profile, and Log Out
        $adopter = User::where('email', 'ayuwati@example.com')->first();
        $adopterLanding = $this->actingAs($adopter)->get('/');
        $adopterLanding->assertStatus(200);
        $adopterLanding->assertSee('nav-user-trigger');
        $adopterLanding->assertSee('nav-user-menu');
        $adopterLanding->assertSee(route('user.dashboard'));
        $adopterLanding->assertSee(route('user.profile'));
        $adopterLanding->assertSee(route('logout'));
        $adopterLanding->assertSee('Dashboard');
        $adopterLanding->assertSee('Profil');
        $adopterLanding->assertSee('Log Out');
        $adopterLanding->assertDontSee('Dashboard Saya');

        $admin = User::where('role', 'admin')->first();
        $adminLanding = $this->actingAs($admin)->get('/');
        $adminLanding->assertStatus(200);
        $adminLanding->assertSee('nav-user-trigger');
        $adminLanding->assertSee(route('admin.dashboard'));
        $adminLanding->assertSee(route('user.profile'));
        $adminLanding->assertSee(route('logout'));
        $adminLanding->assertDontSee('Panel Admin');
    }

    public function test_login_page_does_not_display_demo_accounts_box(): void
    {
        $res = $this->get('/login');
        $res->assertStatus(200);
        $res->assertDontSee('demo-box');
        $res->assertDontSee('Akun Uji Coba');
        $res->assertDontSee('admin@adopsi.test');
        $res->assertDontSee('ayuwati@example.com');
        $res->assertDontSee('fillDemo');
    }

    public function test_vercel_deployment_configuration_and_media_disk_urls_are_valid(): void
    {
        $this->assertFileExists(base_path('api/index.php'));
        $this->assertFileExists(base_path('vercel.json'));
        $this->assertFileExists(base_path('.vercelignore'));

        $vercelConfig = json_decode((string) file_get_contents(base_path('vercel.json')), true);
        $this->assertIsArray($vercelConfig);
        $this->assertSame('public', $vercelConfig['outputDirectory'] ?? null);
        $this->assertSame('^/$', $vercelConfig['routes'][0]['src'] ?? null);
        $this->assertSame('/api/index.php', $vercelConfig['routes'][0]['dest'] ?? null);
        $this->assertSame('vercel-php@0.7.4', $vercelConfig['functions']['api/index.php']['runtime'] ?? null);
        $this->assertSame('/tmp/views', $vercelConfig['env']['VIEW_COMPILED_PATH'] ?? null);
        $this->assertSame('cookie', $vercelConfig['env']['SESSION_DRIVER'] ?? null);

        $user = new User(['photo_path' => 'adopter-avatars/1/photo.jpg']);
        $this->assertSame('/storage/adopter-avatars/1/photo.jpg', $user->photo_url);

        $remoteUser = new User(['photo_path' => 'https://cdn.example.com/avatar.jpg']);
        $this->assertSame('https://cdn.example.com/avatar.jpg', $remoteUser->photo_url);
    }
}
