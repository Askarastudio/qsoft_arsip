# Design Document - Peminjaman Arsip

## Overview

Modul Peminjaman Arsip adalah sistem untuk mengelola transaksi peminjaman dan pengembalian arsip dalam Q-SOFT Pengarsipan. Modul ini memungkinkan petugas untuk mencatat peminjaman, melacak status, mengelola pengembalian, dan melihat riwayat peminjaman. Sistem ini terintegrasi dengan modul Arsip yang sudah ada dan memperbarui status peminjaman secara otomatis.

## Architecture

### System Components

```
┌─────────────────────────────────────────────────────────────┐
│                     Presentation Layer                       │
├─────────────────────────────────────────────────────────────┤
│  - Peminjaman Index View (List + Filters)                   │
│  - Peminjaman Create Form (Borrow)                          │
│  - Peminjaman Show View (Details)                           │
│  - Return Modal Form                                         │
│  - Mark as Lost Modal                                        │
│  - Dashboard Statistics Widget                               │
│  - Arsip Detail (Borrowing History Section)                 │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                     Controller Layer                         │
├─────────────────────────────────────────────────────────────┤
│  - PeminjamanArsipController                                │
│    • index() - List view                                     │
│    • data() - DataTables JSON                               │
│    • create() - Borrow form                                  │
│    • store() - Create borrowing                             │
│    • show() - Detail view                                    │
│    • return() - Return form                                  │
│    • processReturn() - Process return                       │
│    • markAsLost() - Mark as lost                            │
│  - DashboardController (updated)                            │
│  - ArsipController (updated)                                │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                      Service Layer                           │
├─────────────────────────────────────────────────────────────┤
│  - PeminjamanService                                        │
│    • createBorrowing()                                       │
│    • processReturn()                                         │
│    • markAsLost()                                           │
│    • calculateDuration()                                     │
│    • getStatistics()                                        │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                       Model Layer                            │
├─────────────────────────────────────────────────────────────┤
│  - PeminjamanArsip Model                                    │
│  - Arsip Model (updated)                                    │
│  - User Model                                               │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                      Database Layer                          │
├─────────────────────────────────────────────────────────────┤
│  - peminjaman_arsip table                                   │
│  - arsips table (status_peminjaman column)                  │
│  - users table                                              │
└─────────────────────────────────────────────────────────────┘
```

### Technology Stack

- **Framework**: Laravel 10
- **Database**: MySQL 8
- **Frontend**: Blade Templates, Bootstrap 5, jQuery
- **DataTables**: Yajra Laravel DataTables
- **Notifications**: SweetAlert2
- **Date Handling**: Carbon

## Components and Interfaces

### 1. PeminjamanArsip Model

**Responsibilities:**
- Represent peminjaman_arsip table
- Define relationships with Arsip and User
- Handle date casting and attribute accessors

**Relationships:**
- `belongsTo(Arsip)` - The borrowed archive
- `belongsTo(User, 'created_by')` - User who created the borrowing record
- `belongsTo(User, 'returned_by')` - User who processed the return (nullable)

**Key Methods:**
- `getDurationAttribute()` - Calculate borrowing duration in days
- `getStatusAttribute()` - Determine current status (Dipinjam/Dikembalikan/Hilang)
- `scopeActive()` - Query scope for active borrowings
- `scopeReturned()` - Query scope for returned borrowings
- `scopeLost()` - Query scope for lost archives

### 2. PeminjamanArsipController

**Responsibilities:**
- Handle HTTP requests for peminjaman operations
- Validate input data
- Coordinate with PeminjamanService
- Return views and JSON responses

**Key Methods:**
```php
public function index(): View
public function data(Request $request): JsonResponse
public function create(): View
public function store(StorePeminjamanRequest $request): RedirectResponse
public function show(PeminjamanArsip $peminjaman): View
public function return(PeminjamanArsip $peminjaman): View
public function processReturn(ReturnPeminjamanRequest $request, PeminjamanArsip $peminjaman): RedirectResponse
public function markAsLost(PeminjamanArsip $peminjaman): RedirectResponse
```

### 3. PeminjamanService

**Responsibilities:**
- Business logic for borrowing operations
- Update arsip status
- Calculate statistics
- Handle transactions

