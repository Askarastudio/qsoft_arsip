# 📋 PHASE 3: Master Data Implementation - Detailed Plan

**Project:** Q-SOFT Pengarsipan Setwan  
**Phase:** 3 - Master Data Implementation  
**Status:** Ready to Start  
**Estimated Duration:** 3-4 days

---

## 🎯 Overview

Phase 3 focuses on implementing all master data modules that will be used as reference data throughout the system. This includes:

1. **Instrument Klasifikasi** - Classification instruments
2. **Jenis Naskah Dinas** - Document types (17 types)
3. **Gudang** - Warehouses
4. **Rak** - Shelves (belongs to gudang)
5. **Subrak** - Sub-shelves/boxes (belongs to rak)
6. **Pencipta Arsip** - Archive creators (departments)

---

## 📚 Information Gathered

### From Database Design:
- All master tables have clear structure and relationships
- Hierarchical relationship: Gudang → Rak → Subrak
- Foreign key constraints with CASCADE/RESTRICT rules
- Indexes for performance optimization
- ENUM fields for status/categories

### From Existing Code:
- User Management module already implemented (can be used as template)
- Authentication & authorization working
- Role-based access control in place
- Layout structure ready (app.blade.php, sidebar, navbar)
- Middleware configured (auth, role)

### From TODO.md:
- Each master module needs: Migration, Model, Controller, Views (index, create, edit)
- Server-side DataTables integration planned for Phase 8
- For now: Simple pagination with search
- Export functionality (Excel/PDF) planned for Phase 7

---

## 📝 Detailed Implementation Plan

### Module 1: Instrument Klasifikasi (Priority: HIGH)
**Estimated Time:** 4-5 hours

#### Files to Create:
1. **Migration:** `database/migrations/xxxx_create_instrument_klasifikasi_table.php`
   - Fields: id, urusan, kode_klasifikasi (unique), hak_akses, retensi_aktif, retensi_inaktif, keterangan_akhir, timestamps
   - Indexes: kode_klasifikasi, urusan

2. **Model:** `app/Models/InstrumentKlasifikasi.php`
   - Fillable fields
   - Relationships: hasMany to Berkas (future)
   - Validation rules

3. **Seeder:** `database/seeders/InstrumentKlasifikasiSeeder.php`
   - Sample data (5-10 records)
   - Example: KA.02.04 (Kearsipan)

4. **Controller:** `app/Http/Controllers/InstrumentKlasifikasiController.php`
   - Resource controller (index, create, store, edit, update, destroy)
   - Middleware: auth, role:admin,petugas
   - Validation rules
   - Search functionality
   - Pagination (10 per page)

5. **Views:**
   - `resources/views/instrument-klasifikasi/index.blade.php`
     * Table with columns: Urusan, Kode, Hak Akses, Retensi Aktif, Retensi Inaktif, Ket. Akhir, Aksi
     * Search box
     * Add button
     * Edit/Delete buttons
   - `resources/views/instrument-klasifikasi/create.blade.php`
     * Form with all fields
     * Validation error display
   - `resources/views/instrument-klasifikasi/edit.blade.php`
     * Same as create but with existing data

6. **Routes:** Add to `routes/web.php`
   ```php
   Route::resource('instrument-klasifikasi', InstrumentKlasifikasiController::class)
       ->middleware(['auth', 'role:admin,petugas']);
   ```

---

### Module 2: Jenis Naskah Dinas (Priority: HIGH)
**Estimated Time:** 3-4 hours

#### Files to Create:
1. **Migration:** `database/migrations/xxxx_create_jenis_naskah_dinas_table.php`
   - Fields: id, nama_jenis (unique), deskripsi, timestamps
   - Index: nama_jenis

2. **Model:** `app/Models/JenisNaskahDinas.php`
   - Fillable fields
   - Relationships: hasMany to Arsip (future)

