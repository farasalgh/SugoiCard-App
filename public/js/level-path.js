// level-path.js (updated)
// - Ensures sand is full-bleed left/right and has a wavy top.
// - Applies sand image to sand-fill if it loads, otherwise falls back to a gradient color.
// - Computes sand height anchored to bottom so it always covers tail of path and spans full width (no padding).
// - Positions mascot above sand via CSS var (--sand-height) that the Blade can consume.

(function () {
  if (typeof window === 'undefined') return;
  var cfg = window.__LEVEL_PATH_CONFIG || {};
  var SAND_SRC = cfg.sandSrc || '/assets/static/pasir.png';
  var viewBoxHeight = cfg.viewBoxHeight || 950;

  var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) {
    var anims = document.querySelectorAll('animateMotion');
    anims.forEach(function (a) {
      try { a.pauseAnimations && a.pauseAnimations(); } catch (e) {}
    });
  }

  function preloadImage(src) {
    return new Promise(function (resolve, reject) {
      var img = new Image();
      img.onload = function () { resolve(img); };
      img.onerror = function () { reject(new Error('failed')); };
      img.src = src;
    });
  }

  function applySandImage(src) {
    var fill = document.getElementById('sand-fill');
    if (!fill) return;
    fill.style.backgroundImage = 'url("' + src + '")';
    fill.style.backgroundSize = 'cover';
    fill.style.backgroundPosition = 'top center';
    fill.style.backgroundRepeat = 'no-repeat';
  }

  function applySandFallback() {
    var fill = document.getElementById('sand-fill');
    if (!fill) return;
    fill.style.backgroundImage = 'linear-gradient(180deg, rgba(243,221,182,0.98), rgba(239,200,130,0.95))';
  }

  function adjustSandHeight() {
    var journey = document.getElementById('level-journey');
    var svg = document.getElementById('level-path-svg');
    var sandOverlay = document.getElementById('sand-overlay');
    if (!journey || !svg || !sandOverlay) return;

    try {
      var journeyRect = journey.getBoundingClientRect();
      var svgRect = svg.getBoundingClientRect();

      var paths = svg.querySelectorAll('path[id^="seg-"]');
      if (!paths.length) {
        // fallback height
        var fallbackHeight = Math.max(110, Math.round(journeyRect.height * 0.30));
        sandOverlay.style.height = fallbackHeight + 'px';
        journey.style.setProperty('--sand-height', fallbackHeight + 'px');
        return;
      }

      var lastPath = paths[paths.length - 1];
      var d = lastPath.getAttribute('d') || '';
      var nums = d.match(/-?\d+(\.\d+)?/g);
      if (!nums || nums.length < 4) {
        var fallbackH = Math.max(110, Math.round(journeyRect.height * 0.30));
        sandOverlay.style.height = fallbackH + 'px';
        journey.style.setProperty('--sand-height', fallbackH + 'px');
        return;
      }

      var bx = parseFloat(nums[nums.length - 2], 10);
      var by = parseFloat(nums[nums.length - 1], 10);

      // convert viewbox Y to pixel coordinate inside svgRect
      var yRatio = svgRect.height / viewBoxHeight;
      var tailYpx = svgRect.top - journeyRect.top + (by * yRatio);

      // small offset so sand covers the end smoothly (in pixels)
      var coverOffsetPx = Math.round(Math.max(8, journeyRect.height * 0.02));
      var desiredSandHeight = Math.ceil(journeyRect.height - tailYpx + coverOffsetPx);

      var minSand = Math.round(journeyRect.height * 0.22);
      var finalSandHeight = Math.min(journeyRect.height, Math.max(minSand, desiredSandHeight));

      sandOverlay.style.position = 'absolute';
      sandOverlay.style.left = '0';
      sandOverlay.style.right = '0';
      sandOverlay.style.bottom = '0';
      sandOverlay.style.width = '100vw';
      sandOverlay.style.height = finalSandHeight + 'px';
      sandOverlay.style.padding = '0';
      sandOverlay.style.margin = '0';
      journey.style.setProperty('--sand-height', finalSandHeight + 'px');

      // also set the svg wave vertical size so its path lines up nicely (optional tweak)
      var wave = document.getElementById('sand-wave');
      if (wave) {
        // keep wave height proportional but small relative to sand
        var waveH = Math.min(80, Math.max(40, Math.round(finalSandHeight * 0.12)));
        wave.style.height = waveH + 'px';
      }
    } catch (err) {
      // fallback: set a reasonable height
      var fallback = Math.max(110, Math.round((document.getElementById('level-journey') || document.body).clientHeight * 0.3));
      sandOverlay.style.height = fallback + 'px';
      journey.style.setProperty('--sand-height', fallback + 'px');
    }
  }

  function init() {
    // ensure sand overlay has no padding and spans full-bleed horizontally
    var sandOverlay = document.getElementById('sand-overlay');
    if (sandOverlay) {
      sandOverlay.style.padding = '0';
      sandOverlay.style.margin = '0';
      sandOverlay.style.left = '0';
      sandOverlay.style.right = '0';
      sandOverlay.style.width = '100vw';
      sandOverlay.style.transform = 'translateX(0)';
    }

    // prefer preload image; if fails apply gradient fallback
    preloadImage(SAND_SRC).then(function () {
      applySandImage(SAND_SRC);
      adjustSandHeight();
    }).catch(function () {
      applySandFallback();
      adjustSandHeight();
    });

    // initial adjust
    adjustSandHeight();
  }

  var resizeTid = null;
  window.addEventListener('load', init);
  window.addEventListener('resize', function () {
    if (resizeTid) clearTimeout(resizeTid);
    resizeTid = setTimeout(function () { adjustSandHeight(); }, 120);
  });
  window.addEventListener('orientationchange', function () {
    if (resizeTid) clearTimeout(resizeTid);
    resizeTid = setTimeout(function () { adjustSandHeight(); }, 220);
  });

  // expose for debug
  window.levelPathAdjustSand = adjustSandHeight;
})();