**Key Methods:**
```php
public function createBorrowing(array $data): PeminjamanArsip
public function processReturn(PeminjamanArsip $peminjaman, array $data): bool
public function markAsLost(PeminjamanArsip $peminjaman): bool
public function calculateDuration(PeminjamanArsip $peminjaman): int
public function getStatistics(): array
public function getBorrowingHistory(Arsip $arsip): Collection
```

### 4. Form Requests

**StorePeminjamanRequest:**
```php
- arsip_id: required|exists:arsips,id
- peminjam_nama: required|string|max:255
- peminjam_unit: required|string|max:255
- tanggal_pinjam: required|date
- keterangan: nullable|string
- Custom validation: arsip must have status_peminjaman 'Tersedia'
```

**ReturnPeminjamanRequest:**
```php
- tanggal_kembali: required|date|after_or_equal:tanggal_pinjam
- keterangan_kembali: nullable|string
```

## Data Models

### peminjaman_arsip Table

```sql
CREATE TABLE peminjaman_arsip (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    arsip_id BIGINT UNSIGNED NOT NULL,
    peminjam_nama VARCHAR(255) NOT NULL,
    peminjam_unit VARCHAR(255) NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE NULL,
    keterangan TEXT NULL,
    keterangan_kembali TEXT NULL,
    status ENUM('Dipinjam', 'Dikembalikan', 'Hilang') DEFAULT 'Dipinjam',
    created_by BIGINT UNSIGNED NOT NULL,
    returned_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (arsip_id) REFERENCES arsips(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (returned_by) REFERENCES users(id) ON DELETE RESTRICT,
    
    INDEX idx_arsip_id (arsip_id),
    INDEX idx_status (status),
    INDEX idx_tanggal_pinjam (tanggal_pinjam),
    INDEX idx_tanggal_kembali (tanggal_kembali)
);
```

### PeminjamanArsip Model Attributes

**Fillable:**
- arsip_id
- peminjam_nama
- peminjam_unit
- tanggal_pinjam
- tanggal_kembali
- keterangan
- keterangan_kembali
- status
- created_by
- returned_by

**Casts:**
- tanggal_pinjam: date
- tanggal_kembali: date

**Appends:**
- duration (calculated attribute)

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property Reflection

After analyzing all acceptance criteria, I identified the following redundancies:
- Property 1.3 and 8.1 are identical (validation that only available archives can be borrowed) - will combine into one
- Properties about state transitions (1.4, 4.5, 5.4) can be grouped as they follow the same pattern
- UI example tests will not be converted to properties as they test specific UI rendering

### Core Properties

**Property 1: Only available archives can be borrowed**
*For any* borrowing attempt, the system should only allow borrowing of arsip with status_peminjaman 'Tersedia', and reject all other statuses with validation error
**Validates: Requirements 1.3, 8.1**

**Property 2: Borrowing updates arsip status to Dipinjam**
*For any* successful borrowing transaction, the related arsip status_peminjaman should be updated to 'Dipinjam'
**Validates: Requirements 1.4**

**Property 3: Borrowing records creator**
*For any* borrowing transaction created, the created_by field should equal the currently authenticated user's ID
**Validates: Requirements 1.5**

**Property 4: Search filters by multiple fields**
*For any* search query in the borrowing list, the results should include all records where the query matches nomor_arsip OR nama_arsip OR peminjam_nama OR peminjam_unit
**Validates: Requirements 2.4**

**Property 5: Status filter returns matching records**
*For any* status filter value, the filtered results should only contain peminjaman records with that exact status
**Validates: Requirements 3.2**

**Property 6: Date range filter returns records within period**
*For any* date range (start_date, end_date), the filtered results should only contain peminjaman records where tanggal_pinjam is between start_date and end_date inclusive
**Validates: Requirements 3.3**

**Property 7: Multiple filters combine with AND logic**
*For any* combination of filters (status, date range), the results should satisfy ALL filter criteria simultaneously
**Validates: Requirements 3.4**

**Property 8: Return date validation**
*For any* return transaction, tanggal_kembali must be greater than or equal to tanggal_pinjam, otherwise validation should fail
**Validates: Requirements 4.3**

