'use client';

export default function AdminError({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  return (
    <div className="p-8">
      <div className="max-w-lg rounded-xl border border-red-200 bg-red-50 p-6">
        <h2 className="text-lg font-semibold text-red-900">Gagal memuat halaman admin</h2>
        <p className="mt-2 text-sm text-red-700">
          {error.message || 'Terjadi kesalahan saat menampilkan data admin.'}
        </p>
        <button
          type="button"
          onClick={() => reset()}
          className="mt-4 rounded-lg bg-red-700 px-4 py-2 text-sm font-medium text-white hover:bg-red-800"
        >
          Coba Lagi
        </button>
      </div>
    </div>
  );
}
