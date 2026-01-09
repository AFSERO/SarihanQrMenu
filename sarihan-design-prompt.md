# SARIHAM RESTAURANT — WEB DESIGN BRIEF
## Professional Design System & Implementation Guide

---

## PROJECT OVERVIEW

**Project Name:** Sariham Restaurant Website Redesign  
**Client:** Sariham Restaurant (Istanbul)  
**Concept:** Traditional Turkish Soup & Tripe Restaurant  
**Design Philosophy:** Minimalist elegance with warm, authentic hospitality  
**Key Insight:** The website should reflect the physical restaurant entrance aesthetic — warm, inviting, professional, and deeply connected to brand identity.

---

## DESIGN INSPIRATION SOURCE

The physical restaurant entrance dictates the digital design language:
- Warm, light tan brick walls (#A68A6E)
- Deep dark brown/black entrance door & windows (#1A1410)
- White brand signage (#FFFFFF)
- Warm golden-orange interior lighting (#D4A574)

**Design Goal:** The website is a digital extension of the restaurant entrance. Visitors should feel the same warmth, authenticity, and professionalism online as they do in person.

---

## COLOR PALETTE (HEX CODES)

| Color Name | Hex Code | Usage | Psychological Impact |
|------------|----------|-------|----------------------|
| **Warm Tan (Primary Background)** | `#A68A6E` | Hero section, page backgrounds, section dividers | Restaurant wall — familiar, authentic, earthy |
| **Cream White (Secondary Background)** | `#F5F1E8` | Card backgrounds, content containers | Cleanliness, readability, minimalism |
| **Pure White (Text/Logo)** | `#FFFFFF` | H1/H2 headlines, logo areas, contrast | Restaurant signage — sharp, professional |
| **Dark Brown (Primary Text)** | `#1A1410` | Borders, accent lines, some body text, footer | Restaurant entrance door — strong, memorable |
| **Dark Gray-Brown (Body Text)** | `#3D3220` | Paragraphs, descriptions | Readable, elegant, sophisticated |
| **Golden-Warm Orange (Accent/CTA)** | `#D4A574` | Buttons, interactive elements, highlights, vurgu | Restaurant interior warmth — inviting, appetite-stimulating |
| **Subtle Light Gray (Dividers)** | `#E8E4DC` | Lines, separators, subtle details | Minimal, clean, non-intrusive |

---

## TYPOGRAPHY SYSTEM

### Heading Font Stack: Georgia (Serif)

**Rationale:** Serif fonts convey luxury, tradition, and gastronomy authority. Georgia pairs perfectly with warm, earthy color palettes.

**Specifications:**
- **H1 (Hero Title):** 48px, Bold (700), Letter-spacing: 0.5px, Line-height: 1.2
  - Color: `#FFFFFF` (against warm tan background with overlay)
  - Example: "SARIHAM RESTORAN"

- **H2 (Section Title):** 32px, Bold (700), Line-height: 1.3
  - Color: `#1A1410` (dark brown) or `#FFFFFF` depending on background
  - Example: "Hakkımızda" / "About Us"

- **H3 (Subsection Title):** 24px, Semibold (600), Line-height: 1.4
  - Color: `#1A1410` (dark brown)
  - Example: Product names, featured items

---

### Body Font Stack: Inter (Sans-serif)

**Rationale:** Modern, highly readable sans-serif for body text. Provides clean contrast with serif headlines.

**Specifications:**
- **Body Text:** 16px (mobile), 18px (desktop), Regular (400), Line-height: 1.6
  - Color: `#3D3220` (dark gray-brown)
  - Letter-spacing: 0px

- **Small Text (Descriptions):** 14px, Regular (400), Line-height: 1.5
  - Color: `#3D3220`
  - Example: Menu item descriptions, fine print

- **Button Text:** 16px, Semibold (600)
  - Color: `#1A1410` (on light background) or `#FFFFFF` (on dark background)

---

### Accent Font (Display): Playfair Display (Optional - Minimal Use)

**Usage:** Sparingly, only for special promotions or featured items  
**Specifications:** 20px, Bold (700)  
**Color:** `#D4A574` (Golden-warm orange)  
**Example:** "Günün Özel Çorbasında" (Today's Special Soup)

---

## TYPOGRAPHY EXAMPLE LAYOUT

```
┌──────────────────────────────────────────────┐
│                                              │
│  SARIHAM RESTORAN                           │ (48px, Georgia Bold, #FFFFFF)
│                                              │
│  Geleneksel İşkembe Çorba Durağı           │ (18px, Inter Light, #F5F1E8)
│  Traditional Tripe Soup House               │
│                                              │
│  [Discover Menu]  [Find Us]                 │ (16px, Inter Semibold)
│                                              │
└──────────────────────────────────────────────┘
```

---

## BUTTON DESIGN SYSTEM

### Primary Button (CTA - Call to Action)

**States & Specifications:**

| State | Background | Text Color | Border | Padding |
|-------|-----------|-----------|--------|---------|
| **Default** | `#D4A574` (Golden) | `#1A1410` (Dark Brown) | None | 12px 24px |
| **Hover** | `#C49564` (Darker Golden) | `#1A1410` | None | 12px 24px |
| **Active** | `#B8854A` | `#FFFFFF` | None | 12px 24px |

**Additional Specs:**
- Border Radius: 4px (sharp, minimal aesthetic)
- Font: Inter, 16px Semibold (600)
- Transition: 0.3s ease-in-out
- Box-shadow: None (flat design)

**Usage:** Main CTA buttons — "View Digital Menu", "Book a Table", "Order Now"

---

### Secondary Button (Alternative Action)

**States & Specifications:**

| State | Background | Text Color | Border | Border Style |
|-------|-----------|-----------|--------|--------------|
| **Default** | Transparent | `#D4A574` (Golden) | 2px `#D4A574` | Solid |
| **Hover** | `#D4A574` (Golden) | `#1A1410` (Dark Brown) | 2px `#D4A574` | Solid |
| **Active** | `#C49564` (Darker) | `#FFFFFF` | 2px `#C49564` | Solid |

**Additional Specs:**
- Border Radius: 4px
- Font: Inter, 16px Semibold (600)
- Transition: 0.3s ease-in-out
- Padding: 12px 24px

**Usage:** Secondary actions — "Learn More", "Explore History", "View Gallery"

---

## LAYOUT & SPACING

### Whitespace Strategy (Negative Space)

**Philosophy:** Minimalist design with generous whitespace to:
1. Direct visual focus to key content (food photos, headlines)
2. Create "breathing room" — sophisticated, not cluttered
3. Improve readability and cognitive processing

**Spacing Scale (use multiples of 8px):**
- **8px** – Micro spacing (inside components)
- **16px** – Small spacing (between small elements)
- **24px** – Medium spacing (between components)
- **32px** – Large spacing (between sections)
- **48px** – Extra large spacing (section separators, hero margins)
- **64px** – Hero section padding

**Container Padding:**
- Mobile: 16px
- Tablet: 24px
- Desktop: 48px (left/right)

---

### Responsive Grid

**Grid System:** 12-column responsive grid

**Breakpoints:**
- **Mobile:** 320px - 767px (1 column, full-width)
- **Tablet:** 768px - 1024px (2 columns)
- **Desktop:** 1025px+ (3-4 columns)

**Maximum Content Width:** 1200px (centered with margins)

---

## SECTION-BY-SECTION DESIGN SPECIFICATIONS

### 1. HERO SECTION (Top of Page)

**Background:** Restaurant entrance photo (hero image) with overlay  
**Overlay Color:** `#1A1410` (Dark brown) at 20-25% opacity  
**Height:** 600px (desktop), 400px (mobile)  
**Positioning:** Full-width, centered content

**Content Layout:**
```
┌────────────────────────────────────────────────────┐
│                                                    │
│  [Restaurant Entrance Photo Background]           │
│  [Dark Brown Overlay - 20% Opacity]               │
│                                                    │
│                SARIHAM RESTORAN                    │
│                (48px, Georgia Bold, #FFFFFF)      │
│                                                    │
│    Geleneksel İşkembe & Çorba Durağı             │
│    (18px, Inter Light, #F5F1E8)                  │
│                                                    │
│  [Dijital Menü Gör]  [Konumuz]                   │
│  (Primary & Secondary Button)                     │
│                                                    │
└────────────────────────────────────────────────────┘
```

**Text Alignment:** Center  
**Spacing:** Balanced margins top/bottom  
**Mobile Adjustments:** 
- Hero height: 400px
- H1 font size: 36px
- H2 font size: 16px
- Button padding: 10px 20px

---

### 2. ABOUT SECTION ("Hakkımızda")

**Background Color:** `#A68A6E` (Warm tan — restaurant wall color)  
**Padding:** 64px 48px (desktop), 32px 16px (mobile)  
**Content Container:** Max-width 1000px, centered

**Content Card:**
- Background: `#F5F1E8` (Cream)
- Padding: 48px
- Border: 2px solid `#1A1410` (Dark brown)
- Border Radius: 0px (sharp, minimal)

**Text Content:**
- **Title:** "Sariham Kimdir?" (32px, Georgia Bold, `#1A1410`)
- **Body:** 3-4 paragraphs (16px, Inter Regular, `#3D3220`)
- **Line-height:** 1.8 (generous spacing for readability)

**Visual Enhancement (Optional):**
- Small icons (line-art style) on left side
- Icon color: `#D4A574` (Golden)
- Icon size: 24px

---

### 3. STATISTICS SECTION (Optional but Recommended)

**Background Color:** `#A68A6E` (Warm tan)  
**Padding:** 48px
**Grid:** 2x2 or 1x4 depending on content

**Stat Card Design:**
- Background: Semi-transparent `#FFFFFF` at 15% opacity
- Text Color: `#FFFFFF` (White)
- Stat Number: 32px, Georgia Bold
- Stat Label: 16px, Inter Regular
- Padding: 32px
- Spacing between cards: 24px

**Example Statistics:**
- "35+ Years of Tradition"
- "5000+ Customers Daily"
- "100% Authentic Recipes"
- "Fresh Daily Ingredients"

---

### 4. MENU SECTION ("Menü")

**Background Color:** `#F5F1E8` (Cream)  
**Padding:** 64px 48px  
**Layout:** 3-column grid (desktop), 2-column (tablet), 1-column (mobile)

**Product Card Specifications:**
```
┌─────────────────────────────────────┐
│                                     │
│    [PRODUCT PHOTO]                  │  (Height: 280px, Width: 100%)
│    (4:3 Aspect Ratio)               │
│                                     │
├─────────────────────────────────────┤
│                                     │
│  İşkembe Çorbası                   │  (24px, Georgia Bold, #1A1410)
│                                     │
│  Authentic tripe soup prepared      │  (14px, Inter Regular, #3D3220)
│  with fresh ingredients daily.      │  (Line-height: 1.6)
│  Served hot with lemon.            │
│                                     │
│  [View Menu]  [📍 View QR]         │  (Primary + Secondary Button)
│                                     │
│  Border bottom: 2px `#E8E4DC`      │
│  Padding: 20px                      │
│                                     │
└─────────────────────────────────────┘
```

**Card Hover State:**
- Box-shadow: 0 4px 12px rgba(139, 111, 71, 0.15)
- Transform: translateY(-4px)
- Transition: 0.3s ease-in-out

**Spacing Between Cards:** 24px

**Mobile Adjustments:**
- 1 column
- Card height: Auto
- Image aspect ratio: 1:1 (square)
- Font sizes: -2px each

---

### 5. CONTACT & HOURS SECTION

**Background Color:** `#A68A6E` (Warm tan)  
**Padding:** 64px 48px  
**Layout:** 2-column (desktop), 1-column (mobile)

**Left Column (Info):**
- **Title:** "Bizi Ziyaret Edin" (32px, Georgia Bold, `#FFFFFF`)
- **Content Card Background:** `#F5F1E8`
- **Text Color:** `#3D3220`
- **Border:** 2px solid `#1A1410`

**Right Column (Hours):**
- **Title:** "Açılış Saatleri" (32px, Georgia Bold, `#FFFFFF`)
- **Content:** Table format
- **Border rows:** `#E8E4DC`

**Contact Information Layout:**
```
Bizi Ziyaret Edin
────────────────
📍 Adres: [Restaurant Address]
📞 Telefon: +90 212 XXX XXXX
📧 Email: info@sariham.com
🌐 Website: www.sariham.com
```

---

### 6. FOOTER SECTION

**Background Color:** `#1A1410` (Deep dark brown — restaurant door color)  
**Padding:** 48px 24px  
**Content:** 4-column grid (desktop), 2-column (tablet), 1-column (mobile)

**Footer Content:**
| Column 1 | Column 2 | Column 3 | Column 4 |
|----------|----------|----------|----------|
| **Logo/Brand** | **Quick Links** | **Contact** | **Follow** |
| SARIHAM | Home | Address | Facebook |
| Est. 1989 | Menu | Phone | Instagram |
| | About | Email | Twitter |

**Text Styling:**
- Heading: 16px, Inter Semibold, `#D4A574` (Golden)
- Links: 14px, Inter Regular, `#FFFFFF`
- Link Hover: `#D4A574` (Golden)
- Transition: 0.2s ease

**Social Media Icons:**
- Size: 24px
- Color: `#FFFFFF`
- Hover Color: `#D4A574`
- Spacing between icons: 16px

**Copyright Line:**
- "© 2024 Sariham Restoran. All rights reserved."
- Font: 12px, Inter Regular, `#E8E4DC`
- Margin-top: 24px
- Border-top: 1px solid `#3D3220`

---

## VISUAL HIERARCHY (Eye Flow & Attention)

**Priority Order (How users should scan the page):**

1. **PRIMARY:** Restaurant entrance hero image + "SARIHAM RESTORAN" headline
   - Largest, most contrasted elements
   - Top of page

2. **SECONDARY:** Call-to-action buttons ("View Menu", "Find Us")
   - Golden color, interactive
   - Directly below hero

3. **TERTIARY:** About section + company story
   - Mid-page, warm tan background
   - Establishes brand authenticity

4. **QUATERNARY:** Menu items with photos
   - Product focus
   - Multiple cards invite exploration

5. **QUINARY:** Contact & hours information
   - Practical details
   - Lower priority but essential

6. **LAST:** Footer
   - Reference, links, legal info

---

## INTERACTION DESIGN

### Hover States

**Button Hover:**
- Smooth 0.3s transition
- Color shift: Golden → Darker Golden
- Subtle shadow appears (optional)
- Cursor: pointer

**Link Hover:**
- Color: `#D4A574` (Golden)
- Text-decoration: underline (thin, 1px)
- Transition: 0.2s ease

**Card Hover:**
- Lift effect: translateY(-4px)
- Shadow: 0 4px 12px rgba(139, 111, 71, 0.15)
- Transition: 0.3s ease-in-out

---

### Click States

**Buttons (Active):**
- Background: Darker shade of button color
- Text: Pressed appearance (slight opacity change)
- No outline (design is handled by color change)

---

## RESPONSIVE DESIGN SPECIFICATIONS

### Mobile-First Approach

**Priorities for Mobile:**
1. Touch targets minimum 44x44px
2. Single-column layout
3. Larger fonts for readability (16px minimum for body)
4. Generous padding (16px)
5. Stacked cards instead of grid

**Mobile Breakpoint (320px - 767px):**
- Hero height: 400px
- H1 font: 36px
- H2 font: 24px
- H3 font: 18px
- Body font: 16px
- Section padding: 24px 16px
- Grid: Single column

**Tablet Breakpoint (768px - 1024px):**
- Hero height: 500px
- H1 font: 42px
- H2 font: 28px
- H3 font: 20px
- Body font: 16px
- Section padding: 48px 24px
- Grid: 2 columns

**Desktop Breakpoint (1025px+):**
- All specifications as detailed above
- Max-width container: 1200px
- Grid: 3-4 columns

---

## TYPOGRAPHY PAIRING VISUAL EXAMPLE

```
┌──────────────────────────────────────────┐
│                                          │
│        Georgia 48px Bold #FFFFFF        │  ← Serif (Strong, traditional)
│        SARIHAM RESTORAN                 │
│                                          │
│        Inter 18px Light #F5F1E8         │  ← Sans-serif (Modern, clean)
│        Geleneksel İşkembe Çorba Durağı │
│                                          │
│  The contrast between serif and        │  ← Inter 16px Regular
│  sans-serif creates visual interest    │     Body text for reference
│  while maintaining minimalist           │
│  sophistication.                        │
│                                          │
└──────────────────────────────────────────┘
```

---

## COLOR APPLICATION CHECKLIST

### Where Each Color Is Used

**`#A68A6E` (Warm Tan):**
- [ ] Hero section overlay base
- [ ] About section background
- [ ] Statistics section background
- [ ] Contact section background
- [ ] Page dividers

**`#F5F1E8` (Cream):**
- [ ] Menu card backgrounds
- [ ] About content card background
- [ ] Contact information card background
- [ ] Main page body background (optional)

**`#FFFFFF` (Pure White):**
- [ ] H1 and H2 headlines on dark backgrounds
- [ ] Logo text
- [ ] Footer text
- [ ] High contrast areas

**`#1A1410` (Dark Brown):**
- [ ] Border lines and dividers
- [ ] H1/H2 on light backgrounds
- [ ] Primary text in footer
- [ ] Card borders
- [ ] Footer background

**`#3D3220` (Dark Gray-Brown):**
- [ ] Body paragraph text (main color)
- [ ] Product descriptions
- [ ] Secondary information

**`#D4A574` (Golden-Warm Orange):**
- [ ] Primary CTA buttons
- [ ] Interactive elements
- [ ] Accent highlights
- [ ] Footer section headings
- [ ] Hover states
- [ ] Special promotions text

**`#E8E4DC` (Subtle Light Gray):**
- [ ] Fine dividing lines
- [ ] Subtle borders
- [ ] Horizontal rules between sections
- [ ] Footer copyright text

---

## IMPLEMENTATION GUIDELINES FOR DEVELOPERS

### CSS Structure

```css
/* Color Variables */
:root {
  --color-tan-primary: #A68A6E;
  --color-cream: #F5F1E8;
  --color-white: #FFFFFF;
  --color-dark-brown: #1A1410;
  --color-dark-gray-brown: #3D3220;
  --color-golden: #D4A574;
  --color-subtle-gray: #E8E4DC;
}

/* Typography Variables */
:root {
  --font-serif: 'Georgia', serif;
  --font-sans: 'Inter', sans-serif;
  --font-display: 'Playfair Display', serif;
}

/* Spacing Variables */
:root {
  --spacing-xs: 8px;
  --spacing-sm: 16px;
  --spacing-md: 24px;
  --spacing-lg: 32px;
  --spacing-xl: 48px;
  --spacing-xxl: 64px;
}
```

### Base HTML Structure Recommendation

```html
<body>
  <header>
    <nav><!-- Navigation --></nav>
  </header>
  
  <section class="hero">
    <!-- Hero with restaurant image + overlay -->
  </section>
  
  <section class="about">
    <!-- About section with content card -->
  </section>
  
  <section class="stats">
    <!-- Statistics grid -->
  </section>
  
  <section class="menu">
    <!-- Menu products grid -->
  </section>
  
  <section class="contact">
    <!-- Contact and hours information -->
  </section>
  
  <footer>
    <!-- Footer links and information -->
  </footer>
</body>
```

---

## IMAGE OPTIMIZATION SPECIFICATIONS

### Hero Image
- **Aspect Ratio:** 16:9 or full-screen
- **File Format:** WebP (primary), JPG (fallback)
- **File Size:** 100-200KB (compressed)
- **Dimensions:** 1920x1080px (desktop)
- **Mobile Version:** 768x600px
- **Overlay:** Dark brown (#1A1410) at 20-25% opacity on top

### Product Photos (Menu Cards)
- **Aspect Ratio:** 4:3 or 1:1
- **File Format:** WebP (primary), JPG (fallback)
- **File Size:** 80-150KB per image
- **Dimensions:** 600x450px (4:3) or 600x600px (1:1)
- **Optimization:** Optimized for web (72 DPI)

### General Image Guidelines
- Use modern formats (WebP with JPG fallback)
- Compress without visible quality loss
- Implement lazy loading for below-fold images
- Use responsive images (srcset for multiple sizes)
- Alt text: Descriptive and SEO-friendly

---

## ACCESSIBILITY REQUIREMENTS

### Color Contrast
- All text must meet WCAG AA standards (4.5:1 for normal text)
- Verify: `#FFFFFF` on `#A68A6E` = ✅ PASS
- Verify: `#3D3220` on `#F5F1E8` = ✅ PASS
- Verify: `#1A1410` on `#FFFFFF` = ✅ PASS

### Interactive Elements
- All buttons: Minimum 44x44px touch target
- Focus states: Clear, visible outline (use outline-offset: 2px)
- Form labels: Associated with inputs using `<label for="">` 

### Images
- All images: Descriptive alt text
- SVG icons: Title element or aria-label
- Decorative images: Empty alt text (alt="")

### Text
- Font sizes: Never smaller than 12px (14px preferred minimum)
- Line height: Minimum 1.5 for body text
- Letter spacing: Adequate spacing for readability

---

## BRAND VOICE THROUGH DESIGN

### Design Tone Attributes

**Authentic:** Use warm, earthy tones. Reflect real restaurant environment.  
**Professional:** Clean lines, minimal borders, generous whitespace.  
**Welcoming:** Golden accents, warm lighting feel, inviting imagery.  
**Minimalist:** Remove non-essential elements. Let content breathe.  
**Traditional:** Serif fonts for headlines. Respect heritage.  
**Modern:** Sans-serif body text. Contemporary layouts. Digital-native design.

---

## FINAL DESIGN PRINCIPLES CHECKLIST

Before implementation, verify:

- [ ] **Color Consistency:** All sections use the specified color palette
- [ ] **Typography Hierarchy:** Serif > Sans-serif contrast is clear
- [ ] **Whitespace:** Generous negative space, not cramped
- [ ] **Responsiveness:** All breakpoints tested and functional
- [ ] **Accessibility:** WCAG AA contrast standards met
- [ ] **Performance:** Images optimized, fast loading
- [ ] **Brand Alignment:** Design reflects restaurant entrance aesthetic
- [ ] **User Flow:** Hero → About → Menu → Contact logical progression
- [ ] **Interactive States:** Buttons, links have clear hover/active states
- [ ] **Mobile-First:** Mobile experience is primary, desktop enhancement

---

## SUMMARY

This design system creates a cohesive, professional web presence that:

✅ Reflects the physical restaurant's warm, authentic aesthetic  
✅ Uses a carefully curated color palette inspired by the restaurant entrance  
✅ Maintains visual hierarchy through serif/sans-serif contrast  
✅ Provides excellent readability and user experience  
✅ Is fully responsive across all devices  
✅ Meets accessibility standards  
✅ Supports brand identity and customer connection  

The website becomes a digital extension of the Sariham restaurant experience, inviting customers online just as the physical entrance invites them in person.

---

**Design Brief Prepared For:** Sariham Restaurant  
**Date:** January 2026  
**Version:** 1.0