**Property 9: Return updates peminjaman record**
*For any* return transaction, the peminjaman record should be updated with tanggal_kembali and keterangan_kembali values
**Validates: Requirements 4.4**

**Property 10: Return updates arsip status to Tersedia**
*For any* successful return transaction, the related arsip status_peminjaman should be updated to 'Tersedia'
**Validates: Requirements 4.5**

**Property 11: Mark as lost updates peminjaman status**
*For any* mark-as-lost operation, the peminjaman status should be updated to 'Hilang'
**Validates: Requirements 5.3**

**Property 12: Mark as lost updates arsip status**
*For any* mark-as-lost operation, the related arsip status_peminjaman should be updated to 'Hilang'
**Validates: Requirements 5.4**

**Property 13: Mark as lost records audit information**
*For any* mark-as-lost operation, the system should record the timestamp (updated_at) and the user who performed the action
**Validates: Requirements 5.5**

**Property 14: Duration calculation accuracy**
*For any* peminjaman record with tanggal_pinjam and tanggal_kembali, the calculated duration should equal the difference in days between these dates
**Validates: Requirements 6.3**

**Property 15: Dashboard counts currently borrowed archives**
*For any* set of peminjaman records, the dashboard count of currently borrowed archives should equal the number of records with status 'Dipinjam'
**Validates: Requirements 7.1**

**Property 16: Dashboard counts lost archives**
*For any* set of peminjaman records, the dashboard count of lost archives should equal the number of records with status 'Hilang'
**Validates: Requirements 7.3**

**Property 17: Recent activities ordered by date**
*For any* set of peminjaman records, the recent activities should be ordered by created_at descending
**Validates: Requirements 7.4**

**Property 18: Dropdown excludes borrowed archives**
*For any* arsip selection dropdown in the borrowing form, it should only include arsip with status_peminjaman 'Tersedia' and exclude all others
**Validates: Requirements 8.2**

**Property 19: Borrowing history shows all transactions**
*For any* arsip, the borrowing history should include all peminjaman records related to that arsip
**Validates: Requirements 9.2**

**Property 20: Borrowing history ordered by date descending**
*For any* arsip borrowing history, the transactions should be ordered by tanggal_pinjam descending (most recent first)
**Validates: Requirements 9.3**

**Property 21: Deletion prevented with borrowing history**
*For any* arsip with one or more peminjaman records, deletion attempts should be prevented with an error message
**Validates: Requirements 10.2**

**Property 22: Deletion allowed without borrowing history**
*For any* arsip with zero peminjaman records, deletion should be allowed
**Validates: Requirements 10.3**

**Property 23: Soft delete maintains relationships**
*For any* soft-deleted arsip, the relationships with peminjaman records should remain intact and queryable
**Validates: Requirements 10.4**

## Error Handling

### Validation Errors

1. **Arsip Not Available**
   - Trigger: Attempting to borrow arsip with status != 'Tersedia'
   - Response: 422 Unprocessable Entity
   - Message: "Arsip tidak tersedia untuk dipinjam. Status saat ini: {status}"

2. **Invalid Return Date**
   - Trigger: tanggal_kembali < tanggal_pinjam
   - Response: 422 Unprocessable Entity
   - Message: "Tanggal kembali harus sama atau setelah tanggal pinjam"

3. **Arsip Already Borrowed**
   - Trigger: Attempting to borrow arsip that is already borrowed
   - Response: 422 Unprocessable Entity
   - Message: "Arsip sedang dipinjam oleh {peminjam_nama}"

4. **Cannot Delete Arsip with History**
   - Trigger: Attempting to delete arsip with peminjaman records
   - Response: 422 Unprocessable Entity
   - Message: "Arsip tidak dapat dihapus karena memiliki riwayat peminjaman"

### Business Logic Errors

1. **Return Already Processed**
   - Trigger: Attempting to return peminjaman with status != 'Dipinjam'
   - Response: 400 Bad Request
   - Message: "Peminjaman sudah diproses sebelumnya"

2. **Mark as Lost Already Processed**
   - Trigger: Attempting to mark as lost peminjaman with status != 'Dipinjam'
   - Response: 400 Bad Request
   - Message: "Peminjaman sudah diproses sebelumnya"

