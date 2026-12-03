# Design system — Vạn Ngôn Các
Brand: Lưu vạn lời hay, ngẫm một đời người.
Direction: Oriental Editorial / modern literary archive. Calm, scholarly, spacious; ink-wash landscape accents, ivory paper, restrained cinnabar seals. Not a game UI, not a generic SaaS dashboard. Art supports reading, never competes with it.

## Tokens
Paper #F7F4ED; surface #FFFDF8; aged paper #EDE7DA; ink #242824; bamboo #465C4B; cinnabar #A63232; brown #89745B; muted #62695F; border #DAD3C5. Dark: background #141916, surface #202722, text #F1EDE3, muted #B6BDB2, accent #A8C5AB, border #3A463D. Use semantic CSS variables; verify WCAG AA contrast. Red is reserved for seals, selected accents and errors (with text/icon). No gradients, glassmorphism, heavy shadows or excessive pills.

## Typography
Noto Serif for titles and quotes; Be Vietnam Pro for controls and metadata. Self-host licensed Vietnamese-capable WOFF2 if available, otherwise use system fallbacks. Do not invent font assets. Logo may use custom calligraphy SVG with accessible name. H1 clamp(2rem,4vw,3.5rem), H2 1.75rem, H3 1.25rem, body 16px/1.7, metadata 13px/1.5, quote 20–26px/1.65. Reading width 65–72ch. Avoid all-caps Vietnamese body text.

## Layout
Standard public pages use a 1280px maximum and gutters of 16px mobile, 24px tablet and 40px desktop. Spacing scale 4,8,12,16,24,32,48,64,96. Radius 4/8/12px. Header 64–72px, logo left, navigation center, search/theme right. Quote grid uses 1/2/3 columns at mobile/tablet/desktop. Mobile menus and filters support keyboard navigation. The homepage layout is defined below.

## Components
Buttons: primary bamboo, secondary outlined, ghost; minimum 44px hit target. Cards: thin border, no heavy shadow, quote is primary; optional art thumbnail; source and verification state always visible. Tags: simple text or subtle outline. Search: prominent, accessible label, clear action, empty state. Pagination: real links for SEO. Forms: labels, field errors, disabled/loading states. Detail page: reading-first, source block, copy/share, related quotes. Character cards: consistent portrait aspect ratio 3:4. Quote images: 9:16 original; never stretch or crop embedded quote text. Use alt text and lazy loading below fold. Use icons consistently (Lucide or equivalent, not emoji as navigation).

## Motion and imagery
150–200ms transitions, no parallax/autoplay, respect prefers-reduced-motion. Use licensed or user-owned art only; placeholder with CSS when unavailable. Keep decorative texture subtle, avoid texture behind small text. No fake Chinese seals or invented source labels. Use original Vietnamese copy, no Lorem ipsum in public UI.

## Page hierarchy
Home: header, cinematic hero, discovery search, daily quote, work and character galleries, curated quotes, topics, three philosophies when published, random discovery, footer. Quote index: title, filters (topic/work/author/character/verification), grid, pagination. Quote detail: quote, attribution, source/chapter, commentary, related quotes. Character/work/author/topic index and detail: intro, associated quotes. Admin uses Filament standard accessible patterns with brand colors; public UI remains custom.

## Homepage editorial

The homepage uses a scoped palette in `resources/css/home-editorial.css`. Paper #F6F3EB, secondary paper #E7DFD0, surface #FFFCF6, ink #1C211E, bamboo #354C40, vermilion #982D2D and antique gold #A68A60. Dark mode uses #101512 and #1B241F. The homepage muted text uses #4D584F in light mode for readable contrast.

The hero uses separate WebP crops for desktop and mobile. Gradients on hero, covers, portraits and discovery artwork support text contrast. Desktop content is up to 1440px wide, with 40–88px section spacing across viewports. Work covers use 2:3 crops and character tiles use 3:4 crops. Mobile galleries use native scroll snap. Daily and curated quotes use editorial layouts on the homepage. The archive and standalone detail retain the bamboo reading surface.

## Literary Universe V3

Catalog pages use a 1400px maximum, Noto Serif display typography, and Be Vietnam Pro for navigation and metadata. The public menu keeps its functional labels. Văn nhân các uses wide editorial profiles with an author mark and a short bookshelf. Quần anh phổ uses 4:5 portrait tiles and a dark cinematic entry. Vạn quyển thư uses 2:3 covers and a featured book spread. Bách gia tư tưởng uses 16:9 art and editorial collections. Dedicated detail sections are linked only when their data exists.

Catalog tokens live in `resources/css/universe.css`. The light palette uses #F5F1E8, #FFFCF6, #1C241F and #354C40. Dark uses #101713, #1B241F, warm ivory and antique gold. Links in body copy retain an underline. Cards reserve underline for hover and have a visible outline for keyboard focus.

Art uses approved uploads first. Until an upload is supplied, author and character artwork uses a name mark, work covers use title typography, and topics use meaning-specific local art or an abstract mark. Maintain the same crop and label illustrative assets. Search and sorting use GET. The native mobile filter sheet restores focus on close, and the form stays available without JavaScript.

## Literary archive and reading room

The archive and detail reuse the homepage paper and ink palette. Cards are selected from the editorial, portrait, artwork or featured composition based on their records. The reading-list mode compacts the cards and removes decorative imagery. The quote remains horizontal and complete on the detail page.

The archive uses a 240–260px sidebar on desktop, a native modal filter sheet on mobile, and an inline GET form as a fallback. Filter and sort dropdowns enhance native selects and preserve their form values. The works rail keeps touch scrolling and reveals two navigation arrows only when its content overflows. Sorting, filters and pagination use real URLs. The reading room uses a native modal dialog with persistent text size and paper preference. Both dialogs restore focus on exit, including Escape. Decorative images are separated from long text.

## Tùy Duyên · Quiet Literary Reading

The standalone reader uses a paper-colored viewport, a compact home link, a Vietnamese vermilion seal and a circular next action. Set the quotation and its source inside a thin double-line frame. Follow the saved site theme and safe-area insets. Center short quotations, preserve line breaks and let long passages flow at a readable measure. Keep the next action below the passage in normal document flow. A gesture started while scrolling a long passage must finish that scroll before another gesture can change the quote.
