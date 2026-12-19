/**
 * DG Invitation Universal Template Bridge (dg-bridge.js)
 * Include <script src="/templates/dg-bridge.js"></script> before </body> in any Admin-uploaded HTML template
 * to automatically support:
 *  - Personalized guest name banner (?guest=...)
 *  - Couple names, ceremony date, venue, and Groom/Bride parents (?host=..., ?date=..., ?venue=..., ?gf=..., ?gm=..., ?bf=..., ?bm=...)
 *  - Direct photo replacement (?gallery=url1,url2,...) for [data-dg-slot="hero|story|closing|gallery"] or standard template classes
 *  - Live RSVP submission sync back to /api/invite/:slug/rsvp
 */
(function () {
  if (window.__DG_BRIDGE_LOADED__) return;
  window.__DG_BRIDGE_LOADED__ = true;

  var params = new URLSearchParams(window.location.search);
  var guest = params.get('guest');
  var host = params.get('host');
  var date = params.get('date');
  var venue = params.get('venue');
  var slug = params.get('slug');
  var token = params.get('token');
  var gf = params.get('gf');
  var gm = params.get('gm');
  var bf = params.get('bf');
  var bm = params.get('bm');
  var galleryParam = params.get('gallery');

  // 1. Guest Name Replacement
  if (guest) {
    document.querySelectorAll('[data-dg-field="guest"], #dg-guest-name').forEach(function (el) {
      el.textContent = guest;
    });
    var guestBanner = document.getElementById('dg-guest-banner');
    if (guestBanner) guestBanner.style.display = 'block';
  }

  // 2. Host / Couple Names, Date & Venue
  if (host) {
    document.querySelectorAll('[data-dg-field="host"], .hero-names-script, .thankyou-names-script, .photo-overlay-names, .footer-names').forEach(function (el) {
      el.textContent = host;
    });
  }
  if (date) {
    document.querySelectorAll('[data-dg-field="date"], .hero-date-num, .thankyou-date, .photo-overlay-date').forEach(function (el) {
      el.textContent = date;
    });
  }
  if (venue) {
    document.querySelectorAll('[data-dg-field="venue"], .hero-date-city').forEach(function (el) {
      el.textContent = venue;
    });
  }

  // 3. Parents Info (មាតាបិតាទាំងសងខាង)
  if (gf || gm || bf || bm) {
    if (gf) document.querySelectorAll('[data-dg-field="groomFather"], #dg-gf').forEach(function (el) { el.textContent = gf; });
    if (gm) document.querySelectorAll('[data-dg-field="groomMother"], #dg-gm').forEach(function (el) { el.textContent = gm; });
    if (bf) document.querySelectorAll('[data-dg-field="brideFather"], #dg-bf').forEach(function (el) { el.textContent = bf; });
    if (bm) document.querySelectorAll('[data-dg-field="brideMother"], #dg-bm').forEach(function (el) { el.textContent = bm; });
    var parentsBanner = document.getElementById('dg-parents-banner');
    if (parentsBanner) parentsBanner.style.display = 'block';
  }

  // 4. Direct Photo Replacement
  if (galleryParam) {
    var imgs = galleryParam.split(',').map(function (s) { return s.trim(); }).filter(Boolean);
    if (imgs.length) {
      var coupleLabel = host || 'Our Wedding';
      document.querySelectorAll('[data-dg-slot="hero"], .hero-img').forEach(function (el) {
        if (el.tagName === 'IMG') {
          el.src = imgs[0];
          el.alt = coupleLabel + ' Cover';
        }
      });
      document.querySelectorAll('[data-dg-slot="story"], img[src*="story_couple"]').forEach(function (el) {
        if (el.tagName === 'IMG') {
          el.src = imgs[1] || imgs[0];
          el.alt = coupleLabel + ' Story';
        }
      });
      document.querySelectorAll('[data-dg-slot="closing"], img[src*="closing_silhouette"]').forEach(function (el) {
        if (el.tagName === 'IMG') {
          el.src = imgs[imgs.length - 1];
          el.alt = coupleLabel + ' Closing';
        }
      });
      var galleryNodes = Array.prototype.slice.call(document.querySelectorAll('[data-dg-slot="gallery"], .gallery-item'));
      galleryNodes.forEach(function (node, idx) {
        if (idx < imgs.length) {
          node.style.display = '';
          if (node.hasAttribute('data-full')) node.setAttribute('data-full', imgs[idx]);
          var imgEl = node.tagName === 'IMG' ? node : node.querySelector('img');
          if (imgEl) {
            imgEl.src = imgs[idx];
            imgEl.alt = coupleLabel + ' Memory ' + (idx + 1);
          }
        } else {
          node.style.display = 'none';
        }
      });
    }
  }

  // 5. Automatic RSVP Sync back to DG Invitation API
  if (slug && token) {
    var rsvpForm = document.getElementById('rsvp-form') || document.querySelector('form[data-dg-rsvp], form');
    if (rsvpForm && !rsvpForm.__dgBound) {
      rsvpForm.__dgBound = true;
      rsvpForm.addEventListener('submit', function () {
        var wishEl = rsvpForm.querySelector('textarea');
        var countEl = rsvpForm.querySelector('select, input[type="number"]');
        var declinedEl = rsvpForm.querySelector('input[value*="no"]:checked, input[value*="decline"]:checked');
        fetch('/api/invite/' + encodeURIComponent(slug) + '/rsvp', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            token: token,
            attendance: declinedEl ? 'declined' : 'attending',
            guestsCount: countEl ? Number(countEl.value || 1) : 1,
            wishMessage: wishEl ? String(wishEl.value || '') : ''
          })
        }).catch(function () {});
      });
    }
  }
})();