### Database Errors

1. **Foreign Key Constraint**
   - Trigger: Database constraint violation
   - Response: 500 Internal Server Error
   - Action: Log error, rollback transaction, show generic error to user

2. **Transaction Failure**
   - Trigger: Any error during multi-step operations
   - Response: 500 Internal Server Error
   - Action: Rollback all changes, log error, show generic error to user

## Testing Strategy

### Unit Testing

Unit tests will verify specific examples and edge cases:

1. **Model Tests**
   - Test relationships (belongsTo Arsip, User)
   - Test attribute accessors (duration, status)
   - Test query scopes (active, returned, lost)

2. **Service Tests**
   - Test createBorrowing with valid data
   - Test processReturn with valid data
   - Test markAsLost with valid data
   - Test calculateDuration with specific dates
   - Test getStatistics with known data set

3. **Controller Tests**
   - Test index returns 200 for authenticated users
   - Test store creates record and redirects
   - Test processReturn updates record
   - Test markAsLost updates status

### Property-Based Testing

Property-based tests will verify universal properties across all inputs using **Pest PHP** with **Pest Property Testing** plugin.

**Configuration:**
- Library: Pest PHP with pest-plugin-faker
- Minimum iterations: 100 per property test
- Each property test must reference the design document property number

**Property Test Requirements:**
- Each correctness property MUST be implemented as a SINGLE property-based test
- Each test MUST be tagged with: `// Feature: peminjaman-arsip, Property {number}: {property_text}`
- Tests MUST generate random valid inputs to verify properties hold across all cases
- Tests MUST use appropriate generators for dates, strings, and IDs

**Example Property Test Structure:**
```php
// Feature: peminjaman-arsip, Property 1: Only available archives can be borrowed
it('only allows borrowing of available archives', function () {
    // Generate random arsip with different statuses
    // Attempt to borrow each
    // Assert only 'Tersedia' status succeeds
})->repeat(100);
```

### Integration Testing

Integration tests will verify end-to-end workflows:

1. **Complete Borrowing Flow**
   - Create borrowing → Verify arsip status updated → Verify record created

2. **Complete Return Flow**
   - Create borrowing → Process return → Verify both records updated

3. **Mark as Lost Flow**
   - Create borrowing → Mark as lost → Verify both records updated

4. **Dashboard Integration**
   - Create various peminjaman records → Verify dashboard statistics

5. **Arsip Detail Integration**
   - Create borrowing history → Verify history displayed in arsip detail

### Manual Testing Checklist

- [ ] Create borrowing with available arsip
- [ ] Attempt to borrow unavailable arsip (should fail)
- [ ] Process return with valid date
- [ ] Attempt return with invalid date (should fail)
- [ ] Mark arsip as lost
- [ ] View borrowing history in arsip detail
- [ ] Filter by status
- [ ] Filter by date range
- [ ] Search by peminjam name
- [ ] Verify dashboard statistics
- [ ] Attempt to delete arsip with history (should fail)

## Security Considerations

### Authentication & Authorization

1. **Route Protection**
   - All peminjaman routes protected by `auth` middleware
   - Only authenticated users can access

2. **Role-Based Access**
   - Admin: Full access to all operations
   - Petugas: Full access to all operations
   - Viewer: Read-only access (index, show)

3. **Audit Trail**
   - Record created_by for all borrowing transactions
   - Record returned_by for return operations
   - Timestamps for all operations

### Data Validation

1. **Input Sanitization**
   - All user inputs validated through Form Requests
   - XSS protection via Blade escaping
   - SQL injection protection via Eloquent ORM

2. **Business Rule Validation**
   - Verify arsip availability before borrowing
   - Verify date logic for returns
   - Prevent duplicate active borrowings

### Database Integrity

1. **Foreign Key Constraints**
   - ON DELETE RESTRICT for arsip_id (prevent deletion of borrowed archives)
   - ON DELETE RESTRICT for user references (maintain audit trail)

2. **Transaction Management**
   - Use database transactions for multi-step operations
   - Rollback on any failure

## Performance Considerations

### Database Optimization

