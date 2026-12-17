import { afterEach, describe, expect, it, vi } from 'vitest';
import { assetLoanSchema, formatDate, getErrorMessage, validateUploadFile } from '../schemas';
import { ApiError, createAbortableRequest, fetchAPI, getApiErrorMessage, getFieldErrors, invalidateApiCache } from '../api';

describe('schemas helpers', () => {
  it('validates a valid asset loan payload', () => {
    const result = assetLoanSchema.safeParse({
      asset_id: 1,
      loan_date: '2026-12-08',
      expected_return_date: '2026-12-10',
      notes: 'Untuk rapat',
    });

    expect(result.success).toBe(true);
  });

  it('rejects return date earlier than loan date and invalid asset_id', () => {
    const result = assetLoanSchema.safeParse({
      asset_id: 0,
      loan_date: '2026-12-10',
      expected_return_date: '2026-12-08',
    });

    expect(result.success).toBe(false);
    if (!result.success) {
      const paths = result.error.issues.map((issue) => issue.path.join('.'));
      expect(paths).toContain('asset_id');
      expect(paths).toContain('expected_return_date');
    }
  });

  it('formats dates and extracts error messages safely', () => {
    expect(formatDate()).toBe('-');
    expect(formatDate('not-a-date')).toBe('not-a-date');
    expect(formatDate('2026-12-08T00:00:00Z')).toContain('2026');
    expect(getErrorMessage(new Error('Gagal'))).toBe('Gagal');
    expect(getErrorMessage('unknown')).toBe('Terjadi kesalahan pada request.');
  });

  it('validates upload file mime type and 2MB size limit', () => {
    expect(validateUploadFile({ type: 'image/png', size: 1024 })).toBeNull();
    expect(validateUploadFile({ type: 'application/pdf', size: 1024 })).toBe('Format file harus JPG atau PNG.');
    expect(validateUploadFile({ type: 'image/jpeg', size: 3 * 1024 * 1024 })).toBe('Ukuran file maksimal 2MB.');
  });
});

describe('api helpers', () => {
  afterEach(() => {
    vi.restoreAllMocks();
  });

  it('formats validation errors from Laravel error envelope', () => {
    const message = getApiErrorMessage(
      {
        message: 'Validation failed',
        errors: {
          stock: ['Stok tidak boleh negatif.'],
        },
      },
      'Fallback'
    );

    expect(message).toBe('stock: Stok tidak boleh negatif.');
    expect(getApiErrorMessage({}, 'Fallback')).toBe('Fallback');
  });

  it('returns parsed payload on 200 and throws formatted error on 422', async () => {
    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValueOnce(
        new Response(JSON.stringify({ success: true, data: [{ id: 1 }] }), {
          status: 200,
          headers: { 'Content-Type': 'application/json' },
        })
      )
    );

    const data = await fetchAPI<{ id: number }[]>('/v1/atks');
    expect(data).toEqual([{ id: 1 }]);

    vi.stubGlobal(
      'fetch',
      vi.fn().mockResolvedValueOnce(
        new Response(
          JSON.stringify({ message: 'Data tidak valid', errors: { qty: ['Minimal 1'] } }),
          { status: 422, headers: { 'Content-Type': 'application/json' } }
        )
      )
    );

    try {
      await fetchAPI('/v1/atk-requests', { method: 'POST' });
      expect.unreachable('Expected ApiError');
    } catch (err) {
      expect(err).toBeInstanceOf(ApiError);
      expect((err as Error).message).toContain('qty: Minimal 1');
      expect(getFieldErrors(err)).toEqual({ qty: 'Minimal 1' });
    }
  });

  it('invalidates cached GET responses after a mutation and supports aborting in-flight requests', async () => {
    invalidateApiCache();
    const fetchMock = vi
      .fn()
      .mockResolvedValueOnce(new Response(JSON.stringify({ data: [{ id: 1, name: 'Lama' }] }), { status: 200 }))
      .mockResolvedValueOnce(new Response(JSON.stringify({ data: { id: 2 } }), { status: 201 }))
      .mockResolvedValueOnce(new Response(JSON.stringify({ data: [{ id: 1, name: 'Lama' }, { id: 2, name: 'Baru' }] }), { status: 200 }));
    vi.stubGlobal('fetch', fetchMock);

    const first = await fetchAPI<{ id: number; name: string }[]>('/v1/categories', { useCache: true });
    expect(first).toHaveLength(1);

    // Cached hit does not call fetch again
    const cached = await fetchAPI<{ id: number; name: string }[]>('/v1/categories', { useCache: true });
    expect(cached).toHaveLength(1);
    expect(fetchMock).toHaveBeenCalledTimes(1);

    // Mutation invalidates cache
    await fetchAPI('/v1/assets', { method: 'POST', body: JSON.stringify({ name: 'Baru' }) });
    const afterMutation = await fetchAPI<{ id: number; name: string }[]>('/v1/categories', { useCache: true });
    expect(afterMutation).toHaveLength(2);
    expect(fetchMock).toHaveBeenCalledTimes(3);

    const { signal, abort } = createAbortableRequest();
    expect(signal.aborted).toBe(false);
    abort();
    expect(signal.aborted).toBe(true);
  });
});