3. **Seeder:** `database/seeders/JenisNaskahDinasSeeder.php`
   - 17 predefined types:
     1. Surat
     2. Surat Internal
     3. Nota Dinas
     4. Nota Dinas Internal
     5. Laporan
     6. Surat Tugas
     7. Edaran
     8. Instruksi
     9. Notulen
     10. Keputusan
     11. Surat Keputusan
     12. Surat Perintah Kerja (SPK)
     13. Surat Perintah Perjalanan Dinas (SPPD)
     14. Berita Acara
     15. Foto
     16. Video
     17. Lain-lain

4. **Controller:** `app/Http/Controllers/JenisNaskahDinasController.php`
   - Resource controller
   - Middleware: auth, role:admin,petugas
   - Validation: unique nama_jenis

5. **Views:**
   - `resources/views/jenis-naskah-dinas/index.blade.php`
   - `resources/views/jenis-naskah-dinas/create.blade.php`
   - `resources/views/jenis-naskah-dinas/edit.blade.php`

6. **Routes:** Add resource route

---

### Module 3: Pencipta Arsip (Priority: HIGH)
**Estimated Time:** 3-4 hours

#### Files to Create:
1. **Migration:** `database/migrations/xxxx_create_pencipta_arsip_table.php`
   - Fields: id, nama_bagian, keterangan, timestamps
   - Index: nama_bagian

2. **Model:** `app/Models/PenciptaArsip.php`
   - Fillable fields
   - Relationships: hasMany to Berkas, hasMany to Arsip (future)

3. **Seeder:** `database/seeders/PenciptaArsipSeeder.php`
   - Sample departments:
     * Bagian Umum
     * Bagian Humas
     * Bagian Persidangan
     * Bagian Keuangan
     * Bagian Kepegawaian

4. **Controller:** `app/Http/Controllers/PenciptaArsipController.php`
   - Resource controller
   - Middleware: auth, role:admin,petugas
   - Prevent delete if has related berkas/arsip

5. **Views:**
   - `resources/views/pencipta-arsip/index.blade.php`
   - `resources/views/pencipta-arsip/create.blade.php`
   - `resources/views/pencipta-arsip/edit.blade.php`

6. **Routes:** Add resource route

---

### Module 4: Gudang (Priority: MEDIUM)
**Estimated Time:** 3-4 hours

#### Files to Create:
1. **Migration:** `database/migrations/xxxx_create_gudang_table.php`
   - Fields: id, nama_gudang, lokasi, keterangan, timestamps
   - Index: nama_gudang

2. **Model:** `app/Models/Gudang.php`
   - Fillable fields
   - Relationships: hasMany to Rak
   - Prevent delete if has rak (handled by controller)

3. **Seeder:** `database/seeders/GudangSeeder.php`
   - Sample warehouses:
     * Office Lantai 8
     * Gudang Arsip Utama
     * Ruang Penyimpanan A

4. **Controller:** `app/Http/Controllers/GudangController.php`
   - Resource controller
   - Middleware: auth, role:admin,petugas
   - Check for related rak before delete

5. **Views:**
   - `resources/views/gudang/index.blade.php`
   - `resources/views/gudang/create.blade.php`
   - `resources/views/gudang/edit.blade.php`

6. **Routes:** Add resource route

---

### Module 5: Rak (Priority: MEDIUM)
**Estimated Time:** 4-5 hours

#### Files to Create:
1. **Migration:** `database/migrations/xxxx_create_rak_table.php`
   - Fields: id, gudang_id (FK), nama_rak, keterangan, timestamps
   - Foreign key: gudang_id → gudang(id) ON DELETE CASCADE
   - Indexes: gudang_id, nama_rak

2. **Model:** `app/Models/Rak.php`
   - Fillable fields
   - Relationships:
     * belongsTo Gudang
     * hasMany Subrak

3. **Seeder:** `database/seeders/RakSeeder.php`
   - Sample shelves for each gudang:
     * Rak A, Rak B, Rak C

4. **Controller:** `app/Http/Controllers/RakController.php`
   - Resource controller
   - Middleware: auth, role:admin,petugas
   - Load gudang list for dropdown
   - Check for related subrak before delete

