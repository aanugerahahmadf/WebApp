/**
 * Point this Capacitor shell at a Laravel backend.
 *
 *   npm run set:url -- http://10.0.2.2:8000/admin
 *   npm run set:url -- https://dekorasi.example.com/admin
 *
 * Writes the URL to both places that need it:
 *   - capacitor.config.json  -> `server.url`, used by Android and iOS
 *   - src/js/launcher.js      -> `PANEL_URL`, used by the Electron fallback
 *
 * The trailing slash is stripped so `new URL(PANEL_URL)` in the launcher never
 * produces a double slash, and the panel path is preserved as-is.
 */

import { readFileSync, writeFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const appRoot = resolve(dirname(fileURLToPath(import.meta.url)), '..');

const raw = (process.argv[2] ?? '').trim().replace(/\/+$/, '');

if (!raw) {
    console.error('Usage: npm run set:url -- <panel-url>\nExample: npm run set:url -- http://10.0.2.2:8000/admin');

    process.exit(1);
}

let target;
try {
    target = new URL(raw);
} catch {
    console.error(`\`${raw}\` is not a valid URL. Use the full origin plus the panel path, e.g. http://10.0.2.2:8000/admin`);
    process.exit(1);
}

if (target.protocol !== 'https:' && target.protocol !== 'http:') {
    console.error(`\`${raw}\` must use http:// or https://.`);
    process.exit(1);
}

const configPath = resolve(appRoot, 'capacitor.config.json');
const launcherPath = resolve(appRoot, 'src/js/launcher.js');

// ── capacitor.config.json ───────────────────────────────────────────────────
const config = JSON.parse(readFileSync(configPath, 'utf8'));

// Native builds open a translated loading page first. It warms the target
// page while showing progress, then redirects to the exact URL supplied here.
const boot = new URL('/app-loading', target.origin);
boot.searchParams.set('target', `${target.pathname}${target.search}` || '/home');
const bootUrl = boot.toString();

config.server = { ...(config.server ?? {}), url: bootUrl };

// Plain http only works against a dev host; production must be https so the
// WebView gets a secure context (service workers, camera, secure cookies).
const isLocalDev = target.protocol === 'http:';
const host = target.hostname.toLowerCase();
const isLocalHost =
    host === 'localhost' ||
    host === '127.0.0.1' ||
    host === '10.0.2.2' ||
    /^192\.168\.\d{1,3}\.\d{1,3}$/.test(host) ||
    /^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$/.test(host) ||
    /^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/.test(host);

if (isLocalDev && !isLocalHost) {
    console.error('HTTP hanya diizinkan untuk host development lokal/private. Gunakan HTTPS untuk deployment.');
    process.exit(1);
}

config.server.cleartext = isLocalDev;

if (isLocalDev) {
    config.server.androidScheme = 'http';
    config.server.iosScheme = 'http';
} else {
    config.server.androidScheme = 'https';
    config.server.iosScheme = 'https';
}

writeFileSync(configPath, `${JSON.stringify(config, null, 2)}\n`, 'utf8');

// ── src/js/launcher.js ─────────────────────────────────────────────────────
const launcher = readFileSync(launcherPath, 'utf8');
const serializedBootUrl = JSON.stringify(bootUrl);
const updated = launcher.replace(
    /const PANEL_URL = (?:'(?:\\'|[^'])*'|"(?:\\"|[^"])*");/,
    () => `const PANEL_URL = ${serializedBootUrl};`,
);

if (updated === launcher) {
    console.error('Could not find `const PANEL_URL = ...` in src/js/launcher.js — update it by hand.');

    process.exit(1);
}

writeFileSync(launcherPath, updated, 'utf8');

console.log(`Panel URL set to ${raw}`);
console.log(`Native boot URL: ${bootUrl}`);
console.log(isLocalDev
    ? 'Cleartext http enabled — fine for a LAN/emulator dev host only.'
    : 'https enforced.');
console.log('Next: npm run build && npx cap sync');
