# Audit Guide — Inventaris Kantor & ATK

Dokumen ini menyediakan informasi akun uji per role dan langkah verifikasi cepat untuk keperluan audit otomatis dan reviewer.

## Akun Uji per Role

Password akun demo diatur melalui environment variable `DEMO_PASSWORD` (lokal default: `password`; lihat `.env.example` / `SEED_PASSWORD`). Jangan gunakan password default di environment production.

| Role | Email | Password | Dashboard |
|---|---|---|---|
| `admin` | `admin@example.com` | `$DEMO_PASSWORD` (lokal: `password`) | `/admin/dashboard` |
| `employee` | `budi@example.com` | `$DEMO_PASSWORD` (lokal: `password`) | `/user/dashboard` |

## Perintah Verifikasi

- **Backend tests:** `cd backend && php artisan test`
- **Frontend tests:** `cd frontend && npm test`
- **Type check:** `cd frontend && npx tsc --noEmit`
- **Dependency audit:** `cd frontend && npm audit --omit=dev`
- **Health endpoint:** `GET /api/v1/health`
