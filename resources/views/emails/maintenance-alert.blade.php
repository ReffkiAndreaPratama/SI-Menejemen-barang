@component('mail::message')
# Maintenance Alert - {{ $aset->kode_aset }}

Halo,

Ini adalah notifikasi maintenance untuk aset kantor kami.

## Detail Aset

- **Kode Aset**: {{ $aset->kode_aset }}
- **Barang**: {{ $aset->barang->nama_barang ?? '-' }}
- **Kategori**: {{ $aset->barang->kategori->nama_kategori ?? '-' }}
- **Lokasi**: {{ $aset->ruangan->nama_ruangan ?? '-' }}
- **Kondisi**: {{ $aset->kondisi->nama_kondisi ?? '-' }}
- **Jumlah**: {{ $aset->jumlah }} unit

## Status Maintenance

- **Level Urgency**: {{ $urgency }}
- **Jadwal Maintenance**: {{ $aset->next_maintenance ? $aset->next_maintenance->format('d/m/Y H:i') : 'Belum dijadwalkan' }}
- **Hari hingga Maintenance**: {{ $daysUntil }}
@if($status === 'urgent')
- **Catatan**: ⚠️ **MENDESAK!** Maintenance harus dilakukan SEGERA!
@else
- **Catatan**: Silakan jadwalkan maintenance dalam waktu dekat
@endif

### Catatan Maintenance
{{ $aset->maintenance_notes ?? 'Tidak ada catatan' }}

@component('mail::button', ['url' => route('maintenance.index')])
Lihat Detail & Update
@endcomponent

---

**Sistem Manajemen Aset**  
{{ config('app.name') }}

@endcomponent
