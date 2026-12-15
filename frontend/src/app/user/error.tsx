'use client';

export default function UserError({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  return (
    <div className="p-8">
      <div className="max-w-lg rounded-xl border border-amber-200 bg-amber-50 p-6">
        <h2 className="text-lg font-semibold text-amber-900">Gagal memuat halaman pengguna</h2>
        <p className="mt-2 text-sm text-amber-800">
          {error.message || 'Terjadi kesalahan saat menampilkan data Anda.'}
        </p>
        <button
          type="button"
          onClick={() => reset()}
          className="mt-4 rounded-lg bg-amber-700 px-4 py-2 text-sm font-medium text-white hover:bg-amber-800"
        >
          Coba Lagi
        </button>
      </div>
    </div>
  );
}