1. **Indexes**
   - Index on arsip_id for fast lookups
   - Index on status for filtering
   - Index on tanggal_pinjam for date range queries
   - Index on tanggal_kembali for return queries

2. **Query Optimization**
   - Use eager loading for relationships (with('arsip', 'creator'))
   - Implement pagination for large datasets
   - Use query scopes for common filters

### Caching Strategy

1. **Dashboard Statistics**
   - Cache statistics for 5 minutes
   - Invalidate cache on new borrowing/return

2. **Available Arsip Dropdown**
   - Cache available arsip list for 1 minute
   - Invalidate on status changes

## UI/UX Design

### List View (Index)

**Layout:**
- Page title: "Peminjaman Arsip"
- Action button: "Pinjam Arsip Baru" (primary button)
- Filter section: Status dropdown, Date range picker
- DataTable with columns:
  - Nomor Arsip
  - Nama Arsip
  - Peminjam
  - Unit
  - Tanggal Pinjam
  - Tanggal Kembali
  - Status (badge)
  - Aksi (View, Return/Mark as Lost buttons)

**Features:**
- Server-side DataTables
- Real-time search
- Status filter
- Date range filter
- Export to Excel/PDF (optional)

### Create Form (Borrow)

**Layout:**
- Page title: "Pinjam Arsip"
- Form sections:
  1. Pilih Arsip (dropdown with search)
  2. Informasi Peminjam (nama, unit)
  3. Tanggal Pinjam
  4. Keterangan (optional)
- Submit button: "Simpan Peminjaman"
- Cancel button: "Batal"

**Validation:**
- Client-side: Required fields, date format
- Server-side: Arsip availability, unique active borrowing

### Detail View (Show)

**Layout:**
- Page title: "Detail Peminjaman"
- Action buttons: Return (if status = Dipinjam), Mark as Lost (if status = Dipinjam)
- Information cards:
  1. Informasi Arsip (with link to arsip detail)
  2. Informasi Peminjaman (peminjam, unit, dates, duration)
  3. Status & Keterangan
  4. Audit Information (created by, created at)

### Return Modal

**Layout:**
- Modal title: "Kembalikan Arsip"
- Form fields:
  - Tanggal Kembali (date picker, default: today)
  - Keterangan Kembali (textarea, optional)
- Submit button: "Proses Pengembalian"
- Cancel button: "Batal"

### Mark as Lost Modal

**Layout:**
- Modal title: "Tandai Sebagai Hilang"
- Confirmation message: "Apakah Anda yakin ingin menandai arsip ini sebagai hilang?"
- Warning: "Tindakan ini akan mengubah status arsip menjadi Hilang"
- Confirm button: "Ya, Tandai Hilang" (danger button)
- Cancel button: "Batal"

### Dashboard Widget

**Layout:**
- Statistics cards:
  - Total Dipinjam (warning color)
  - Total Dikembalikan (success color)
  - Total Hilang (danger color)
- Recent borrowing activities table (last 5)

### Arsip Detail Integration

**Layout:**
- New section: "Riwayat Peminjaman"
- Table with columns:
  - Peminjam
  - Unit
  - Tanggal Pinjam
  - Tanggal Kembali
  - Status
  - Aksi (View detail)
- Ordered by tanggal_pinjam descending

## Implementation Notes

### Phase 1: Database & Models
- Create migration for peminjaman_arsip table
- Create PeminjamanArsip model with relationships
- Update Arsip model to add hasManyPeminjaman relationship

### Phase 2: Service Layer
- Create PeminjamanService with business logic
- Implement transaction handling
- Add validation methods

### Phase 3: Controllers & Routes
- Create PeminjamanArsipController
- Define routes (resource + custom)
- Create Form Request classes

### Phase 4: Views
- Create index view with DataTables
- Create create form view
- Create show detail view
- Create return modal
- Create mark as lost modal

### Phase 5: Integration
- Update DashboardController for statistics
- Update ArsipController for borrowing history
- Update Arsip show view with history section

### Phase 6: Testing
- Write unit tests for models and services
- Write property-based tests for correctness properties
- Write integration tests for complete flows
- Perform manual testing

### Phase 7: Polish
- Add loading indicators
- Improve error messages
- Add success notifications
- Optimize queries
- Add caching where appropriate
