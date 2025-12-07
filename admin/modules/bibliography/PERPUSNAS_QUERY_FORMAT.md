# Format Query Perpusnas SRU

Berdasarkan dokumentasi resmi Perpusnas (INLISLITE SRU versi 1.0), berikut format query yang benar:

## Parameter yang Didukung

| Parameter | Deskripsi | Contoh |
|-----------|-----------|--------|
| `operation` | Operasi yang dilakukan | `searchretrieve` (harus lowercase) |
| `title` | Judul buku | `title=Bunga rampai hukum` |
| `author` | Nama pengarang | `author=Soekarno` |
| `publisher` | Nama penerbit | `publisher=Gramedia` |
| `publishlocation` | Tempat terbit | `publishlocation=Jakarta` |
| `publishyear` | Tahun terbit | `publishyear=2020` |
| `subject` | Subjek | `subject=Hukum` |
| `xmlformat` | Format output XML | `xmlformat=marc21` |

## Format URL yang Benar

```
https://opac.perpusnas.go.id/sru.aspx?operation=searchretrieve&title=judul_buku&xmlformat=marc21
```

**Catatan Penting:**
- `operation` harus **lowercase**: `searchretrieve` (bukan `searchRetrieve`)
- Parameter langsung tanpa format CQL
- `xmlformat=marc21` untuk mendapatkan output MARC21

## Contoh Query

### 1. Pencarian berdasarkan Judul
```
https://opac.perpusnas.go.id/sru.aspx?operation=searchretrieve&title=accounting&xmlformat=marc21
```

### 2. Pencarian berdasarkan Pengarang
```
https://opac.perpusnas.go.id/sru.aspx?operation=searchretrieve&author=Soekarno&xmlformat=marc21
```

### 3. Pencarian Kombinasi
```
https://opac.perpusnas.go.id/sru.aspx?operation=searchretrieve&title=judul&author=pengarang&publisher=penerbit&xmlformat=marc21
```

## Format Output yang Didukung

Perpusnas mendukung beberapa format output:
- `marc21` - Format MARC21 (direkomendasikan untuk SLiMS)
- `mods` - Metadata Object Description Schema
- `dublincore_rdf` - Dublin Core RDF
- `dublincore_oai` - Dublin Core OAI
- `dublincore_srw` - Dublin Core SRW

## Perbedaan dengan SRU Standar

Perpusnas menggunakan format **INLISLITE SRU versi 1.0** yang berbeda dari SRU standar:

| SRU Standar | Perpusnas INLISLITE |
|-------------|---------------------|
| `operation=searchRetrieve` (camelCase) | `operation=searchretrieve` (lowercase) |
| `version=1.1` | Tidak diperlukan |
| `query=dc.title="judul"` (CQL) | `title=judul` (parameter langsung) |
| `startRecord=1` | Tidak diperlukan |
| `maximumRecords=20` | Tidak diperlukan |

## Troubleshooting

### Error 403 Forbidden
- Pastikan menggunakan `operation=searchretrieve` (lowercase)
- Pastikan format URL sesuai dokumentasi
- Server mungkin membatasi akses berdasarkan IP

### Tidak Ada Hasil
- Pastikan kata kunci sudah benar
- Coba dengan parameter yang berbeda
- Pastikan koneksi internet aktif

### Format XML Tidak Valid
- Pastikan menggunakan `xmlformat=marc21`
- Cek apakah response dari server valid XML

