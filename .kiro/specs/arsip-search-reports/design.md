# Design Document

## Overview

The Archive Search and Reporting System provides comprehensive search capabilities and report generation features for the archive management system. The system enables users to search archives using multiple criteria and generate three types of reports: Archive Reports, Retention Reports, and Borrowing Reports. All reports support PDF export functionality with well-formatted layouts suitable for printing and documentation.

## Architecture

The system follows Laravel's MVC architecture with the following components:

### Controllers
- **ArsipSearchController**: Handles archive search functionality
- **ReportController**: Manages all report generation and export operations

### Services
- **ReportService**: Encapsulates report generation logic and data formatting
- **PdfExportService**: Handles PDF generation using a PDF library (e.g., DomPDF or TCPDF)

### Views
- Search interface for archives
- Report generation forms with filter options
- Report display tables
- PDF templates for each report type

### Data Flow
1. User submits search/report request with filters
2. Controller validates input and calls appropriate service
3. Service queries database with filters and formats data
4. Controller returns view with results or generates PDF export
5. PDF export service formats data and returns downloadable file

## Components and Interfaces

### ArsipSearchController

```php
class ArsipSearchController extends Controller
{
    public function index(): View
    public function search(Request $request): JsonResponse
}
```

### ReportController

```php
class ReportController extends Controller
{
    protected ReportService $reportService;
    protected PdfExportService $pdfService;
    
    // Archive Report
    public function arsipReport(): View
    public function generateArsipReport(Request $request): View
    public function exportArsipReportPdf(Request $request): Response
    
    // Retention Report
    public function retensiReport(): View
    public function generateRetensiReport(Request $request): View
    public function exportRetensiReportPdf(Request $request): Response
    
    // Borrowing Report
    public function peminjamanReport(): View
    public function generatePeminjamanReport(Request $request): View
    public function exportPeminjamanReportPdf(Request $request): Response
}
```

### ReportService

```php
class ReportService
{
    public function getArsipReportData(array $filters): Collection
    public function getRetensiReportData(array $filters): Collection
    public function getPeminjamanReportData(array $filters): Collection
    
    protected function applyArsipFilters(Builder $query, array $filters): Builder
    protected function applyRetensiFilters(Builder $query, array $filters): Builder
    protected function applyPeminjamanFilters(Builder $query, array $filters): Builder
    
    public function calculateRetensiStatus(Arsip $arsip): array
}
```

### PdfExportService

```php
class PdfExportService
{
    public function generateArsipReport(Collection $data, array $filters): Pdf
    public function generateRetensiReport(Collection $data, array $filters): Pdf
    public function generatePeminjamanReport(Collection $data, array $filters): Pdf
    
    protected function formatPdfHeader(string $title, array $filters): string
    protected function formatPdfFooter(int $pageNumber): string
}
```

## Data Models

### Arsip Model Extensions

The existing Arsip model will be extended with query scopes for search and reporting:

```php
// Query Scopes
public function scopeSearchByCode($query, $code)
public function scopeSearchByTitle($query, $title)
public function scopeFilterByDateRange($query, $startDate, $endDate)
public function scopeFilterByBerkas($query, $berkasId)
public function scopeFilterByLocation($query, $gudangId, $rakId, $subrakId)
public function scopeWithFullRelations($query)
```

### Retention Calculation

Retention data structure returned by `calculateRetensiStatus()`:

```php
[
    'retention_period' => int,           // Years
    'creation_date' => Carbon,
    'retention_due_date' => Carbon,
    'retention_status' => string,        // 'Aktif' or 'Jatuh Tempo'
    'days_until_due' => int,            // Negative if overdue
]
```

### Report Filter Structure

