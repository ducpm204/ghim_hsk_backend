import assert from 'node:assert/strict';
import { registerHooks } from 'node:module';
import { test } from 'node:test';
import { createElement } from 'react';
import { renderToString } from 'react-dom/server';
import { App } from '@inertiajs/react';

registerHooks({
  resolve(specifier, context, nextResolve) {
    if (specifier.startsWith('.') && !/\.[a-z]+$/i.test(specifier)) {
      return nextResolve(`${specifier}.ts`, context);
    }
    return nextResolve(specifier, context);
  },
});

const { formatDateTime } = await import('../../resources/js/utils/date.ts');
const { validate } = await import('../../resources/js/utils/validation.ts');
const { setLocale, useTranslation } = await import('../../resources/js/utils/i18n.ts');

test('admin dates use day/month/year and 24-hour time with seconds', () => {
  assert.equal(formatDateTime('2026-11-05T07:30:00Z'), '05/11/2026 14:30:00');
  assert.equal(formatDateTime('2026-01-01T17:00:09Z'), '02/01/2026 00:00:09');
  assert.equal(formatDateTime(null), '—');
  assert.equal(formatDateTime('invalid'), '—');
});

test('SSR locale and translations come from the page, not mutable browser preferences', () => {
  function LocaleProbe() {
    const { locale, t } = useTranslation();
    return createElement('span', null, `${locale}: ${t('auth.loginTitle')}`);
  }
  const render = (locale) => renderToString(createElement(App, {
    initialPage: { component: 'Probe', props: { locale }, url: '/admin/login', version: null },
    initialComponent: LocaleProbe,
    resolveComponent: () => LocaleProbe,
  }));
  setLocale('en');
  assert.equal(render('ja'), '<span>ja: ログイン</span>');
  setLocale('ja');
  assert.equal(render('en'), '<span>en: Sign In</span>');
  assert.equal(render('vi'), '<span>vi: Đăng nhập</span>');
});

test('username validation reports missing and short values', () => {
  setLocale('en');
  assert.deepEqual(validate({ user_name: '' }, { user_name: 'required|min:3|max:255' }), { user_name: 'Please enter a username.' });
  assert.deepEqual(validate({ user_name: 'ab' }, { user_name: 'required|min:3' }), { user_name: 'Enter at least 3 characters.' });
});

test('length errors use the actual rule limit and count Unicode characters', () => {
  setLocale('vi');
  assert.deepEqual(validate({ email: 'a'.repeat(51) }, { email: 'max:50' }), { email: 'Nhập tối đa 50 ký tự.' });
  assert.deepEqual(validate({ password: 'a'.repeat(256) }, { password: 'max:255' }), { password: 'Nhập tối đa 255 ký tự.' });
  assert.deepEqual(validate({ user_name: '𠀀𠀁𠀂' }, { user_name: 'min:3|max:3' }), {});
  assert.deepEqual(validate({ first_name: 'a'.repeat(51) }, { first_name: 'max:50' }), { first_name: 'Nhập tối đa 50 ký tự.' });
});

test('confirmation errors stay localized and valid long passwords pass', () => {
  setLocale('en');
  assert.deepEqual(validate({ password: 'a'.repeat(100) }, { password: 'required|min:8|max:255' }), {});
  assert.deepEqual(validate({ password: 'password', password_confirmation: 'different' }, { password: 'confirmed' }), { password: 'The password confirmation does not match.' });
});