5. **Views:**
   - `resources/views/rak/index.blade.php`
     * Display gudang name in table
   - `resources/views/rak/create.blade.php`
     * Dropdown for gudang selection
   - `resources/views/rak/edit.blade.php`

6. **Routes:** Add resource route

---

### Module 6: Subrak (Priority: MEDIUM)
**Estimated Time:** 5-6 hours

#### Files to Create:
1. **Migration:** `database/migrations/xxxx_create_subrak_table.php`
   - Fields: id, rak_id (FK), nama_subrak, kode_label, keterangan, timestamps
   - Foreign key: rak_id → rak(id) ON DELETE CASCADE
   - Indexes: rak_id, nama_subrak, kode_label

2. **Model:** `app/Models/Subrak.php`
   - Fillable fields
   - Relationships:
     * belongsTo Rak
     * Rak belongsTo Gudang (through rak)

3. **Seeder:** `database/seeders/SubrakSeeder.php`
   - Sample sub-shelves for each rak:
     * Subrak 1, Subrak 2, Boks No. 1

4. **Controller:** `app/Http/Controllers/SubrakController.php`
   - Resource controller
   - Middleware: auth, role:admin,petugas
   - AJAX endpoint for cascading dropdown (getRakByGudang)
   - Load gudang and rak lists

5. **Views:**
   - `resources/views/subrak/index.blade.php`
     * Display: Gudang > Rak > Subrak hierarchy
   - `resources/views/subrak/create.blade.php`
     * Cascading dropdown: Gudang → Rak → Subrak
     * JavaScript for AJAX
   - `resources/views/subrak/edit.blade.php`

6. **Routes:**
   ```php
   Route::resource('subrak', SubrakController::class);
   Route::get('rak-by-gudang/{gudang}', [SubrakController::class, 'getRakByGudang']);
   ```

---

## 🔄 Implementation Order

### Day 1: High Priority Modules
1. ✅ Instrument Klasifikasi (4-5 hours)
2. ✅ Jenis Naskah Dinas (3-4 hours)

### Day 2: High Priority + Start Medium
3. ✅ Pencipta Arsip (3-4 hours)
4. ✅ Gudang (3-4 hours)

### Day 3: Medium Priority Modules
5. ✅ Rak (4-5 hours)
6. ✅ Subrak (5-6 hours)

### Day 4: Testing & Refinement
7. ✅ Test all CRUD operations
8. ✅ Test relationships
9. ✅ Test cascading deletes
10. ✅ Test validation
11. ✅ Update sidebar menu links
12. ✅ Update dashboard statistics
13. ✅ Documentation

---

## 📋 Common Patterns (Template)

### Migration Template:
```php
Schema::create('table_name', function (Blueprint $table) {
    $table->id();
    // fields here
    $table->timestamps();
    
    // indexes
    // foreign keys
});
```

### Model Template:
```php
class ModelName extends Model
{
    protected $fillable = ['field1', 'field2'];
    
    // Relationships
    public function relatedModel()
    {
        return $this->belongsTo(RelatedModel::class);
    }
}
```

### Controller Template:
```php
class ControllerName extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,petugas']);
    }
    
    public function index()
    {
        $items = ModelName::with('relations')
            ->when(request('search'), function($query) {
                $query->where('field', 'like', '%' . request('search') . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('folder.index', compact('items'));
    }
    
    // create, store, edit, update, destroy methods
}
```

### View Template (Index):
```blade
@extends('layouts.app')

@section('title', 'Module Name')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Module Name</h5>
                <a href="{{ route('route.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Data
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Search form -->
            <!-- Table -->
            <!-- Pagination -->
        </div>
    </div>
</div>
@endsection
```

---

## 🎨 UI/UX Considerations

### Consistent Design:
- Use same card-based layout as User Management
- Consistent button colors (primary for add, warning for edit, danger for delete)
- Bootstrap icons for actions
- Alert messages for success/error
- Confirmation modal for delete actions

