'use client';

import { useState } from 'react';
import { fetchAPI, getFieldErrors } from '@/lib/api';
import { assetLoanSchema, getErrorMessage, type AssetSummary } from '@/lib/schemas';

interface Props {
  assets: AssetSummary[];
  onSuccess: () => void;
}

export default function AssetLoanModal({ assets, onSuccess }: Props) {
  const [isOpen, setIsOpen] = useState(false);
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [fieldErrors, setFieldErrors] = useState<Record<string, string>>({});
  const [formData, setFormData] = useState({
    asset_id: '',
    borrower_name: '',
    loan_date: new Date().toISOString().split('T')[0],
    expected_return_date: new Date(new Date().getTime() + 86400000).toISOString().split('T')[0],
    notes: '',
  });

  // Filter hanya aset yang berstatus 'available'
  const availableAssets = assets.filter((a) => a.status === 'available');

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!formData.asset_id) {
      alert('Pilih aset yang ingin dipinjam.');
      return;
    }

    if (isSubmitting) return;

    const result = assetLoanSchema.safeParse({
      asset_id: Number(formData.asset_id),
      loan_date: formData.loan_date,
      expected_return_date: formData.expected_return_date,
      notes: formData.notes || undefined,
    });
    if (!result.success) {
      alert(result.error.issues[0]?.message ?? 'Data peminjaman tidak valid.');
      return;
    }

    setIsSubmitting(true);
    setFieldErrors({});
    try {
      await fetchAPI('loans', {
        method: 'POST',
        body: JSON.stringify({
          ...result.data,
        }),
      });

      alert('Peminjaman aset berhasil dicatat!');
      setIsOpen(false);
      setFormData({
        asset_id: '',
        borrower_name: '',
        loan_date: new Date().toISOString().split('T')[0],
        expected_return_date: new Date(new Date().getTime() + 86400000).toISOString().split('T')[0],
        notes: '',
      });
      onSuccess();
    } catch (err: unknown) {
      setFieldErrors(getFieldErrors(err));
      alert(`Gagal meminjam: ${getErrorMessage(err)}`);
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <>
      <button
        onClick={() => setIsOpen(true)}
        className="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition shadow-sm text-sm"
      >
        + Pinjam Aset
      </button>

      {isOpen && (
        <div className="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
          <div className="bg-white rounded-xl max-w-md w-full p-6 shadow-xl text-left">
            <h3 className="text-lg font-bold text-gray-900 mb-4">
              Form Peminjaman Aset Kantor
            </h3>

            <form onSubmit={handleSubmit} className="space-y-4">
              <div>
                <label htmlFor="loan-expected-return-date" className="block text-xs font-semibold text-gray-700 uppercase mb-1">
                  Perkiraan Tanggal Kembali
                </label>
                <input
                  id="loan-expected-return-date"
                  type="date"
                  required
                  value={formData.expected_return_date}
                  onChange={(e) =>
                    setFormData({ ...formData, expected_return_date: e.target.value })
                  }
                  className="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                />
                {fieldErrors.expected_return_date && (
                  <p role="alert" className="mt-1 text-xs text-red-600">{fieldErrors.expected_return_date}</p>
                )}
              </div>

              <div>
                <label htmlFor="loan-borrower-name" className="block text-xs font-semibold text-gray-700 uppercase mb-1">
                  Nama Peminjam
                </label>
                <input
                  id="loan-borrower-name"
                  type="text"
                  required
                  placeholder="Masukkan nama peminjam"
                  value={formData.borrower_name}
                  onChange={(e) =>
                    setFormData({ ...formData, borrower_name: e.target.value })
                  }
                  className="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                />
                {fieldErrors.expected_return_date && (
                  <p role="alert" className="mt-1 text-xs text-red-600">{fieldErrors.expected_return_date}</p>
                )}
              </div>

              <div>
                <label htmlFor="loan-asset-id" className="block text-xs font-semibold text-gray-700 uppercase mb-1">
                  Pilih Aset (Tersedia)
                </label>
                <select
                  id="loan-asset-id"
                  required
                  value={formData.asset_id}
                  onChange={(e) =>
                    setFormData({ ...formData, asset_id: e.target.value })
                  }
                  className="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                >
                  <option value="">-- Pilih Aset --</option>
                  {availableAssets.map((item) => (
                    <option key={item.id} value={item.id}>
                      [{item.asset_code}] {item.name}
                    </option>
                  ))}
                </select>
                {availableAssets.length === 0 && (
                  <p className="text-xs text-red-500 mt-1">
                    Tidak ada aset yang tersedia saat ini.
                  </p>
                )}
              </div>

              <div>
                <label htmlFor="loan-date" className="block text-xs font-semibold text-gray-700 uppercase mb-1">
                  Tanggal Pinjam
                </label>
                <input
                  id="loan-date"
                  type="date"
                  required
                  value={formData.loan_date}
                  onChange={(e) =>
                    setFormData({ ...formData, loan_date: e.target.value })
                  }
                  className="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                />
                {fieldErrors.expected_return_date && (
                  <p role="alert" className="mt-1 text-xs text-red-600">{fieldErrors.expected_return_date}</p>
                )}
              </div>

              <div>
                <label htmlFor="loan-notes" className="block text-xs font-semibold text-gray-700 uppercase mb-1">
                  Keterangan / Keperluan
                </label>
                <textarea
                  id="loan-notes"
                  rows={2}
                  placeholder="Contoh: Dipakai untuk kerja lapangan di unit B"
                  value={formData.notes}
                  onChange={(e) =>
                    setFormData({ ...formData, notes: e.target.value })
                  }
                  className="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                />
                {fieldErrors.expected_return_date && (
                  <p role="alert" className="mt-1 text-xs text-red-600">{fieldErrors.expected_return_date}</p>
                )}
              </div>

              <div className="flex justify-end gap-3 pt-4 border-t">
                <button
                  type="button"
                  onClick={() => setIsOpen(false)}
                  className="px-4 py-2 border text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50"
                >
                  Batal
                </button>
                <button
                  type="submit"
                  disabled={isSubmitting || availableAssets.length === 0}
                  className="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 disabled:opacity-50"
                >
                  {isSubmitting ? 'Memproses...' : 'Simpan Pinjaman'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </>
  );
}