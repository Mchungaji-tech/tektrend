/* Bot challenge solver for Tektrend public forms.
 * Finds a number (nonce) so that SHA-256(prefix + ":" + nonce) starts with N zero hex digits.
 * Uses a small pure-JS SHA-256 so it works on both http and https.
 */
(function () {
  'use strict';

  var K = [
    0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
    0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
    0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
    0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
    0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
    0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
    0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
    0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2
  ];

  function rotr(x, n) { return (x >>> n) | (x << (32 - n)); }

  /* Returns the first 8 hex digits of SHA-256 for a short ASCII string. */
  function sha256Head(ascii) {
    var H0 = 0x6a09e667, H1 = 0xbb67ae85, H2 = 0x3c6ef372, H3 = 0xa54ff53a,
        H4 = 0x510e527f, H5 = 0x9b05688c, H6 = 0x1f83d9ab, H7 = 0x5be0cd19;
    var msg = [], i, off;
    for (i = 0; i < ascii.length; i++) { msg.push(ascii.charCodeAt(i) & 255); }
    var bitLen = msg.length * 8;
    msg.push(0x80);
    while (msg.length % 64 !== 56) { msg.push(0); }
    msg.push(0, 0, 0, 0);
    msg.push((bitLen >>> 24) & 255, (bitLen >>> 16) & 255, (bitLen >>> 8) & 255, bitLen & 255);

    var w = new Array(64);
    for (off = 0; off < msg.length; off += 64) {
      for (i = 0; i < 16; i++) {
        w[i] = (msg[off + i * 4] << 24) | (msg[off + i * 4 + 1] << 16) | (msg[off + i * 4 + 2] << 8) | msg[off + i * 4 + 3];
      }
      for (i = 16; i < 64; i++) {
        var x = w[i - 15], y = w[i - 2];
        var s0 = (rotr(x, 7) ^ rotr(x, 18) ^ (x >>> 3)) | 0;
        var s1 = (rotr(y, 17) ^ rotr(y, 19) ^ (y >>> 10)) | 0;
        w[i] = (w[i - 16] + s0 + w[i - 7] + s1) | 0;
      }
      var a = H0, b = H1, c = H2, d = H3, e = H4, f = H5, g = H6, h = H7;
      for (i = 0; i < 64; i++) {
        var S1 = (rotr(e, 6) ^ rotr(e, 11) ^ rotr(e, 25)) | 0;
        var ch = ((e & f) ^ (~e & g)) | 0;
        var t1 = (h + S1 + ch + K[i] + w[i]) | 0;
        var S0 = (rotr(a, 2) ^ rotr(a, 13) ^ rotr(a, 22)) | 0;
        var maj = ((a & b) ^ (a & c) ^ (b & c)) | 0;
        var t2 = (S0 + maj) | 0;
        h = g; g = f; f = e; e = (d + t1) | 0;
        d = c; c = b; b = a; a = (t1 + t2) | 0;
      }
      H0 = (H0 + a) | 0; H1 = (H1 + b) | 0; H2 = (H2 + c) | 0; H3 = (H3 + d) | 0;
      H4 = (H4 + e) | 0; H5 = (H5 + f) | 0; H6 = (H6 + g) | 0; H7 = (H7 + h) | 0;
    }
    return ('00000000' + (H0 >>> 0).toString(16)).slice(-8);
  }

  function findNonce(prefix, difficulty) {
    var target = '';
    for (var t = 0; t < difficulty; t++) { target += '0'; }
    for (var n = 0; n < 20000000; n++) {
      if (sha256Head(prefix + ':' + n).slice(0, difficulty) === target) {
        return String(n);
      }
    }
    return '';
  }

  function setupToken(tok) {
    var form = tok.form;
    if (!form) { return; }
    var nonce = form.querySelector('input[name="bot_nonce"]');
    if (!nonce) { return; }
    var prefix = tok.getAttribute('data-bc-prefix') || '';
    var difficulty = parseInt(tok.getAttribute('data-bc-diff') || '3', 10);
    if (!prefix || !difficulty) { return; }

    // A form with this token needs JavaScript to pass
    form.setAttribute('data-bc-armed', '1');

    // If the user submits before the nonce is ready, solve it right then.
    form.addEventListener('submit', function (ev) {
      if (!nonce.value) {
        var n = findNonce(prefix, difficulty);
        if (n !== '') {
          nonce.value = n;
        } else {
          ev.preventDefault();
          return;
        }
      }
    });

    // Solve in small chunks so the page stays responsive.
    var n = 0;
    var target = '';
    for (var t = 0; t < difficulty; t++) { target += '0'; }
    function step() {
      var end = n + 1500;
      for (; n < end; n++) {
        if (sha256Head(prefix + ':' + n).slice(0, difficulty) === target) {
          nonce.value = String(n);
          return;
        }
      }
      if (n < 20000000) {
        setTimeout(step, 0);
      }
    }
    step();
  }

  function init() {
    var tokens = document.querySelectorAll('input[name="bot_token"][data-bc-prefix]');
    for (var i = 0; i < tokens.length; i++) { setupToken(tokens[i]); }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  // Exposed for testing/debugging
  if (typeof window !== 'undefined') {
    window.botChallenge = { sha256Head: sha256Head, findNonce: findNonce };
  }
})();