### Form Validation:
- Client-side: HTML5 validation
- Server-side: Laravel validation rules
- Display errors below each field
- Highlight invalid fields

### User Experience:
- Breadcrumb navigation
- Loading indicators for AJAX
- Responsive tables
- Mobile-friendly forms
- Clear error messages

---

## 🔒 Security Checklist

- ✅ Middleware authentication on all routes
- ✅ Role-based authorization (admin, petugas)
- ✅ CSRF protection on all forms
- ✅ Input validation and sanitization
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade escaping)
- ✅ Prevent cascade delete issues
- ✅ Check relationships before delete

---

## 📊 Database Seeding Strategy

### Order of Seeding:
1. Users (already done)
2. Instrument Klasifikasi
3. Jenis Naskah Dinas
4. Pencipta Arsip
5. Gudang
6. Rak
7. Subrak

### Update DatabaseSeeder.php:
```php
public function run()
{
    $this->call([
        AdminUserSeeder::class,
        InstrumentKlasifikasiSeeder::class,
        JenisNaskahDinasSeeder::class,
        PenciptaArsipSeeder::class,
        GudangSeeder::class,
        RakSeeder::class,
        SubrakSeeder::class,
    ]);
}
```

---

## 🧪 Testing Checklist

### For Each Module:
- [ ] Create new record
- [ ] View list with pagination
- [ ] Search functionality
- [ ] Edit existing record
- [ ] Delete record
- [ ] Validation errors display correctly
- [ ] Success messages display
- [ ] Relationships work correctly
- [ ] Cascade delete works (where applicable)
- [ ] Prevent delete works (where applicable)

### Integration Testing:
- [ ] All modules accessible from sidebar
- [ ] Role-based access working
- [ ] Navigation between modules smooth
- [ ] Data consistency across modules

---

## 📝 Documentation Updates

After completion, update:
1. **PROGRESS-TRACKER.md** - Mark Phase 3 as complete
2. **TODO.md** - Check off completed tasks
3. **README.md** - Update features list
4. Create **TESTING-REPORT-PHASE-3.md**

---

## 🚀 Next Steps After Phase 3

Once Phase 3 is complete, we'll have:
- ✅ All master data modules functional
- ✅ Complete CRUD operations
- ✅ Data ready for transaction modules
- ✅ Foundation for Phase 4 (Daftar Berkas)

**Phase 4 Preview:**
- Implement Berkas (Files) module
- Use master data as dropdowns
- Complex form with multiple relationships
- Auto-fill functionality from Instrument Klasifikasi

---

## 💡 Tips & Best Practices

1. **Code Reusability:** Use User Management as template
2. **Consistent Naming:** Follow Laravel conventions
3. **Git Commits:** Commit after each module completion
4. **Testing:** Test immediately after implementation
5. **Documentation:** Comment complex logic
6. **Error Handling:** Graceful error messages
7. **Performance:** Use eager loading for relationships
8. **Validation:** Both client and server-side

---

## ⚠️ Potential Challenges

### Challenge 1: Cascading Dropdown (Subrak)
**Solution:** Use AJAX to load Rak based on selected Gudang

### Challenge 2: Prevent Delete with Relations
**Solution:** Check count of related records before delete

### Challenge 3: Display Hierarchy (Gudang > Rak > Subrak)
**Solution:** Use eager loading and display in table

### Challenge 4: Unique Validation
**Solution:** Use Laravel's unique validation rule

---

## 📈 Success Metrics

Phase 3 will be considered successful when:
- ✅ All 6 master modules implemented
- ✅ All CRUD operations working
- ✅ Relationships functioning correctly
- ✅ Validation working properly
- ✅ UI consistent and user-friendly
- ✅ No critical bugs
- ✅ Code follows Laravel best practices
- ✅ Documentation updated

---

**Ready to Start:** ✅ YES  
**Estimated Completion:** 3-4 days  
**Complexity:** Medium  
**Dependencies:** None (Phase 1 & 2 complete)

---

*This plan will be used as a guide for implementing Phase 3. Each module will be built step-by-step following this structure.*
