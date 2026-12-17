import fs from 'node:fs';
import path from 'node:path';
import { describe, expect, it } from 'vitest';

describe('shared/ui presentational boundary', () => {
  it('contains modular UI files without any fetch calls', () => {
    const uiDir = path.resolve(__dirname, '..');
    const files = fs.readdirSync(uiDir).filter((f) => f.endsWith('.ts') || f.endsWith('.tsx'));

    expect(files).toContain('Button.tsx');
    expect(files).toContain('Card.tsx');
    expect(files).toContain('StatusBadge.tsx');

    for (const file of files) {
      const content = fs.readFileSync(path.join(uiDir, file), 'utf8');
      expect(content).not.toMatch(/\bfetch\s*\(/);
      expect(content).not.toContain('fetchAPI');
    }
  });
});