```php
// Archive Report Filters
[
    'berkas_id' => ?int,
    'jenis_naskah_dinas_id' => ?int,
    'pencipta_arsip_id' => ?int,
    'start_date' => ?string,
    'end_date' => ?string,
    'gudang_id' => ?int,
    'rak_id' => ?int,
    'subrak_id' => ?int,
]

// Retention Report Filters
[
    'status' => ?string,                 // 'aktif', 'jatuh_tempo', 'all'
    'start_date' => ?string,
    'end_date' => ?string,
    'berkas_id' => ?int,
]

// Borrowing Report Filters
[
    'start_date' => ?string,
    'end_date' => ?string,
    'peminjam_nama' => ?string,
    'status' => ?string,                 // 'Dipinjam', 'Dikembalikan', 'Hilang'
    'arsip_id' => ?int,
]
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Search result consistency
*For any* search query with specified filters, all returned archives should match ALL specified filter criteria
**Validates: Requirements 1.2**

### Property 2: Date range filter correctness
*For any* date range filter (start_date, end_date), all returned archives should have creation dates within the specified range (inclusive)
**Validates: Requirements 1.5**

### Property 3: Location filter hierarchy
*For any* location filter combination (gudang, rak, subrak), the results should respect the hierarchical relationship where subrak belongs to rak, and rak belongs to gudang
**Validates: Requirements 1.7**

### Property 4: Retention due date calculation
*For any* archive with a retention period, the retention due date should equal the creation date plus the retention period in years
**Validates: Requirements 3.4**

### Property 5: Retention status determination
*For any* archive, if the current date is after the retention due date, the status should be "Jatuh Tempo", otherwise "Aktif"
**Validates: Requirements 3.6, 3.7**

### Property 6: Borrowing status filter accuracy
*For any* borrowing report filtered by status, all returned records should have the exact status specified in the filter
**Validates: Requirements 4.6**

### Property 7: Report filter application
*For any* report generation request with filters, the resulting dataset should contain only records that satisfy all specified filter conditions
**Validates: Requirements 2.6**

### Property 8: PDF export data consistency
*For any* report displayed on screen, the exported PDF should contain the same data records in the same order
**Validates: Requirements 2.4, 3.8, 4.8**

### Property 9: Empty result handling
*For any* search or report query that matches no records, the system should return an empty collection without errors
**Validates: Requirements 6.3**

### Property 10: Text search case insensitivity
*For any* text-based search (archive code, title, borrower name), the search should be case-insensitive and match partial strings
**Validates: Requirements 1.3, 1.4**

## Error Handling

### Validation Errors
- Invalid date formats: Return 422 with clear error message
- Invalid filter values: Return 422 with specific field errors
- Missing required parameters: Return 422 with validation errors

### Database Errors
- Query failures: Log error and return 500 with user-friendly message
- Relationship loading failures: Handle gracefully with null checks

### PDF Generation Errors
- PDF library failures: Log error and return 500 with message
- Memory limit exceeded: Implement pagination for large datasets
- Template rendering errors: Catch and log with fallback message

### File System Errors
- PDF save failures: Log error and return 500
- Temporary file cleanup: Implement try-finally blocks

## Testing Strategy

### Unit Testing

The system will use PHPUnit for unit testing with the following focus areas:

1. **ReportService Tests**
   - Test filter application logic for each report type
   - Test retention calculation with various dates
   - Test data formatting methods
   - Test edge cases (empty results, null values)

2. **Query Scope Tests**
   - Test each search scope independently
   - Test scope combinations
   - Test with various input types

3. **PDF Export Tests**
   - Test PDF generation with sample data
   - Test header and footer formatting
   - Test pagination logic

### Property-Based Testing

The system will use PHPUnit with a property-based testing extension (e.g., Eris) for comprehensive testing. Each property test should run a minimum of 100 iterations.

1. **Property Test for Search Filters**
   - **Feature: arsip-search-reports, Property 1: Search result consistency**
   - Generate random filter combinations
   - Verify all results match all specified filters

2. **Property Test for Date Range**
   - **Feature: arsip-search-reports, Property 2: Date range filter correctness**
   - Generate random date ranges
   - Verify all results fall within the range

3. **Property Test for Retention Calculation**
   - **Feature: arsip-search-reports, Property 4: Retention due date calculation**
   - Generate random creation dates and retention periods
   - Verify calculated due date is correct

4. **Property Test for Retention Status**
   - **Feature: arsip-search-reports, Property 5: Retention status determination**
   - Generate random archives with various retention dates
   - Verify status is correctly determined based on current date

5. **Property Test for PDF Consistency**
   - **Feature: arsip-search-reports, Property 8: PDF export data consistency**
   - Generate random report data
   - Verify PDF contains same records as screen display

### Integration Testing

1. **Search Flow Tests**
   - Test complete search workflow from form submission to results
   - Test with authenticated users
   - Test with various filter combinations

2. **Report Generation Tests**
   - Test complete report workflow for each report type
   - Test PDF download functionality
   - Test with large datasets

3. **Permission Tests**
   - Test access control for search and reports
   - Test role-based restrictions if applicable

### Manual Testing Checklist

1. Search interface usability
2. Report form usability
3. PDF formatting and readability
4. Mobile responsiveness
5. Performance with large datasets
6. Browser compatibility

## Implementation Notes

### PDF Library Selection

Recommended: **DomPDF** or **Laravel Snappy (wkhtmltopdf)**
- DomPDF: Pure PHP, easier setup, good for simple layouts
- Snappy: Better rendering, requires system binary, better for complex layouts

### Performance Considerations

1. **Query Optimization**
   - Use eager loading for relationships
   - Add database indexes on frequently filtered columns
   - Implement query result caching for common searches

2. **Large Dataset Handling**
   - Implement pagination for search results
   - Limit PDF export to reasonable record counts (e.g., 1000 records)
   - Consider background job processing for large exports

3. **Caching Strategy**
   - Cache filter options (berkas list, gudang list, etc.)
   - Cache report metadata
   - Clear cache on relevant data updates

### UI/UX Considerations

1. **Search Interface**
   - Use collapsible advanced filters
   - Provide clear filter labels and placeholders
   - Show active filters with remove option
   - Display result count

2. **Report Interface**
   - Use date pickers for date inputs
   - Provide filter presets (e.g., "This Month", "Last 3 Months")
   - Show loading indicators during generation
   - Display filter summary in report header

3. **PDF Layout**
   - Use landscape orientation for wide tables
   - Implement page breaks appropriately
   - Include report metadata (generation date, filters, page numbers)
   - Use readable fonts and appropriate sizing

### Security Considerations

1. **Input Validation**
   - Validate all filter inputs
   - Sanitize search terms to prevent SQL injection
   - Validate date formats and ranges

2. **Access Control**
   - Verify user authentication for all routes
   - Implement role-based access if needed
   - Log report generation activities

3. **Data Exposure**
   - Ensure users can only access authorized data
   - Implement row-level security if needed
   - Sanitize output in PDFs

### Database Indexes

Recommended indexes for optimal performance:

```sql
-- Arsip table
CREATE INDEX idx_arsip_nomor ON arsip(nomor_arsip);
CREATE INDEX idx_arsip_nama ON arsip(nama_arsip);
CREATE INDEX idx_arsip_tanggal ON arsip(tanggal_arsip);
CREATE INDEX idx_arsip_berkas ON arsip(berkas_id);
CREATE INDEX idx_arsip_retensi ON arsip(retensi);

-- PeminjamanArsip table
CREATE INDEX idx_peminjaman_tanggal_pinjam ON peminjaman_arsip(tanggal_pinjam);
CREATE INDEX idx_peminjaman_status ON peminjaman_arsip(status);
CREATE INDEX idx_peminjaman_peminjam ON peminjaman_arsip(peminjam_nama);
```
