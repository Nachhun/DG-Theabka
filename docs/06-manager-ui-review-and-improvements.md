

---

## PM Visual Screenshot Review & Polish Pass (2026-12-19)

The Project Manager visually inspected live screenshots across Home, Dashboard, Guests, and the Public Royal Burgundy Card and dispatched the following self-identified UX/UI improvements:

| # | Visual / UX Issue Spotted by PM | Fix Shipped | Verified Result |
| --- | --- | --- | --- |
| 1 | Public Royal Burgundy iframe (`94vh`) showed an awkward white card edge peeking below the dark burgundy hero and the floating RSVP button sat near the right-side music toggle. | Changed iframe to full `100vh` (`h-screen`), moved floating luxury gold/burgundy RSVP pill to `bottom-5 left-5`, and styled `#dg-live-rsvp` in matching warm ivory + royal gold on `#24060c`. | **PASS** (`0` console errors, `x: 20` vs music `x: 1188`) |
| 2 | Home 3D `Khmer Royal Gold` mini-card clipped badge (`WEDDIN...`) and CTA (`Open Invit...`) mid-word, and Home lacked template search. | Added `shortCardLabel()` splitting bilingual `•` strings cleanly inside 3D mini-cards, widened subtitle to prevent Khmer orphan wrap, and added live `Search templates...` filter. | **PASS** (`0` console errors, zero truncation, `"Emerald"` filters cleanly) |
| 3 | Hosts adding 50+ guests had to re-open the `+ Add Guest` modal every single time. | Added **Save & Add Another** button inside Add Guest modal (keeps modal open & clears name/phone for rapid batch entry). | **PASS** (`0` console errors) |
| 4 | Users on `/me` had to open Guests or View Card just to copy their public event link. | Added 1-click **Copy Link** button directly on every order row in `/me`. | **PASS** (`0` console errors) |
