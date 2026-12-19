<?php

namespace Database\Seeders;

use App\Models\InvitationTemplate;
use Illuminate\Database\Seeder;

class TemplateCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $coversDir = base_path('../frontend/public/templates/covers');
        $availableCovers = [];
        if (is_dir($coversDir)) {
            $files = glob($coversDir.DIRECTORY_SEPARATOR.'tpl-*.jpg') ?: [];
            sort($files);
            foreach ($files as $f) {
                if (filesize($f) > 5000) {
                    $availableCovers[] = '/templates/covers/'.basename($f);
                }
            }
        }
        // Fallback to local royal-burgundy curated assets if any cover failed download
        $fallbackCovers = [
            '/templates/royal-burgundy/assets/img/hero_couple.webp',
            '/templates/royal-burgundy/assets/img/mountain_sunset.webp',
            '/templates/royal-burgundy/assets/img/story_couple.webp',
            '/templates/royal-burgundy/assets/img/closing_silhouette.webp',
        ];
        if (count($availableCovers) === 0) {
            $availableCovers = $fallbackCovers;
        }

        $pickCover = function (int $idx) use ($availableCovers): string {
            return $availableCovers[$idx % count($availableCovers)];
        };

        $sections = [
            'envelopeIntro' => true,
            'countdown' => true,
            'schedule' => true,
            'googleMap' => true,
            'rsvp' => true,
            'khqrGift' => true,
        ];

        // ============================================================
        // 1) 20 KHMER LUXURY TEMPLATES (Category: Khmer Luxury)
        // ============================================================
        $khmerTemplates = [
            ['royal-burgundy-luxury-suite', 'Royal Burgundy Luxury Suite', 'Full 11-section luxury burgundy & royal gold Khmer wedding suite with hero photo, love story, parents & lightbox gallery.', '#4A0711', '#FDF9F1', '#CBA243', '#4A0711', '#2B1418', 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • ROYAL WEDDING', 'បើកធៀបដ៏ប្រណីត • Open Luxury Suite', '/templates/royal-burgundy/index.html', '/templates/royal-burgundy/assets/img/hero_couple.webp'],
            ['khmer-royal-gold', 'Khmer Royal Gold', 'Classic warm ivory canvas with royal Khmer gold accents and formal serif typography.', '#FAF6F0', '#FFFFFF', '#B8860B', '#7C2D12', '#1C1917', 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • WEDDING', 'បើកធៀបអញ្ជើញ • Open Card', '', null],
            ['angkor-emerald-royal', 'Angkor Emerald Royal', 'Deep emerald palace palette with Khmer royal gold ornaments for luxury evening banquets.', '#063B2C', '#FCFBF7', '#D4AF37', '#064E3B', '#1E293B', 'សិរីមង្គលអង្គរមរកត • ANGKOR ROYAL', 'បើកធៀបអញ្ជើញ • Open Royal Card', '', null],
            ['phnom-penh-palace-crimson', 'Phnom Penh Palace Crimson', 'Regal Cambodian crimson silk inspired by Phnom Penh Royal Palace ceremonial banners.', '#5C0B16', '#FFFDF8', '#D9A441', '#6E0D1B', '#261417', 'ព្រះបរមរាជវាំង • PALACE CRIMSON', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['golden-lotus-blossom', 'Golden Lotus Blossom', 'Sacred golden lotus palette blending soft cream silk and antique temple gold.', '#FBF5E9', '#FFFFFF', '#C69214', '#854D0E', '#292524', 'ផ្កាឈូកមាសសិរីមង្គល • GOLDEN LOTUS', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['apsara-silk-ivory', 'Apsara Silk Ivory', 'Handwoven Khmer golden silk aesthetic with refined ivory surfaces and delicate filigree.', '#F7F1E5', '#FFFFFF', '#A97C2A', '#5B3A12', '#231F20', 'សូត្រអប្សរា • APSARA SILK', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['mekong-sunset-gold', 'Mekong Sunset Gold', 'Warm amber-gold twilight tones inspired by golden hour over the Mekong riverfront.', '#3D1A0F', '#FFFBF2', '#E09F3E', '#7F2E14', '#231815', 'អស្តង្គតមេគង្គ • MEKONG GOLD', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['silver-pagoda-elegance', 'Silver Pagoda Elegance', 'Timeless silver-champagne and temple gold framing for distinguished family weddings.', '#F4F5F7', '#FFFFFF', '#9A7B2C', '#334155', '#0F172A', 'វត្តព្រះកែវមរកត • SILVER PAGODA', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['khmer-ruby-heritage', 'Khmer Ruby Heritage', 'Deep ruby red and heirloom gold crafted for grand traditional Khmer ceremonies.', '#640D14', '#FFF9F5', '#D4A017', '#800F2F', '#2B1418', 'ត្បូងទទឹមខ្មែរ • RUBY HERITAGE', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['bayon-sandstone-gold', 'Bayon Sandstone Gold', 'Warm ancient sandstone beige paired with luminous temple gold accents.', '#F3ECE1', '#FFFFFF', '#B68938', '#5C4422', '#26211B', 'ប្រាសាទបាយ័ន • BAYON GOLD', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['pailin-sapphire-royal', 'Pailin Sapphire Royal', 'Precious Pailin sapphire navy with gleaming gold borders for formal evening receptions.', '#0B1E3D', '#F8FAFC', '#D4AF37', '#1E3A8A', '#0F172A', 'ត្បូងកណ្តៀងប៉ៃលិន • SAPPHIRE ROYAL', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['champa-flower-ivory', 'Champa Flower Ivory', 'Fragrant frangipani cream and honey gold designed for graceful daytime ceremonies.', '#FDF9EE', '#FFFFFF', '#C58F2B', '#6B4214', '#2A2118', 'ផ្កាចំប៉ាសិរីមង្គល • CHAMPA IVORY', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['rumduol-royal-cream', 'Rumduol Royal Cream', 'Cambodia’s national Rumduol flower tones in soft buttercream and noble bronze-gold.', '#FBF7EC', '#FFFFFF', '#B58428', '#6D4512', '#272017', 'ផ្ការំដួលសិរីមង្គល • RUMDUOL CREAM', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['krama-velvet-burgundy', 'Krama Velvet Burgundy', 'Rich woven velvet burgundy and heritage gold honoring Cambodian craftsmanship.', '#430A18', '#FDF8F4', '#CFA049', '#6B1228', '#241217', 'ក្រមាសូត្ររាជវង្ស • KRAMA VELVET', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['koh-pich-grand-ballroom', 'Koh Pich Grand Ballroom', 'Chandelier champagne and obsidian gold built for 1,000-guest Koh Pich banquets.', '#1C1917', '#FFFDF7', '#D4AF37', '#78350F', '#1C1917', 'កោះពេជ្រដ៏ប្រណីត • GRAND BALLROOM', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['khmer-engagement-rose', 'Khmer Engagement Rose', 'Soft ceremonial rose-gold and ivory tailored for Khmer engagement (ពិធីភ្ជាប់ពាក្យ).', '#FFF5F6', '#FFFFFF', '#C06C84', '#881337', '#2A181D', 'ពិធីភ្ជាប់ពាក្យ • KHMER ENGAGEMENT', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['khmer-housewarming-blessing', 'Khmer Housewarming Blessing', 'Auspicious saffron-gold and warm cream crafted for Khmer housewarming blessings.', '#FEF9EC', '#FFFFFF', '#D97706', '#92400E', '#292524', 'ពិធីឡើងគេហដ្ឋានថ្មី • HOUSEWARMING', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['banteay-srei-pink-stone', 'Banteay Srei Pink Stone', 'Delicate rose-sandstone inspired by the carved citadel of Banteay Srei.', '#FDF2F0', '#FFFFFF', '#B4655A', '#7A352E', '#291D1C', 'បន្ទាយស្រីផ្កាឈូក • BANTEAY SREI', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['preah-vihear-golden-horizon', 'Preah Vihear Golden Horizon', 'Majestic mountain-gold and deep teak tones evoking serene highland grandeur.', '#2C1E14', '#FCF9F2', '#D4A243', '#6E471B', '#231A14', 'ព្រះវិហារមាស • GOLDEN HORIZON', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
            ['siem-reap-royal-silk', 'Siem Reap Royal Silk', 'Lustrous golden-olive silk and warm pearl crafted for Siem Reap destination weddings.', '#263324', '#FAF9F4', '#C8A24A', '#3B4F37', '#1E241D', 'សូត្រសៀមរាប • SIEM REAP SILK', 'បើកធៀបអញ្ជើញ • Open Invitation', '', null],
        ];

        // ============================================================
        // 2) 20 MODERN & GLOBAL TEMPLATES (Category: Modern & Global)
        // ============================================================
        $globalTemplates = [
            ['modern-minimal-ivory', 'Modern Minimal Ivory', 'Clean editorial layout with deep royal slate tones and modern minimalist framing.', '#F8FAFC', '#FFFFFF', '#1D4ED8', '#0F172A', '#0F172A', 'YOU ARE CORDIALLY INVITED', 'Open Invitation', 'modern-minimal', 'minimal-line'],
            ['romantic-floral-blush', 'Romantic Floral Blush', 'Soft rose-blush theme crafted for engagements, garden receptions, and celebrations.', '#FFF5F7', '#FFFFFF', '#BE185D', '#831843', '#1F2937', 'SAVE THE DATE • CELEBRATION', 'View Invitation', 'romantic-floral', 'floral-blush'],
            ['parisian-champagne-couture', 'Parisian Champagne Couture', 'Haute-couture champagne silk and fine charcoal typography inspired by Paris.', '#FAF7F2', '#FFFFFF', '#B08D57', '#3F3A34', '#1F1D1B', 'INVITATION DE MARIAGE • PARIS', 'Open Couture Card', 'modern-minimal', 'minimal-line'],
            ['tuscan-olive-linen', 'Tuscan Olive & Linen', 'Organic Italian countryside olive green paired with warm textured linen cream.', '#F5F6F0', '#FFFFFF', '#556B2F', '#2F3E1B', '#1F2419', 'TUSCAN GARDEN WEDDING', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['amalfi-coastal-azure', 'Amalfi Coastal Azure', 'Mediterranean azure blue and sun-bleached white for seaside destination weddings.', '#F0F7FF', '#FFFFFF', '#0369A1', '#0C4A6E', '#0F172A', 'AMALFI COAST CELEBRATION', 'Open Invitation', 'modern-minimal', 'minimal-line'],
            ['tokyo-sakura-blossom', 'Tokyo Sakura Blossom', 'Airy cherry blossom pink and soft ink slate for spring weddings and engagements.', '#FFF6F8', '#FFFFFF', '#DB2777', '#9D174D', '#272025', 'SAKURA SPRING WEDDING', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['midnight-velvet-gala', 'Midnight Velvet Gala', 'Dramatic midnight indigo and luminous gold for luxury evening galas and VIP dinners.', '#0F172A', '#FFFFFF', '#D4AF37', '#1E293B', '#0F172A', 'BLACK TIE EVENING GALA', 'Open VIP Pass', 'modern-minimal', 'khmer-gold'],
            ['venetian-gold-masquerade', 'Venetian Gold Masquerade', 'Opulent Venetian gold and espresso velvet for unforgettable gala nights.', '#1E1410', '#FCF9F2', '#D4AF37', '#5C3A1E', '#1E1410', 'GRAND VENETIAN GALA', 'Open Invitation', 'khmer-royal', 'khmer-gold'],
            ['botanical-sage-garden', 'Botanical Sage Garden', 'Fresh eucalyptus sage and botanical white for outdoor garden weddings.', '#F2F7F4', '#FFFFFF', '#2F7A59', '#14532D', '#1C2621', 'GARDEN CELEBRATION', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['rose-quartz-romance', 'Rose Quartz Romance', 'Ethereal blush quartz and warm rose-gold tailored for modern romantic couples.', '#FDF2F8', '#FFFFFF', '#C026D3', '#701A75', '#271A29', 'TOGETHER FOREVER', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['nordic-pearl-minimal', 'Nordic Pearl Minimal', 'Scandinavian architectural white, cool pearl gray, and crisp modern typography.', '#F8FAFC', '#FFFFFF', '#475569', '#0F172A', '#0F172A', 'MINIMALIST CELEBRATION', 'Open Invitation', 'modern-minimal', 'minimal-line'],
            ['sunset-terracotta-boho', 'Sunset Terracotta Boho', 'Warm burnt terracotta and desert sand tones for chic bohemian weddings.', '#FDF5F0', '#FFFFFF', '#C2410C', '#7C2D12', '#291D18', 'BOHEMIAN SUNSET WEDDING', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['lavender-provence-dream', 'Lavender Provence Dream', 'French lavender violet and soft ivory inspired by summer fields in Provence.', '#F7F5FF', '#FFFFFF', '#7C3AED', '#4C1D95', '#1F1B2E', 'PROVENCE FLORAL WEDDING', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['black-tie-diamond-vip', 'Black Tie Diamond VIP', 'Monochrome obsidian, crisp ivory, and platinum accents for exclusive VIP events.', '#111827', '#FFFFFF', '#374151', '#111827', '#111827', 'EXCLUSIVE VIP INVITATION', 'Open VIP Card', 'modern-minimal', 'minimal-line'],
            ['golden-hour-vineyard', 'Golden Hour Vineyard', 'Warm merlot wine and sunlit wheat gold crafted for vineyard receptions.', '#FBF4F4', '#FFFFFF', '#9F1239', '#4C0519', '#241418', 'VINEYARD CELEBRATION', 'Open Invitation', 'khmer-royal', 'khmer-gold'],
            ['white-orchid-conservatory', 'White Orchid Conservatory', 'Pure orchid white and soft champagne for timeless glasshouse weddings.', '#FAFAFA', '#FFFFFF', '#A16207', '#422006', '#1C1917', 'ORCHID CONSERVATORY', 'Open Invitation', 'modern-minimal', 'floral-blush'],
            ['coral-garden-soiree', 'Coral Garden Soirée', 'Joyful coral peach and soft cream for vibrant engagements and bridal showers.', '#FFF5F2', '#FFFFFF', '#EA580C', '#9A3412', '#291B17', 'CELEBRATION SOIRÉE', 'Open Invitation', 'romantic-floral', 'floral-blush'],
            ['royal-navy-champagne', 'Royal Navy & Champagne', 'Crisp maritime navy and warm champagne gold for classic formal weddings.', '#EFF4FA', '#FFFFFF', '#1E40AF', '#172554', '#0F172A', 'FORMAL WEDDING INVITATION', 'Open Invitation', 'modern-minimal', 'khmer-gold'],
            ['birthday-gold-confetti', 'Birthday Gold Confetti', 'Festive champagne gold and starry midnight tones for milestone birthday parties.', '#FFFBEB', '#FFFFFF', '#D97706', '#78350F', '#1C1917', 'HAPPY BIRTHDAY CELEBRATION', 'Open Party Invite', 'modern-minimal', 'khmer-gold'],
            ['executive-corporate-gala', 'Executive Corporate Gala', 'Refined slate blue and metallic gold built for annual awards and corporate launches.', '#F1F5F9', '#FFFFFF', '#0F4C81', '#0B2545', '#0F172A', 'EXECUTIVE GALA & AWARDS', 'Open Event Pass', 'modern-minimal', 'minimal-line'],
        ];

        // ============================================================
        // 3) 10 SPECIAL 3D ANIMATED "OPEN THE DOOR" TEMPLATES (Category: 3D Door Reveal)
        // ============================================================
        $doorTemplates = [
            ['3d-door-angkor-palace', '3D Royal Angkor Palace Doors', 'Interactive 3D double palace doors in royal Khmer gold that swing open to reveal the couple portrait.', '#3B0A14', '#FDF9F1', '#D4AF37', '#5C1120', '#2B1418', 'ទ្វារប្រាសាទអង្គរ 3D • ROYAL DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Palace Doors', 'angkor-palace'],
            ['3d-door-golden-lotus', '3D Golden Lotus Sanctuary Doors', '3D carved golden-lotus sanctuary doors opening with a warm golden light burst.', '#4A2C0A', '#FFFDF7', '#E0A82E', '#6B3E0E', '#291E12', 'ទ្វារផ្កាឈូកមាស 3D • LOTUS DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Lotus Doors', 'royal-gold'],
            ['3d-door-crimson-velvet', '3D Crimson Velvet Grand Doors', 'Luxury royal crimson velvet double doors with gleaming golden handles and 3D swing reveal.', '#540814', '#FFFBF7', '#CBA243', '#7A0D1E', '#2B1418', 'ទ្វារវាំងននក្រហម 3D • CRIMSON DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Grand Doors', 'burgundy-silk'],
            ['3d-door-emerald-palace', '3D Emerald Palace Gates', 'Deep Angkor emerald 3D double doors framed in 24k gold filigree for royal evening weddings.', '#052E22', '#FCFBF7', '#D4AF37', '#065F46', '#1E293B', 'ទ្វារមរកតរាជវង្ស 3D • EMERALD GATES', 'បើកទ្វារធៀបអញ្ជើញ • Open Emerald Gates', 'emerald-velvet'],
            ['3d-door-parisian-chateau', '3D Parisian Ivory Chateau Doors', 'Classic French chateau ivory & champagne double doors with smooth 3D perspective opening.', '#3A322B', '#FFFFFF', '#C6A15B', '#574B40', '#1F1D1B', 'ទ្វារប៉ារីស 3D • CHATEAU DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Chateau Doors', 'floral-ivory'],
            ['3d-door-sakura-pavilion', '3D Sakura Garden Pavilion Doors', 'Romantic rose-blush & gold 3D pavilion doors that part to reveal your pre-wedding portrait.', '#5B1230', '#FFF8FA', '#E18AAA', '#831843', '#271820', 'ទ្វារសួនសាគូរ៉ា 3D • SAKURA DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Garden Doors', 'floral-ivory'],
            ['3d-door-midnight-gala', '3D Midnight Gold Gala Doors', 'Dramatic midnight obsidian & gilded gold double doors crafted for grand VIP celebrations.', '#0B1120', '#FFFFFF', '#EAB308', '#1E293B', '#0F172A', 'ទ្វារមាសរាត្រី 3D • MIDNIGHT DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Gala Doors', 'royal-gold'],
            ['3d-door-rose-archway', '3D Rose Garden Archway Doors', 'Enchanted garden rose & antique gold 3D doors swinging open to a floral wedding showcase.', '#4C1023', '#FFF9FA', '#D9779B', '#7A1C3A', '#29151C', 'ទ្វារសួនផ្កាកុលាប 3D • ROSE DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Rose Doors', 'burgundy-silk'],
            ['3d-door-sapphire-court', '3D Sapphire Royal Court Doors', 'Pailin sapphire blue & brushed gold 3D palace doors designed for formal evening banquets.', '#0A1936', '#F8FAFC', '#D4AF37', '#1E3A8A', '#0F172A', 'ទ្វារកណ្តៀងខៀវ 3D • SAPPHIRE DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Court Doors', 'royal-gold'],
            ['3d-door-diamond-ballroom', '3D Diamond Ballroom Grand Doors', 'Signature Koh Pich diamond-and-gold 3D grand ballroom doors with dramatic reveal lighting.', '#1E1B18', '#FFFDF9', '#D4AF37', '#44403C', '#1C1917', 'ទ្វារពេជ្រដ៏ប្រណីត 3D • BALLROOM DOORS', 'បើកទ្វារធៀបអញ្ជើញ • Open Ballroom Doors', 'angkor-palace'],
        ];

        $coverIndex = 0;

        $khmerThemeStyles = ['crimson', 'ivory', 'royal-emerald', 'wine', 'ivory-rose-gold', 'ivory', 'wine', 'pastel', 'crimson', 'ivory', 'midnight-gala', 'ivory', 'ivory', 'wine', 'midnight-gala', 'ivory-rose-gold', 'ivory', 'ivory-rose-gold', 'wine', 'royal-emerald'];
        $khmerCovers = ['standard', 'wax-seal', 'book-flip', 'envelope-flap', 'photo-arch', 'wax-seal', 'book-flip', 'curtain-ribbon', 'envelope-flap', 'photo-arch', 'book-flip', 'wax-seal', 'standard', 'book-flip', 'curtain-ribbon', 'wax-seal', 'photo-arch', 'envelope-flap', 'book-flip', 'standard'];
        $khmerGalleries = ['ornate-frame', 'masonry-arch', 'ornate-frame', 'ornate-frame', 'masonry-arch', 'polaroid-tape', 'ornate-frame', 'editorial-grid', 'ornate-frame', 'masonry-arch', 'ornate-frame', 'polaroid-tape', 'masonry-arch', 'ornate-frame', 'editorial-grid', 'polaroid-tape', 'editorial-grid', 'masonry-arch', 'ornate-frame', 'ornate-frame'];
        $khmerParticles = ['gold-petals', 'gold-petals', 'sparkles', 'gold-petals', 'hearts', 'gold-petals', 'sparkles', 'sparkles', 'gold-petals', 'gold-petals', 'sparkles', 'hearts', 'gold-petals', 'gold-petals', 'sparkles', 'sakura', 'gold-petals', 'sakura', 'sparkles', 'gold-petals'];

        $curatedOverrides = [
            'tuscan-olive-linen' => '/templates/covers/curated/wedding-white-roses.jpg',
            'botanical-sage-garden' => '/templates/covers/curated/wedding-hydrangea.jpg',
            'modern-minimal-ivory' => '/templates/covers/curated/wedding-white-roses.jpg',
            'romantic-floral-blush' => '/templates/covers/curated/sakura-pink.jpg',
            'tokyo-sakura-blossom' => '/templates/covers/curated/sakura-pink.jpg',
            'rose-quartz-romance' => '/templates/covers/curated/wedding-magenta-bouquet.jpg',
            'sunset-terracotta-boho' => '/templates/covers/curated/wedding-sunset-couple.jpg',
            'golden-hour-vineyard' => '/templates/covers/curated/wedding-sunset-couple.jpg',
            'khmer-royal-gold' => '/templates/covers/curated/cambodia-wedding.jpg',
            'white-orchid-conservatory' => '/templates/covers/curated/wedding-white-roses.jpg',
            'coral-garden-soiree' => '/templates/covers/curated/wedding-hydrangea.jpg',
        ];

        foreach ($khmerTemplates as $i => $t) {
            [$slug, $name, $desc, $bg, $surface, $primary, $accent, $text, $badge, $cta, $customHtml, $customThumb] = $t;
            $thumb = $curatedOverrides[$slug] ?? ($customThumb ?: $pickCover($coverIndex++));
            $themeStyle = $khmerThemeStyles[$i % count($khmerThemeStyles)];
            $coverEffect = $khmerCovers[$i % count($khmerCovers)];
            $galleryStyle = $khmerGalleries[$i % count($khmerGalleries)];
            $particle = $khmerParticles[$i % count($khmerParticles)];
            $headingFont = in_array($i, [0, 3, 8, 13, 14, 18], true) ? 'Moul' : 'Moulpali';
            InvitationTemplate::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'category' => 'Khmer Luxury',
                    'layout_key' => 'khmer-royal',
                    'description' => $desc,
                    'ui_config' => [
                        'colors' => ['background' => $bg, 'surface' => $surface, 'primary' => $primary, 'accent' => $accent, 'text' => $text],
                        'fonts' => ['heading' => $headingFont, 'body' => 'Kantumruy Pro'],
                        'ornamentStyle' => 'khmer-gold',
                        'themeStyle' => $themeStyle,
                        'coverEffect' => $coverEffect,
                        'galleryStyle' => $galleryStyle,
                        'particleEffect' => $particle,
                        'coverBadgeText' => $badge,
                        'ctaButtonText' => $cta,
                        'customHtmlUrl' => $customHtml,
                        'thumbnailUrl' => $thumb,
                        'sections' => $sections,
                    ],
                    'is_active' => true,
                ]
            );
        }

        $globalThemeStyles = ['ivory', 'ivory-rose-gold', 'ivory', 'leaf', 'ocean-curtain-ribbon', 'pastel', 'midnight-gala', 'wine', 'leaf', 'ivory-rose-gold', 'pastel', 'ivory-rose-gold', 'pastel', 'midnight-gala', 'wine', 'ivory', 'ivory-rose-gold', 'ocean-curtain-ribbon', 'midnight-gala', 'midnight-gala'];
        $globalCovers = ['photo-arch', 'envelope-flap', 'book-flip', 'photo-arch', 'curtain-ribbon', 'wax-seal', 'book-flip', 'book-flip', 'photo-arch', 'envelope-flap', 'standard', 'photo-arch', 'curtain-ribbon', 'book-flip', 'wax-seal', 'photo-arch', 'wax-seal', 'curtain-ribbon', 'book-flip', 'standard'];
        $globalGalleries = ['editorial-grid', 'polaroid-tape', 'masonry-arch', 'polaroid-tape', 'editorial-grid', 'polaroid-tape', 'editorial-grid', 'ornate-frame', 'polaroid-tape', 'masonry-arch', 'editorial-grid', 'polaroid-tape', 'masonry-arch', 'editorial-grid', 'polaroid-tape', 'masonry-arch', 'polaroid-tape', 'editorial-grid', 'editorial-grid', 'editorial-grid'];
        $globalParticles = ['sparkles', 'hearts', 'sparkles', 'none', 'sparkles', 'sakura', 'sparkles', 'gold-petals', 'none', 'hearts', 'none', 'hearts', 'sakura', 'sparkles', 'gold-petals', 'sparkles', 'hearts', 'sparkles', 'sparkles', 'sparkles'];
        $globalFonts = ['Cormorant Garamond', 'Great Vibes', 'Alex Brush', 'Cormorant Garamond', 'Great Vibes', 'Alex Brush', 'Playfair Display', 'Playfair Display', 'Cormorant Garamond', 'Great Vibes', 'Plus Jakarta Sans', 'Cormorant Garamond', 'Alex Brush', 'Playfair Display', 'Great Vibes', 'Cormorant Garamond', 'Great Vibes', 'Playfair Display', 'Playfair Display', 'Plus Jakarta Sans'];

        foreach ($globalTemplates as $i => $t) {
            [$slug, $name, $desc, $bg, $surface, $primary, $accent, $text, $badge, $cta, $layoutKey, $ornament] = $t;
            $thumb = $curatedOverrides[$slug] ?? $pickCover($coverIndex++);
            InvitationTemplate::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'category' => 'Modern & Global',
                    'layout_key' => $layoutKey,
                    'description' => $desc,
                    'ui_config' => [
                        'colors' => ['background' => $bg, 'surface' => $surface, 'primary' => $primary, 'accent' => $accent, 'text' => $text],
                        'fonts' => ['heading' => $globalFonts[$i % count($globalFonts)], 'body' => 'Kantumruy Pro'],
                        'ornamentStyle' => $ornament,
                        'themeStyle' => $globalThemeStyles[$i % count($globalThemeStyles)],
                        'coverEffect' => $globalCovers[$i % count($globalCovers)],
                        'galleryStyle' => $globalGalleries[$i % count($globalGalleries)],
                        'particleEffect' => $globalParticles[$i % count($globalParticles)],
                        'coverBadgeText' => $badge,
                        'ctaButtonText' => $cta,
                        'customHtmlUrl' => '',
                        'thumbnailUrl' => $thumb,
                        'sections' => $sections,
                    ],
                    'is_active' => true,
                ]
            );
        }

        $doorThemeMap = [
            'angkor-palace' => 'crimson',
            'royal-gold' => 'wine',
            'burgundy-silk' => 'crimson',
            'emerald-velvet' => 'royal-emerald',
            'floral-ivory' => 'ivory-rose-gold',
        ];

        foreach ($doorTemplates as $i => $t) {
            [$slug, $name, $desc, $bg, $surface, $primary, $accent, $text, $badge, $cta, $doorStyle] = $t;
            $thumb = $pickCover($coverIndex++);
            InvitationTemplate::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'category' => '3D Door Reveal',
                    'layout_key' => 'khmer-royal',
                    'description' => $desc,
                    'ui_config' => [
                        'colors' => ['background' => $bg, 'surface' => $surface, 'primary' => $primary, 'accent' => $accent, 'text' => $text],
                        'fonts' => ['heading' => 'Moul', 'body' => 'Kantumruy Pro'],
                        'ornamentStyle' => 'khmer-gold',
                        'themeStyle' => $doorThemeMap[$doorStyle] ?? 'crimson',
                        'coverEffect' => '3d-door',
                        'galleryStyle' => $i % 2 === 0 ? 'orbit-3d' : 'masonry-arch',
                        'particleEffect' => $i % 3 === 0 ? 'gold-petals' : 'sparkles',
                        'doorStyle' => $doorStyle,
                        'coverBadgeText' => $badge,
                        'ctaButtonText' => $cta,
                        'customHtmlUrl' => '',
                        'thumbnailUrl' => $thumb,
                        'sections' => $sections,
                    ],
                    'is_active' => true,
                ]
            );
        }

        // Classic Printed Cambodian Wedding Card Suite: Turquoise Lovebird Classic
        InvitationTemplate::updateOrCreate(
            ['slug' => 'turquoise-lovebird-classic-card'],
            [
                'name' => 'Turquoise Lovebird Classic Card',
                'category' => 'Khmer Luxury',
                'layout_key' => 'khmer-royal',
                'description' => 'Classic Cambodian turquoise-and-white printed wedding card suite featuring vertical damask lace border, hanging lovebird heart monogram, couple silhouette, parents block, and Khmer thank-you wreath.',
                'ui_config' => [
                    'colors' => ['background' => '#E6F9F6', 'surface' => '#FFFFFF', 'primary' => '#2EB8A6', 'accent' => '#111111', 'text' => '#111111'],
                    'fonts' => ['heading' => 'Moul', 'body' => 'Battambang'],
                    'ornamentStyle' => 'floral-blush',
                    'themeStyle' => 'pastel',
                    'coverEffect' => 'standard',
                    'galleryStyle' => 'editorial-grid',
                    'particleEffect' => 'hearts',
                    'coverBadgeText' => 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • WEDDING DAY',
                    'ctaButtonText' => 'បើកធៀបអញ្ជើញ • Open Classic Card',
                    'customHtmlUrl' => '/templates/turquoise-lovebird-card/index.html',
                    'thumbnailUrl' => '/templates/turquoise-lovebird-card/cover.jpg',
                    'sections' => $sections,
                ],
                'is_active' => true,
            ]
        );

        // Flagship 3D Golden Orbit Memory Suite (Dark Gold Bokeh + Center Portrait + 3D Orbiting Photo Ring)
        InvitationTemplate::updateOrCreate(
            ['slug' => '3d-golden-orbit-memory-suite'],
            [
                'name' => '3D Golden Orbit Memory Suite',
                'category' => '3D Door Reveal',
                'layout_key' => 'khmer-royal',
                'description' => 'Cinematic dark-gold bokeh wedding suite featuring 3D double palace doors and an interactive 3D orbiting photo ring around your featured couple portrait.',
                'ui_config' => [
                    'colors' => ['background' => '#120D08', 'surface' => '#1E160E', 'primary' => '#D4AF37', 'accent' => '#3B2814', 'text' => '#FDF3D6'],
                    'fonts' => ['heading' => 'Moul', 'body' => 'Kantumruy Pro'],
                    'ornamentStyle' => 'khmer-gold',
                    'themeStyle' => 'midnight-gala',
                    'coverEffect' => '3d-door',
                    'galleryStyle' => 'orbit-3d',
                    'particleEffect' => 'gold-petals',
                    'doorStyle' => 'royal-gold',
                    'coverBadgeText' => 'កម្រងរូបភាព 3D ដ៏ប្រណីត • 3D ORBIT SUITE',
                    'ctaButtonText' => 'បើកទ្វារធៀប 3D • Open 3D Orbit',
                    'customHtmlUrl' => '',
                    'thumbnailUrl' => '/templates/royal-burgundy/assets/img/hero_couple.webp',
                    'sections' => $sections,
                ],
                'is_active' => true,
            ]
        );

        // Cloned Full HTML Suite: Ly Meng & Sokhak (3D Sliding Doors + Heart-Clip Gallery + Bilingual Khmer/EN)
        InvitationTemplate::updateOrCreate(
            ['slug' => 'lymeng-sokhak-heart-doors'],
            [
                'name' => 'Golden Heart Sliding Doors Suite',
                'category' => '3D Door Reveal',
                'layout_key' => 'khmer-royal',
                'description' => 'Full bilingual Khmer/English wedding suite cloned from classic sliding-door style with parallax hero, floating petals, heart-clipped photo gallery & Google Map.',
                'ui_config' => [
                    'colors' => ['background' => '#FDFBF7', 'surface' => '#FFFFFF', 'primary' => '#D4AF37', 'accent' => '#AA8C2C', 'text' => '#333333'],
                    'fonts' => ['heading' => 'Moul', 'body' => 'Battambang'],
                    'ornamentStyle' => 'khmer-gold',
                    'themeStyle' => 'ivory',
                    'coverEffect' => '3d-door',
                    'galleryStyle' => 'ornate-frame',
                    'particleEffect' => 'gold-petals',
                    'doorStyle' => 'royal-gold',
                    'coverBadgeText' => 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • WEDDING CELEBRATION',
                    'ctaButtonText' => 'ចូលរួមពិធី • Enter Ceremony',
                    'customHtmlUrl' => '/templates/lymeng-sokhak/index.html',
                    'thumbnailUrl' => '/templates/lymeng-sokhak/image/so.jpg',
                    'sections' => $sections,
                ],
                'is_active' => true,
            ]
        );
    }
}
